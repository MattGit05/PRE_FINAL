<?php
session_start();
include '../../db_config/dbconn.php';

// Protect page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $age = $_POST['age'] ?? '';

    // Validate input
    if (empty($id) || empty($first_name) || empty($last_name) || empty($age)) {
        header("Location: ../index.php?error=Please fill in all fields");
        exit();
    }

    // Prepare and execute update
    $stmt = $conn->prepare("UPDATE students SET first_name = ?, last_name = ?, age = ? WHERE id = ?");
    $stmt->bind_param("ssii", $first_name, $last_name, $age, $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: ../../index.php?success=Student updated successfully");
        exit();
    } else {
        $stmt->close();
        header("Location: ../index.php?error=Failed to update student");
        exit();
    }
} else {
    // Invalid access
    header("Location: ../index.php");
    exit();
}
?>
