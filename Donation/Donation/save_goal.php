<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the goal amount and sanitize it
    $goal_amount = isset($_POST['goalAmount']) ? trim($_POST['goalAmount']) : '';


    // Check if the amount is a valid number
    if (!is_numeric($goal_amount) || $goal_amount <= 0) {
        echo "Invalid amount"; // Error message
        exit; // Stop script execution
    }

    // Convert to a proper decimal format (optional)
    $goal_amount = floatval($goal_amount);

    // Insert or update the goal in the database
    $sql = "INSERT INTO goals (goal_amount, updated_at) VALUES (?, NOW())
            ON DUPLICATE KEY UPDATE goal_amount = VALUES(goal_amount), updated_at = NOW()";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("d", $goal_amount); // "d" for double/decimal values

    if ($stmt->execute()) {
        header("Location: admin.php"); // Redirect back without displaying a message
        exit();
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
