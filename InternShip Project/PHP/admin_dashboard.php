<?php
require 'loginsystem/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}


?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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

/* Body Styling */
body {
    height: 100vh;
    background: linear-gradient(135deg, #1e293b, #334155);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Dashboard Card */
.dashboard {
    background: #ffffff;
    padding: 50px;
    width: 450px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

/* Heading */
.dashboard h2 {
    margin-bottom: 35px;
    color: #1e293b;
    font-weight: 600;
}

/* Links Container */
.links {
    display: flex;
    justify-content: center;
    gap: 20px;
}

/* Button Style */
.btn {
    padding: 12px 20px;
    text-decoration: none;
    background-color: #2563eb;
    color: #ffffff;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s ease;
}

/* Hover Effect */
.btn:hover {
    background-color: #1d4ed8;
}

/* Logout Button Special Style */
.logout {
    background-color: #ef4444;
}

.logout:hover {
    background-color: #dc2626;
}

/* Responsive */
@media (max-width: 500px) {
    .dashboard {
        width: 90%;
        padding: 30px;
    }

    .links {
        flex-direction: column;
    }
}
    </style>
<div class="dashboard">
<h2>Welcome Admin: <?php echo $_SESSION['admin_username']; ?> 👑</h2>
<div class="links">
<a href="manage_users.php" class="btn">Manage Users</a> 
<a href="admin_logout.php" class="btn logout">Logout</a>
</div>
</div>
</body>
</html>