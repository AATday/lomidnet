<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$doctorId = $_GET['doctor_id'] ?? null;

try {
    if ($doctorId) {
        $stmt = $pdo->prepare("SELECT appointment_date, appointment_time FROM appointments WHERE doctor_id = ?");
        $stmt->execute([$doctorId]);
        $appointments = $stmt->fetchAll();
    } else {
        $stmt = $pdo->query("SELECT doctor_id, appointment_date, appointment_time FROM appointments");
        $appointments = $stmt->fetchAll();
    }
    
    echo json_encode(['success' => true, 'data' => $appointments]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>