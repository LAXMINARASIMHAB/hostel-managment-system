<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['student_id'];

/* ENFORCE PASSWORD CHANGE IF TEMP PASSWORD EXISTS */
$check_temp_pass = $conn->query("SELECT temp_password FROM students WHERE id = '$id'");
$student_data = $check_temp_pass->fetch_assoc();
if ($student_data['temp_password'] != NULL && basename($_SERVER['PHP_SELF']) != 'change_password.php') {
    header("Location: change_password.php");
    exit();
}
?>
