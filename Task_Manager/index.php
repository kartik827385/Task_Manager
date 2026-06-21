<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - Organize Your Life</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=2073&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(15px);
            border-radius: 30px;
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .logo-icon {
            font-size: 80px;
            color: #ff8c00;
            margin-bottom: 20px;
        }

        h1 {
            font-weight: 900;
            color: #2d3436;
            font-size: 42px;
        }

        p {
            font-size: 18px;
            color: #636e72;
            margin-bottom: 40px;
        }

        .btn-custom {
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg,#ff8c00,#ff5252);
            color:white;
        }

        .btn-register {
            border:2px solid #2d3436;
            color:#2d3436;
        }
    </style>
</head>

<body>

<div class="hero-card">

    <i class="fa-solid fa-layer-group logo-icon"></i>

    <h1>Task Manager</h1>

    <p>
        Organize your work, boost your productivity, and never miss a deadline again.
        Your personal workflow companion.
    </p>

    <div>
        <a href="login.php" class="btn-custom btn-login">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </a>

        <a href="register.php" class="btn-custom btn-register">
            <i class="fa-solid fa-user-plus"></i> Sign Up
        </a>
    </div>

</div>

</body>
</html>