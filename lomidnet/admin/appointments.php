<?php
require_once 'header.php';
require_once '../api/config.php';

// پردازش اقدامات
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;
    
    if ($action === 'confirm' && $id) {
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'confirmed' WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'نوبت با موفقیت تایید شد';
    } elseif ($action === 'cancel' && $id) {
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'نوبت با موفقیت لغو شد';
    } elseif ($action === 'delete' && $id) {
        $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'نوبت با موفقیت حذف شد';
    }
}

// دریافت لیست نوبت‌ها
$status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

$sql = "SELECT a.*, d.fullname as doctor_name FROM appointments a LEFT JOIN doctors d ON a.doctor_id = d.id";
$conditions = [];

if ($status !== 'all') {
    $conditions[] = "a.status = '$status'";
}
if ($search) {
    $conditions[] = "(a.patient_name LIKE '%$search%' OR a.patient_phone LIKE '%$search%')";
}

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$appointments = $pdo->query($sql)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>مدیریت نوبت‌ها</h2>
    <a href="appointments.php?status=all" class="btn btn-sm btn-secondary">همه</a>
</div>

<?php if ($message): ?>
<div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- فیلترها -->
<div class="stat-card p-3 mb-4">
    <form method="GET" class="row g-3">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="all" <?php echo $status == 'all' ? 'selected' : ''; ?>>همه نوبت‌ها</option>
                <option value="pending" <?php echo $status == 'pending' ? 'selected' : ''; ?>>در انتظار تایید</option>
                <option value="confirmed" <?php echo $status == 'confirmed' ? 'selected' : ''; ?>>تایید شده</option>
                <option value="cancelled" <?php echo $status == 'cancelled' ? 'selected' : ''; ?>>لغو شده</option>
                <option value="completed" <?php echo $status == 'completed' ? 'selected' : ''; ?>>انجام شده</option>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="جستجوی نام یا تلفن..." value="<?php echo safe($search); ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">فیلتر</button>
        </div>
    </form>
</div>

<!-- لیست نوبت‌ها -->
<div class="stat-card p-4">
    <?php if (count($appointments) > 0): ?>
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>بیمار</th><th>پزشک</th><th>تاریخ</th><th>ساعت</th><th>خدمات</th><th>وضعیت</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $app): ?>
                <tr>
                    <td>
                        <strong><?php echo safe($app['patient_name']); ?></strong><br>
                        <small><?php echo safe($app['patient_phone']); ?></small>
                    </td>
                    <td><?php echo safe($app['doctor_name']); ?></td>
                    <td><?php echo safe($app['appointment_date']); ?></td>
                    <td><?php echo safe($app['appointment_time']); ?></td>
                    <td><?php echo safe($app['service_type'] ?? 'عمومی'); ?></td>
                    <td><span class="badge-<?php echo $app['status']; ?>"><?php echo $app['status'] == 'pending' ? 'در انتظار' : ($app['status'] == 'confirmed' ? 'تایید شده' : ($app['status'] == 'cancelled' ? 'لغو شده' : 'انجام شده')); ?></span></td>
                    <td>
                        <?php if ($app['status'] == 'pending'): ?>
                        <form method="POST" style="display: inline-block;">
                            <input type="hidden" name="action" value="confirm">
                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-success">تایید</button>
                        </form>
                        <?php endif; ?>
                        <?php if ($app['status'] != 'cancelled' && $app['status'] != 'completed'): ?>
                        <form method="POST" style="display: inline-block;">
                            <input type="hidden" name="action" value="cancel">
                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-warning">لغو</button>
                        </form>
                        <?php endif; ?>
                        <form method="POST" style="display: inline-block;" onsubmit="return confirm('آیا از حذف این نوبت اطمینان دارید؟');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <p class="text-muted text-center py-4">هیچ نوبتی یافت نشد</p>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>