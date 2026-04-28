<?php
session_start();
include("../config/db.php");

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email)) {
        $error = "Enter your email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address";
    } elseif (empty($password)) {
        $error = "Enter your password";
    } else {
        // Using Prepared Statement for Security
        $stmt = $conn->prepare("SELECT id, password FROM wardens WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['warden_id'] = $user['id'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Your password is incorrect";
            }
        } else {
            $error = "We cannot find an account with that email";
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
    <title>Warden Login | RKU Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #b30000;
            --accent-red: #ff1a1a;
        }

        body {
            height: 100vh;
            display: flex;
            margin: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        .left {
            width: 50%;
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.75)), url('../assets/rku.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            padding: 40px;
        }

        .right {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fdf2f2;
        }

        .login-box {
            background: white;
            padding: 40px;
            border-radius: 25px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .btn-premium {
            background: #1a1a1a;
            color: white;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px;
            border: none;
            transition: 0.3s;
        }

        .btn-premium:hover {
            background: #000;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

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

    <style>
        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #eee;
            margin-bottom: 20px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0,0,0,0.05);
            border-color: #1a1a1a;
        }
    </style>
</head>
<body>

<div class="left">
    <i class="fa-solid fa-user-shield mb-4" style="font-size: 4rem; color: var(--primary-red);"></i>
    <h1 class="fw-bold">WARDEN PANEL</h1>
    <p class="opacity-75">Secure Management for RK University Hostel</p>
</div>

<div class="right">
    <div class="login-box">
        <h3 class="fw-bold mb-4 text-center">Warden Login</h3>

        <?php if ($error != "") { ?>
            <div class="amazon-alert">
                <i class="fa-solid fa-circle-exclamation amazon-alert-icon"></i>
                <div class="amazon-alert-content">
                    <h6>There was a problem</h6>
                    <p><?php echo $error; ?></p>
                </div>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password">
            </div>

            <button name="login" class="btn btn-premium w-100">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Login
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="../choose_role.php" class="text-decoration-none text-muted small">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Role Selection
            </a>
        </div>
    </div>
</div>

</body>
</html>