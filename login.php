<?php
session_start();
include("config/db.php");

$error = "";

if (isset($_POST['login'])) {
    $enrollment = trim($_POST['enrollment']);
    $password = $_POST['password'];

    if (empty($enrollment)) {
        $error = "Enter your Enrollment Number";
    } elseif (!preg_match("/^[0-9]{2}[A-Z]{5}[0-9]{5}$/", $enrollment)) {
        $error = "Enter a valid Enrollment Number (e.g. 24SOEAI11738)";
    } elseif (empty($password)) {
        $error = "Enter your password";
    } else {
        // Using Prepared Statement for Security
    $stmt = $conn->prepare("SELECT id, name, password, status, temp_password FROM students WHERE enrollment_no = ? LIMIT 1");
    $stmt->bind_param("s", $enrollment);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if ($user['status'] != 'registered') {
            $error = "Account not fully registered. Please complete your registration.";
        } else if (password_verify($password, $user['password'])) {
            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['name'];

            if ($user['temp_password'] != NULL) {
                header("Location: student/change_password.php");
            } else {
                header("Location: student/dashboard.php");
            }
            exit();
        } else {
            $error = "Your password is incorrect";
        }
    } else {
        $error = "We cannot find an account with that Enrollment Number";
    }
    $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* FULL PAGE */
body {
    height: 100vh;
    margin: 0;
    display: flex;
}

/* LEFT SIDE */
.left {
    width: 50%;
    background: linear-gradient(rgba(179, 0, 0, 0.8), rgba(255, 26, 26, 0.8)), url('assets/rku.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    text-align: center;
}

/* RIGHT SIDE */
.right {
    width: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff5f5;
}

/* CARD */
.login-box {
    width: 80%;
    max-width: 350px;
    padding: 30px;
    border-radius: 15px;
    background: rgba(255,255,255,0.95);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

/* BUTTON */
.btn-red {
    background: #b30000;
    color: white;
}

.btn-red:hover {
    background: #800000;
}

    /* 💎 PREMIUM BUTTONS */
    .btn-premium {
        background: linear-gradient(135deg, #b30000 0%, #ff1a1a 100%);
        color: white !important;
        font-weight: 600;
        border-radius: 50px;
        padding: 12px 25px;
        border: none;
        box-shadow: 0 4px 15px rgba(179, 0, 0, 0.3);
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 14px;
    }

    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(179, 0, 0, 0.4);
        background: linear-gradient(135deg, #800000 0%, #b30000 100%);
    }

    .btn-premium-outline {
        background: transparent;
        color: #b30000 !important;
        border: 2px solid #b30000;
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 25px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-premium-outline:hover {
        background: #b30000;
        color: white !important;
        transform: translateY(-2px);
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

</head>

<body>

<!-- LEFT PANEL -->
<div class="left">
    <h1>RKU Hostel</h1>
    <p>Student Portal Login</p>
</div>

<!-- RIGHT PANEL -->
<div class="right">

<div class="login-box">

<h3 class="text-center mb-4">Login</h3>

<?php if($error != "") { ?>
<div class="amazon-alert">
    <i class="fa-solid fa-circle-exclamation amazon-alert-icon"></i>
    <div class="amazon-alert-content">
        <h6>There was a problem</h6>
        <p><?php echo $error; ?></p>
    </div>
</div>
<?php } ?>

<form method="POST">

<input type="text" name="enrollment" class="form-control mb-3" placeholder="Enrollment Number">

<input type="password" name="password" class="form-control mb-3" placeholder="Enter Password">

<button type="submit" name="login" class="btn btn-premium w-100 mb-3">Login Securely</button>

<div class="text-center mb-3">
    <a href="parent/login.php" class="btn btn-premium-outline w-100">
        <i class="fa-solid fa-user-group me-1"></i> Parent Login
    </a>
</div>

<div class="text-center">
    <a href="forgot_password.php" class="text-danger small fw-bold text-decoration-none">Forgot Password?</a>
</div>

</form>

<div class="text-center mt-3">
<a href="index.php">← Back to Home</a>
</div>

</div>

</div>

</body>
</html>