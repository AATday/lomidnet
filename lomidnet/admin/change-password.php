<?php
require_once 'header.php';
require_once '../api/config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPassword = $_POST['old_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // دریافت رمز فعلی
    $stmt = $pdo->prepare("SELECT password FROM admin_users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $user = $stmt->fetch();
    
    if (!password_verify($oldPassword, $user['password'])) {
        $error = 'رمز فعلی اشتباه است';
    } elseif (strlen($newPassword) < 6) {
        $error = 'رمز جدید باید حداقل ۶ کاراکتر باشد';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'رمز جدید و تکرار آن مطابقت ندارند';
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $_SESSION['admin_id']]);
        $message = 'رمز عبور با موفقیت تغییر کرد';
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>تغییر رمز عبور</h2>
</div>

<div class="stat-card p-4" style="max-width: 500px; margin: 0 auto;">
    <?php if ($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">رمز عبور فعلی</label>
            <input type="password" name="old_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">رمز عبور جدید</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">تکرار رمز عبور جدید</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100" style="background: linear-gradient(135deg, #edb784, #d4a06d); border: none;">تغییر رمز عبور</button>
    </form>
</div>

<?php require_once 'footer.php'; ?>