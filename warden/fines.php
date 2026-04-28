<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['warden_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

/* FETCH STUDENTS FOR SELECT */
$students_result = $conn->query("SELECT id, name, enrollment_no FROM students ORDER BY name ASC");

if (isset($_POST['add'])) {
    $student_id = $_POST['student_id'];
    $reason = trim($_POST['reason']);
    $amount = $_POST['amount'];

    if (empty($student_id) || empty($reason) || empty($amount)) {
        $msg = "Please fill in all fields.";
        $msg_type = "danger";
    } else {
        // Using Prepared Statement for Security
        $stmt = $conn->prepare("INSERT INTO fines (student_id, reason, amount, status) VALUES (?, ?, ?, 'Unpaid')");
        $stmt->bind_param("isd", $student_id, $reason, $amount);

        if ($stmt->execute()) {
            $msg = "Fine added successfully!";
            $msg_type = "success";
        } else {
            $msg = "Error: " . $stmt->error;
            $msg_type = "danger";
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
    <title>Add Fine | RKU Warden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 600px; margin-top: 60px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-premium { background: #1a1a1a; color: white; border-radius: 12px; font-weight: 600; padding: 12px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #000; box-shadow: 0 5px 15px rgba(0,0,0,0.2); color: white; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #eee; }
        .form-control:focus { border-color: #1a1a1a; box-shadow: 0 0 0 0.25rem rgba(0,0,0,0.05); }
        .select2-container--default .select2-selection--single { border-radius: 10px; height: 50px; border: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Add Student Fine</h3>
        <p class="text-muted">Issue a fine for hostel rule violations</p>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-3" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card p-4">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Student</label>
                <select name="student_id" id="studentSelect" class="form-control select2" required>
                    <option value="">-- Search Student --</option>
                    <?php while($row = $students_result->fetch_assoc()){ 
                        $selected = (isset($_GET['student_id']) && $_GET['student_id'] == $row['id']) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>>
                            <?php echo $row['enrollment_no']." - ".$row['name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Reason for Fine</label>
                <input type="text" name="reason" class="form-control" placeholder="e.g., Late entry, Room damage" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Amount (₹)</label>
                <input type="number" name="amount" class="form-control" placeholder="Enter amount" required min="1">
            </div>

            <button name="add" type="submit" class="btn btn-premium w-100">
                <i class="fa-solid fa-receipt me-2"></i> Issue Fine
            </button>
        </form>
    </div>

    <div class="text-center mt-4 mb-5">
        <a href="dashboard.php" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('#studentSelect').select2({
        placeholder: "Search by Enrollment or Name",
        allowClear: true
    });
});
</script>
</body>
</html>