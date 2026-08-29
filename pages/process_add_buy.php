<?php
include '../includes/db.php';

if (isset($_POST['btn_save'])) {
    $pro_id = (int)$_POST['Pro_ID'];
    $sup_id = (int)$_POST['Sup_ID'];
    $qty    = (int)$_POST['QTY'];
    $unit   = $_POST['unit'];

    try {
        $pdo->beginTransaction();

        $stmtProd = $pdo->prepare("SELECT Pro_name, price_buy, image FROM products WHERE Pro_ID = ?");
        $stmtProd->execute([$pro_id]);
        $prod = $stmtProd->fetch();
        
        $pro_name  = $prod['Pro_name'];
        $price_buy = $prod['price_buy'];
        $image     = $prod['image'];

        // 🟢 ກວດສອບ ແລະ ຮອງຮັບຮູບພາບທຸກປະເພດ
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['product_image']['tmp_name'];
            $fileName = $_FILES['product_image']['name'];
            
            // ດຶງນາມສະກຸນໄຟລ໌ອອກມາ
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // ກຳນົດນາມສະກຸນທີ່ອະນຸຍາດ (ສາມາດເພີ່ມໄດ້ຕາມຕ້ອງການ)
            $allowedfileExtensions = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg');
            
            if (in_array($fileExtension, $allowedfileExtensions)) {
                $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
                $uploadFileDir = '../uploads/';
                
                if(move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
                    $image = $newFileName; 
                }
            }
        }

        $total_price = $qty * $price_buy;

        $stmtBuy = $pdo->prepare("
            INSERT INTO buy (Pro_ID, Image, Pro_name, Sup_ID, QTY, Pro_price, Total_Price, Unit, Date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmtBuy->execute([$pro_id, $image, $pro_name, $sup_id, $qty, $price_buy, $total_price, $unit]);

        $update = $pdo->prepare("UPDATE products SET QTY = QTY + ? WHERE Pro_ID = ?");
        $update->execute([$qty, $pro_id]);

        $pdo->commit();
        echo "<script>alert('ບັນທຶກສຳເລັດ!'); window.location='buy.php';</script>";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>