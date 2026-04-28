<!DOCTYPE html>
<html>
<head>
<title>Select Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    height:100vh;
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(rgba(139, 0, 0, 0.8), rgba(255, 26, 26, 0.8)), url('assets/rku.jpg');
    background-size: cover;
    background-position: center;
    font-family: 'Segoe UI', sans-serif;
}

.box {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding:40px;
    border-radius:20px;
    width:320px;
    text-align:center;
    color:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
}

.btn-premium {
    background:white;
    color:#b30000;
    font-weight:600;
    border-radius:10px;
    padding:10px;
    transition:0.3s;
}

.btn-premium:hover {
    background:#ffe5e5;
}

.btn-dark2 {
    background:black;
    color:white;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="box">

<h2 class="mb-4">Login Portal</h2>

<a href="admin/login.php" class="btn btn-premium w-100 mb-3">Admin Login</a>

<a href="warden/login.php" class="btn btn-dark2 w-100 mb-3">Warden Login</a>

<a href="index.php" class="btn btn-light w-100">← Back</a>

</div>

</body>
</html>