<?php
$page_title = "ລາຍງານສະຫຼຸບຍອດຂາຍສິນຄ້າ";

include '../includes/header.php';
include '../includes/db.php';

/* =========================
    ຕົວກອງຂໍ້ມູນ (FILTERS)
========================= */
$search   = $_GET['search']    ?? '';
$sort     = $_GET['sort']    ?? 'qty_desc';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo   = $_GET['date_to']   ?? '';

// ລາຍການທາງເລືອກສຳລັບການຈັດລຳດັບຂໍ້ມູນ
$sortOptions = [
    'qty_desc'    => 'ຈຳນວນຂາຍ (ຫຼາຍ → ໜ້ອຍ)',
    'qty_asc'     => 'ຈຳນວນຂາຍ (ໜ້ອຍ → ຫຼາຍ)',
    'amount_desc' => 'ຍອດຂາຍ (ຫຼາຍ → ໜ້ອຍ)',
    'amount_asc'  => 'ຍອດຂາຍ (ໜ້ອຍ → ຫຼາຍ)',
    'name_asc'    => 'ຊື່ສິນຄ້າ (A-Z)',
];

// ປ່ຽນຄ່າການຈັດລຳດັບໃຫ້ເປັນ SQL ORDER BY
$orderByMap = [
    'qty_desc'    => 'total_qty DESC',
    'qty_asc'     => 'total_qty ASC',
    'amount_desc' => 'total_amount DESC',
    'amount_asc'  => 'total_amount ASC',
    'name_asc'    => 'p.Pro_name ASC',
];
$orderBy = $orderByMap[$sort] ?? $orderByMap['qty_desc'];

/* =========================
    ສ້າງຄຳສັ່ງ SQL ດຶງຂໍ້ມູນ (BUILD QUERY)
========================= */
$params = [];
$dateConds = [];

// ตรวจสอบวันที่โดยใช้ชื่อคอลัมน์ Sales_date ตามฐานข้อมูลจริงของคุณ
if ($dateFrom !== '') {
    $dateConds[] = "DATE(s.Sales_date) >= ?";
    $params[] = $dateFrom;
}
if ($dateTo !== '') {
    $dateConds[] = "DATE(s.Sales_date) <= ?";
    $params[] = $dateTo;
}

$dateSubQuery = "";
if (count($dateConds) > 0) {
    $dateSubQuery = " AND " . implode(' AND ', $dateConds);
}

// ຄົ້ນຫາ ແລະ ກອງຂໍ້ມູນຢ່າງแม่ນຍຳຕາມວັນທີ ແລະ ຊື່ສິນຄ້າ
$sql = "
    SELECT
        p.Pro_ID AS Pro_ID,
        p.Pro_name AS Pro_name,
        p.price_sales AS Pro_price,
        p.image AS Pro_image,
        IFNULL(SUM(sd.QTY), 0) AS total_qty,
        IFNULL(SUM(sd.QTY * p.price_sales), 0) AS total_amount
    FROM products p
    LEFT JOIN salesdetail sd ON p.Pro_ID = sd.Pro_ID
    LEFT JOIN sales s ON s.Sales_ID = sd.Sales_ID $dateSubQuery
    WHERE p.Pro_name LIKE ?
    GROUP BY p.Pro_ID, p.Pro_name, p.price_sales, p.image
    ORDER BY $orderBy
";
$params[] = "%$search%";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
    ສະຫຼຸບລວມຕົວເລກ (SUMMARY)
========================= */
$totalSales   = 0;
$totalQty     = 0;
$productsSold  = 0;

foreach ($reports as $row) {
    $totalSales += (float)$row['total_amount'];
    $totalQty   += (int)$row['total_qty'];
    if ((int)$row['total_qty'] > 0) {
        $productsSold++;
    }
}
?>

<style>
/* =========================
    ອອກແບບໜ້າເວັບ (ສີກົມທ່າເຂັ້ມ 100%)
========================= */
body {
    background: #0b1120 !important; /* ພື້ນຫຼັງສີກົມທ່າເຂັ້ມ */
}
.report-page { color: #e2e8f0; }

.report-card {
    background: #0b1120 !important;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    box-shadow: 0 15px 35px rgba(0,0,0,.25);
}
.report-card .card-body { padding: 32px; }

.summary-box {
    border-radius: 20px;
    padding: 26px;
    color: #fff;
    box-shadow: 0 15px 35px rgba(0,0,0,.3);
    border: 1px solid rgba(255,255,255,.05);
}
.summary-box h6 { opacity: .85; margin-bottom: 10px; font-size: 15px; color: #9ca3af; }
.summary-box h2 { font-weight: 800; margin: 0; font-size: 32px; }

.bg-grad-green { background: linear-gradient(135deg, #10b981, #059669); }
.bg-grad-amber { background: linear-gradient(135deg, #f59e0b, #fbbf24); color: #111827 !important; }
.bg-grad-amber h6, .bg-grad-amber h2 { color: #111827 !important; }
.bg-grad-dark-custom { background: linear-gradient(135deg, #1f2937, #0b1120); }

.report-form .form-control,
.report-form .form-select {
    background: #1f2937 !important;
    border: 1px solid rgba(255,255,255,.08);
    color: #fff !important;
    border-radius: 12px;
    padding: 10px 14px;
}
.report-form label { color: #9ca3af; font-size: 14px; margin-bottom: 6px; font-weight: 500; }

.btn-search-custom {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
    color: #111827;
    border: none;
    border-radius: 12px;
    font-weight: 700;
}

/* ຈັດຮູບແບບຕາຕະລາງ (ຕາຕະລາງສີກົມທ່າ) */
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
.report-table tbody tr { 
    background-color: #0b1120 !important;
}
.report-table td {
    border-color: rgba(255, 255, 255, 0.05) !important;
    padding: 16px;
    vertical-align: middle;
    color: #e2e8f0 !important;
    background-color: transparent !important;
}
.report-table tbody tr:hover { 
    background-color: rgba(255, 255, 255, 0.03) !important; 
}

.badge-price { background: rgba(245,158,11,.15) !important; color: #f59e0b !important; border: 1px solid rgba(245,158,11,.2); }
.badge-qty { background: rgba(16,185,129,.15) !important; color: #10b981 !important; border: 1px solid rgba(16,185,129,.2); }
.badge-zero { background: #374151 !important; color: #9ca3af !important; }
.amount-cell { color: #ffffff !important; font-weight: 800; }
.amount-zero { color: #64748b !important; font-weight: 400; }

.report-p-img { width: 55px; height: 55px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,.1); }
.report-no-img { width: 55px; height: 55px; background: #374151; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; color: #9ca3af; }

/* =========================
    ຕັ້ງຄ່າເວລາສັ່ງພິມອອກກະດາດ A4 (A4 PRINT STYLES)
========================= */
@page {
    size: A4;
    margin: 15mm 10mm 15mm 10mm;
}

@media print {
    body {
        background: #ffffff !important;
        color: #000000 !important;
    }
    .container-fluid {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .report-page {
        color: #000000 !important;
    }
    .no-print {
        display: none !important; /* ซ่อนปุ่มและฟอร์มค้นหาเวลาสั่งพิมพ์ */
    }
    .report-card {
        background: #ffffff !important;
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }
    .summary-box {
        background: #f8f9fa !important;
        color: #000000 !important;
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
        border-radius: 10px !important;
    }
    .summary-box h6 { color: #495057 !important; }
    .summary-box h2 { color: #000000 !important; font-size: 24px !important; }
    
    .report-table {
        background-color: #ffffff !important;
        color: #000000 !important;
        width: 100% !important;
    }
    .report-table thead th {
        background-color: #f1f3f5 !important;
        color: #000000 !important;
        border: 1px solid #dee2e6 !important;
        padding: 10px !important;
    }
    .report-table tbody tr {
        background-color: #ffffff !important;
    }
    .report-table td {
        color: #000000 !important;
        border: 1px solid #dee2e6 !important;
        padding: 10px !important;
        background-color: transparent !important;
    }
    .text-white {
        color: #000000 !important;
    }
    .badge-price, .badge-qty, .badge-zero {
        background: none !important;
        color: #000000 !important;
        border: none !important;
        padding: 0 !important;
        font-size: 14px !important;
    }
    .amount-cell { color: #000000 !important; font-weight: bold; }
    .report-p-img { border: 1px solid #ccc !important; }
}
</style>

<div class="container-fluid py-4 report-page">

    <!-- ສ່ວນຫົວຂໍ້ໜ້າລາຍງານ ແລະ ປຸ່ມສັ່ງພິມ -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold text-print-dark" style="color:#f59e0b;">
                <i class="bi bi-bar-chart-fill me-2 no-print"></i>
                ລາຍງານສະຫຼຸບຍອດຂາຍສິນຄ້າ
            </h2>
            <p class="text-danger mb-0 no-print">
                ສະຫຼຸບຈຳນວນສິນຄ້າທີ່ຂາຍອອກທັງໝົດ (ຄຳນວນຈາກລາຄາຂາຍປັດຈຸບັນ)
            </p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-light no-print" style="border-radius:12px;">
            <i class="bi bi-printer-fill me-1"></i> ພິມລາຍງານ (Print A4)
        </button>
    </div>

    <!-- ກ່ອງສະແດງຜົນລວມ (Summary Cards) -->
    <div class="row mb-4 g-3">
        <div class="col-4">
            <div class="summary-box bg-grad-green">
                <h6><i class="bi bi-cash-stack me-1 no-print"></i> ຍອດຂາຍລວມທັງໝົດ</h6>
                <h2><?= number_format($totalSales) ?> ກີບ</h2>
            </div>
        </div>
        <div class="col-4">
            <div class="summary-box bg-grad-amber">
                <h6><i class="bi bi-box-seam me-1"></i> ຈຳນວນທີ່ຂາຍໄດ້</h6>
                <h2><?= number_format($totalQty) ?>ຢ່າງ</h2>
            </div>
        </div>
        <div class="col-4">
            <div class="summary-box bg-grad-dark-custom">
                <h6><i class="bi bi-tags-fill me-1"></i> ລາຍການທີ່ມີການຂາຍ</h6>
                <h2 style="color:#10b981;"><?= number_format($productsSold) ?> <span style="font-size:16px; color:#9ca3af;" class="no-print">/ <?= number_format(count($reports)) ?></span></h2>
            </div>
        </div>
    </div>

    <!-- ฟอร์มค้นหาและกรองข้อมูล -->
    <div class="report-card mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="report-form">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label><i class="bi bi-search me-1"></i> ຄົ້ນຫາສິນຄ້າ</label>
                        <input type="text" name="search" class="form-control"
                               placeholder="ພິມຊື່ສິນຄ້າ..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-2">
                        <label><i class="bi bi-calendar-event me-1"></i> ວັນທີ່ເລີ່ມ</label>
                        <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
                    </div>
                    <div class="col-md-2">
                        <label><i class="bi bi-calendar-check me-1"></i> <b>ວັນທີ່ສິ້ນສຸດ</b></label>
                        <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
                    </div>
                    <div class="col-md-3">
                        <label><i class="bi bi-sort-down me-1"></i> ຈັດລຳດັບຂໍ້ມູນ</label>
                        <select name="sort" class="form-select">
                            <?php foreach ($sortOptions as $val => $label): ?>
                                <option value="<?= $val ?>" <?= $sort === $val ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-1 d-grid">
                        <button class="btn btn-search-custom py-2">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <?php if ($search !== '' || $dateFrom !== '' || $dateTo !== '' || $sort !== 'qty_desc'): ?>
                <div class="mt-3">
                    <a href="?" class="btn btn-sm btn-outline-warning" style="border-radius:8px;">
                        <i class="bi bi-x-circle me-1"></i> ລ້າງຕົວກອງທັງໝົດ
                    </a>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- ຕາຕະລາງສະແດງລາຍງານ -->
    <div class="report-card">
        <div class="card-body p-0" style="overflow:hidden; border-radius:24px; background-color: #0b1120;">
            <div class="table-responsive">
                <table class="table align-middle report-table m-0">
                    <thead class="text-center">
                        <tr>
                            <th style="width: 60px;">ລຳດັບ</th>
                            <th style="width: 80px;">ຮູບສິນຄ້າ</th>
                            <th class="text-start">ຊື່ສິນຄ້າ</th>
                            <th>ລາຄາຂາຍ/ແຜ່ນ</th>
                            <th>ຈຳນວນທີ່ຂາຍອອກ</th>
                            <th>ຍອດຂາຍລວມ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($reports) > 0): ?>
                        <?php foreach ($reports as $index => $row):
                            $qty = (int)($row['total_qty'] ?? 0);
                        ?>
                        <tr class="text-center">
                            <td><?= $index + 1 ?></td>
                            <td>
                                <?php if (!empty($row['Pro_image']) && file_exists("../uploads/products/" . $row['Pro_image'])): ?>
                                    <img src="../uploads/products/<?= htmlspecialchars($row['Pro_image']) ?>" class="report-p-img" alt="Product">
                                <?php else: ?>
                                    <div class="report-no-img">
                                        <i class="bi bi-box-seam" style="font-size: 20px;"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-start text-white">
                                <span class="d-block text-print-dark"><?= htmlspecialchars($row['Pro_name'] ?? 'ບໍ່ມີຊື່ສິນຄ້າ') ?></span>
                                <small class="text-muted fw-normal" style="font-size:11px;">ID: <?= htmlspecialchars($row['Pro_ID']) ?></small>
                            </td>
                            <td>
                                <span class="badge badge-price fs-6 px-2 py-1">
                                    <?= number_format((float)($row['Pro_price'] ?? 0)) ?> ກີບ
                                </span>
                            </td>
                            <td>
                                <?php if ($qty > 0): ?>
                                    <span class="badge badge-qty fs-6 px-2 py-1 fw-bold">
                                        <?= number_format($qty) ?> ແຜ່ນ
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-zero fs-6 px-2 py-1">
                                        0 ແຜ່ນ
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="fs-5 <?= $qty > 0 ? 'amount-cell' : 'amount-zero' ?>">
                                <?= number_format((float)($row['total_amount'] ?? 0)) ?> ກີບ
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5" style="background-color: #0b1120;">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                ບໍ່ພົບຂໍ້ມູນລາຍງານໃນລະບົບ
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>