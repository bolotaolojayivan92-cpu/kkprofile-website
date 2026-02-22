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
<title>Submission Successful</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* RESET */
* { margin:0; padding:0; box-sizing:border-box; }

/* BODY - MATCH LOGIN.PHP BACKGROUND */
body {
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: url('download.jfif') center/cover fixed; /* same as login.php */
    display: flex;
    justify-content: center;
    align-items: flex-start; /* same vertical alignment as login.php */
    padding: 150px 15px 30px; /* match login.php spacing */
    overflow-x: hidden;
}

/* OVERLAY */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.35); /* subtle dark overlay */
    backdrop-filter: blur(10px);   /* blur effect */
    z-index: -1;
}

/* GLASS CARD */
.glass-wrapper {
    width: 90%;
    max-width: 500px;
    padding: 60px 40px;
    border-radius: 30px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 35px rgba(0,0,0,0.25);
    text-align: center;
    position: relative;
    overflow: hidden;
    animation: fadeUp 0.9s ease forwards;
}

/* SUCCESS ICON - PROFESSIONAL DESIGN */
.success-icon {
    font-size: 6rem;
    color: #00ff99;
    margin-bottom: 20px;
    animation: iconPop 1s ease forwards;
    text-shadow: 0 0 20px #00ff99, 0 0 40px #00ff99, 0 0 60px #66ccff;
}

/* SUCCESS TEXT */
.success-text {
    font-size: 2.5rem;
    font-weight: 800;
    color: #00ff99;
    text-shadow: 0 0 10px #00ff99, 0 0 20px #66ccff;
    animation: textGlow 2s infinite alternate;
    line-height: 1.4;
}

/* BACK BUTTON */
a {
    display: inline-block;
    margin-top: 35px;
    padding: 16px 40px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 1.2rem;
    color: #000;
    background: linear-gradient(135deg,#00ff99,#66ccff);
    text-decoration: none;
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
    transition: 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

a:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 12px 40px rgba(0,0,0,0.4);
}

/* ALERT BOX */
.alert-box {
    background: rgba(255,193,7,0.9);
    color: #000;
    padding: 12px 15px;
    border-radius: 14px;
    margin-bottom: 22px;
    font-weight: 700;
    font-size: 1rem;
}

/* ANIMATIONS */
@keyframes iconPop {
    0% { transform: scale(0); opacity: 0; }
    50% { transform: scale(1.3); opacity: 1; }
    100% { transform: scale(1); }
}

@keyframes textGlow {
    0% { text-shadow: 0 0 10px #00ff99,0 0 20px #66ccff; color:#00ff99;}
    50% { text-shadow: 0 0 20px #66ffcc,0 0 40px #00ff99; color:#66ffcc;}
    100% { text-shadow: 0 0 10px #00ff99,0 0 20px #66ccff; color:#00ff99;}
}

@keyframes fadeUp {
    from { opacity:0; transform: translateY(25px); }
    to { opacity:1; transform:none; }
}

/* CONFETTI PARTICLES */
.particle {
    position: absolute;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    opacity: 0.8;
    animation: fall 3s linear infinite;
}

@keyframes fall {
    0% { transform: translateY(0) rotate(0deg); opacity:1; }
    100% { transform: translateY(700px) rotate(360deg); opacity:0; }
}

/* RESPONSIVE */
@media(max-width:480px){
    .success-icon { font-size:4.5rem; }
    .success-text { font-size:1.8rem; }
    a { font-size:1rem; padding:14px 30px; }
}
</style>
</head>
<body>

<div class="glass-wrapper">
    <?php alertMessage(); ?>
    <div class="success-icon">✅</div> <!-- professional check icon -->
    <div class="success-text">Submitted Successfully!</div>
    <a href="kk_form.php">Back to Form</a>
</div>

<script>
// CONFETTI
const colors = ["#ff4c4c","#ffcc4c","#4cff7f","#4c6eff","#d24cff"];
for(let i=0;i<40;i++){
    const particle = document.createElement('div');
    particle.classList.add('particle');
    particle.style.background = colors[Math.floor(Math.random()*colors.length)];
    particle.style.left = Math.random()*100 + 'vw';
    particle.style.width = particle.style.height = (5+Math.random()*8) + 'px';
    particle.style.animationDuration = (2 + Math.random()*2) + 's';
    particle.style.animationDelay = Math.random()*2 + 's';
    document.body.appendChild(particle);
}
</script>

</body>
</html>
