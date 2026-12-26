<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_donation";

// Connect to Database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Please log in to update your profile.");
}

$user_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

// Fetch existing user details
$sql = "SELECT users.name, users.email, donations.donor_name, donations.location, donations.donor_phone
        FROM users 
        LEFT JOIN donations ON users.id = donations.user_id
        WHERE users.id = '$user_id' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $name = $row['name'];
    $email = $row['email'];
    $donor_name = $row['donor_name'] ?? $name;
    $location = $row['location'] ?? '';
    $phone = $row['donor_phone'] ?? '';
} else {
    die("User not found.");
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $updated_name = $_POST['name'];
    $updated_email = $_POST['email'];
    $updated_password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : "";
    $updated_donor_name = $_POST['donor_name'];
    $updated_location = $_POST['location'];
    $updated_phone = $_POST['phone'];

    // Update users table
    $update_user_sql = "UPDATE users SET name='$updated_name', email='$updated_email' 
                        WHERE id='$user_id'";

    if (!empty($updated_password)) {
        $update_user_sql = "UPDATE users SET name='$updated_name', email='$updated_email', password='$updated_password' 
                            WHERE id='$user_id'";
    }

    // Update donations table
    $update_donation_sql = "UPDATE donations SET donor_name='$updated_donor_name', location='$updated_location', donor_phone='$updated_phone' 
                            WHERE user_id='$user_id'";

    if ($conn->query($update_user_sql) === TRUE && $conn->query($update_donation_sql) === TRUE) {
        $success_message = "Profile updated successfully!";
        echo "<script>alert('Profile updated successfully!'); window.location.href = 'home.php';</script>";
    } else {
        $error_message = "Error updating profile: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Update Profile | Online Book Donation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #4B2E1F;
            padding: 20px;
        }
        .container {
            max-width: 400px;
            background: #F5E1C0;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: auto;
        }
        h2 {
            text-align: center;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #4B2E1F;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
      
        .success {
            color: green;
            text-align: center;
            margin-top: 10px;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Profile</h2>
    <?php if (!empty($success_message)) echo "<p class='success'>$success_message</p>"; ?>
    <?php if (!empty($error_message)) echo "<p class='error'>$error_message</p>"; ?>
    
    <form method="POST">
        <label for="name">Full Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

        <label for="password">New Password (leave blank to keep the same):</label>
        <input type="password" name="password">

        <hr>
        <h3>Donation Details</h3>

        <label for="donor_name">Donor Name:</label>
        <input type="text" name="donor_name" value="<?php echo htmlspecialchars($donor_name); ?>" required>

        <label for="location">Address:</label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>" required>

        <label for="phone">Phone Number:</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>

        <button type="submit">Update Profile</button>
    </form>
</div>

</body>
</html>
