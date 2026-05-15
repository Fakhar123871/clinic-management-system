<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = trim($_POST['gender'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if (empty($id) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'ID and Name are required']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE patients SET name = ?, age = ?, gender = ?, phone = ?, email = ?, address = ? WHERE id = ?");
        $result = $stmt->execute([$name, $age, $gender, $phone, $email, $address, $id]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Patient updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update patient']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>