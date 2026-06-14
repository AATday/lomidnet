<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'درخواست نامعتبر']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

// محدودیت تعداد تلاش - موقتاً غیرفعال برای تست
// $attemptKey = 'login_attempts_' . $_SERVER['REMOTE_ADDR'];
// if (!isset($_SESSION[$attemptKey])) {
//     $_SESSION[$attemptKey] = 0;
// }
// 
// if ($_SESSION[$attemptKey] >= 5) {
//     echo json_encode(['success' => false, 'message' => 'تعداد تلاش‌های ناموفق بیش از حد مجاز. لطفاً ۱۵ دقیقه دیگر تلاش کنید.']);
//     exit;
// }

try {
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    // دیباگ: لاگ کردن اطلاعات
    error_log("=== تلاش برای ورود ===");
    error_log("Username: " . $username);
    error_log("User found: " . ($user ? 'Yes' : 'No'));
    if ($user) {
        error_log("Password hash in DB: " . $user['password']);
        error_log("Password entered: " . $password);
        $verifyResult = password_verify($password, $user['password']);
        error_log("Password verify result: " . ($verifyResult ? 'True' : 'False'));
    }
    
    if ($user && password_verify($password, $user['password'])) {
        // موفقیت آمیز
        // $_SESSION[$attemptKey] = 0;
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_role'] = $user['role'];
        $_SESSION['admin_fullname'] = $user['fullname'];
        $_SESSION['login_time'] = time();
        
        // بروزرسانی آخرین ورود
        $updateStmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW(), last_ip = ? WHERE id = ?");
        $updateStmt->execute([$_SERVER['REMOTE_ADDR'], $user['id']]);
        
        echo json_encode(['success' => true, 'role' => $user['role']]);
    } else {
        // $_SESSION[$attemptKey]++;
        echo json_encode(['success' => false, 'message' => 'نام کاربری یا رمز عبور اشتباه است']);
    }
} catch(PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'خطا در سیستم: ' . $e->getMessage()]);
}
?>