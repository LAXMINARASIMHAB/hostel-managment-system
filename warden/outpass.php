<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['warden_id']))
{
    header("Location: login.php");
    exit();
}

$msg="";

if(isset($_POST['add']))
{
    $student_id = $_POST['student_id'];
    $type = $_POST['type'];
    $message = $_POST['message'];

    $conn->query("INSERT INTO disciplinary_actions(student_id, action_type, message)
    VALUES('$student_id','$type','$message')");

    $msg = "Action Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Disciplinary Action</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f5f5f5; }

.card-box {
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
}
</style>
</head>

<body class="container mt-5">

<div class="card-box">

<h3>Add Disciplinary Action</h3>

<?php if($msg!=""){ ?>
<div class="alert alert-success"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<!-- 🔍 Enrollment -->
<input type="text" id="enrollment" class="form-control mb-2" placeholder="e.g. 24SOEAI11738" pattern="[0-9]{2}[A-Z]{5}[0-9]{5}" title="Format: 24SOEAI11738">

<!-- 🔥 AUTO FILL -->
<input type="hidden" name="student_id" id="student_id">

<input type="text" id="name" class="form-control mb-2" placeholder="Student Name" readonly>

<input type="text" id="room" class="form-control mb-2" placeholder="Room No" readonly>

<input type="text" id="hostel" class="form-control mb-2" placeholder="Hostel" readonly>

<!-- TYPE -->
<select name="type" class="form-control mb-2">
<option>Warning</option>
<option>Fine</option>
<option>Strict Action</option>
</select>

<textarea name="message" class="form-control mb-2" placeholder="Enter Message"></textarea>

<button name="add" class="btn btn-dark w-100">Submit</button>

</form>

<a href="dashboard.php" class="btn btn-secondary mt-3">← Back</a>

</div>

<script>
// 🔥 AUTO FETCH
document.getElementById("enrollment").addEventListener("keyup", function(){

    let enrollment = this.value;

    if(enrollment.length > 2)
    {
        fetch("get_student.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "enrollment=" + enrollment
        })
        .then(res => res.json())
        .then(data => {

            if(data.status === "success")
            {
                document.getElementById("student_id").value = data.id;
                document.getElementById("name").value = data.name;
                document.getElementById("room").value = data.room;
                document.getElementById("hostel").value = data.hostel;
            }
            else
            {
                document.getElementById("name").value = "Not Found";
                document.getElementById("room").value = "";
                document.getElementById("hostel").value = "";
            }

        });
    }

});
</script>

</body>
</html>