<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $stmt = $pdo->query("SELECT id, fullname, specialty, phone, email FROM doctors ORDER BY fullname");
    $doctors = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $doctors]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>