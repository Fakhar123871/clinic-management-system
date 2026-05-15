<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

$type = $_GET['type'] ?? '';
$id = intval($_GET['id'] ?? 0);

if (empty($type)) {
    echo json_encode(['success' => false, 'message' => 'Data type is required']);
    exit;
}

try {
    switch($type) {
        case 'doctors':
            if ($id > 0) {
                // Get single doctor by ID
                $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
                $stmt->execute([$id]);
                $data = $stmt->fetch();
            } else {
                // Get all doctors
                $stmt = $pdo->query("SELECT * FROM doctors ORDER BY id DESC");
                $data = $stmt->fetchAll();
            }
            break;
            
        case 'patients':
            if ($id > 0) {
                $stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
                $stmt->execute([$id]);
                $data = $stmt->fetch();
            } else {
                $stmt = $pdo->query("SELECT * FROM patients ORDER BY id DESC");
                $data = $stmt->fetchAll();
            }
            break;
            
        case 'appointments':
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    SELECT a.*, p.name as patient_name, d.name as doctor_name 
                    FROM appointments a
                    LEFT JOIN patients p ON a.patient_id = p.id
                    LEFT JOIN doctors d ON a.doctor_id = d.id
                    WHERE a.id = ?
                ");
                $stmt->execute([$id]);
                $data = $stmt->fetch();
            } else {
                $stmt = $pdo->query("
                    SELECT a.*, p.name as patient_name, d.name as doctor_name 
                    FROM appointments a
                    LEFT JOIN patients p ON a.patient_id = p.id
                    LEFT JOIN doctors d ON a.doctor_id = d.id
                    ORDER BY a.appointment_date DESC
                ");
                $data = $stmt->fetchAll();
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid data type']);
            exit;
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>