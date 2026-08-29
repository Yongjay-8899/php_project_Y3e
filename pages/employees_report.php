<?php
$page_title = "ລາຍງານຂໍ້ມູນພະນັກງານ";

include '../includes/header.php';
include '../includes/db.php';

/* =========================
   ຄົ້ນຫາ (SEARCH)
========================= */
$search = $_GET['search'] ?? '';

/* =========================
   ດຶງຂໍ້ມູນພະນັກງານ (GET EMPLOYEES)
========================= */
$stmt = $pdo->prepare("
    SELECT *
    FROM employee
    WHERE 
        Full_name LIKE ?
        OR Number LIKE ?
        OR address LIKE ?
    ORDER BY Em_ID DESC
");

$stmt->execute([
    "%$search%",
    "%$search%",
    "%$search%"
]);

$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
/* =========================
   ✨ WEB SCREEN DESIGN (ສີກົມທ່າເຂັ້ມ 100% ໂທນດຽວກັນ)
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

/* ຟອມຄົ້ນຫາ */
.report-form .form-control {
    background: #1f2937 !important;
    border: 1px solid rgba(255,255,255,.08);
    color: #fff !important;
    border-radius: 12px;
    padding: 12px 16px;
}
.report-form .form-control::placeholder { color: #6b7280; }

.btn-search-custom {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    padding: 0 24px;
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

.emp-name-text { color: #38bdf8 !important; font-weight: 700; }
.emp-number-badge { background-color: #10b981 !important; color: #fff !important; font-weight: 600; }

/* =========================
   ✨ A4 PRINT STYLES (ລະບົບປ່ຽນເປັນສີຂາວ-ດຳ ເວລາພິມ)
========================= */
@media print {
    @page {
        size: A4 landscape; /* ໃຊ້ແນວນອນເພື່ອຄວາມເປັນລະບຽບ */
        margin: 12mm 10mm 12mm 10mm;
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
        margin-bottom: 25px;
        border-bottom: 2px solid #000000;
        padding-bottom: 10px;
    }
    .print-header h1 { font-size: 26px !important; font-weight: bold; color: #000 !important; margin: 0; }
    .print-header p { font-size: 14px !important; margin: 5px 0 0 0; color: #444 !important; }

    .row { display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; gap: 15px !important; margin-bottom: 20px !important; }
    .col-md-4 { flex: 1 !important; width: 33.33% !important; }
    
    .summary-box {
        background: #f8f9fa !important;
        color: #000000 !important;
        border: 1px dashed #6c757d !important;
        box-shadow: none !important;
        border-radius: 8px !important;
        padding: 15px !important;
    }
    .summary-box h6 { color: #495057 !important; font-size: 12px !important; margin-bottom: 5px; font-weight: bold; }
    .summary-box h2 { color: #000000 !important; font-size: 20px !important; font-weight: bold; }

    .report-card { background: #ffffff !important; border: none !important; box-shadow: none !important; }
    .report-table { background-color: #ffffff !important; color: #000000 !important; width: 100% !important; border-collapse: collapse !important; }
    
    .report-table thead th {
        background-color: #e9ecef !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
        padding: 8px !important;
        font-size: 13px !important;
        font-weight: bold !important;
    }
    
    .report-table td {
        color: #000000 !important;
        border: 1px solid #dee2e6 !important;
        padding: 8px !important;
        font-size: 12px !important;
        background-color: transparent !important;
    }
    
    .emp-name-text { color: #000000 !important; }
    
    .badge {
        background: none !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
        border-radius: 4px !important;
        padding: 2px 6px !important;
        font-size: 11px !important;
    }
}

.print-header { display: none; }
</style>

<div class="container-fluid py-4 report-page">

    <div class="print-header">
        <h1>ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ</h1>
        <p>ວັນທີພິມລາຍງານ: <?= date('d/m/Y H:i') ?> | ລະບົບຈັດການຂໍ້ມູນພະນັກງານ</p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
        <div>
            <h2 class="fw-bold" style="color:#38bdf8;">
                <i class="bi bi-people-fill me-2"></i>
                ລາຍງານຂໍ້ມູນພະນັກງານ
            </h2>
            <p class="text-danger mb-0">
                ສະຫຼຸບຂໍ້ມູນພະນັກງານທັງໝົດທີ່ເຄື່ອນໄຫວຢູ່ໃນລະບົບ
            </p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-light fw-bold" style="border-radius:12px; padding: 10px 20px;">
            <i class="bi bi-printer-fill me-1"></i> ພิມລາຍງານ (Print A4)
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="summary-box bg-grad-blue">
                <h6><i class="bi bi-person-badge-fill me-1 no-print"></i> ຈຳນວນພະນັກງານທັງໝົດ</h6>
                <h2><?= number_format(count($employees)) ?> ຄົນ</h2>
            </div>
        </div>
    </div>

    <div class="card report-card mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="report-form">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="ຄົ້ນຫາດ້ວຍຊື່, ເບີໂທ ຫຼື ທີ່ຢູ່ຂອງພະນັກງານ..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-search-custom">
                            <i class="bi bi-search me-1"></i> ຄົ້ນຫາ
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card report-card">
        <div class="card-body p-0" style="overflow:hidden; border-radius:24px; background-color: #0b1120;">
            <div class="table-responsive">
                <table class="table align-middle report-table m-0">
                    <thead class="text-center">
                        <tr>
                            <th style="width: 80px;">ລຳດັບ</th>
                            <th class="text-start">ຊື່ພະນັກງານ</th>
                            <th>ເບີໂທລະສັບ</th>
                            <th class="text-start">ທີ່ຢູ່ປະຈຸບັນ</th>
                            <th style="width: 130px;">ສະຖານະ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(count($employees) > 0): ?>
                        <?php foreach($employees as $index => $row): 
                            // แก้ไขปัญหา Case-sensitive ของชื่อคอลัมน์ Address
                            $emp_address = $row['address'] ?? $row['Address'] ?? '';
                        ?>
                        <tr class="text-center">
                            <td><?= $index + 1 ?></td>
                            
                            <td class="text-start emp-name-text">
                                <i class="bi bi-person-circle me-2 no-print"></i>
                                <?= htmlspecialchars($row['Full_name']) ?>
                            </td>
                            
                            <td>
                                <span class="badge emp-number-badge px-3 py-2 fs-6">
                                    <?= htmlspecialchars($row['Number']) ?>
                                </span>
                            </td>
                            
                            <td class="text-start">
                                <?= htmlspecialchars($emp_address) ?>
                            </td>
                            
                            <td>
                                <span class="badge bg-primary px-3 py-2">
                                    Active
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5" style="background-color: #0b1120;">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                ບໍ່ພົບຂໍ້ມູນພະນັກງານໃນລະບົບ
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