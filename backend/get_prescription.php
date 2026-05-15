<?php
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db;charset=utf8mb4", "root", "");
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM prescriptions WHERE id = ?");
$stmt->execute([$id]);
$prescription = $stmt->fetch();

if ($prescription) {
    echo json_encode(['success' => true, 'data' => $prescription]);
} else {
    echo json_encode(['success' => false, 'message' => 'Prescription not found']);
}
?>