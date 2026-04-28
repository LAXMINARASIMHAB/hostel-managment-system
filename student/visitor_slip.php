<?php
include("auth.php");

if (!isset($_GET['id'])) {
    header("Location: visitor_requests.php");
    exit();
}

$id = $_GET['id'];
$student_id = $_SESSION['student_id'];

// Fetch visitor request and student details
$sql = "SELECT vr.*, s.name as student_name, s.enrollment_no, s.hostel, s.room_no, s.photo_path 
        FROM visitor_requests vr
        JOIN students s ON vr.student_id = s.id
        WHERE vr.id='$id' AND vr.student_id='$student_id' AND vr.status='Approved'";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Error: Visitor pass not found or not approved yet.");
}

$data = $result->fetch_assoc();

// QR Code Data
$qr_data = "VISITOR-PASS-RKU-" . $data['id'] . "\nVisitor: " . $data['visitor_name'] . "\nStudent: " . $data['student_name'] . "\nStatus: " . $data['status'];
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=" . urlencode($qr_data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Visitor Pass | RKU Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }

        .pass-container {
            max-width: 550px;
            margin: 20px auto;
            background: #fff0f5; /* Light Pink Background */
            border: 2px dashed #ff69b4;
            border-radius: 20px;
            padding: 30px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .header-logo {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid rgba(255, 105, 180, 0.2);
            padding-bottom: 15px;
        }

        .header-logo h2 {
            color: #b30000;
            font-weight: 800;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header-logo p {
            color: #666;
            font-size: 12px;
            margin: 5px 0 0;
            font-weight: 600;
        }

        .detail-row {
            display: flex;
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding-bottom: 8px;
        }

        .detail-label {
            width: 140px;
            font-weight: 700;
            color: #555;
            font-size: 13px;
            text-transform: uppercase;
        }

        .detail-value {
            flex: 1;
            font-weight: 600;
            color: #000;
            font-size: 14px;
        }

        .qr-section {
            background: white;
            padding: 15px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 80px;
            color: rgba(255, 105, 180, 0.1);
            font-weight: 900;
            pointer-events: none;
            z-index: 0;
            text-transform: uppercase;
        }

        .btn-download {
            background: #b30000;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-download:hover {
            background: #800000;
            transform: translateY(-2px);
        }

        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .pass-container { 
                box-shadow: none; 
                margin: 0; 
                border: 2px solid #ff69b4;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="text-center no-print mb-4">
    <a href="visitor_requests.php" class="btn btn-outline-danger rounded-pill px-4 me-2">
        <i class="fa-solid fa-arrow-left me-2"></i> Back to Requests
    </a>
    <button onclick="window.print()" class="btn-download shadow-sm">
        <i class="fa-solid fa-print me-2"></i> Print / Download Pass
    </button>
</div>

<div class="pass-container">
    <div class="watermark">Approved</div>
    
    <div class="header-logo">
        <h2>RK University</h2>
        <p>OFFICIAL VISITOR ENTRY PASS</p>
    </div>

    <div class="row align-items-center mb-4">
        <div class="col-12">
            <div class="detail-row">
                <span class="detail-label">Pass ID</span>
                <span class="detail-value text-danger">#RKU-VP-<?php echo $data['id']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Visitor Name</span>
                <span class="detail-value"><?php echo strtoupper($data['visitor_name']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Relation</span>
                <span class="detail-value"><?php echo $data['relation']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Hostel Student</span>
                <span class="detail-value"><?php echo $data['student_name']; ?> (<?php echo $data['enrollment_no']; ?>)</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Room / Hostel</span>
                <span class="detail-value"><?php echo $data['room_no']; ?> / <?php echo $data['hostel']; ?></span>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-7">
            <div class="detail-row">
                <span class="detail-label">Visit Date</span>
                <span class="detail-value fw-bold text-primary"><?php echo date('d-m-Y', strtotime($data['visit_date'])); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Visit Time</span>
                <span class="detail-value fw-bold text-primary"><?php echo date('h:i A', strtotime($data['visit_time'])); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Reason</span>
                <span class="detail-value"><?php echo htmlspecialchars($data['reason']); ?></span>
            </div>
            <div class="mt-4 text-success fw-bold">
                <i class="fa-solid fa-circle-check"></i> VERIFIED BY ADMIN
            </div>
        </div>
        <div class="col-md-5 text-center">
            <div class="qr-section">
                <img src="<?php echo $qr_url; ?>" alt="QR Code">
                <div class="small fw-bold text-muted mt-2" style="font-size: 10px;">SCAN FOR ENTRY</div>
            </div>
        </div>
    </div>

    <div class="mt-4 pt-3 border-top text-center">
        <p class="text-muted" style="font-size: 10px; line-height: 1.4;">
            This visitor pass is electronically generated and valid for one-time entry only.<br>
            Visitor must carry a valid ID proof along with this pass.<br>
            © <?php echo date('Y'); ?> RK University.
        </p>
    </div>
</div>

</body>
</html>
