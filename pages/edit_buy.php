<?php
include '../includes/db.php';

$id = $_GET['id'] ?? 0;

/* UPDATE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $imageName = $_POST['old_image'];

    if (!empty($_FILES['image']['name'])) {

        $imageName = time() . '_' . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/" . $imageName
        );
    }

    $stmt = $pdo->prepare("
        UPDATE buy SET
            Pro_name=?,
            Pro_price=?,
            QTY=?,
            Unit=?,
            image=?
        WHERE Buy_ID=?
    ");

    $stmt->execute([
        $_POST['Pro_name'],
        $_POST['Pro_price'],
        $_POST['QTY'],
        $_POST['Unit'],
        $imageName,
        $id
    ]);

    header("Location: buy.php");
    exit;
}

/* GET DATA */
$stmt = $pdo->prepare("SELECT * FROM buy WHERE Buy_ID=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

include '../includes/header.php';
?>

<style>
body{
    background:#0b1120;
}

.edit-card{
    background:#111827;
    border:1px solid rgba(255,255,255,.08);
    border-radius:18px;
    padding:25px;
}

.form-control{
    background:#1f2937;
    border:1px solid rgba(255,255,255,.1);
    color:#fff;
}

.form-control:focus{
    background:#1f2937;
    color:#fff;
    border-color:#f59e0b;
    box-shadow:none;
}

.label{
    color:#d1d5db;
    margin-bottom:5px;
}

.preview{
    width:90px;
    border-radius:10px;
    margin-top:10px;
    border:1px solid rgba(255,255,255,.1);
}

.btn-save{
    background:linear-gradient(135deg,#f59e0b,#fbbf24);
    border:none;
    color:#111827;
    font-weight:700;
    width:100%;
    padding:12px;
    border-radius:12px;
}
</style>

<div class="container mt-5">

    <div class="edit-card">

        <h4 class="text-light mb-3">✏️ Edit Product</h4>

        <!-- INFO -->
        <div class="mb-3 text-secondary">
            📅 Date: <?= $data['Date'] ?? '-' ?> |
            ⏱ Created: <?= $data['created_at'] ?? '-' ?> |
            📦 Unit: <?= $data['Unit'] ?? '-' ?>
        </div>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="old_image" value="<?= $data['image'] ?>">

            <div class="mb-2">
                <div class="label">Product Name</div>
                <input type="text" name="Pro_name"
                       value="<?= $data['Pro_name'] ?>"
                       class="form-control" required>
            </div>

            <div class="mb-2">
                <div class="label">Price</div>
                <input type="number" name="Pro_price"
                       value="<?= $data['Pro_price'] ?>"
                       class="form-control">
            </div>

            <div class="mb-2">
                <div class="label">Qty</div>
                <input type="number" name="QTY"
                       value="<?= $data['QTY'] ?>"
                       class="form-control">
            </div>

            <div class="mb-2">
                <div class="label">Unit</div>
                <input type="text" name="Unit"
                       value="<?= $data['Unit'] ?>"
                       class="form-control">
            </div>

            <div class="mb-3">
                <div class="label">Image</div>
                <input type="file" name="image" class="form-control">

                <?php if($data['image']): ?>
                    <img src="../uploads/<?= $data['image'] ?>" class="preview">
                <?php endif; ?>
            </div>

            <button class="btn-save">💾 Save Changes</button>

            <a href="buy.php" class="btn btn-secondary w-100 mt-2">
                ⬅ Back
            </a>

        </form>

    </div>

</div>

<?php include '../includes/footer.php'; ?>