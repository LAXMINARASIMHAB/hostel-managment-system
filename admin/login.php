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
        $stmt = $conn->prepare("SELECT id, password FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // ✅ CORRECT CHECK
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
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
<html>
<head>
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    height:100vh;
    display:flex;
    margin:0;
}

.left {
    width:50%;
    background: linear-gradient(rgba(179, 0, 0, 0.8), rgba(255, 26, 26, 0.8)), url('../assets/rku.jpg');
    background-size: cover;
    background-position: center;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
}

.right {
    width:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#fff5f5;
}

.box {
    background:white;
    padding:35px;
    border-radius:15px;
    width:320px;
    box-shadow:0 5px 25px rgba(0,0,0,0.1);
}

.btn-main {
    background:#b30000;
    color:white;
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

<div class="left">
<h1>Admin Panel</h1>
<p>Hostel Management</p>
</div>

<div class="right">

<div class="box">

<h4 class="text-center mb-3">Admin Login</h4>

<?php if($error!=""){ ?>
<div class="amazon-alert">
    <i class="fa-solid fa-circle-exclamation amazon-alert-icon"></i>
    <div class="amazon-alert-content">
        <h6>There was a problem</h6>
        <p><?php echo $error; ?></p>
    </div>
</div>
<?php } ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Enter Email">

<input type="password" name="password" class="form-control mb-3" placeholder="Enter Password">

<button name="login" class="btn btn-main w-100">Login</button>

</form>

<a href="../choose_role.php" class="btn btn-light w-100 mt-3">← Back</a>

</div>

</div>

</body>
</html>