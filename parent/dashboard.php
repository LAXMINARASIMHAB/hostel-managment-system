<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['parent_id'];

// FETCH STUDENT INFO
$student_stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$student_stmt->bind_param("i", $id);
$student_stmt->execute();
$student = $student_stmt->get_result()->fetch_assoc();
$student_stmt->close();

// STATS
// Unpaid Fees
$unpaid_fees_sql = $conn->query("SELECT COUNT(*) as total FROM fee_assignments fa JOIN fees f ON fa.fee_id = f.id WHERE fa.student_id = '$id' AND f.id NOT IN (SELECT fee_id FROM fee_payments WHERE student_id='$id' AND status='Approved')");
$unpaid_fees_count = $unpaid_fees_sql->fetch_assoc()['total'] ?? 0;

// Unpaid Fines
$fines_sql = $conn->query("SELECT SUM(amount) as total FROM fines WHERE student_id='$id' AND status='Unpaid'");
$fines_total = $fines_sql->fetch_assoc()['total'] ?? 0;

// Recent Notifications (Fines, Disciplinary, Notices)
$notifications = [];

// 1. Fines
$res_fines = $conn->query("SELECT * FROM fines WHERE student_id='$id' ORDER BY created_at DESC LIMIT 3");
while($f = $res_fines->fetch_assoc()){
    $notifications[] = [
        'type' => 'Fine',
        'title' => 'New Fine Issued',
        'msg' => 'Amount: ₹' . number_format($f['amount'], 2) . ' | Reason: ' . $f['reason'],
        'date' => $f['created_at'],
        'icon' => 'fa-receipt',
        'color' => 'danger'
    ];
}

// 2. Disciplinary
$res_disc = $conn->query("SELECT * FROM disciplinary_actions WHERE student_id='$id' ORDER BY created_at DESC LIMIT 3");
while($d = $res_disc->fetch_assoc()){
    $notifications[] = [
        'type' => 'Disciplinary',
        'title' => $d['action_type'] . ' Action Taken',
        'msg' => $d['message'],
        'date' => $d['created_at'],
        'icon' => 'fa-gavel',
        'color' => 'warning'
    ];
}

// 3. Notices
$res_notices = $conn->query("SELECT * FROM notices ORDER BY created_at DESC LIMIT 3");
while($n = $res_notices->fetch_assoc()){
    $notifications[] = [
        'type' => 'Notice',
        'title' => $n['title'],
        'msg' => $n['message'],
        'date' => $n['created_at'],
        'icon' => 'fa-bullhorn',
        'color' => 'info'
    ];
}

// Sort notifications by date
usort($notifications, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Dashboard | RKU Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .navbar-custom { background: var(--sidebar-bg); padding: 18px 0; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); position: sticky; top: 0; z-index: 1000; }
        .navbar-brand { font-weight: 800; font-size: 22px; color: white !important; }
        .stat-card { background: white; border-radius: 20px; padding: 25px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .notification-item { background: white; border-radius: 15px; padding: 20px; margin-bottom: 15px; border-left: 5px solid; transition: 0.2s; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .notification-item:hover { transform: scale(1.01); }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 10px 20px; border: none; }
        .btn-premium:hover { background: #800000; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-custom">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand">RKU PARENT PORTAL</span>
        <div class="d-flex align-items-center gap-3">
            <div class="text-white text-end me-2 d-none d-md-block">
                <div class="fw-bold small">Welcome, <?php echo $student['guardian_name']; ?></div>
                <div class="small opacity-75" style="font-size: 10px;">Ward: <?php echo $student['name']; ?></div>
            </div>
            <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card border-bottom border-danger border-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-muted mb-0">UNPAID FEES</h6>
                    <i class="fa-solid fa-file-invoice-dollar text-danger fa-2x"></i>
                </div>
                <h3 class="fw-bold"><?php echo $unpaid_fees_count; ?> Pending</h3>
                <a href="fees.php" class="text-danger small fw-bold text-decoration-none">View Fee Status →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card border-bottom border-warning border-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-muted mb-0">PENDING FINES</h6>
                    <i class="fa-solid fa-receipt text-warning fa-2x"></i>
                </div>
                <h3 class="fw-bold">₹<?php echo number_format($fines_total, 2); ?></h3>
                <p class="text-muted small mb-0">Outstanding amount</p>
            </div>
        </div>
        <div class="col-md-4">
            <a href="student_details.php" style="text-decoration: none;">
                <div class="stat-card border-bottom border-info border-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-muted mb-0">WARD DETAILS</h6>
                        <i class="fa-solid fa-id-card text-info fa-2x"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Room: <?php echo $student['room_no']; ?></h6>
                    <p class="text-muted small mb-0"><?php echo $student['hostel']; ?></p>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-12">
            <div class="stat-card border-start border-primary border-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">Outpass Management</h5>
                    <p class="text-muted small mb-0">Review and approve your ward's request to leave the hostel premises.</p>
                </div>
                <a href="outpass_history.php" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i> View & Approve Requests
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <h4 class="fw-bold mb-4">Activity Notifications</h4>
            <?php if (empty($notifications)) { ?>
                <div class="text-center py-5 bg-white rounded-4 opacity-50">
                    <i class="fa-solid fa-bell-slash fa-3x mb-3"></i>
                    <p>No recent activities found.</p>
                </div>
            <?php } ?>

            <?php foreach ($notifications as $note) { ?>
                <div class="notification-item border-<?php echo $note['color']; ?>">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-<?php echo $note['color']; ?>-subtle p-3 rounded-circle text-<?php echo $note['color']; ?>">
                            <i class="fa-solid <?php echo $note['icon']; ?> fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <h6 class="fw-bold mb-1 text-dark"><?php echo $note['title']; ?></h6>
                                <span class="small text-muted" style="font-size: 11px;"><?php echo date('d M, Y', strtotime($note['date'])); ?></span>
                            </div>
                            <p class="mb-0 text-muted small"><?php echo $note['msg']; ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        
        <div class="col-md-4">
            <div class="card p-4 rounded-4 shadow-sm border-0 mb-4">
                <h5 class="fw-bold mb-4">Pay Fees Online</h5>
                <p class="text-muted small">Access the official fee structure assigned to your ward and view payment status.</p>
                <a href="fees.php" class="btn btn-premium w-100 shadow-sm mt-2">View & Pay Fees</a>
            </div>
            <div class="card p-4 rounded-4 shadow-sm border-0">
                <h5 class="fw-bold mb-3">Student Profile</h5>
                <div class="text-center">
                    <?php if (!empty($student['photo_path'])) { ?>
                        <img src="../<?php echo $student['photo_path']; ?>" class="rounded-circle mb-3" width="100" height="100" style="object-fit: cover; border: 3px solid #fdf2f2;">
                    <?php } ?>
                    <h6 class="fw-bold mb-1"><?php echo $student['name']; ?></h6>
                    <p class="text-muted small mb-0"><?php echo $student['enrollment_no']; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
