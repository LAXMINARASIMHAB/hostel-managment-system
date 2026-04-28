<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['reset_student_id'])) {
    header("Location: forgot_password.php");
    exit();
}

$id = $_SESSION['reset_student_id'];
$msg = "";
$msg_type = "";

if (isset($_POST['reset_password'])) {
    $new_pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass !== $confirm_pass) {
        $msg = "Passwords do not match.";
        $msg_type = "danger";
    } else {
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_pass, $id);
        
        if ($stmt->execute()) {
            unset($_SESSION['reset_student_id']);
            header("Location: login.php?msg=Password Reset Successful. Please Login.");
            exit();
        } else {
            $msg = "Error updating password.";
            $msg_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; }
        body { 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/rku.jpg');
            background-size: cover;
            background-position: center;
            font-family: 'Inter', sans-serif;
        }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.2); width: 450px; overflow: hidden; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 14px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .form-control { border-radius: 12px; padding: 14px; border: 1px solid #e0e0e0; }
    </style>
</head>
<body>

<div class="card">
    <div class="bg-dark text-white p-4 text-center">
        <h4 class="fw-bold mb-0">Set New Password</h4>
        <p class="small opacity-75 mb-0">Security check passed. Update your password.</p>
    </div>
    <div class="p-4">
        <?php if ($msg != "") { ?>
            <div class="alert alert-<?php echo $msg_type; ?> small py-2"><?php echo $msg; ?></div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">NEW PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="Create password" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">CONFIRM PASSWORD</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Re-type password" required>
            </div>
            <button type="submit" name="reset_password" class="btn btn-premium w-100 shadow-sm">Reset Password Now</button>
        </form>
    </div>
</div>

</body>
</html>