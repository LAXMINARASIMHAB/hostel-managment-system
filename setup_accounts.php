<?php
include("config/db.php");

/* ADMIN */
$admin_email = "admin@gmail.com";
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);

/* WARDEN */
$warden_email = "warden@gmail.com";
$warden_pass = password_hash("warden123", PASSWORD_DEFAULT);

/* CLEAN OLD DATA */
$conn->query("DELETE FROM admins");
$conn->query("DELETE FROM wardens");

/* INSERT ADMIN */
$conn->query("INSERT INTO admins (email, password) 
VALUES ('$admin_email', '$admin_pass')");

/* INSERT WARDEN */
$conn->query("INSERT INTO wardens (email, password) 
VALUES ('$warden_email', '$warden_pass')");

echo "Admin & Warden created successfully";
?>