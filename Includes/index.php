<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'bookingsystem'; 
$username = 'root'; 
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    $sql = "SELECT * FROM logs WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = $user['is_admin']; 
        $_SESSION['is_collector'] = $user['is_collector']; 

        if ($user['is_admin'] == 1) {
            header("Location: user-admin-sadmin/audit_trail.php");
        } elseif ($user['is_collector'] == 1) {
            header("Location: for_collectors.php");
        } else {
            header("Location: landingdashboard.php");
        }
        exit();
    } else {
        $loginError = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="includes.css"> 
</head>
<body id="login-body">
    <div class="login-form-container">
        <div class="login-form-header">
            <h1 id="login-header">Login</h1>
            <p id="logP"> Login if you have been registered successfully.</p>
        </div>

        <form action="index.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="login-username" name="username" required>
            
            <label for="password">Password:</label>
            <input type="password" id="login-password" name="password" required>
            
            <button type="submit" id="login-btn">Login</button>
        </form>

        <?php if (isset($loginError)) echo "<p class='login-error'>$loginError</p>"; ?>

        <a href="register.php" class="forgot-password">Sign Up?</a>
    </div>
</body>
</html>
