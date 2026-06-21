<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Task ID not found.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$task = $result->fetch_assoc();

if (!$task) {
    die("Task not found or unauthorized access.");
}

include 'header.php';

$form_error = "";
$form_success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? '';
    $due_date = $_POST['due_date'] ?? '';
    $status = $_POST['status'] ?? 'Pending';

    if (!empty($title) && !empty($description) && !empty($priority) && !empty($due_date)) {
        if (strtotime($due_date) < strtotime(date('Y-m-d'))) {
            $form_error = "Due date cannot be in the past.";
        } else {
            $update_stmt = $conn->prepare("UPDATE tasks SET title = ?, description = ?, priority = ?, due_date = ?, status = ? WHERE id = ? AND user_id = ?");
            $update_stmt->bind_param("sssssii", $title, $description, $priority, $due_date, $status, $id, $_SESSION['user_id']);

            if ($update_stmt->execute()) {
                $form_success = "Task updated successfully! Redirecting...";
                // refresh task data
                $task['title'] = $title;
                $task['description'] = $description;
                $task['priority'] = $priority;
                $task['due_date'] = $due_date;
                $task['status'] = $status;
                echo "<script>setTimeout(function() { window.location.href = 'dashboard.php'; }, 1500);</script>";
            } else {
                $form_error = "Error updating task.";
            }
            $update_stmt->close();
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
    border-color: #3742fa;
    box-shadow: 0 0 0 4px rgba(55,66,250,0.1);
    background: white;
}
.btn-primary {
    background: linear-gradient(135deg, #3742fa 0%, #5352ed 100%);
    border: none;
    border-radius: 12px;
    padding: 15px;
    font-weight: 700;
    width: 100%;
}
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(55,66,250,0.3); }
</style>

<div class="add-task-container">
    <h2><i class="fa-solid fa-pen-to-square" style="color: #3742fa;"></i> Edit Task</h2>
    
    <?php if($form_error): ?>
        <div class="alert alert-danger" style="border-radius: 12px;"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($form_error) ?></div>
    <?php endif; ?>
    <?php if($form_success): ?>
        <div class="alert alert-success" style="border-radius: 12px;"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($form_success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary">Task Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($task['title']) ?>" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($task['description']) ?></textarea>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Priority</label>
                <select name="priority" class="form-select" required>
                    <option value="High" <?= $task['priority'] == 'High' ? 'selected' : '' ?>>High 🔴</option>
                    <option value="Medium" <?= $task['priority'] == 'Medium' ? 'selected' : '' ?>>Medium 🟡</option>
                    <option value="Low" <?= $task['priority'] == 'Low' ? 'selected' : '' ?>>Low 🟢</option>
                </select>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <label class="form-label fw-bold text-secondary">Due Date</label>
                <input type="date" name="due_date" class="form-control" value="<?= htmlspecialchars($task['due_date']) ?>" required>
            </div>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary">Status</label>
            <select name="status" class="form-select" required>
                <option value="Pending" <?= $task['status'] == 'Pending' ? 'selected' : '' ?>>Pending ⏳</option>
                <option value="Completed" <?= $task['status'] == 'Completed' ? 'selected' : '' ?>>Completed ✅</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary text-white"><i class="fa-solid fa-floppy-disk"></i> Update Task</button>
        <div class="text-center mt-3">
            <a href="dashboard.php" class="text-secondary text-decoration-none"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
