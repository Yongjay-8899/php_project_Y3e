<?php
$page_title = "Product_type";

include '../includes/db.php';

$msg = '';

/* =========================================
   CREATE UPLOAD FOLDER
========================================= */
if (!file_exists('../uploads')) {

    mkdir('../uploads', 0777, true);

}

/* =========================================
   CRUD PRODUCT TYPE
========================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'];

    /* IMAGE */
    $imageName = '';

    if (!empty($_FILES['image']['name'])) {

        $imageName =
            time() . '_' .
            $_FILES['image']['name'];

        move_uploaded_file(

            $_FILES['image']['tmp_name'],

            '../uploads/' . $imageName

        );
    }

    /* ADD */
    if ($action === 'add') {

        $stmt = $pdo->prepare("
            INSERT INTO product_type
            (
                Pro_type_name,
                image
            )
            VALUES
            (
                ?,
                ?
            )
        ");

        $stmt->execute([

            $_POST['Pro_type_name'],
            $imageName

        ]);

        $msg = '
        <div class="alert alert-success">
            ✅ Add Success
        </div>';
    }

    /* EDIT */
    if ($action === 'edit') {

        /* OLD IMAGE */
        $old = $pdo->prepare("
            SELECT image
            FROM product_type
            WHERE Pro_type_ID = ?
        ");

        $old->execute([
            $_POST['Pro_type_ID']
        ]);

        $oldData = $old->fetch();

        if (empty($imageName)) {

            $imageName = $oldData['image'];

        }

        $stmt = $pdo->prepare("
            UPDATE product_type
            SET
                Pro_type_name = ?,
                image = ?
            WHERE Pro_type_ID = ?
        ");

        $stmt->execute([

            $_POST['Pro_type_name'],
            $imageName,
            $_POST['Pro_type_ID']

        ]);

        $msg = '
        <div class="alert alert-warning">
            ✅ Update Success
        </div>';
    }
}

/* DELETE */
if (isset($_GET['delete'])) {

    $stmt = $pdo->prepare("
        DELETE FROM product_type
        WHERE Pro_type_ID = ?
    ");

    $stmt->execute([
        (int)$_GET['delete']
    ]);

    header("Location: product_type.php");
    exit();
}

/* EDIT DATA */
$editData = null;

if (isset($_GET['edit'])) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM product_type
        WHERE Pro_type_ID = ?
    ");

    $stmt->execute([
        (int)$_GET['edit']
    ]);

    $editData = $stmt->fetch();
}

/* GET TYPES */
$types = $pdo->query("
    SELECT *
    FROM product_type
    ORDER BY Pro_type_name ASC
")->fetchAll();

include '../includes/header.php';
?>

<?= $msg ?>

<style>
.type-card{
    background:#1f1f1f;
    border:1px solid #333;
    border-radius:16px;
    padding:20px;
    transition:0.3s;
    text-align:center;
    height:100%;
}

.type-card:hover{
    transform:translateY(-5px);
    border-color:#f59e0b;
}

.type-image{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:16px;
    margin-bottom:15px;
}

.action-btn{
    width:35px;
    height:35px;
    border:none;
    border-radius:10px;
}
</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="text-white">
            <i class="bi bi-tags-fill me-2"></i>
            ປະເພດສິນຄ້າ
        </h2>

    </div>

    <button
        class="btn btn-warning"
        data-bs-toggle="modal"
        data-bs-target="#typeModal">

        <i class="bi bi-plus-circle"></i>
        ເພີ່ມປະເພດ

    </button>

</div>

<!-- TYPES -->
<div class="row g-4">

<?php foreach ($types as $t): ?>

    <div class="col-md-3">

        <div class="type-card">

            <a
                href="products.php?type=<?= $t['Pro_type_ID'] ?>"
                style="text-decoration:none;">

                <!-- IMAGE -->
                <?php if(!empty($t['image'])): ?>

                    <img
                        src="../uploads/<?= $t['image'] ?>"
                        class="type-image">

                <?php else: ?>

                    <img
                        src="https://via.placeholder.com/100"
                        class="type-image">

                <?php endif; ?>

                <!-- NAME -->
                <h5 class="text-white">

                    ID <?= $t['Pro_type_ID'] ?>
                    -
                    <?= htmlspecialchars($t['Pro_type_name']) ?>

                </h5>

            </a>

            <!-- ACTION -->
            <div class="d-flex justify-content-center gap-2 mt-3">

                <a
                    href="?edit=<?= $t['Pro_type_ID'] ?>"
                    class="btn btn-warning btn-sm">

                    <i class="bi bi-pencil"></i>

                </a>

                <a
                    href="?delete=<?= $t['Pro_type_ID'] ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this type ?')">

                    <i class="bi bi-trash"></i>

                </a>

            </div>

        </div>

    </div>

<?php endforeach; ?>

</div>

<!-- MODAL -->
<div class="modal fade"
     id="typeModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content bg-dark text-white">

            <div class="modal-header border-secondary">

                <h5 class="modal-title">

                    <?= $editData
                        ? 'Edit Product Type'
                        : 'Add Product Type' ?>

                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form
                method="POST"
                enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="action"
                    value="<?= $editData ? 'edit' : 'add' ?>">

                <?php if ($editData): ?>

                    <input
                        type="hidden"
                        name="Pro_type_ID"
                        value="<?= $editData['Pro_type_ID'] ?>">

                <?php endif; ?>

                <div class="modal-body">

                    <!-- NAME -->
                    <label class="mb-2">
                       ຊື່ປະເພດສິນຄ້າ
                    </label>

                    <input
                        type="text"
                        name="Pro_type_name"
                        class="form-control mb-3"
                        required
                        value="<?= $editData['Pro_type_name'] ?? '' ?>">

                    <!-- IMAGE -->
                    <label class="mb-2">
                       ຮູບສິນຄ້າ
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control">

                </div>

                <div class="modal-footer border-secondary">

                    <button
                        type="submit"
                        class="btn btn-warning">

                        ບັນທຶກ

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- AUTO OPEN EDIT -->
<script>
<?php if ($editData): ?>

document.addEventListener('DOMContentLoaded', function () {

    new bootstrap.Modal(
        document.getElementById('typeModal')
    ).show();

});

<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>
