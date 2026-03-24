<?php
require 'loginsystem/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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

/* Page Background */
body {
    background: #f4f6f9;
    padding: 40px;
}

/* Container */
.container {
    max-width: 1000px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

/* Heading */
.container h2 {
    margin-bottom: 20px;
    color: #1f2937;
}

/* Back Button */
.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    text-decoration: none;
    background-color: #6b7280;
    color: #ffffff;
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 14px;
    transition: 0.3s ease;
}

.back-btn:hover {
    background-color: #4b5563;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
}

/* Table Header */
table th {
    background-color: #1f2937;
    color: #ffffff;
    padding: 12px;
    text-align: left;
    font-size: 14px;
}

/* Table Rows */
table td {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
    color: #374151;
}

/* Zebra Striping */
table tr:nth-child(even) {
    background-color: #f9fafb;
}

/* Hover Effect */
table tr:hover {
    background-color: #eef2ff;
}

/* Action Buttons */
.action-btn {
    padding: 6px 12px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
    margin-right: 5px;
    transition: 0.3s ease;
}

/* Edit Button */
.edit {
    background-color: #2563eb;
    color: white;
}

.edit:hover {
    background-color: #1d4ed8;
}

/* Delete Button */
.delete {
    background-color: #ef4444;
    color: white;
}

.delete:hover {
    background-color: #dc2626;
}

/* Responsive Table */
@media (max-width: 768px) {
    table thead {
        display: none;
    }

    table, table tbody, table tr, table td {
        display: block;
        width: 100%;
    }

    table tr {
        margin-bottom: 15px;
        background: #fff;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }

    table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 50%;
        text-align: left;
        font-weight: bold;
        color: #1f2937;
    }
}
    </style>
<div>
<h2>User List</h2>

<a href="admin_dashboard.php" class="back-btn">Back</a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php foreach($users as $user): ?>
<tr>
    <td><?= $user['id']; ?></td>
    <td><?= $user['username']; ?></td>
    <td><?= $user['email']; ?></td>
    <td>
        <a href="delete_user.php?id=<?= $user['id']; ?>" 
           onclick="return confirm('Delete this user?')">
           Delete
        </a>
    </td>
    
</tr>
<?php endforeach; ?>

</table>

</body>
</html>