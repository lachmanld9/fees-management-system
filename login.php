<?php 
include 'config.php';
session_start();

if(isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if(isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'Super Admin';
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Galat Username ya Password! Dobara koshish karein.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cyber Village Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #f0f4ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 20px;
        }

        .login-wrap {
            display: flex;
            width: 100%;
            max-width: 820px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(67,97,238,0.13);
        }

        /* Left Panel */
        .left-panel {
            background: #2c3e50;
            flex: 1;
            padding: 48px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .left-panel .logo-circle {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            display: flex; align-items: center; justify-content: center;
            font-size: 30px;
            color: #fff;
            margin: 0 auto 20px;
        }
        .left-panel h2 {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.3;
        }
        .left-panel p {
            color: rgba(255,255,255,0.6);
            font-size: 12.5px;
            margin-bottom: 32px;
        }
        .left-panel .info-chip {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            padding: 14px 18px;
            width: 100%;
            text-align: left;
            margin-top: 4px;
        }
        .left-panel .info-chip .chip-title {
            font-size: 10px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .left-panel .info-chip .chip-row {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            color: rgba(255,255,255,0.75);
            margin-bottom: 4px;
        }
        .left-panel .info-chip .chip-row:last-child { margin-bottom: 0; }
        .left-panel .info-chip .chip-row span:last-child {
            color: #fff;
            font-weight: 600;
            font-family: monospace;
        }

        /* Right Panel */
        .right-panel {
            background: #fff;
            flex: 1.1;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .right-panel .form-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1f36;
            margin-bottom: 4px;
        }
        .right-panel .form-sub {
            font-size: 12.5px;
            color: #8892b0;
            margin-bottom: 28px;
        }

        .error-box {
            background: #fff0f0;
            border: 1px solid #ffcdd2;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #c0392b;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .field-group { margin-bottom: 16px; }
        .field-group label {
            font-size: 11.5px;
            font-weight: 600;
            color: #4a5568;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            display: block;
            margin-bottom: 6px;
        }
        .field-group .input-wrap {
            position: relative;
        }
        .field-group .input-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #8892b0;
            font-size: 13px;
        }
        .field-group input {
            width: 100%;
            padding: 10px 12px 10px 36px;
            border: 1px solid #dce6ff;
            border-radius: 9px;
            font-size: 13.5px;
            color: #1a1f36;
            outline: none;
            transition: border 0.15s;
            background: #f8f9ff;
        }
        .field-group input:focus {
            border-color: #4361ee;
            background: #fff;
        }

        .btn-login {
            width: 100%;
            background: #4361ee;
            color: #fff;
            border: none;
            border-radius: 9px;
            padding: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.15s;
        }
        .btn-login:hover { background: #3451c7; }

        .footer-note {
            text-align: center;
            font-size: 11px;
            color: #aab4d4;
            margin-top: 24px;
        }

        @media (max-width: 600px) {
            .left-panel { display: none; }
            .login-wrap { max-width: 400px; }
            .right-panel { padding: 36px 24px; }
        }
    </style>
</head>
<body>

<div class="login-wrap">

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="logo-circle">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2>Cyber Village Academy of IT</h2>
        <p>Fee Management System — Daharki, Sindh</p>

        <div class="info-chip">
            <div class="chip-title">Default Login Credentials</div>
            <div class="chip-row">
                <span>Username</span>
                <span>admin</span>
            </div>
            <div class="chip-row">
                <span>Password</span>
                <span>admin123</span>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="form-title">Welcome Back 👋</div>
        <div class="form-sub">Apna account mein login karein</div>

        <?php if($error): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle"></i> <?= $error ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="field-group">
                <label>Username</label>
                <div class="input-wrap">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Enter username" required autofocus
                           value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>
            </div>
            <div class="field-group">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="footer-note">
            Cyber Village Academy &copy; <?= date('Y') ?> — All rights reserved
        </div>
    </div>

</div>

</body>
</html>