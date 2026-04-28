<?php
include("auth.php");

// Check for session messages
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
} else {
    $msg = "";
}

if (isset($_POST['submit'])) {
    $sid = $_SESSION['student_id'];
    $complaint = trim($_POST['complaint']);
    $category = $_POST['category'];
    $priority = $_POST['priority'];

    // 🟢 Server-side validation
    if (empty($category)) {
        $_SESSION['msg'] = "Error: You must select a Category.";
    } elseif (empty($priority)) {
        $_SESSION['msg'] = "Error: You must select a Priority.";
    } elseif (empty($complaint)) {
        $_SESSION['msg'] = "Error: You must enter the Complaint Details.";
    } else {
        // Using Prepared Statement for Security
        $stmt = $conn->prepare("INSERT INTO complaints (student_id, complaint, category, priority, status) VALUES (?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("isss", $sid, $complaint, $category, $priority);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Complaint Submitted Successfully";
        } else {
            $_SESSION['msg'] = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    header("Location: complaint.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Raise Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#fff5f5; }

.box {
    max-width: 700px;
    margin: 50px auto;
    padding: 30px;
    border-radius: 15px;
    background: white;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.btn-main {
    background:#b30000;
    color:white;
}
</style>
</head>

<body>

<div class="box">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Raise Complaint</h3>
    <a href="my_complaints.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">View History</a>
</div>

<?php if($msg!=""){ ?>
<div class="alert alert-success"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<label>Category</label>
<select name="category" class="form-control mb-3">
<option>Electricity</option>
<option>Water</option>
<option>Room Issue</option>
<option>Food</option>
<option>Other</option>
</select>

<label>Priority</label>
<select name="priority" class="form-control mb-3">
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>

<label>Complaint Details</label>
<textarea name="complaint" class="form-control mb-3" rows="4" required></textarea>

<button name="submit" class="btn btn-main w-100">Submit Complaint</button>

</form>

<div class="text-center mt-3">
<a href="dashboard.php">← Back</a>
</div>

</div>

</body>
</html>