<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Doctor ID is required']);
        exit;
    }
    
    try {
        // Check if doctor exists
        $check = $pdo->prepare("SELECT id FROM doctors WHERE id = ?");
        $check->execute([$id]);
        
        if (!$check->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Doctor not found']);
            exit;
        }
        
        $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Doctor deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete doctor']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>