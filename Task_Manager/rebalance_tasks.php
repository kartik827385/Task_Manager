<?php
session_start();
include 'includes/config.php';

// Check session
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_ids'])) {
    $task_ids_json = $_POST['task_ids'];
    $task_ids = json_decode($task_ids_json, true);

    if (is_array($task_ids) && count($task_ids) > 0) {
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        
        $success_count = 0;
        $stmt = $conn->prepare("UPDATE tasks SET due_date = ? WHERE user_id = ? AND id = ?");
        
        if ($stmt) {
            foreach ($task_ids as $tid) {
                // Ensure $tid is an integer
                $tid_int = intval($tid);
                $stmt->bind_param("sii", $tomorrow, $user_id, $tid_int);
                if ($stmt->execute() && $stmt->affected_rows > 0) {
                    $success_count++;
                }
            }
            $stmt->close();
        }
        
        if ($success_count > 0) {
            $_SESSION['success_message'] = "Successfully moved $success_count low-priority task(s) to tomorrow.";
        } else {
            $_SESSION['error_message'] = "Could not rebalance tasks or no tasks needed to be moved.";
        }
    }
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit();
?>
