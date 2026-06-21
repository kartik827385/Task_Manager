<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'header.php';
$user_id = $_SESSION['user_id'];
$form_error = "";
$form_success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? '';
    $due_date = $_POST['due_date'] ?? '';

    if (!empty($title) && !empty($description) && !empty($priority) && !empty($due_date)) {
        if (strtotime($due_date) < strtotime(date('Y-m-d'))) {
            $form_error = "Due date cannot be in the past.";
        } else {
            $stmt = $conn->prepare("INSERT INTO tasks (title, description, priority, due_date, user_id, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param("ssssi", $title, $description, $priority, $due_date, $user_id);
            if ($stmt->execute()) {
                $form_success = "Task added successfully! Redirecting...";
                echo "<script>setTimeout(function() { window.location.href = 'dashboard.php'; }, 1500);</script>";
            } else {
                $form_error = "Error adding task. Please try again.";
            }
            $stmt->close();
        }
    } else {
        $form_error = "All fields are required.";
    }
}
?>

<style>
.add-task-container {
    max-width: 600px;
    margin: 40px auto;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    animation: slideUp 0.5s ease-out;
}
.add-task-container h2 {
    font-weight: 800;
    color: #2d3436;
    margin-bottom: 30px;
    text-align: center;
}
.form-control, .form-select {
    border-radius: 12px;
    padding: 12px 20px;
    border: 2px solid #edf2f7;
    background: #f8fafc;
    transition: all 0.3s;
}
.form-control:focus, .form-select:focus {
    border-color: #ff8c00;
    box-shadow: 0 0 0 4px rgba(255,140,0,0.1);
    background: white;
}
.btn-primary {
    background: linear-gradient(135deg, #ff8c00 0%, #ff5252 100%);
    border: none;
    border-radius: 12px;
    padding: 15px;
    font-weight: 700;
    width: 100%;
}
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(255,140,0,0.3); }
</style>

<div class="add-task-container">
    <h2><i class="fa-solid fa-plus-circle text-warning"></i> Add New Task</h2>
    
    <?php if($form_error): ?>
        <div class="alert alert-danger" style="border-radius: 12px;"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($form_error) ?></div>
    <?php endif; ?>
    <?php if($form_success): ?>
        <div class="alert alert-success" style="border-radius: 12px;"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($form_success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary">Task Title</label>
            <input type="text" name="title" class="form-control" placeholder="E.g. Finish Project Report" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Task details here..." required></textarea>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Priority</label>
                <select name="priority" class="form-select" required>
                    <option value="" disabled selected>Select Priority</option>
                    <option value="High">High 🔴</option>
                    <option value="Medium">Medium 🟡</option>
                    <option value="Low">Low 🟢</option>
                </select>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <label class="form-label fw-bold text-secondary">Due Date</label>
                <input type="date" name="due_date" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary text-white"><i class="fa-solid fa-paper-plane"></i> Save Task</button>
        <div class="text-center mt-3">
            <a href="dashboard.php" class="text-secondary text-decoration-none"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
