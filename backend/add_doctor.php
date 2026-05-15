<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $available_days = trim($_POST['available_days'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $experience = intval($_POST['experience'] ?? 0);
    
    if (empty($name) || empty($specialty)) {
        echo json_encode(['success' => false, 'message' => 'Name and Specialty are required']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO doctors (name, specialty, phone, email, available_days, qualification, experience) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([$name, $specialty, $phone, $email, $available_days, $qualification, $experience]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Doctor added successfully', 'id' => $pdo->lastInsertId()]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add doctor']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>