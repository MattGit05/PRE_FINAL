<?php
include '../db_config/dbconn.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

if (!empty($password)) {
    $password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET name=?, email=?, password=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $password, $id);
} else {
    $sql = "UPDATE users SET name=?, email=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);
}

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../user.php?success=User updated");
} else {
    header("Location: ../user.php?error=Failed to update user");
}
?>
