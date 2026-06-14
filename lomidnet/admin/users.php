<?php
require_once 'header.php';
require_once '../api/config.php';

// پردازش اقدامات
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $fullname = $_POST['fullname'] ?? '';
        $role = $_POST['role'] ?? 'viewer';
        
        if ($username && $password && $fullname) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, password, fullname, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $hashedPassword, $fullname, $role]);
            $message = 'کاربر با موفقیت اضافه شد';
        } else {
            $error = 'لطفاً تمام فیلدها را پر کنید';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if ($id != $_SESSION['admin_id']) {
            $stmt = $pdo->prepare("DELETE FROM admin_users WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'کاربر با موفقیت حذف شد';
        } else {
            $error = 'نمی‌توانید کاربر خود را حذف کنید';
        }
    } elseif ($action === 'toggle') {
        $id = $_POST['id'] ?? 0;
        $stmt = $pdo->prepare("UPDATE admin_users SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'وضعیت کاربر تغییر کرد';
    }
}

// دریافت لیست کاربران
$users = $pdo->query("SELECT * FROM admin_users ORDER BY role, fullname")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>مدیریت کاربران</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fas fa-plus"></i> افزودن کاربر جدید
    </button>
</div>

<?php if ($message): ?>
<div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="stat-card p-4">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>نام کاربری</th><th>نام کامل</th><th>نقش</th><th>وضعیت</th><th>آخرین ورود</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><strong><?php echo safe($user['username']); ?></strong></td>
                    <td><?php echo safe($user['fullname']); ?></td>
                    <td><?php echo $user['role'] == 'admin' ? 'مدیر کل' : ($user['role'] == 'doctor' ? 'پزشک' : 'ناظر'); ?></td>
                    <td>
                        <?php if ($user['is_active']): ?>
                        <span class="badge-success">فعال</span>
                        <?php else: ?>
                        <span class="badge-danger">غیرفعال</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $user['last_login'] ? date('Y/m/d H:i', strtotime($user['last_login'])) : '-'; ?></td>
                    <td>
                        <?php if ($user['id'] != $_SESSION['admin_id']): ?>
                        <form method="POST" style="display: inline-block;">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-secondary">تغییر وضعیت</button>
                        </form>
                        <form method="POST" style="display: inline-block;" onsubmit="return confirm('آیا از حذف این کاربر اطمینان دارید؟');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                        <?php else: ?>
                        <span class="text-muted">کاربر جاری</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- مودال افزودن کاربر -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header" style="background: linear-gradient(135deg, #edb784, #d4a06d);">
                <h5 class="modal-title text-white">افزودن کاربر جدید</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">نام کاربری *</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رمز عبور *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">نام کامل *</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">نقش</label>
                        <select name="role" class="form-select">
                            <option value="viewer">ناظر</option>
                            <option value="doctor">پزشک</option>
                            <option value="admin">مدیر کل</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" style="background: #edb784; border: none;">افزودن کاربر</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>