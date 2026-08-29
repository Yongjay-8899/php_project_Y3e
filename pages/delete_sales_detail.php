<?php

include '../includes/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    DELETE FROM salesdetail
    WHERE SalesDetail_ID = ?
");

$stmt->execute([$id]);

header("Location: sales_detail.php?msg=deleted");
exit();
?>