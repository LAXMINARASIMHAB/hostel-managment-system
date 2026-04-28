<?php
include("auth.php");

// Check for session messages
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    $msg_type = $_SESSION['msg_type'];
    unset($_SESSION['msg']);
    unset($_SESSION['msg_type']);
} else {
    $msg = "";
    $msg_type = "";
}

if (isset($_POST['submit'])) {
    $sid = $_SESSION['student_id'];
    $reason = trim($_POST['reason']);
    $date = $_POST['date'];
    $out_time = $_POST['out_time'];
    $in_date = $_POST['in_date'];
    $in_time = $_POST['in_time'];
    $destination = trim($_POST['destination']);
    $emergency_contact = trim($_POST['emergency_contact']);

    // 🟢 Server-side validation: Check each field individually
    if (empty($reason)) {
        $_SESSION['msg'] = "Error: You must enter the Reason for Leave.";
        $_SESSION['msg_type'] = "danger";
    } elseif (empty($destination)) {
        $_SESSION['msg'] = "Error: You must enter your Destination.";
        $_SESSION['msg_type'] = "danger";
    } elseif (empty($date)) {
        $_SESSION['msg'] = "Error: You must select an Out Date.";
        $_SESSION['msg_type'] = "danger";
    } elseif (empty($out_time)) {
        $_SESSION['msg'] = "Error: You must select an Out Time.";
        $_SESSION['msg_type'] = "danger";
    } elseif (empty($in_date)) {
        $_SESSION['msg'] = "Error: You must select an In Date.";
        $_SESSION['msg_type'] = "danger";
    } elseif (empty($in_time)) {
        $_SESSION['msg'] = "Error: You must select an In Time.";
        $_SESSION['msg_type'] = "danger";
    } elseif (empty($emergency_contact)) {
        $_SESSION['msg'] = "Error: You must enter an Emergency Contact.";
        $_SESSION['msg_type'] = "danger";
    } else {
        // Using Prepared Statement for Security
        $stmt = $conn->prepare("INSERT INTO outpass (student_id, reason, date, out_time, in_date, in_time, destination, emergency_contact, status, parent_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 'Pending')");
        $stmt->bind_param("isssssss", $sid, $reason, $date, $out_time, $in_date, $in_time, $destination, $emergency_contact);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Outpass request submitted successfully!";
            $_SESSION['msg_type'] = "success";
        } else {
            $_SESSION['msg'] = "Error: " . $stmt->error;
            $_SESSION['msg_type'] = "danger";
        }
        $stmt->close();
    }
    header("Location: apply_outpass.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Outpass | RKU Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 700px; margin-top: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-premium { background: #b30000; color: white; border-radius: 12px; font-weight: 600; padding: 12px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; box-shadow: 0 5px 15px rgba(179, 0, 0, 0.3); color: white; }
        .form-control { border-radius: 10px; padding: 10px; border: 1px solid #eee; }
        .form-control:focus { border-color: #b30000; box-shadow: 0 0 0 0.25rem rgba(179, 0, 0, 0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Apply for Outpass</h3>
        <p class="text-muted">Fill in the details for your leave request</p>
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
                <label class="form-label fw-semibold">Reason for Leave</label>
                <input type="text" name="reason" class="form-control" placeholder="e.g., Home visit" required maxlength="255">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Destination</label>
                <input type="text" name="destination" class="form-control" placeholder="Where are you going?" required maxlength="255">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Out Date</label>
                    <input type="date" name="date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Out Time</label>
                    <input type="time" name="out_time" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">In Date</label>
                    <input type="date" name="in_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">In Time</label>
                    <input type="time" name="in_time" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Emergency Contact</label>
                <input type="text" name="emergency_contact" class="form-control" placeholder="Parent/Guardian number" required maxlength="20">
            </div>

            <button name="submit" type="submit" class="btn btn-premium w-100 mt-2">
                <i class="fa-solid fa-paper-plane me-2"></i> Submit Outpass Request
            </button>
        </form>
    </div>

    <div class="text-center mt-4 mb-5">
        <a href="dashboard.php" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
