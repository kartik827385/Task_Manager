<?php
session_start();
include 'includes/config.php';

// Check session BEFORE including header
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'header.php';

$user_id = $_SESSION['user_id'];

// Get user's name gracefully
$user_name = 'User';
$stmt_user = $conn->prepare("SELECT * FROM users WHERE id=?");
if ($stmt_user) {
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $user_result = $stmt_user->get_result();
    if ($user_data = $user_result->fetch_assoc()) {
        $full_name = isset($user_data['name']) ? $user_data['name'] : (isset($user_data['username']) ? $user_data['username'] : 'User');
        $user_name = explode(' ', trim($full_name))[0];
    }
    $stmt_user->close();
}

// Get tasks
$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id=? ORDER BY priority DESC, due_date ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Get statistics
$total_tasks = $result->num_rows;

$pending_count = 0;
$completed_count = 0;
$high_priority_count = 0;
$overdue_count = 0;
$today = date('Y-m-d');

// Adaptive Rebalancing logic
$today_tasks_count = 0;
$rebalance_candidates = [];
$overdue_tasks_list = [];

if ($total_tasks > 0) {
    while($row = $result->fetch_assoc()) {
        if($row['status'] === 'pending') {
            $pending_count++;
            
            // Check overdue
            if (!empty($row['due_date']) && $row['due_date'] < $today) {
                $overdue_count++;
                $overdue_tasks_list[] = $row;
            }
            
            // Rebalancing: Count tasks due today or previously overdue
            if (!empty($row['due_date']) && $row['due_date'] <= $today) {
                $today_tasks_count++;
                if (strtolower($row['priority']) === 'low') {
                    array_unshift($rebalance_candidates, $row['id']); // Prioritize moving Low priority tasks first
                } elseif (strtolower($row['priority']) === 'medium') {
                    array_push($rebalance_candidates, $row['id']);
                }
            }
        }
        if($row['status'] === 'completed') $completed_count++;
        if($row['priority'] === 'High') $high_priority_count++;
    }
    // Rewind the result set after calculating stats so HTML can use it
    $result->data_seek(0);
}

// Threshold -> if more than 3 tasks are due today, suggest moving low/med priority to tomorrow
$show_rebalance_alert = false;
$tasks_to_rebalance = 0;
if ($today_tasks_count > 3 && count($rebalance_candidates) > 0) {
    $show_rebalance_alert = true;
    // Suggest keeping at most 3 tasks from the pending list if possible or just suggest moving all low/medium priority tasks
    // If today is overloaded, shift as many low/med priority tasks to make it closer to 3 total.
    $target_today_limit = 3;
    $overflow = $today_tasks_count - $target_today_limit;
    
    // We can move up to the available candidates, min of overflow or all candidates
    $tasks_to_rebalance = min($overflow, count($rebalance_candidates));
    
    // Slice only the amount we need to shift
    $rebalance_candidates = array_slice($rebalance_candidates, 0, $tasks_to_rebalance);
}
?>

<style>
    .dashboard-container {
        padding: 30px 0;
    }

    .dashboard-welcome {
        text-align: center;
        margin-bottom: 40px;
        animation: slideDown 0.6s ease-out;
    }

    .dashboard-welcome h2 {
        font-size: 36px;
        font-weight: 800;
        margin: 0 0 10px 0;
        color: #ffffff;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    .dashboard-welcome p {
        font-size: 16px;
        margin: 0;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 300;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 22px 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        animation: slideUp 0.6s ease-out backwards;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .stat-icon {
        font-size: 28px;
        margin-bottom: 12px;
        height: 50px;
        width: 50px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    
    .c-total { background: rgba(52, 152, 219, 0.1); color: #3498db; }
    .c-pending { background: rgba(241, 196, 15, 0.1); color: #f1c40f; }
    .c-done { background: rgba(46, 204, 113, 0.1); color: #2ecc71; }
    .c-progress { background: rgba(155, 89, 182, 0.1); color: #9b59b6; }
    .c-warning { background: rgba(231, 76, 60, 0.1); color: #e74c3c; }

    .stat-number {
        font-size: 28px;
        font-weight: 800;
        color: #2d3142;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 12px;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 4px;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 15px 25px;
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,0.2);
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }

    .dashboard-header h3 {
        margin: 0;
        font-weight: 800;
        color: #ffffff;
        font-size: 22px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .tasks-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 20px;
    }

    @media (max-width: 768px) {
        .tasks-list {
            grid-template-columns: 1fr;
        }
    }

    .task-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: flex-start;
        gap: 18px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        animation: slideUp 0.6s ease-out backwards;
        border-left: 6px solid #667eea;
        position: relative;
        overflow: hidden;
    }

    .task-card:hover {
        transform: translateY(-3px) scale(1.01);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .task-card.high-priority { border-left-color: #ff4757; }
    .task-card.medium-priority { border-left-color: #ffa502; }
    .task-card.low-priority { border-left-color: #2ed573; }

    .task-card.completed {
        border-left-color: #a4b0be;
        background: rgba(255, 255, 255, 0.8);
    }

    .task-card.completed::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255,255,255,0.4);
        pointer-events: none;
    }

    .task-checkbox {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 12px;
        border: 2px solid #ced4da;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        font-size: 20px;
        background: white;
        margin-top: 4px;
        color: transparent;
        z-index: 2;
    }

    .task-checkbox:hover {
        border-color: #ff8c00;
        background: rgba(255, 140, 0, 0.1);
    }

    .task-card.high-priority .task-checkbox { border-color: rgba(255, 71, 87, 0.5); }
    .task-card.medium-priority .task-checkbox { border-color: rgba(255, 165, 2, 0.5); }
    .task-card.low-priority .task-checkbox { border-color: rgba(46, 213, 115, 0.5); }

    .task-checkbox.checked {
        background: linear-gradient(135deg, #1dd1a1 0%, #10ac84 100%);
        border-color: transparent;
        color: white;
        animation: popIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes popIn {
        0% { transform: scale(0.8); }
        60% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .task-content {
        flex: 1;
        z-index: 2;
    }

    .task-title {
        font-size: 18px;
        font-weight: 700;
        color: #2f3542;
        margin: 0 0 6px 0;
        word-break: break-word;
        transition: color 0.3s ease;
    }

    .task-card.completed .task-title {
        text-decoration: line-through;
        color: #747d8c;
    }

    .task-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 13px;
    }

    .task-priority {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: white;
        letter-spacing: 0.5px;
    }

    .priority-high { background: linear-gradient(135deg, #ff4757 0%, #ff6b81 100%); box-shadow: 0 3px 8px rgba(255, 71, 87, 0.3); }
    .priority-medium { background: linear-gradient(135deg, #ffa502 0%, #eccc68 100%); box-shadow: 0 3px 8px rgba(255, 165, 2, 0.3); }
    .priority-low { background: linear-gradient(135deg, #2ed573 0%, #7bed9f 100%); box-shadow: 0 3px 8px rgba(46, 213, 115, 0.3); }

    .task-due-date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: #f1f2f6;
        color: #57606f;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .task-description {
        font-size: 14px;
        color: #57606f;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .task-actions {
        display: flex;
        gap: 8px;
        z-index: 2;
    }

    .btn-action {
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
    }

    .btn-edit {
        background: #f1f2f6;
        color: #3742fa;
    }
    .btn-edit:hover { background: #3742fa; color: white; }

    .btn-delete {
        background: #ffeaa7;
        color: #ff4757;
    }
    .btn-delete:hover { background: #ff4757; color: white; }

    .empty-state {
        text-align: center;
        padding: 60px 30px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 2px dashed rgba(255, 255, 255, 0.5);
        animation: fadeIn 0.6s ease-out;
    }

    .empty-state-icon {
        font-size: 60px;
        margin-bottom: 20px;
        color: #ff8c00;
        animation: float 3s ease-in-out infinite;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ff8c00 0%, #ff5252 100%);
        color: #ffffff;
        padding: 12px 28px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
        transition: all 0.3s ease;
        display: inline-block;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 140, 0, 0.5);
        color: white;
    }

    .action-btn {
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-focus {
        background: linear-gradient(135deg, #3742fa 0%, #5352ed 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(55, 66, 250, 0.3);
    }
    .btn-focus:hover { color: white; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(55, 66, 250, 0.4); }

    .btn-add {
        background: linear-gradient(135deg, #2ed573 0%, #1dd1a1 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(46, 213, 115, 0.3);
    }
    .btn-add:hover { color: white; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(46, 213, 115, 0.4); }

</style>

<div class="dashboard-container">
    <div class="dashboard-welcome">
        <h2>Welcome Back, <?= htmlspecialchars($user_name) ?>! 
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
    <div class="container mb-4">
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: rgba(46, 213, 115, 0.2); backdrop-filter: blur(10px); border: 1px solid rgba(46, 213, 115, 0.5); color: #fff; border-radius: 15px;">
            <i class="fa-solid fa-check-circle me-2"></i> <?= htmlspecialchars($_SESSION['success_message']) ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php unset($_SESSION['success_message']); endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
    <div class="container mb-4">
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: rgba(255, 71, 87, 0.2); backdrop-filter: blur(10px); border: 1px solid rgba(255, 71, 87, 0.5); color: #fff; border-radius: 15px;">
            <i class="fa-solid fa-exclamation-circle me-2"></i> <?= htmlspecialchars($_SESSION['error_message']) ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php unset($_SESSION['error_message']); endif; ?>

    <?php if ($show_rebalance_alert && $tasks_to_rebalance > 0): ?>
    <div class="container mb-4">
        <div class="alert alert-warning alert-dismissible fade show" role="alert" style="background: rgba(255, 193, 7, 0.2); backdrop-filter: blur(10px); border: 1px solid rgba(255, 193, 7, 0.5); color: #fff; border-radius: 15px;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="alert-heading fw-bold mb-1"><i class="fa-solid fa-scale-balanced me-2"></i> Adaptive Task Rebalancing</h5>
                    <p class="mb-0">Today is overloaded (<?= $today_tasks_count ?> tasks). Move <?= $tasks_to_rebalance ?> lower priority task(s) to tomorrow?</p>
                </div>
                <form action="rebalance_tasks.php" method="POST" class="m-0">
                    <input type="hidden" name="task_ids" value="<?= htmlspecialchars(json_encode($rebalance_candidates)) ?>">
                    <button type="submit" class="btn btn-warning fw-bold px-4" style="border-radius: 10px;">
                        <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Rebalance
                    </button>
                </form>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>

    <div class="stats-container">
        <div class="stat-card" onclick="filterTasks('all')" style="cursor: pointer;" title="Show all tasks">
            <div class="stat-icon c-total"><i class="fa-solid fa-layer-group"></i></div>
            <div class="stat-number"><?= $total_tasks ?></div>
            <div class="stat-label">Total Tasks</div>
        </div>
        <div class="stat-card" onclick="filterTasks('pending')" style="cursor: pointer;" title="Show in-progress tasks">
            <div class="stat-icon c-pending"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-number"><?= $pending_count ?></div>
            <div class="stat-label">In Progress</div>
        </div>
        <div class="stat-card" onclick="filterTasks('completed')" style="cursor: pointer;" title="Show completed tasks">
            <div class="stat-icon c-done"><i class="fa-solid fa-check-double"></i></div>
            <div class="stat-number"><?= $completed_count ?></div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card" onclick="showProductivity()" style="cursor: pointer;" title="View daily productivity">
            <div class="stat-icon c-progress"><i class="fa-solid fa-fire-flame-curved"></i></div>
            <div class="stat-number"><?php echo $total_tasks > 0 ? round(($completed_count / $total_tasks) * 100) : 0 ?>%</div>
            <div class="stat-label">Productivity</div>
        </div>
        <div class="stat-card" onclick="filterTasks('needs-attention')" style="cursor: pointer;" title="Show overdue tasks">
            <div class="stat-icon c-warning"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div class="stat-number"><?= $overdue_count ?></div>
            <div class="stat-label">Needs Attention</div>
        </div>
    </div>

    <div class="dashboard-header">
        <h3 id="task-list-title"><i class="fa-solid fa-list-check"></i> Today's Tasks</h3>
        <div style="display: flex; gap: 12px;">
            <a href="focus_mode.php" class="action-btn btn-focus">
                <i class="fa-solid fa-bullseye"></i> Focus Mode
            </a>
            <a href="add_task.php" class="action-btn btn-add">
                <i class="fa-solid fa-plus"></i> Add
            </a>
        </div>
    </div>

    <!-- Target Output Area for Productivity View -->
    <div id="productivity-display" style="display:none; margin-bottom: 25px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 25px; border-radius: 16px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); border-left: 6px solid #9b59b6; animation: slideDown 0.4s ease-out;">
        <h4 style="color: #2d3142; font-weight: 700; margin-bottom: 15px; font-size: 20px;"><i class="fa-solid fa-chart-line"></i> Daily Productivity Insight</h4>
        <div id="productivity-message" style="font-size: 16px; color: #57606f; margin-bottom: 18px; line-height: 1.5;"></div>
        <div style="background-color: #f1f2f6; height: 26px; border-radius: 13px; overflow: hidden; box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);">
            <div id="productivity-bar" style="width: 0%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 13px; text-shadow: 0 1px 2px rgba(0,0,0,0.2); transition: width 1.2s cubic-bezier(0.34, 1.56, 0.64, 1); background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);">0%</div>
        </div>
    </div>

    <?php if(isset($result) && $result->num_rows > 0): ?>
        <div class="tasks-list" id="main-tasks-list">
            <?php 
            $delay = 0;
            while($row = $result->fetch_assoc()):
                $priority_class = strtolower($row['priority']) . '-priority';       
                $completed = $row['status'] === 'completed' ? 'completed' : '';     
                $checkbox_checked = $row['status'] === 'completed' ? 'checked' : '';
                $is_overdue = (!empty($row['due_date']) && $row['due_date'] < $today && $row['status'] === 'pending') ? 'true' : 'false';
                $delay += 0.1;
            ?>
            <div class="task-card <?= $priority_class ?> <?= $completed ?> task-item" data-status="<?= $row['status'] ?>" data-overdue="<?= $is_overdue ?>" style="animation-delay: <?= $delay ?>s">        
                <div class="task-checkbox <?= $checkbox_checked ?>"
                     onclick="toggleTask(<?= $row['id'] ?>, this)"
                     title="Mark as <?= $row['status'] === 'completed' ? 'pending' : 'complete' ?>">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="task-content">
                    <div class="task-title"><?= htmlspecialchars($row['title']) ?></div>
                    <div class="task-meta">
                        <span class="task-priority priority-<?= strtolower($row['priority']) ?>">
                            <?php 
                                if($row['priority'] == 'High') echo '<i class="fa-solid fa-arrow-up"></i> ';
                                if($row['priority'] == 'Medium') echo '<i class="fa-solid fa-equals"></i> ';
                                if($row['priority'] == 'Low') echo '<i class="fa-solid fa-arrow-down"></i> ';
                            ?>
                            <?= htmlspecialchars($row['priority']) ?>
                        </span>
                        <span class="task-due-date" <?= ($is_overdue === 'true') ? 'style="background: #ffeaa7; color: #d35400;"' : '' ?>>
                            <?php if($is_overdue === 'true'): ?>
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            <?php else: ?>
                                <i class="fa-regular fa-calendar"></i> 
                            <?php endif; ?>
                            <?= date('M d, Y', strtotime($row['due_date'])) ?>
                        </span>
                    </div>
                    <?php if(!empty($row['description'])): ?>
                        <div class="task-description"><?= htmlspecialchars(substr($row['description'], 0, 120)) ?><?= strlen($row['description']) > 120 ? '...' : '' ?></div>
                    <?php endif; ?>
                    
                    <!-- Progress Bar (Visible in In Progress View) -->
                    <?php if($row['status'] === 'pending'): ?>
                    <?php $random_progress = rand(25, 85); // Simulated progress ?>
                    <div class="task-progress-bar" style="display: none; margin: 15px 0;">
                        <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; color: #57606f; font-weight: 600;">
                            <span>Working Progress</span>
                            <span><?= $random_progress ?>%</span>
                        </div>
                        <div style="height: 8px; background: #e9ecef; border-radius: 4px; overflow: hidden;">
                            <div style="width: <?= $random_progress ?>%; height: 100%; background: linear-gradient(90deg, #f1c40f, #e67e22); border-radius: 4px; transition: width 1.5s ease-in-out;"></div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="task-actions">
                        <a href="edit_task.php?id=<?= $row['id'] ?>" class="btn-action btn-edit">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <a href="delete_task.php?id=<?= $row['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Delete this task forever?')">
                            <i class="fa-solid fa-trash-can"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <!-- Hidden empty state for when filters have 0 results -->
        <div class="empty-state" id="main-empty-state" style="display: none;">
            <div class="empty-state-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            <h4 class="text-dark-blue fw-bold">Nothing to see here!</h4>
            <p>Try changing your filter or adding new tasks.</p>
        </div>
    <?php else: ?>
        <div class="empty-state" id="main-empty-state">
            <div class="empty-state-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            <h4 class="text-dark-blue fw-bold">You're all caught up!</h4>
            <p>Your task list is empty. Go ahead and create your first task!</p>
            <a href="add_task.php" class="btn-primary" style="margin-top: 10px;">
                <i class="fa-solid fa-plus"></i> Create New Task
            </a>
        </div>
    <?php endif; ?>

</div>

<!-- Overdue Task Notifications -->
<?php if (isset($overdue_tasks_list) && count($overdue_tasks_list) > 0): ?>

<!-- Floating Bell Button -->
<div id="notification-bell" onclick="toggleOverdueToast()" style="position: fixed; bottom: 100px; right: 30px; z-index: 1070; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(255,71,87,0.3); border: 2px solid rgba(255,71,87,0.2); cursor: pointer; transition: all 0.3s ease;">
    <i class="fa-solid fa-bell text-danger animation-ring" style="font-size: 24px;"></i>
    <span class="badge bg-danger rounded-pill position-absolute" style="top: -5px; right: -5px; font-size: 12px; border: 2px solid white;"><?= count($overdue_tasks_list) ?></span>
</div>

<!-- Toast Container (Hidden until clicked) -->
<div class="toast-container position-fixed" style="bottom: 170px; right: 30px; z-index: 1060;">
    <div id="overdueToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="false" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-left: 6px solid #ff4757; border-radius: 12px; box-shadow: 0 15px 35px rgba(255,71,87,0.2);">
        <div class="toast-header" style="background: transparent; border-bottom: 1px solid rgba(0,0,0,0.05);">
            <i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>
            <strong class="me-auto text-danger" style="font-size: 15px;">Pending Action Required</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            You have <strong><?= count($overdue_tasks_list) ?></strong> overdue task(s)!
            <ul class="mt-2 mb-0" style="font-size: 13px; color: #2d3436; padding-left: 20px;">
                <?php foreach(array_slice($overdue_tasks_list, 0, 3) as $ot): ?>
                    <li><strong><?= htmlspecialchars($ot['title']) ?></strong> <span class="text-danger">(due <?= date('M d', strtotime($ot['due_date'])) ?>)</span></li>
                <?php endforeach; ?>
                <?php if(count($overdue_tasks_list) > 3): ?>
                    <li class="text-muted mt-1"><em>and <?= count($overdue_tasks_list) - 3 ?> more...</em></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<style>
    @keyframes alertRing {
        0% { transform: rotate(0); }
        10% { transform: rotate(25deg); }
        20% { transform: rotate(-20deg); }
        30% { transform: rotate(15deg); }
        40% { transform: rotate(-10deg); }
        50% { transform: rotate(5deg); }
        60% { transform: rotate(0); }
        100% { transform: rotate(0); }
    }
    .animation-ring {
        animation: alertRing 2s ease-in-out infinite;
        transform-origin: top center;
    }
    #notification-bell:hover {
        transform: scale(1.1);
        box-shadow: 0 10px 30px rgba(255,71,87,0.5) !important;
    }
</style>
<?php endif; ?>

<?php $stmt->close(); ?>

<script>
<?php if (isset($overdue_tasks_list) && count($overdue_tasks_list) > 0): ?>
let overdueToastInstance = null;

document.addEventListener("DOMContentLoaded", function() {
    const toastEl = document.getElementById('overdueToast');
    if (toastEl) {
        // Initialize it but don't show it yet
        overdueToastInstance = new bootstrap.Toast(toastEl, { autohide: false });
    }
});

function toggleOverdueToast() {
    if (overdueToastInstance) {
        const toastEl = document.getElementById('overdueToast');
        if (toastEl.classList.contains('show')) {
            overdueToastInstance.hide();
        } else {
            overdueToastInstance.show();
        }
    }
}
<?php endif; ?>

function filterTasks(status) {
    // Hide productivity view and restore list visibility
    const prodDisplay = document.getElementById('productivity-display');
    if (prodDisplay) prodDisplay.style.display = 'none';

    const taskList = document.getElementById('main-tasks-list');
    const emptyState = document.getElementById('main-empty-state');
    
    if (taskList) taskList.style.display = 'grid'; // restore standard grid layout

    const tasks = document.querySelectorAll('.task-item');
    const headerTitle = document.getElementById('task-list-title');
    
    // Update Header Title
    if (headerTitle) {
        if (status === 'all') headerTitle.innerHTML = '<i class="fa-solid fa-list-check"></i> All Tasks';
        if (status === 'pending') headerTitle.innerHTML = '<i class="fa-solid fa-clock"></i> In Progress Tasks';
        if (status === 'completed') headerTitle.innerHTML = '<i class="fa-solid fa-check-double"></i> Completed Tasks';
        if (status === 'needs-attention') headerTitle.innerHTML = '<i class="fa-solid fa-triangle-exclamation" style="color: #e74c3c;"></i> Needs Attention (Overdue)';
    }

    let visibleCount = 0;

    tasks.forEach(task => {
        const taskStatus = task.getAttribute('data-status');
        const isOverdue = task.getAttribute('data-overdue') === 'true';
        const progressBar = task.querySelector('.task-progress-bar');
        
        // Show/Hide progress bar in pending view
        if (progressBar) {
            progressBar.style.display = (status === 'pending' || (status === 'needs-attention' && taskStatus === 'pending')) ? 'block' : 'none';
        }

        // Show/Hide task based on filter
        let show = false;
        if (status === 'all') show = true;
        else if (status === 'needs-attention') show = isOverdue;
        else show = (taskStatus === status);

        if (show) {
            task.style.display = 'flex';
            visibleCount++;
        } else {
            task.style.display = 'none';
        }
    });

    // Optionally handle empty views (eg. clicking 'completed' when none are completed)
    if (emptyState) {
        if (visibleCount === 0 || !taskList) {
            if (taskList) taskList.style.display = 'none';
            emptyState.style.display = 'block';
            
            // Only update text if a task list actually exists (filtering context)
            if (taskList) {
                const h4 = emptyState.querySelector('h4');
                const p = emptyState.querySelector('p');
                if(h4) h4.innerText = "Nothing to see here!";
                if(p) p.innerText = "Try changing your filter or adding new tasks.";
            }
        } else {
            emptyState.style.display = 'none';
        }
    }
}

function showProductivity() {
    // Update header
    const headerTitle = document.getElementById('task-list-title');
    headerTitle.innerHTML = '<i class="fa-solid fa-chart-pie"></i> Productivity Overview';
    
    // Hide task list and empty states
    const taskList = document.getElementById('main-tasks-list');
    const emptyState = document.getElementById('main-empty-state');
    
    if (taskList) taskList.style.display = 'none';
    if (emptyState) emptyState.style.display = 'none';

    // Show productivity UI
    const prodDisplay = document.getElementById('productivity-display');
    prodDisplay.style.display = 'block';

    const total = <?= $total_tasks ?>;
    const completed = <?= $completed_count ?>;
    const productivity = total > 0 ? Math.round((completed / total) * 100) : 0;
    
    let message = '';
    if(productivity >= 80) message = 'Excellent work! You are highly productive today! 🚀';
    else if(productivity >= 50) message = 'Good progress! Keep it up! 💪';
    else if(productivity > 0) message = 'You have started, let\'s get more things done! 🏃';
    else message = 'Let\'s start your day by finishing some tasks! 🌱';

    document.getElementById('productivity-message').innerHTML = `
        <strong style="color: #2d3142; font-size: 18px;">${completed} out of ${total} tasks completed</strong><br>
        <span style="display: inline-block; margin-top: 6px;">${message}</span>
    `;

    // Reset bar to re-trigger animation
    const bar = document.getElementById('productivity-bar');
    bar.style.width = '0%';
    
    setTimeout(() => {
        bar.style.width = productivity + '%';
        bar.innerText = productivity + '%';
        
        // Color coding the bar
        if(productivity >= 80) bar.style.background = 'linear-gradient(135deg, #2ecc71 0%, #27ae60 100%)';
        else if(productivity >= 50) bar.style.background = 'linear-gradient(135deg, #3498db 0%, #2980b9 100%)';
        else if(productivity > 0) bar.style.background = 'linear-gradient(135deg, #f1c40f 0%, #f39c12 100%)';
        else bar.style.background = 'linear-gradient(135deg, #e74c3c 0%, #c0392b 100%)';
    }, 50);
}

function toggleTask(taskId, element) {
    // Check if it's already completing to prevent double click
    if (element.classList.contains('processing')) return;
    element.classList.add('processing');

    // Update UI immediately (Optimistic UI update)
    const isChecked = element.classList.contains('checked');
    element.classList.toggle('checked');
    
    // Add completed class to parent card
    const card = element.closest('.task-card');
    if (isChecked) {
        card.classList.remove('completed');
    } else {
        card.classList.add('completed');
    }

    // Create a form and submit it to update the database
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'toggle_task.php';
    form.style.display = 'none';

    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'task_id';
    input.value = taskId;

    // Send the current page so it redirects back here properly
    const redirect = document.createElement('input');
    redirect.type = 'hidden';
    redirect.name = 'redirect';
    redirect.value = 'dashboard.php';

    form.appendChild(input);
    form.appendChild(redirect);
    document.body.appendChild(form);
    form.submit();
}
</script>

<?php include 'footer.php'; ?>
