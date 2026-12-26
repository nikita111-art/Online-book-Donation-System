<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_donation";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $donation_id = $_GET['id'];
    $sql = "SELECT * FROM donations WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $donation_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            'id' => $row['id'],
            'book_name' => $row['book_name'],
            'author' => $row['author'],
            'condition' => strtolower($row['book_condition']),
            'quantity' => $row['quantity'],
            'donor_name' => $row['donor_name'],
            'donor_email' => $row['donor_email'],
            'donor_phone' => $row['donor_phone'],
            'location' => $row['location']
        ]);
    } else {
        echo json_encode(["error" => "No record found"]);
    }

    $stmt->close();
}
$conn->close();
?>
