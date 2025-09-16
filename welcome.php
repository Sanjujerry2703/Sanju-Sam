<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // redirect if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 350px;
            animation: fadeIn 1s ease-in-out;
        }
        h2 {
            margin-bottom: 1.5rem;
            color: #185a9d;
        }
        a {
            display: block;
            margin: 0.8rem 0;
            padding: 0.8rem;
            text-decoration: none;
            font-weight: 600;
            border-radius: 10px;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            color: #fff;
            transition: transform 0.2s ease, background 0.3s ease;
        }
        a:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, #185a9d, #43cea2);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>👋 Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>

        <a href="add_task_form.php">➕ Add Task</a>
        <a href="view_tasks.php">📋 View Tasks</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</body>
</html>
