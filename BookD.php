<?php
// Start session and connect to the database
session_start();
$host = "localhost";
$user = "root";
$password = "";
$database = "book_donation";
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle approval or rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donation_id = $_POST['donation_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $status = 'Approved';
    } elseif ($action === 'reject') {
        $status = 'Rejected';
    }

    $stmt = $conn->prepare("UPDATE donations SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $donation_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch all pending donations
$result = $conn->query("SELECT * FROM donations WHERE status = 'Pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Approval Table</title>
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



    h2 {
      text-align: center;
      color: #333;
    }

    table {
      width: 90%;
     margin-top : 2%;
     margin-left : 5%;
      border-collapse: collapse;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background:#F5E1C0 ;
     
     
      overflow-x: auto;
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
  }

    th, td {
      padding: 14px 18px;
      text-align: center;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color:#4B2E1F;
      color: white;
      font-weight: 600;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .btn {
      padding: 6px 14px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .approve {
      background-color: #4CAF50;
      color: white;
    }

    .approve:hover {
      background-color: #45a049;
    }

    .reject {
      background-color: #f44336;
      color: white;
    }

    .reject:hover {
      background-color: #da190b;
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


    <div style="width: 80%; margin: 40px auto; background-color: #fff5e6; padding: 15px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <h1 style="color: #4B2E1F; text-align: center; margin-top:5px;">Book Donations</h1>
  <table>
    <thead>
      <tr>
        <th>Book Name</th>
        <th>Author Name</th>
        <th>Condition</th>
        <th>Quantity</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['book_name']) ?></td>
          <td><?= htmlspecialchars($row['author']) ?></td>
          <td><?= htmlspecialchars($row['book_condition']) ?></td>
          <td><?= htmlspecialchars($row['quantity']) ?></td>
          <td>
            <form method="post" style="display:inline;">
              <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
              <button class="btn approve" type="submit" name="action" value="approve">Approve</button>
            </form>
            <form method="post" style="display:inline;">
              <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
              <button class="btn reject" type="submit" name="action" value="reject">Reject</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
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

<?php
$conn->close();
?>
