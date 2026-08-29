<?php
$page_title = "ໃບສົ່ງເຄື່ອງ";

include '../includes/header.php';
include '../includes/db.php';

/* =========================
   GET SALE ID
========================= */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("<div class='container mt-4'><div class='alert alert-danger'>ບໍ່ພົບລະຫັດການຂາຍ</div></div>");
}

/* =========================
   GET SALE HEADER
========================= */
$stmt = $pdo->prepare("
    SELECT
        s.Sales_ID,
        s.Sales_date,
        s.Total_Price,
        s.Address,

        c.Cus_ID,
        c.Full_name  AS Full_name,
        c.Address    AS Cddress,
        c.Number     AS Number,

        e.Full_name  AS Full_name

    FROM sales s

    LEFT JOIN salesdetail sd ON sd.Sales_ID = s.Sales_ID
    LEFT JOIN employee   e  ON sd.Em_ID    = e.Em_ID
    LEFT JOIN customer   c  ON sd.Cus_ID   = c.Cus_ID

    WHERE s.Sales_ID = ?
    LIMIT 1
");
$stmt->execute([$id]);
$sale = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sale) {
    die("<div class='container mt-4'><div class='alert alert-danger'>ບໍ່ພົບຂໍ້ມູນການຂາຍ #$id</div></div>");
}

/* =========================
   GET SALE ITEMS
========================= */
$items = $pdo->prepare("
    SELECT
        sd.SalesDetail_ID,
        sd.QTY,
        sd.UnitPrice,
        sd.Total_Price,
        p.Pro_name,
        p.Unit,
        p.image
    FROM salesdetail sd
    LEFT JOIN products p ON sd.Pro_ID = p.Pro_ID
    WHERE sd.Sales_ID = ?
    ORDER BY sd.SalesDetail_ID ASC
");
$items->execute([$id]);
$details = $items->fetchAll(PDO::FETCH_ASSOC);

/* GRAND TOTAL */
$grandTotal = 0;
foreach ($details as $d) {
    $grandTotal += $d['Total_Price'];
}

/* INVOICE NUMBER */
$invNo = 'INV' . date('ym', strtotime($sale['Sales_date'])) . '-' . str_pad($sale['Sales_ID'], 4, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<title>ໃບສໍ້າຄັນ #<?= $invNo ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;700&display=swap');

  *  { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Sarabun', sans-serif;
    background: #f0f0f0;
    padding: 30px 0;
  }

  /* ========== WRAPPER ========== */
  .bill-wrap {
    width: 210mm;
    min-height: 297mm;
    background: #fff;
    margin: 0 auto;
    padding: 18mm 16mm;
    box-shadow: 0 4px 24px rgba(0,0,0,.15);
    position: relative;
  }

  /* ========== TOP HEADER ========== */
  .shop-gov {
    text-align: center;
    font-size: 12.5px;
    line-height: 1.7;
    color: #222;
    margin-bottom: 4px;
  }
  .shop-gov strong { font-weight: 700; }
  .shop-divider {
    text-align: center;
    letter-spacing: 3px;
    color: #888;
    font-size: 11px;
    margin: 4px 0;
  }
  .shop-name {
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    color: #111;
    margin: 6px 0 2px;
  }
  .shop-info {
    text-align: center;
    font-size: 11px;
    color: #444;
    line-height: 1.7;
  }

  /* ========== BADGE ========== */
  .inv-badge {
    text-align: center;
    margin: 12px 0 10px;
  }
  .inv-badge span {
    display: inline-block;
    font-size: 22px;
    font-weight: 700;
    border: 2.5px solid #111;
    padding: 4px 20px;
    letter-spacing: 3px;
    color: #111;
  }

  /* ========== INFO GRID ========== */
  .info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px 20px;
    font-size: 12.5px;
    color: #222;
    margin-bottom: 14px;
    border: 1px solid #bbb;
    padding: 10px 14px;
    border-radius: 4px;
  }
  .info-grid .label { color: #555; }
  .info-right-col { text-align: right; }

  /* ========== TABLE ========== */
  .inv-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }
  .inv-table th {
    background: #222;
    color: #fff;
    padding: 7px 8px;
    font-weight: 500;
    font-size: 12px;
    text-align: center;
    border: 1px solid #333;
  }
  .inv-table td {
    padding: 6px 8px;
    border: 1px solid #ccc;
    vertical-align: middle;
    color: #222;
  }
  .inv-table td.center { text-align: center; }
  .inv-table td.right  { text-align: right; font-variant-numeric: tabular-nums; }
  .inv-table tbody tr:nth-child(even) { background: #f9f9f9; }

  /* fill empty rows */
  .empty-row td { height: 28px; }

  /* ========== TOTAL ========== */
  .total-box {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 16px;
    border: 1px solid #bbb;
    padding: 8px 14px;
    margin-top: -1px;
    background: #f5f5f5;
  }
  .total-box .t-label { font-size: 13px; color: #444; }
  .total-box .t-val   { font-size: 18px; font-weight: 700; color: #111; }

  /* ========== NOTE ========== */
  .note-text {
    font-size: 11px;
    color: #555;
    margin-top: 8px;
    font-style: italic;
  }

  /* ========== SIGN ========== */
  .sign-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 36px;
    font-size: 12px;
    color: #444;
    text-align: center;
  }
  .sign-line {
    border-top: 1px solid #999;
    margin: 32px 24px 6px;
  }

  /* ========== FOOTER NOTE ========== */
  .footer-note {
    text-align: center;
    font-size: 11px;
    color: #666;
    margin-top: 18px;
    border-top: 1px dashed #ccc;
    padding-top: 8px;
  }

  /* ========== NO-PRINT TOOLBAR ========== */
  .toolbar {
    width: 210mm;
    margin: 0 auto 16px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
  }
  .toolbar button, .toolbar a {
    padding: 8px 18px;
    border-radius: 6px;
    border: none;
    font-size: 13px;
    font-family: 'Sarabun', sans-serif;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .btn-print { background: #222; color: #fff; }
  .btn-back  { background: #f0f0f0; color: #333; border: 1px solid #ccc; }

  /* ========== PRINT ========== */
  @media print {
    body        { background: #fff; padding: 0; }
    .toolbar    { display: none; }
    .bill-wrap  {
      width: 100%;
      min-height: unset;
      box-shadow: none;
      padding: 10mm 12mm;
      margin: 0;
    }
  }
</style>
</head>
<body>

<!-- TOOLBAR (hidden on print) -->
<div class="toolbar">
  <a href="sales_detail.php" class="btn-back">
    <i class="bi bi-arrow-left"></i> ກັບຄືນ
  </a>
  <button class="btn-print" onclick="window.print()">
    <i class="bi bi-printer-fill"></i> ພິມໃບສໍ້າຄັນ
  </button>
</div>

<!-- BILL -->
<div class="bill-wrap">

  <!-- GOV HEADER -->
  <div class="shop-gov">
    <strong>ລາຊະວົງຄະປະຊາ ປະຊາທິປະໄຕ ປະຊາຊົນລາວ</strong><br>
    ສັນຕິພາບ ເອກະລາດ ປະຊາທິປະໄຕ ເອກະພາບ ວັດທະນະຖາວອນ
  </div>
  <div class="shop-divider">· · · · · · · · · · · · · · · · · · · · · · · · · · ·</div>

  <div class="shop-name">ຮ້ານ ບຸນຫານ ຈຳໜ່າຍ ອຸໄຫຼ້ສໍາໂນດສຍ SCG ແລະ ສີ TOA</div>
  <div class="shop-info">
    ບ້ານຕໍ່ງໂຄ້ ເລກທີ 015 ພະເສຍໃຫຍ່ ເມືອງສີໂຄດຕະບອງ ນະຄອນຫຼວງວຽງຈັນ<br>
    (020) 222-34459 / 556-68868 / 230-45555 / 555-16478 / 021-620068-69
  </div>

  <!-- BADGE -->
  <div class="inv-badge"><span>ໃບສໍ້າຄັນ</span></div>

  <!-- INFO -->
  <div class="info-grid">
    <div>
      <div><span class="label">ລະຫັດລູກຄ້າ :</span>
        <?php
        $cusCode = $sale['Cus_ID']
            ? 'AR' . date('y', strtotime($sale['Sales_date'])) . '-' . str_pad($sale['Cus_ID'], 5, '0', STR_PAD_LEFT)
            : '-';
        echo htmlspecialchars($cusCode);
        ?>
      </div>
      <div><span class="label">ຊື່ລູກຄ້າ :</span> <?= htmlspecialchars($sale['Full_name'] ?? 'ທົ່ວໄປ') ?></div>
      <div><span class="label">ທີ່ຢູ່ :</span> <?= htmlspecialchars($sale['address'] ?? $sale['Address'] ?? '-') ?></div>
      <div><span class="label">ໂທ :</span> <?= htmlspecialchars($sale['Number'] ?? '-') ?></div>
    </div>
    <div class="info-right-col">
      <div><span class="label">ວັນທີ :</span> <?= date('d/m/Y', strtotime($sale['Sales_date'])) ?></div>
      <div><span class="label">ເລກທີ :</span> <?= $invNo ?></div>
      <div style="font-size:11px;color:#666;margin-top:4px">
        ຮັບຊໍາ: <?= date('d/m/Y', strtotime($sale['Sales_date'])) ?>
        ເວລາ <?= date('H:i', strtotime($sale['Sales_date'])) ?> ໂມງ
      </div>
      <?php if ($sale['Em_name']): ?>
      <div style="margin-top:4px"><span class="label">ພະນັກງານ :</span> <?= htmlspecialchars($sale['Full_name']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- TABLE -->
  <table class="inv-table">
    <thead>
      <tr>
        <th style="width:5%">ລ/ດ</th>
        <th style="width:40%;text-align:left">ລາຍການສິນຄ້າ</th>
        <th style="width:8%">ຫົວໜ່ວຍ</th>
        <th style="width:12%">ຈໍານວນ</th>
        <th style="width:15%">ລາຄາ (ບາດ)</th>
        <th style="width:20%">ລວມຈໍານວນເງິນ</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($details as $i => $d): ?>
      <tr>
        <td class="center"><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($d['Pro_name']) ?></td>
        <td class="center"><?= htmlspecialchars($d['Unit']) ?></td>
        <td class="right"><?= number_format($d['QTY']) ?></td>
        <td class="right"><?= number_format($d['UnitPrice']) ?></td>
        <td class="right" style="font-weight:500"><?= number_format($d['Total_Price']) ?></td>
      </tr>
      <?php endforeach; ?>

      <?php
      /* ---- fill blank rows to at least 10 rows ---- */
      $fill = max(0, 10 - count($details));
      for ($r = 0; $r < $fill; $r++): ?>
      <tr class="empty-row">
        <td></td><td></td><td></td><td></td><td></td><td></td>
      </tr>
      <?php endfor; ?>
    </tbody>
  </table>

  <!-- TOTAL -->
  <div class="total-box">
    <span class="t-label">ລວມຈໍານວນເງິນ (ບາດ)</span>
    <span class="t-val"><?= number_format($grandTotal, 2) ?></span>
  </div>

  <!-- NOTE -->
  <p class="note-text">
    ອັດຕາແລກທ່ຽນແມ່ນຄິດໄລ່ຕາມເລກບີ້ຈ່າຍເງິນ &nbsp;·&nbsp;
    ນຳໃບສີ້ຄ່ຳຂ່ຳ TOA ຂາຍໃນ 90 ວັນ ມີສ່ວນຫຼຸດ 5–10%
  </p>

  <!-- SIGNATURES -->
  <div class="sign-row">
    <div>
      <div class="sign-line"></div>
      ຜູ້ສົ່ງ, ວັນທີ ............<br>
      <span style="font-size:11px">ຜູ້ຂາຍສິນຄ້າ ຫຼື ຜູ້ຈ່າຍເງິນ</span>
    </div>
    <div>
      <div class="sign-line"></div>
      ຜູ້ຮັບ, ວັນທີ ............<br>
      <span style="font-size:11px">ຜູ້ຂາຍສິນຄ້າ ຫຼື ຜູ້ຮັບເງິນ</span>
    </div>
  </div>

  <!-- FOOTER -->
  <div class="footer-note">
    ໝາຍເຫດ: ສໍາຄັດສິ້ຄ່ຳຂ່ຳຂາຍໃນ 30–45 ວັນ ເພື່ອໃຫ້ແມ່ນຢູ່ສະພາບຂາຍລາຍທິນໄດ້
  </div>

</div><!-- end .bill-wrap -->

</body>
</html>