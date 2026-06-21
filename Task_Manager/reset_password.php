<?php
session_start();
include 'includes/config.php';

$reset_error = "";
$reset_success = "";
$token_valid = false;
$user_email = "";
$token = "";

if(isset($_GET['token'])){
    $token = trim($_GET['token']);

    $stmt = $conn->prepare("SELECT id, email FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
    if($stmt) {
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            $token_valid = true;
            $user_email = $user['email'];
            $user_id = $user['id'];
        } else {
            $reset_error = "Invalid or expired reset token. Please request a new password reset link.";
        }
        $stmt->close();
    }
} else {
    $reset_error = "No reset token provided.";
}

if(isset($_POST['reset_password']) && $token_valid){
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if(empty($new_password) || empty($confirm_password)){
        $reset_error = "Please fill in all fields.";
    } elseif ($new_password !== $confirm_password) {
        $reset_error = "Passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $reset_error = "Password must be at least 6 characters long.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update_stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
        if($update_stmt) {
            $update_stmt->bind_param("si", $hashed_password, $user_id);

            if($update_stmt->execute()){
                $reset_success = "Password successfully reset! You can now login.";
                $token_valid = false; // Hide the form
                echo "<script>setTimeout(function() { window.location.href = 'login.php'; }, 2000);</script>";
            } else {
                $reset_error = "Error updating password. Please try again.";
            }
            $update_stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2073&q=80') no-repeat center center fixed; background-size: cover; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 20px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); animation: slideUp 0.5s ease-out; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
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
            <i class="fa-solid fa-unlock-keyhole text-warning fs-1 mb-2"></i>
            <h2>New Password</h2>
        </div>
        
        <?php if($reset_error): ?>
            <div class="alert alert-danger" style="border-radius: 12px;"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($reset_error) ?></div>
        <?php endif; ?>
        <?php if($reset_success): ?>
            <div class="alert alert-success" style="border-radius: 12px;"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($reset_success) ?></div>
        <?php endif; ?>

        <?php if($token_valid): ?>
            <form method="POST" action="reset_password.php?token=<?= htmlspecialchars($token) ?>">
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">New Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-lock text-secondary"></i></span>
                        <input type="password" name="new_password" class="form-control border-start-0" required placeholder="••••••••">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-lock text-secondary"></i></span>
                        <input type="password" name="confirm_password" class="form-control border-start-0" required placeholder="••••••••">
                    </div>
                </div>
                <button type="submit" name="reset_password" class="btn btn-primary text-white">Save Password <i class="fa-solid fa-floppy-disk"></i></button>
            </form>
        <?php else: ?>
            <div class="text-center">
                <a href="forgot_password.php" class="btn btn-outline-secondary w-100" style="border-radius: 12px; font-weight: 600;">Request New Link</a>
            </div>
        <?php endif; ?>
        
        <div class="links">
            <p class="mb-1 text-secondary">Ready to login? <a href="login.php">Back to Login</a></p>
        </div>
    </div>
</body>
</html>
