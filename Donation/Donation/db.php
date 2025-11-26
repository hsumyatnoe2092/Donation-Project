<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "DonationManagement";

try {
   
    $conn = new mysqli($host, $username, $password, $database);

    // Check for connection errors
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }

} catch (Exception $e) {
   
    error_log($e->getMessage(), 3, "errors.log");

    // Display a user-friendly error message
    die("We're currently experiencing technical difficulties. Please try again later.");
}


?>

