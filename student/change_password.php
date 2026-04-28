<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

$msg = "";

if (isset($_POST['change_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // 🟢 Validation: Check each field individually
    if (empty(trim($new_password))) {
        $msg = "Error: You must enter a New Secure Password.";
    } 
    elseif (empty(trim($confirm_password))) {
        $msg = "Error: You must confirm your new password.";
    }
    elseif ($new_password != $confirm_password) {
        $msg = "Error: Passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $msg = "Error: Password must be at least 6 characters long.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $student_id = $_SESSION['student_id'];

        $stmt = $conn->prepare("UPDATE students SET password = ?, temp_password = NULL WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $student_id);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Password updated successfully! Welcome to your dashboard.";
            $_SESSION['msg_type'] = "success";
            header("Location: dashboard.php");
            exit();
        } else {
            $msg = "Error updating password: " . $conn->error;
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
    <title>Secure Your Account | RKU Hostel</title>

    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-red: #b30000;
            --accent-red: #ff1a1a;
        }

        body { 
            background: #fdf2f2; 
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container-box {
            max-width: 500px;
            width: 90%;
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 40px rgba(179, 0, 0, 0.1);
            border: none;
            position: relative;
        }

        .container-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--primary-red), var(--accent-red));
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
        }

        .brand-logo {
            color: var(--primary-red);
            font-size: 28px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
        }

        .section-title {
            font-weight: 800;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 15px;
        }

        .instruction-text {
            color: #666;
            text-align: center;
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-label {
            font-weight: 700;
            color: #555;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 14px 18px;
            border: 1px solid #eee;
            background: #fcfcfc;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 4px rgba(179, 0, 0, 0.05);
            background: white;
        }

        .btn-premium {
            background: var(--primary-red);
            color: white;
            border-radius: 12px;
            font-weight: 600;
            padding: 14px 30px;
            border: none;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
            width: 100%;
            margin-top: 10px;
        }

        .btn-premium:hover {
            background: #800000;
            color: white;
            box-shadow: 0 8px 25px rgba(179, 0, 0, 0.3);
            transform: translateY(-2px);
        }

        .logout-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #999;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .logout-link:hover {
            color: var(--primary-red);
        }

        .alert {
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            border: none;
        }
    </style>
</head>
<body>

<div class="container-box">
    <a href="#" class="brand-logo"><i class="fa-solid fa-hotel me-2"></i> RKU HOSTEL</a>
    <h4 class="section-title">Secure Your Account</h4>
    <p class="instruction-text">
        Welcome! Since this is your first login, you must replace your temporary password with a secure one to continue.
    </p>

    <?php if ($msg != ""): ?>
        <div class="alert <?php echo (strpos($msg, 'Error') !== false) ? 'alert-danger' : 'alert-success'; ?> shadow-sm text-center py-3 mb-4">
            <i class="fa-solid <?php echo (strpos($msg, 'Error') !== false) ? 'fa-circle-xmark' : 'fa-circle-check'; ?> me-2"></i>
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="form-label">New Secure Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-lock text-muted"></i></span>
                <input type="password" name="new_password" class="form-control border-start-0" placeholder="Min. 6 characters" 
                    oninvalid="this.setCustomValidity('Please fill this field with New Secure Password')" 
                    oninput="this.setCustomValidity('')" required style="border-radius: 0 12px 12px 0;">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Confirm New Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-shield-check text-muted"></i></span>
                <input type="password" name="confirm_password" class="form-control border-start-0" placeholder="Repeat password" 
                    oninvalid="this.setCustomValidity('Please fill this field with Confirm New Password')" 
                    oninput="this.setCustomValidity('')" required style="border-radius: 0 12px 12px 0;">
            </div>
        </div>

        <button name="change_password" class="btn-premium">
            <i class="fa-solid fa-key me-2"></i> Update & Login
        </button>
    </form>

    <a href="../logout.php" class="logout-link">
        <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Cancel and Logout
    </a>
</div>

</body>
</html>
