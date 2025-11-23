<?php
session_start(); 

$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';

$host = 'localhost';
$dbname = 'bookingsystem'; 
$usernameDB = 'root'; 
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usernameDB, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

$sql = "SELECT notification FROM logs WHERE username = :username";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':username', $username);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
unset($_SESSION['success_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Landingdashbaord Page</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="includes.css"> 
</head>
<body id="landing-body">
  <header id="landing-header">
    <nav id="landing-nav">
      <div class="landing-title"><h1>GreenEdgeWarriors.</h1></div>
      <ul>
        <li><a href="schedules.php">Schedule</a></li>
        <li><a href="aboutus.php">About Us</a></li> 
        <li><a href="javascript:void(0);" onclick="logout()">Logout</a></li>
        <li><span style="color: #fff;">Welcome, <?php echo htmlspecialchars($username); ?></span></li>
      </ul>
    </nav>
  </header>

  <?php if ($successMessage): ?>
    <script>
      Swal.fire({
        title: 'Notification',
        text: '<?php echo $successMessage; ?>',
        icon: 'success',
        confirmButtonText: 'Got it!',
      });
    </script>
  <?php endif; ?>

  <?php if (!empty($user['notification'])): ?>
    <script>
      Swal.fire({
        title: 'Notification',
        text: '<?php echo htmlspecialchars($user['notification']); ?>',
        icon: 'info',
        confirmButtonText: 'Got it!',
      });
    </script>
  <?php endif; ?>

  <section class="landing-hero">
    <div>
      <h2>Welcome To GreenEdgeWarriors.</h2>
      <p id="landP">We showcase a modern way of collecting a pile of garbage.</p>
      <a href="main_register.php" class="landing-btn-primary">Book An Appointment.</a>
    </div>
  </section>

  <hr>

  <section class="landing-features">
    <div class="landing-feature-box">
      <h3>Just need to set an appointment and the garbage collector is on their way.</h3>
      <p id="f1">Register your info correctly to avoid loss of track for the garbage collector.</p>
    </div>
    <div class="landing-feature-box">
      <h3>Easy-to-Use</h3>
      <p id="f2">Built-in interface that is designed for your waste.</p>
    </div>
    <div class="landing-feature-box">
      <h3>Responsive</h3>
      <p id="f3">It Assures You That Your Garbage Will Be Picked Up Quickly As Soon As You've Registered Your Street Address Correctly.</p>
    </div>
  </section>

  <footer id="landing-footer">
    <button class="landing-dropdown-btn" onclick="toggleFooter()">
      <span>Click here to view contact information</span>
      <span class="landing-arrow">&#9660;</span> 
    </button>
    <div class="landing-footer-content">
      <h3>Contact Information:</h3>
      <p id="landingCP">If you have any questions, feel free to reach out:</p>
      <a href="mailto:jowmanzano@gmail.com">
        <img src="../image/gmaillogo.png"> Email: jowmanzano@gmail.com
      </a><br>
      <a href="https://www.facebook.com/share/15LrAuYmjp/" target="_blank">
        <img src="../image/fblogo.png"> Facebook Page
      </a>
      <p class="target-area">Target Area: Lourdes Heights Subd, Brgy. Del Rosario, City of San Fernando Pampanga</p> 
    </div>

    <p id="landingcopy">&copy;GreenEdgeWarriors 2024. All rights reserved.</p>
  </footer>

  <script>
    function logout() {
      Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to log out?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, log out!',
        cancelButtonText: 'Cancel',
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = 'logout.php';
        }
      });
    }

    function toggleFooter() {
      const footerContent = document.querySelector('.landing-footer-content');
      const arrow = document.querySelector('.landing-arrow');
      footerContent.classList.toggle('show');
      arrow.classList.toggle('open'); 
    }
  </script>
</body>
</html>
