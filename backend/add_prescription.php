<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $patient_name = trim($_POST['patient_name'] ?? '');
    $doctor_name = trim($_POST['doctor_name'] ?? '');
    $medicine_name = trim($_POST['medicine_name'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $frequency = trim($_POST['frequency'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    $prescription_date = trim($_POST['prescription_date'] ?? '');
    
    // Validation
    if (empty($patient_name) || empty($doctor_name) || empty($medicine_name) || empty($dosage) || empty($prescription_date)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
        exit;
    }
    
    try {
        $sql = "INSERT INTO prescriptions (patient_name, doctor_name, medicine_name, dosage, frequency, duration, instructions, prescription_date, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$patient_name, $doctor_name, $medicine_name, $dosage, $frequency, $duration, $instructions, $prescription_date]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Prescription added successfully!', 'id' => $pdo->lastInsertId()]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add prescription']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>