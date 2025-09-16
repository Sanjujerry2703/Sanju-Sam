<?php
session_start();
require 'database.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch only logged-in user's tasks
$sql = "SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>






<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }
        h2 {
            color: #fff;
            margin: 30px 0 20px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }
        table {
            width: 85%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        th, td {
            padding: 14px;
            text-align: center;
        }
        th {
            background: #6a11cb;
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #f1f7ff;
        }
        a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }
        .delete-btn {
            background: #ff6b6b;
            color: white;
        }
        .delete-btn:hover {
            background: #e84141;
        }
        .edit-btn {
            background: #4dabf7;
            color: white;
        }
        .edit-btn:hover {
            background: #228be6;
        }
        .back-btn {
            display: inline-block;
            background: #2ecc71;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 30px;
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #27ae60;
        }
        .message {
            color: #2ecc71;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <h2>📋 My Task List</h2>

    <!-- Show success/error messages -->
    <?php if (isset($_GET['message'])): ?>
        <p class="message"><?php echo htmlspecialchars($_GET['message']); ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th colspan="2">Action</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td>
                        <a class="delete-btn" 
                           href="delete_task.php?id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this task?');">
                           Delete
                        </a>
                    </td>
                    <td>
                        <a class="edit-btn" href="edit_task.php?id=<?php echo $row['id']; ?>">Edit</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No tasks found.</td></tr>
        <?php endif; ?>
    </table>

    <a class="back-btn" href="welcome.php">⬅ Back to Home</a>
</body>
</html>
