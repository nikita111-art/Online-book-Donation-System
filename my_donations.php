<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_donation";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to view your donations'); window.location.href='login.html';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT id, book_name, author, quantity, book_condition, donated_at, status FROM donations WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$donations = [];
while ($row = $result->fetch_assoc()) {
    $donations[] = $row;
}

$stmt->close();
// Fetch book requests for the current donor
$request_sql = "
    SELECT 
        r.id AS request_id, 
        d.book_name, 
        d.quantity, 
        rec.name AS receiver_name, 
        rec.address, 
        rec.mobile, 
        r.status, 
        r.request_date 
    FROM requests r
    JOIN donations d ON r.donation_id = d.id
    JOIN receiver rec ON r.receiver_id = rec.id
    WHERE d.user_id = ?
";

// DEBUG: Check for errors in query
if (!$request_stmt = $conn->prepare($request_sql)) {
    die("Prepare failed: " . $conn->error);  // This will show you exactly what's wrong
}

$request_stmt->bind_param("i", $user_id);
$request_stmt->execute();
$requests_result = $request_stmt->get_result();

$book_requests = [];
while ($row = $requests_result->fetch_assoc()) {
    $book_requests[] = $row;
}
$request_stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Donated Books</title>
  <style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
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
    color: black;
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
    background-color: #F5E1C0;
}

/* Show Dropdown When Clicked */
.show {
    display: block;
}



    .table-container {
      max-width: 1000px;
      margin-top: 3%;
      margin-left: 15%;
      background: #F5E1C0;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    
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
    h2 {
      text-align: center;
      color: #333;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: #4B2E1F;;
      color: white;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    .status {
      font-weight: bold;
      padding: 5px 10px;
      border-radius: 5px;
    }

    .Pending {
      background-color: #ffeb3b;
      color: #555;
    }

    .Approved {
      background-color: #4CAF50;
      color: white;
    }

    .Rejected {
      background-color: #f44336;
      color: white;
    }

    .btn {
      padding: 6px 10px;
      font-size: 13px;
      border-radius: 4px;
      border: none;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .edit-btn {
      background-color: #4CAF50;
      color: white;
    }

    .edit-btn:hover {
      background-color: #45a049;
    }

    .delete-btn {
      background-color: #f44336;
      color: white;
    }

    .delete-btn:hover {
      background-color: #d32f2f;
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
<div class="table-container">
  <h2>My Donated Books</h2>
  <table>
    <thead>
      <tr>
        <th>Book Name</th>
        <th>Author</th>
        <th>Quantity</th>
        <th>Condition</th>
        <th>Date</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php if (count($donations) > 0): ?>
      <?php foreach ($donations as $book): ?>
        <tr>
          <td><?= htmlspecialchars($book['book_name']) ?></td>
          <td><?= htmlspecialchars($book['author']) ?></td>
          <td><?= (int)$book['quantity'] ?></td>
          <td><?= htmlspecialchars($book['book_condition']) ?></td>
          <td><?= date("d-m-Y", strtotime($book['donated_at'])) ?></td>
          <td><span class="status <?= $book['status'] ?>"><?= $book['status'] ?></span></td>
          <td>
            <a href="donateform.html?id=<?= $book['id'] ?>">
              <button class="btn edit-btn">Edit</button>
            </a>
            <form method="POST" action="backend.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this book?');">
              <input type="hidden" name="donation_id" value="<?= $book['id'] ?>">
              <button type="submit" name="delete_donation" class="btn delete-btn">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="7">No books donated yet.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

 <!-- Receivers Book Request Table -->
<div class="table-container">
  <h2>Receivers Book Request</h2>
  <table>
    <thead>
      <tr>
        <th>Book Name</th>
        <th>Quantity</th>
        <th>Receiver Name</th>
        <th>Address</th>
        <th>Mobile Number</th>
        <th>Request Date</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php if (count($book_requests) > 0): ?>
      <?php foreach ($book_requests as $req): ?>
        <tr>
          <td><?= htmlspecialchars($req['book_name']) ?></td>
          <td><?= (int)$req['quantity'] ?></td>
          <td><?= htmlspecialchars($req['receiver_name']) ?></td>
          <td><?= htmlspecialchars($req['address']) ?></td>
          <td><?= htmlspecialchars($req['mobile']) ?></td>
          <td><?= date("d-m-Y", strtotime($req['request_date'])) ?></td>
          <td><span class="status <?= $req['status'] ?>"><?= $req['status'] ?></span></td>
          <td>
            <?php if ($req['status'] === 'Pending'): ?>
              <form method="POST" action="backend.php" style="display:inline;">
    <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
    <button type="submit" name="approve_request" class="btn edit-btn">Approve</button>
</form>

<form method="POST" action="backend.php" style="display:inline;">
    <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
    <button type="submit" name="reject_request" class="btn delete-btn">Reject</button>
</form>

            <?php else: ?>
              <em>No Action</em>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="8">No requests yet.</td></tr>
    <?php endif; ?>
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
