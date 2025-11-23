<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Example PDO CREATE</title>
</head>
<body>
    
</body>
</html>
<?php

$host = 'localhost';
$dbname = 'test_db';
$username = 'root';
$password = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $name = 'Ernest';
    $email = 'Ernest@gmail.com';
    $age = 20;

    $sql = "INSERT INTO users (name, email, age) VALUES (:name, :email, :age)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':age', $age);
    $stmt->execute();

    echo "New record created successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$pdo = null;
?>
