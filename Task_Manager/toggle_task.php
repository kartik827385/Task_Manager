<?php
session_start();
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id']) && isset($_SESSION['user_id'])) {
    $task_id = intval($_POST['task_id']);
    $user_id = $_SESSION['user_id'];
    
    // Get current status
    $stmt = $conn->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $task_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $new_status = ($row['status'] === 'pending') ? 'completed' : 'pending';
            
            // Update status
            $update_stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
            if ($update_stmt) {
                $update_stmt->bind_param("sii", $new_status, $task_id, $user_id);
                $update_stmt->execute();
                $update_stmt->close();
            }
        }
        $stmt->close();
    }
}

$conn->close();

$redirect = isset($_POST['redirect']) && $_POST['redirect'] === 'focus_mode.php' ? 'focus_mode.php' : 'dashboard.php';
header("Location: " . $redirect);
exit();
?>
