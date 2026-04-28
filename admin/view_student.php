<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$student_id = $_GET['id'];

// FETCH STUDENT INFO
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student not found.");
}

// FETCH ADDITIONAL INFO (Fees, Fines, Outpasses)
$unpaid_fees_sql = $conn->query("SELECT COUNT(*) as total FROM fee_assignments fa JOIN fees f ON fa.fee_id = f.id WHERE fa.student_id = '$student_id' AND f.id NOT IN (SELECT fee_id FROM fee_payments WHERE student_id='$student_id' AND status='Approved')");
$unpaid_fees_count = $unpaid_fees_sql->fetch_assoc()['total'] ?? 0;

$fines_sql = $conn->query("SELECT SUM(amount) as total FROM fines WHERE student_id='$student_id' AND status='Unpaid'");
$fines_total = $fines_sql->fetch_assoc()['total'] ?? 0;

$outpass_sql = $conn->query("SELECT COUNT(*) as total FROM outpass WHERE student_id='$student_id' AND status='Pending'");
$pending_outpasses = $outpass_sql->fetch_assoc()['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 900px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); padding: 40px; background: white; }
        .student-photo { width: 150px; height: 150px; border-radius: 20px; object-fit: cover; border: 5px solid #fdf2f2; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .detail-row { display: flex; margin-bottom: 15px; border-bottom: 1px solid #f8f8f8; padding-bottom: 10px; }
        .detail-label { width: 180px; font-weight: 700; color: #666; font-size: 13px; text-transform: uppercase; }
        .detail-value { flex: 1; font-weight: 600; color: #000; }
        .stat-badge { padding: 10px 20px; border-radius: 15px; text-align: center; flex: 1; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Student Profile</h3>
        <button onclick="window.history.back()" class="btn btn-outline-danger shadow-sm px-4 rounded-pill">← Back</button>
    </div>

    <div class="card mb-4">
        <div class="text-center mb-4">
            <?php if (!empty($student['photo_path']) && file_exists("../" . $student['photo_path'])) { ?>
                <img src="../<?php echo $student['photo_path']; ?>" class="student-photo mx-auto mb-4">
            <?php } else { ?>
                <div class="student-photo mx-auto mb-4 d-flex align-items-center justify-content-center bg-light">
                    <i class="fa-solid fa-user text-muted fa-4x"></i>
                </div>
            <?php } ?>
            <h2 class="fw-bold mb-1"><?php echo htmlspecialchars($student['name']); ?></h2>
            <p class="text-danger fw-bold mb-4"><?php echo htmlspecialchars($student['enrollment_no']); ?></p>
        </div>

        <div class="d-flex gap-3 mb-5">
            <div class="stat-badge bg-warning-subtle">
                <div class="small text-muted fw-bold">UNPAID FEES</div>
                <div class="h4 fw-bold text-warning mb-0"><?php echo $unpaid_fees_count; ?></div>
            </div>
            <div class="stat-badge bg-danger-subtle">
                <div class="small text-muted fw-bold">TOTAL FINES</div>
                <div class="h4 fw-bold text-danger mb-0">₹<?php echo number_format($fines_total, 2); ?></div>
            </div>
            <div class="stat-badge bg-info-subtle">
                <div class="small text-muted fw-bold">PENDING OUTPASS</div>
                <div class="h4 fw-bold text-info mb-0"><?php echo $pending_outpasses; ?></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">Personal Information</h5>
                <div class="detail-row">
                    <span class="detail-label">Email Address</span>
                    <span class="detail-value"><?php echo htmlspecialchars($student['email']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Contact Number</span>
                    <span class="detail-value"><?php echo htmlspecialchars($student['phone'] ?? 'Not provided'); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Gender</span>
                    <span class="detail-value"><?php echo htmlspecialchars($student['gender']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Hostel Name</span>
                    <span class="detail-value fw-bold text-danger"><?php echo htmlspecialchars($student['hostel']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Room Number</span>
                    <span class="detail-value fw-bold text-danger"><?php echo htmlspecialchars($student['room_no']); ?></span>
                </div>
                
                <h5 class="fw-bold text-dark mt-5 mb-4 border-bottom pb-2">Parent / Guardian Info</h5>
                <div class="detail-row">
                    <span class="detail-label">Guardian Name</span>
                    <span class="detail-value"><?php echo htmlspecialchars($student['guardian_name'] ?? 'Not provided'); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Parent Phone</span>
                    <span class="detail-value text-danger fw-bold"><?php echo htmlspecialchars($student['parent_phone'] ?? 'Not provided'); ?></span>
                </div>

                <div class="mt-5 d-flex gap-2">
                    <a href="add_fine.php?student_id=<?php echo $student_id; ?>" class="btn btn-warning flex-grow-1 fw-bold rounded-pill p-3">
                        <i class="fa-solid fa-receipt me-2"></i> Issue Fine
                    </a>
                    <a href="add_disciplinary.php?student_id=<?php echo $student_id; ?>" class="btn btn-danger flex-grow-1 fw-bold rounded-pill p-3">
                        <i class="fa-solid fa-gavel me-2"></i> Disciplinary Action
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
