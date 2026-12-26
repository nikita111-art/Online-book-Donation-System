<?php
session_start();
$conn = new mysqli("localhost", "root", "", "book_donation");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $who = $_POST['who'];
    $mission = $_POST['mission'];
    $vision = $_POST['vision'];

    $stmt = $conn->prepare("UPDATE about_us SET content = ? WHERE section = ?");

    $stmt->bind_param("ss", $content, $section);

    $section = "who"; $content = $who; $stmt->execute();
    $section = "mission"; $content = $mission; $stmt->execute();
    $section = "vision"; $content = $vision; $stmt->execute();

    $stmt->close();
    echo "<script>alert('About Us updated successfully!'); window.location.href = 'ADabout.php';</script>";
    exit;
}
// Fetch current About Us content
$about = ['who' => '', 'mission' => '', 'vision' => ''];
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
  <title>Edit About Us (3 Parts)</title>
  <style>
    * {
    margin : 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    
}

.signup {
    background-color: #F5E1C0;
    color: black;
    outline: none;
    border: none;
    border-radius: 5px;
    font-size: 10px;
    cursor: pointer;
    padding: 8px;
    margin-left: 7px;
}

.video-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: -1;
    /* Keeps video behind other content */
}

#bg-video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    /* Ensures video covers entire area */
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(41, 28, 28, 0.7);
    /* Semi-transparent background */
    padding: 1rem 2rem;
    position: relative;
    z-index: 1;
    /* Layers header above the video */
}

.logo {
    color: #ffffff;
    font-size: 1.5rem;
    font-weight: bold;
}

nav {
    display: flex;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
    /* Space between items */
}

.nav-links li {
    display: inline;
}

.nav-links a {
    color: #ffffff;
    text-decoration: none;
    font-size: 1rem;
    padding: 0.5rem 1rem;
    /* Add some padding for better hit area */
    transition: background-color 0.3s;
    /* Smooth transition */
}

.nav-links a:hover {
    background-color: #555;
    /* Change background on hover */
    border-radius: 5px;
    /* Rounded corners */
}




/* Navbar Container */
.navbar {
    position: relative;
    display: inline-block;
}

/* Profile Button */
.dropbtn {
    background-color: #007BFF;
    color: white;
    padding: 12px 18px;
    border: none;
    cursor: pointer;
    font-size: 16px;
    border-radius: 5px;
}

/* Dropdown Menu Styling */
.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: white;
    min-width: 160px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    border-radius: 5px;
    z-index: 100;
    overflow: hidden;
}

/* Dropdown Menu Items */
.dropdown-content a {
    color: black;
    padding: 12px 15px;
    text-decoration: none;
    display: block;
    font-size: 14px;
    border-bottom: 1px solid #ddd;
}

/* Remove Border for Last Item */
.dropdown-content a:last-child {
    border-bottom: none;
}

/* Hover Effect */
.dropdown-content a:hover {
    background-color: #f1f1f1;
}

/* Show Dropdown When Clicked */
.show {
    display: block;
}


    .container {
      max-width: 700px;
      margin-top : 3%;
      margin-left : 25%;
      background-color: #F5E1C0;
      border-radius: 16px;
      padding: 35px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      animation: fadeInTable 0.8s ease;
    }

    @keyframes fadeInTable {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
      font-size: 28px;
    }

    label {
      font-weight: 600;
      color: #34495e;
      font-size: 15px;
      display: block;
      margin-bottom: 8px;
    }

    textarea {
      width: 100%;
      padding: 14px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 15px;
      resize: none;
      margin-bottom: 25px;
      background-color: #fdfdfd;
      transition: border-color 0.3s ease;
    }

    textarea:focus {
      border-color: #3498db;
      outline: none;
    }

    .btn {
      display: block;
      width: 100%;
      background: #4B2E1F;
      color: white;
      padding: 14px;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    
  </style>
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
            <li><a href="Admin_homepage.php">Dashboard</a></li>
                <li><a href="Books.php">Books</a></li>
                <li><a href="Receivers.php">Receiver</a></li>
                <li><a href="Donors.php">Donors</a></li>
                <li><a href="BookR.php">Book Request</a></li>
                <li><a href="BookD.php">Book Donations</a></li>
                <li><a href="AdContact.php">Contact Us</a></li>
                <li><a href="ADabout.php">About Us</a></li>
  </ul>
            <div class="navbar">
                <button class="dropbtn" onclick="toggleDropdown()">
                Hi, <?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : "Guest"; ?>
                </button>
                <div class="dropdown-content" id="dropdownMenu">
                <a href="logout.php">Logout</a>
                </div>           
            </div>

        </nav>
    </header>

 

  <div class="container">
    <h2>Update About Us Information</h2>

    <form action="ADabout.php" method="POST">
      <label for="who">📘 Who We Are</label>
      <textarea id="who" name="who" rows="4" placeholder="Write about who you are..."><?= htmlspecialchars($about['who']) ?></textarea>

      <label for="mission">🎯 Our Mission</label>
      <textarea id="mission" name="mission" rows="4" placeholder="Write your mission..."><?= htmlspecialchars($about['mission']) ?></textarea>

      <label for="vision">🌍 Our Vision</label>
      <textarea id="vision" name="vision" rows="4" placeholder="Write your vision..."><?= htmlspecialchars($about['vision']) ?></textarea>

      <button class="btn" type="submit" name="submit">Update Information</button>
    </form>
  </div>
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
