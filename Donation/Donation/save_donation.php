<?php
// Start the session
session_start();

// Include database connection
require_once 'db.php';

// Validate and sanitize inputs
$name = htmlspecialchars($_POST['name']);
$phone = htmlspecialchars($_POST['phone']);
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$amount = intval($_POST['amount']);
$event_id = intval($_POST['event_id']); // Retrieve event ID

// Validate file upload
if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['screenshot'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileTmpName = $file['tmp_name'];

    // Validate file type and size
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if (in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        // Save the file to a directory
        $uploadDir = 'uploads/';
        $fileName = uniqid() . '_' . basename($file['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmpName, $filePath)) {
            // Insert donation into the database
            $sql = "INSERT INTO donations (event_id, name, phone, email, amount, screenshot_path) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isssis", $event_id, $name, $phone, $email, $amount, $filePath);

            if ($stmt->execute()) {
                echo "success";
            } else {
                echo "Error: " . $stmt->error;
            }
        } else {
            echo "Error: Failed to upload file.";
        }
    } else {
        echo "Error: Invalid file type or size.";
    }
} else {
    echo "Error: No file uploaded.";
}
?>