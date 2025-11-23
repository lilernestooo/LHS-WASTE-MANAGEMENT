<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection Services</title>
    <link rel="stylesheet" href="includes.css"> 
</head>
<body id="body2">
    <div class="navbar2-custom">
        <h1>GreenEdgeWarriors</h1>
        <div class="navbar-links">
            <a href="#">Services</a>
            <a href="#">About Us</a>
            <a href="logout.php" id="logout-btn">Logout</a> 
        </div>
    </div>
    <div class="main-content2-custom">
        <h1>Welcome to GreenEdgeWarriors</h1>
        <p>For Admin Collectors Only</p>

        <p>For LHS Homeowners Only</p>

        <form action="sched.php" method="GET">
            <button type="submit">Schedule Pickup</button>
        </form>
    </div>
    <footer class="footer2-custom">
        <button class="dropdown-btn-custom" id="dropdown-btn">
            Contact Information
            <span class="dropdown-arrow-custom">&#9660;</span> 
        </button>

        <div class="contact-info2-custom">
            <h3>Contact Information</h3>
            <p>If you have any questions, feel free to reach out:</p>
            <a href="mailto:jowmanzano@gmail.com">
                <img src="../image/gmaillogo.png"> Email: jowmanzano@gmail.com
            </a><br>
            <a href="https://www.facebook.com/share/15LrAuYmjp/" target="_blank">
                <img src="../image/fblogo.png"> Facebook Page
            </a>
            <p class="hometarget">Target Area: Lourdes Heights Subd, Brgy. Del Rosario, City of San Fernando Pampanga</p>
        </div>

        <p id="collectcopy">&copy; 2024 GreenEdgeWarriors. All rights reserved.</p>
    </footer>

    <script>
        // Toggle dropdown functionality for contact info
        const dropdownBtn = document.getElementById("dropdown-btn");
        const contactInfo = document.querySelector(".contact-info2-custom");
        const arrow = document.querySelector(".dropdown-arrow-custom");

        dropdownBtn.addEventListener("click", function() {
            contactInfo.classList.toggle("show"); 
            arrow.classList.toggle("open"); 
        });
    </script>
</body>
</html>
