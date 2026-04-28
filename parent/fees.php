<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['parent_id'];

// FETCH ASSIGNED FEES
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

$fees_list = [];
while($row = $result->fetch_assoc()){
    $fees_list[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Records | RKU Parent Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 900px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .fee-item { border-bottom: 1px solid #f0f0f0; padding: 25px 0; }
        .fee-item:last-child { border-bottom: none; }
        .btn-receipt { background: #000; color: white; border-radius: 12px; font-weight: 700; padding: 10px 20px; text-decoration: none; display: inline-block; }
        .btn-receipt:hover { background: #333; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Fee Records</h3>
            <p class="text-muted small mb-0">Live fee status and official payment receipts for your ward.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm px-4 rounded-pill">← Dashboard</a>
    </div>

    <div class="card p-4">
        <?php if (empty($fees_list)) { ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-file-invoice fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted">No fee structures assigned yet.</p>
            </div>
        <?php } ?>

        <?php foreach ($fees_list as $row) { ?>
            <div class="fee-item d-flex justify-content-between align-items-center">
                <div style="flex: 1;">
                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['fee_title']); ?></h5>
                    <p class="text-muted small mb-2"><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-light text-dark border"><i class="fa-solid fa-calendar-day me-1"></i> Due: <?php echo date('d M, Y', strtotime($row['due_date'])); ?></span>
                    </div>
                </div>
                <div class="text-end ms-4">
                    <h4 class="fw-bold text-dark mb-3">₹<?php echo number_format($row['amount'], 2); ?></h4>
                    
                    <?php if (!$row['payment_id'] || $row['payment_status'] == 'Rejected') { ?>
                        <div class="d-flex flex-column gap-2">
                            <span class="badge bg-danger p-2 px-3 rounded-pill mb-1"><i class="fa-solid fa-clock me-1"></i> Unpaid</span>
                            <a href="submit_fee.php?fee_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm rounded-pill fw-bold shadow-sm">
                                <i class="fa-solid fa-credit-card me-1"></i> Pay Now
                            </a>
                        </div>
                    <?php } elseif ($row['payment_status'] == 'Pending') { ?>
                        <span class="badge bg-warning text-dark p-2 px-3 rounded-pill"><i class="fa-solid fa-spinner fa-spin me-1"></i> Pending Verification</span>
                    <?php } elseif ($row['payment_status'] == 'Approved') { ?>
                        <div class="d-flex flex-column gap-2">
                            <span class="badge bg-success p-2 px-3 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i> Payment Successful</span>
                            <a href="../student/view_receipt.php?id=<?php echo $row['payment_id']; ?>" target="_blank" class="btn btn-receipt shadow-sm">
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
