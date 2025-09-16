<?php
session_start();
require 'database.php';

// Clear session
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .logout-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        h2 {
            color: #e74c3c;
            margin-bottom: 15px;
        }
        p {
            font-size: 16px;
            color: #555;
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
    <!-- Auto-redirect after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=login.php" />
</head>
<body>
    <div class="logout-box">
        <h2>🚪 Logged Out</h2>
        <p>You have been successfully logged out.</p>
        <p>Redirecting to login page in 3 seconds...</p>
        <a href="login.php">Go to Login Now</a>
    </div>
</body>
</html>
