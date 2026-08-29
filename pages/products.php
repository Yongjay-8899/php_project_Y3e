<?php
include __DIR__ . '/../includes/db.php';

$page_title = 'ຈັດການສິນຄ້າ';
// ... (ໂຄດສ່ວນທີ່ເຫຼືອຄືເດີມ)
$page_title = 'ຈັດການສິນຄ້າ';
$uploadDir = dirname(__DIR__) . '/uploads/products/';
$uploadUrl = '../uploads/products/';
$allowedImageTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
$errors = [];
$successMessages = [
    'added' => 'ເພີ່ມສິນຄ້າສຳເລັດແລ້ວ',
    'updated' => 'ແກ້ໄຂຂໍ້ມູນສິນຄ້າສຳເລັດແລ້ວ',
    'deleted' => 'ລຶບສິນຄ້າສຳເລັດແລ້ວ',
];

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function moneyValue($value)
{
    return number_format((float)$value, 0);
}

function normalizeMoney($value)
{
    return max(0, (float)($value ?? 0));
}

function normalizeQty($value)
{
    return max(0, (int)($value ?? 0));
}

function uploadProductImage(array $file, string $uploadDir, array $allowedImageTypes, array &$errors): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'ອັບໂຫຼດຮູບບໍ່ສຳເລັດ ກະລຸນາລອງໃໝ່';
        return '';
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        $errors[] = 'ຮູບພາບຕ້ອງມີຂະໜາດບໍ່ເກີນ 5MB';
        return '';
    }

    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowedImageTypes[$mime])) {
        $errors[] = 'ຮອງຮັບສະເພາະໄຟລ໌ JPG, PNG, GIF ແລະ WEBP';
        return '';
    }

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . '_' . uniqid() . '.' . $allowedImageTypes[$mime];
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
        $errors[] = 'ບໍ່ສາມາດບັນທຶກຮູບພາບລົງໂຟລເດີ uploads ໄດ້';
        return '';
    }

    return $fileName;
}

function deleteProductImage(?string $imageName, string $uploadDir): void
{
    if (!$imageName) {
        return;
    }

    $path = realpath($uploadDir . $imageName);
    $base = realpath($uploadDir);

    if ($path && $base && str_starts_with($path, $base) && is_file($path)) {
        unlink($path);
    }
}

function productPayload(array $source): array
{
    $name = trim($source['Pro_name'] ?? '');
    $unit = trim($source['Unit'] ?? '');
    $typeId = (int)($source['Pro_type_ID'] ?? 0);
    $qty = normalizeQty($source['QTY'] ?? 0);
    $proPrice = normalizeMoney($source['Pro_price'] ?? 0);
    $priceBuy = normalizeMoney($source['price_buy'] ?? 0);
    $priceSales = normalizeMoney($source['price_sales'] ?? 0);

    return [
        'Pro_name' => $name,
        'Pro_type_ID' => $typeId,
        'QTY' => $qty,
        'Pro_price' => $proPrice,
        'Unit' => $unit !== '' ? $unit : '-',
        'price_sales' => $priceSales,
        'price_buy' => $priceBuy,
        'Total_Price' => $qty * $priceBuy,
    ];
}

function validatePayload(array $payload): array
{
    $errors = [];

    if ($payload['Pro_name'] === '') {
        $errors[] = 'ກະລຸນາປ້ອນຊື່ສິນຄ້າ';
    }

    if ($payload['Pro_type_ID'] <= 0) {
        $errors[] = 'ກະລຸນາເລືອກປະເພດສິນຄ້າ';
    }

    return $errors;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $payload = productPayload($_POST);
        $errors = validatePayload($payload);
        $image = $_POST['old_image'] ?? '';
        $uploadedImage = uploadProductImage($_FILES['image'] ?? [], $uploadDir, $allowedImageTypes, $errors);

        if ($uploadedImage !== '') {
            if ($action === 'edit') {
                deleteProductImage($image, $uploadDir);
            }
            $image = $uploadedImage;
        }

        if (!$errors) {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("
                        INSERT INTO products
                            (Pro_name, Pro_type_ID, QTY, Pro_price, Unit, price_sales, price_buy, image, Total_Price)
                        VALUES
                            (:Pro_name, :Pro_type_ID, :QTY, :Pro_price, :Unit, :price_sales, :price_buy, :image, :Total_Price)
                    ");
                    $stmt->execute($payload + ['image' => $image]);
                    header('Location: products.php?status=added');
                    exit;
                }

                $productId = (int)($_POST['Pro_ID'] ?? 0);
                if ($productId <= 0) {
                    $errors[] = 'ບໍ່ພົບລະຫັດສິນຄ້າທີ່ຕ້ອງການແກ້ໄຂ';
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE products
                        SET Pro_name = :Pro_name,
                            Pro_type_ID = :Pro_type_ID,
                            QTY = :QTY,
                            Pro_price = :Pro_price,
                            Unit = :Unit,
                            price_sales = :price_sales,
                            price_buy = :price_buy,
                            image = :image,
                            Total_Price = :Total_Price
                        WHERE Pro_ID = :Pro_ID
                    ");
                    $stmt->execute($payload + ['image' => $image, 'Pro_ID' => $productId]);
                    header('Location: products.php?status=updated');
                    exit;
                }
            } catch (PDOException $e) {
                if ($uploadedImage !== '') {
                    deleteProductImage($uploadedImage, $uploadDir);
                }
                $errors[] = 'ບັນທຶກຂໍ້ມູນບໍ່ສຳເລັດ: ' . $e->getMessage();
            }
        } elseif ($uploadedImage !== '') {
            deleteProductImage($uploadedImage, $uploadDir);
        }
    }

    if ($action === 'delete') {
        $productId = (int)($_POST['Pro_ID'] ?? 0);

        try {
            $stmt = $pdo->prepare('SELECT image FROM products WHERE Pro_ID = ?');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();

            if ($product) {
                $stmt = $pdo->prepare('DELETE FROM products WHERE Pro_ID = ?');
                $stmt->execute([$productId]);
                deleteProductImage($product['image'] ?? '', $uploadDir);
                header('Location: products.php?status=deleted');
                exit;
            }

            $errors[] = 'ບໍ່ພົບສິນຄ້າທີ່ຕ້ອງການລຶບ';
        } catch (PDOException $e) {
            $errors[] = 'ລຶບຂໍ້ມູນບໍ່ສຳເລັດ: ' . $e->getMessage();
        }
    }
}

$productTypes = $pdo->query('SELECT * FROM product_type ORDER BY Pro_type_name ASC')->fetchAll();
$typeID = (int)($_GET['type'] ?? 0);
$search = trim($_GET['q'] ?? '');
$editData = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE Pro_ID = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

$where = [];
$params = [];

if ($typeID > 0) {
    $where[] = 'p.Pro_type_ID = ?';
    $params[] = $typeID;
}

if ($search !== '') {
    $where[] = '(p.Pro_name LIKE ? OR p.Unit LIKE ? OR pt.Pro_type_name LIKE ?)';
    $keyword = '%' . $search . '%';
    array_push($params, $keyword, $keyword, $keyword);
}

$sql = "
    SELECT p.*, pt.Pro_type_name
    FROM products p
    LEFT JOIN product_type pt ON p.Pro_type_ID = pt.Pro_type_ID
";

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY p.Pro_ID DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<!-- SweetAlert2 ສຳລັບປ໊ອບອັບແຈ້ງເຕືອນ -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.1/sweetalert2.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.1/sweetalert2.all.min.js"></script>

<style>
.product-toolbar {
    display: grid;
    grid-template-columns: minmax(220px, 1fr) 240px auto;
    gap: 12px;
    align-items: center;
}
.product-thumb {
    width: 58px;
    height: 58px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border);
}
.product-empty-img {
    width: 58px;
    height: 58px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-elevated);
    color: var(--text-muted);
    border: 1px dashed var(--border);
    border-radius: 8px;
    font-size: 22px;
}
.product-name {
    color: var(--text-primary);
    font-weight: 700;
}
.product-meta {
    color: var(--text-muted);
    font-size: 12px;
}
.modal-preview {
    min-height: 210px;
    border: 1px dashed var(--border);
    border-radius: 8px;
    background: var(--bg-elevated);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.modal-preview img {
    max-width: 100%;
    max-height: 210px;
    object-fit: contain;
}
.modal-preview-placeholder {
    color: var(--text-muted);
    text-align: center;
}
.action-form {
    display: inline;
}

/* เพิ่มคลาสสำหรับแจ้งเตือนสินค้าใกล้หมดและหมด */
.badge-stock-warning {
    background-color: #fd7e14;
    color: #fff;
    padding: 0.4em 0.8em;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}
.badge-stock-danger {
    background-color: #dc3545;
    color: #fff;
    padding: 0.4em 0.8em;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}

/* Custom style ໃຫ້ popup SweetAlert ໃຫຍ່ ແລະ ເດັ່ນ */
.swal2-popup.custom-success-popup {
    border-radius: 18px;
    padding: 2rem;
}
.swal2-popup.custom-success-popup .swal2-title {
    font-size: 1.8rem;
    font-weight: 800;
    color: #198754;
}
.swal2-popup.custom-success-popup .swal2-icon.swal2-success {
    transform: scale(1.2);
}

@media (max-width: 992px) {
    .product-toolbar {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="page-header animate-in">
    <div>
        <h1><i class="bi bi-box-seam-fill me-2 text-warning"></i>ຈັດການສິນຄ້າ</h1>
        <p>ເພີ່ມ ແກ້ໄຂ ລຶບ ແລະ ຄົ້ນຫາສິນຄ້າໃນສາງ</p>
    </div>
    <button class="btn btn-amber" type="button" data-bs-toggle="modal" data-bs-target="#productModal">
        <i class="bi bi-plus-lg me-1"></i> ເພີ່ມສິນຄ້າ
    </button>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger border-0 animate-in">
        <?php foreach ($errors as $error): ?>
            <div><i class="bi bi-exclamation-triangle-fill me-2"></i><?= h($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card-dark animate-in mb-3">
    <form class="product-toolbar" method="GET">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="<?= h($search) ?>" placeholder="ຄົ້ນຫາຊື່ສິນຄ້າ ປະເພດ ຫຼື ຫົວໜ່ວຍ">
        </div>

        <select name="type" class="form-select form-select-dark">
            <option value="0">ທຸກປະເພດສິນຄ້າ</option>
            <?php foreach ($productTypes as $type): ?>
                <option value="<?= (int)$type['Pro_type_ID'] ?>" <?= $typeID === (int)$type['Pro_type_ID'] ? 'selected' : '' ?>>
                    <?= h($type['Pro_type_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="d-flex gap-2">
            <button class="btn btn-amber" type="submit">
                <i class="bi bi-funnel-fill me-1"></i> ຄົ້ນຫາ
            </button>
            <a class="btn btn-outline-custom" href="products.php">ລ້າງ</a>
        </div>
    </form>
</div>

<div class="card-dark animate-in">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th style="width:80px;">ID</th>
                    <th style="width:86px;">ຮູບ</th>
                    <th>ສິນຄ້າ</th>
                    <th>ປະເພດ</th>
                    <th class="text-end">ລາຄາຊື້</th>
                    <th class="text-end">ລາຄາຂາຍ</th>
                    <th class="text-center">ຄົງເຫຼືອ</th>
                    <th class="text-end" style="width:130px;">ຈັດການ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$products): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            ຍັງບໍ່ມີຂໍ້ມູນສິນຄ້າ
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($products as $product): ?>
                    <?php $qty = (int)$product['QTY']; ?>
                    <tr>
                        <td class="fw-bold text-warning">#<?= (int)$product['Pro_ID'] ?></td>
                        <td>
                            <?php if (!empty($product['image']) && is_file($uploadDir . $product['image'])): ?>
                                <img class="product-thumb" src="<?= $uploadUrl . h($product['image']) ?>" alt="<?= h($product['Pro_name']) ?>">
                            <?php else: ?>
                                <span class="product-empty-img"><i class="bi bi-image"></i></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="product-name"><?= h($product['Pro_name']) ?></div>
                            <div class="product-meta">ຫົວໜ່ວຍ: <?= h($product['Unit'] ?: '-') ?> | ມູນຄ່າລວມທຶນ: <?= moneyValue($product['Total_Price'] ?? 0) ?></div>
                        </td>
                        <td><span class="badge-custom badge-amber"><?= h($product['Pro_type_name'] ?? 'ບໍ່ລະບຸ') ?></span></td>
                        <td class="text-end"><?= moneyValue($product['price_buy'] ?? 0) ?></td>
                        <td class="text-end fw-bold text-warning"><?= moneyValue($product['price_sales'] ?? 0) ?></td>

                        <td class="text-center">
                            <?php if ($qty === 0): ?>
                                <span class="badge-stock-danger">ໝົດແລ້ວ (0)</span>
                            <?php elseif ($qty <= 5): ?>
                                <span class="badge-stock-warning">ໃກ້ຈະໝົດແລ້ວ (<?= number_format($qty) ?>)</span>
                            <?php else: ?>
                                <span class="badge-custom badge-stock-ok"><?= number_format($qty) ?></span>
                            <?php endif; ?>
                        </td>

                        <td class="text-end">
                            <a href="products.php?edit=<?= (int)$product['Pro_ID'] ?>" class="btn-icon edit" title="ແກ້ໄຂ">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form class="action-form" method="POST" onsubmit="return confirm('ຢືนຢັນການລຶບສິນຄ້ານີ້ບໍ?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="Pro_ID" value="<?= (int)$product['Pro_ID'] ?>">
                                <button class="btn-icon del" type="submit" title="ລຶບ">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade modal-dark" id="productModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi <?= $editData ? 'bi-pencil-square' : 'bi-plus-circle-fill' ?> me-2 text-warning"></i>
                        <?= $editData ? 'ແກ້ໄຂສິນຄ້າ' : 'ເພີ່ມສິນຄ້າໃໝ່' ?>
                    </h5>
                    <a class="btn-close" href="products.php"></a>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
                    <?php if ($editData): ?>
                        <input type="hidden" name="Pro_ID" value="<?= (int)$editData['Pro_ID'] ?>">
                        <input type="hidden" name="old_image" value="<?= h($editData['image'] ?? '') ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label-dark">ຊື່ສິນຄ້າ *</label>
                                    <input class="form-control form-control-dark" type="text" name="Pro_name" required maxlength="50" value="<?= h($editData['Pro_name'] ?? '') ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-dark">ປະເພດສິນຄ້າ *</label>
                                    <select class="form-select form-select-dark" name="Pro_type_ID" required>
                                        <option value="">ເລືອກປະເພດສິນຄ້າ</option>
                                        <?php foreach ($productTypes as $type): ?>
                                            <option value="<?= (int)$type['Pro_type_ID'] ?>" <?= (int)($editData['Pro_type_ID'] ?? 0) === (int)$type['Pro_type_ID'] ? 'selected' : '' ?>>
                                                <?= h($type['Pro_type_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-dark">ຈຳນວນ</label>
                                    <input class="form-control form-control-dark" type="number" name="QTY" min="0" value="<?= h($editData['QTY'] ?? 0) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-dark">ຫົວໜ່ວຍ</label>
                                    <input class="form-control form-control-dark" type="text" name="Unit" maxlength="50" value="<?= h($editData['Unit'] ?? '') ?>" placeholder="ເຊັ່ນ: ອັນ, ກ່ອງ, ຖົງ">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-dark">ລາຄາອ້າງອີງ</label>
                                    <input class="form-control form-control-dark" type="number" name="Pro_price" min="0" step="1" value="<?= h($editData['Pro_price'] ?? 0) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-dark">ລາຄາຊື້</label>
                                    <input class="form-control form-control-dark" type="number" name="price_buy" min="0" step="1" value="<?= h($editData['price_buy'] ?? 0) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-dark">ລາຄາຂາຍ</label>
                                    <input class="form-control form-control-dark" type="number" name="price_sales" min="0" step="1" value="<?= h($editData['price_sales'] ?? 0) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-dark">ຮູບສິນຄ້າ</label>
                            <input class="form-control form-control-dark mb-3" id="imageInput" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp">

                            <div class="modal-preview">
                                <?php if ($editData && !empty($editData['image']) && is_file($uploadDir . $editData['image'])): ?>
                                    <img id="imagePreview" src="<?= $uploadUrl . h($editData['image']) ?>" alt="ຮູບສິນຄ້າ">
                                <?php else: ?>
                                    <div id="imagePlaceholder" class="modal-preview-placeholder">
                                        <i class="bi bi-image fs-1 d-block mb-2"></i>
                                        ຕົວຢ່າງຮູບສິນຄ້າ
                                    </div>
                                    <img id="imagePreview" alt="ຕົວຢ່າງຮູບສິນຄ້າ" style="display:none;">
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <a href="products.php" class="btn btn-outline-custom">ຍົກເລີກ</a>
                    <button type="submit" class="btn btn-amber">
                        <i class="bi bi-save-fill me-1"></i>
                        <?= $editData ? 'ບັນທຶກການແກ້ໄຂ' : 'ບັນທຶກສິນຄ້າ' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const imagePlaceholder = document.getElementById('imagePlaceholder');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) {
                return;
            }

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = 'block';
            if (imagePlaceholder) {
                imagePlaceholder.style.display = 'none';
            }
        });
    }

    <?php if ($editData || $errors): ?>
    new bootstrap.Modal(document.getElementById('productModal')).show();
    <?php endif; ?>

    <?php if (isset($_GET['status'], $successMessages[$_GET['status']])): ?>
    Swal.fire({
        icon: 'success',
        title: '<?= h($successMessages[$_GET['status']]) ?>',
        confirmButtonText: 'ຕົກລົງ',
        confirmButtonColor: '#fd7e14',
        customClass: {
            popup: 'custom-success-popup'
        }
    }).then(function () {
        // ລຶບ status ອອກຈາກ URL ເພື່ອບໍ່ໃຫ້ popup ຂຶ້ນຊ້ຳເມື່ອ refresh
        if (window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.delete('status');
            window.history.replaceState({}, document.title, url.toString());
        }
    });
    <?php endif; ?>
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>