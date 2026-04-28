<?php
session_start();
include("../config/db.php");
if (file_exists("../vendor/autoload.php")) {
    require("../vendor/autoload.php");
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];

    if ($action == 'Approved') {
        // Fetch payment details for receipt
        $payment_stmt = $conn->prepare("SELECT fp.*, s.name as student_name, s.enrollment_no, f.fee_title 
                                        FROM fee_payments fp 
                                        JOIN students s ON fp.student_id = s.id 
                                        JOIN fees f ON fp.fee_id = f.id 
                                        WHERE fp.id = ?");
        $payment_stmt->bind_param("i", $id);
        $payment_stmt->execute();
        $payment_result = $payment_stmt->get_result();
        
        if ($payment_result->num_rows > 0) {
            $payment = $payment_result->fetch_assoc();

            // Ensure receipts directory exists
            $receipts_dir = __DIR__ . '/../receipts';
            if (!is_dir($receipts_dir)) {
                mkdir($receipts_dir, 0777, true);
            }

            // Generate PDF
            if (class_exists('TCPDF')) {
                $pdf = new TCPDF();
                $pdf->AddPage();
                $pdf->SetFont('helvetica', 'B', 16);
                $pdf->Cell(0, 10, 'RK University - Official Fee Receipt', 0, 1, 'C');
                $pdf->SetFont('helvetica', '', 12);
                $pdf->Ln(10);
                $html = '<p><b>Receipt ID:</b> RKU-' . $id . '</p>'.
                        '<p><b>Student Name:</b> ' . $payment['student_name'] . '</p>'.
                        '<p><b>Enrollment No:</b> ' . $payment['enrollment_no'] . '</p>'.
                        '<p><b>Fee Title:</b> ' . $payment['fee_title'] . '</p>'.
                        '<p><b>Amount Paid:</b> Rs. ' . number_format($payment['amount_paid'], 2) . '</p>'.
                        '<p><b>Transaction ID:</b> ' . $payment['transaction_id'] . '</p>'.
                        '<p><b>Payment Date:</b> ' . date('d-m-Y', strtotime($payment['payment_date'])) . '</p>';
                $pdf->writeHTML($html, true, false, true, false, '');
                
                // Add Paid Stamp
                $stamp_path = realpath(__DIR__ . '/../assets/paid_stamp.png');
                if ($stamp_path && file_exists($stamp_path)) {
                    // Get current Y position to place stamp below text
                    $currentY = $pdf->GetY();
                    $pdf->Image($stamp_path, 110, $currentY + 10, 60, 60, 'PNG');
                }

                $receipt_filename = 'receipt-' . $id . '.pdf';
                $receipt_full_path = $receipts_dir . '/' . $receipt_filename;
                $pdf->Output($receipt_full_path, 'F');

                $receipt_db_path = '../receipts/' . $receipt_filename;
                $stmt = $conn->prepare("UPDATE fee_payments SET status = 'Approved', receipt_path = ? WHERE id = ?");
                $stmt->bind_param("si", $receipt_db_path, $id);
            } else {
                // If TCPDF is not installed, just approve without receipt for now
                $stmt = $conn->prepare("UPDATE fee_payments SET status = 'Approved' WHERE id = ?");
                $stmt->bind_param("i", $id);
            }
        } else {
            // Handle payment not found
            header("Location: view_fee_payments.php?error=notfound");
            exit();
        }
    } else {
        $stmt = $conn->prepare("UPDATE fee_payments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $action, $id);
    }
    
    $stmt->execute();
    $stmt->close();
    header("Location: view_fee_payments.php");
    exit();
}

$result = $conn->query("SELECT fp.*, s.name as student_name, s.enrollment_no, s.phone, f.fee_title 
                        FROM fee_payments fp
                        LEFT JOIN students s ON fp.student_id = s.id
                        LEFT JOIN fees f ON fp.fee_id = f.id
                        ORDER BY CASE WHEN fp.status = 'Pending' THEN 0 ELSE 1 END, fp.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Payments | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #b30000;
            --sidebar-bg: #1a1a1a;
            --success-green: #198754;
        }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1300px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; }
        
        .table thead { 
            background: var(--sidebar-bg); 
            color: white; 
            text-transform: uppercase; 
            font-size: 12px; 
            letter-spacing: 1px;
        }
        .table thead th { padding: 20px; border: none; }
        .table tbody td { padding: 20px; border-bottom: 1px solid #f8f8f8; }
        .table-hover tbody tr:hover { background-color: #fffafa; }

        .btn-outline-danger {
            border-radius: 12px;
            padding: 10px 24px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .status-badge {
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .student-info .name { font-weight: 750; color: #1a1a1a; font-size: 15px; }
        .student-info .enroll { color: var(--primary-red); font-family: 'Monaco', monospace; font-size: 13px; }
        
        .amount-text { font-weight: 800; color: var(--success-green); font-size: 16px; }
        .transaction-id { background: #f1f3f5; color: #495057; font-family: 'Monaco', monospace; font-size: 12px; padding: 4px 8px; border-radius: 6px; }

        .action-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; transition: 0.3s; }
        .action-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Fee Payment Submissions</h3>
            <p class="text-muted small mb-0">Review and verify student fee payments and generate receipts.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>
    
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Student Details</th>
                        <th>Fee Title</th>
                        <th>Amount</th>
                        <th>Payer</th>
                        <th>Student Proof</th>
                        <th>Official Receipt</th>
                        <th>Status</th>
                        <th class="text-center">Verification</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                            <td>
                                <div class="student-info">
                                    <div class="name"><?php echo $row['student_name']; ?></div>
                                    <div class="enroll"><?php echo $row['enrollment_no']; ?></div>
                                    <div class="small text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?php echo $row['phone']; ?></div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block"><?php echo $row['fee_title']; ?></span>
                                <span class="transaction-id" style="font-size: 10px;"><?php echo $row['transaction_id']; ?></span>
                            </td>
                            <td><div class="amount-text">₹<?php echo number_format($row['amount_paid'], 2); ?></div></td>
                            <td>
                                <?php if (isset($row['paid_by']) && $row['paid_by'] == 'Parent') { ?>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-user-group me-1"></i> Parent
                                    </span>
                                <?php } else { ?>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-user me-1"></i> Student
                                    </span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if (!empty($row['proof_path'])) { ?>
                                    <a href="../receipts/<?php echo basename($row['proof_path']); ?>" target="_blank" class="btn btn-sm btn-outline-primary px-3 rounded-pill"><i class="fa-solid fa-image me-1"></i> Proof</a>
                                <?php } else { ?>
                                    <span class="text-muted small">No Proof</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Approved') { ?>
                                    <div class="d-flex flex-column gap-2">
                                        <a href="../student/view_receipt.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-sm btn-dark px-3 rounded-pill"><i class="fa-solid fa-file-pdf me-1"></i> Official Receipt</a>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill"><i class="fa-solid fa-check-double me-1"></i> Available to Student</span>
                                    </div>
                                <?php } else { ?>
                                    <span class="text-muted small">N/A</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php 
                                    $status_class = 'warning';
                                    if ($row['status'] == 'Approved') $status_class = 'success';
                                    if ($row['status'] == 'Rejected') $status_class = 'danger';
                                ?>
                                <span class="badge status-badge bg-<?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="?action=Approved&id=<?php echo $row['id']; ?>" class="action-btn btn btn-success btn-sm"><i class="fa-solid fa-check me-1"></i> Approve</a>
                                        <a href="?action=Rejected&id=<?php echo $row['id']; ?>" class="action-btn btn btn-danger btn-sm"><i class="fa-solid fa-xmark me-1"></i> Reject</a>
                                    </div>
                                <?php } else { ?>
                                    <span class="badge bg-light text-muted border px-3 py-2 rounded-pill">Processed</span>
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
