<?php
/**
 * Custom Automated Test Suite for Task Manager
 * Simulates Unit, Integration, and System Workflows
 */
session_start();
include 'includes/config.php';

// Terminal color codes
$green = "\033[32m";
$red = "\033[31m";
$yellow = "\033[33m";
$reset = "\033[0m";

echo "Starting Task Manager Automated Test Suite...\n\n";

$tests_passed = 0;
$tests_failed = 0;

function assertTest($condition, $message) {
    global $tests_passed, $tests_failed, $green, $red, $reset;
    if ($condition) {
        echo $green . "[PASS] " . $reset . $message . "\n";
        $tests_passed++;
    } else {
        echo $red . "[FAIL] " . $reset . $message . "\n";
        $tests_failed++;
    }
}

// ==========================================
// 1. UNIT & INTEGRATION: Database Connection
// ==========================================
assertTest($conn instanceof mysqli && !$conn->connect_error, "Database Connection successfully established.");

// ==========================================
// 2. INTEGRATION: User Registration & Flow
// ==========================================
$test_email = "testrunner_" . time() . "@example.com";
$test_pass = "TestPass123!";
$hashed_pass = password_hash($test_pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES ('TestUser', ?, ?)");
$stmt->bind_param("ss", $test_email, $hashed_pass);
$registration_success = $stmt->execute();
assertTest($registration_success, "User Registration (Integration) - Successfully inserted simulated user.");

$test_user_id = $stmt->insert_id;
$stmt->close();

// ==========================================
// 3. INTEGRATION: User Authentication (Login)
// ==========================================
$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $test_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$login_success = ($user && password_verify($test_pass, $user['password']));
assertTest($login_success, "User Authentication (Integration) - System validated hashed password perfectly.");
$stmt->close();

// ==========================================
// 4. SYSTEM TEST: Task Management Lifecycle
// ==========================================
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

// a. Create Task
$stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, priority, due_date, status) VALUES (?, 'System Test Task', 'Checking flows', 'High', ?, 'pending')");
$stmt->bind_param("is", $test_user_id, $today);
$task_created = $stmt->execute();
$test_task_id = $stmt->insert_id;
assertTest($task_created, "Task Creation (System) - Added new task for test user.");
$stmt->close();

// b. Toggle Task to Completed
$stmt = $conn->prepare("UPDATE tasks SET status = 'completed' WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $test_task_id, $test_user_id);
$stmt->execute();
assertTest($stmt->affected_rows > 0, "Task Update (System) - Status successfully toggled to 'completed'.");
$stmt->close();

// c. Dashboard Analytics Retrieval (System State)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM tasks WHERE user_id = ? AND status = 'completed'");
$stmt->bind_param("i", $test_user_id);
$stmt->execute();
$res = $stmt->get_result();
$stat = $res->fetch_assoc();
assertTest($stat['total'] == 1, "Dashboard Analytics (System) - Correctly counts completed tasks.");
$stmt->close();

// ==========================================
// 5. TEARDOWN: Clean up test data
// ==========================================
$conn->query("DELETE FROM tasks WHERE user_id = $test_user_id");
$conn->query("DELETE FROM users WHERE id = $test_user_id");

// Verify cleanup
$cleanup_check = $conn->query("SELECT * FROM users WHERE id = $test_user_id")->num_rows;
assertTest($cleanup_check === 0, "Environment Teardown - Successfully removed test user and related mock data.");

echo "\n==========================================\n";
echo "TEST RUN SUMMARY:\n";
echo $green . "Passed: $tests_passed\n" . $reset;
if ($tests_failed > 0) {
    echo $red . "Failed: $tests_failed\n" . $reset;
}
echo "==========================================\n";

?>