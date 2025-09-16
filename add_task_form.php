<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // redirect if not logged in
    exit();
}

require 'database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $user_id     = $_SESSION['user_id'];

    $sql = "INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $title, $description);

    if ($stmt->execute()) {
        $message = "✅ Task added successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Task</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #36d1dc, #5b86e5);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 20px;
            width: 400px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            margin-bottom: 1rem;
            color: #5b86e5;
        }
        label {
            display: block;
            text-align: left;
            margin: 0.5rem 0 0.2rem;
            font-weight: 600;
        }
        input, textarea {
            width: 100%;
            padding: 0.7rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            transition: 0.3s;
        }
        input:focus, textarea:focus {
            border-color: #5b86e5;
            box-shadow: 0 0 6px rgba(91, 134, 229, 0.4);
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #5b86e5, #36d1dc);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        button:hover {
            transform: scale(1.05);
        }
        .message {
            margin-bottom: 1rem;
            font-weight: 600;
            color: green;
        }
        a {
            display: inline-block;
            margin-top: 1rem;
            text-decoration: none;
            font-weight: 600;
            color: #5b86e5;
        }
        a:hover {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📝 Add a New Task</h2>

        <?php if (!empty($message)) { ?>
            <div class="message"><?= $message ?></div>
        <?php } ?>

        <form method="POST" action="">
            <label for="title">Title</label>
            <input type="text" name="title" required>

            <label for="description">Description</label>
            <textarea name="description" rows="4" required></textarea>

            <button type="submit">Add Task 🚀</button>
        </form>

        <a href="view_tasks.php">📋 View Tasks</a>
        <br>
        <a href="welcome.php">Back To Home</a>
    </div>
</body>
</html>
