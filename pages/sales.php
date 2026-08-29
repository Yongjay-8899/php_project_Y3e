<?php
session_start();

// ກວດສອບວ່າພະນັກງານໄດ້ລັອກອິນເຂົ້າສູ່ລະບົບແລ້ວຫຼືຍັງ
if (!isset($_SESSION['Em_ID'])) {
    header("Location: login.php"); // ຖ້າບໍ່ທັນລັອກອິນ ໃຫ້ເດັ້ງໄປໜ້າ Login
    exit;
}

$page_title = "Sales";

include '../includes/db.php';

/* =========================================
ລາຍຊື່ພະນັກງານຂົນສົ່ງ (ໃຊ້ຮ່ວມກັນທຸກໜ້າ - id => name)
========================================= */
$delivery_staff_list = [
    1 => 'ທ້າວ ດິກ',
    2 => 'ທ້າວ ເລ່ຍ',
    3 => 'ທ້າວ ລາ',
    4 => 'ທ້າວ ຕົ້ນ',
    5 => 'ທ້າວສິນໄຊ',
    
];

/* =========================================
AJAX: CUSTOMER SEARCH (by ID, Name, or Phone)
========================================= */
if (isset($_GET['ajax_customer_search'])) {
    header('Content-Type: application/json; charset=utf-8');

    $q = trim($_GET['q'] ?? '');

    if ($q === '') {
        echo json_encode([]);
        exit;
    }

    $like = '%' . $q . '%';

    $stmt = $pdo->prepare("
        SELECT Cus_ID, Full_name, Number
        FROM customer
        WHERE Cus_ID LIKE ? OR Full_name LIKE ? OR Number LIKE ?
        ORDER BY Full_name
        LIMIT 20
    ");
    $stmt->execute([$like, $like, $like]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

$msg = '';

/* =========================================
PROCESS SALE (ແກ້ໄຂການຄຳນວນທົດສະນິຍົມທັງໝົດ)
========================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_sale'])) {

    $cart       = json_decode($_POST['cart_data'], true);
    $cusId      = !empty($_POST['Cus_ID']) ? (int)$_POST['Cus_ID'] : null;
    
    // ດຶງ Em_ID ຈາກ Session ໂດຍກົງເພື່ອຄວາມປອດໄພ
    $empId      = $_SESSION['Em_ID'] ?? null;

    // ຮັບຂໍ້ມູນສະຖານທີ່ຈັດສົ່ງ ແລະ ພະນັກງານຂົນສົ່ງ
    $delivery_address  = !empty($_POST['delivery_address']) ? trim($_POST['delivery_address']) : null;
    $delivery_staff_id = !empty($_POST['delivery_staff']) ? (int)$_POST['delivery_staff'] : null;

    if ($cart && count($cart) > 0) {

        $pdo->beginTransaction();

        try {
            $totalAll = 0;
            $totalQty = 0;

            foreach ($cart as $item) {
                $totalAll += floatval($item['price']) * intval($item['qty']);
                $totalQty += intval($item['qty']);
            }

            // ບັນທຶກຫົວບິນລົງໃນຕາຕະລາງ sales
            $stmt = $pdo->prepare("
                INSERT INTO sales (QTY, Pro_Price, `Total_Price`, Cus_ID)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $totalQty,
                floatval($cart[0]['price']),
                $totalAll,
                $cusId
            ]);

            $salesId = $pdo->lastInsertId();

            // ບັນທຶກລາຍລະອຽດສິນຄ້າລົງ salesdetail
            foreach ($cart as $item) {

                $checkStockStmt = $pdo->prepare("SELECT Pro_name, QTY FROM products WHERE Pro_ID = ?");
                $checkStockStmt->execute([$item['id']]);
                $currentProduct = $checkStockStmt->fetch(PDO::FETCH_ASSOC);

                if (!$currentProduct || intval($item['qty']) > intval($currentProduct['QTY'])) {
                    throw new Exception("ຂາຍບໍ່ໄດ້! ສິນຄ້າ [#".$item['id']."] ".$currentProduct['Pro_name']." ບໍ່ພຽງພໍ (ມີໃນສະຕ໋ອກພຽງແຕ່ ".$currentProduct['QTY']." ເທົ່ານັ້ນ)");
                }

                try {
                    $detail = $pdo->prepare("
                        INSERT INTO salesdetail (QTY, UnitPrice, Total_Price, Sales_ID, Pro_ID, image, Em_ID, Cus_ID, Shipper, Delivery_location, delivery_status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                    ");
                    $detail->execute([
                        intval($item['qty']),
                        floatval($item['price']),
                        floatval($item['price']) * intval($item['qty']),
                        $salesId,
                        $item['id'],
                        $item['image'],
                        $empId,
                        $cusId,
                        $delivery_staff_id,
                        $delivery_address
                    ]);
                } catch (PDOException $e) {
                    $detail = $pdo->prepare("
                        INSERT INTO salesdetail (QTY, UnitPrice, Total_Price, Sales_ID, Pro_ID, image, Em_ID, Cus_ID)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $detail->execute([
                        intval($item['qty']),
                        floatval($item['price']),
                        floatval($item['price']) * intval($item['qty']),
                        $salesId,
                        $item['id'],
                        $item['image'],
                        $empId,
                        $cusId
                    ]);
                }

                // ຕັດສະຕ໋ອກສິນຄ້າ
                $upd = $pdo->prepare("UPDATE products SET QTY = QTY - ? WHERE Pro_ID = ?");
                $upd->execute([$item['qty'], $item['id']]);
            }

            $pdo->commit();

            header("Location: sales_detail_report.php?Sales_ID=" . $salesId);
            exit;

        } catch(Exception $e) {
            $pdo->rollBack();
            $msg = '<div class="alert alert-danger" style="font-size:18px; font-weight:bold;">❌ ' . $e->getMessage() . '</div>';
        }
    }
}

include '../includes/header.php';

$products = $pdo->query("
    SELECT * FROM products ORDER BY Pro_ID DESC
")->fetchAll();
?>

<?= $msg ?>

<div class="page-header animate-in">
    <div>
        <h1><i class="bi bi-cart-fill me-2"></i>ໜ້າຂາຍສິນຄ້າ</h1>
    </div>
</div>

<div class="pos-layout">

    <div style="overflow-y:auto;">
        <div class="mb-3">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="posSearch" placeholder="ຄົ້ນຫາ ID ຫຼື ຊື່ສິນຄ້າ...">
            </div>
        </div>

        <div class="product-grid" id="posGrid">
        <?php foreach ($products as $p): ?>
            <?php
                $stock = (int)$p['QTY'];
                $isOut = ($stock <= 0);
                $isLow = ($stock > 0 && $stock <= 5);
            ?>
            <div class="product-card-pos pos-item"
                data-id="<?= $p['Pro_ID'] ?>"
                data-name="<?= htmlspecialchars($p['Pro_name']) ?>"
                data-price="<?= $p['price_sales'] ?>"
                data-unit="<?= htmlspecialchars($p['Unit']) ?>"
                data-stock="<?= $stock ?>"
                data-search="<?= strtolower($p['Pro_ID'] . ' ' . $p['Pro_name']) ?>"
                onclick="addToCart(this)"
                style="<?= $isOut ? 'opacity: 0.6; cursor: not-allowed; position: relative;' : '' ?>">

                <?php if (!empty($p['image']) && file_exists('../uploads/products/' . $p['image'])): ?>
                    <img src="../uploads/products/<?= htmlspecialchars($p['image']) ?>"
                        style="width:100%; height:150px; object-fit:cover; border-radius:10px;">
                <?php else: ?>
                    <div style="width:100%; height:150px; background:#333; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#999;">
                        <i class="bi bi-image" style="font-size:40px;"></i>
                    </div>
                <?php endif; ?>

                <div style="position: absolute; top: 10px; left: 10px; z-index: 5;">
                    <?php if ($isOut): ?>
                        <span class="badge bg-danger text-white px-2 py-1" style="font-size: 11px;">ໝົດແລ້ວ</span>
                    <?php elseif ($isLow): ?>
                        <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 11px;"><i class="bi bi-exclamation-triangle-fill"></i> ໃກ້ຈະໝົດແລ້ວ!</span>
                    <?php endif; ?>
                </div>

                <div class="p-name mt-2">ID <?= $p['Pro_ID'] ?> - <?= htmlspecialchars($p['Pro_name']) ?></div>
                <div class="p-price"><?= number_format($p['price_sales']) ?> ກີບ</div>

                <div class="p-stock" style="font-weight: bold; color: <?= $isOut ? '#dc3545' : ($isLow ? '#fd7e14' : '#22c55e') ?>;">
                    Stock : <?= $stock ?> <?= htmlspecialchars($p['Unit']) ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>

    <div class="cart-panel">
        <div class="cart-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-cart3 me-2"></i>ກະຕ່າ</span>
            <button class="btn btn-danger btn-sm" onclick="clearCart()">
                <i class="bi bi-trash"></i>
            </button>
        </div>

        <div class="cart-items" id="cartItems">
            <div class="text-center py-4">ຍັງບໍ່ມີສິນຄ້າ</div>
        </div>

        <div class="cart-footer">
            <h4 id="totalDisplay">0 ກີບ</h4>

            <div class="mb-2" style="position:relative;">
                <div class="input-group">
                    <span class="input-group-text bg-dark text-muted border-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchCustomer" class="form-control"
                        placeholder="🔍 ຄົ້ນຫາ ID, ຊື່ ຫຼື ເບີໂທລູກຄ້າ..."
                        autocomplete="off"
                        onkeyup="searchCustomer(this.value)">
                </div>
                <div id="customerResult" class="list-group"
                    style="position:absolute; z-index:1000; width:100%; max-height:220px; overflow-y:auto;"></div>
            </div>

            <div id="selectedCustomerBox" class="mb-2 p-2 d-none"
                style="background:#1f2937; border-radius:8px; color:#22c55e;">
                <i class="bi bi-person-check-fill me-2"></i>
                <span id="selectedCustomerText"></span>
                <button type="button" class="btn btn-sm btn-outline-danger float-end" onclick="clearCustomer()">x</button>
            </div>

            <div class="mb-2 p-2" style="background:#1f2937; border-radius:8px; color:#f8fafc;">
                <div class="mb-2">
                    <label class="form-label text-warning small mb-1"><i class="bi bi-geo-alt-fill me-1"></i> ສະຖານທີ່ຈັດສົ່ງ ແລະ ເບີໂທ:</label>
                    <input type="text" id="deliveryAddressInput" class="form-control bg-dark text-white border-secondary" placeholder="ລະບຸບ່ອນສົ່ງ ແລະ ເບີຕິດຕໍ່...">
                </div>
                <div>
                    <label class="form-label text-warning small mb-1"><i class="bi bi-truck me-1"></i> ພະນັກງານຂົນສົ່ງ:</label>
                    <select id="deliveryStaffSelect" class="form-select bg-dark text-white border-secondary">
                        <option value="">-- ເລືອກພະນັກງານຂົນສົ່ງ --</option>
                        <?php foreach ($delivery_staff_list as $sid => $sname): ?>
                            <option value="<?= $sid ?>"><?= htmlspecialchars($sname) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <input type="hidden" id="cusSelect" value="">

            <!-- ສະແດງຊື່ພະນັກງານທີ່ລັອກອິນຢູ່ -->
            <div class="mb-2 p-2" style="background:#1f2937; border-radius:8px; color:#f59e0b;">
                <i class="bi bi-person-fill me-2"></i>
                ພະນັກງານຂາຍ: <strong><?= htmlspecialchars($_SESSION['Em_name'] ?? 'ບໍ່ພົບ') ?></strong>
            </div>

            <button class="btn btn-success w-100" onclick="checkout()">
                <b>...ບັນທຶກການຂາຍ...</b>
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">ຢືນຢັນການຂາຍ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="receiptContent"></div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST">
                    <input type="hidden" name="confirm_sale" value="1">
                    <input type="hidden" name="cart_data" id="cartDataInput">
                    <input type="hidden" name="Cus_ID" id="cusInput">

                    <input type="hidden" name="delivery_address" id="finalDeliveryAddress">
                    <input type="hidden" name="delivery_staff" id="finalDeliveryStaff">

                    <button type="submit" class="btn btn-success">ຢືນຢັນ</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let cart = {};
let custSearchTimer = null;

function addToCart(el){
    const id    = el.dataset.id;
    const name  = el.dataset.name;
    const price = parseFloat(el.dataset.price);
    const stock = parseInt(el.dataset.stock);
    const unit  = el.dataset.unit;

    if(stock <= 0) {
        alert('ສິນຄ້ານີ້ໝົດແລ້ວ, ບໍ່ສາມາດຂາຍໄດ້!');
        return;
    }

    if(cart[id]){
        if(cart[id].qty >= stock){
            alert('ຂາຍບໍ່ໄດ້ ສິນຄ້າບໍ່ພຽງພໍ! (ມີໃນສະຕ໋ອກພຽງແຕ່ ' + stock + ' ' + unit + ')');
            return;
        }
        cart[id].qty++;
    } else {
        cart[id] = {
            id, name, price, unit, stock, qty: 1,
            image: el.querySelector('img')
                ? el.querySelector('img').getAttribute('src').split('/').pop()
                : ''
        };
    }
    renderCart();
}

function renderCart(){
    const container = document.getElementById('cartItems');
    const keys = Object.keys(cart);

    if(!keys.length){
        container.innerHTML = '<div class="text-center py-4">ຍັງບໍ່ມີສິນຄ້າ</div>';
        document.getElementById('totalDisplay').textContent = '0 ກີບ';
        return;
    }

    let html = '', total = 0;
    keys.forEach(id => {
        const item = cart[id];
        const sub = item.price * item.qty;
        total += sub;
        html += `
        <div class="border-bottom p-2">
            <strong>#${item.id} ${item.name}</strong><br>
            <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                <span>ລາຄາ:</span>
                <input type="number" min="0" step="0.01" value="${item.price}"
                    onchange="updatePrice('${id}',this.value)" style="width:90px;">
                <span>×</span>
                <input type="number" min="1" max="${item.stock}" value="${item.qty}"
                    onchange="updateQty('${id}',this.value)" style="width:70px;">
                <span>= ${sub.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})}</span>
                <button onclick="removeItem('${id}')" class="btn btn-danger btn-sm ms-auto">x</button>
            </div>
        </div>`;
    });

    container.innerHTML = html;
    document.getElementById('totalDisplay').textContent = total.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2}) + ' ກີບ';
}

function updateQty(id, val){
    const q = parseInt(val);
    if(isNaN(q) || q <= 0){
        delete cart[id];
    } else {
        if(q > cart[id].stock) {
            alert('ຂາຍບໍ່ໄດ້ ສິນຄ້າບໍ່ພຽງພໍ! ສາມາດຂາຍໄດ້ສູງສຸດພຽງແຕ່ ' + cart[id].stock + ' ' + cart[id].unit);
            cart[id].qty = cart[id].stock;
        } else {
            cart[id].qty = q;
        }
    }
    renderCart();
}

function updatePrice(id, val){
    const p = parseFloat(val);
    if(cart[id]){
        cart[id].price = isNaN(p) || p < 0 ? 0 : p;
        renderCart();
    }
}

function removeItem(id){ delete cart[id]; renderCart(); }
function clearCart(){ cart = {}; renderCart(); }

function searchCustomer(q){
    clearTimeout(custSearchTimer);
    const box = document.getElementById('customerResult');

    if(q.trim() === ''){
        box.innerHTML = '';
        return;
    }

    custSearchTimer = setTimeout(() => {
        fetch('sales.php?ajax_customer_search=1&q=' + encodeURIComponent(q))
            .then(res => res.json())
            .then(data => {
                if(!data.length){
                    box.innerHTML = '<div class="list-group-item bg-dark text-muted border-secondary">ບໍ່ພົບລູກຄ້າ</div>';
                    return;
                }
                box.innerHTML = data.map(c => `
                    <button type="button" class="list-group-item list-group-item-action bg-dark text-light border-secondary"
                        onclick="selectCustomer('${c.Cus_ID}', '${c.Full_name.replace(/'/g, "\\'")}', '${(c.Number || '').replace(/'/g, "\\'")}')">
                        CM${String(c.Cus_ID).padStart(5,'0')} - ${c.Full_name}
                        ${c.Number ? `<small class="d-block text-muted">ເບີໂທ: ${c.Number}</small>` : ''}
                    </button>
                `).join('');
            });
    }, 250);
}

function selectCustomer(id, name, phone = ''){
    document.getElementById('cusSelect').value = id;
    document.getElementById('searchCustomer').value = '';
    document.getElementById('customerResult').innerHTML = '';
    document.getElementById('selectedCustomerText').textContent = 'CUS' + String(id).padStart(5,'0') + ' - ' + name + (phone ? ' | ເບີໂທ: ' + phone : '');
    document.getElementById('selectedCustomerBox').classList.remove('d-none');
}

function clearCustomer(){
    document.getElementById('cusSelect').value = '';
    document.getElementById('selectedCustomerBox').classList.add('d-none');
}

function checkout(){
    if(Object.keys(cart).length <= 0){ alert('ບໍ່ມີສິນຄ້າ'); return; }

    let items = Object.values(cart);
    let total = 0, html = '';
    let hasError = false;

    items.forEach(item => {
        if(item.qty > item.stock) {
            alert('ຂາຍບໍ່ໄດ້ ສິນຄ້າບໍ່ພຽງພໍ: ' + item.name + ' ມີໃນສະຕ໋ອກພຽງແຕ່ ' + item.stock + ' ' + item.unit);
            hasError = true;
        }
        let sub = item.price * item.qty;
        total += sub;
        html += `
        <div class="d-flex justify-content-between mb-2">
            <span>#${item.id} ${item.name} x ${item.qty}</span>
            <strong>${sub.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})}</strong>
        </div>`;
    });

    if(hasError) return;

    const addr = document.getElementById('deliveryAddressInput').value.trim();
    const staffSelect = document.getElementById('deliveryStaffSelect');
    const staffId = staffSelect.value;
    const staffName = staffId ? staffSelect.options[staffSelect.selectedIndex].text : '';

    html += `<hr>`;
    if(addr) html += `<div class="mb-1 small text-light">📍 <b>ບ່ອນສົ່ງ:</b> ${addr}</div>`;
    if(staffName) html += `<div class="mb-2 small text-light">🚚 <b>ຜູ້ສົ່ງສິນຄ້າ:</b> ພະນັກງານ ${staffName}</div>`;

    html += `<h4 class="text-warning">Total : ${total.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})} ກີບ</h4>`;

    document.getElementById('receiptContent').innerHTML  = html;
    document.getElementById('cartDataInput').value      = JSON.stringify(items);
    document.getElementById('cusInput').value            = document.getElementById('cusSelect').value;

    document.getElementById('finalDeliveryAddress').value = addr;
    document.getElementById('finalDeliveryStaff').value   = staffId;

    new bootstrap.Modal(document.getElementById('checkoutModal')).show();
}

document.getElementById('posSearch').addEventListener('keyup', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('.pos-item').forEach(el => {
        el.style.display = el.dataset.search.includes(q) ? '' : 'none';
    });
});
</script>

<!-- ⚡ ລະບົບ Live Auto-Reload ເວລາ Code ມີການປ່ຽນແປງ -->
<script>
let lastModifiedTime = null;

function checkFileChanges() {
    fetch(window.location.href, { method: 'HEAD' })
    .then(response => {
        const modifiedHeader = response.headers.get('Last-Modified');
        if (lastModifiedTime === null) {
            lastModifiedTime = modifiedHeader;
        } else if (lastModifiedTime !== modifiedHeader) {
            console.log('🔄 Code detected change, auto-refreshing...');
            window.location.reload();
        }
    })
    .catch(error => console.log('Auto-reload check error:', error));
}

// ตรวจสอบทุกๆ 2 ວິນາທີ (2000 ms)
setInterval(checkFileChanges, 2000);
</script>

<?php include '../includes/footer.php'; ?>