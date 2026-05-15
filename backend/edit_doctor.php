<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get POST data
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $specialty = isset($_POST['specialty']) ? trim($_POST['specialty']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $available_days = isset($_POST['available_days']) ? trim($_POST['available_days']) : '';
    $qualification = isset($_POST['qualification']) ? trim($_POST['qualification']) : '';
    $experience = isset($_POST['experience']) ? intval($_POST['experience']) : 0;
    
    // Validation
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid doctor ID']);
        exit;
    }
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Doctor name is required']);
        exit;
    }
    
    if (empty($specialty)) {
        echo json_encode(['success' => false, 'message' => 'Specialty is required']);
        exit;
    }
    
    try {
        // Check if doctor exists first
        $checkStmt = $pdo->prepare("SELECT id FROM doctors WHERE id = ?");
        $checkStmt->execute([$id]);
        if (!$checkStmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Doctor not found with ID: ' . $id]);
            exit;
        }
        
        // Update query with all columns
        $sql = "UPDATE doctors SET 
                    name = ?, 
                    specialty = ?, 
                    phone = ?, 
                    email = ?, 
                    available_days = ?, 
                    qualification = ?, 
                    experience = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$name, $specialty, $phone, $email, $available_days, $qualification, $experience, $id]);
        
        if ($result) {
            echo json_encode([
                'success' => true, 
                'message' => 'Doctor updated successfully!',
                'affected_rows' => $stmt->rowCount()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update doctor. No changes made or database error.']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method. Please use POST.']);
}
?>