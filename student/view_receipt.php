<?php
session_start();
include("../config/db.php");

// If student is logged in, enforce password change
if (isset($_SESSION['student_id'])) {
    $sid = $_SESSION['student_id'];
    $check_temp_pass = $conn->query("SELECT temp_password FROM students WHERE id = '$sid'");
    $student_data = $check_temp_pass->fetch_assoc();
    if ($student_data['temp_password'] != NULL) {
        header("Location: change_password.php");
        exit();
    }
}

// Check if student, admin, or parent is logged in
if (!isset($_SESSION['student_id']) && !isset($_SESSION['admin_id']) && !isset($_SESSION['parent_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Error: Payment ID missing.");
}

$id = $_GET['id'];

// Fetch payment and student details
$sql = "SELECT fp.*, s.name, s.enrollment_no, s.hostel, s.room_no, s.photo_path, s.phone, f.fee_title 
        FROM fee_payments fp
        JOIN students s ON fp.student_id = s.id
        JOIN fees f ON fp.fee_id = f.id
        WHERE fp.id='$id' AND fp.status='Approved'";

// Security check for non-admin users
if (!isset($_SESSION['admin_id'])) {
    $current_user_id = $_SESSION['student_id'] ?? $_SESSION['parent_id'];
    $sql .= " AND fp.student_id = '$current_user_id'";
}

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Error: Receipt not found or payment not approved yet.");
}

$data = $result->fetch_assoc();

// QR Code Data for verification
$qr_data = "FEE-RECEIPT-RKU-" . $data['id'] . "\nStudent: " . $data['name'] . "\nEnrollment: " . $data['enrollment_no'] . "\nFee: " . $data['fee_title'] . "\nAmount: Rs. " . number_format($data['amount_paid'], 2);
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=" . urlencode($qr_data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Fee Receipt | RK University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }

        .receipt-container {
            max-width: 750px;
            margin: 20px auto;
            background: #ffffff; /* White Background as requested */
            border: 2px solid #333;
            border-radius: 0; /* More formal look */
            padding: 50px;
            position: relative;
            box-shadow: 0 15px 45px rgba(0,0,0,0.05);
        }

        .header-logo {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #b30000;
            padding-bottom: 20px;
        }

        .header-logo h2 {
            color: #b30000;
            font-weight: 850;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .header-logo p {
            color: #333;
            font-size: 14px;
            margin: 5px 0 0;
            font-weight: 700;
            text-transform: uppercase;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .receipt-table th, .receipt-table td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
        }

        .receipt-table th {
            background-color: #f8f9fa;
            font-weight: 750;
            color: #555;
            text-transform: uppercase;
            width: 30%;
        }

        .receipt-table td {
            color: #000;
            font-weight: 600;
        }

        .student-photo {
            width: 120px;
            height: 120px;
            border: 1px solid #ddd;
            object-fit: cover;
        }

        .qr-section {
            background: white;
            padding: 10px;
            border: 1px solid #ddd;
            display: inline-block;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 120px;
            color: rgba(0, 0, 0, 0.03);
            font-weight: 900;
            pointer-events: none;
            z-index: 0;
            text-transform: uppercase;
        }

        .paid-stamp {
            position: absolute;
            bottom: 100px;
            right: 50px;
            width: 150px;
            opacity: 0.8;
            transform: rotate(-15deg);
            z-index: 1;
        }

        .btn-download {
            background: #000;
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 4px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-download:hover {
            background: #333;
            transform: translateY(-2px);
        }

        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .receipt-container { 
                box-shadow: none; 
                margin: 0; 
                border: 1px solid #000;
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="text-center no-print mb-5">
    <?php if (isset($_SESSION['parent_id'])) { ?>
        <a href="../parent/fees.php" class="btn btn-outline-dark px-4 me-3 fw-bold rounded-pill">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to Fees
        </a>
    <?php } elseif (isset($_SESSION['admin_id'])) { ?>
        <a href="../admin/view_fee_payments.php" class="btn btn-outline-dark px-4 me-3 fw-bold rounded-pill">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to Payments
        </a>
    <?php } else { ?>
        <a href="payment_history.php" class="btn btn-outline-dark px-4 me-3 fw-bold rounded-pill">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to History
        </a>
    <?php } ?>
    <button onclick="window.print()" class="btn-download shadow-sm">
        <i class="fa-solid fa-print me-2"></i> Print Official Receipt
    </button>
</div>

<div class="receipt-container">
    <div class="watermark">OFFICIAL</div>
    
    <div class="header-logo">
        <h2>RK UNIVERSITY</h2>
        <p>Official Hostel Fee Receipt</p>
    </div>

    <div class="row mb-4">
        <div class="col-8">
            <h5 class="fw-bold mb-3 text-decoration-underline">Payment Details</h5>
            <table class="receipt-table">
                <tr>
                    <th>Receipt No</th>
                    <td class="text-danger">#RKU-FEE-<?php echo $data['id']; ?></td>
                </tr>
                <tr>
                    <th>Date of Issue</th>
                    <td><?php echo date('d-m-Y'); ?></td>
                </tr>
                <tr>
                    <th>Enrollment No</th>
                    <td><?php echo $data['enrollment_no']; ?></td>
                </tr>
                <tr>
                    <th>Student Name</th>
                    <td><?php echo strtoupper($data['name']); ?></td>
                </tr>
            </table>
        </div>
        <div class="col-4 text-end">
            <?php if (!empty($data['photo_path'])) { ?>
                <img src="../<?php echo $data['photo_path']; ?>" class="student-photo" alt="Student">
            <?php } else { ?>
                <div class="student-photo bg-light d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-user text-muted fa-3x"></i>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h5 class="fw-bold mb-3 text-decoration-underline">Fee Breakdown</h5>
            <table class="receipt-table">
                <thead>
                    <tr>
                        <th style="width: 70%;">Description</th>
                        <th style="width: 30%; text-align: right;">Amount (INR)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $data['fee_title']; ?> (Hostel Fees)</td>
                        <td style="text-align: right;">₹<?php echo number_format($data['amount_paid'], 2); ?></td>
                    </tr>
                    <tr style="background: #fdfdfd;">
                        <th style="text-align: right;">Total Amount Paid</th>
                        <td style="text-align: right; font-size: 18px; color: #198754;">₹<?php echo number_format($data['amount_paid'], 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-7">
            <h5 class="fw-bold mb-3 text-decoration-underline">Additional Info</h5>
            <table class="receipt-table">
                <tr>
                    <th>Transaction ID</th>
                    <td><?php echo $data['transaction_id']; ?></td>
                </tr>
                <tr>
                    <th>Payment Mode</th>
                    <td>Online Transfer</td>
                </tr>
                <tr>
                    <th>Hostel / Room</th>
                    <td><?php echo $data['hostel'] . " / Room " . $data['room_no']; ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td class="text-success">SUCCESSFULLY VERIFIED</td>
                </tr>
            </table>
            
            <div class="mt-4">
                <p class="small text-muted mb-0">Note: This is an electronically generated document and does not require a physical signature.</p>
            </div>
        </div>
        <div class="col-5 text-center">
            <div class="qr-section mb-3">
                <img src="<?php echo $qr_url; ?>" alt="QR Code">
            </div>
            <p class="small fw-bold text-muted mb-0">SCAN TO VERIFY</p>
            
            <!-- Official Stamp -->
            <img src="../assets/paid_stamp.png" class="paid-stamp" alt="Paid Stamp">
        </div>
    </div>

    <div class="mt-5 pt-4 border-top text-center">
        <p class="text-muted" style="font-size: 12px;">
            RK University Hostel Management System<br>
            Rajkot-Bhavnagar Highway, Kasturbadham, Rajkot, Gujarat 360020<br>
            © <?php echo date('Y'); ?> All Rights Reserved.
        </p>
    </div>
</div>

</body>
</html>
