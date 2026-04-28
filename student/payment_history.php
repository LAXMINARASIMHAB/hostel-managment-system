<?php
include("auth.php");

$student_id = $_SESSION['student_id'];

$result = $conn->query("SELECT fp.*, f.fee_title 
                        FROM fee_payments fp
                        JOIN fees f ON fp.fee_id = f.id
                        WHERE fp.student_id = $student_id
                        ORDER BY fp.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1000px; margin-top: 50px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .table thead { background: #b30000; color: white; }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">My Payment History</h3>
        <a href="dashboard.php" class="btn btn-outline-danger">← Dashboard</a>
    </div>
    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fee Type</th>
                        <th>Amount</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['fee_title']; ?></td>
                            <td class="fw-semibold text-success">₹<?php echo number_format($row['amount_paid'], 2); ?></td>
                            <td><span class="badge bg-secondary"><?php echo $row['transaction_id']; ?></span></td>
                            <td>
                                <?php 
                                    $status_class = 'text-dark';
                                    if ($row['status'] == 'Approved') $status_class = 'success';
                                    if ($row['status'] == 'Rejected') $status_class = 'danger';
                                ?>
                                <span class="badge bg-<?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Approved') { ?>
                                    <a href="view_receipt.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-sm btn-dark px-3 rounded-pill shadow-sm"><i class="fa-solid fa-file-pdf me-1"></i> Official Receipt</a>
                                <?php } else { ?>
                                    <span class="text-muted small">Not Available</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
