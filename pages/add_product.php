<?php
// 1. ເອີ້ນໄຟລ໌ເຊື່ອມຕໍ່ຖານຂໍ້ມູນຂຶ້ນມາກ່ອນ ເພື່ອບໍ່ໃຫ້ມີ HTML ຖືກສົ່ງອອກໄປ
include '../includes/db.php';

$msg = '';

// ດຶງຂໍ້ມູນປະເພດສິນຄ້າໄວ້ໃຊ້ໃນ Select Option
$productTypes = $pdo->query("
    SELECT *
    FROM product_type
    ORDER BY Pro_type_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

// 2. ຈັດການຂໍ້ມູນຫຼັງກົດປຸ່ມ Submit (POST) ໃຫ້ສຳເລັດກ່ອນເອີ້ນ Header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $image = '';

    // ລອຈິກການອັບໂຫຼດຮູບພາບ
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/products/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allowed)) {
            $image = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $uploadDir . $image
            );
        }
    }

    // ບັນທຶກຂໍ້ມູນລົງຖານຂໍ້ມູນ
    try {
        $stmt = $pdo->prepare("
            INSERT INTO products
            (
                Pro_name,
                Pro_type_ID,
                QTY,
                Unit,
                Pro_price,
                price_buy,
                price_sales,
                image
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $stmt->execute([
            $_POST['Pro_name'],
            $_POST['Pro_type_ID'],
            (int)$_POST['QTY'],
            $_POST['Unit'],
            floatval($_POST['Pro_price']),
            floatval($_POST['price_buy']),
            floatval($_POST['price_sales']),
            $image
        ]);

        // ເມື່ອບັນທຶກສຳເລັດ ໃຫ້ກັບໄປໜ້າຫຼັກພ້ອມສົ່ງສະຖານະ
        header("Location: products.php?msg=added");
        exit();

    } catch (PDOException $e) {
        $msg = '<div class="alert alert-danger border-0 shadow-sm rounded-3">❌ ຜິດພາດ: ' . $e->getMessage() . '</div>';
    }
}

// 3. ເອີ້ນໄຟລ໌ Header ຫຼັງຈາກ Logic ທຸກຢ່າງເຮັດວຽກສຳເລັດແລ້ວ
$page_title = "ເພີ່ມສິນຄ້າ";
include '../includes/header.php';
?>

<style>
body { background-color: #121212; color: #e0e0e0; }
.page-header { background: transparent; padding: 10px 0; border: none; }
.card-dark { 
    background: #1e1e1e; 
    border-radius: 18px; 
    padding: 30px; 
    border: 1px solid #2b2b2b;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}
.form-label-dark { color: #8c8c8c; font-weight: 600; font-size: 0.85rem; margin-bottom: 8px; text-transform: uppercase; }
.form-control-dark { 
    background-color: #161616 !important; 
    border: 1px solid #333 !important; 
    color: #fff !important; 
    border-radius: 12px;
    padding: 11px 16px;
}
.form-control-dark:focus { 
    border-color: #ffc107 !important; 
    box-shadow: 0 0 0 0.25rem rgba(255,193,7,0.18) !important; 
}
.btn-warning { background-color: #ffc107; border: none; color: #121212; font-weight: 600; border-radius: 10px; padding: 10px 24px; transition: all 0.25s ease; }
.btn-warning:hover { background-color: #ffca28; transform: translateY(-2px); color: #121212; box-shadow: 0 5px 15px rgba(255,193,7,0.3); }
.btn-secondary { background-color: #2a2a2a; border: 1px solid #3d3d3d; color: #b3b3b3; border-radius: 10px; padding: 10px 20px; font-weight: 500; }
.btn-secondary:hover { background-color: #333333; color: #fff; }
.image-preview-wrapper {
    background: #161616;
    border-radius: 14px;
    border: 2px dashed #333;
    padding: 20px;
    min-height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.image-preview-placeholder { color: #555; text-align: center; font-size: 0.9rem; }
</style>

<div class="container-fluid px-4 py-4">
    <?= $msg ?>

    <div class="page-header d-flex justify-content-between align-items-center mb-4 animate-in">
        <div>
            <h1 class="text-white fw-bold m-0 fs-2">
                <i class="bi bi-plus-circle-fill me-3 text-warning"></i>ເພີ່ມສິນຄ້າໃໝ່
            </h1>
            <p class="text-muted small m-0 mt-1">ກະລຸນາກອກຂໍ້ມູນສິນຄ້າໃຫ້ຄົບຖ້ວນເພື່ອບັນທຶກເຂົ້າລະບົບ</p>
        </div>
        <a href="products.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> ກັບຄືນໜ້າຫຼັກ
        </a>
    </div>

    <div class="card-dark animate-in">
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-4">
                
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label-dark">ຊື່ສິນຄ້າ <span class="text-danger">*</span></label>
                            <input type="text" name="Pro_name" class="form-control form-control-dark" placeholder="ກະລຸນາກອກຊື່ສິນຄ້າ" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-dark">ປະເພດສິນຄ້າ <span class="text-danger">*</span></label>
                            <select name="Pro_type_ID" class="form-select form-control-dark" required>
                                <option value="">-- ເລືອກປະເພດ --</option>
                                <?php foreach($productTypes as $type): ?>
                                    <option value="<?= $type['Pro_type_ID'] ?>">
                                        <?= htmlspecialchars($type['Pro_type_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-dark">ຈຳນວນ</label>
                            <input type="number" name="QTY" class="form-control form-control-dark font-monospace" value="0" min="0">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-dark">ຫົວໜ່ວຍ</label>
                            <input type="text" name="Unit" class="form-control form-control-dark" placeholder="ເຊັ່ນ: ກ່ອງ, ແກ້ວ">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-dark">ລາຄາອ້າງອີງ</label>
                            <input type="number" step="0.01" name="Pro_price" class="form-control form-control-dark font-monospace" value="0.00">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-dark">ລາຄາຊື້</label>
                            <input type="number" step="0.01" name="price_buy" class="form-control form-control-dark font-monospace" value="0.00">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label-dark">ລາຄາຂາຍ <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price_sales" class="form-control form-control-dark font-monospace text-warning fw-bold fs-5" value="0.00" required>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label-dark">ຮູບສິນຄ້າ</label>
                    <input type="file" name="image" id="imageInput" class="form-control form-control-dark mb-3" accept="image/*">
                    
                    <div class="image-preview-wrapper">
                        <div id="placeholderText" class="image-preview-placeholder">
                            <i class="bi bi-image d-block display-4 mb-2" style="color: #444;"></i>
                            ຕົວຢ່າງຮູບສິນຄ້າ
                        </div>
                        <img id="preview" style="max-width:100%; max-height:200px; display:none; border-radius:10px; object-fit: contain;">
                    </div>
                </div>

            </div>

            <hr style="border-color:#2d2d2d;" class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="products.php" class="btn btn-secondary px-4">
                    ຍົກເລີກ
                </a>
                <button type="submit" class="btn btn-warning shadow-sm">
                    <i class="bi bi-check-circle-fill me-2"></i>ບັນທຶກສິນຄ້າ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('placeholderText');

            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include '../includes/footer.php'; ?>
