    <?php
    $page_title = "ລາຍງານສິນຄ້າຄົງເຫຼືອ";

    include '../includes/header.php';
    include '../includes/db.php';

    /* =========================
    ຄົ້ນຫາ (SEARCH)
    ========================= */
    $search = $_GET['search'] ?? '';

    /* =========================
    ດຶງຂໍ້ມູນສິນຄ້າ (FETCH DATA)
    ========================= */
    $stmt = $pdo->prepare("
        SELECT 
            p.Pro_ID,
            p.Pro_name,
            p.Image,
            p.price_buy,
            p.price_sales,
            p.QTY,
            pt.Pro_type_name
        FROM products p
        LEFT JOIN product_type pt ON p.Pro_type_ID = pt.Pro_type_ID
        WHERE 
            p.Pro_name LIKE ?
            OR pt.Pro_type_name LIKE ?
        ORDER BY p.QTY ASC
    ");

    $stmt->execute([
        "%{$search}%",
        "%{$search}%"
    ]);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* =========================
    CALCULATE SUMMARY
    ========================= */
    $totalItems       = 0;
    $totalQty         = 0;
    $totalStockValue  = 0;
    $lowStockCount    = 0;

    foreach ($products as $row) {
        $totalItems++;
        $qty = (int)$row['QTY'];
        $totalQty += $qty;
        $totalStockValue += ((float)$row['price_sales'] * $qty);
        if ($qty <= 5) {
            $lowStockCount++;
        }
    }
    ?>

    <style>
    /* =========================
    ✨ WEB SCREEN DESIGN
    ========================= */
    body {
        background: #0b1120 !important;
    }
    .report-page { color: #e2e8f0; }

    .report-card {
        background: #0b1120 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        box-shadow: 0 15px 35px rgba(0,0,0,.25);
    }
    .report-card .card-body { padding: 32px; }

    /* ກ່ອງສະຫຼຸບ */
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
    .bg-grad-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-grad-danger { background: linear-gradient(135deg, #dc2626, #b91c1c); }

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
        padding: 14px 16px;
        vertical-align: middle;
        color: #e2e8f0 !important;
        background-color: transparent !important;
    }
    .report-table tbody tr:hover { background-color: rgba(255, 255, 255, 0.03) !important; }

    /* Checkbox Style */
    .item-chk {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #2563eb;
    }

    /* ຮູບສິນຄ້າ */
    .product-img { width: 55px; height: 55px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,.1); transition: .3s; }
    .product-img:hover { transform: scale(1.1); }
    .report-no-img { width: 55px; height: 55px; background: #374151; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; color: #9ca3af; }

    .buy-price { color: #f87171 !important; font-weight: 600; }
    .sale-price { color: #34d399 !important; font-weight: 600; }
    .total-price { color: #38bdf8 !important; font-weight: 800; }

    /* BAR ເລືອກພິມ */
    .selection-bar {
        position: sticky;
        top: 20px;
        z-index: 100;
        background: #1e293b;
        border: 1px solid #3b82f6;
        border-radius: 16px;
        padding: 14px 24px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        display: none;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    /* CATEGORY GROUP STYLES */
    .category-group {
        background: #0b1120;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 20px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(0,0,0,.25);
    }
    .category-summary {
        list-style: none;
        cursor: pointer;
        padding: 18px 24px;
        background: linear-gradient(135deg, #1f2937, #111827);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid rgba(255,255,255,.05);
    }
    .category-summary::-webkit-details-marker { display: none; }
    .category-summary::marker { content: ""; }
    .category-title { display:flex; align-items:center; gap:10px; font-size:1.05rem; font-weight:700; color:#fff; }
    .category-title .chevron { transition: transform .2s; color:#9ca3af; }
    details[open] > .category-summary .chevron { transform: rotate(90deg); }
    .category-meta { display:flex; gap:18px; flex-wrap:wrap; font-size:.85rem; color:#9ca3af; align-items: center;}
    .category-meta b { color:#38bdf8; }

    .btn-action-sm {
        background: rgba(255,255,255,0.08);
        color: #e2e8f0;
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-action-sm:hover { background: #2563eb; color: #fff; border-color: #2563eb; }

    /* ==========================================================
    ✨ ລະບົບການພິມ A4 (PRINT STYLES - ສົມບູນແບບ, ສະອາດ, ເປັນລະບຽບ)
    ========================================================== */
    @media print {
        @page {
            size: A4 landscape;
            margin: 12mm 15mm 12mm 15mm;
        }
        
        body {
            background: #ffffff !important;
            color: #000000 !important;
            font-family: "Defago Noto sans", "Noto Sans Lao", sans-serif !important;
            font-size: 11.5px !important;
            line-height: 1.5;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        /* ເຊື່ອງອົງປະກອບທີ່ບໍ່ຕ້ອງການໃນເວລາພິມ */
        .no-print, .chk-col, .action-col { 
            display: none !important; 
        }
        
        .container-fluid { 
            width: 100% !important; 
            padding: 0 !important; 
            margin: 0 !important; 
        }
        
        /* ຫົວເອກະສານທາງການ (Clean & Professional Header) */
        .print-header {
            display: block !important;
            text-align: center;
            margin-bottom: 18px;
            border-bottom: 2px solid #1f2937;
            padding-bottom: 10px;
        }
        .print-header .company-title { 
            font-size: 20px !important; 
            font-weight: bold; 
            margin: 0; 
            color: #111827; 
            letter-spacing: 0.5px;
        }
        .print-header .doc-title { 
            font-size: 16px !important; 
            font-weight: bold; 
            margin: 4px 0 0 0; 
            color: #374151; 
        }
        .print-header .doc-meta { 
            font-size: 11px !important; 
            margin-top: 4px; 
            color: #4b5563 !important; 
        }

        /* ກ່ອງສະຫຼຸບຂໍ້ມູນ (Summary Cards Layout for Print) */
        .row.summary-wrapper { 
            display: flex !important; 
            flex-direction: row !important; 
            gap: 12px !important; 
            margin-bottom: 15px !important; 
        }
        .col-md-4 {
            flex: 1 !important;
            width: 33.33% !important;
        }
        .summary-box {
            background: #f8fafc !important;
            color: #111827 !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
            border-radius: 6px !important;
            padding: 10px 14px !important;
        }
        .summary-box h6 { 
            color: #475569 !important; 
            font-size: 11px !important; 
            margin-bottom: 2px; 
            font-weight: bold; 
        }
        .summary-box h2 { 
            color: #0f172a !important; 
            font-size: 15px !important; 
            font-weight: bold; 
        }

        /* ຈັດຮູບແບບກຸ່ມປະເພດສິນຄ້າ */
        .category-group { 
            background: #ffffff !important; 
            border: 1px solid #94a3b8 !important; 
            box-shadow: none !important; 
            border-radius: 6px !important;
            margin-bottom: 14px !important; 
            page-break-inside: avoid;
        }
        .category-summary { 
            background: #f1f5f9 !important; 
            color: #0f172a !important; 
            border-bottom: 1px solid #cbd5e1 !important; 
            padding: 8px 12px !important; 
        }
        .category-title { 
            color: #0f172a !important; 
            font-size: 13px !important; 
            gap: 6px !important; 
        }
        .category-meta { 
            color: #334155 !important; 
            gap: 12px !important; 
            font-size: 11px !important; 
        }
        .category-meta b { 
            color: #0f172a !important; 
        }
        .chevron { display: none !important; }
        
        /* ຕາຕະລາງສິນຄ້າ (Clean Table Design) */
        .report-card { background: #ffffff !important; border: none !important; box-shadow: none !important; }
        .report-table { 
            background-color: #ffffff !important; 
            color: #111827 !important; 
            width: 100% !important; 
            border-collapse: collapse !important; 
        }
        .report-table thead th {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
            border: 1px solid #94a3b8 !important;
            padding: 6px 8px !important;
            font-size: 11px !important;
            font-weight: bold !important;
            text-align: center;
        }
        .report-table td {
            color: #111827 !important;
            border: 1px solid #cbd5e1 !important;
            padding: 6px 8px !important;
            font-size: 11px !important;
            background-color: transparent !important;
            vertical-align: middle !important;
        }
        
        .text-white { color: #111827 !important; }
        .buy-price { color: #b91c1c !important; font-weight: bold !important; }
        .sale-price { color: #047857 !important; font-weight: bold !important; }
        .total-price { color: #1d4ed8 !important; font-weight: bold !important; }
        
        .badge {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            border: 1px solid #64748b !important;
            border-radius: 3px !important;
            padding: 2px 5px !important;
            font-size: 10px !important;
            font-weight: 600;
        }
        
        .product-img { width: 35px !important; height: 35px !important; border: 1px solid #cbd5e1 !important; border-radius: 4px; }
        .report-no-img { width: 35px !important; height: 35px !important; border: 1px dashed #cbd5e1 !important; background: none !important; border-radius: 4px; }

        /* ປ້ອງກັນການຕັດແຖວຜິດບ່ອນ */
        .report-table thead { display: table-header-group; }
        .report-table tbody tr { break-inside: avoid; page-break-inside: avoid; }

        /* ເຊື່ອງແຖວທີ່ບໍ່ໄດ້ເລືອກຕອນພິມ */
        .print-hide-temp { display: none !important; }

        /* ພາກສ່ວນລົງລາຍເຊັນທ້າຍໜ້າ (Signature Block) */
        .print-signature-area {
            display: flex !important;
            justify-content: space-between;
            margin-top: 35px;
            page-break-inside: avoid;
        }
        .signature-box {
            text-align: center;
            width: 30%;
            font-size: 11px;
            color: #1f2937;
        }
        .signature-space {
            height: 55px;
        }

        body.single-category-print .summary-wrapper { display: none !important; }
    }

    .print-header, .print-signature-area { display: none; }
    </style>

    <div class="container-fluid py-4 report-page">

        <!-- Header ຕອນພິມອອກ A4 -->
        <div class="print-header">
            <h2 class="company-title">ລາຍງານບໍລິຫານຄັງສິນຄ້າ (Stock Inventory Report)</h2>
            <h3 class="doc-title">ໃບສະຫຼຸບລາຍງານສິນຄ້າຄົງເຫຼືອ</h3>
            <p class="doc-meta">
                <?php if (!empty($search)): ?>
                    ຜົນການຄົ້ນຫາ: <b>"<?= htmlspecialchars($search) ?>"</b> | 
                <?php endif; ?>
                ວັນທີ ແລະ ເວລາພິມ: <?= date('d/m/Y H:i') ?> | ຜູ້ອອກເອກະສານ: ລະບົບຈັດການສະຕ໋ອກ
            </p>
        </div>

        <!-- Web Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
            <div>
                <h2 class="fw-bold" style="color:#38bdf8;">
                    <i class="bi bi-box-seam-fill me-2"></i>
                    ລາຍງານສິນຄ້າຄົງເຫຼືອ
                </h2>
                <p class="text-muted mb-0">
                    ສະຫຼຸບຂໍ້ມູນສິນຄ້າ, ສາມາດຕິກເລືອກພິມສະເພາະລາຍການ ຫຼື ພິມທັງໝົດໄດ້
                </p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-light fw-bold" style="border-radius:12px; padding: 10px 18px;">
                    <i class="bi bi-printer-fill me-1"></i> ພິມລາຍງານທັງໝົດ (A4)
                </button>
            </div>
        </div>

        <!-- Floating Selection Bar -->
        <div id="selectionBar" class="selection-bar no-print">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-check2-square text-primary fs-4"></i>
                <div>
                    <span class="fw-bold text-white">ເລືອກແລ້ວ: </span>
                    <span id="selectedCount" class="badge bg-primary fs-6">0</span> ລາຍການ
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-light" onclick="clearAllSelections()">
                    <i class="bi bi-x-circle me-1"></i> ຍົກເລີກການເລືອກ
                </button>
                <button type="button" class="btn btn-sm btn-primary fw-bold px-3" onclick="printSelectedItems()">
                    <i class="bi bi-printer-fill me-1"></i> ພິມສະເພາະລາຍການທີ່ເລືອກ
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4 g-3 summary-wrapper">
            <div class="col-md-4">
                <div class="summary-box bg-grad-blue">
                    <h6><i class="bi bi-wallet2 me-1 no-print"></i> ມູນຄ່າສະຕ໋ອກລວມ (ລາຄາຂາຍ)</h6>
                    <h2><?= number_format($totalStockValue, 0) ?> ₭</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-box bg-grad-amber">
                    <h6><i class="bi bi-boxes me-1 no-print"></i> ຈຳນວນສິນຄ້າໃນຄັງທັງໝົດ</h6>
                    <h2><?= number_format($totalQty) ?> ຢ່າງ <span style="font-size: 14px; opacity: 0.8;">(<?= $totalItems ?> ລາຍການ)</span></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-box bg-grad-danger">
                    <h6><i class="bi bi-exclamation-triangle me-1 no-print"></i> ລາຍການສິນຄ້າໃກ້ໝົດ (<= 5)</h6>
                    <h2><?= number_format($lowStockCount) ?> ລາຍການ</h2>
                </div>
            </div>
        </div>

        <!-- Search Form -->
        <div class="card report-card mb-4 no-print">
            <div class="card-body">
                <form method="GET" class="report-form">
                    <div class="row g-2">
                        <div class="col-md-10">
                            <input type="text"
                                name="search"
                                class="form-control"
                                placeholder="ຄົ້ນຫາດ້ວຍຊື່ສິນຄ້າ ຫຼື ປະເພດສິນຄ້າ..."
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

        <?php
        /* =========================
        ແຍກສິນຄ້າຕາມປະເພດ (GROUP BY PRODUCT TYPE)
        ========================= */
        $groupedByType = [];
        foreach ($products as $row) {
            $type = !empty($row['Pro_type_name']) ? $row['Pro_type_name'] : 'ບໍ່ລະບຸປະເພດ';
            if (!isset($groupedByType[$type])) {
                $groupedByType[$type] = [
                    'items'    => [],
                    'qty'      => 0,
                    'value'    => 0,
                    'low'      => 0,
                    'outstock' => 0,
                ];
            }
            $qty   = (int)$row['QTY'];
            $value = (float)$row['price_sales'] * $qty;

            $groupedByType[$type]['items'][] = $row;
            $groupedByType[$type]['qty']     += $qty;
            $groupedByType[$type]['value']   += $value;
            if ($qty <= 0) {
                $groupedByType[$type]['outstock']++;
            } elseif ($qty <= 5) {
                $groupedByType[$type]['low']++;
            }
        }
        ksort($groupedByType, SORT_STRING | SORT_FLAG_CASE);
        ?>

        <?php if (count($groupedByType) > 0): ?>
            <?php foreach ($groupedByType as $typeName => $group): ?>
            <details class="category-group" open data-category="<?= htmlspecialchars($typeName) ?>">
                <summary class="category-summary">
                    <div class="category-title">
                        <i class="bi bi-chevron-right chevron"></i>
                        <i class="bi bi-tags-fill" style="color:#38bdf8;"></i>
                        <?= htmlspecialchars($typeName) ?>
                        <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 ms-1"><?= count($group['items']) ?> ລາຍການ</span>
                    </div>
                    <div class="category-meta">
                        <span>ຈຳນວນລວມ: <b><?= number_format($group['qty']) ?></b> ຢ່າງ</span>
                        <span>ມູນຄ່າລວມ: <b><?= number_format($group['value']) ?> ₭</b></span>
                        <button type="button" class="btn-action-sm no-print"
                                onclick="event.preventDefault(); event.stopPropagation(); printOnlyCategory(this);">
                            <i class="bi bi-printer"></i> ພິມສະເພາະປະເພດນີ້
                        </button>
                    </div>
                </summary>

                <div class="card-body p-0" style="overflow:hidden; background-color:#0b1120;">
                    <div class="table-responsive">
                        <table class="table align-middle report-table m-0">
                            <thead class="text-center">
                                <tr>
                                    <th style="width: 45px;" class="chk-col">
                                        <input type="checkbox" class="item-chk" title="ເລືອກທັງໝົດໃນປະເພດນີ້" onchange="toggleCategoryCheckboxes(this)">
                                    </th>
                                    <th style="width: 50px;">ລຳດັບ</th>
                                    <th style="width: 75px;">ຮູບ</th>
                                    <th class="text-start">ຊື່ສິນຄ້າ / ລະຫັດ</th>
                                    <th>ລາຄາຊື້</th>
                                    <th>ລາຄາຂາຍ</th>
                                    <th>ຈຳນວນ</th>
                                    <th>ມູນຄ່າລວມ</th>
                                    <th style="width: 90px;">ສະຖານະ</th>
                                    <th style="width: 70px;" class="action-col">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($group['items'] as $index => $row):
                                $price_buy   = (float)$row['price_buy'];
                                $price_sales = (float)$row['price_sales'];
                                $qty         = (int)$row['QTY'];
                                $total_price = $price_sales * $qty;

                                /* ກວດສອບຮູບພາບ */
                                $img_name = $row['Image'] ?? $row['image'] ?? '';
                                if (!empty($img_name) && file_exists("../uploads/" . $img_name)) {
                                    $img_path = "../uploads/" . $img_name;
                                } elseif (!empty($img_name) && file_exists("../uploads/products/" . $img_name)) {
                                    $img_path = "../uploads/products/" . $img_name;
                                } else {
                                    $img_path = "";
                                }
                            ?>
                            <tr class="text-center product-row">
                                <td class="chk-col">
                                    <input type="checkbox" class="item-chk row-checkbox" onchange="updateSelectionBar()">
                                </td>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?php if ($img_path != ""): ?>
                                        <img src="<?= $img_path ?>" class="product-img" alt="Product">
                                    <?php else: ?>
                                        <div class="report-no-img">
                                            <i class="bi bi-image" style="font-size: 16px;"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-start text-white">
                                    <span class="d-block text-print-dark"><?= htmlspecialchars($row['Pro_name']) ?></span>
                                    <small class="text-muted fw-normal" style="font-size:11px;">ID: <?= htmlspecialchars($row['Pro_ID']) ?></small>
                                </td>
                                <td class="buy-price">
                                    <?= number_format($price_buy, 0) ?> ₭
                                </td>
                                <td class="sale-price">
                                    <?= number_format($price_sales, 0) ?> ₭
                                </td>
                                <td class="fw-bold fs-6">
                                    <?= number_format($qty) ?> ແຜ່ນ
                                </td>
                                <td class="total-price fs-6">
                                    <?= number_format($total_price, 0) ?> ₭
                                </td>
                                <td>
                                    <?php if ($qty <= 0): ?>
                                        <span class="badge bg-dark text-danger border border-danger">ໝົດ</span>
                                    <?php elseif ($qty <= 5): ?>
                                        <span class="badge bg-danger">ໃກ້ໝົດ</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">ພ້ອມຂາຍ</span>
                                    <?php endif; ?>
                                </td>
                                <td class="action-col">
                                    <button type="button" class="btn btn-sm btn-outline-info p-1 px-2" title="ພິມສະເພາະລາຍການນີ້" onclick="printSingleRow(this)">
                                        <i class="bi bi-printer-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </details>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card report-card">
                <div class="card-body text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    ບໍ່ພົບຂໍ້ມູນສິນຄ້າໃນລະບົບ
                </div>
            </div>
        <?php endif; ?>

        <!-- ສ່ວນລົງລາຍເຊັນທ້າຍເອກະສານຕອນພິມ -->
        <div class="print-signature-area">
            <div class="signature-box">
                <p><b>ຜູ້ຈັດກອງ / ຜູ້ລາຍງານ</b></p>
                <div class="signature-space"></div>
                <p>ວັນທີ: ...../...../..........</p>
            </div>
            <div class="signature-box">
                <p><b>ຜູ້ກວດກາຄັງສິນຄ້າ</b></p>
                <div class="signature-space"></div>
                <p>ວັນທີ: ...../...../..........</p>
            </div>
            <div class="signature-box">
                <p><b>ຜູ້ອານຸມັດ / ຫົວໜ້າຝ່າຍ</b></p>
                <div class="signature-space"></div>
                <p>ວັນທີ: ...../...../..........</p>
            </div>
        </div>

    </div>

    <script>
    function updateSelectionBar() {
        const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
        const selectionBar = document.getElementById('selectionBar');
        const selectedCount = document.getElementById('selectedCount');

        if (checkedBoxes.length > 0) {
            selectionBar.style.display = 'flex';
            selectedCount.textContent = checkedBoxes.length;
        } else {
            selectionBar.style.display = 'none';
        }
    }

    function toggleCategoryCheckboxes(masterChk) {
        const table = masterChk.closest('table');
        const rowCheckboxes = table.querySelectorAll('.row-checkbox');
        rowCheckboxes.forEach(chk => {
            chk.checked = masterChk.checked;
        });
        updateSelectionBar();
    }

    function clearAllSelections() {
        document.querySelectorAll('.item-chk').forEach(chk => chk.checked = false);
        updateSelectionBar();
    }

    function printSelectedItems() {
        const checkedRows = document.querySelectorAll('.row-checkbox:checked');
        if (checkedRows.length === 0) {
            alert('ກະລຸນາເລືອກລາຍການສິນຄ້າຢ່າງນ້ອຍ 1 ລາຍການກ່ອນ!');
            return;
        }

        document.querySelectorAll('.product-row').forEach(row => {
            const chk = row.querySelector('.row-checkbox');
            if (!chk || !chk.checked) {
                row.classList.add('print-hide-temp');
            }
        });

        document.querySelectorAll('details.category-group').forEach(group => {
            const hasVisibleRow = group.querySelector('.product-row:not(.print-hide-temp)');
            if (!hasVisibleRow) {
                group.classList.add('print-hide-temp');
            } else {
                group.open = true;
            }
        });

        window.print();
        cleanupAfterPrint();
    }

    function printSingleRow(btn) {
        const targetRow = btn.closest('.product-row');
        const targetGroup = btn.closest('details.category-group');

        document.querySelectorAll('.product-row').forEach(row => {
            if (row !== targetRow) row.classList.add('print-hide-temp');
        });

        document.querySelectorAll('details.category-group').forEach(group => {
            if (group !== targetGroup) group.classList.add('print-hide-temp');
            else group.open = true;
        });

        window.print();
        cleanupAfterPrint();
    }

    function printOnlyCategory(btn) {
        const target = btn.closest('details.category-group');
        if (!target) return;

        document.querySelectorAll('details.category-group').forEach(function (d) {
            if (d !== target) d.classList.add('print-hide-temp');
        });
        target.open = true;
        document.body.classList.add('single-category-print');

        window.print();
        cleanupAfterPrint();
    }

    function cleanupAfterPrint() {
        const cleanup = function () {
            document.querySelectorAll('.print-hide-temp').forEach(function (el) {
                el.classList.remove('print-hide-temp');
            });
            document.body.classList.remove('single-category-print');
            window.removeEventListener('afterprint', cleanup);
        };
        window.addEventListener('afterprint', cleanup);
    }

    (function() {
        let wasOpen = [];
        window.addEventListener('beforeprint', function () {
            document.querySelectorAll('details.category-group').forEach(function (d) {
                wasOpen.push(d.open);
                d.open = true;
            });
        });
        window.addEventListener('afterprint', function () {
            document.querySelectorAll('details.category-group').forEach(function (d, i) {
                d.open = wasOpen[i];
            });
            wasOpen = [];
        });
    })();
    </script>

    <?php include '../includes/footer.php'; ?>