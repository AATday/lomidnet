<?php
require_once 'header.php';
require_once '../api/config.php';

// پردازش اقدامات
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $fullname = $_POST['fullname'] ?? '';
        $specialty = $_POST['specialty'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        
        if ($fullname && $specialty) {
            $stmt = $pdo->prepare("INSERT INTO doctors (fullname, specialty, phone, email) VALUES (?, ?, ?, ?)");
            $stmt->execute([$fullname, $specialty, $phone, $email]);
            $message = 'پزشک با موفقیت اضافه شد';
        } else {
            $error = 'لطفاً نام و تخصص را وارد کنید';
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $fullname = $_POST['fullname'] ?? '';
        $specialty = $_POST['specialty'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        
        if ($id && $fullname && $specialty) {
            $stmt = $pdo->prepare("UPDATE doctors SET fullname = ?, specialty = ?, phone = ?, email = ? WHERE id = ?");
            $stmt->execute([$fullname, $specialty, $phone, $email, $id]);
            $message = 'اطلاعات پزشک با موفقیت ویرایش شد';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'پزشک با موفقیت حذف شد';
    }
}

// دریافت لیست پزشکان
$doctors = $pdo->query("SELECT * FROM doctors ORDER BY fullname")->fetchAll();

// دریافت پزشک برای ویرایش
$editDoctor = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editDoctor = $stmt->fetch();
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>مدیریت پزشکان</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
        <i class="fas fa-plus"></i> افزودن پزشک جدید
    </button>
</div>

<?php if ($message): ?>
<div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- لیست پزشکان -->
<div class="stat-card p-4">
    <?php if (count($doctors) > 0): ?>
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>نام پزشک</th><th>تخصص</th><th>تلفن</th><th>ایمیل</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                <?php foreach ($doctors as $doctor): ?>
                <tr>
                    <td><strong><?php echo safe($doctor['fullname']); ?></strong></td>
                    <td><?php echo safe($doctor['specialty']); ?></td>
                    <td><?php echo safe($doctor['phone'] ?? '-'); ?></td>
                    <td><?php echo safe($doctor['email'] ?? '-'); ?></td>
                    <td>
                        <a href="?edit=<?php echo $doctor['id']; ?>" class="btn btn-sm btn-warning">ویرایش</a>
                        <form method="POST" style="display: inline-block;" onsubmit="return confirm('آیا از حذف این پزشک اطمینان دارید؟');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $doctor['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <p class="text-muted text-center py-4">هیچ پزشکی یافت نشد</p>
    <?php endif; ?>
</div>

<!-- مودال افزودن پزشک -->
<div class="modal fade" id="addDoctorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header" style="background: linear-gradient(135deg, #edb784, #d4a06d);">
                <h5 class="modal-title text-white">افزودن پزشک جدید</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">نام کامل پزشک *</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تخصص *</label>
                        <input type="text" name="specialty" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">شماره تماس</label>
                        <input type="text" name="phone" class="form-control" placeholder="۰۹۱۲۱۱۱۲۲۳۳">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ایمیل</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" style="background: #edb784; border: none;">افزودن پزشک</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($editDoctor): ?>
<!-- مودال ویرایش پزشک -->
<div class="modal fade show" id="editDoctorModal" tabindex="-1" style="display: block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header" style="background: linear-gradient(135deg, #edb784, #d4a06d);">
                <h5 class="modal-title text-white">ویرایش اطلاعات پزشک</h5>
                <button type="button" class="btn-close btn-close-white" onclick="window.location.href='doctors.php'"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?php echo $editDoctor['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">نام کامل پزشک *</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo safe($editDoctor['fullname']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تخصص *</label>
                        <input type="text" name="specialty" class="form-control" value="<?php echo safe($editDoctor['specialty']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">شماره تماس</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo safe($editDoctor['phone']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ایمیل</label>
                        <input type="email" name="email" class="form-control" value="<?php echo safe($editDoctor['email']); ?>">
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='doctors.php'">انصراف</button>
                    <button type="submit" class="btn btn-primary" style="background: #edb784; border: none;">ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>