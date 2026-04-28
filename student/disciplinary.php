<?php
include("auth.php");

$id = $_SESSION['student_id'];

$result = $conn->query("SELECT * FROM disciplinary_actions WHERE student_id='$id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Disciplinary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#fff5f5; }
.card-box { background:white; padding:20px; border-radius:15px; margin-bottom:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1);}
</style>
</head>

<body class="container mt-5">

<h3>Disciplinary Actions</h3>

<div class="alert alert-warning">
⚠ Contact Administrator regarding these actions.
</div>

<?php while($row=$result->fetch_assoc()){ ?>
<div class="card-box">
<strong><?php echo $row['action_type']; ?></strong><br>
<?php echo $row['message']; ?><br>
<small><?php echo $row['created_at']; ?></small>
</div>
<?php } ?>

<a href="dashboard.php" class="btn btn-main mt-3">← Back</a>

</body>
</html>