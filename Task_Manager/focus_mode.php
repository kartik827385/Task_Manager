<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id=? AND status='pending' ORDER BY priority DESC, due_date ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$username = 'User';
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
if ($user_stmt) {
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    if ($user_row = $user_result->fetch_assoc()) {
        $username = $user_row['name'] ?? $user_row['username'] ?? 'User';
    }
    $user_stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Focus Mode - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2073&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .focus-container {
            background: rgba(10, 10, 10, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 40px;
            width: 90%;
            max-width: 900px;
            height: 85vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .focus-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .timer-display {
            font-size: 32px;
            font-weight: 800;
            background: rgba(255,140,0,0.2);
            padding: 10px 20px;
            border-radius: 12px;
            color: #ff8c00;
            border: 2px solid #ff8c00;
        }
        .btn-control {
            background: rgba(255,255,255,0.1);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            margin-right: 10px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-control:hover { background: rgba(255,255,255,0.2); color: white; transform: translateY(-2px); }
        .btn-exit { background: rgba(255, 71, 87, 0.2); color: #ff4757; border: 1px solid #ff4757; }
        .btn-exit:hover { background: #ff4757; color: white; }
        .task-list-focus {
            flex: 1;
            overflow-y: auto;
            padding-right: 10px;
        }
        .task-list-focus::-webkit-scrollbar { width: 8px; }
        .task-list-focus::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }
        .focus-task-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
        }
        .focus-task-card:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .task-checkbox-f {
            width: 32px; height: 32px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.5);
            cursor: pointer;
        }
        .task-checkbox-f:hover { border-color: #1dd1a1; background: rgba(29, 209, 161, 0.2); }
        .task-data { flex: 1; }
        .task-data h4 { margin: 0 0 5px 0; font-size: 18px; font-weight: 600; }
        .task-data p { margin: 0; font-size: 13px; color: rgba(255,255,255,0.6); }
        .text-glow { text-shadow: 0 0 10px rgba(255,255,255,0.5); }
    </style>
</head>
<body>

<div class="focus-container">
    <div class="focus-header">
        <div>
            <h2 class="m-0 text-glow">Focus Mode</h2>
            <p class="m-0 text-white-50">Hello, <?= htmlspecialchars($username) ?>. Let's get things done.</p>
        </div>
        <div class="d-flex align-items-center">
            <div class="timer-display" id="timer">25:00</div>
            <div class="ms-3">
                <button class="btn-control" id="startBtn"><i class="fa-solid fa-play"></i></button>
                <button class="btn-control" id="resetBtn"><i class="fa-solid fa-rotate-right"></i></button>
                <a href="dashboard.php" class="btn-control btn-exit"><i class="fa-solid fa-person-walking-arrow-right"></i> Exit</a>
            </div>
        </div>
    </div>

    <div class="task-list-focus">
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="focus-task-card">
                    <div class="task-checkbox-f" onclick="completeTask(<?= $row['id'] ?>, this)" title="Complete Task"></div>
                    <div class="task-data">
                        <h4><?= htmlspecialchars($row['title']) ?></h4>
                        <p><i class="fa-solid fa-clock"></i> Due: <?= date('M d, Y', strtotime($row['due_date'])) ?> | Priority: <?= htmlspecialchars($row['priority']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center mt-5 pt-5">
                <i class="fa-solid fa-glass-cheers fs-1 text-white-50 mb-3"></i>
                <h3>All caught up!</h3>
                <p class="text-white-50">No pending tasks found. Enjoy your free time!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    let timeLeft = 25 * 60;
    let timerId = null;
    let isRunning = false;

    const timerDisplay = document.getElementById('timer');
    const startBtn = document.getElementById('startBtn');
    const resetBtn = document.getElementById('resetBtn');

    function updateDisplay() {
        const m = Math.floor(timeLeft / 60);
        const s = timeLeft % 60;
        timerDisplay.textContent = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
    }

    startBtn.addEventListener('click', () => {
        if(isRunning) {
            clearInterval(timerId);
            startBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
            isRunning = false;
        } else {
            timerId = setInterval(() => {
                if(timeLeft > 0) {
                    timeLeft--;
                    updateDisplay();
                } else {
                    clearInterval(timerId);
                    alert("Focus session complete! Take a break.");
                    startBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
                    isRunning = false;
                }
            }, 1000);
            startBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
            isRunning = true;
        }
    });

    resetBtn.addEventListener('click', () => {
        clearInterval(timerId);
        timeLeft = 25 * 60;
        updateDisplay();
        startBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
        isRunning = false;
    });

    function completeTask(taskId, element) {
        if(confirm("Mark this task as completed?")) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'toggle_task.php';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'task_id';
            input.value = taskId;

            const redirect = document.createElement('input');
            redirect.type = 'hidden';
            redirect.name = 'redirect';
            redirect.value = 'focus_mode.php';

            form.appendChild(input);
            form.appendChild(redirect);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>

<footer style="position: absolute; bottom: 0; width: 100%; padding: 20px 0; background: rgba(10, 10, 10, 0.4); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-top: 1px solid rgba(255, 255, 255, 0.1); text-align: center; color: white;">
    <div class="container">
        <p style="margin: 0; font-size: 14px; opacity: 0.6;">
            Developed by Kartikey Awasthi
        </p>
    </div>
</footer>

</body>
</html>
