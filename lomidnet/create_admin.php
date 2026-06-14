<?php
require_once 'api/config.php';

// رمزهای جدید با هش درست
$adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
$doctorPassword = password_hash('doctor123', PASSWORD_DEFAULT);

echo "رمز admin: admin123<br>";
echo "هش: " . $adminPassword . "<br><br>";

// حذف و بازسازی کاربر ادمین
$pdo->prepare("DELETE FROM admin_users WHERE username = 'admin'")->execute();
$stmt = $pdo->prepare("INSERT INTO admin_users (username, password, fullname, role) VALUES (?, ?, ?, 'admin')");
$stmt->execute(['admin', $adminPassword, 'مدیر سیستم']);

// حذف و بازسازی پزشکان
$doctors = [
    ['dr_karimi', $doctorPassword, 'دکتر محمد کریمی'],
    ['dr_rezaei', $doctorPassword, 'دکتر سارا رضایی'],
    ['dr_hosseini', $doctorPassword, 'دکتر علی حسینی']
];

foreach ($doctors as $doc) {
    $pdo->prepare("DELETE FROM admin_users WHERE username = ?")->execute([$doc[0]]);
    $stmt = $pdo->prepare("INSERT INTO admin_users (username, password, fullname, role) VALUES (?, ?, ?, 'doctor')");
    $stmt->execute([$doc[0], $doc[1], $doc[2]]);
}

echo "✅ همه کاربران با موفقیت ساخته شدند!<br>";
echo "<br><strong>اطلاعات ورود:</strong><br>";
echo "👤 مدیر: admin / admin123<br>";
echo "👨‍⚕️ دکتر کریمی: dr_karimi / doctor123<br>";
echo "👨‍⚕️ دکتر رضایی: dr_rezaei / doctor123<br>";
echo "👨‍⚕️ دکتر حسینی: dr_hosseini / doctor123<br>";
echo "<br><a href='admin/index.php' style='background:#edb784; padding:10px 20px; text-decoration:none; color:white; border-radius:10px;'>ورود به پنل مدیریت</a>";
?>