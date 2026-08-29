<?php
include '../includes/header.php';
include '../includes/db.php';
?>

<style>
    .card-dark { background: #111827; border-radius: 18px; padding: 30px; color: white; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
    .form-label-dark { font-weight: 600; color: #ffc107; margin-bottom: 8px; }
    .form-control-dark { background: #1f2937 !important; border: 1px solid #374151 !important; color: white !important; border-radius: 10px; padding: 12px; }
    #productPreview { display: none; background: #1f2937; border-left: 5px solid #ffc107; margin-top: 20px; border-radius: 10px; }
</style>

<div class="container mt-5">
    <div class="card card-dark">
        <h3 class="mb-4 text-warning"><i class="bi bi-cart-plus-fill"></i> ເພີ່ມສິນຄ້າເຂົ້າສາງ</h3>
        
        <form method="POST" action="process_add_buy.php">
            <div class="row g-3">
                <!-- ຊ່ອງພິມຄົ້ນຫາດ້ວຍ ID ຫຼື ຊື່ສິນຄ້າ -->
                <div class="col-md-12">
                    <label class="form-label-dark">ຄົ້ນຫາດ້ວຍ ລະຫັດສິນຄ້າ (Pro_ID) ຫຼື ຊື່ສິນຄ້າ:</label>
                    <input type="text" id="searchProduct" list="productList" class="form-control form-control-dark" placeholder="🔍 ພິມ ID (ເຊັ່ນ: 1) ຫຼື ຊື່ສິນຄ້າ..." autocomplete="off" required>
                    
                    <datalist id="productList">
                        <?php
                        $products = $pdo->query("SELECT * FROM products ORDER BY Pro_ID ASC")->fetchAll();
                        foreach ($products as $p) {
                            $displayText = "ID: {$p['Pro_ID']} | {$p['Pro_name']}";
                            $unitName = isset($p['unit']) ? $p['unit'] : '';
                            echo "<option value='{$displayText}' 
                                    data-id='{$p['Pro_ID']}' 
                                    data-name='{$p['Pro_name']}' 
                                    data-qty='{$p['QTY']}' 
                                    data-unit='{$unitName}'
                                    data-price-buy='{$p['price_buy']}' 
                                    data-price-sales='{$p['price_sales']}'
                                    data-img='{$p['image']}'>";
                        }
                        ?>
                    </datalist>

                    <input type="hidden" name="Pro_ID" id="selectedProID" required>
                </div>

                <!-- ຂໍ້ມູນ Preview (ພ້ອມສະແດງຮູບພາບ ແລະ ຫົວໜ່ວຍ) -->
                <div id="productPreview" class="col-md-12 p-3">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <img id="prevImg" src="" style="width:90px; height:90px; border-radius:10px; object-fit:cover; border:2px solid #ffc107; display:none;">
                        </div>
                        <div class="col-md-9">
                            <h5 id="prevName" class="text-warning m-0"></h5>
                            <p class="mb-0">
                                ລະຫັດ: <b id="prevID" class="text-info"></b> | 
                                ຄົງເຫຼືອ: <b id="prevQTY"></b> <span id="prevUnitText" class="text-success"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark">ຜູ້ສະໜອງ:</label>
                    <select name="Sup_ID" class="form-control form-control-dark" required>
                        <option value="">-- ເລືອກຜູ້ສະໜອງ --</option>
                        <?php
                        $suppliers = $pdo->query("SELECT Sup_ID, Full_name FROM supplier")->fetchAll();
                        foreach ($suppliers as $s) {
                            echo "<option value='{$s['Sup_ID']}'>{$s['Full_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark">ຈຳນວນທີ່ຊື້ເຂົ້າ:</label>
                    <div class="input-group">
                        <input type="number" name="QTY" class="form-control form-control-dark" required min="1" placeholder="ປ້ອນຈຳນວນ">
                        <!-- ປ່ຽນຈາກ span ມາເປັນ input ໃຫ້ສາມາດພິມຫົວໜ່ວຍເພີ່ມ ຫຼື ແກ້ໄຂໄດ້ -->
                        <input type="text" name="unit" id="unitInput" class="form-control form-control-dark" placeholder="ຫົວໜ່ວຍ (ເຊັ່ນ: ເສັ້ນ, ແຜ່ນ)" style="max-width: 140px;">
                    </div>
                </div>

                <!-- ລາຄາຊື້ (ສະແດງຄົງທີ່ຈາກ DB) -->
                <div class="col-md-6">
                    <label class="form-label-dark">ລາຄາຊື້ (ຕາມ Products):</label>
                    <input type="text" id="showPriceBuy" class="form-control form-control-dark" readonly placeholder="ສະແດງອັດຕະໂນມັດ">
                </div>

                <!-- ລາຄາຂາຍ (ສະແດງຄົງທີ່ຈາກ DB) -->
                <div class="col-md-6">
                    <label class="form-label-dark">ລາຄາຂາຍ (ຕາມ Products):</label>
                    <input type="text" id="showPriceSales" class="form-control form-control-dark" readonly placeholder="ສະແດງອັດຕະໂນມັດ">
                </div>
            </div>

            <button type="submit" name="btn_save" class="btn btn-warning w-100 mt-4 py-3 fw-bold">ບັນທຶກເຂົ້າສາງ</button>
        </form>
    </div>
</div>

<script>
document.getElementById('searchProduct').addEventListener('input', function(e) {
    const val = e.target.value.trim().toLowerCase();
    const datalist = document.getElementById('productList');
    const options = datalist.options;
    
    let matchedOption = null;
    for (let i = 0; i < options.length; i++) {
        const optVal = options[i].value.toLowerCase();
        const optID = options[i].getAttribute('data-id');
        const optName = options[i].getAttribute('data-name').toLowerCase();

        if (optVal === val || optID === val || optName === val) {
            matchedOption = options[i];
            break;
        }
    }

    const preview = document.getElementById('productPreview');
    const hiddenID = document.getElementById('selectedProID');

    if (matchedOption) {
        const id = matchedOption.getAttribute('data-id');
        const name = matchedOption.getAttribute('data-name');
        const qty = matchedOption.getAttribute('data-qty');
        const unit = matchedOption.getAttribute('data-unit') || '';
        const pBuy = matchedOption.getAttribute('data-price-buy');
        const pSales = matchedOption.getAttribute('data-price-sales');
        const img = matchedOption.getAttribute('data-img');

        hiddenID.value = id;
        document.getElementById('prevID').innerText = id;
        document.getElementById('prevName').innerText = name;
        document.getElementById('prevQTY').innerText = qty + ' ' + unit;
        document.getElementById('prevUnitText').innerText = '';
        
        // เอาຫົວໜ່ວຍມາໃສ່ Input ທີ່ສາມາດພິມແກ້ໄຂໄດ້
        document.getElementById('unitInput').value = unit;

        // ເອົາລາຄາໄປໃສ່ Input ທີ່ລັອກໄວ້
        document.getElementById('showPriceBuy').value = pBuy;
        document.getElementById('showPriceSales').value = pSales;

        // ສະແດງຮູບພາບ
        const imgElement = document.getElementById('prevImg');
        if (img && img.trim() !== "") {
            imgElement.src = '../uploads/' + img;
            imgElement.style.display = 'block';
        } else {
            imgElement.style.display = 'none';
        }

        preview.style.display = 'block';
    } else {
        hiddenID.value = '';
        document.getElementById('showPriceBuy').value = '';
        document.getElementById('showPriceSales').value = '';
        document.getElementById('unitInput').value = '';
        preview.style.display = 'none';
    }
});
</script>

<?php include '../includes/footer.php'; ?>