<?php
session_start();
include("config/db.php");

$msg = "";
$msg_type = "";

if (isset($_POST['reset_request'])) {
    $enrollment = trim($_POST['enrollment']);
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id FROM students WHERE enrollment_no = ? AND email = ?");
    $stmt->bind_param("ss", $enrollment, $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $student = $res->fetch_assoc();
        $_SESSION['reset_student_id'] = $student['id'];
        header("Location: reset_password.php");
        exit();
    } else {
        $msg = "Error: Enrollment or Email not found.";
        $msg_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | RKU Student</title>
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
        <h4 class="fw-bold mb-0">Password Recovery</h4>
        <p class="small opacity-75 mb-0">Verify your details to reset password</p>
    </div>
    <div class="p-4">
        <?php if ($msg != "") { ?>
            <div class="alert alert-<?php echo $msg_type; ?> small py-2"><?php echo $msg; ?></div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">ENROLLMENT NUMBER</label>
                <input type="text" name="enrollment" class="form-control" placeholder="e.g. 24SOEAI11738" pattern="[0-9]{2}[A-Z]{5}[0-9]{5}" title="Format: 24SOEAI11738" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">REGISTERED EMAIL</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <button type="submit" name="reset_request" class="btn btn-premium w-100 shadow-sm mb-3">Verify Details</button>
            <div class="text-center">
                <a href="login.php" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Back to Login</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>