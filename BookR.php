<?php
session_start();
$conn = new mysqli("localhost", "root", "", "book_donation");

if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle Approve/Reject
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
  $id = intval($_POST['id']);
  $action = $_POST['action'];

  if ($action === "approve") {
    $conn->query("UPDATE book_requests SET status='approved' WHERE id=$id");

    // Update or Insert into requested_books
    $book_sql = "SELECT book_name, author_name FROM book_requests WHERE id=$id";
    $result = $conn->query($book_sql);
    $row = $result->fetch_assoc();

    $book_name = $row['book_name'];
    $author_name = $row['author_name'];

    $check = $conn->prepare("SELECT id FROM requested_books WHERE book_name=? AND author_name=?");
    $check->bind_param("ss", $book_name, $author_name);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      $conn->query("UPDATE requested_books SET request_count = request_count + 1 WHERE book_name='$book_name' AND author_name='$author_name'");
    } else {
      $stmt = $conn->prepare("INSERT INTO requested_books (book_name, author_name) VALUES (?, ?)");
      $stmt->bind_param("ss", $book_name, $author_name);
      $stmt->execute();
      $stmt->close();
    }
    $check->close();
  } elseif ($action === "reject") {
    $conn->query("UPDATE book_requests SET status='rejected' WHERE id=$id");
  }
}

// Fetch pending requests
$result = $conn->query("SELECT * FROM book_requests WHERE status='pending'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book Requests</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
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


  

  

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 1rem;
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
    
      th, td {
      padding: 14px 18px;
      text-align: center;
      border-bottom: 1px solid #eee;
    }

    thead {
      background-color:#4B2E1F;
      color: white;
      font-weight: 600;
    }

  

    tbody tr:hover {
      background-color: #f9f9f9;
    
    }

    .actions {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .btn {
      padding: 0.45rem 1rem;
      font-size: 0.85rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-approve {
      background-color: #22c55e;
      color: white;
    }

    .btn-approve:hover {
      background-color: #16a34a;
    }

    .btn-reject {
      background-color: #ef4444;
      color: white;
    }

    .btn-reject:hover {
      background-color: #dc2626;
    }

    @media (max-width: 600px) {
      th, td {
        padding: 0.7rem 1rem;
      }

      .actions {
        flex-direction: column;
        gap: 0.3rem;
      }

      table {
        min-width: 100%;
      }
    }
  </style>
</head>
<!-- Add this inside your tbody -->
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
  <div class="table-wrapper">
  <div style="width: 80%; margin: 40px auto; background-color: #fff5e6; padding: 15px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
  <h1 style="color: #4B2E1F; text-align: center; margin-top:5px;">Book Requests</h1>
    <table>
      <thead>
        <tr>
          <th>Book Name</th>
          <th>Author</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['book_name']) ?></td>
            <td><?= htmlspecialchars($row['author_name']) ?></td>
            <td>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button class="btn btn-approve" name="action" value="approve">Approve</button>
                <button class="btn btn-reject" name="action" value="reject">Reject</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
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
<?php $conn->close(); ?>
