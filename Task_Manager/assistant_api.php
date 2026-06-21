<?php
session_start();
include 'includes/config.php';

header('Content-Type: application/json');

// 🔑 PUT YOUR GEMINI API KEY HERE;

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

// Get user message
$user_message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (empty($user_message)) {
    echo json_encode(['error' => 'Message is required']);
    exit;
}

// ==============================
// GET USER TASK DATA
// ==============================
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$task_count = 0;
$pending_tasks = 0;

if ($user_id) {

    // Total tasks
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tasks WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task_count = $result->fetch_assoc()['count'];

    // Pending tasks
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tasks WHERE user_id = ? AND status = 'pending'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pending_tasks = $result->fetch_assoc()['count'];

    $stmt->close();
}

// ==============================
// GENERATE RESPONSE
// ==============================
$response = generateBotResponse($user_message, $task_count, $pending_tasks, $GEMINI_API_KEY);

echo json_encode(['response' => $response]);

$conn->close();
exit;


// ==============================
// HYBRID CHATBOT FUNCTION
// ==============================
function generateBotResponse($message, $task_count, $pending_tasks, $api_key) {

    $msg = strtolower(trim($message));

    // ==========================
    // RULE-BASED RESPONSES
    // ==========================

    // Greeting
    if (preg_match('/^(hi|hello|hey)/i', $msg)) {
        return "Hello! 👋 I'm your Task Manager Assistant. How can I help you?";
    }

    // Task count
    if (preg_match('/how many tasks|task count/i', $msg)) {
        return "You have $task_count total tasks, with $pending_tasks pending.";
    }

    // Create task
    if (preg_match('/create|add|new task/i', $msg)) {
        return "To create a task → Go to Dashboard → Click 'Add Task'.";
    }

    // Delete task
    if (preg_match('/delete|remove task/i', $msg)) {
        return "To delete a task → Open task → Click Delete → Confirm.";
    }

    // Complete task
    if (preg_match('/complete|done|finish task/i', $msg)) {
        return "Open the task and change status to Completed.";
    }

    // Help/features
    if (preg_match('/help|what can you do/i', $msg)) {
        return "I can help with task management, productivity tips, and general questions. Try asking anything!";
    }

    // ==========================
    // AI FALLBACK (GEMINI)
    // ==========================

    return getGeminiResponse($message, $task_count, $pending_tasks, $api_key);
}


// ==============================
// GEMINI API FUNCTION
// ==============================
function getGeminiResponse($message, $task_count, $pending_tasks, $api_key) {

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $api_key;

    // Context-aware prompt
    $prompt = "You are a helpful Task Manager Assistant.
User currently has $task_count tasks and $pending_tasks pending.
Give clear, helpful, and short responses.

User: " . $message;

    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ];

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        return "⚠️ Error connecting to AI service.";
    }

    curl_close($ch);

    $result = json_decode($response, true);

    // Extract response safely
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        return $result['candidates'][0]['content']['parts'][0]['text'];
    } elseif (isset($result['error'])) {
        return "⚠️ API Error: " . $result['error']['message'];
    } else {
        // For debugging - show what we got
        return "⚠️ Unable to parse AI response. Please check API key.";
    }
}
?>