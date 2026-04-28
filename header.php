<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>RK Hostel Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    background: linear-gradient(135deg, #fff5f5, #ffe5e5);
    font-family: 'Segoe UI', sans-serif;
}

/* SIDEBAR */
.sidebar {
    height: 100vh;
    width: 230px;
    position: fixed;
    background: #b30000;
    padding-top: 20px;
}

.sidebar h4 {
    color: white;
    text-align: center;
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #800000;
}

/* CONTENT */
.content {
    margin-left: 240px;
    padding: 20px;
}

/* TOPBAR */
.topbar {
    background: white;
    padding: 12px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

/* CARDS */
.card {
    border-radius: 15px;
    background: rgba(255,255,255,0.9);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* BUTTON */
.btn-red {
    background: #b30000;
    color: white;
}

.btn-red:hover {
    background: #800000;
}

</style>

</head>

<body>

<div class="sidebar">

<h4>RKU Hostel</h4>

<a href="/rku-hostel-portal/index.php">🏠 Home</a>

<?php if(isset($_SESSION['student_id'])) { ?>
<a href="/rku-hostel-portal/student/dashboard.php">🎓 Student</a>
<?php } ?>

<?php if(isset($_SESSION['admin_id'])) { ?>
<a href="/rku-hostel-portal/admin/dashboard.php">⚙ Admin</a>
<?php } ?>

<a href="/rku-hostel-portal/logout.php">🚪 Logout</a>

</div>

<div class="content">

<div class="topbar d-flex justify-content-between">
<h5>Dashboard</h5>
<span>
<?php 
if(isset($_SESSION['admin_name'])) echo $_SESSION['admin_name'];
if(isset($_SESSION['student_name'])) echo $_SESSION['student_name'];
?>
</span>
</div>