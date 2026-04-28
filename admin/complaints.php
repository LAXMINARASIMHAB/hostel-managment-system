<?php
session_start();

if(!isset($_SESSION['admin_id']))
{
header("Location: login.php");
exit();
}
?>

<?php
include("../config/db.php");

/* Update complaint status */

if(isset($_POST['update']))
{

$id = $_POST['id'];
$status = $_POST['status'];

$sql = "UPDATE complaints SET status='$status' WHERE id='$id'";
$conn->query($sql);

}

/* Fetch complaints */

$result = $conn->query("
SELECT complaints.*, students.name, students.enrollment_no
FROM complaints
JOIN students ON complaints.student_id = students.id
");

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Complaint Management</h2>

<hr>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Student Name</th>
<th>Enrollment No</th>
<th>Category</th>
<th>Complaint Details</th>
<th>Priority</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php

while($row = $result->fetch_assoc())
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['enrollment_no']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['complaint']; ?></td>

<td><?php echo $row['priority']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status" class="form-select mb-2">

<option>Pending</option>
<option>In Progress</option>
<option>Resolved</option>

</select>

<button name="update" class="btn btn-success btn-sm">Update</button>

</form>

</td>

</tr>

<?php
}
?>

</table>

<a href="dashboard.php" class="btn btn-dark">Back to Dashboard</a>

</body>
</html>