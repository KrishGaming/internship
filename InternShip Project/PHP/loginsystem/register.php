<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {

       $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute([$username, $email, $hashedPassword]);
            header("Location: login.php");
            exit();
        } catch (PDOException $e) {
            $error = "Username or Email already exists!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <style>
      /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body Styling */
body {
    height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Main Card */
.container {
    width: 420px;
    background: #ffffff;
    padding: 40px;
    border-radius: 14px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    animation: fadeIn 0.6s ease-in-out;
}

/* Smooth Fade Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Title */
.container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
}

/* Error Message */
.error {
    background: #ffe6e6;
    color: #cc0000;
    padding: 10px;
    margin-bottom: 18px;
    border-radius: 8px;
    text-align: center;
    font-size: 14px;
}

/* Input Group */
.input-group {
    margin-bottom: 18px;
}

/* Input Fields */
.input-group input {
    width: 100%;
    padding: 13px 15px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 14px;
    transition: all 0.3s ease;
}

/* Input Focus Effect */
.input-group input:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 8px rgba(102, 126, 234, 0.3);
}

/* Register Button */
.btn {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 8px;
    background: #667eea;
    color: white;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

/* Button Hover */
.btn:hover {
    background: #5563d6;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

/* Login Link */
.login-link {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
}

.login-link a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
}

.login-link a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 480px) {
    .container {
        width: 90%;
        padding: 30px;
    }
}
    </style>
    
<div class="container">
<h2>User Register</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <div class="input-group">
    <input type="text" name="username" placeholder="Username"><br><br>
</div>
<div class="input-group">
    <input type="email" name="email" placeholder="Email"><br><br>
</div>
<div class="input-group">
    <input type="password" name="password" placeholder="Password"><br><br>
</div>
    <button type="submit" class="btn">Register</button>
</form>
<div class="login-link">
<a href="login.php">Already Have an Account?</a>
</div>
</div>
</body>
</html> 
