<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home.css">
    <title>Donor Home | Online Book Donation</title>
</head>

<body>
    <div class="video-background">
        <video autoplay muted loop id="bg-video">
            <source src="video.mp4.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <header>
        <div class="logo">VIDYABHARATI</div>
        <nav>
            <ul class="nav-links">
                <li><a href="Home.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="Contact.php">Contact Us</a></li>
                <li><a href="my_donations.php">My Books</a></li>
                <li><a href="requested_books.php">Most Requested Books</a></li>
            </ul>
            <div class="navbar">
                <button class="dropbtn" onclick="toggleDropdown()">
                Hi, <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : "Guest"; ?>
                </button>
                <div class="dropdown-content" id="dropdownMenu">
                <a href="update_profile.php">Update Profile</a>
                <a href="logout.php">Logout</a>
                </div>           
            </div>

        </nav>
    </header>

    <div class="content">
        <h1>Welcome to online Book Donation</h1>
        <h3>Donate your books and spread the joy of reading!</h3>

    </div>

    <div class="button-container">
        <a href="donateform.html" class="button donate">
             Donate Book</a>

        
    </div>
    <footer>
        
    </footer>
    <script>
    // Toggle dropdown menu on button click
    function toggleDropdown() {
        document.getElementById("dropdownMenu").classList.toggle("show");
    }

    // Close dropdown if clicked outside
    window.onclick = function(event) {
        if (!event.target.matches('.dropbtn')) {
            var dropdown = document.getElementById("dropdownMenu");
            if (dropdown.classList.contains('show')) {
                dropdown.classList.remove('show');
            }
        }
    }
</script>


</body>

</html>