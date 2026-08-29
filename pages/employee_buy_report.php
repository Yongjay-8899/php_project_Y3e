<?php
$page_title = "ລາຍງານການສັ່ງຊື້ຂອງພະນັກງານ";

include '../includes/header.php';
include '../includes/db.php';

$search = $_GET['search'] ?? '';

/* =========================
   QUERY
========================= */
$sql = "
    SELECT
        b.Buy_ID,
        b.Date,
        b.Pro_Price,

        e.Em_ID,
        e.Full_name AS Employee_Name,

        p.Pro_name,
        p.Unit,

        bd.QTY,
        bd.UnitPrice,
        bd.Total_Price AS Detail_Total

    FROM buydetail bd

    LEFT JOIN buy b
        ON bd.Buy_ID = b.Buy_ID

    LEFT JOIN employee e
        ON bd.Em_ID = e.Em_ID

    LEFT JOIN products p
        ON bd.Pro_ID = p.Pro_ID
";

if (!empty($search)) {

    $sql .= "
        WHERE
            e.Full_name LIKE :search
            OR p.Pro_name LIKE :search
            OR b.Buy_ID LIKE :search
    ";
}

$sql .= " ORDER BY b.Buy_ID DESC";

$stmt = $pdo->prepare($sql);

if (!empty($search)) {
    $stmt->bindValue(':search', "%$search%");
}

$stmt->execute();

$reports = $stmt->fetchAll();

/* =========================
   SUMMARY
========================= */
$totalBuy = 0;
$totalQty = 0;

foreach ($reports as $r) {

    $totalBuy += $r['Detail_Total'];
    $totalQty += $r['QTY'];
}
?>

<style>

.report-container{
    padding:20px;
}

.summary-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:20px;
}

.summary-card{
    background:linear-gradient(135deg,#1f1f2e,#2c2c44);
    border-radius:18px;
    padding:20px;
    color:#fff;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
    transition:.3s;
}

.summary-card:hover{
    transform:translateY(-3px);
}

.summary-card h3{
    margin-top:10px;
    color:#ff9800;
}

.report-card{
    background:#1f1f2e;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.25);
}

.report-header{
    background:linear-gradient(135deg,#0d6efd,#00bcd4);
    padding:20px;
    color:#fff;
}

.search-box{
    padding:15px;
    background:#222;
}

.search-box input{
    width:100%;
    padding:12px 15px;
    border:none;
    border-radius:12px;
    background:#2c2c3f;
    color:#fff;
    outline:none;
}

.report-table{
    width:100%;
    border-collapse:collapse;
}

.report-table thead{
    background:#2b2b3d;
}

.report-table th{
    padding:15px;
    color:#fff;
    text-align:left;
}

.report-table td{
    padding:15px;
    color:#ddd;
    border-bottom:1px solid rgba(255,255,255,.05);
}

.report-table tbody tr:hover{
    background:rgba(255,255,255,.03);
}

.qty-badge{
    background:#ff9800;
    color:#fff;
    padding:5px 12px;
    border-radius:20px;
    font-size:13px;
}

.price{
    color:#00e676;
    font-weight:bold;
}

.total{
    color:#03a9f4;
    font-weight:bold;
}

.empty-box{
    text-align:center;
    padding:60px;
    color:#aaa;
}

@media(max-width:768px){

    .report-table thead{
        display:none;
    }

    .report-table,
    .report-table tbody,
    .report-table tr,
    .report-table td{
        display:block;
        width:100%;
    }

    .report-table tr{
        margin-bottom:15px;
        background:#252538;
        border-radius:12px;
        overflow:hidden;
    }

    .report-table td{
        text-align:right;
        padding-left:50%;
        position:relative;
    }

    .report-table td::before{
        content:attr(data-label);
        position:absolute;
        left:15px;
        color:#999;
        font-weight:bold;
    }
}

</style>

<div class="report-container">

    <!-- SUMMARY -->
    <div class="summary-grid">

        <div class="summary-card">
            <i class="bi bi-cart-fill" style="font-size:30px;"></i>
            <h3><?= count($reports) ?></h3>
            <p>ລາຍການສັ່ງຊື້</p>
        </div>

        <div class="summary-card">
            <i class="bi bi-cash-stack" style="font-size:30px;"></i>
            <h3><?= number_format($totalBuy,2) ?></h3>
            <p>ມູນຄ່າລວມ</p>
        </div>

        <div class="summary-card">
            <i class="bi bi-box-seam" style="font-size:30px;"></i>
            <h3><?= number_format($totalQty) ?></h3>
            <p>ຈຳນວນສິນຄ້າ</p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="report-card">

        <div class="report-header">
            <h2>
                <i class="bi bi-file-earmark-text"></i>
                ລາຍງານການສັ່ງຊື້ຂອງພະນັກງານ
            </h2>
        </div>

        <!-- SEARCH -->
        <div class="search-box">

            <form method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Search Employee, Product..."
                    value="<?= htmlspecialchars($search) ?>">

            </form>

        </div>

        <?php if(count($reports) > 0): ?>

        <div class="table-responsive">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>Buy ID</th>
                        <th>Employee</th>
                        <th>Product</th>
                        <th>Unit</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Date</th>
                    </tr>

                </thead>

                <tbody>

                <?php foreach($reports as $row): ?>

                    <tr>

                        <td data-label="Buy ID">
                            #<?= $row['Buy_ID'] ?>
                        </td>

                        <td data-label="Employee">
                            <?= htmlspecialchars($row['Employee_Name'] ?? '-') ?>
                        </td>

                        <td data-label="Product">
                            <?= htmlspecialchars($row['Pro_name'] ?? '-') ?>
                        </td>

                        <td data-label="Unit">
                            <?= htmlspecialchars($row['Unit'] ?? '-') ?>
                        </td>

                        <td data-label="Qty">
                            <span class="qty-badge">
                                <?= number_format($row['QTY']) ?>
                            </span>
                        </td>

                        <td data-label="Price" class="price">
                            <?= number_format($row['UnitPrice'],2) ?>
                        </td>

                        <td data-label="Total" class="total">
                            <?= number_format($row['Detail_Total'],2) ?>
                        </td>

                        <td data-label="Date">
                            <?= date('d/m/Y H:i', strtotime($row['Buy_Date'])) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php else: ?>

        <div class="empty-box">

            <i class="bi bi-inbox" style="font-size:60px;"></i>

            <h4>No Data Found</h4>

        </div>

        <?php endif; ?>

    </div>

</div>

<?php include '../includes/footer.php'; ?>