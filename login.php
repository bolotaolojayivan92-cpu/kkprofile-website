<?php
session_start();

/* ---------- SAFE ALERT FUNCTION ---------- */
if (!function_exists('alertMessage')) {
    function alertMessage() {
        if (isset($_SESSION['flashMsg'])) {
            echo '<div class="alert-box">'.$_SESSION['flashMsg'].'</div>';
            unset($_SESSION['flashMsg']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SK Kagawasan Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
/* RESET */
* { margin:0; padding:0; box-sizing:border-box; }

/* BODY */
body {
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: url('download.jfif') center/cover fixed;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 150px 15px 30px;
    overflow-x: hidden;
}

/* OVERLAY */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.35);
    backdrop-filter: blur(10px);
    z-index: -1;
}

/* ==========================
   GLASS NAVBAR
========================== */
header {
    position: fixed;
    top: 15px;
    left: 50%;
    transform: translateX(-50%);
    width: calc(100% - 30px);
    max-width: 1100px;
    padding: 14px 24px;
    border-radius: 25px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 35px rgba(0,0,0,0.25);
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    z-index: 100;
    overflow: hidden;
}

header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,255,153,0.15), rgba(102,204,255,0.15));
    filter: blur(60px);
    z-index: 0;
    pointer-events: none;
}

/* NAVBAR TITLE */
.nav-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #00ff99;
    text-shadow: 0 0 6px #00ff99, 0 0 12px rgba(0,255,153,0.5);
    z-index: 1;
}

/* NAVBAR LINKS */
.header-links {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    z-index: 1;
    justify-content: center;
    width: 100%;
}

.header-links a {
    display: inline-block;
    width: 160px;
    text-align: center;
    padding: 12px 0;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1rem;
    color: #000;
    background: linear-gradient(135deg, #00ff99, #66ccff);
    box-shadow: 0 5px 18px rgba(0,0,0,0.25);
    text-decoration: none;
    transition: 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.header-links a:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 8px 25px rgba(0,0,0,0.35);
}

/* ==========================
   GLASS LOGIN FORM
========================== */
.glass-wrapper {
    width: 100%;
    max-width: 420px;
    padding: 40px 30px;
    border-radius: 25px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 35px rgba(0,0,0,0.25);
    animation: fadeUp 0.9s ease forwards;
    margin: 0 10px 50px 10px;
    position: relative;
    overflow: hidden;
}

.glass-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,255,153,0.2), rgba(102,204,255,0.2));
    filter: blur(60px);
    z-index: 0;
    pointer-events: none;
}

h4 {
    text-align: center;
    font-size: clamp(1.5rem, 5vw, 2rem);
    font-weight: 800;
    margin-bottom: 30px;
    color: #fff;
    position: relative;
    z-index: 1;
    text-shadow: 0 3px 15px rgba(0,0,0,0.5);
    letter-spacing: 1px;
}

/* FORM GROUP */
.form-group {
    position: relative;
    margin-bottom: 22px;
    z-index: 1;
}

.form-group input {
    width: 100%;
    padding: 14px 14px;
    font-size: 1rem;
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,0.4);
    background: rgba(255,255,255,0.2);
    color: #fff;
    transition: 0.3s ease, box-shadow 0.3s ease, border 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #00ff99;
    box-shadow: 0 6px 20px rgba(0,255,153,0.35);
    background: rgba(255,255,255,0.25);
}

.form-group label {
    position: absolute;
    top: 14px;
    left: 14px;
    font-size: 0.95rem;
    color: rgba(255,255,255,0.7);
    pointer-events: none;
    transition: 0.2s ease, transform 0.4s ease;
    background: transparent;
    padding: 0 6px;
}

.form-group input:focus + label,
.form-group input:not(:placeholder-shown) + label {
    top: -10px;
    font-size: 0.8rem;
    color: #00ff99;
}

/* INPUT GROUP PASSWORD TOGGLE */
.input-group button {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #fff;
    font-size: 1.1rem;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.input-group button:hover { transform: scale(1.3); }

/* ALERT */
.alert-box {
    background: rgba(255,193,7,0.7);
    color: #000;
    padding: 10px;
    border-radius: 12px;
    margin-bottom: 16px;
    text-align: center;
    font-weight: 600;
    z-index: 1;
}

/* SIGN IN BUTTON */
.glass-wrapper button[type="submit"] {
    width: 100%;
    padding: 14px 0;
    margin-top: 18px;
    border-radius: 30px;
    border: none;
    font-size: 1.05rem;
    font-weight: 700;
    cursor: pointer;
    background: linear-gradient(135deg, #00ff99, #66ccff);
    color: #000;
    box-shadow: 0 5px 18px rgba(0,0,0,0.25);
    transition: 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    z-index: 1;
}

.glass-wrapper button[type="submit"]:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 8px 25px rgba(0,0,0,0.35);
}

/* ANIMATIONS */
@keyframes fadeUp { from { opacity:0; transform: translateY(25px);} to { opacity:1; transform:none; } }

/* RESPONSIVE */
@media (max-width: 768px) {
    body { padding: 160px 15px 30px; }
    .glass-wrapper { width: 100%; max-width: 95%; padding: 30px 20px; }
    header { flex-direction: column; gap: 6px; }
    .header-links { justify-content: center; width: 100%; }
    .header-links a { width: 100%; max-width: 95%; font-size: 0.95rem; padding: 10px 0; }
}

@media (max-width: 480px) {
    body { padding: 160px 10px 30px; }
    .glass-wrapper { padding: 25px 15px; }
    h4 { font-size: 1.4rem; }
    .nav-title { font-size: 1.2rem; }
    .header-links a {
        width: 120px;
        font-size: 0.85rem;
        padding: 8px 0;
    }
}
</style>
</head>
<body>

<header>
    <div class="nav-title">SK KAGAWASAN</div>
    <div class="header-links">
        <a href="index.php">Home</a>
        <a href="kk_form.php">KK Profile Form</a>
    </div>
</header>

<div class="glass-wrapper">
    <?php alertMessage(); ?>
    <h4><i class="bi bi-shield-lock-fill me-2"></i>SK Kagawasan (Authorized Council)</h4>

    <form action="login-code.php" method="POST" autocomplete="off">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username" required>
            <label>Username</label>
        </div>

        <div class="form-group input-group">
            <input type="password" id="passwordInput" name="password" placeholder="Password" required>
            <label>Password</label>
            <button type="button" id="togglePassword">
                <i class="bi bi-eye-slash" id="eyeIcon"></i>
            </button>
        </div>

        <button type="submit" name="LoginBtn">Sign In</button>
    </form>
</div>

<script>
// PASSWORD TOGGLE
const togglePassword = document.querySelector('#togglePassword');
const passwordInput = document.querySelector('#passwordInput');
const eyeIcon = document.querySelector('#eyeIcon');

togglePassword.addEventListener('click', () => {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;
    eyeIcon.classList.toggle('bi-eye');
    eyeIcon.classList.toggle('bi-eye-slash');
});
</script>

</body>
</html>
