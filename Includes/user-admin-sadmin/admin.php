<?php
session_start(); 
$host = 'localhost'; 
$dbname = 'bookingsystem'; 
$username = 'root'; 
$password = ''; 

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "SELECT * FROM admin_table";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admindashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.5/dist/sweetalert2.min.css"> 
</head>
<body>

    <div class="navbar">
        <h2 class="left">GreenEdgeWarriors</h2>
        <h2 class="center">ADMIN DASHBOARD</h2>
        <ul>
            <li><a href="audit_trail.php">Back</a></li>
        </ul>
    </div>

    <table>
        <thead>
            <tr id="trth">
                <th>Name</th>
                <th>Section</th>
                <th>School/University</th>
                <th>Admin</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($admins) > 0) {
                foreach ($admins as $row) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['section']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['school']) . "</td>";
                    echo "<td>" . ($row['admin'] ? 'Yes' : 'No') . "</td>";
                    echo "<td>";
                    
                    if ($row['id'] == 1) {
                        echo "<button class='action-btn view' onclick='window.location.href=\"https://www.facebook.com/share/19WaSQU5zo/?mibextid=LQQJ4d\"'>View Profile</button>";
                    } elseif ($row['id'] == 2) {
                        echo "<button class='action-btn view' onclick='window.location.href=\"https://www.facebook.com/share/15YpFnSWbD/?mibextid=kFxxJD\"'>View Profile</button>";
                    } elseif ($row['id'] == 3) {
                        echo "<button class='action-btn view' onclick='window.location.href=\"https://www.facebook.com/share/15LrAuYmjp/\"'>View Profile</button>";
                    } elseif ($row['id'] == 4) {
                        echo "<button class='action-btn view' onclick='window.location.href=\"https://www.facebook.com/profile.php?id=100084617087929&mibextid=kFxxJD\"'>View Profile</button>";
                    } elseif ($row['id'] == 5) {
                        echo "<button class='action-btn view' onclick='window.location.href=\"https://www.facebook.com/share/15QGb9aprc/?mibextid=kFxxJD\"'>View Profile</button>";
                    } elseif ($row['id'] == 6) {
                        echo "<button class='action-btn view' onclick='window.location.href=\"https://www.facebook.com/sapnu1903?mibextid=ZbWKwL\"'>View Profile</button>";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No records found</td></tr>";
            }
            $conn = null;
            ?>
        </tbody>
    </table>

    <footer>
        <p>&copy; 2024 GreenEdgeWarriors. All rights reserved.</p>
    </footer>

</body>
</html>
