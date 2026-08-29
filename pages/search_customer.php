<?php
// ເອີ້ນໄຟລ໌ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
require_once __DIR__ . '/../includes/db.php';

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
