<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به پنل مدیریت | لومیدنت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: rgba(255,255,255,0.95); border-radius: 32px; padding: 40px; max-width: 450px; width: 100%; box-shadow: 0 30px 50px rgba(0,0,0,0.3); }
        .login-card h2 { color: #2A2A2A; font-weight: 700; margin-bottom: 30px; }
        .login-card h2 span { color: #edb784; }
        .form-control { border-radius: 50px; padding: 12px 20px; border: 2px solid #eef2f6; }
        .form-control:focus { border-color: #edb784; box-shadow: 0 0 0 3px rgba(237,183,132,0.2); }
        .btn-login { background: linear-gradient(135deg, #edb784, #d4a06d); border: none; border-radius: 50px; padding: 12px; font-weight: 600; width: 100%; transition: 0.3s; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(237,183,132,0.4); }
        .logo-icon { width: 80px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center">
            <img src="../images/logo.PNG" alt="لوگو" class="logo-icon">
            <h2>پنل مدیریت <span>لومیدنت</span></h2>
        </div>
        <div id="errorMsg" class="alert alert-danger d-none"></div>
        <form id="loginForm">
            <div class="mb-3">
                <label class="form-label">نام کاربری</label>
                <input type="text" class="form-control" id="username" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label class="form-label">رمز عبور</label>
                <input type="password" class="form-control" id="password" required>
            </div>
            <button type="submit" class="btn-login text-white">ورود به پنل <i class="fas fa-arrow-left"></i></button>
        </form>
        <div class="text-center mt-4">
            <small class="text-muted">سیستم مدیریت نوبت‌دهی لومیدنت</small>
        </div>
    </div>

    <script>
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        
        const response = await fetch('../api/admin-login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        });
        
        const result = await response.json();
        
        if (result.success) {
            window.location.href = 'dashboard.php';
        } else {
            const errorDiv = document.getElementById('errorMsg');
            errorDiv.textContent = result.message;
            errorDiv.classList.remove('d-none');
        }
    });
    </script>
</body>
</html>