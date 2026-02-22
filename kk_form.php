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
<title>KK Survey Form</title>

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
    padding: 0 15px 30px;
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

.nav-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #00ff99;
    text-shadow: 0 0 6px #00ff99, 0 0 12px rgba(0,255,153,0.5);
    text-align: center;
    z-index: 1;
}

/* NAVBAR BUTTONS SAME AS FORM BUTTONS */
.header-links {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    z-index: 1;
    width: 100%;
    justify-content: center;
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
    border: none;
    box-shadow: 0 5px 18px rgba(0,0,0,0.25);
    text-decoration: none;
    transition: 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.header-links a:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 8px 25px rgba(0,0,0,0.35);
}

/* ==========================
   GLASS FORM
========================== */
.glass-wrapper {
    width: 100%;
    max-width: 800px;
    padding: 40px 30px;
    border-radius: 25px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 35px rgba(0,0,0,0.25);
    animation: fadeUp 0.9s ease forwards;
    margin: 140px 10px 30px; /* space for header */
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

h2 {
    text-align: center;
    font-size: clamp(1.5rem, 5vw, 2rem);
    font-weight: 800;
    margin-bottom: 30px;
    color: #fff;
    text-shadow: 0 3px 15px rgba(0,0,0,0.5);
    position: relative;
    z-index: 1;
}

h3 {
    margin-top: 25px;
    font-size: 1.1rem;
    font-weight: 600;
    color: #fff;
    border-bottom: 1px solid rgba(255,255,255,0.3);
    padding-bottom: 6px;
    position: relative;
    z-index: 1;
}

/* FORM GRID */
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-top: 16px;
    position: relative;
    z-index: 1;
}

/* INPUTS */
input, select, textarea {
    width: 100%;
    padding: 12px 14px;
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,0.4);
    background: rgba(255,255,255,0.2);
    color: #fff;
    font-size: 0.95rem;
    transition: 0.3s ease, box-shadow 0.3s ease, border 0.3s ease;
}

input::placeholder, textarea::placeholder {
    color: rgba(255,255,255,0.7);
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #00ff99;
    box-shadow: 0 6px 20px rgba(0,255,153,0.35);
    background: rgba(255,255,255,0.25);
}

/* TEXTAREA */
textarea {
    min-height: 80px;
    resize: vertical;
}

/* SIGNATURE */
.signature-box {
    width: 100%;
    height: 180px;
    border: 2px dashed rgba(255,255,255,0.7);
    border-radius: 14px;
    background: rgba(255,255,255,0.15);
    cursor: crosshair;
    margin-top: 10px;
}

/* FORM BUTTONS */
button {
    width: 100%;
    padding: 14px 0;
    margin-top: 18px;
    border-radius: 30px;
    border: none;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 5px 18px rgba(0,0,0,0.25);
    background: linear-gradient(135deg, #00ff99, #66ccff);
    color: #000;
}

button:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 8px 25px rgba(0,0,0,0.35);
}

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

/* ANIMATIONS */
@keyframes fadeUp { from { opacity:0; transform: translateY(25px);} to { opacity:1; transform:none; } }

/* RESPONSIVE */
@media (max-width: 600px) {
    body { padding: 140px 10px 30px; }
    .glass-wrapper { width: 100%; padding: 25px 18px; }
    .signature-box { height: 140px; }
    header { flex-direction: column; gap: 6px; }
    .header-links { justify-content: center; width: 100%; }
    .header-links a { width: 100%; max-width: 95%; }
}
</style>
</head>

<body>

<header>
    <div class="nav-title">KK Survey Form</div>
    <div class="header-links">
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </div>
</header>

<div class="glass-wrapper">
    <?php alertMessage(); ?>
    <h2>Katipunan ng Kabataan Survey Form</h2>

    <form action="save_kk.php" method="POST" enctype="multipart/form-data">

        <h3>Profile Information</h3>
        <div class="form-grid">
            <input name="last_name" placeholder="Last Name" required>
            <input name="first_name" placeholder="First Name" required>
            <input name="middle_name" placeholder="Middle Name">
            <input name="suffix" placeholder="Suffix">
            <input name="purok_zone" placeholder="Purok / Zone">
            <input name="barangay" placeholder="Barangay">
            <input name="city" placeholder="City">
            <input name="province" placeholder="Province">
            <input name="region" placeholder="Region">
            <select name="sex">
                <option value="">Sex</option>
                <option>Male</option>
                <option>Female</option>
            </select>
            <input type="number" name="age" placeholder="Age">
            <input type="text" id="birthday" name="birthday" placeholder="Date of Birth">
            <input type="email" name="email" placeholder="Email">
            <input name="contact" placeholder="Contact No">
        </div>

        <h3>Demographic</h3>
        <div class="form-grid">
            <input name="civil_status" placeholder="Civil Status">
            <input name="youth_classification" placeholder="Youth Classification">
            <input name="youth_age_group" placeholder="Youth Age Group">
            <input name="work_status" placeholder="Work Status">
            <input name="educational_background" placeholder="Educational Background">

            <select name="registered_sk">
                <option value="">Registered SK?</option>
                <option>Yes</option>
                <option>No</option>
            </select>

            <select name="voted_last_sk">
                <option value="">Voted Last SK?</option>
                <option>Yes</option>
                <option>No</option>
            </select>

            <input name="vote_times" placeholder="Vote Times">

            <select name="registered_national">
                <option value="">Registered National?</option>
                <option>Yes</option>
                <option>No</option>
            </select>

            <select name="attended_kk">
                <option value="">Attended KK?</option>
                <option>Yes</option>
                <option>No</option>
            </select>

            <textarea name="not_attended_reason" placeholder="Reason if not attended"></textarea>
        </div>

        <h3>Signature</h3>
        <canvas id="signaturePad" class="signature-box"></canvas>
        <input type="hidden" name="signature_image" id="signature_image">

        <button type="button" onclick="clearSignature()">Clear Signature</button>
        <input type="file" name="signature_upload" accept="image/*">

        <button type="submit">Submit Survey</button>
    </form>
</div>

<script>
// ---------------- SIGNATURE PAD ----------------
const canvas = document.getElementById("signaturePad");
const ctx = canvas.getContext("2d");

function resizeCanvas() {
    canvas.width = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;
}
window.addEventListener("resize", resizeCanvas);
resizeCanvas();

let drawing = false;
function getCoords(e) {
    const rect = canvas.getBoundingClientRect();
    const t = e.touches ? e.touches[0] : e;
    return { x: t.clientX - rect.left, y: t.clientY - rect.top };
}
function startDraw(e) {
    drawing = true;
    const {x,y} = getCoords(e);
    ctx.beginPath();
    ctx.moveTo(x,y);
}
function draw(e) {
    if(!drawing) return;
    const {x,y} = getCoords(e);
    ctx.lineWidth = 2.5;
    ctx.lineCap = "round";
    ctx.strokeStyle = "#fff";
    ctx.lineTo(x,y);
    ctx.stroke();
    ctx.beginPath();
    ctx.moveTo(x,y);
}
function endDraw() {
    drawing = false;
    ctx.beginPath();
}
canvas.addEventListener("mousedown", startDraw);
canvas.addEventListener("mousemove", draw);
canvas.addEventListener("mouseup", endDraw);
canvas.addEventListener("touchstart", startDraw);
canvas.addEventListener("touchmove", draw);
canvas.addEventListener("touchend", endDraw);

function clearSignature() {
    ctx.clearRect(0,0,canvas.width,canvas.height);
}

document.querySelector("form").onsubmit = () => {
    document.getElementById("signature_image").value = canvas.toDataURL("image/png");
};

// ---------------- DATE PLACEHOLDER ----------------
const dobInput = document.getElementById('birthday');
dobInput.addEventListener('focus', () => { dobInput.type = 'date'; });
dobInput.addEventListener('blur', () => { if(!dobInput.value) dobInput.type = 'text'; });
if(!dobInput.value) dobInput.type = 'text';
</script>

</body>
</html>
