<?php
session_start();
require 'database.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$messageType = ""; // success or error

if (isset($_GET['id'])) {
    $task_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Delete only if the task belongs to the logged-in user
    $sql = "DELETE FROM tasks WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $task_id, $user_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $message = "✅ Task deleted successfully!";
        $messageType = "success";
    } else {
        $message = "❌ You are not allowed to delete this task.";
        $messageType = "error";
    }
} else {
    $message = "⚠ No task ID provided!";
    $messageType = "error";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Task</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .message-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .success {
            color: #2ecc71;
            font-size: 18px;
            font-weight: bold;
        }
        .error {
            color: #e74c3c;
            font-size: 18px;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            background: #3498db;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }
        a:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <p class="<?= $messageType; ?>"><?= htmlspecialchars($message); ?></p>
        <a href="view_tasks.php">⬅ Back to Tasks</a>
    </div>
</body>
</html>
