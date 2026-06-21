<?php
session_start();
include 'includes/config.php';

$reset_error = "";
$reset_success = "";

if(isset($_POST['forgot'])){
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if(empty($email)){
        $reset_error = "Please enter your email address";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0){
                $reset_token = bin2hex(random_bytes(50));
                $token_expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

                $update_stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?");
                $update_stmt->bind_param("sss", $reset_token, $token_expiry, $email);

                if($update_stmt->execute()){
                    // Note: In a real environment, you would send an email here with PHPMailer.
                    // For local development visualization, we provide the link directly.
                    $reset_link = "reset_password.php?token=" . $reset_token;
                    $reset_success = "Password reset instructions sent. <br><br><b>(Local Dev Output: <a href='$reset_link'>Click Here to Reset</a>)</b>";
                } else {
                    $reset_error = "Failed to process request.";
                }
            } else {
                $reset_success = "If the email exists in our system, recovery instructions have been sent.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Task Manager</title>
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
        .auth-title { text-align: center; font-weight: 800; color: #2d3436; margin-bottom: 30px; }
        .form-control { border-radius: 12px; padding: 12px 15px; background: #f8fafc; border: 2px solid #edf2f7; }
        .form-control:focus { border-color: #ff8c00; box-shadow: 0 0 0 4px rgba(255,140,0,0.1); }
        .btn-primary { background: linear-gradient(135deg, #ff8c00 0%, #ff5252 100%); border: none; padding: 12px; border-radius: 12px; font-weight: 700; width: 100%; margin-top: 10px; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(255,140,0,0.3); }
        .links { text-align: center; margin-top: 20px; font-size: 14px; }
        .links a { color: #ff8c00; text-decoration: none; font-weight: 600; }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-title">
            <i class="fa-solid fa-key text-warning fs-1 mb-2"></i>
            <h2>Forgot Password</h2>
            <p class="text-secondary" style="font-size: 14px; font-weight: 500;">Enter your email to receive reset instructions.</p>
        </div>
        
        <?php if($reset_error): ?>
            <div class="alert alert-danger" style="border-radius: 12px;"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($reset_error) ?></div>
        <?php endif; ?>
        <?php if($reset_success): ?>
            <div class="alert alert-success" style="border-radius: 12px;"><i class="fa-solid fa-check-circle"></i> <?= $reset_success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-envelope text-secondary"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" required placeholder="you@example.com">
                </div>
            </div>
            <button type="submit" name="forgot" class="btn btn-primary text-white">Send Reset Link <i class="fa-solid fa-paper-plane"></i></button>
        </form>
        
        <div class="links">
            <p class="mb-1 text-secondary">Remembered your password? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>
