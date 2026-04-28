<!DOCTYPE html>
<html>
<head>
<title>RKU Hostel Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.gallery-item img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.gallery-item img:hover {
    transform: scale(1.05);
}

/* 🌍 GLOBAL */
body {
    margin:0;
    font-family:'Segoe UI', sans-serif;
    scroll-behavior:smooth;
}

/* ⏳ LOADER */
#loader {
    position:fixed;
    width:100%;
    height:100%;
    background:#b30000;
    display:flex;
    justify-content:center;
    align-items:center;
    z-index:9999;
    color:white;
    font-size:32px;
    font-weight:bold;
}

/* 🔴 NAVBAR */
.navbar {
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.navbar-brand {
    color:#b30000 !important;
    font-weight:bold;
    font-size:22px;
}

/* 🔥 HERO */
.hero {
    height:100vh;
    background: linear-gradient(rgba(179, 0, 0, 0.8), rgba(255, 26, 26, 0.8)), url('assets/rku.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    text-align:center;
}

/* 💎 HERO BOX */
.hero-box {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(20px);
    padding:60px;
    border-radius:20px;
    max-width:700px;
}

/* BUTTON */
.btn-main {
    background:white;
    color:#b30000;
    font-weight:600;
    border-radius:10px;
}

.btn-main:hover {
    background:#f2f2f2;
}

/* SECTIONS */
section {
    padding:90px 0;
}

/* ALT BG */
.bg-light-red {
    background:#fff5f5;
}

/* CARDS */
.card {
    border:none;
    border-radius:15px;
    box-shadow:0 5px 25px rgba(0,0,0,0.06);
    transition:0.3s;
}

.card:hover {
    transform:translateY(-10px);
}

/* 🎬 ANIMATION */
.hidden {
    opacity:0;
    transform:translateY(50px);
    transition:all 0.6s ease;
}

.show {
    opacity:1;
    transform:translateY(0);
}

/* 💎 PREMIUM BUTTONS */
.btn-premium {
    background: linear-gradient(135deg, #b30000 0%, #ff1a1a 100%);
    color: white !important;
    font-weight: 600;
    border-radius: 50px;
    padding: 10px 25px;
    border: none;
    box-shadow: 0 4px 15px rgba(179, 0, 0, 0.3);
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 14px;
}

.btn-premium:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(179, 0, 0, 0.4);
    background: linear-gradient(135deg, #800000 0%, #b30000 100%);
}

.btn-premium-outline {
    background: transparent;
    color: #b30000 !important;
    border: 2px solid #b30000;
    font-weight: 600;
    border-radius: 50px;
    padding: 10px 25px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 14px;
}

.btn-premium-outline:hover {
    background: #b30000;
    color: white !important;
    transform: translateY(-2px);
}

/* FOOTER */
footer {
    background:#b30000;
    color:white;
}

</style>
</head>

<body>

<!-- ⏳ LOADER -->
<div id="loader">RKU Hostel</div>

<!-- 🔴 NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand" href="#">RKU Hostel</a>

<div class="ms-auto">
<a class="nav-link d-inline" href="#about">About</a>
<a class="nav-link d-inline" href="#features">Features</a>
<a class="nav-link d-inline" href="#gallery">Gallery</a>
<a class="nav-link d-inline" href="#contact">Contact</a>
<a href="login.php" class="btn btn-premium ms-3">Login</a>
</div>
</div>
</nav>

<!-- 🔥 HERO -->
<section class="hero">
<div class="hero-box">

<h1 style="font-size:48px; font-weight:800;">
RKU Smart Hostel Management System
</h1>

<p style="font-size:18px; opacity:0.9;">
A fully digital, secure, and intelligent platform designed to streamline hostel operations, enhance student experience, and ensure transparent communication between students, wardens, and administrators.
</p>

<a href="login.php" class="btn btn-premium w-100 mt-4 mb-3 py-3">Student Login</a>
<a href="choose_role.php" class="btn btn-outline-light w-100 py-3 border-2 rounded-pill">Admin / Warden Login</a>

</div>
</section>

<!-- 🏫 ABOUT -->
<section id="about" class="container text-center hidden">

<h2 style="font-size:38px; font-weight:800;">
RK University Hostel Ecosystem
</h2>

<p style="max-width:900px; margin:auto; font-size:18px; margin-top:20px; line-height:1.8;">
RK University, located in Rajkot, Gujarat, is recognized for its commitment to academic excellence and student development. 
The hostel infrastructure is built to provide a secure, disciplined, and comfortable environment that supports both academic focus and personal growth.

This Hostel Management System acts as a centralized digital solution that replaces manual processes with an efficient, transparent, and structured system. 
It simplifies daily operations while improving communication and accountability across all levels of hostel management.
</p>

</section>

<!-- 🔥 FEATURES -->
<section id="features" class="bg-light-red">

<div class="container">

<h2 class="text-center mb-5" style="font-size:36px; font-weight:700;">
Smart Hostel Features
</h2>

<div class="row g-4">

<div class="col-md-4 hidden">
<div class="card p-4 h-100">
<h5><b>Digital Student Management</b></h5>
<p>Maintain complete student records, room allocation, and profiles with quick administrative access.</p>
</div>
</div>

<div class="col-md-4 hidden">
<div class="card p-4 h-100">
<h5><b>Outpass & Movement Tracking</b></h5>
<p>Students request outpasses online with real-time approval and monitoring by wardens.</p>
</div>
</div>

<div class="col-md-4 hidden">
<div class="card p-4 h-100">
<h5><b>Complaint Resolution System</b></h5>
<p>Raise and track complaints efficiently with faster resolution and transparency.</p>
</div>
</div>

<div class="col-md-4 hidden">
<div class="card p-4 h-100">
<h5><b>Automated Fine Management</b></h5>
<p>Track fines, payments, and disciplinary actions clearly with no confusion.</p>
</div>
</div>

<div class="col-md-4 hidden">
<div class="card p-4 h-100">
<h5><b>Disciplinary Monitoring</b></h5>
<p>Wardens and admins can issue warnings and maintain discipline digitally.</p>
</div>
</div>

<div class="col-md-4 hidden">
<div class="card p-4 h-100">
<h5><b>Secure Role-Based Access</b></h5>
<p>Separate dashboards ensure secure and controlled system usage.</p>
</div>
</div>

</div>

</div>
</section>

<!-- 🖼️ GALLERY -->
<section id="gallery" class="container text-center hidden">
<h2 class="text-center mb-5" style="font-weight: 800;">Hostel Gallery</h2>
<div class="row">
    <?php for($i = 1; $i <= 5; $i++): ?>
    <div class="col-md-4">
        <div class="gallery-item">
            <img src="assets/<?php echo $i; ?>.png" alt="Hostel Image <?php echo $i; ?>">
        </div>
    </div>
    <?php endfor; ?>
</div>
</section>

<!-- 📞 CONTACT -->
<section id="contact" class="container text-center hidden">

<h2 style="font-size:36px; font-weight:700;">
Contact Hostel Administration
</h2>

<p style="font-size:18px; margin-top:15px;">
For queries, complaints, or support, reach out to the hostel management team.
</p>

<p>Email: rkuhostels@rku.ac.in</p>
<p>Phone: +91 9618456564</p>

</section>

<!-- 🔻 FOOTER -->
<footer class="text-center p-3">
© 2026 RKU Hostel Management System
</footer>

<!-- JS -->
<script>

/* ⏳ LOADER */
window.onload = function() {
    document.getElementById("loader").style.display = "none";
};

/* 🎬 SCROLL ANIMATION */
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if(entry.isIntersecting){
            entry.target.classList.add('show');
        }
    });
});

document.querySelectorAll('.hidden').forEach(el => observer.observe(el));

</script>

</body>
</html>