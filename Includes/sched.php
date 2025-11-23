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

if (isset($_GET['action']) && $_GET['action'] === 'notify' && isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];
    $notificationMessage = "Garbage collector is on their way to your location.";
    $updateSql = "UPDATE logs SET notification = :notification_message WHERE id = :user_id";
    $stmt = $pdo->prepare($updateSql);
    $stmt->bindParam(':notification_message', $notificationMessage);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    $_SESSION['success_message'] = "Notification has been sent to the user.";
    header("Location: sched.php");
    exit();
}

$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
unset($_SESSION['success_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>For PickUp</title>
    <link rel="stylesheet" href="scheds.css"> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="collector-body">
    <div class="collector-navbar">
        <h2 class="navbar-left">GreenEdgewarriors</h2>
        <h2 class="navbar-center">Schedule To Pickup</h2>
        <ul class="collector-navbar-right">
        <li><a href="for_collectors.php">Back</a></li>
        </ul>
    </div>

    <?php if (!empty($successMessage)): ?>
        <div class="success-message"><?php echo htmlspecialchars($successMessage); ?></div>
    <?php endif; ?>

    <div class="collector-search-box">
        <input type="text" id="search" placeholder="Search messages..." oninput="filterTable()">
    </div>

    <table class="collector-table" id="messagesTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Address</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
                <tr>
                    <td><?php echo htmlspecialchars($msg['date']); ?></td>
                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                    <td><?php echo htmlspecialchars($msg['address']); ?></td>
                    <td><?php echo htmlspecialchars($msg['message']); ?></td>
                    <td>
                        <button class="collector-action-btn" onclick="notifyUser(<?php echo $msg['id']; ?>)">Notify User</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <footer class="collector-footer">
        <p>&copy; 2024 GreenEdgewarriors. All rights reserved.</p>
    </footer>

    <script>
        function filterTable() {
            const input = document.getElementById('search');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('messagesTable');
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

        function notifyUser(userId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will notify the user that the garbage collector is on their way!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, notify!',
                cancelButtonText: 'No, cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `?action=notify&user_id=${userId}`;
                }
            });
        }
    </script>
</body>
</html>
