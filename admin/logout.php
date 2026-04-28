

<?php
session_start();

if(isset($_SESSION['role'])){
    $role = $_SESSION['role'];
} else {
    $role = "student";
}

session_unset();
session_destroy();

if($role == 'admin' || $role == 'warden'){
    header("Location: admin/login.php");
} else {
    header("Location: login.php");
}
exit();
?>