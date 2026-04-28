<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

if (isset($_POST['submit'])) {
    $fee_title = trim($_POST['fee_title']);
    $description = trim($_POST['description']);
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];

    if (empty($fee_title) || empty($amount) || empty($due_date)) {
        $msg = "Please fill in all required fields.";
        $msg_type = "danger";
    } else {
        $stmt = $conn->prepare("INSERT INTO fees (fee_title, description, amount, due_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $fee_title, $description, $amount, $due_date);

        if ($stmt->execute()) {
            $msg = "Fee structure added successfully!";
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
    <title>Add Fee Structure | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #b30000;
            --sidebar-bg: #1a1a1a;
        }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 800px; margin-top: 60px; margin-bottom: 60px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; padding: 40px; }
        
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
        <a href="manage_fees.php" class="back-link"><i class="fa-solid fa-arrow-left me-2"></i> Back to Fees</a>
        <div class="text-end">
            <h3 class="fw-bold text-dark mb-0">Create Fee Structure</h3>
            <p class="text-muted small mb-0">Define a new fee type for the hostel portal.</p>
        </div>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <i class="fa-solid <?php echo $msg_type == 'success' ? 'fa-circle-check' : 'fa-circle-xmark'; ?> me-2"></i>
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card">
        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Fee Title</label>
                <input type="text" name="fee_title" class="form-control" placeholder="e.g., Semester 1 Fee" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Description (Optional)</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Provide details about what this fee covers..."></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Amount (₹)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-indian-rupee-sign text-muted"></i></span>
                        <input type="number" name="amount" class="form-control border-start-0" placeholder="0.00" required min="1" style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>

            <button name="submit" type="submit" class="btn btn-premium w-100 mt-2 shadow-sm">
                <i class="fa-solid fa-plus me-2"></i> Add Fee Structure
            </button>
        </form>
    </div>
</div>

    <div class="text-center mt-4 mb-5">
        <a href="manage_fees.php" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Fee Management
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
