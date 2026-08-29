<?php
$page_title = "ລາຍງານການນຳສິນຄ້າເຂົ້າຮ້ານ";

include '../includes/header.php';
include '../includes/db.php';

/* =========================
    ຄົ້ນຫາ ແລະ ກອງຂໍ້ມູນ (SEARCH & DATE FILTER)
========================= */
$search = $_GET['search'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// ກໍລະນີກົດປຸ່ມ "ວັນນີ້" ໃຫ້ກຳນົດຄ່າວັນທີເປັນວັນປະຈຸບັນ
if (isset($_GET['filter_today']) && $_GET['filter_today'] == '1') {
    $date_from = date('Y-m-d');
    $date_to = date('Y-m-d');
    $search = ''; // ລ້າງຄ່າຄົ້ນຫາອອກເພື່ອໃຫ້ເຫັນສະເພາະມື້ນີ້
}

/* =========================
    ດຶງຂໍ້ມູນການນຳເຂົ້າ + ເຊື່ອມໂຍງສິນຄ້າ
========================= */
$sql = "
    SELECT b.*, s.Full_name AS Supplier_name
    FROM buy b
    LEFT JOIN supplier s ON b.Sup_ID = s.Sup_ID
    WHERE 1=1
";
$params = [];

// ເງື່ອນໄຂການຄົ້ນຫາ (Search)
if (!empty($search)) {
    $sql .= " AND (b.Buy_ID LIKE ? OR b.Pro_name LIKE ? OR s.Full_name LIKE ? OR b.Date LIKE ?)";
    $searchTerm = "%$search%";
    array_push($params, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
}

// ເງື່ອນໄຂຊ່ວງວັນທີ (Date Range Filter)
if (!empty($date_from) && !empty($date_to)) {
    // ກອງຕາມຊ່ວງວັນທີ (ຕັດເອົາສະເພາະສ່ວນວັນທີ ຫາກໃນ Database ເກັບແບບ DATETIME)
    $sql .= " AND DATE(b.Date) BETWEEN ? AND ?";
    array_push($params, $date_from, $date_to);
} elseif (!empty($date_from)) {
    $sql .= " AND DATE(b.Date) >= ?";
    array_push($params, $date_from);
} elseif (!empty($date_to)) {
    $sql .= " AND DATE(b.Date) <= ?";
    array_push($params, $date_to);
}

$sql .= " ORDER BY b.Buy_ID DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$imports = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
    ຄິດໄລ່ມູນຄ່າລວມທັງໝົດ (TOTAL REPORT AMOUNT)
========================= */
$totalReportAmount = 0;
$totalReportQTY = 0;
foreach($imports as $row){
    $price = (float)($row['Pro_price'] ?? 0);
    $qty = (float)($row['QTY'] ?? 0);
    $totalReportAmount += ($price * $qty);
    $totalReportQTY += $qty;
}
?>

<style>
/* =========================
    ✨ WEB SCREEN DESIGN (ສີກົມທ່າເຂັ້ມ ໂທນດຽວກັນທັງລະບົບ)
========================= */
body {
    background: #0b1120 !important; 
    color: #e2e8f0;
}
.report-page { color: #e2e8f0; }

.report-card {
    background: #0b1120 !important;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    box-shadow: 0 15px 35px rgba(0,0,0,.25);
}
.report-card .card-body { padding: 32px; }

/* ກ່ອງສະຫຼຸບຍອດ */
.summary-box {
    border-radius: 20px;
    padding: 24px;
    color: #fff;
    box-shadow: 0 15px 35px rgba(0,0,0,.3);
    border: 1px solid rgba(255,255,255,.05);
}
.summary-box h6 { opacity: .85; margin-bottom: 8px; font-size: 14px; color: #9ca3af; }
.summary-box h2 { font-weight: 800; margin: 0; font-size: 28px; }

.bg-grad-blue { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
.bg-grad-emerald { background: linear-gradient(135deg, #10b981, #047857); }

/* ຟອມຄົ້ນຫາ */
.report-form .form-control, .report-form .form-select {
    background: #1f2937 !important;
    border: 1px solid rgba(255,255,255,.08);
    color: #fff !important;
    border-radius: 12px;
    padding: 12px 16px;
}
.report-form .form-control::placeholder { color: #6b7280; }
.report-form label { color: #9ca3af; font-size: 13px; margin-bottom: 5px; }

.btn-search-custom {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    padding: 0 24px;
}
.btn-search-custom:hover { background: #1d4ed8; color: #fff; }

.btn-today-custom {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    padding: 12px 20px;
}
.btn-today-custom:hover { background: #7c3aed; color: #fff; }

.btn-reset-custom {
    background: #374151;
    color: #fff;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    padding: 12px 20px;
}
.btn-reset-custom:hover { background: #4b5563; color: #fff; }

/* 🛠️ TABLE STYLE */
.report-table {
    color: #fff !important;
    margin-bottom: 0;
    background-color: #0b1120 !important;
}
.report-table thead th {
    background: #1f2937 !important; 
    color: #9ca3af !important;
    border-bottom: 2px solid rgba(255,255,255,.05) !important;
    font-weight: 600;
    padding: 16px;
}
.report-table td {
    border-color: rgba(255, 255, 255, 0.05) !important;
    padding: 16px;
    vertical-align: middle;
    color: #e2e8f0 !important;
    background-color: transparent !important;
}
.report-table tbody tr:hover { background-color: rgba(255, 255, 255, 0.03) !important; }

/* ຮູບພາບສິນຄ້າ */
.img-box { width: 55px; height: 55px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,.1); }
.report-no-img { width: 55px; height: 55px; background: #374151; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; color: #9ca3af; }

.import-id-text { color: #9ca3af !important; font-size: 13px; }
.price-text { color: #e2e8f0; }
.total-text { color: #34d399 !important; font-weight: 800; }
.badge-unit { background-color: rgba(156, 163, 175, 0.15); color: #9ca3af; border: 1px solid rgba(156, 163, 175, 0.3); }

/* =========================
    ✨ A4 PRINT STYLES (ລະບົບປ່ຽນເປັນສີຂາວ-ດຳ ເວລາພິມ)
========================= */
@media print {
    @page {
        size: A4 landscape;
        margin: 12mm 10mm 12mm 10mm;
    }
    body {
        background: #ffffff !important;
        color: #000000 !important;
        font-family: "Phetsarath OT", "Noto Sans Lao", sans-serif !important;
        font-size: 12px !important;
    }
    .no-print { display: none !important; }
    .container-fluid { width: 100% !important; padding: 0 !important; margin: 0 !important; }
    
    .print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 25px;
        border-bottom: 2px solid #000000;
        padding-bottom: 10px;
    }
    .print-header h1 { font-size: 24px !important; font-weight: bold; color: #000 !important; margin: 0; }
    .print-header p { font-size: 13px !important; margin: 5px 0 0 0; color: #444 !important; }

    .row { display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; gap: 15px !important; margin-bottom: 20px !important; }
    .col-md-4 { flex: 1 !important; width: 50% !important; }
    
    .summary-box {
        background: #f8f9fa !important;
        color: #000000 !important;
        border: 1px dashed #6c757d !important;
        box-shadow: none !important;
        border-radius: 8px !important;
        padding: 12px !important;
    }
    .summary-box h6 { color: #495057 !important; font-size: 11px !important; margin-bottom: 5px; font-weight: bold; }
    .summary-box h2 { color: #000000 !important; font-size: 18px !important; font-weight: bold; }

    .report-card { background: #ffffff !important; border: none !important; box-shadow: none !important; }
    .report-table { background-color: #ffffff !important; color: #000000 !important; width: 100% !important; border-collapse: collapse !important; }
    
    .report-table thead th {
        background-color: #e9ecef !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
        padding: 6px !important;
        font-size: 12px !important;
    }
    
    .report-table td {
        color: #000000 !important;
        border: 1px solid #dee2e6 !important;
        padding: 6px !important;
        font-size: 11px !important;
        background-color: transparent !important;
    }
    
    .text-white, .price-text { color: #000000 !important; }
    .total-text { color: #000000 !important; font-weight: bold !important; }
    .badge-unit { color: #000000 !important; border: 1px solid #000 !important; background: none !important; }
    .img-box { width: 45px !important; height: 45px !important; border: 1px solid #aaa !important; }
    .report-no-img { width: 45px !important; height: 45px !important; border: 1px dashed #aaa !important; background: none !important; }
    .tfoot-total { background-color: #f8f9fa !important; font-weight: bold !important; }
}

.print-header { display: none; }
</style>

<div class="container-fluid py-4 report-page">

    <div class="print-header">
        <h1>ລາຍງານຂໍ້ມູນການນຳສິນຄ້າເຂົ້າຮ້ານ</h1>
        <p>
            <?php if(!empty($date_from) || !empty($date_to)): ?>
                ຊ່ວງວັນທີ: <?= !empty($date_from) ? date('d/m/Y', strtotime($date_from)) : 'ເລີ່ມຕົ້ນ' ?> ເຖິງ <?= !empty($date_to) ? date('d/m/Y', strtotime($date_to)) : 'ປັດຈຸບັນ' ?> | 
            <?php endif; ?>
            ວັນທີພິມລາຍງານ: <?= date('d/m/Y H:i') ?>
        </p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
        <div>
            <h2 class="fw-bold" style="color:#38bdf8;">
                <i class="bi bi-file-earmark-bar-graph-fill me-2"></i>
                ລາຍງານການນຳສິນຄ້າເຂົ້າຮ້ານ
            </h2>
            <p class="text-danger mb-0">
                ລາຍງານລາຍລະອຽດການສັ່ງຊື້ສິນຄ້າທັງໝົດ ຂໍ້ມູນຄົງຄັງ ແລະ ມູນຄ່າການນຳເຂົ້າຕາມຊ່ວງວັນທີ
            </p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-light fw-bold" style="border-radius:12px; padding: 10px 20px;">
            <i class="bi bi-printer-fill me-1"></i> ພິມລາຍງານ (Print A4)
        </button>
    </div>

    <!-- ກ່ອງສະຫຼຸບຍອດ -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="summary-box bg-grad-blue">
                <h6><i class="bi bi-receipt me-1 no-print"></i> ຈຳນວນລາຍການທັງໝົດ</h6>
                <h2><?= number_format(count($imports)) ?> <span>ລາຍການ</span></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-box bg-grad-emerald">
                <h6><i class="bi bi-cash-stack me-1 no-print"></i> ມູນຄ່າການນຳເຂົ້າລວມ</h6>
                <h2><?= number_format($totalReportAmount, 0) ?> ₭</h2>
            </div>
        </div>
    </div>

    <!-- ຟອມຄົ້ນຫາ ແລະ ກອງວັນທີ (Search & Date Range Filter Form) -->
    <div class="card report-card mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="report-form">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label><i class="bi bi-calendar-event me-1"></i> ວັນທີເລີ່ມຕົ້ນ (From):</label>
                        <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($date_from) ?>">
                    </div>
                    <div class="col-md-3">
                        <label><i class="bi bi-calendar-event-fill me-1"></i> ວັນທີສິ້ນສຸດ (To):</label>
                        <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($date_to) ?>">
                    </div>
                    <div class="col-md-4">
                        <label><i class="bi bi-search me-1"></i> ຄົ້ນຫາເພີ່ມເຕີມ:</label>
                        <input type="text" name="search" class="form-control" placeholder="ຊື່ສິນຄ້າ, ຜູ້ສະໜອງ, ລະຫັດ..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-search-custom w-100 py-2">
                            <i class="bi bi-filter me-1"></i> ດຶງລາຍງານ
                        </button>
                    </div>
                </div>

                <!-- ປຸ່ມທາງລັດເພີ່ມເຕີມ: ສະເພາະມື້ນີ້ ແລະ ລ້າງການກອງ -->
                <div class="mt-3 d-flex gap-2 flex-wrap">
                    <a href="?filter_today=1" class="btn btn-today-custom btn-sm">
                        <i class="bi bi-star-fill me-1"></i> ເບິ່ງສະເພາະມື້ນີ້ (<?= date('d/m/Y') ?>)
                    </a>
                    <?php if(!empty($date_from) || !empty($date_to) || !empty($search)): ?>
                        <a href="?" class="btn btn-reset-custom btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> ລ້າງການກອງທັງໝົດ
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- ຕາຕະລາງສະແດງຂໍ້ມູນ -->
    <div class="card report-card">
        <div class="card-body p-0" style="overflow:hidden; border-radius:24px; background-color: #0b1120;">
            <div class="table-responsive">
                <table class="table align-middle report-table m-0">
                    <thead class="text-center">
                        <tr>
                            <th style="width: 60px;">ລຳດັບ</th>
                            <th style="width: 80px;">ຮູບພາບ</th>
                            <th class="text-start">ສິນຄ້າ</th>
                            <th class="text-start">ຜູ້ສະໜອງ</th>
                            <th>ລາຄາຊື້</th>
                            <th>ຈຳນວນ</th>
                            <th>ຫົວໜ່ວຍ</th>
                            <th>ລວມ</th>
                            <th>ວັນທີ</th>
                            <th>ເວລາ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(count($imports) > 0): ?>
                        <?php foreach($imports as $i => $r): 
                            $price = (float)($r['Pro_price'] ?? 0);
                            $qty = (float)($r['QTY'] ?? 0);
                            $total = $price * $qty;

                            /* ກວດສອບຮູບພາບສິນຄ້າ */
                            $img_name = $r['image'] ?? $r['Image'] ?? '';
                            if(!empty($img_name) && file_exists("../uploads/" . $img_name)){
                                $img_path = "../uploads/" . $img_name;
                            } elseif (!empty($img_name) && file_exists("../uploads/products/" . $img_name)) {
                                $img_path = "../uploads/products/" . $img_name;
                            } else {
                                $img_path = "";
                            }
                        ?>
                        <tr class="text-center">
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?php if($img_path != ""): ?>
                                    <img src="<?= $img_path ?>" class="img-box" alt="Product">
                                <?php else: ?>
                                    <div class="report-no-img">
                                        <i class="bi bi-image" style="font-size: 18px;"></i>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td class="text-start">
                                <span class="d-block fw-bold text-white">
                                    <?= htmlspecialchars($r['Pro_name'] ?? 'ບໍ່ມີຊື່ສິນຄ້າ') ?>
                                </span>
                                <small class="import-id-text">ID: #<?= htmlspecialchars($r['Buy_ID']) ?></small>
                            </td>

                            <td class="text-start text-info">
                                <?= htmlspecialchars($r['Supplier_name'] ?? $r['Full_name'] ?? '-') ?>
                            </td>

                            <td class="price-text">
                                <?= number_format($price, 0) ?> ₭
                            </td>

                            <td class="fw-bold text-white">
                                <?= number_format($qty) ?>
                            </td>

                            <td>
                                <span class="badge badge-unit px-2 py-1">
                                    <?= htmlspecialchars($r['Unit'] ?? 'ອັນ') ?>
                                </span>
                            </td>

                            <td class="total-text">
                                <?= number_format($total, 0) ?> ₭
                            </td>

                            <td class="text-white">
                                <?= !empty($r['Date']) ? date('d/m/Y', strtotime($r['Date'])) : '-' ?>
                            </td>

                            <td class="text-muted">
                                <?= !empty($r['Date']) ? date('H:i:s', strtotime($r['Date'])) : '-' ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5" style="background-color: #0b1120;">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                ບໍ່ພົບຂໍ້ມູນການນຳສິນຄ້າເຂົ້າຮ້ານໃນຊ່ວງວັນທີ ຫຼື ຄຳຄົ້ນຫານີ້
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                    
                    <?php if(count($imports) > 0): ?>
                    <tfoot class="tfoot-total" style="border-top: 2px solid rgba(255,255,255,0.15);">
                        <tr class="text-center fw-bold" style="background-color: rgba(255,255,255,0.02);">
                            <td colspan="5" class="text-end text-white py-3">ຍອດລວມທັງໝົດ (Grand Total):</td>
                            <td class="text-white"><?= number_format($totalReportQTY) ?></td>
                            <td></td>
                            <td class="text-success fs-5"><?= number_format($totalReportAmount, 0) ?> ₭</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>