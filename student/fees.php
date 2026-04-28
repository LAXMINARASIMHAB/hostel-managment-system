<?php
include("auth.php");

$student_id = $_SESSION['student_id'];

// Fetch assigned fees and check payment status
$sql = "SELECT f.*, p.id as payment_id, p.status as payment_status 
        FROM fee_assignments fa
        JOIN fees f ON fa.fee_id = f.id
        LEFT JOIN fee_payments p ON f.id = p.fee_id AND p.student_id = ?
        WHERE fa.student_id = ?
        ORDER BY f.due_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $student_id, $student_id);
$stmt->execute();
$result = $stmt->get_result();

// Count unpaid fees for notification
$unpaid_count = 0;
$fees_list = [];
while($row = $result->fetch_assoc()){
    if(!$row['payment_id'] || $row['payment_status'] == 'Rejected') $unpaid_count++;
    $fees_list[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fees | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 900px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .fee-item { border-bottom: 1px solid #f0f0f0; padding: 25px 0; }
        .fee-item:last-child { border-bottom: none; }
        .btn-pay { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 10px 25px; transition: 0.3s; border: none; }
        .btn-pay:hover { background: #800000; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(179, 0, 0, 0.2); color: white; }
        .btn-paid { background: #198754; color: white; border-radius: 12px; font-weight: 700; padding: 10px 25px; border: none; cursor: default; }
        .btn-pending { background: #ffc107; color: #000; border-radius: 12px; font-weight: 700; padding: 10px 25px; border: none; cursor: default; }
        .btn-receipt { background: #000; color: white; border-radius: 12px; font-weight: 700; padding: 10px 25px; border: none; transition: 0.3s; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-receipt:hover { background: #333; transform: translateY(-2px); color: white; }
        .unpaid-alert { background: #fff; border-left: 5px solid var(--primary-red); border-radius: 15px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">My Hostel Fees</h3>
            <p class="text-muted small mb-0">Manage your fee structure and download official receipts.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm px-4 rounded-pill">← Dashboard</a>
    </div>

    <?php if ($unpaid_count > 0) { ?>
        <div class="unpaid-alert mb-4 d-flex align-items-center">
            <i class="fa-solid fa-circle-exclamation text-danger fs-4 me-3"></i>
            <div>
                <h6 class="fw-bold text-danger mb-0">Payment Action Required</h6>
                <p class="text-muted small mb-0">You have <?php echo $unpaid_count; ?> pending fee(s). Please complete the payment to avoid penalties.</p>
            </div>
        </div>
    <?php } ?>

    <div class="card p-4">
        <?php if (empty($fees_list)) { ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-file-invoice fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted">No fee structures assigned to you yet.</p>
            </div>
        <?php } ?>

        <?php foreach ($fees_list as $row) { ?>
            <div class="fee-item d-flex justify-content-between align-items-center">
                <div style="flex: 1;">
                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['fee_title']); ?></h5>
                    <p class="text-muted small mb-2"><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-light text-dark border"><i class="fa-solid fa-calendar-day me-1"></i> Due: <?php echo date('d M, Y', strtotime($row['due_date'])); ?></span>
                        <?php if ($row['payment_status'] == 'Rejected') { ?>
                            <span class="badge bg-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Previous Payment Rejected</span>
                        <?php } ?>
                    </div>
                </div>
                <div class="text-end ms-4">
                    <h4 class="fw-bold text-dark mb-3">₹<?php echo number_format($row['amount'], 2); ?></h4>
                    
                    <?php if (!$row['payment_id'] || $row['payment_status'] == 'Rejected') { ?>
                        <a href="submit_fee.php?fee_id=<?php echo $row['id']; ?>" class="btn btn-pay btn-sm"><i class="fa-solid fa-credit-card me-2"></i>Pay Now</a>
                    <?php } elseif ($row['payment_status'] == 'Pending') { ?>
                        <button class="btn btn-pending btn-sm"><i class="fa-solid fa-clock me-2"></i>Pending Approval</button>
                    <?php } elseif ($row['payment_status'] == 'Approved') { ?>
                        <div class="d-flex flex-column gap-2">
                            <button class="btn btn-paid btn-sm" disabled><i class="fa-solid fa-circle-check me-2"></i>Approved</button>
                            <a href="view_receipt.php?id=<?php echo $row['payment_id']; ?>" target="_blank" class="btn btn-receipt shadow-sm">
                                <i class="fa-solid fa-file-pdf me-2"></i>Official Receipt
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
