<?php
include("auth.php");

$id = $_SESSION['student_id'];

$result = $conn->query("SELECT * FROM fines WHERE student_id='$id' ORDER BY id DESC");

$total_sql = $conn->query("SELECT SUM(amount) as total FROM fines WHERE student_id='$id' AND status='Unpaid'");
$total = $total_sql->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Fines</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#fff5f5; }
.card-box { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1);}
.paid { color:green; font-weight:bold;}
.unpaid { color:red; font-weight:bold;}
</style>
</head>

<body class="container mt-5">

<div class="card-box">

<h3>My Fines</h3>

<?php if($total > 0){ ?>
<div class="alert alert-danger">
⚠ Unpaid fines present. Contact Administrator.
</div>
<?php } ?>

<h5>Total: ₹<?php echo $total; ?></h5>

<table class="table mt-3">
<tr><th>ID</th><th>Reason</th><th>Amount</th><th>Status</th></tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['reason']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td>
<?php echo ($row['status']=="Paid") ? "<span class='paid'>Paid</span>" : "<span class='unpaid'>Unpaid</span>"; ?>
</td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-main mt-3">← Back</a>

</div>

</body>
</html>