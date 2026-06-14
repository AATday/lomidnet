<?php
session_start();

// چک کردن لاگین بودن
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// تایم اوت خودکار بعد از 30 دقیقه
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 1800)) {
    session_destroy();
    header('Location: index.php?timeout=1');
    exit;
}

$_SESSION['login_time'] = time();

// تابع چک دسترسی
function hasAccess($requiredRole) {
    $role = $_SESSION['admin_role'] ?? 'viewer';
    $roleLevel = ['viewer' => 1, 'doctor' => 2, 'admin' => 3];
    return $roleLevel[$role] >= $roleLevel[$requiredRole];
}

// تابع امن برای خروجی
function safe($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// دریافت نام صفحه جاری
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت | لومیدنت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0f0f1a; font-family: 'Vazir', Tahoma, sans-serif; }
        
        /* سایدبار */
        .sidebar {
            background: linear-gradient(180deg, #1a1a2e 0%, #0f0f1a 100%);
            min-height: 100vh;
            padding: 20px;
            position: fixed;
            right: 0;
            top: 0;
            width: 280px;
            z-index: 100;
            box-shadow: -5px 0 30px rgba(0,0,0,0.3);
        }
        
        .sidebar .logo-area {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .logo-area img {
            width: 70px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        
        .sidebar .logo-area h4 {
            color: white;
            font-weight: 700;
        }
        
        .sidebar .logo-area h4 span {
            color: #edb784;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 12px;
            margin: 5px 0;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(237,183,132,0.2);
            color: #edb784;
            transform: translateX(-5px);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #edb784, #d4a06d);
            color: #1a1a2e;
        }
        
        .sidebar .nav-link i {
            width: 25px;
        }
        
        /* محتوای اصلی */
        .main-content {
            margin-right: 280px;
            padding: 20px;
            min-height: 100vh;
        }
        
        /* نوار بالا */
        .top-bar {
            background: white;
            border-radius: 20px;
            padding: 15px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .user-info {
            text-align: left;
        }
        
        .user-info strong {
            color: #2A2A2A;
            font-size: 1rem;
        }
        
        .user-info small {
            color: #edb784;
            font-size: 0.8rem;
        }
        
        /* کارت‌های آماری */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 10px 0;
        }
        
        /* جدول‌ها */
        .table-custom {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            width: 100%;
        }
        
        .table-custom th {
            background: linear-gradient(135deg, #edb784, #d4a06d);
            color: #2A2A2A;
            padding: 15px;
            font-weight: 700;
        }
        
        .table-custom td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        /* وضعیت نوبت */
        .badge-pending { background: #fff3cd; color: #856404; padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; }
        .badge-confirmed { background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; }
        .badge-cancelled { background: #f8d7da; color: #721c24; padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; }
        .badge-completed { background: #d1ecf1; color: #0c5460; padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; }
        
        /* دکمه‌ها */
        .btn-sm {
            padding: 5px 10px;
            border-radius: 10px;
            font-size: 0.75rem;
        }
        
        /* ریسپانسیو */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            .main-content {
                margin-right: 0;
            }
        }
    </style>
</head>
<body>

<!-- سایدبار -->
<div class="sidebar">
    <div class="logo-area">
        <img src="../images/logo.PNG" alt="لوگو">
        <h4>لومیدنت <span>مدیریت</span></h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
            <i class="fas fa-chart-line"></i> داشبورد
        </a>
        <a class="nav-link <?php echo $currentPage == 'appointments.php' ? 'active' : ''; ?>" href="appointments.php">
            <i class="fas fa-calendar-check"></i> مدیریت نوبت‌ها
        </a>
        <?php if (hasAccess('admin')): ?>
        <a class="nav-link <?php echo $currentPage == 'doctors.php' ? 'active' : ''; ?>" href="doctors.php">
            <i class="fas fa-user-md"></i> مدیریت پزشکان
        </a>
        <a class="nav-link <?php echo $currentPage == 'users.php' ? 'active' : ''; ?>" href="users.php">
            <i class="fas fa-users"></i> مدیریت کاربران
        </a>
        <?php endif; ?>
        <a class="nav-link <?php echo $currentPage == 'change-password.php' ? 'active' : ''; ?>" href="change-password.php">
            <i class="fas fa-key"></i> تغییر رمز
        </a>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 15px 0;">
        <a class="nav-link text-danger" href="logout.php">
            <i class="fas fa-sign-out-alt"></i> خروج
        </a>
    </nav>
</div>

<!-- محتوای اصلی -->
<div class="main-content">
    <div class="top-bar">
        <div>
            <i class="fas fa-bell text-muted"></i>
        </div>
        <div class="user-info">
            <strong><?php echo safe($_SESSION['admin_fullname']); ?></strong><br>
            <small>
                <?php 
                $roleName = ['admin' => 'مدیر کل', 'doctor' => 'پزشک', 'viewer' => 'ناظر'];
                echo $roleName[$_SESSION['admin_role']]; 
                ?>
            </small>
        </div>
    </div>