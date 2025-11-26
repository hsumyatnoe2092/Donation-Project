<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "DonationManagement");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Collect form data
$name = $_POST['name'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

// Handle file upload
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$image_path = null;
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $image_name = $_FILES['file']['name'];
    $image_tmp_name = $_FILES['file']['tmp_name'];
    $target_file = $target_dir . basename($image_name);

    if (move_uploaded_file($image_tmp_name, $target_file)) {
        $image_path = $target_file;
    }
}

// Insert data into database
$stmt = $conn->prepare("INSERT INTO posts (name, subject, message, image_path) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("ssss", $name, $subject, $message, $image_path);

if ($stmt->execute()) {
    // Redirect to blog.php
    header("Location: index.php");
    exit(); // Ensure no further code is executed after the redirect
} else {
    die("Execution Error: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>
