<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'clinic_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_name = $_POST['patient_name'] ?? '';
    $doctor_name = $_POST['doctor_name'] ?? '';
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';
    
    if(empty($patient_name) || empty($doctor_name) || empty($date) || empty($time)) {
        echo json_encode(['success' => false, 'message' => 'All fields required']);
        exit;
    }
    
    $sql = "INSERT INTO appointments (patient_name, doctor_name, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$patient_name, $doctor_name, $date, $time])) {
        echo json_encode(['success' => true, 'message' => 'Appointment added!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Insert failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Use POST method']);
}
?>