<?php
session_start();

// ກວດສອບຄວາມປອດໄພ: ຫາກຍັງບໍ່ທັນລັອກອິນ ໃຫ້ເດັ້ງໄປໜ້າ Login ທັນທີ
if (!isset($_SESSION['Em_ID'])) {
    header("Location: login.php");
    exit;
}
ob_start(); // ດັກ output ແປກປອມ ບໍ່ໃຫ້ປົນກັບ JSON
include '../includes/db.php';

$page_title = "Sales Detail Management";
include '../includes/header.php';

$search          = $_GET['search'] ?? '';
$sales_id_filter = isset($_GET['Sales_ID']) ? (int)$_GET['Sales_ID'] : 0; 

$staff_list = [
    1 => 'ດິກ',
    2 => 'ເລ່ຍ',
    3 => 'ລາ',
    4 => 'ຕົ້ນ',
];

/* ═══════════════════════════════════════════
    UPDATE FULL BILL STATUS
═══════════════════════════════════════════ */
if (isset($_GET['update_full_bill']) && isset($_GET['bill_id'])) {
    $bill_id = (int)$_GET['bill_id'];
    $status = $_GET['update_full_bill']; 
    $redirect_url = "sales_detail.php?msg=status_updated";
    if ($sales_id_filter) { $redirect_url .= "&Sales_ID=" . $sales_id_filter; }

    try {
        $stmt = $pdo->prepare("UPDATE salesdetail SET delivery_status = ? WHERE Sales_ID = ?");
        $stmt->execute([$status, $bill_id]);
        header("Location: " . $redirect_url);
        exit();
    } catch (PDOException $e) {
        header("Location: sales_detail.php?msg=error_no_column");
        exit();
    }
}

/* ═══════════════════════════════════════════
    UPDATE SINGLE STATUS
═══════════════════════════════════════════ */
if (isset($_GET['update_status']) && isset($_GET['sd_id'])) {
    $sd_id = (int)$_GET['sd_id'];
    $status = $_GET['update_status']; 
    $redirect_url = "sales_detail.php?msg=status_updated";
    if ($sales_id_filter) { $redirect_url .= "&Sales_ID=" . $sales_id_filter; }

    try {
        $stmt = $pdo->prepare("UPDATE salesdetail SET delivery_status = ? WHERE SalesDetail_ID = ?");
        $stmt->execute([$status, $sd_id]);
        header("Location: " . $redirect_url);
        exit();
    } catch (PDOException $e) {
        $redirect_url = "sales_detail.php?msg=error_no_column";
        if ($sales_id_filter) { $redirect_url .= "&Sales_ID=" . $sales_id_filter; }
        header("Location: " . $redirect_url);
        exit();
    }
}

/* ═══════════════════════════════════════════
    DELETE
═══════════════════════════════════════════ */
if (isset($_GET['delete'])) {
    $id   = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM salesdetail WHERE SalesDetail_ID = ?");
    $stmt->execute([$id]);

    $redirect_url = "sales_detail.php?msg=deleted";
    if ($sales_id_filter) { $redirect_url .= "&Sales_ID=" . $sales_id_filter; }
    header("Location: " . $redirect_url);
    exit();
}

/* ═══════════════════════════════════════════
    FETCH DROPDOWN DATA
═══════════════════════════════════════════ */
function columnExists(PDO $pdo, string $table, string $column): bool {
    try {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
        $stmt->execute([$column]);
        return (bool)$stmt->fetch();
    } catch (PDOException $e) { return false; }
}

$hasDeliveryStatus   = columnExists($pdo, 'salesdetail', 'delivery_status');
$hasShipper          = columnExists($pdo, 'salesdetail', 'Shipper');
$hasDeliveryLocation = columnExists($pdo, 'salesdetail', 'Delivery_location');

/* ═══════════════════════════════════════════
    MAIN QUERY
═══════════════════════════════════════════ */
$where_clauses = [];
$params = [];

if ($sales_id_filter > 0) {
    $where_clauses[] = "sd.Sales_ID = :sales_id";
    $params[':sales_id'] = $sales_id_filter;
}
if (!empty($search)) {
    $where_clauses[] = "(sd.Pro_ID LIKE :s OR p.Pro_name LIKE :s OR e.Full_name LIKE :s OR c.Full_name LIKE :s OR sd.Sales_ID LIKE :s)";
    $params[':s'] = "%$search%";
}

$where_sql = !empty($where_clauses) ? " WHERE " . implode(" AND ", $where_clauses) : "";

$delivery_status_sql  = $hasDeliveryStatus   ? "sd.delivery_status"   : "'pending' AS delivery_status";
$shipper_sql           = $hasShipper          ? "sd.Shipper"           : "NULL AS Shipper";
$delivery_location_sql = $hasDeliveryLocation ? "sd.Delivery_location" : "NULL AS Delivery_location";

$sql = "
    SELECT
        sd.SalesDetail_ID, sd.Sales_ID, sd.QTY, sd.UnitPrice, sd.Total_Price, sd.Sales_D_Date,
        sd.Pro_ID, sd.Em_ID, sd.Cus_ID, sd.image,
        $delivery_status_sql, $shipper_sql, $delivery_location_sql,
        p.Pro_name, p.Unit,
        e.Full_name AS Employee_Name,
        c.Full_name AS Customer_Name
    FROM salesdetail sd
    LEFT JOIN products  p ON sd.Pro_ID  = p.Pro_ID
    LEFT JOIN employee  e ON sd.Em_ID   = e.Em_ID
    LEFT JOIN customer  c ON sd.Cus_ID  = c.Cus_ID
    $where_sql
    ORDER BY sd.Sales_ID DESC, sd.SalesDetail_ID DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$salesDetails = $stmt->fetchAll();

/* ═══════════════════════════════════════════
    GROUP DATA BY SALES_ID
═══════════════════════════════════════════ */
$groupedBills = [];
foreach ($salesDetails as $r) {
    $sid = $r['Sales_ID'];
    if (!isset($groupedBills[$sid])) {
        $groupedBills[$sid] = [
            'Sales_ID'      => $sid,
            'Customer_Name' => $r['Customer_Name'] ?? 'ທົ່ວໄປ (ບໍ່ລະບຸ)',
            'Sales_D_Date'  => $r['Sales_D_Date'],
            'items'         => [],
            'bill_total'    => 0,
            'bill_qty'      => 0,
            'success_count' => 0
        ];
    }
    $groupedBills[$sid]['items'][] = $r;
    $groupedBills[$sid]['bill_total'] += $r['Total_Price'];
    $groupedBills[$sid]['bill_qty']   += $r['QTY'];
    if ($r['delivery_status'] === 'success') {
        $groupedBills[$sid]['success_count']++;
    }
}

$totalSales = array_sum(array_column($salesDetails, 'Total_Price'));
$totalQty   = array_sum(array_column($salesDetails, 'QTY'));

$flashMsg = '';
if (isset($_GET['msg'])) {
    $flashMsg = match($_GET['msg']) {
        'added'   => '✅ ເພີ່ມຂໍ້ມູນສຳເລັດ!',
        'updated' => '✏️ ແກ້ໄຂຂໍ້ມູນສຳເລັດ!',
        'deleted' => '🗑️ ລຶບຂໍ້ມູນສຳເລັດ!',
        'status_updated' => '🚚 ອັບເດດສະຖານະການສົ່ງສຳເລັດ!',
        'error_no_column' => '⚠️ ບໍ່ສາມາດປ່ຽນສະຖານະໄດ້',
        default   => ''
    };
}
?>

<style>
:root{
  --bg:#0d0d1a;--surface:#161628;--surface2:#1f1f36;--surface3:#252540;
  --orange:#ff9800;--orange2:#ff5722;--green:#00e676;--blue:#03a9f4;
  --red:#e53935;--text:#e0e0ff;--muted:#7878a0;
}
.pg{padding:24px;}
.summary-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:20px;}
.sum-card{background:linear-gradient(135deg,var(--surface),var(--surface2));border-radius:18px;padding:22px;text-align:center;color:var(--text);box-shadow:0 8px 24px rgba(0,0,0,.35);}
.sum-card i{font-size:28px;color:var(--orange);}
.sum-card h3{margin:8px 0 4px;font-size:1.5rem;color:var(--orange);}
.sum-card p{margin:0;font-size:.85rem;color:var(--muted);}

.bill-card {background:var(--surface); border-radius:20px; margin-bottom: 25px; box-shadow:0 10px 30px rgba(0,0,0,.3); overflow:hidden; border: 1px solid rgba(255,255,255,0.05);}
.bill-header {background: linear-gradient(135deg, var(--surface2), var(--surface3)); padding: 16px 22px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; border-bottom:1px solid rgba(255,255,255,.05);}
.bill-info h2 {margin:0; font-size:1.15rem; color:#fff;}
.bill-info span {font-size:0.85rem; color:var(--muted);}

.toolbar{padding:14px 16px; background:var(--surface2); display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:20px; border-radius:15px;}
.toolbar input{flex:1; min-width:180px; padding:10px 14px; border:none; border-radius:12px; background:var(--surface3); color:var(--text); outline:none;}

.btn{border:none; padding:8px 14px; border-radius:10px; cursor:pointer; font-size:.85rem; font-weight:600; display:inline-flex; align-items:center; gap:6px; text-decoration:none; transition:.2s;}
.btn-search{background:var(--orange); color:#fff;}
.btn-delete{background:var(--red); color:#fff; padding:6px 10px;}
.btn-bill{background:var(--blue); color:#fff;}
.btn-success-all{background:rgba(0,230,118,0.2); color:var(--green); border:1px solid var(--green);}
.btn-success-all:hover{background:var(--green); color:#000;}
.btn-pending-all{background:rgba(255,152,0,0.2); color:var(--orange); border:1px solid var(--orange);}
.btn-pending-all:hover{background:var(--orange); color:#000;}
.btn-cancel{background:var(--surface3); color:var(--text);}
.action-btns{display:flex; gap:4px;}

.tbl-wrap{overflow-x:auto;}
table{width:100%; border-collapse:collapse;}
thead{background:rgba(255,255,255,0.02);}
th{padding:12px; color:var(--muted); text-align:left; font-size:.8rem; text-transform:uppercase;}
td{padding:12px; color:var(--text); border-bottom:1px solid rgba(255,255,255,.03); font-size:.85rem;}

.badge-status { padding:3px 8px; border-radius:20px; font-size:0.7rem; font-weight:bold; text-decoration:none; display:inline-block;}
.status-pending { background: rgba(255,152,0,0.15); color: var(--orange); border: 1px solid var(--orange); }
.status-success { background: rgba(0,230,118,0.15); color: var(--green); border: 1px solid var(--green); }

.prod-info{display:flex; align-items:center; gap:8px;}
.prod-img{width:40px; height:40px; border-radius:8px; overflow:hidden; background:var(--surface3); display:flex; align-items:center; justify-content:center;}
.prod-img img{width:100%; height:100%; object-fit:cover;}
.prod-name{color:#fff; font-weight:600;}
.prod-unit{color:var(--muted); font-size:.75rem;}

.bill-summary-bar { background:rgba(255,255,255,0.01); padding:12px 22px; display:flex; justify-content:flex-end; gap:25px; font-size:0.9rem; border-top:1px solid rgba(255,255,255,0.03);}
.flash{padding:13px 18px; border-radius:12px; margin-bottom:16px; background:rgba(0,230,118,.15); color:var(--green); border:1px solid rgba(0,230,118,.3); font-weight:600;}
</style>

<div class="pg">
<?php if ($flashMsg): ?>
   <div class="flash"><?= $flashMsg ?></div>
<?php endif; ?>

<div class="summary-grid">
   <div class="sum-card"><i class="bi bi-box-seam"></i><h3><?= count($salesDetails) ?></h3><p>ລາຍການທັງໝົດ</p></div>
   <div class="sum-card"><i class="bi bi-cash-stack"></i><h3><?= number_format($totalSales) ?></h3><p>ຍອດຂາຍລວມ</p></div>
   <div class="sum-card"><i class="bi bi-cart-check"></i><h3><?= number_format($totalQty) ?></h3><p>ຈຳນວນທີ່ຂາຍ</p></div>
</div>

<div class="toolbar">
     <form method="GET" style="display:contents;">
        <input type="text" name="search" placeholder="🔍 ຄົ້ນຫາເລກບິນ, ສິນຄ້າ, ພະນັກງານ, ລູກຄ້າ..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-search">ຄົ້ນຫາ</button>
        <?php if ($search || $sales_id_filter): ?>
            <a href="sales_detail.php" class="btn btn-cancel">🔄 ລ້າງການຄົ້ນຫາ</a>
        <?php endif; ?>
     </form>
</div>

<?php if ($groupedBills): ?>
   <?php foreach ($groupedBills as $bill): ?>
   <div class="bill-card">
      <div class="bill-header">
         <div class="bill-info">
            <h2><i class="bi bi-receipt"></i> ໃບບິນເລກທີ: <b style="color:var(--orange);">#<?= $bill['Sales_ID'] ?></b></h2>
            <span><i class="bi bi-person"></i> ລູກຄ້າ: <b><?= htmlspecialchars($bill['Customer_Name']) ?></b> | <i class="bi bi-calendar3"></i> ວັນທີ: <?= date('d/m/Y H:i', strtotime($bill['Sales_D_Date'])) ?></span>
         </div>
         <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            
            <?php 
               $is_all_success = ($bill['success_count'] === count($bill['items']));
               if ($is_all_success): 
            ?>
               <a href="sales_detail.php?bill_id=<?= $bill['Sales_ID'] ?>&update_full_bill=pending<?= $sales_id_filter ? '&Sales_ID='.$sales_id_filter : '' ?>" 
                  class="btn btn-pending-all" onclick="return confirm('ຕ້ອງການປ່ຽນທັງບິນເປັນ ກຳລັງດຳເນີນການ ບໍ່?')" title="ຄລິກເພື່ອປ່ຽນທັງບິນ">
                  ✔️ ສົ່ງສຳເລັດທັງບິນ (ກົດເພື່ອແກ້ໄຂ)
               </a>
            <?php else: ?>
               <a href="sales_detail.php?bill_id=<?= $bill['Sales_ID'] ?>&update_full_bill=success<?= $sales_id_filter ? '&Sales_ID='.$sales_id_filter : '' ?>" 
                  class="btn btn-success-all" onclick="return confirm('ຢືນຢັນອັບເດດທຸກລາຍການໃນບິນນີ້ໃຫ້ ສົ່ງສຳເລັດ?')" title="ກົດເທື່ອດຽວສຳເລັດທັງບິນ">
                  ⏳ ດຳເນີນການ (ກົດໃຫ້ສຳເລັດທັງບິນ)
               </a>
            <?php endif; ?>

            <a href="sales_detail_report.php?Sales_ID=<?= $bill['Sales_ID'] ?>" class="btn btn-bill" title="ເບິ່ງໃບບິນ">🧾 ພິມບິນ</a>
         </div>
      </div>

      <div class="tbl-wrap">
         <table>
            <thead>
               <tr>
                  <th>ID </th>
                  <th>ສິນຄ້າ</th>
                  <th style="text-align:center;">ຈຳນວນ</th>
                  <th>ລາຄາ/ໜ່ວຍ</th>
                  <th>ລວມ</th>
                  <th>ສະຖານະສົ່ງ</th>
                  <th>ຂົນສົ່ງ</th>
                  <th>ສະຖານທີ່ຈັດສົ່ງ</th>
                  <th style="text-align:center;">ຈັດການ</th>
               </tr>
            </thead>
            <tbody>
            <?php foreach ($bill['items'] as $item): ?>
            <tr>
               <td><span style="color:var(--muted);">#<?= $item['SalesDetail_ID'] ?></span></td>
               <td>
                  <div class="prod-info">
                     <div class="prod-img">
                        <?php if (!empty($item['image'])): ?>
                           <img src="../uploads/products/<?= htmlspecialchars($item['image']) ?>">
                        <?php else: ?>
                           <i class="bi bi-image" style="color:var(--muted);"></i>
                        <?php endif; ?>
                     </div>
                     <div>
                        <div class="prod-name"><?= htmlspecialchars($item['Pro_name']) ?></div>
                        <div class="prod-unit"><?= htmlspecialchars($item['Unit']) ?></div>
                     </div>
                  </div>
               </td>
               <td style="text-align:center;"><span style="background:var(--orange); color:#fff; padding:3px 8px; border-radius:12px; font-weight:bold; font-size:0.8rem;"><?= $item['QTY'] ?></span></td>
               <td style="color:var(--green); font-weight:600;"><?= number_format($item['UnitPrice']) ?></td>
               <td style="color:var(--blue); font-weight:600;"><?= number_format($item['Total_Price']) ?></td>
               <td>
                     <?php
                        $status_url = "sales_detail.php?sd_id=".$item['SalesDetail_ID'];
                        if($sales_id_filter) $status_url .= "&Sales_ID=".$sales_id_filter;
                     ?>
                     <?php if ($item['delivery_status'] === 'success'): ?>
                        <a href="<?= $status_url ?>&update_status=pending" class="badge-status status-success">✔️ ສຳເລັດ</a>
                     <?php else: ?>
                        <a href="<?= $status_url ?>&update_status=success" class="badge-status status-pending">⏳ ດຳເນີນການ</a>
                     <?php endif; ?>
               </td>
               <td><?= htmlspecialchars($staff_list[$item['Shipper'] ?? ''] ?? ($item['Shipper'] ?: '-')) ?></td>
               <td><span style="color: var(--muted); font-size: 0.8rem;"><?= htmlspecialchars($item['Delivery_location'] ?? '-') ?></span></td>
               <td style="text-align:center;">
                  <div class="action-btns" style="justify-content:center;">
                     <!-- ປຸ່ມແກ້ໄຂຖືກລຶບອອກແລ້ວ -->
                     <?php
                        $del_url = "sales_detail.php?delete=".$item['SalesDetail_ID'];
                        if($sales_id_filter) $del_url .= "&Sales_ID=".$sales_id_filter;
                     ?>
                     <a href="<?= $del_url ?>" class="btn btn-delete" onclick="return confirm('ຢືນຢັນລຶບ?')" title="ລຶບ"><i class="bi bi-trash"></i></a>
                  </div>
               </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
         </table>
      </div>
      <div class="bill-summary-bar">
         <span>ຈຳນວນລວມ: <b style="color:var(--orange); font-size:1.05rem;"><?= number_format($bill['bill_qty']) ?></b> ຊິ້ນ</span>
         <span>ຍອດລວມບິນນີ້: <b style="color:var(--blue); font-size:1.05rem;"><?= number_format($bill['bill_total']) ?></b> ກີບ</span>
      </div>
   </div>
   <?php endforeach; ?>
<?php else: ?>
   <div class="bill-card" style="padding:60px; text-align:center; color:var(--muted);">
      <i class="bi bi-inbox" style="font-size:55px;"></i><h4>ບໍ່ມີຂໍ້ມູນໃບບິນ</h4>
   </div>
<?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>