<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['parent_id'];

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
    
    // Ensure receipts directory exists
    $receipts_dir = "../receipts";
    if (!is_dir($receipts_dir)) {
        mkdir($receipts_dir, 0777, true);
    }
    
    $receipt_path = "receipts/" . time() . "_" . basename($receipt_name);
    $full_receipt_path = "../" . $receipt_path;

    if (empty($fee_id) || empty($transaction_id) || empty($receipt_name)) {
        $_SESSION['msg'] = "Please fill all fields and upload a receipt.";
        $_SESSION['msg_type'] = "danger";
    } else {
        if (move_uploaded_file($receipt_tmp, $full_receipt_path)) {
            $fee_stmt = $conn->prepare("SELECT amount FROM fees WHERE id = ?");
            $fee_stmt->bind_param("i", $fee_id);
            $fee_stmt->execute();
            $fee = $fee_stmt->get_result()->fetch_assoc();
            $amount_paid = $fee['amount'];

            // Record as Parent payment
            $stmt = $conn->prepare("INSERT INTO fee_payments (student_id, fee_id, amount_paid, transaction_id, proof_path, paid_by) VALUES (?, ?, ?, ?, ?, 'Parent')");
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
    <title>Submit Payment | RKU Parent Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 700px; margin-top: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); padding: 40px; background: white; }
        .btn-premium { background: #b30000; color: white; border-radius: 12px; font-weight: 700; padding: 12px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .form-control, .form-select { border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0; background: #fafafa; }
    </style>
</head>
<body>
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Submit Fee Payment</h3>
        <a href="fees.php" class="btn btn-outline-danger shadow-sm px-4 rounded-pill">← Back</a>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">WARD NAME</label>
                <input type="text" class="form-control" value="<?php echo $student_data['name']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">ENROLLMENT NUMBER</label>
                <input type="text" class="form-control" value="<?php echo $student_data['enrollment_no']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">SELECT FEE TYPE</label>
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
                <label class="form-label small fw-bold text-muted">TRANSACTION ID (UTR)</label>
                <input type="text" name="transaction_id" class="form-control" placeholder="Enter transaction reference number" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">UPLOAD PAYMENT PROOF (IMAGE/PDF)</label>
                <input type="file" name="receipt" class="form-control" accept="image/*,.pdf" required>
            </div>
            <button type="submit" name="submit" class="btn btn-premium w-100 shadow-sm">
                <i class="fa-solid fa-cloud-arrow-up me-2"></i> Submit Payment Details
            </button>
        </form>
    </div>
</div>
</body>
</html>
