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

$sql = "SELECT * FROM contact_messages";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
unset($_SESSION['success_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Messages</title>
    <link rel="stylesheet" href="scheds.css">
</head>
<body>
    <div class="admin-navbar">
        <h2 class="admin-navbar-left">GreenEdgeWarriors</h2>
        <h2 class="admin-navbar-center">SCHEDULES</h2>
        <ul class="admin-navbar-right">
            <li><a href="landingdashboard.php">Home</a></li>
        </ul>
    </div>

    <div class="admin-search-box">
        <input type="text" id="admin-search" placeholder="Search messages..." oninput="filterTable()">
    </div>

    <table class="admin-table" id="admin-messagesTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Address</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
                <tr>
                    <td><?php echo htmlspecialchars($msg['date']); ?></td>
                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                    <td><?php echo htmlspecialchars($msg['address']); ?></td>
                    <td><?php echo htmlspecialchars($msg['message']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <footer class="admin-footer">
        <p>&copy; 2024 GreenEdgeWarriors. All rights reserved.</p>
    </footer>

    <script>
        function filterTable() {
            const input = document.getElementById('admin-search');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('admin-messagesTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                let row = rows[i];
                let columns = row.getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < columns.length; j++) {
                    if (columns[j].textContent.toLowerCase().includes(filter)) {
                        found = true;
                        break;
                    }
                }
                
                row.style.display = found ? "" : "none";
            }
        }
    </script>
</body>
</html>
