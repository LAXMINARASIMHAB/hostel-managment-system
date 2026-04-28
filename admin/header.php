<?php
session_start();

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
overflow-x:hidden;
}

.sidebar{
height:100vh;
background:#343a40;
color:white;
padding-top:20px;
}

.sidebar a{
color:white;
display:block;
padding:10px;
text-decoration:none;
}

.sidebar a:hover{
background:#495057;
}

.btn-premium-logout {
    background: linear-gradient(135deg, #b30000 0%, #ff1a1a 100%);
    color: white !important;
    font-weight: 600;
    border-radius: 50px;
    padding: 10px 20px;
    border: none;
    box-shadow: 0 4px 15px rgba(179, 0, 0, 0.3);
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 12px;
    text-decoration: none;
    display: block;
    text-align: center;
    margin-top: 20px;
    margin-left: 10px;
    margin-right: 10px;
}

.btn-premium-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(179, 0, 0, 0.4);
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- Sidebar -->

<div class="col-md-2 sidebar">

<h4 class="text-center">Admin Panel</h4>

<hr>

<a href="dashboard.php">Dashboard</a>
<a href="pre_register_student.php">Add Student</a>
<a href="students.php">Students</a>
<a href="manage_maintenance.php">Maintenance</a>
<a href="complaints.php">Complaints</a>

<a href="outpass_requests.php">Outpass Requests</a>

<a href="fines.php">Fines</a>

<a href="../logout.php" class="btn btn-premium-logout">Logout</a>

</div>

<div class="col-md-10 p-4">