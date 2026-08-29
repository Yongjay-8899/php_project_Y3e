<?php
/* ═══════════════════════════════════════════
    1. ສ່ວນຮັບຄ່າ AJAX POST ເພື່ອບັນທຶກອັດຕະໂນມັດ (Auto-Save)
    ⚠️ ຄໍລຳ Shipper / Delivery_location ຢູ່ໃນຕາຕະລາງ salesdetail (ຕໍ່ລາຍການສິນຄ້າ)
       ບໍ່ແມ່ນ delivery_address / delivery_staff_id ໃນ sales (ບໍ່ມີຄໍລຳນີ້)
       ດັ່ງນັ້ນເມື່ອບັນທຶກ, ຈະອັບເດດໃຫ້ທຸກລາຍການສິນຄ້າຂອງບິນດຽວກັນ (Sales_ID)
═══════════════════════════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'auto_save_delivery') {
    include '../includes/db.php';
    header('Content-Type: application/json');

    $sales_id = (int)($_POST['Sales_ID'] ?? 0);
    $field = $_POST['field'] ?? '';
    $value = $_POST['value'] ?? '';

    // ແປງຊື່ຟີລຈາກ Frontend (ຄົງຊື່ເດີມໄວ້ເພື່ອບໍ່ຕ້ອງແກ້ JS) ໃຫ້ກົງກັບຄໍລຳຈິງໃນ salesdetail
    $field_map = [
        'delivery_address'  => 'Delivery_location',
        'delivery_staff_id' => 'Shipper',
    ];

    if (!isset($field_map[$field])) {
        echo json_encode(['success' => false, 'message' => 'ຊື່ຟີລບໍ່ຖືກຕ້ອງ']);
        exit;
    }

    if ($sales_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ເລກບິນບໍ່ຖືກຕ້ອງ']);
        exit;
    }

    $db_column = $field_map[$field];

    try {
        // ອັບເດດທຸກລາຍການສິນຄ້າ (SalesDetail) ທີ່ຢູ່ໃນບິນດຽວກັນ
        $stmt = $pdo->prepare("UPDATE salesdetail SET {$db_column} = ? WHERE Sales_ID = ?");
        $stmt->execute([$value, $sales_id]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

/* ═══════════════════════════════════════════
    2. ສ່ວນການດຶງຂໍ້ມູນຫຼັກ (FETCH DATA)
═══════════════════════════════════════════ */
include '../includes/db.php';

$sales_id = (int)($_GET['Sales_ID'] ?? 0);

if (!$sales_id) {
    die('ບໍ່ພົບເລກບິນ (Sales_ID) ທີ່ຕ້ອງການ');
}

// ດຶງຂໍ້ມູນບິນ (ບໍ່ອີງໃສ່ delivery_address / delivery_staff_id ຈາກ sales ອີກຕໍ່ໄປ)
$stmtSales = $pdo->prepare("
    SELECT s.*, 
           c.Cus_ID AS Customer_Identifier, 
           c.Full_name AS Customer_Name, 
           c.Address AS Customer_Address,
           c.Number AS Customer_Tel
    FROM sales s
    LEFT JOIN customer c ON s.Cus_ID = c.Cus_ID
    WHERE s.Sales_ID = ?
");
$stmtSales->execute([$sales_id]);
$sale = $stmtSales->fetch(PDO::FETCH_ASSOC);

if (!$sale) {
    die('ບໍ່ພົບຂໍ້ມູນບິນ #' . $sales_id);
}

$stmtItems = $pdo->prepare("
    SELECT sd.*, p.Pro_name, p.Unit, p.Image, e.Full_name AS Employee_Name
    FROM salesdetail sd
    LEFT JOIN products p ON sd.Pro_ID = p.Pro_ID
    LEFT JOIN employee e ON sd.Em_ID  = e.Em_ID
    WHERE sd.Sales_ID = ?
    ORDER BY sd.SalesDetail_ID ASC
");
$stmtItems->execute([$sales_id]);
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

$grandTotal = array_sum(array_column($items, 'Total_Price'));
$totalQty   = array_sum(array_column($items, 'QTY'));

$saleDate  = $sale['Sales_Date'] ?? ($items[0]['Sales_D_Date'] ?? date('Y-m-d H:i:s'));
$employee  = $items[0]['Employee_Name'] ?? '-';

// ຂໍ້ມູນຈັດສົ່ງ: ໃຊ້ຈາກລາຍການສິນຄ້າລາຍການທຳອິດຂອງບິນ (ທຸກລາຍການໃນບິນດຽວກັນຈະຄ່າດຽວກັນ)
$saved_address  = $items[0]['Delivery_location'] ?? '';
$saved_staff_id = $items[0]['Shipper'] ?? '';

// ລາຍຊື່ພະນັກງານຂົນສົ່ງ (ຕ້ອງກົງກັບ sales.php ແລະ sales_detail.php)
$staff_list = [
    1 => 'ດິກ',
    2 => 'ເລ່ຍ',
    3 => 'ລາ',
    4 => 'ຕົ້ນ',
];
?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ໃບສົ່ງເຄື່ອງ - INV-<?= str_pad($sales_id, 5, '0', STR_PAD_LEFT) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@300;400;600;700&family=Phetsarath&display=swap');

body {
    font-family: "Noto Sans Lao", "Phetsarath", sans-serif;
    margin: 0;
    padding: 0;
    background: #f1f5f9;
    color: #111111;
    font-size: 15px;
}

* { box-sizing: border-box; }

.print-action {
    display: flex;
    justify-content: center;
    gap: 12px;
    padding: 15px;
    background: #ffffff;
    position: sticky;
    top: 0;
    z-index: 999;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.btn-back, .btn-print {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 42px;
    text-decoration: none;
    color: white;
    border: none;
    padding: 0 24px;
    font-size: 15px;
    font-family: inherit;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-print { background: #0056b3; }
.btn-print:hover { background: #004085; }
.btn-back { background: #dc3545; }
.btn-back:hover { background: #bd2130; }

/* ═══════════════════════════════════════════
    CONTAINER LAYOUT (SCREEN VIEW)
═══════════════════════════════════════════ */
.container {
    width: 210mm;
    min-height: 297mm;
    margin: 20px auto;
    padding: 30px 35px;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.main-content {
    flex-grow: 1;
}

.invoice-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 2px solid #0056b3;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.shop-info h2 { margin: 0 0 6px 0; font-size: 24px; color: #0056b3; font-weight: 700; }
.shop-info p { margin: 4px 0; color: #334155; font-size: 14px; }
.invoice-title-block { text-align: right; }
.invoice-title { font-size: 26px; font-weight: 700; color: #0056b3; line-height: 1.2; }

.info-section {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    gap: 15px;
}
.card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 15px;
    flex: 1;
}
.card-title {
    font-weight: 700;
    color: #0056b3;
    margin-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 5px;
    font-size: 15px;
}
.info-grid { display: grid; grid-template-columns: auto 1fr; gap: 8px 12px; font-size: 14.5px; align-items: center; }
.info-label { color: #64748b; font-weight: 600; }
.info-value { color: #0f172a; font-weight: 500; }

.form-control {
    width: 100%;
    padding: 6px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    font-family: inherit;
    font-size: 14px;
}
.editable-text {
    cursor: pointer;
    padding: 2px 6px;
    border-radius: 4px;
    display: inline-block;
    min-width: 160px;
    border-bottom: 1px dashed #cbd5e1;
}
.editable-text:hover { background-color: #f1f5f9; border-bottom: 1px dashed #0056b3; }
.text-placeholder { color: #94a3b8; font-style: italic; }

.product-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}
.product-table th {
    background-color: #0056b3;
    color: #fff;
    font-weight: 600;
    padding: 10px 12px;
    font-size: 14.5px;
}
.product-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
    vertical-align: middle;
}
.product-table tbody tr:nth-child(even) { background-color: #f8fafc; }

.prod-container { display: flex; align-items: center; gap: 12px; }
.prod-img-box {
    width: 45px;
    height: 45px;
    border-radius: 4px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.prod-img-box img { width: 100%; height: 100%; object-fit: cover; }
.no-img-icon { color: #94a3b8; font-size: 18px; }

.text-right { text-align: right; }
.text-center { text-align: center; }

.summary-section { display: flex; justify-content: flex-end; margin-bottom: 25px; }
.total-box {
    background: #e0f2fe;
    border: 1px solid #bae6fd;
    border-radius: 6px;
    padding: 12px 24px;
    font-size: 18px;
    font-weight: 700;
    color: #0369a1;
    min-width: 260px;
}

.invoice-footer { 
    margin-top: auto; 
    font-size: 13.5px;
    border-top: 1px dashed #cbd5e1;
    padding-top: 15px;
}
.signature-section { display: flex; justify-content: space-between; margin-top: 25px; }
.sig-block { text-align: center; width: 220px; }
.sig-line { border-bottom: 1px dashed #94a3b8; margin-bottom: 8px; height: 45px; }
.sig-label { color: #334155; font-weight: 600; }

/* ═══════════════════════════════════════════
    CSS ສຳລັບການພິມ (DYNAMIC PRINT PAGE)
═══════════════════════════════════════════ */
@media print {
    @page {
        size: A4 portrait;
        margin: 10mm 10mm; /* ເພີ່ມຂອບເລັກນ້ອຍກັນເຄື່ອງພິມກິນຂອບ */
    }
    html, body {
        background: #fff !important;
        color: #000 !important;
        font-size: 13.5px;
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }
    .print-action, .form-control { 
        display: none !important; 
    } 
    .editable-text { 
        border: none !important; 
        padding: 0 !important; 
        background: transparent !important; 
        display: inline-block !important;
    }
    .text-placeholder {
        display: none !important;
    }
    
    /* 💡 ຈຸດສຳຄັນ: ໃຊ້ min-height: 277mm (ບໍ່ແມ່ນ height ຕາຍຕົວ) 
       ເພື່ອໃຫ້ຮອງຮັບທັງບິນສັ້ນ (ໜ້າດຽວ Footer ຢູ່ລຸ່ມ) ແລະ ບິນຍາວ (ໄຫຼໄປໜ້າ 2 ອັດຕະໂນມັດ)
    */
    .container {
        width: 100% !important;
        max-width: 100% !important;
        min-height: 275mm !important; 
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
    }
    
    .invoice-header {
        margin-bottom: 12px !important;
        padding-bottom: 8px !important;
    }
    .info-section {
        margin-bottom: 12px !important;
        gap: 10px !important;
    }
    .card {
        padding: 10px !important;
        background: #ffffff !important;
        border: 1px solid #b8c2cc !important;
    }
    
    .product-table {
        margin-bottom: 12px !important;
    }
    .product-table th {
        background-color: #0056b3 !important;
        color: #ffffff !important;
        padding: 6px 10px !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .product-table td {
        padding: 6px 10px !important;
        border-bottom: 1px solid #b8c2cc !important;
    }
    .prod-img-box {
        width: 38px !important;
        height: 38px !important;
        border: 1px solid #b8c2cc !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .summary-section {
        margin-bottom: 15px !important;
    }
    .total-box {
        padding: 8px 16px !important;
        font-size: 16px !important;
        background: #e0f2fe !important;
        border: 1px solid #bae6fd !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .invoice-footer {
        margin-top: auto !important; /* ຍູ້ລົງລຸ່ມສຸດ ຖ້າເນື້ອຫາບໍ່ເກີນໜ້າ */
        font-size: 12px !important;
        page-break-inside: avoid; /* ບັງຄັບບໍ່ໃຫ້ແຍກໜ້າ ຫຼື ຫັກເຄິ່ງຢູ່ໃນກຸ່ມລາຍເຊັນ */
    }
    .signature-section {
        margin-top: 15px !important;
    }
    .sig-block {
        width: 200px !important;
    }
    .sig-line {
        height: 35px !important;
    }
}
</style>
</head>
<body>

<div class="print-action">
    <a href="sales_detail.php" class="btn-back">
        <i class="bi bi-arrow-left"></i> ກັບຄືນ
    </a>
    <button class="btn-print" onclick="window.print()">
        <i class="bi bi-printer"></i> ພິມໃບບິນ (Print A4)
    </button>
</div>

<div class="container">
    <div class="main-content">
        <div class="invoice-header">
            <div class="shop-info">
                <h2>ຮ້ານ ບຸນຫຼາຍ ຂາຍວັດສະດຸກໍ່ສ້າງ</h2>
                <p>ຈຳໜ່າຍ ກະເບື້ອງກາຊ້າງ, ຊີແພັກໂມເນຍ ກາຊ້າງ, ເພຣດທິດ SCG, EXCELLA ລຸ້ນ ເຊລຣ່າມິກ, ຫຼັງຄາບ້ານຄົບວົງຈອນ</p>
                <p>ບ້ານທົ່ງປົ່ງ, ເມືອງສີໂຄດຕະບອງ, ນະຄອນຫຼວງວຽງຈັນ</p>
                <p>ໂທ: 020 55 668 868, 020 55 526 478</p>
            </div>
            <div class="invoice-title-block">
                <div class="invoice-title">ໃບຂາຍສິນຄ້າ / ໃບສັ່ງຈອງ </div>
            </div>
        </div>

        <div class="info-section">
            <div class="card">
                <div class="card-title">| <b><b>ຂໍ້ມູນລູກຄ້າ / Customer</b></b></div>
                <div class="info-grid">
                    <span class="info-label">ID ລູກຄ້າ:</span>
                    <span class="info-value" style="font-weight: bold; color: #0056b3;">
                        <?php 
                        $cust_id = $sale['Customer_Identifier'] ?? 0;
                        echo ($cust_id > 0) ? 'CUS-' . str_pad($cust_id, 5, '0', STR_PAD_LEFT) : 'ລູກຄ້າທົ່ວໄປ';
                        ?>
                    </span>

                    <span class="info-label">ຊື່ລູກຄ້າ:</span>
                    <span class="info-value" style="font-weight: 600;">
                        <?= htmlspecialchars(!empty($sale['Customer_Name']) ? $sale['Customer_Name'] : 'ລູກຄ້າທົ່ວໄປ') ?>
                    </span>

                    <span class="info-label">ທີ່ຢູ່:</span>
                    <span class="info-value"><?= htmlspecialchars($sale['Customer_Address'] ?? '-') ?></span>

                    <span class="info-label">ເບີໂທ:</span>
                    <span class="info-value"><?= htmlspecialchars($sale['Customer_Tel'] ?? '-') ?></span>
                    
                    <span class="info-label">ບ່ອນຈັດສົ່ງ:</span>
                    <span class="info-value">
                        <span id="address-text" class="editable-text <?= empty($saved_address) ? 'text-placeholder' : '' ?>" onclick="enableEditAddress()">
                            <?= !empty($saved_address) ? htmlspecialchars($saved_address) : 'ກົດເພື່ອປ້ອນສະຖານທີ່ຈັດສົ່ງ...' ?>
                        </span>
                        <input type="text" id="address-input" class="form-control" style="display:none;" value="<?= htmlspecialchars($saved_address) ?>" onblur="saveAddress(<?= $sales_id ?>)" onkeypress="if(event.key === 'Enter') saveAddress(<?= $sales_id ?>)">
                    </span>
                </div>
            </div>

            <div class="card">
                <div class="card-title">| <b><b><b><b>ຂໍ້ມູນໃບບິນ / Invoice Details</b></b></b></b></div>
                <div class="info-grid">
                    <span class="info-label">ເລກທີບິນ:</span>
                    <span class="info-value" style="font-weight: bold; color: #0056b3;">INV-<?= str_pad($sales_id, 5, '0', STR_PAD_LEFT) ?></span>

                    <span class="info-label">ວັນທີຂາຍ:</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($saleDate)) ?></span>
                    
                    <span class="info-label">ເວລາພິມ:</span>
                    <span class="info-value"><?= date('d/m/Y H:i:s') ?></span>

                    <span class="info-label">ຜູ້ສົ່ງເຄື່ອງ:</span>
                    <span class="info-value">
                        <?php
                        $selected_staff_name = 'ເລືອກພະນັກງານສົ່ງ...';
                        if (!empty($saved_staff_id) && isset($staff_list[(int)$saved_staff_id])) {
                            $selected_staff_name = $staff_list[(int)$saved_staff_id];
                        }
                        ?>
                        <span id="staff-text" class="editable-text <?= empty($saved_staff_id) ? 'text-placeholder' : '' ?>" onclick="enableEditStaff()">
                            <?= htmlspecialchars($selected_staff_name) ?>
                        </span>
                        <select id="delivery_staff" class="form-control" style="display:none;" onchange="saveStaff(<?= $sales_id ?>)" onblur="lockStaffSelect()">
                            <option value="">-- ເລືອກພະນັກງານສົ່ງ --</option>
                            <?php foreach ($staff_list as $sid => $sname): ?>
                                <option value="<?= $sid ?>" <?= ((int)$sid === (int)$saved_staff_id) ? 'selected' : '' ?>><?= htmlspecialchars($sname) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </span>

                    <span class="info-label">ພະນັກງານຂາຍ:</span>
                    <span class="info-value"><?= htmlspecialchars($employee) ?></span>
                </div>
            </div>
        </div>

        <table class="product-table">
            <thead>
                <tr>
                    <th width="6%" class="text-center">ລຳດັບ</th>
                    <th style="text-align: left;">ລາຍການສິນຄ້າ</th>
                    <th width="10%" class="text-center">ຈຳນວນ</th>
                    <th width="10%" class="text-center">ໜ່ວຍ</th>
                    <th width="16%" class="text-right">ລາຄາ/ໜ່ວຍ</th>
                    <th width="18%" class="text-right">ລວມ (ກີບ)</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($items): $i = 1; foreach ($items as $item): ?>
                <tr>
                    <td class="text-center" style="color: #64748b; font-weight: 600;"><?= $i++ ?></td>
                    <td>
                        <div class="prod-container">
                            <div class="prod-img-box">
                                <?php if (!empty($item['Image']) && file_exists("../uploads/products/" . $item['Image'])): ?>
                                    <img src="../uploads/products/<?= htmlspecialchars($item['Image']) ?>" alt="Product">
                                <?php else: ?>
                                    <i class="bi bi-image no-img-icon"></i>
                                <?php endif; ?>
                            </div>
                            <span style="font-weight: 600;"><?= htmlspecialchars($item['Pro_name'] ?? '-') ?></span>
                        </div>
                    </td>
                    <td class="text-center" style="font-weight: 700; font-size: 15px;"><?= (int)$item['QTY'] ?></td>
                    <td class="text-center"><?= htmlspecialchars($item['Unit'] ?? '-') ?></td>
                    <td class="text-right"><?= number_format($item['UnitPrice'], 2) ?></td>
                    <td class="text-right" style="font-weight: 700;"><?= number_format($item['Total_Price'], 2) ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center">ບໍ່ມີລາຍການສິນຄ້າ</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="summary-section">
            <div class="total-box">
                <div style="display: flex; justify-content: space-between;">
                    <span>ຍອດລວມທັງໝົດ:</span>
                    <span><?= number_format($grandTotal, 2) ?> ₭</span>
                </div>
            </div>
        </div>
    </div>

    <div class="invoice-footer">
        <p style="text-align: center; font-weight: 700; color: #0056b3; margin-bottom: 20px;">
            <i class="bi bi-gift-fill"></i> ນຳບິນຊື້ຫຼັງຄາມາແລກຊື້ສີ TOA ພາຍໃນ 90 ວັນ ມີສ່ວນຫຼຸດ 5-10%
        </p>
        <div style="display:flex; justify-content:space-between; color: #475569;">
            <p>ວັນທີ.......ເດືອນ.......ປີ........</p>
            <p>ວັນທີ.......ເດືອນ.......ປີ........</p>
        </div>
        <div class="signature-section">
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-label">ຜູ້ສົ່ງສິນຄ້າ / ຜູ້ຂາຍ</div>
            </div>
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-label">ຜູ້ຮັບສິນຄ້າ / ຜູ້ຊື້</div>
            </div>
        </div>
        <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #64748b; border-top: 1px dashed #cbd5e1; padding-top: 8px; margin-bottom: 0;">
            ສິນຄ້າສາມາດນຳມາປ່ຽນຄືນໄດ້ພາຍໃນ 30 ວັນ (ຂໍພຽງສິນຄ້າສະພາບເດີມ) ຂໍຂອບໃຈ
        </p>
    </div>
</div>

<script>
function enableEditAddress() {
    document.getElementById('address-text').style.display = 'none';
    const input = document.getElementById('address-input');
    input.style.display = 'block';
    input.focus();
}

function saveAddress(salesId) {
    const input = document.getElementById('address-input');
    const text = document.getElementById('address-text');
    const val = input.value.trim();
    
    if(val !== "") {
        text.innerText = val;
        text.classList.remove('text-placeholder');
    } else {
        text.innerText = 'ກົດເພື່ອປ້ອນສະຖານທີ່ຈັດສົ່ງ...';
        text.classList.add('text-placeholder');
    }
    
    input.style.display = 'none';
    text.style.display = 'inline-block';
    
    sendDataToDatabase(salesId, 'delivery_address', val);
}

function enableEditStaff() {
    document.getElementById('staff-text').style.display = 'none';
    const select = document.getElementById('delivery_staff');
    select.style.display = 'block';
    select.focus();
}

function saveStaff(salesId) {
    const select = document.getElementById('delivery_staff');
    const text = document.getElementById('staff-text');
    const val = select.value;
    
    if(val !== "") {
        text.innerText = select.options[select.selectedIndex].text;
        text.classList.remove('text-placeholder');
    } else {
        text.innerText = 'ເລືອກພະນັກງານສົ່ງ...';
        text.classList.add('text-placeholder');
    }
    
    lockStaffSelect();
    sendDataToDatabase(salesId, 'delivery_staff_id', val);
}

function lockStaffSelect() {
    setTimeout(() => {
        document.getElementById('delivery_staff').style.display = 'none';
        document.getElementById('staff-text').style.display = 'inline-block';
    }, 250);
}

function sendDataToDatabase(salesId, fieldName, fieldValue) {
    const formData = new FormData();
    formData.append('action', 'auto_save_delivery');
    formData.append('Sales_ID', salesId);
    formData.append('field', fieldName);
    formData.append('value', fieldValue);
    
    fetch('', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(d => { 
        if(!d.success) console.error(d.message); 
    })
    .catch(e => console.error(e));
}
</script>
</body>
</html>