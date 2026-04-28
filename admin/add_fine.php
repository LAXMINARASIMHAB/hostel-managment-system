

<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $enrollment_no = trim($_POST['enrollment_no']);
    $amount = $_POST['amount'];
    $reason = trim($_POST['reason']);

    // 🟢 Server-side validation: Check each field individually
    if (empty($enrollment_no)) {
        $msg = "Error: You must enter the Student Enrollment Number.";
        $msg_type = "danger";
    } elseif (empty($amount)) {
        $msg = "Error: You must enter the Fine Amount.";
        $msg_type = "danger";
    } elseif (empty($reason)) {
        $msg = "Error: You must enter a Reason for the fine.";
        $msg_type = "danger";
    } elseif ($amount <= 0) {
        $msg = "Error: Fine amount must be a positive number.";
        $msg_type = "danger";
    } elseif (!preg_match("/^[0-9]{2}[A-Z]{5}[0-9]{5}$/", $enrollment_no)) {
        $msg = "Error: Invalid Enrollment Format. Example: 24SOEAI11738";
        $msg_type = "danger";
    } else {
        // Check if student exists by enrollment number
        $check_stmt = $conn->prepare("SELECT id FROM students WHERE enrollment_no = ?");
        $check_stmt->bind_param("s", $enrollment_no);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $student = $check_result->fetch_assoc();
            $student_id = $student['id'];

            $stmt = $conn->prepare("INSERT INTO fines (student_id, amount, reason, status) VALUES (?, ?, ?, 'Unpaid')");
            $stmt->bind_param("ids", $student_id, $amount, $reason);

            if ($stmt->execute()) {
                $msg = "Fine Issued Successfully to Enrollment: $enrollment_no";
                $msg_type = "success";
            } else {
                $msg = "Error: " . $stmt->error;
                $msg_type = "danger";
            }
            $stmt->close();
        } else {
            $msg = "Error: Enrollment Number not found.";
            $msg_type = "danger";
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Fine | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #b30000;
            --sidebar-bg: #1a1a1a;
        }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 600px; margin-top: 80px; margin-bottom: 60px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; padding: 40px; background: white; }
        
        .btn-premium { 
            background: var(--primary-red); 
            color: white; 
            border-radius: 12px; 
            font-weight: 700; 
            padding: 14px; 
            border: none; 
            transition: 0.3s; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-premium:hover { background: #800000; box-shadow: 0 8px 25px rgba(179, 0, 0, 0.3); transform: translateY(-2px); color: white; }
        
        .form-label { font-weight: 700; color: #444; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
        .form-control { border-radius: 12px; padding: 14px; border: 1px solid #e0e0e0; background: #fafafa; transition: 0.3s; }
        .form-control:focus { border-color: var(--primary-red); background: #fff; box-shadow: 0 0 0 0.25rem rgba(179, 0, 0, 0.05); }
        
        .back-link { color: #888; text-decoration: none; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; }
        .back-link:hover { color: var(--primary-red); }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="manage_fines.php" class="back-link"><i class="fa-solid fa-arrow-left me-2"></i> Back to Fines</a>
        <div class="text-end">
            <h3 class="fw-bold text-dark mb-0">Issue Student Fine</h3>
            <p class="text-muted small mb-0">Record a rule violation using Enrollment Number.</p>
        </div>
    </div>

    <?php if (isset($msg) && $msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <i class="fa-solid <?php echo $msg_type == 'success' ? 'fa-circle-check' : 'fa-circle-xmark'; ?> me-2"></i>
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="card">
        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Student Enrollment Number</label>
                <input type="text" name="enrollment_no" class="form-control" placeholder="e.g. 24SOEAI11738" pattern="[0-9]{2}[A-Z]{5}[0-9]{5}" title="Format: 24SOEAI11738" required>
                <div class="small text-muted mt-2"><i class="fa-solid fa-circle-info me-1"></i> IDENTIFY student by Enrollment Number only.</div>
            </div>

            <div class="mb-4">
                <label class="form-label">Fine Amount (₹)</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-indian-rupee-sign text-muted"></i></span>
                    <input type="number" name="amount" class="form-control border-start-0" placeholder="0.00" required min="1" style="border-radius: 0 12px 12px 0;">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Reason for Fine</label>
                <textarea name="reason" class="form-control" rows="4" placeholder="e.g. Damaging hostel property, excessive noise after hours..." required></textarea>
            </div>

            <button name="submit" type="submit" class="btn btn-premium w-100 shadow-sm mt-2">
                <i class="fa-solid fa-receipt me-2"></i> Issue Fine Now
            </button>
        </form>
    </div>
</div>

</body>
</html>