<?php
session_start();
include("../config/db.php");

$msg = "";
if (isset($_POST['login'])) {
    $parent_phone = trim($_POST['parent_phone']);
    $password = trim($_POST['password']);

    if (empty($parent_phone)) {
        $msg = "Enter your registered mobile number";
    } elseif (!preg_match("/^[0-9]{10}$/", $parent_phone)) {
        $msg = "Enter a valid 10-digit mobile number";
    } elseif (empty($password)) {
        $msg = "Enter your password";
    } else {
        // Parents login with their phone number and the student's password
        $stmt = $conn->prepare("SELECT id, name, guardian_name, enrollment_no, password FROM students WHERE parent_phone = ? LIMIT 1");
        $stmt->bind_param("s", $parent_phone);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $student = $result->fetch_assoc();
            // Verify password
            if (password_verify($password, $student['password']) || $password == $student['password']) {
                $_SESSION['parent_id'] = $student['id'];
                $_SESSION['guardian_name'] = $student['guardian_name'];
                $_SESSION['student_name'] = $student['name'];
                $_SESSION['student_enrollment'] = $student['enrollment_no'];
                header("Location: dashboard.php");
                exit();
            } else {
                $msg = "Your password is incorrect";
            }
        } else {
            $msg = "We cannot find an account with that mobile number";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Login | RKU Hostel Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('../assets/rku.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 12px; border: none; transition: 0.3s; width: 100%; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #ddd; background: #f9f9f9; }

        /* 📦 AMAZON STYLE ALERT */
        .amazon-alert {
            border: 1px solid #c40000;
            border-radius: 4px;
            background-color: #fff;
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            box-shadow: 0 0 5px rgba(196, 0, 0, 0.1);
            text-align: left;
        }

        .amazon-alert-icon {
            color: #c40000;
            font-size: 20px;
            margin-right: 12px;
            margin-top: 2px;
        }

        .amazon-alert-content h6 {
            color: #c40000;
            font-weight: 700;
            margin-bottom: 2px;
            font-size: 17px;
        }

        .amazon-alert-content p {
            margin-bottom: 0;
            font-size: 13px;
            color: #111;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">Parent Portal</h2>
        <p class="text-muted small">Access your ward's hostel records</p>
    </div>

    <?php if ($msg != "") { ?>
        <div class="amazon-alert">
            <i class="fa-solid fa-circle-exclamation amazon-alert-icon"></i>
            <div class="amazon-alert-content">
                <h6>There was a problem</h6>
                <p><?php echo $msg; ?></p>
            </div>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold text-muted">REGISTERED MOBILE NUMBER</label>
            <input type="text" name="parent_phone" class="form-control" placeholder="Enter mobile number">
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold text-muted">STUDENT PASSWORD</label>
            <input type="password" name="password" class="form-control" placeholder="Enter student's password">
        </div>
        <button type="submit" name="login" class="btn btn-premium mb-3">Login to Portal</button>
        <div class="text-center">
            <a href="../login.php" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Back to Main Login</a>
        </div>
    </form>
</div>

</body>
</html>
