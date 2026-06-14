<?php
require_once 'api/config.php';

// دریافت لیست پزشکان از دیتابیس
$doctors = $pdo->query("SELECT * FROM doctors ORDER BY fullname")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پزشکان لومیدنت</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f1ea 0%, #ede5d8 100%);
            min-height: 100vh;
        }
        
        /* استایل کارت پزشکان */
        .doctors-header {
            text-align: center;
            margin-bottom: 50px;
            margin-top: 100px;
        }
        
        .doctors-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2A2A2A;
        }
        
        .doctors-header h1 span {
            color: #edb784;
        }
        
        .doctors-header p {
            color: #666;
            margin-top: 10px;
        }
        
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .doctor-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            cursor: pointer;
            text-align: center;
            padding: 30px 20px;
        }
        
        .doctor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 45px rgba(237,183,132,0.25);
        }
        
        .doctor-avatar {
            width: 140px;
            height: 140px;
            background: linear-gradient(135deg, #edb784, #d4a06d);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: all 0.3s;
            box-shadow: 0 15px 30px rgba(237,183,132,0.3);
        }
        
        .doctor-card:hover .doctor-avatar {
            transform: scale(1.05);
        }
        
        .doctor-avatar i {
            font-size: 4rem;
            color: white;
        }
        
        .doctor-card h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #2A2A2A;
        }
        
        .doctor-card .specialty {
            color: #edb784;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .doctor-card .phone {
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }
        
        .doctor-card .phone i {
            color: #edb784;
            margin-left: 5px;
        }
        
        .doctor-card .email {
            color: #888;
            font-size: 0.85rem;
        }
        
        .doctor-card .email i {
            color: #edb784;
            margin-left: 5px;
        }
        
        .divider {
            width: 50px;
            height: 3px;
            background: #edb784;
            margin: 20px auto;
            border-radius: 10px;
        }
        
        /* دکمه نوبت دهی */
        .btn-appointment-card {
            background: linear-gradient(135deg, #edb784, #d4a06d);
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(237,183,132,0.4);
            color: white;
        }
        
        /* ریسپانسیو */
        @media (max-width: 768px) {
            .doctors-header h1 {
                font-size: 1.8rem;
            }
            
            .doctors-grid {
                gap: 20px;
            }
            
            .doctor-avatar {
                width: 110px;
                height: 110px;
            }
            
            .doctor-avatar i {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>

<!-- ==================== نوار منو ==================== -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.html">
            <div class="brand-logo">
                <img class="logo" src="./images/logo.PNG" alt="لوگو">
                <span class="brand-text"><span class="highlight">لومیدنت</span></span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="toggler-icon"><i class="fas fa-bars"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="index.html">خانه</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html#services">خدمات</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html#articles">مقالات</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html#gallery">گالری</a></li>
                <li class="nav-item"><a class="nav-link" href="doctors-panel.php">پزشکان</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html#contact">تماس</a></li>
            </ul>
            <div class="navbar-buttons">
                <a href="appointment.html" class="btn-appointment">
                    <i class="fas fa-calendar-alt"></i> <span>نوبت دهی</span>
                </a>
            </div>
        </div>
    </div>
    <div class="nav-glow"></div>
</nav>

<!-- ==================== لیست پزشکان ==================== -->
<div class="container">
    <div class="doctors-header">
        <h1>پزشکان <span>لومیدنت</span></h1>
        <p>مشاهده اطلاعات تماس و تخصص پزشکان کلینیک</p>
        <div class="divider"></div>
    </div>
    
    <div class="doctors-grid">
        <?php foreach ($doctors as $doctor): ?>
        <div class="doctor-card">
            <div class="doctor-avatar">
                <i class="fas fa-user-md"></i>
            </div>
            <h3><?php echo htmlspecialchars($doctor['fullname']); ?></h3>
            <div class="specialty"><?php echo htmlspecialchars($doctor['specialty']); ?></div>
            <div class="phone">
                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($doctor['phone'] ?? 'درج نشده'); ?>
            </div>
            <div class="email">
                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($doctor['email'] ?? 'درج نشده'); ?>
            </div>
            <a href="appointment.html" class="btn-appointment-card">
                <i class="fas fa-calendar-alt"></i> دریافت نوبت
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ==================== فوتر ==================== -->
<footer id="contact" class="footer mt-5">
    <div class="container">
        <div class="footer-main">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-logo">
                        <i class="fas fa-tooth"></i>
                        <h3>لومیدنت</h3>
                        <p>ارائه‌دهنده خدمات پیشرفته دندانپزشکی با بیش از ۱۵ سال سابقه درخشان</p>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-telegram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-contact">
                        <h4>تماس با ما</h4>
                        <ul>
                            <li><i class="fas fa-map-marker-alt"></i> تهران، خیابان ولیعصر، بالاتر از میدان ونک</li>
                            <li><i class="fas fa-phone"></i> ۰۲۱-۱۲۳۴۵۶۷۸</li>
                            <li><i class="fas fa-envelope"></i> info@lomidnet.com</li>
                            <li><i class="fas fa-clock"></i> شنبه تا چهارشنبه ۹-۲۰</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-hours">
                        <h4>ساعات کاری</h4>
                        <div class="hours-item"><span>شنبه تا سه شنبه</span><span>۹:۰۰ - ۲۰:۰۰</span></div>
                        <div class="hours-item"><span>چهارشنبه</span><span>۹:۰۰ - ۱۸:۰۰</span></div>
                        <div class="hours-item"><span>پنجشنبه</span><span>۹:۰۰ - ۱۳:۰۰</span></div>
                        <div class="hours-item emergency"><span><i class="fas fa-phone-alt"></i> اورژانس ۲۴ ساعته</span><span>۰۹۱۲۱۲۳۴۵۶۷</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; ۱۴۰۴ - تمامی حقوق برای کلینیک لومیدنت محفوظ است</p>
            <div class="footer-links"><a href="#">حریم خصوصی</a><a href="#">شرایط استفاده</a></div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>