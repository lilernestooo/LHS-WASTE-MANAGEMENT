<?php
session_start(); 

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = htmlspecialchars($_POST['date']);
    $name = htmlspecialchars($_POST['name']);
    $address = htmlspecialchars($_POST['address']);
    $message = htmlspecialchars($_POST['message']);

    $sql = "INSERT INTO contact_messages (date, name, address, message) VALUES (:date, :name, :address, :message)";
    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':message', $message);

    if ($stmt->execute()) {
        $confirmation = "Thank you, $name! Your message has been submitted.";
        $registered = true;
        header("Location: /groupprojsystem/includes/main_register.php?submitted=true");
        exit();
    } else {
        $confirmation = "There was an error submitting your message. Please try again.";
        $registered = false;
    }
}

$username_display = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Register</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="includes.css">
</head>
<body id="homepage-body">
    <header id="homepage-header">
        <nav id="homepage-navbar">
            <div class="homepage-title">LHS-HMS.</div>
            <ul>
                <li><a href="landingdashboard.php">Home</a></li>
                <li><a href="aboutus.php">About Us</a></li>
                <li><a href="schedules.php">Schedule</a></li>
                <li><span>Welcome, <?php echo htmlspecialchars($username_display); ?></span></li>
            </ul>
        </nav>
    </header>

    <main id="homepage-main">
        <?php if (isset($_GET['submitted']) && $_GET['submitted'] == 'true'): ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Your message has been submitted successfully!',
                    text: 'Thank you for reaching out to us. We will get back to you soon.',
                    confirmButtonText: 'OK'
                });
            </script>
        <?php endif; ?>

        <?php if (isset($confirmation)): ?>
            <h1><?php echo $registered ? "You Have Been Registered Successfully" : "Register Your Info."; ?></h1>
            <h2 class="confirmation"><?php echo $confirmation; ?></h2>
        <?php else: ?>
            <h1>Report Your Concerns.</h1>
            <p class="homeowners-note">For Lourdes Heights Subd. Homeowners Only.</p> 

            <form id="homepage-contact-form" action="main_register.php" method="POST">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>

                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" required>

                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>

                <button type="submit">Submit</button>
            </form>
        <?php endif; ?>
    </main>

    <footer id="homepage-footer">
        <div class="contact-dropdown">
            <button class="homepage-dropdown-btn" onclick="toggleContactInfo()">
                <span>Click here to view contact information</span>
                <span class="homepage-arrow">&#9660;</span> 
            </button>
            <div class="homepage-footer-content" id="contact-info">
                <h3>Contact Information:</h3>
                <p id="contactsP">If you have any questions, feel free to reach out:</p>
                <a href="mailto:jowmanzano@gmail.com">
                    <img src="../images/gmail_logo.png"> Email: jowmanzano@gmail.com
                </a><br>
                <a href="https://www.facebook.com/share/15LrAuYmjp/" target="_blank">
                    <img src="../images/fb_logo.png"> Facebook Page
                </a>
                <p class="hometarget">Target Area: Lourdes Heights Subd, Brgy. Del Rosario, City of San Fernando Pampanga</p> 
            </div>
        </div>

        <div id="homepage-footer">
            <div class="footer-copyright">
                © 2024 GreenEdgeWarriors. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        function toggleContactInfo() {
            const contactInfo = document.getElementById('contact-info');
            const arrow = document.querySelector('.homepage-arrow');
            
            if (contactInfo.style.display === "none" || contactInfo.style.display === "") {
                contactInfo.style.display = "block";
                arrow.classList.add('open'); 
            } else {
                contactInfo.style.display = "none";
                arrow.classList.remove('open'); 
            }
        }
    </script>
</body>
</html>
