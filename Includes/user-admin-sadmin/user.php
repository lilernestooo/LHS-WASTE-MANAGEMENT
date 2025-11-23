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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $firstName = htmlspecialchars($_POST['first_name']);
    $lastName = htmlspecialchars($_POST['last_name']);
    $contactNumber = htmlspecialchars($_POST['contact_number']);
    $email = htmlspecialchars($_POST['email']);
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $isAdmin = isset($_POST['is_admin']) ? 1 : 0;
    $isCollector = isset($_POST['is_collector']) ? 1 : 0;

    $sql = "INSERT INTO logs (first_name, last_name, contact_number, email, username, password, is_admin, is_collector)
            VALUES (:first_name, :last_name, :contact_number, :email, :username, :password, :is_admin, :is_collector)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':first_name', $firstName);
    $stmt->bindParam(':last_name', $lastName);
    $stmt->bindParam(':contact_number', $contactNumber);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':is_admin', $isAdmin, PDO::PARAM_BOOL);
    $stmt->bindParam(':is_collector', $isCollector, PDO::PARAM_BOOL);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "User added successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $errorInfo = $stmt->errorInfo();
        die("Error adding user: " . $errorInfo[2]);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = $_POST['id'];
    $firstName = htmlspecialchars($_POST['first_name']);
    $lastName = htmlspecialchars($_POST['last_name']);
    $contactNumber = htmlspecialchars($_POST['contact_number']);
    $email = htmlspecialchars($_POST['email']);
    $username = htmlspecialchars($_POST['username']);
    $isAdmin = isset($_POST['is_admin']) ? 1 : 0;
    $isCollector = isset($_POST['is_collector']) ? 1 : 0;

    $sql = "UPDATE logs SET first_name = :first_name, last_name = :last_name, contact_number = :contact_number,
            email = :email, username = :username, is_admin = :is_admin, is_collector = :is_collector WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':first_name', $firstName);
    $stmt->bindParam(':last_name', $lastName);
    $stmt->bindParam(':contact_number', $contactNumber);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':is_admin', $isAdmin, PDO::PARAM_BOOL);
    $stmt->bindParam(':is_collector', $isCollector, PDO::PARAM_BOOL);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "User updated successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $errorInfo = $stmt->errorInfo();
        die("Error updating user: " . $errorInfo[2]);
    }
}

if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    
    $sql = "DELETE FROM logs WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $deleteId, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        $_SESSION['delete_success_message'] = "User deleted successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $errorInfo = $stmt->errorInfo();
        die("Error deleting user: " . $errorInfo[2]);
    }
}

$searchQuery = isset($_GET['search']) ? "%" . htmlspecialchars($_GET['search']) . "%" : "%";

$sql = "SELECT * FROM logs WHERE first_name LIKE :search OR last_name LIKE :search OR email LIKE :search";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':search', $searchQuery, PDO::PARAM_STR);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Logs</title>
    <link rel="stylesheet" href="userlogs.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="custom-navbar">
    <h2 class="left">GreenEdgeWarriors.</h2>
    <h2 class="center">User Logs</h2>
    <li><a href="audit_trail.php" id="logs">BACK</a></li>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
    <script>
        Swal.fire({
            title: 'Success!',
            text: "<?php echo $_SESSION['success_message']; ?>",
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['delete_success_message'])): ?>
    <script>
        Swal.fire({
            title: 'Deleted!',
            text: "<?php echo $_SESSION['delete_success_message']; ?>",
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>
    <?php unset($_SESSION['delete_success_message']); ?>
<?php endif; ?>

<div class="search-box-container">
    <input type="text" id="search" placeholder="Search users..." oninput="filterTable()">
</div>

<table class="custom-table" id="usersTable">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Username</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($users) == 0): ?>
            <tr>
                <td colspan="6" class="no-results">No users found matching your search.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['first_name'] ?></td>
                <td><?= $user['last_name'] ?></td>
                <td><?= $user['contact_number'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['username'] ?></td>
                <td>
                    <button onclick="openUpdateModal(<?= $user['id'] ?>, '<?= $user['first_name'] ?>', '<?= $user['last_name'] ?>', '<?= $user['contact_number'] ?>', '<?= $user['email'] ?>', '<?= $user['username'] ?>')">Update</button>
                    <button onclick="confirmDelete(<?= $user['id'] ?>)">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div id="updateModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Update User</h2>
        <form id="updateForm" method="POST" action="">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="updateId">
            <label>First Name:</label>
            <input type="text" name="first_name" id="updateFirstName" required>
            <label>Last Name:</label>
            <input type="text" name="last_name" id="updateLastName" required>
            <label>Contact Number:</label>
            <input type="text" name="contact_number" id="updateContact" required>
            <label>Email:</label>
            <input type="email" name="email" id="updateEmail" required>
            <label>Username:</label>
            <input type="text" name="username" id="updateUsername" required>
            <label>Admin:</label>
            <input type="checkbox" name="is_admin" id="updateIsAdmin">
            <label>Collector:</label>
            <input type="checkbox" name="is_collector" id="updateIsCollector">
            <button type="submit">Update</button>
        </form>
    </div>
</div>

<div id="deleteModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Are you sure you want to delete this user?</h2>
        <button id="confirmDeleteButton">Yes</button>
        <button onclick="closeModal()">No</button>
    </div>
</div>

<div class="footer">
    <p>&copy; 2024 GreenEdgeWarriors. All rights reserved.</p>
</div>

<script>
    function openUpdateModal(id, firstName, lastName, contact, email, username) {
        document.getElementById('updateId').value = id;
        document.getElementById('updateFirstName').value = firstName;
        document.getElementById('updateLastName').value = lastName;
        document.getElementById('updateContact').value = contact;
        document.getElementById('updateEmail').value = email;
        document.getElementById('updateUsername').value = username;
        document.getElementById('updateModal').style.display = "block";
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'You will not be able to recover this user!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "?delete_id=" + id;
            }
        });
    }

    function closeModal() {
        document.getElementById('updateModal').style.display = "none";
        document.getElementById('deleteModal').style.display = "none";
    }
    
    function filterTable() {
        const input = document.getElementById('search');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('usersTable');
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            let row = rows[i];
            let columns = row.getElementsByTagName('td');
            let found = false;
            
            for (let j = 0; j < columns.length; j++) {
                let cell = columns[j];
                if (cell && cell.textContent.toLowerCase().includes(filter)) {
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
