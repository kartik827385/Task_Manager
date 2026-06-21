<?php
session_start();
include 'includes/config.php';

$register_error = "";
$register_success = "";

if(isset($_POST['register']) && isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($name) || empty($email) || empty($password)){
        $register_error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if($stmt->num_rows > 0) {
                $register_error = "Email already registered. Please login.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                if($insert_stmt) {
                    $insert_stmt->bind_param("sss", $name, $email, $hashed_password);
                    if($insert_stmt->execute()) {
                        $register_success = "Registration successful! You can now login.";
                        echo "<script>setTimeout(function() { window.location.href = 'login.php'; }, 2000);</script>";
                    } else {
                        $register_error = "Error during registration. Please try again.";
                    }
                    $insert_stmt->close();
                }
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2073&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .auth-title {
            text-align: center;
            font-weight: 800;
            color: #2d3436;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            background: #f8fafc;
            border: 2px solid #edf2f7;
        }
        .form-control:focus {
            border-color: #ff8c00;
            box-shadow: 0 0 0 4px rgba(255,140,0,0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff8c00 0%, #ff5252 100%);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 10px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255,140,0,0.3);
        }
        .links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .links a {
            color: #ff8c00;
            text-decoration: none;
            font-weight: 600;
        }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-title">
            <i class="fa-solid fa-user-plus text-warning fs-1 mb-2"></i>
            <h2>Create Account</h2>
        </div>
        
        <?php if($register_error): ?>
            <div class="alert alert-danger" style="border-radius: 12px;">
                <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($register_error) ?>
            </div>
        <?php endif; ?>
        <?php if($register_success): ?>
            <div class="alert alert-success" style="border-radius: 12px;">
                <i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($register_success) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-user text-secondary"></i></span>
                    <input type="text" name="name" class="form-control border-start-0" required placeholder="John Doe">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-envelope text-secondary"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" required placeholder="you@example.com">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-lock text-secondary"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" required placeholder="••••••••">
                </div>
            </div>
            <button type="submit" name="register" class="btn btn-primary text-white">Sign Up <i class="fa-solid fa-arrow-right"></i></button>
        </form>
        
        <div class="links">
            <p class="mb-1 text-secondary">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>

    <footer style="position: absolute; bottom: 0; width: 100%; padding: 20px 0; background: rgba(10, 10, 10, 0.4); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-top: 1px solid rgba(255, 255, 255, 0.1); text-align: center; color: white;">
        <div class="container">
            <p style="margin: 0; font-size: 14px; opacity: 0.6;">
                Developed by Kartikey Awasthi
            </p>
        </div>
    </footer>
</body>
</html>
