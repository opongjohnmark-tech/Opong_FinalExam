<?php
session_start();
require 'db_connect.php';

$message = "";
$register_success = ""; 
$action = $_POST['action'] ?? "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

   if ($action === 'login') {
        $email = strtolower(trim($_POST['email']));
        $password = $_POST['password'];

        if (strtolower($email) === "john@gmail.com") {
            $message = "This account is not allowed.";
            goto end_post;
        }

        // SIMPLE ADMIN LOGIN
        if ($email === "admin" && $password === "admin") {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = "Admin";
            $_SESSION['user'] = [
                'fullname' => 'Admin',
                'email' => 'admin',
                'role' => 'admin'
            ];

            // FIXED: Redirect admin to admin.php
            header("Location: admin.php");
            exit();
        }

        // USER LOGIN
        $stmt = $conn->prepare("SELECT id, fullname, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $row = $res->fetch_assoc();
            $db_pass = $row['password'];
            $valid = false;

            if ($db_pass === $password) $valid = true;
            if (md5($password) === $db_pass) $valid = true;
            if (password_verify($password, $db_pass)) $valid = true;

            if ($valid) {
                $_SESSION['user'] = [
                    'fullname' => $row['fullname'],
                    'email'    => $row['email'],
                    'role'     => $row['role']
                ];
                header("Location:index.php");
                exit();
            } else {
                $message = "Invalid email or password!";
            }
        } else {
            $message = "User not found!";
        }

        if ($stmt) $stmt->close();
    }

    // =========================
    // CREATE ACCOUNT / REGISTER
    // =========================
    if ($action === 'register') {
        $fullname = trim($_POST['fullname']);
        $email    = strtolower(trim($_POST['email']));
        $password = $_POST['password'];

        if (strtolower($email) === "john@gmail.com") {
            $message = "This email is not allowed.";
            goto end_post;
        }

        if (empty($fullname) || empty($email) || empty($password)) {
            $message = "Please fill all fields.";
            goto end_post;
        }

        if (!preg_match('/^[a-zA-Z]+$/', $fullname)) {
            $message = "Full name can contain letters only, no spaces.";
            goto end_post;
        }

        if (strlen($fullname) < 2) {
            $message = "Full name is too short to be valid.";
            goto end_post;
        }

        if (preg_match('/(.)\1{2,}/', $fullname)) {
            $message = "Full name looks invalid (too many repeated letters).";
            goto end_post;
        }

        if (!preg_match('/[aeiouAEIOU]/', $fullname)) {
            $message = "Full name must contain at least one vowel.";
            goto end_post;
        }

        if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
            $message = "Please enter a valid Gmail address.";
            goto end_post;
        }

        if (strlen($password) < 6 || strlen($password) > 20) {
            $message = "Password must be between 6 and 20 characters.";
            goto end_post;
        }

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $message = "Email already exists!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer';
            $stmt_insert = $conn->prepare("INSERT INTO users (fullname, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt_insert->bind_param("ssss", $fullname, $email, $hashed, $role);
            if ($stmt_insert->execute()) {
                $register_success = "Account created successfully! Please login.";
            } else {
                $message = "Error creating account!";
            }
            if ($stmt_insert) $stmt_insert->close();
        }

        if ($stmt) $stmt->close();
    }
}
end_post:
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login / Register</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: Poppins, sans-serif;
        background:#1a1a1a;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        margin:0;
        color:white;
    }
    .container {
        width:380px;
        padding:30px;
        background:#333;
        border-radius:12px;
        box-shadow:0 6px 20px rgba(0,0,0,0.3);
        text-align:center;
        position:relative;
    }
    .close-x {
        position:absolute;
        top:12px;
        right:14px;
        color:white;
        font-size:24px;
        text-decoration:none;
    }
    h2 { margin-bottom:20px; }
    input {
        width:100%;
        padding:12px;
        margin:10px 0;
        border-radius:6px;
        border:none;
        box-sizing:border-box;
    }
    .btn {
        width:100%;
        padding:12px;
        margin-top:15px;
        border:none;
        border-radius:6px;
        background:#FF4B00;
        color:white;
        font-weight:600;
        cursor:pointer;
    }
    .toggle-text {
        margin-top:15px;
        color:#ccc;
        cursor:pointer;
    }
    .message {
        margin-top:15px;
        color:#FF6666;
        font-weight:500;
    }
    .warning {
        color:#FF6666;
        font-size:14px;
        margin-top:-8px;
        margin-bottom:8px;
        display:none;
        text-align:left;
    }
    /* Highlight only "Create one" */
    .highlight {
        color: #FF4B00;
        font-weight: 700;
        text-decoration: underline;
        cursor: pointer;
    }
</style>
</head>
<body>

<div class="container">
    <a href="index.php" class="close-x" title="Back to home">✕</a>

    <h2 id="formTitle">Login</h2>

    <!-- LOGIN FORM -->
    <form method="POST" id="loginForm" autocomplete="off">
        <input type="hidden" name="action" value="login">
        <input type="text" name="email" placeholder="Username / Email" required autocomplete="new-password">
        <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
        <button class="btn" type="submit">Login</button>

        <?php if($message && $action==='login'): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
    </form>

    <!-- REGISTER FORM -->
    <form method="POST" id="registerForm" style="display:none;" autocomplete="off">
        <input type="hidden" name="action" value="register">

        <input type="text" name="fullname" placeholder="Full Name" required autocomplete="off">
        <div id="fullnameWarning" class="warning">
            Full name must be letters only, at least 2 letters, contain at least one vowel, no spaces, no repeated letters.
        </div>

        <input type="email" name="email" placeholder="Email" required autocomplete="new-password" id="emailInput">
        <div id="emailWarning" class="warning">Please enter a valid Gmail address.</div>

        <input type="password" name="password" placeholder="Password" required autocomplete="new-password" id="passwordInput">
        <div id="passwordWarning" class="warning">Password must be between 6 and 20 characters.</div>

        <button class="btn" type="submit">Create Account</button>

        <?php if($register_success): ?>
            <div class="message"><?= htmlspecialchars($register_success) ?></div>
        <?php elseif($message && $action==='register'): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
    </form>

    <!-- TOGGLE FORM TEXT WITH "Create one" HIGHLIGHTED -->
    <div class="toggle-text" id="toggleForm">
        Don't have an account? <span class="highlight">Create one</span>
    </div>
</div>

<script>
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const toggleText = document.getElementById('toggleForm');
const formTitle = document.getElementById('formTitle');

toggleText.onclick = () => {
    const messages = document.querySelectorAll('.message');
    messages.forEach(msg => msg.style.display = 'none');

    if (loginForm.style.display !== "none") {
        loginForm.style.display = "none";
        registerForm.style.display = "block";
        formTitle.innerText = "Create Account";
        toggleText.innerHTML = 'Already have an account? <span class="highlight">Login</span>';
    } else {
        loginForm.style.display = "block";
        registerForm.style.display = "none";
        formTitle.innerText = "Login";
        toggleText.innerHTML = 'Don\'t have an account? <span class="highlight">Create one</span>';
    }
};
</script>

</body>
</html>
