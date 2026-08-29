<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_title = "Edit Sales Detail";
include '../includes/db.php';

$id = $_GET['id'] ?? 0;

/* GET DATA */
$stmt = $pdo->prepare("SELECT * FROM salesdetail WHERE SalesDetail_ID = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    die("Data not found (ບໍ່ພົບຂໍ້ມູນ ID ນี้)");
}

/* DROPDOWNS */
$products  = $pdo->query("SELECT Pro_ID, Pro_name FROM products ORDER BY Pro_name")->fetchAll();
$employees = $pdo->query("SELECT Em_ID, Full_name FROM employee ORDER BY Full_name")->fetchAll();
$customers = $pdo->query("SELECT Cus_ID, Full_name FROM customer ORDER BY Full_name")->fetchAll();

/* UPDATE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pro_id = $_POST['Pro_ID'] ?? null;
    
    // 🔒 ຮັບຄ່າ Em_ID ແລະ Cus_ID ຈາກ hidden input ທີ່ລັອກໄວ້
    $em_id  = $_POST['Em_ID'] ?? null; 
    $cus_id = $_POST['Cus_ID'] ?? null;

    $qty   = (float)($_POST['QTY'] ?? 0);
    $price = (float)($_POST['UnitPrice'] ?? 0);
    $total = $qty * $price; 

    $date = $_POST['Sales_D_Date'] ?? date('Y-m-d H:i:s');

    try {
        $update = $pdo->prepare("
            UPDATE salesdetail SET
                Pro_ID = ?,
                Em_ID = ?,
                Cus_ID = ?,
                QTY = ?,
                UnitPrice = ?,
                Total_Price = ?,
                Sales_D_Date = ?
            WHERE SalesDetail_ID = ?
        ");

        $update->execute([
            $pro_id,
            $em_id,
            $cus_id,
            $qty,
            $price,
            $total,
            $date,
            $id
        ]);

        header("Location: sales_detail.php?msg=updated");
        exit();

    } catch (PDOException $e) {
        die("ເກີດຂໍ້ຜິດພາດໃນການ UPDATE: " . $e->getMessage());
    }
}

include '../includes/header.php';
?>

<style>
body { background: #0b1120; color: #e5e7eb; }
.card-dark { background: #111827; border-radius: 28px; padding: 32px; border: 1px solid rgba(255,255,255,.05); box-shadow: 0 15px 35px rgba(0,0,0,.25); }
.form-control, .form-select { background-color: #1f2937; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 12px; padding: 12px; }
.form-control:focus, .form-select:focus { background-color: #1f2937; color: #fff; border-color: #f59e0b; box-shadow: 0 0 0 0.25rem rgba(245, 158, 11, 0.25); }
.form-select:disabled { background-color: #111827; color: #9ca3af; border-color: rgba(255,255,255,0.05); cursor: not-allowed; }
label { color: #9ca3af; font-weight: 600; margin-bottom: 8px; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-dark">
                <h3 class="mb-4 text-white fw-bold">
                    <i class="bi bi-pencil-square text-warning me-2"></i> ແກ້ໄຂລາຍການຂາຍ (ໜ້າແຍກ)
                </h3>
                
                <form method="POST">
                    <div class="mb-3">
                        <label>ສິນຄ້າ</label>
                        <select name="Pro_ID" class="form-select" required>
                            <?php foreach ($products as $p): ?>
                            <option value="<?= $p['Pro_ID'] ?>" <?= $row['Pro_ID']==$p['Pro_ID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['Pro_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- 🔒 ລັອກຊ່ອງພະນັກງານ -->
                    <div class="mb-3">
                        <label><i class="bi bi-shield-lock text-warning me-1"></i> ພະນັກງານ (ລັອກຄົງທີ່)</label>
                        <select class="form-select" disabled>
                            <?php foreach ($employees as $e): ?>
                            <option value="<?= $e['Em_ID'] ?>" <?= $row['Em_ID']==$e['Em_ID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['Full_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="Em_ID" value="<?= htmlspecialchars($row['Em_ID'] ?? '') ?>">
                    </div>

                    <!-- 🔒 ລັອກຊ່ອງລູກຄ້າ -->
                    <div class="mb-3">
                        <label><i class="bi bi-shield-lock text-warning me-1"></i> ລູກຄ້າ (ລັອກຄົງທີ່)</label>
                        <select class="form-select" disabled>
                            <option value="">ທົ່ວໄປ</option>
                            <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['Cus_ID'] ?>" <?= ($row['Cus_ID'] ?? '') == $c['Cus_ID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['Full_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="Cus_ID" value="<?= htmlspecialchars($row['Cus_ID'] ?? '') ?>">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>QTY (ຈຳນວນ)</label>
                            <input type="number" step="any" name="QTY" class="form-control" value="<?= $row['QTY'] ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Unit Price (ລາຄາ/ໜ່ວຍ)</label>
                            <input type="number" step="any" name="UnitPrice" class="form-control" value="<?= $row['UnitPrice'] ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label>ວັນທີ ແລະ ເວລາ</label>
                        <input type="datetime-local" name="Sales_D_Date" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($row['Sales_D_Date'])) ?>" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-bold px-4 py-2 text-dark">
                            <i class="bi bi-save me-1"></i> ບັນທຶກການແກ້ໄຂ
                        </button>
                        <a href="sales_detail.php" class="btn btn-secondary px-4 py-2">
                            <i class="bi bi-arrow-left me-1"></i> ກັບຄືນ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>