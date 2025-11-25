<?php
session_start();
include '../db_config/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header('Location: ../login.php?error=' . urlencode('Please fill in all fields'));
        exit;
    }

    $sql = "SELECT id, name, email, password FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['logged_in'] = true;

                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                // FIXED REDIRECT
                header('Location: ../index.php?success=' . urlencode("Welcome back, " . $row['name']));
                exit;

            } else {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header('Location: ../login.php?error=' . urlencode('Invalid email or password'));
                exit;
            }
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header('Location: ../login.php?error=' . urlencode('Invalid email or password'));
            exit;
        }
    } else {
        mysqli_close($conn);
        header('Location: ../login.php?error=' . urlencode('Database error'));
        exit;
    }
} else {
    header('Location: ../login.php?error=' . urlencode('Invalid request method'));
    exit;
}
?>
