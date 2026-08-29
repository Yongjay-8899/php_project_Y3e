<?php
include '../includes/db.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
    DELETE FROM products
    WHERE Pro_ID = ?
");

$stmt->execute([$id]);

header("Location: products.php");
exit;