<?php
require_once 'header.php';
require_once '../api/config.php';

// ==================== تابع تبدیل تاریخ به شمسی ====================
function toJalali($gregorian) {
    $date = new DateTime($gregorian);
    $year = $date->format('Y');
    $month = $date->format('m');
    $day = $date->format('d');
    
    // محاسبه ساده شمسی (برای نمایش)
    $persianYear = $year - 621;
    
    $persianMonths = [
        '01' => 'فروردین', '02' => 'اردیبهشت', '03' => 'خرداد',
        '04' => 'تیر', '05' => 'مرداد', '06' => 'شهریور',
        '07' => 'مهر', '08' => 'آبان', '09' => 'آذر',
        '10' => 'دی', '11' => 'بهمن', '12' => 'اسفند'
    ];
    
    $persianMonth = $persianMonths[$month] ?? '';
    
    $weekdays = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه'];
    $weekday = $weekdays[date('N', strtotime($gregorian)) - 1];
    
    return $weekday . ' ' . $day . ' ' . $persianMonth . ' ' . $persianYear;
}

// آمار کلی
$stmt = $pdo->query("SELECT COUNT(*) as total FROM appointments");
$totalAppointments = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as pending FROM appointments WHERE status = 'pending'");
$pendingAppointments = $stmt->fetch()['pending'];

$stmt = $pdo->query("SELECT COUNT(*) as confirmed FROM appointments WHERE status = 'confirmed'");
$confirmedAppointments = $stmt->fetch()['confirmed'];

$stmt = $pdo->query("SELECT COUNT(*) as cancelled FROM appointments WHERE status = 'cancelled'");
$cancelledAppointments = $stmt->fetch()['cancelled'];

$stmt = $pdo->query("SELECT COUNT(*) as today FROM appointments WHERE appointment_date = CURDATE()");
$todayAppointments = $stmt->fetch()['today'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM doctors");
$totalDoctors = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM admin_users");
$totalUsers = $stmt->fetch()['total'];

// نوبت‌های امروز
$stmt = $pdo->query("SELECT a.*, d.fullname as doctor_name FROM appointments a 
                      LEFT JOIN doctors d ON a.doctor_id = d.id 
                      WHERE a.appointment_date = CURDATE() 
                      ORDER BY a.appointment_time ASC LIMIT 10");
$todayAppointmentsList = $stmt->fetchAll();

// آخرین نوبت‌ها
$stmt = $pdo->query("SELECT a.*, d.fullname as doctor_name FROM appointments a 
                      LEFT JOIN doctors d ON a.doctor_id = d.id 
                      ORDER BY a.created_at DESC LIMIT 10");
$recentAppointments = $stmt->fetchAll();

// تاریخ امروز به شمسی
$todayDate = toJalali(date('Y-m-d'));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>داشبورد مدیریت</h2>
    <span class="text-muted"><?php echo $todayDate; ?></span>
</div>

<!-- کارت‌های آماری -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-calendar-alt" style="color: #edb784;"></i>
            <h3><?php echo $totalAppointments; ?></h3>
            <p class="text-muted mb-0">کل نوبت‌ها</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-clock" style="color: #ffc107;"></i>
            <h3><?php echo $pendingAppointments; ?></h3>
            <p class="text-muted mb-0">در انتظار تایید</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-check-circle" style="color: #28a745;"></i>
            <h3><?php echo $confirmedAppointments; ?></h3>
            <p class="text-muted mb-0">تایید شده</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-calendar-day" style="color: #17a2b8;"></i>
            <h3><?php echo $todayAppointments; ?></h3>
            <p class="text-muted mb-0">نوبت امروز</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stat-card">
            <i class="fas fa-user-md" style="color: #6c5ce7;"></i>
            <h3><?php echo $totalDoctors; ?></h3>
            <p class="text-muted mb-0">پزشکان فعال</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <i class="fas fa-users" style="color: #e84393;"></i>
            <h3><?php echo $totalUsers; ?></h3>
            <p class="text-muted mb-0">کاربران سیستم</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <i class="fas fa-times-circle" style="color: #dc3545;"></i>
            <h3><?php echo $cancelledAppointments; ?></h3>
            <p class="text-muted mb-0">لغو شده</p>
        </div>
    </div>
</div>

<!-- نوبت‌های امروز -->
<div class="stat-card p-4 mb-4">
    <h4 class="mb-3"><i class="fas fa-calendar-day"></i> نوبت‌های امروز</h4>
    <?php if (count($todayAppointmentsList) > 0): ?>
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>بیمار</th><th>پزشک</th><th>ساعت</th><th>وضعیت</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                <?php foreach ($todayAppointmentsList as $app): ?>
                <tr>
                    <td><?php echo safe($app['patient_name']); ?><br><small><?php echo safe($app['patient_phone']); ?></small></td>
                    <td><?php echo safe($app['doctor_name']); ?></td>
                    <td><?php echo safe($app['appointment_time']); ?></td>
                    <td><span class="badge-<?php echo $app['status']; ?>"><?php echo $app['status'] == 'pending' ? 'در انتظار' : ($app['status'] == 'confirmed' ? 'تایید شده' : 'لغو شده'); ?></span></td>
                    <td><a href="appointments.php?action=view&id=<?php echo $app['id']; ?>" class="btn btn-sm btn-outline-primary">مشاهده</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <p class="text-muted text-center py-3">هیچ نوبتی برای امروز ثبت نشده است</p>
    <?php endif; ?>
</div>

<!-- آخرین نوبت‌ها -->
<div class="stat-card p-4">
    <h4 class="mb-3"><i class="fas fa-history"></i> آخرین نوبت‌های ثبت شده</h4>
    <?php if (count($recentAppointments) > 0): ?>
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>بیمار</th><th>پزشک</th><th>تاریخ</th><th>ساعت</th><th>وضعیت</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentAppointments as $app): ?>
                <tr>
                    <td><?php echo safe($app['patient_name']); ?><br><small><?php echo safe($app['patient_phone']); ?></small></td>
                    <td><?php echo safe($app['doctor_name']); ?></td>
                    <td><?php echo safe($app['appointment_date']); ?></td>
                    <td><?php echo safe($app['appointment_time']); ?></td>
                    <td><span class="badge-<?php echo $app['status']; ?>"><?php echo $app['status'] == 'pending' ? 'در انتظار' : ($app['status'] == 'confirmed' ? 'تایید شده' : 'لغو شده'); ?></span></td>
                    <td><a href="appointments.php?action=view&id=<?php echo $app['id']; ?>" class="btn btn-sm btn-outline-primary">مشاهده</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <p class="text-muted text-center py-3">هیچ نوبتی ثبت نشده است</p>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>