<?php
include("auth.php");

$student_id = $_SESSION['student_id'];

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

// Fetch student details
$student_stmt = $conn->prepare("SELECT name, enrollment_no, phone FROM students WHERE id = ?");
$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();
$student_data = $student_stmt->get_result()->fetch_assoc();
$student_stmt->close();

$selected_fee_id = isset($_GET['fee_id']) ? $_GET['fee_id'] : "";

if (isset($_POST['submit'])) {
    $fee_id = $_POST['fee_id'];
    $transaction_id = trim($_POST['transaction_id']);
    $receipt_name = $_FILES['receipt']['name'];
    $receipt_tmp = $_FILES['receipt']['tmp_name'];
    $receipt_path = "../receipts/" . time() . "_" . basename($receipt_name);

    if (empty($fee_id) || empty($transaction_id) || empty($receipt_name)) {
        $_SESSION['msg'] = "Please fill all fields and upload a receipt.";
        $_SESSION['msg_type'] = "danger";
    } else {
        if (move_uploaded_file($receipt_tmp, $receipt_path)) {
            $fee_stmt = $conn->prepare("SELECT amount FROM fees WHERE id = ?");
            $fee_stmt->bind_param("i", $fee_id);
            $fee_stmt->execute();
            $fee = $fee_stmt->get_result()->fetch_assoc();
            $amount_paid = $fee['amount'];

            $stmt = $conn->prepare("INSERT INTO fee_payments (student_id, fee_id, amount_paid, transaction_id, proof_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iidss", $student_id, $fee_id, $amount_paid, $transaction_id, $receipt_path);

            if ($stmt->execute()) {
                $_SESSION['msg'] = "Fee payment submitted successfully!";
                $_SESSION['msg_type'] = "success";
            } else {
                $_SESSION['msg'] = "Error: " . $stmt->error;
                $_SESSION['msg_type'] = "danger";
            }
            $stmt->close();
        } else {
            $_SESSION['msg'] = "Failed to upload receipt.";
            $_SESSION['msg_type'] = "danger";
        }
    }
    header("Location: submit_fee.php" . ($selected_fee_id ? "?fee_id=$selected_fee_id" : ""));
    exit();
}

$fees_result = $conn->query("SELECT f.* FROM fee_assignments fa 
                           JOIN fees f ON fa.fee_id = f.id 
                           WHERE fa.student_id = '$student_id' 
                           ORDER BY f.fee_title ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Fee Payment | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 700px; margin-top: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-premium { background: #b30000; color: white; border-radius: 12px; font-weight: 600; padding: 12px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; box-shadow: 0 5px 15px rgba(179, 0, 0, 0.3); color: white; }
        .form-control, .form-select { border-radius: 10px; padding: 12px; border: 1px solid #eee; }
        .form-control:focus, .form-select:focus { border-color: #b30000; box-shadow: 0 0 0 0.25rem rgba(179, 0, 0, 0.1); }
        .readonly-field { background-color: #f8f9fa; cursor: not-allowed; }
    </style>
</head>
<body>
<div class="container mb-5">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Submit Fee Payment</h3>
        <p class="text-muted">Upload your payment details for verification</p>
    </div>

    <?php if ($msg) { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show rounded-3" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card p-4">
        <form method="POST" enctype="multipart/form-data">
            
            <h5 class="fw-bold mb-3 border-bottom pb-2">Student Details</h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Student Name</label>
                    <input type="text" class="form-control readonly-field" value="<?php echo htmlspecialchars($student_data['name']); ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Enrollment Number</label>
                    <input type="text" class="form-control readonly-field" value="<?php echo htmlspecialchars($student_data['enrollment_no']); ?>" readonly>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Phone Number</label>
                <input type="text" class="form-control readonly-field" value="<?php echo htmlspecialchars($student_data['phone']); ?>" readonly>
            </div>

            <h5 class="fw-bold mb-3 border-bottom pb-2">Payment Details</h5>

            <div class="mb-3">
                <label class="form-label fw-semibold">Select Fee Type</label>
                <select name="fee_id" class="form-select" required>
                    <option value="">-- Choose Fee --</option>
                    <?php while($row = $fees_result->fetch_assoc()) { 
                        $selected = ($row['id'] == $selected_fee_id) ? "selected" : "";
                    ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>><?php echo $row['fee_title']; ?> (₹<?php echo number_format($row['amount'], 2); ?>)</option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Transaction ID / UTR Number</label>
                <input type="text" name="transaction_id" class="form-control" placeholder="Enter bank transaction ID" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Upload Payment Receipt</label>
                <input type="file" name="receipt" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                <div class="form-text">Accepted formats: JPG, PNG, PDF. Max size: 2MB.</div>
            </div>

            <button type="submit" name="submit" class="btn btn-premium w-100">
                <i class="fa-solid fa-cloud-arrow-up me-2"></i> Submit Payment Details
            </button>
        </form>
    </div>
    
    <div class="text-center mt-4">
        <a href="dashboard.php" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
