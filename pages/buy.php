<?php
$page_title = "Buy List";

include '../includes/header.php';
include '../includes/db.php';

/* GET DATA */
$rows = $pdo->query("
    SELECT b.*, s.Full_name AS Full_name
    FROM buy b
    LEFT JOIN supplier s ON b.Sup_ID = s.Sup_ID
    ORDER BY b.Buy_ID DESC
")->fetchAll();
?>

<style>
.card-dark{
    background:#111827;
    border:1px solid rgba(255,255,255,.08);
    border-radius:18px;
    padding:20px;
}

.table-dark{
    --bs-table-bg: transparent;
}

.img-box{
    width:55px;
    height:55px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid rgba(255,255,255,.1);
}
</style>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>📦 ຈັດການ ການສັ່ງຊື້ສິນຄ້າເຂົ້າຮ້ານ</h3>

        <a href="addproduct_buy.php" class="btn btn-warning">
            ➕ ເພີ່ມສິນຄ້າ
        </a>
    </div>

    <div class="card-dark">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ຮູບພາບ</th>
                        <th>ສິນຄ້າ</th>
                        <th>ຜູ້ສະໜອງ</th>
                        <th>ລາຄາ</th>
                        <th>ຈຳນວນ</th>
                        <th>ຫົວໜ່ວຍ</th>
                        <th>ລວມ</th>
                        <th>ວັນທີ / ເວລາ</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($rows as $i => $r): ?>
                <?php $total = $r['Pro_price'] * $r['QTY']; ?>

                    <tr>
                        <td><?= $i+1 ?></td>

                        <td>
                            <?php if(!empty($r['image']) && file_exists("../uploads/" . $r['image'])): ?>
                                <img src="../uploads/<?= $r['image'] ?>" class="img-box">
                            <?php else: ?>
                                <span class="text-muted" style="font-size: 11px;">ບໍ່ມີຮູບ</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($r['Pro_name']) ?></td>

                        <td><?= htmlspecialchars($r['Full_name'] ?? '-') ?></td>

                        <td><?= number_format($r['Pro_price']) ?></td>

                        <td><?= $r['QTY'] ?></td>

                        <td><?= $r['Unit'] ?></td>

                        <td style="color:orange;font-weight:bold">
                            <?= number_format($total) ?>
                        </td>

                        <td>
                            <?= !empty($r['Date']) ? date('d/m/Y H:i', strtotime($r['Date'])) : '-' ?>
                        </td>

                        <td>

                            <a href="edit_buy.php?id=<?= $r['Buy_ID'] ?>"
                               class="btn btn-warning btn-sm">
                                ✏️
                            </a>

                            <a href="delete_buy.php?id=<?= $r['Buy_ID'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this item?')">
                                🗑
                            </a>

                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>