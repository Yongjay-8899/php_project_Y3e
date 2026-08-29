<?php
include '../includes/db.php';

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    /* delete image */
    $img = $pdo->prepare("SELECT image FROM buy WHERE Buy_ID=?");
    $img->execute([$id]);
    $data = $img->fetch();

    if($data && $data['image']){
        $path = "../uploads/".$data['image'];
        if(file_exists($path)) unlink($path);
    }

    /* delete row */
    $stmt = $pdo->prepare("DELETE FROM buy WHERE Buy_ID=?");
    $stmt->execute([$id]);
}

header("Location: buy.php");
exit;
?>