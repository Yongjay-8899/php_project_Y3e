<?php
// 🛠️ ຕັ້ງຄ່າເຂດເວລາໃຫ້ตรงกับเวลาจริง (ICT / GMT+7)
date_default_timezone_set('Asia/Bangkok');

$page_title = "ລາຍງານໃບບິນ ";

include '../includes/header.php';
include '../includes/db.php';

/* =========================
   ຕົວກອງຂໍ້ມູນ (FILTERS)
========================= */
$filter_type = $_GET['filter_type'] ?? 'today'; // ค่าเริ่มต้นให้แสดงยอด "ສະເພາະມື້ນີ້" เพื่อความรวดเร็ว
$selected_date = $_GET['date'] ?? date('Y-m-d');
$selected_month = $_GET['month'] ?? date('m');
$selected_year = $_GET['year'] ?? date('Y');
$search = $_GET['search'] ?? '';

/* =========================
   ສ້າງຄຳສັ່ງ SQL ຕາມເງื่อนໄຂ (DYNAMIC SQL)
========================= */
$sql = "SELECT * FROM sales WHERE 1=1";
$params = [];

if ($filter_type === 'today') {
    $sql .= " AND DATE(Sales_date) = ?";
    $params[] = date('Y-m-d');
} elseif ($filter_type === 'date') {
    $sql .= " AND DATE(Sales_date) = ?";
    $params[] = $selected_date;
} elseif ($filter_type === 'month') {
    $sql .= " AND MONTH(Sales_date) = ? AND YEAR(Sales_date) = ?";
    $params[] = $selected_month;
    $params[] = $selected_year;
} elseif ($filter_type === 'year') {
    $sql .= " AND YEAR(Sales_date) = ?";
    $params[] = $selected_year;
}

// ກรองຄຳຄົ້ນຫາ (Search)
if (!empty($search)) {
    $sql .= " AND (Sales_ID LIKE ? OR Sales_date LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY Sales_ID DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bills = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ຂໍ້ຄວາມສະແດງຊ່ວງເວລາສຳລັບຫົວຂໍ້ລາຍງານເວລາ Print ຫລືສະແດງຜົນ
$report_title_sub = "ລາຍງານຂໍ້ມູນການຂາຍທັງໝົດ";
if ($filter_type === 'today') {
    $report_title_sub = "ລາຍງານຍອດຂາຍປະຈຳວັນນີ້ (" . date('d/m/Y') . ")";
} elseif ($filter_type === 'date') {
    $report_title_sub = "ລາຍງານຍອດຂາຍວັນທີ: " . date('d/m/Y', strtotime($selected_date));
} elseif ($filter_type === 'month') {
    $report_title_sub = "ລາຍງານຍອດຂາຍປະຈຳເດືອນ " . $selected_month . " ປີ " . $selected_year;
} elseif ($filter_type === 'year') {
    $report_title_sub = "ລາຍງານຍອດຂາຍປະຈຳປີ " . $selected_year;
}
?>

<style>
/* =========================
   ✨ WEB SCREEN DESIGN (ໂທນສີກົມທ່າເຂັ້ມ ລະບົບທັນສະໄໝ)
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
    padding: 24px;
}

/* ກ່ອງສະຫຼຸບຍອດ Mini Summary */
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

/* ຟອມແລະປຸ່ມຕົວກອງ */
.report-form .form-control, .report-form .form-select {
    background: #1f2937 !important;
    border: 1px solid rgba(255,255,255,.08);
    color: #fff !important;
    border-radius: 12px;
    padding: 10px 16px;
}
.report-form .form-control::placeholder { color: #6b7280; }

.btn-search-custom {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-weight: 700;
}
.btn-search-custom:hover { background: #1d4ed8; color: #fff; }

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

/* =========================
   ✨ A4 PRINT STYLES
========================= */
@media print {
    @page {
        size: A4 landscape;
        margin: 15mm 12mm 15mm 12mm;
    }
    body {
        background: #ffffff !important;
        color: #000000 !important;
        font-family: "Phetsarath OT", "Noto Sans Lao", sans-serif !important;
        font-size: 13px !important;
    }
    .no-print { display: none !important; }
    .container-fluid { width: 100% !important; padding: 0 !important; margin: 0 !important; }
    
    .print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #000000;
        padding-bottom: 12px;
    }
    .print-header h1 { font-size: 26px !important; font-weight: bold; color: #000 !important; margin: 0; }
    .print-header p { font-size: 14px !important; margin: 6px 0 0 0; color: #333 !important; }

    .row { display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; gap: 15px !important; margin-bottom: 20px !important; }
    .col-md-4 { flex: 1 !important; width: 50% !important; }
    
    .summary-box {
        background: #f8f9fa !important;
        color: #000000 !important;
        border: 1px dashed #6c757d !important;
        box-shadow: none !important;
        border-radius: 8px !important;
        padding: 15px !important;
    }
    .summary-box h6 { color: #495057 !important; font-size: 12px !important; margin-bottom: 5px; font-weight: bold; }
    .summary-box h2 { color: #000000 !important; font-size: 22px !important; font-weight: bold; }

    .report-card { background: #ffffff !important; border: none !important; box-shadow: none !important; padding: 0 !important; }
    .report-table { background-color: #ffffff !important; color: #000000 !important; width: 100% !important; border-collapse: collapse !important; }
    
    .report-table thead th {
        background-color: #e9ecef !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
        padding: 10px !important;
        font-size: 13px !important;
    }
    .report-table td {
        color: #000000 !important;
        border: 1px solid #dee2e6 !important;
        padding: 10px !important;
        font-size: 12px !important;
    }
    .print-signature { display: flex !important; margin-top: 50px; justify-content: space-between; text-align: center; }
}
.print-header, .print-signature { display: none; }
</style>

<div class="container-fluid py-4 report-page">

    <div class="print-header">
        <h1>ລາຍງານໃບບິນ </h1>
        <p><?= htmlspecialchars($report_title_sub) ?> | ວັນທີພິມລາຍງານ: <?= date('d/m/Y H:i') ?></p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
        <div>
            <h2 class="fw-bold" style="color:#38bdf8;">
                <i class="bi bi-receipt-cutoff me-2"></i>
                ລາຍງານໃບບິນ 
            </h2>
            <p class="text-muted mb-0">
                <?= htmlspecialchars($report_title_sub) ?>
            </p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-light fw-bold" style="border-radius:12px; padding: 10px 20px;">
            <i class="bi bi-printer-fill me-1"></i> ພິມລາຍງານ (Print A4)
        </button>
    </div>

    <!-- ກ່ອງສະຫຼຸບຍອດດ້ານເທິງ -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="summary-box bg-grad-blue">
                <h6><i class="bi bi-file-earmark-text me-1 no-print"></i> ຈຳນວນບິນໃນຊ່ວງເວລານີ້</h6>
                <h2><?= number_format(count($bills)) ?> <span>ລາຍການ</span></h2>
            </div>
        </div>
    </div>

    <!-- ຟອມເລືອກເງື່ອນໄຂການກັ່ນຕອງ (Filters) -->
    <div class="card report-card mb-4 no-print">
        <form method="GET" class="report-form m-0">
            <div class="row g-2 align-items-end">
                
                <div class="col-md-3">
                    <label class="form-label text-muted small">ຮູບແບບການສະຫຼຸບຍອດ</label>
                    <select name="filter_type" class="form-select" onchange="toggleFilterInputs(this.value)">
                        <option value="today" <?= $filter_type === 'today' ? 'selected' : '' ?>>⚡ ສະຫຼຸບສະເພາະມື້ນີ້</option>
                        <option value="date" <?= $filter_type === 'date' ? 'selected' : '' ?>>📅 ສະຫຼຸບຕາມລາຍວັນ (ເລືອກວັນ)</option>
                        <option value="month" <?= $filter_type === 'month' ? 'selected' : '' ?>>📊 ສະຫຼຸບຕາມລາຍເດືອນ</option>
                        <option value="year" <?= $filter_type === 'year' ? 'selected' : '' ?>>📆 ສະຫຼຸບຕາມລາຍປີ</option>
                        <option value="all" <?= $filter_type === 'all' ? 'selected' : '' ?>>📂 ສະແດງທັງໝົດໃນລະບົບ</option>
                    </select>
                </div>

                <!-- ຊ່ອງເລືອກສະເພາະວັນທີ (ລາຍວັນ) -->
                <div class="col-md-2" id="date-input-box" style="<?= $filter_type === 'date' ? '' : 'display:none;' ?>">
                    <label class="form-label text-muted small">ເລືອກວັນທີ</label>
                    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($selected_date) ?>">
                </div>

                <!-- ຊ່ອງເລືອກເດືອນ -->
                <div class="col-md-2" id="month-input-box" style="<?= $filter_type === 'month' ? '' : 'display:none;' ?>">
                    <label class="form-label text-muted small">ເລືອກເດືອນ</label>
                    <select name="month" class="form-select">
                        <?php for($m=1; $m<=12; $m++): $m_pad = str_pad($m, 2, '0', STR_PAD_LEFT); ?>
                            <option value="<?= $m_pad ?>" <?= $selected_month == $m_pad ? 'selected' : '' ?>>
                                ເດືອນ <?= $m_pad ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- ຊ່ອງເລືອກປີ -->
                <div class="col-md-2" id="year-input-box" style="<?= ($filter_type === 'month' || $filter_type === 'year') ? '' : 'display:none;' ?>">
                    <label class="form-label text-muted small">ເລືອກປີ</label>
                    <select name="year" class="form-select">
                        <?php for($y=date('Y'); $y>=date('Y')-5; $y--): ?>
                            <option value="<?= $y ?>" <?= $selected_year == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label text-muted small">ຄົ້ນຫາເລກບິນ</label>
                    <input type="text" name="search" class="form-control" placeholder="ລະຫັດໃບບິນ..." value="<?= htmlspecialchars($search) ?>">
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-search-custom py-2">
                        <i class="bi bi-filter-square me-1"></i> ເບິ່ງລາຍງານ
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- ຕາຕະລາງສະແດງລາຍການໃບບິນ -->
    <div class="card report-card">
        <div class="table-responsive">
            <table class="table align-middle report-table m-0">
                <thead class="text-center">
                    <tr>
                        <th style="width: 80px;">ລຳດັບ</th>
                        <th>ລະຫັດໃບບິນ (ID)</th>
                        <th>ວັນທີຂາຍ</th>
                        <th>ເວລາ</th>
                        <th style="width: 150px;">ສະຖານະ</th>
                        <th style="width: 180px;">ຈັດການ</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(count($bills) > 0): ?>
                    <?php foreach($bills as $i => $row): ?>
                    <tr class="text-center">
                        <td><?= $i + 1 ?></td>
                        <td>
                            <a href="sales_detail.php?Sales_ID=<?= $row['Sales_ID'] ?>" class="fw-bold text-info text-decoration-none">
                                #<?= htmlspecialchars($row['Sales_ID']) ?>
                            </a>
                        </td>
                        <td class="text-white"><?= date('d/m/Y', strtotime($row['Sales_date'])) ?></td>
                        <td class="text-muted"><?= date('H:i:s', strtotime($row['Sales_date'])) ?></td>
                        <td>
                            <span class="badge bg-success px-3 py-2">Paid</span>
                        </td>
                        <td>
                            <a href="sales_detail.php?Sales_ID=<?= $row['Sales_ID'] ?>" class="btn btn-sm text-white fw-bold px-3 py-2 shadow-sm" style="background: linear-gradient(135deg, #0ea5e9, #0284c7); border-radius: 10px;">
                                <i class="bi bi-eye-fill me-1"></i> ສະແດງໃບບິນ
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5" style="background-color: #0b1120;">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            ບໍ່ພົບຂໍ້ມູນໃບບິນຕາມຊ່ວງເວລາທີ່ເລືອກ
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ລາຍເຊັນສຳລັບພິມລາຍງານ A4 -->
    <div class="print-signature row">
        <div class="col-md-4" style="width:35%; float:left;">
            <p>.......................................................</p>
            <strong>ຜູ້ຈັດການ</strong>
        </div>
        <div class="col-md-4" style="width:35%; float:right;">
            <p>.......................................................</p>
            <strong>ຜູ້ພິມລາຍງານ</strong>
        </div>
    </div>

</div>

<script>
function toggleFilterInputs(val) {
    const dateBox = document.getElementById('date-input-box');
    const monthBox = document.getElementById('month-input-box');
    const yearBox = document.getElementById('year-input-box');
    
    // ເຊື່ອງທັງໝົດກ່ອນ
    dateBox.style.display = 'none';
    monthBox.style.display = 'none';
    yearBox.style.display = 'none';
    
    (val === 'date') ? dateBox.style.display = 'block' : 
    (val === 'month') ? (monthBox.style.display = 'block', yearBox.style.display = 'block') : 
    (val === 'year') ? yearBox.style.display = 'block' : null;
}
</script>

<?php include '../includes/footer.php'; ?>