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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = htmlspecialchars($_POST['date']);
    $name = htmlspecialchars($_POST['name']);
    $address = htmlspecialchars($_POST['address']);
    $message = htmlspecialchars($_POST['message']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    if ($id) {
        $sql = "UPDATE contact_messages SET date = :date, name = :name, address = :address, message = :message WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Message updated successfully!";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $errorInfo = $stmt->errorInfo();
            die("Error updating message: " . $errorInfo[2]);
        }
    } else {
        $sql = "INSERT INTO contact_messages (date, name, address, message) VALUES (:date, :name, :address, :message)";
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':message', $message);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Message added successfully!";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $errorInfo = $stmt->errorInfo();
            die("Error adding message: " . $errorInfo[2]);
        }
    }
}

if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    $sql = "DELETE FROM contact_messages WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $deleteId);
    
    if ($stmt->execute()) {
        $_SESSION['delete_success_message'] = "Message deleted successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $errorInfo = $stmt->errorInfo();
        die("Error deleting message: " . $errorInfo[2]);
    }
}

$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$deleteSuccessMessage = isset($_SESSION['delete_success_message']) ? $_SESSION['delete_success_message'] : '';
unset($_SESSION['success_message']);
unset($_SESSION['delete_success_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Audit</title>
    <link rel="stylesheet" href="userlogs.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="navbar">
        <h2 class="left">GreenEdgeWarriors</h2>
        <h2 class="center">User Activities</h2>
        <ul style="list-style-type: none; margin: 0; padding: 0;">
            <li><a href="user.php" id="logs">View Logs</a></li>
            <li><a href="admin.php" id="adminLink">View Admin</a></li>
            <li><a href="superadmin.php" id="superAdminLink">View Superadmin</a></li>
            <li><a href="#" id="logout-btn">Logout</a></li> 
        </ul>
    </div>

    <div class="search-box">
        <input type="text" id="search" placeholder="Search messages..." oninput="filterTable()">
    </div>

    <table class="admin-table" id="messagesTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Address</th>
                <th>Message</th>
                <th>Actions</th>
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
                        <button onclick="openModal('updateModal', <?php echo htmlspecialchars(json_encode($msg)); ?>)">Update</button>
                        <button onclick="confirmDelete(<?php echo $msg['id']; ?>)">Delete</button>
                        <button onclick="openModal('addModal')">Add Message</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div id="addModal" class="modal">
        <div class="modal-content">
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <input type="hidden" name="id" id="addId">
                <label for="addDate">Date:</label>
                <input type="date" name="date" id="addDate" required><br>

                <label for="addName">Name:</label>
                <input type="text" name="name" id="addName" required><br>

                <label for="addAddress">Address:</label>
                <input type="text" name="address" id="addAddress" required><br>

                <label for="addMessage">Message:</label>
                <textarea name="message" id="addMessage" required></textarea><br>

                <button type="submit">Submit</button>
                <button type="button" onclick="closeModal('addModal')">Close</button>
            </form>
        </div>
    </div>

    <div id="updateModal" class="modal">
        <div class="modal-content">
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <input type="hidden" name="id" id="updateId">
                <label for="updateDate">Date:</label>
                <input type="date" name="date" id="updateDate" required><br>

                <label for="updateName">Name:</label>
                <input type="text" name="name" id="updateName" required><br>

                <label for="updateAddress">Address:</label>
                <input type="text" name="address" id="updateAddress" required><br>

                <label for="updateMessage">Message:</label>
                <textarea name="message" id="updateMessage" required></textarea><br>

                <button type="submit">Update</button>
                <button type="button" onclick="closeModal('updateModal')">Close</button>
            </form>
        </div>
    </div>

    <footer style="background-color: lightgreen;">
        <p>&copy; 2024 GreenEdgeWarriors. All rights reserved.</p>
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

        function openModal(modalId, message = null) {
            const modal = document.getElementById(modalId);
            modal.style.display = "block";

            if (modalId === 'updateModal' && message) {
                document.getElementById('updateId').value = message.id;
                document.getElementById('updateDate').value = message.date;
                document.getElementById('updateName').value = message.name;
                document.getElementById('updateAddress').value = message.address;
                document.getElementById('updateMessage').value = message.message;
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.style.display = "none";
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "?delete_id=" + id;
                }
            });
        }

        <?php if ($successMessage): ?>
            Swal.fire({
                title: '<?php echo $successMessage; ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php endif; ?>


        const logoutBtn = document.getElementById("logout-btn");

        logoutBtn.addEventListener("click", function(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure you want to logout?',
                text: "You will be logged out of your session.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "../logout.php"; 
                }
            });
        });
    </script>
</body>
</html>
