<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = "Admin"; // Assuming the admin is uploading
    $title = $conn->real_escape_string($_POST['blogTitle']);
    $description = $conn->real_escape_string($_POST['blogContent']);

    // Handle image upload
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["blogImage"]["name"]);
    move_uploaded_file($_FILES["blogImage"]["tmp_name"], $target_file);

    // Insert into database (Updated column names)
    $sql = "INSERT INTO blogs (name, title, description, image) 
            VALUES ('$name', '$title', '$description', '$target_file')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Blog uploaded successfully!";
        header("Location: manage_blog.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
?>
