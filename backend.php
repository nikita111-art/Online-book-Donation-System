<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_donation";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// User Registration
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    
    if ($stmt->execute()) {
        echo "<script>alert('Thank you for registration! Now you can login successfully!'); window.location.href = 'login.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// User Login
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            // echo $_SESSION['user_name'];
            echo "<script>alert('Thank you for Login!Now you can donate books...'); window.location.href = 'home.php';</script>";
        } else {
            echo "Invalid password";
        }
    } else {
        echo "No account found";
    }
    $stmt->close();
}

// Book Donation
// Book Donation - Insert or Update
if (isset($_POST['donate_book'])) {
    $user_id = $_SESSION['user_id'] ?? 0;
    $donation_id = $_POST['donation_id'] ?? ''; // Capture donation ID for editing
    $donor_name = $_POST['donor_name'];
    $donor_email = $_POST['donor_email'];
    $donor_phone = $_POST['donor_phone'];
    $book_name = $_POST['book_name'];
    $author = $_POST['author'];
    $condition = $_POST['condition'];
    $location = $_POST['location'];
    $quantity = $_POST['quantity'] ?? 1;
    $status = 'Pending';

    if (!empty($donation_id)) {
        // **Update existing donation**
        $stmt = $conn->prepare("UPDATE donations SET donor_name=?, donor_email=?, donor_phone=?, book_name=?, author=?, book_condition=?, location=?, quantity=?, status=? WHERE id=?");
        $stmt->bind_param("sssssssssi", $donor_name, $donor_email, $donor_phone, $book_name, $author, $condition, $location, $quantity, $status, $donation_id);
        $message = "Donation details updated successfully!";
    } else {
        // **Insert new donation**
        $stmt = $conn->prepare("INSERT INTO donations (user_id, donor_name, donor_email, donor_phone, book_name, author, book_condition, location, quantity, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssssis", $user_id, $donor_name, $donor_email, $donor_phone, $book_name, $author, $condition, $location, $quantity, $status);
        $message = "Thank you for donating! You will get a Seeker soon...";
    }

    if ($stmt->execute()) {
        echo "<script>alert('$message'); window.location.href = 'home.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Delete Book Donation
if (isset($_POST['delete_donation'])) {
    $id = $_POST['donation_id'];

    $stmt = $conn->prepare("DELETE FROM donations WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION['user_id']);

    if ($stmt->execute()) {
        echo "<script>alert('Book has been deleted...'); window.location.href = 'my_donations.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Contact Us
if (isset($_POST['contact_us'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject=$_POST['subject'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contact (name, email,subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Thank you to contact us!'); window.location.href = 'home.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Approve a request
if (isset($_POST['approve_request']) && isset($_POST['request_id'])) {
    $request_id = $_POST['request_id'];
    $stmt = $conn->prepare("UPDATE requests SET status = 'Approved' WHERE id = ?");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $stmt->close();
    header("Location: my_donations.php");
    exit();
}

// Reject a request
if (isset($_POST['reject_request']) && isset($_POST['request_id'])) {
    $request_id = $_POST['request_id'];
    $stmt = $conn->prepare("UPDATE requests SET status = 'Rejected' WHERE id = ?");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $stmt->close();
    header("Location: my_donations.php");
    exit();
}

if (isset($_POST['delete_donor'])) {
    $user_id = $_POST['user_id'];

    // First delete related donations
    $conn->query("DELETE FROM donations WHERE user_id = $user_id");

    // Then delete user
    $conn->query("DELETE FROM users WHERE id = $user_id");

    header("Location: donors_list.php"); // Update this to your actual page
    exit();
}

//Update Contact info
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $conn->prepare("REPLACE INTO site_info (id, address, phone, email, working_hours) VALUES (1, ?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['address'], $_POST['phone'], $_POST['email'], $_POST['hours']);

    if ($stmt->execute()) {
        echo "<script>alert('Contact Information updated successfully!'); window.location.href='AdContact.php';</script>";
    } else {
        echo "Failed to update: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
