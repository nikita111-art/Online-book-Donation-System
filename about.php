<?php
session_start();
$conn = new mysqli("localhost", "root", "", "book_donation");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$about = [];
$result = $conn->query("SELECT section, content FROM about_us");

while ($row = $result->fetch_assoc()) {
    $about[$row['section']] = $row['content'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="about.css">
    <title>About Us | Online Book Donation</title>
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
    <div class="container">
        <h1>About Us</h1>
        <div class="slider">
            <div class="slide active">
                <h2>Who We Are:</h2>
                <p><?= htmlspecialchars($about['who']) ?></p>
            </div>
            <div class="slide">
                <h2>Our Mission:</h2>
                <p><?= htmlspecialchars($about['mission']) ?></p>
            </div>
            <div class="slide">
                <h2>Our Vision:</h2>
                <p><?= htmlspecialchars($about['vision']) ?></p>
            </div>
        </div>
        <div class="indicators">
            <span class="indicator active" data-slide="0"></span>
            <span class="indicator" data-slide="1"></span>
            <span class="indicator" data-slide="2"></span>
        </div>
    </div>

    <footer>
        
    </footer>
    <script src="about.js"></script>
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