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
    background-color: #f8f9fa;
}

.navbar {
    background: linear-gradient(90deg, #b30000, #ff1a1a);
}

.btn-red {
    background-color: #b30000;
    color: white;
    border: none;
}

.btn-red:hover {
    background-color: #800000;
}

.card {
    border-radius: 12px;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.02);
}

.section-title {
    color: #b30000;
    font-weight: bold;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container">

<a class="navbar-brand fw-bold" href="/rku-hostel-portal/index.php">
RK Hostel Portal
</a>

<div>

<?php if(isset($_SESSION['student_id'])) { ?>
<a href="/rku-hostel-portal/student/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>

<?php } elseif(isset($_SESSION['admin_id'])) { ?>
<a href="/rku-hostel-portal/admin/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>

<?php } ?>

<a href="/rku-hostel-portal/logout.php" class="btn btn-dark btn-sm">Logout</a>

</div>

</div>
</nav>

<div class="container mt-4">