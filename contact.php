<?php
session_start();
$conn = new mysqli("localhost", "root", "", "book_donation");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$contactData = ["address" => "", "phone" => "", "email" => "", "working_hours" => ""];

$result = $conn->query("SELECT * FROM site_info WHERE id = 1");
if ($result && $result->num_rows > 0) {
    $contactData = $result->fetch_assoc();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="shortcut icon" href="logo.jpeg" type="image/x-icon">
    <link rel="stylesheet" href="contact.css">
    <title>Donor Contact Us | Online Book Donation</title>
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
        <!-- Contact Form Section -->
        <div class="contact-form">
            <h2>Contact Us</h2>
            <form action="backend.php" method="POST">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>


                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required>

                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit" name="contact_us">Send Message</button>
            </form>
        </div>

        <!-- Reach Us Section -->
        <div class="reach-us">
            <h2>Reach Us</h2>
            <p><strong>📍 Address:</strong></p>
            <p><?= htmlspecialchars($contactData['address']) ?></p>

            <p><strong>📞 Phone:</strong></p>
            <p><?= htmlspecialchars($contactData['phone']) ?></p>

            <p><strong>📧 Email:</strong></p>
            <p><?= htmlspecialchars($contactData['email']) ?></p>

            <p><strong>⏰ Working Hours:</strong></p>
            <p><?= htmlspecialchars($contactData['working_hours']) ?></p>
            <!-- <p>Saturday - Sunday: 10:00 AM - 10:00 PM</p> -->

            <div class="map">
                <h3>Find Us on the Map:</h3>
                <!-- Embedded Google Map (You can replace the iframe src with your actual map) -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509431!2d144.95565141531656!3d-37.81732397975178!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf577b64dc3ff6880!2sFederation%20Square!5e0!3m2!1sen!2sau!4v1603174485180!5m2!1sen!2sau"
                    width="100%" height="200" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false"
                    tabindex="0"></iframe>
            </div>
        </div>
    </div>
</body>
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
</html>