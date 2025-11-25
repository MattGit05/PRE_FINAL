<?php
session_start();
require 'db_config/dbconn.php'; // adjust path if needed

// Protect page
if (!isset($_SESSION['user_name'])) {
    header("Location: register.php");
    exit();
}

// Check if 'id' is provided via POST
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: user.php?success=User deleted successfully");
        exit();
    } else {
        echo "Error deleting user: " . $conn->error;
    }
} else {
    // No ID provided
    header("Location: user.php?error=No user ID provided");
    exit();
}
?>
