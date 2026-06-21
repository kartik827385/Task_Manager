<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Task Manager</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="theme-color" content="#ff8c00">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Font -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        body {
            background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2073&q=80') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            position: relative;
        }

        /* Dark overlay for better contrast */
        body::before {
            content: '';
            position: fixed;
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0;
            background: rgba(10, 10, 15, 0.4);
            z-index: -1;
        }

        /* Glassmorphism Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #ffffff !important;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateY(-1px);
        }

        .logo-icon {
            height: 40px;
            width: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff8c00 0%, #ff5252 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.4);
            border: 2px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }

        .logo-icon:hover {
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.6);
            transform: scale(1.05) rotate(5deg);
        }

        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.2);
            padding: 8px 12px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 140, 0, 0.25);
        }

        /* Customizing buttons in the nav */
        .nav-btn {
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            font-size: 14px;
        }

        .nav-btn-dash {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .nav-btn-dash:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateY(-2px);
        }

        .nav-btn-ai {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(118, 75, 162, 0.3);
        }
        .nav-btn-ai:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(118, 75, 162, 0.4);
        }

        .nav-btn-logout {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
            border: 1px solid rgba(255, 107, 107, 0.3);
        }
        .nav-btn-logout:hover {
            background: #ff6b6b;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .nav-btn-login {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .nav-btn-login:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-btn-register {
            background: linear-gradient(135deg, #ff8c00 0%, #ff5252 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
        }
        .nav-btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.4);
            color: white;
        }

        .container {
            flex: 1;
            position: relative;
            z-index: 10;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Glassmorphism containers commonly used */
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.8);
            padding: 30px;
        }

        /* Form styling improvements */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            background-color: #f8f9fa;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #ff8c00;
            box-shadow: 0 0 0 4px rgba(255, 140, 0, 0.1);
        }

        /* Dark texts standard */
        .text-dark-blue {
            color: #2d3142;
        }

        /* Modern Checkbox styling */
        .modern-checkbox {
            appearance: none;
            background-color: #f8f9fa;
            margin: 0;
            font: inherit;
            color: currentColor;
            width: 1.15em;
            height: 1.15em;
            border: 2px solid #d1d5db;
            border-radius: 0.25em;
            display: grid;
            place-content: center;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }
        .modern-checkbox::before {
            content: "";
            width: 0.65em;
            height: 0.65em;
            transform: scale(0);
            transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em white;
            background-color: transform;
            transform-origin: center;
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
        }
        .modern-checkbox:checked {
            background-color: #10b981;
            border-color: #10b981;
        }
        .modern-checkbox:checked::before {
            transform: scale(1);
        }

        /* Footer */
        footer {
            margin-top: auto;
            background: rgba(0, 0, 0, 0.5) !important;
            backdrop-filter: blur(8px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7) !important;
            z-index: 10;
            position: relative;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fa-solid fa-layer-group logo-icon"></i>
            <span>Task Manager</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto mt-3 mt-lg-0 d-flex gap-2">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="nav-btn nav-btn-dash"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
                    <a href="logout.php" class="nav-btn nav-btn-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-btn nav-btn-login"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
                    <a href="register.php" class="nav-btn nav-btn-register"><i class="fa-solid fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main>
    <div class="container mt-4 mb-5">
