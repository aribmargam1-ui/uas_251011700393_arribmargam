<?php
session_start();
if (isset($_SESSION['username'])) { header("Location: dashboard.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Pendaftaran Event</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: linear-gradient(135deg, #3498db, #2c3e50); display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .box { background: #fff; padding: 35px 40px; border-radius: 10px; width: 380px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .box h2 { text-align: center; color: #2c3e50; font-size: 22px; margin-bottom: 5px; }
        .box p { text-align: center; color: #7f8c8d; font-size: 14px; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #2c3e50; margin-bottom: 4px; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        input:focus { border-color: #3498db; outline: none; }
        .btn { width: 100%; padding: 11px; background: #3498db; color: #fff; border: none; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; }
        .btn:hover { background: #2980b9; }
        .links { text-align: center; margin-top: 18px; font-size: 13px; }
        .links a { color: #3498db; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🔐 Login</h2>
        <p>Silakan masuk ke akun Anda</p>
        <form action="../controller/AuthController.php?action=login" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Masuk</button>
        </form>
        <div class="links">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</body>
</html>