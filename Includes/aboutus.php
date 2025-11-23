<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ABOUT US</title>
  <link rel="stylesheet" href="includes.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body id="page-body">
  <header id="header">
    <nav id="navbar">
      <h1>GreenEdgeWarriors</h1>
      <ul id="nav-list">
        <li><a href="landingdashboard.php" class="nav-item">Home</a></li> 
        <li><a href="schedule.php" class="nav-item">Schedule</a></li>
        <li><a href="logout.php" class="nav-item" onclick="showLogoutAlert(event)">Logout</a></li>
      </ul>
    </nav>
  </header>

  <div id="main-content" class="content">
    <h2>Welcome to GreenEdgeWarriors</h2>
    <p>Here you can book an appointments for a fast way to pick up your garbage at home.</p>
  </div>

  <div id="about-us-section" class="about-us">
    <h2>About Us</h2>
    <p>At our core, we believe in making waste management as easy as possible for you. Gone are the days when you need to wait around for the garbage collector to show up. With our platform, simply book your appointment and provide your location details. Our dedicated garbage collectors will be on their way to pick up your trash in no time. We aim to create a hassle-free waste management experience that fits into your busy schedule, while also helping to keep the environment clean and organized. All you need to do is book your slot, and we'll handle the rest, We hope GreenEdgeWarriors helps you a lot!</p>
  </div>

  <footer id="footer">
    <button id="contact-toggle-btn" class="dropdown-btn" onclick="toggleFooter()">
      <span>Click here to view contact information</span>
      <span id="arrow" class="arrow">&#9660;</span> 
    </button>
    <div id="contact-info" class="contact-info">
      <h3>Contact Information:</h3>
      <p>If you have any questions, feel free to reach out:</p>
      <a href="mailto:jowmanzano@gmail.com" class="contact-link">
        <img src="../image/gmaillogo.png"> Email: jowmanzano@gmail.com
      </a><br>
      <a href="https://www.facebook.com/share/15LrAuYmjp/" target="_blank" class="contact-link">
        <img src="../image/fblogo.png"> Facebook Page
      </a>
      <p class="targetabt">Target Area: Lourdes Heights Subd, Brgy. Del Rosario, City of San Fernando Pampanga</p> 
    </div>

    <p id="abtP">&copy; GreenEdgeWarriors. All rights reserved.</p>
  </footer>

  <script>
    function toggleFooter() {
      var contactInfo = document.querySelector('#contact-info');
      var arrow = document.querySelector('#arrow');
    
      if (contactInfo.style.display === "block") {
        contactInfo.style.display = "none"; 
        arrow.classList.remove('open'); 
      } else {
        contactInfo.style.display = "block"; 
        arrow.classList.add('open'); 
      }
    }

    function showLogoutAlert(event) {
      event.preventDefault();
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
  </script>
</body>
</html>
