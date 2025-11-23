<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sadmin.css">
    <title>Super Admin Dashboard</title>
</head>
<body>

    <div class="navbar">
        <h2 class="navbar-left">GreenEdgeWarriors</h2>
        <h2 class="navbar-center">SUPER ADMIN DASHBOARD</h2>
        <ul>
            <li><a href="audit_trail.php" class="back-btn">Back</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>LOURDES HEIGHTS HOME OWNERS RESIDENCE</h1>
        <p>The Main Admin</p>

        <button class="dropdown-btn" id="dropdown-btn-1">
            VIEW DETAILS
            <span class="dropdown-arrow">&#9660;</span>
        </button>

        <div class="dropdown-content" id="dropdown-content-1">
            <img src="../image/cac63c6b-4702-4cd4-b418-f245f4cb718f.jpeg">
            <p>This is where the main individuals who play a pivotal role in the success of the GreenEdgeWarriors initiative are located. These are the dedicated individuals who have been instrumental in the management and organization of the garbage collection system in Lourdes Heights. Their tireless efforts and commitment to maintaining a clean and sustainable environment make them the ideal candidates to spearhead the GreenEdgeWarriors program. They not only oversee the logistical aspects of waste management but also contribute to the continual improvement and development of the system. Their leadership, vision, and deep understanding of community needs are what make them perfectly suited to assume the role of the main Super Admin of GreenEdgeWarriors. Through their leadership, they inspire others in the community to get involved and work together towards a cleaner, greener future.</p>
        </div>
    </div>

    <hr>

    <div class="main-content">
        <h1>LAZATIN ERNEST BERNARD T.</h1>
        <p>The Main Developer</p>

        <button class="dropdown-btn" id="dropdown-btn-2">
            VIEW DETAILS
            <span class="dropdown-arrow">&#9660;</span>
        </button>

        <div class="dropdown-content" id="dropdown-content-2">
            <img src="../image/me2.jpg">
            <p>As the main developer of this website and the driving force behind its creation, I take immense pride in the work I have put into building and shaping the GreenEdgeWarriors platform. My journey started with the vision of creating a streamlined and efficient system to manage garbage collection in Lourdes Heights, and from that idea, this website was born. I have designed, coded, and implemented every aspect of the site to ensure that it not only serves as a functional tool for waste management but also provides a seamless user experience for everyone involved. From the initial concept to the final implementation, I have worked tirelessly to ensure that GreenEdgeWarriors functions smoothly, effectively, and with the end goal of making our community a cleaner, more sustainable place.</p>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 GreenEdgeWarriors. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById("dropdown-btn-1").addEventListener("click", function() {
            const dropdownContent1 = document.getElementById("dropdown-content-1");
            const arrow1 = this.querySelector(".dropdown-arrow");
            dropdownContent1.classList.toggle("show");
            arrow1.classList.toggle("open");
        });

        document.getElementById("dropdown-btn-2").addEventListener("click", function() {
            const dropdownContent2 = document.getElementById("dropdown-content-2");
            const arrow2 = this.querySelector(".dropdown-arrow");
            dropdownContent2.classList.toggle("show");
            arrow2.classList.toggle("open");
        });
    </script>
</body>
</html>
