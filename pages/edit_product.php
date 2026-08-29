<?php
$page_title = "ແກ້ໄຂສິນຄ້າ";

include '../includes/header.php';
include '../includes/db.php';

$msg = "";

/* =======================
   GET PRODUCT
======================= */
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE Pro_ID = ?
");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("ບໍ່ພົບສິນຄ້າ");
}

/* =======================
   GET PRODUCT TYPES
======================= */
$typeStmt = $pdo->query("
    SELECT *
    FROM product_type
    ORDER BY Pro_type_name ASC
");
$productTypes = $typeStmt->fetchAll(PDO::FETCH_ASSOC);

/* =======================
   IMAGE UPLOAD
======================= */
function uploadImage($file)
{
    if (empty($file['name'])) {
        return '';
    }

    $uploadDir = '../uploads/products/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','gif','webp'];

    if (!in_array($ext, $allowed)) {
        return '';
    }

    $newName = time() . '_' . uniqid() . '.' . $ext;

    $destination = $uploadDir . $newName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $newName;
    }

    return '';
}

/* =======================
   UPDATE PRODUCT
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $image = $product['image'];

    if (!empty($_FILES['image']['name'])) {

        $newImage = uploadImage($_FILES['image']);

        if ($newImage) {

            if (
                !empty($product['image']) &&
                file_exists('../uploads/products/' . $product['image'])
            ) {
                unlink('../uploads/products/' . $product['image']);
            }

            $image = $newImage;
        }
    }

    try {

        $stmt = $pdo->prepare("
            UPDATE products
            SET
                Pro_name     = ?,
                Pro_type_ID  = ?,
                QTY          = ?,
                Pro_price    = ?,
                Unit         = ?,
                price_sales  = ?,
                price_buy    = ?,
                image        = ?
            WHERE Pro_ID = ?
        ");

        $stmt->execute([
            $_POST['Pro_name'],
            $_POST['Pro_type_ID'],
            $_POST['QTY'],
            $_POST['Pro_price'],
            $_POST['Unit'],
            $_POST['price_sales'],
            $_POST['price_buy'],
            $image,
            $id
        ]);

        header("Location: products.php?msg=updated");
        exit;

    } catch(PDOException $e) {

        $msg = '
        <div class="alert alert-danger">
            '.$e->getMessage().'
        </div>';
    }
}
?>

<?= $msg ?>

<div class="page-header animate-in">
    <div>
        <h1>
            <i class="bi bi-pencil-square me-2"></i>
            ແກ້ໄຂສິນຄ້າ
        </h1>

        <p>ອັບເດດຂໍ້ມູນສິນຄ້າ</p>
    </div>

    <a href="products.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        ກັບຄືນ
    </a>
</div>

<div class="card-dark animate-in">

<form method="POST" enctype="multipart/form-data">

<div class="row g-4">

<div class="col-md-8">

<div class="row g-3">

<div class="col-md-12">
<label>ຊື່ສິນຄ້າ</label>
<input
    type="text"
    name="Pro_name"
    class="form-control"
    required
    value="<?= htmlspecialchars($product['Pro_name']) ?>">
</div>

<div class="col-md-6">
<label>ປະເພດສິນຄ້າ</label>

<select
    name="Pro_type_ID"
    class="form-select"
    required>

    <option value="">
        -- ເລືອກປະເພດ --
    </option>

    <?php foreach($productTypes as $type): ?>

        <option
            value="<?= $type['Pro_type_ID'] ?>"
            <?= $product['Pro_type_ID'] == $type['Pro_type_ID'] ? 'selected' : '' ?>>

            <?= htmlspecialchars($type['Pro_type_name']) ?>

        </option>

    <?php endforeach; ?>

</select>
</div>

<div class="col-md-6">
<label>ຈຳນວນ</label>
<input
    type="number"
    name="QTY"
    class="form-control"
    value="<?= $product['QTY'] ?>">
</div>

<div class="col-md-6">
<label>ລາຄາຊື້</label>
<input
    type="number"
    name="price_buy"
    class="form-control"
    value="<?= $product['price_buy'] ?>">
</div>

<div class="col-md-6">
<label>ລາຄາຂາຍ</label>
<input
    type="number"
    name="price_sales"
    class="form-control"
    value="<?= $product['price_sales'] ?>">
</div>

<div class="col-md-6">
<label>ລາຄາອ້າງອີງ</label>
<input
    type="number"
    step="0.01"
    name="Pro_price"
    class="form-control"
    value="<?= $product['Pro_price'] ?>">
</div>

<div class="col-md-6">
<label>ຫົວໜ່ວຍ</label>
<input
    type="text"
    name="Unit"
    class="form-control"
    value="<?= htmlspecialchars($product['Unit']) ?>">
</div>

</div>
</div>

<div class="col-md-4">

<label>ຮູບສິນຄ້າ</label>

<input
    type="file"
    name="image"
    class="form-control"
    accept="image/*">

<div class="mt-3 text-center">

<?php if(!empty($product['image'])): ?>

<img
    src="../uploads/products/<?= htmlspecialchars($product['image']) ?>"
    style="
        max-width:200px;
        border-radius:10px;
        border:1px solid #ccc;
    ">

<?php endif; ?>

</div>

</div>

</div>

<hr>

<div class="text-end">

<a href="products.php" class="btn btn-secondary">
    ຍົກເລີກ
</a>

<button type="submit" class="btn btn-success">
    <i class="bi bi-save"></i>
    ບັນທຶກ
</button>

</div>

</form>

</div>

<?php include '../includes/footer.php'; ?>