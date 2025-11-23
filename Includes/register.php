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
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $contact_number = htmlspecialchars($_POST['contact_number']);
    $email = htmlspecialchars($_POST['email']);
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $is_admin = 0;

    $sql = "INSERT INTO logs (first_name, last_name, contact_number, email, username, password, is_admin) 
            VALUES (:first_name, :last_name, :contact_number, :email, :username, :password, :is_admin)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':first_name', $first_name);
    $stmt->bindParam(':last_name', $last_name);
    $stmt->bindParam(':contact_number', $contact_number);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->bindParam(':is_admin', $is_admin);

    if ($stmt->execute()) {
        $registrationSuccess = "Registration successful! You can now log in.";
        header("Location: index.php");
        exit();
    } else {
        $errorInfo = $stmt->errorInfo();
        $registrationError = "Registration failed. Error: " . implode(", ", $errorInfo);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="includes.css"> 
</head>
<body id="register-body">
    <div class="register-form-container">
        <div class="register-form-header">
            <h1 id="register-heading">Register</h1>
            <p>Register if you are Homeowners of Lourdes Heights.</p>
        </div>

        <form id="register-form" action="register.php" method="POST">
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" required>
            
            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" required>
            
            <label for="contact_number">Contact Number:</label>
            <input type="text" id="contact_number" name="contact_number" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit">Register</button>
        </form>
        
        <?php if (isset($registrationSuccess)) echo "<p class='register-success'>$registrationSuccess</p>"; ?>
        <?php if (isset($registrationError)) echo "<p class='register-error'>$registrationError</p>"; ?>
    </div>
</body>
</html>
