<?php
require_once 'config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $email = $_POST['email'];
        $status = $_POST['status'];

        $stmt = $conn->prepare("UPDATE donations SET payment_status = ? WHERE email = ?");
        if ($stmt->execute([$status, $email])) {
            echo "success";
        } else {
            throw new Exception("Failed to update status");
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>