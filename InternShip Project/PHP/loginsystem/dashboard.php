<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <style>
        /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Body Background */
body {
    height: 100vh;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Dashboard Container */
.dashboard-container {
    background: #ffffff;
    padding: 50px 40px;
    width: 420px;
    text-align: center;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
}

/* Heading */
.dashboard-container h2 {
    color: #333;
    margin-bottom: 15px;
    font-weight: 600;
}

/* Paragraph */
.dashboard-container p {
    color: #666;
    margin-bottom: 30px;
    font-size: 15px;
}

/* Logout Button */
.dashboard-container a {
    display: inline-block;
    padding: 12px 25px;
    background: #e74a3b;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s ease;
}

.dashboard-container a:hover {
    background: #c0392b;
    transform: translateY(-2px);
}
    </style>
<div class="dashboard-container">
<h2>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h2>

<p>You are successfully login in.</p>

<a href="logout.php">Logout</a>
</div>
</body>
</html>