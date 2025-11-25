<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root {
    --dark-bg: #0f111a;
    --card-bg: rgba(20,20,30,0.95);
    --primary: #00f5ff;
    --accent: #ff00ff;
    --text: #ffffff;
    --hover: #00d8ff;
}

body {
    background: var(--dark-bg);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
    position: relative;
    padding: 20px;
}

/* Animated neon blobs */
.blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.6;
    z-index: 0;
    mix-blend-mode: screen;
}
.blob-1 { width: 500px; height: 500px; background: #00f5ff; top: -100px; left: -150px; animation: blob1Anim 20s infinite alternate ease-in-out;}
.blob-2 { width: 400px; height: 400px; background: #ff00ff; bottom: -100px; right: -100px; animation: blob2Anim 25s infinite alternate ease-in-out;}
.blob-3 { width: 350px; height: 350px; background: #00ff99; top: 20%; left: 50%; animation: blob3Anim 22s infinite alternate ease-in-out;}
@keyframes blob1Anim { 0% { transform: translate(0,0); } 100% { transform: translate(100px,80px); } }
@keyframes blob2Anim { 0% { transform: translate(0,0); } 100% { transform: translate(-80px,-60px); } }
@keyframes blob3Anim { 0% { transform: translate(0,0); } 100% { transform: translate(-60px,100px); } }

/* Floating student */
.student-anim {
    position: absolute;
    left: 5%;
    bottom: 0;
    width: 380px;
    opacity: 0.9;
    animation: floatStudent 6s ease-in-out infinite alternate;
    pointer-events: none;
    z-index: 1;
}
@keyframes floatStudent { 0% { transform: translateY(0px); } 100% { transform: translateY(-25px); } }

/* Login card */
.login-container {
    background: var(--card-bg);
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 0 40px rgba(0,255,255,0.2), 0 0 60px rgba(255,0,255,0.2);
    position: relative;
    z-index: 5;
    max-width: 420px;
    width: 100%;
    animation: fadeUp 0.7s ease forwards;
}
@keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

.login-header {
    text-align: center;
    margin-bottom: 25px;
}
.login-header h3 { color: var(--primary); font-weight: 700; }
.login-header p { color: var(--accent); }

/* Form styles */
.form-label { color: var(--text); font-weight: 600; }
.form-control {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.2);
    color: var(--text);
    border-radius: 10px;
}
.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 10px var(--primary);
    background: rgba(255,255,255,0.1);
    color: var(--text);
}

/* Login button */
.btn-login {
    background: var(--primary);
    color: var(--dark-bg);
    font-weight: 600;
    padding: 12px;
    border-radius: 10px;
    transition: 0.3s;
    border: none;
    box-shadow: 0 5px 15px rgba(0,255,255,0.4);
}
.btn-login:hover {
    background: var(--hover);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,255,255,0.6);
}

a { color: var(--primary); font-weight: 600; }
.alert { border-radius: 12px; }
</style>
</head>
<body>

<!-- Animated blobs -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>


<!-- Login card -->
<div class="login-container">
    <div class="login-header">
        <h3>Student Login</h3>
        <p>Welcome back!</p>
    </div>

    <?php
    if (isset($_GET['error'])) {
        echo '<div class="alert alert-danger">'.htmlspecialchars($_GET['error']).'</div>';
    }
    ?>

    <form action="auth_crud/login_process.php" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-login">Login</button>
        </div>
    </form>

    <div class="text-center mt-3">
       <p class="mb-0" style="color: white; text-decoration: none;">
    Don't have an account? <a href="register.php"  style=" text-decoration: none;">Register here</a>
</p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
