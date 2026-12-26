<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    overflow: hidden;
    /* Prevent scrollbars caused by video */
    margin: 0;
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



    .dashboard-wrapper {
      display: flex;
      flex-direction: column;
      gap: 2rem;
      align-items: center;
      animation: fadeIn 1s ease-in-out both;
      margin-top:5%;
    }

    .row {
      display: flex;
      gap: 1.5rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    .card {
      background-color:#F5E1C0;
      border-radius: 18px;
      padding: 2rem 1.2rem;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      text-decoration: none;
      color: #333;
      transition: all 0.3s ease;
      width: 150px;
      opacity: 0;
      transform: translateY(20px);
      animation: popIn 0.8s forwards;
    }

    .card:nth-child(1) { animation-delay: 0.2s; }
    .card:nth-child(2) { animation-delay: 0.4s; }
    .card:nth-child(3) { animation-delay: 0.6s; }
    .card:nth-child(4) { animation-delay: 0.8s; }
    .card:nth-child(5) { animation-delay: 1s; }

    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 16px 30px rgba(0, 0, 0, 0.15);
    }

    .emoji {
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
      transition: transform 0.3s ease;
    }

    .card:hover .emoji {
      transform: rotate(5deg) scale(1.1);
    }

    .label {
      font-size: 1rem;
      font-weight: 600;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    @keyframes popIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 600px) {
      .card {
        width: 120px;
        padding: 1.5rem 1rem;
      }

      .emoji {
        font-size: 2rem;
      }

      .label {
        font-size: 0.9rem;
      }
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

  <div class="dashboard-wrapper">
    <div class="row">
      <a href="Books.php" class="card">
        <div class="emoji">📖</div>
        <div class="label">Books</div>
      </a>
      <a href="Receivers.php" class="card">
        <div class="emoji">📦</div>
        <div class="label">Receiver</div>
      </a>
      <a href="Donors.php" class="card">
        <div class="emoji">🤝</div>
        <div class="label">Donors</div>
      </a>
      <a href="BookR.php" class="card">
        <div class="emoji">📩</div>
        <div class="label">Book Requests</div>
      </a>
      <a href="BookD.php" class="card">
        <div class="emoji">👐</div>
        <div class="label">Book Donations</div>
      </a>
    </div>
    <div class="row">
      <a href="AdContact.php" class="card">
        <div class="emoji">💬</div>
        <div class="label">Contact Us</div>
      </a>
      <a href="ADabout.php" class="card">
        <div class="emoji">👤</div>
        <div class="label">About Us</div>
      </a>
    </div>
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