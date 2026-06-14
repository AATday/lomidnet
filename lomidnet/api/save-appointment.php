<?php
// تنظیمات برای نمایش خطاها
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// اتصال به دیتابیس
$host = 'localhost';
$dbname = 'lomidnet_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'خطا در اتصال به دیتابیس: ' . $e->getMessage()]);
    exit;
}

header('Content-Type: application/json');

// فقط POST قبول کن
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'درخواست نامعتبر - باید POST باشد']);
    exit;
}

// دریافت داده
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'داده ارسالی معتبر نیست']);
    exit;
}

// اعتبارسنجی
if (empty($data['patient_name']) || empty($data['patient_phone']) || empty($data['doctor_id'])) {
    echo json_encode(['success' => false, 'message' => 'اطلاعات کامل نیست: نام، تلفن یا پزشک']);
    exit;
}

if (empty($data['appointment_date']) || empty($data['appointment_time'])) {
    echo json_encode(['success' => false, 'message' => 'تاریخ و ساعت نوبت مشخص نیست']);
    exit;
}

// ثبت در دیتابیس
try {
    $sql = "INSERT INTO appointments (doctor_id, patient_name, patient_phone, patient_email, appointment_date, appointment_time, service_type, notes, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $data['doctor_id'],
        $data['patient_name'],
        $data['patient_phone'],
        $data['patient_email'] ?? null,
        $data['appointment_date'],
        $data['appointment_time'],
        $data['service_type'] ?? null,
        $data['notes'] ?? null
    ]);
    
    echo json_encode(['success' => true, 'message' => 'نوبت ثبت شد', 'id' => $pdo->lastInsertId()]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'خطا در ثبت: ' . $e->getMessage()]);
}
?>