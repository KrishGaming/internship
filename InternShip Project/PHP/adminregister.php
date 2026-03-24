<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ===============================
   DATABASE CONNECTION
================================= */
$host = "localhost";
$dbname = "login system";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
       $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed.");
}

/* ===============================
   ADMIN REGISTRATION LOGIC
================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "All fields are required!";
    } else {

        // Check if admin already exists
        $check = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
        $check->execute([$username]);

        if ($check->rowCount() > 0) {
            $error = "Admin username already exists!";
        } else {

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert admin
            $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashedPassword]);

            header("Location: admin_login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Register</title>
</head>
<body>
    <style>
        /* Reset default styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Page background */
body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

/* Main container */
.container {
    background: #ffffff;
    padding: 40px;
    width: 380px;
    border-radius: 12px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    text-align: center;
}

/* Heading */
.container h2 {
    margin-bottom: 25px;
    color: #1e3c72;
    font-weight: 600;
}

/* Error message */
.error {
    background-color: #ffe6e6;
    color: #cc0000;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 14px;
}

/* Input fields */
form input {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    transition: 0.3s ease;
}

/* Input focus effect */
form input:focus {
    border-color: #2a5298;
    box-shadow: 0 0 5px rgba(42, 82, 152, 0.3);
}

/* Button */
form button {
    width: 100%;
    padding: 12px;
    background-color: #1e3c72;
    border: none;
    color: #ffffff;
    font-size: 15px;
    font-weight: 500;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s ease;
}

/* Button hover */
form button:hover {
    background-color: #16325c;
}

/* Login link */
.login-link {
    display: block;
    margin-top: 18px;
    text-decoration: none;
    color: #2a5298;
    font-size: 14px;
    transition: 0.3s ease;
}

/* Link hover */
.login-link:hover {
    text-decoration: underline;
}
    </style>
<div class="container">
<h2>Admin Registration</h2>

<?php if(isset($error)) echo "<p style='color:red;'>".$error."</p>"; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Admin Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register Admin</button>
</form>

<br>
<a href="admin_login.php" class="login-link">Already have admin account?</a>
</div>
</body>
</html>

