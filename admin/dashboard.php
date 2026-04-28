<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* STATS */

// Students
$s1 = $conn->query("SELECT COUNT(*) as total FROM students");
$students = $s1->fetch_assoc()['total'] ?? 0;

// Outpass Pending
$s2 = $conn->query("SELECT COUNT(*) as total FROM outpass WHERE status='Pending'");
$outpass = $s2->fetch_assoc()['total'] ?? 0;

// Complaints (Counting only Pending for the dashboard alert)
$s3 = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status='Pending'");
$complaints = $s3->fetch_assoc()['total'] ?? 0;

// Fines
$s4 = $conn->query("SELECT SUM(amount) as total FROM fines WHERE status='Unpaid'");
$fines = $s4->fetch_assoc()['total'] ?? 0;

// Maintenance Pending
$s5 = $conn->query("SELECT COUNT(*) as total FROM maintenance_requests WHERE status='Pending'");
$maintenance = $s5->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | RKU Hostel</title>

    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-red: #b30000;
            --accent-red: #ff1a1a;
            --glass-bg: rgba(255, 255, 255, 0.9);
            --sidebar-bg: #1a1a1a;
        }

        body { 
            background: #fdf2f2; 
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* PREMIUM NAVBAR */
        .navbar-custom {
            background: var(--sidebar-bg);
            padding: 18px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 24px;
            color: white !important;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* DASHBOARD CARDS */
        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 28px;
            border: none;
            box-shadow: 0 12px 35px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 50px rgba(179, 0, 0, 0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--primary-red);
        }

        .stat-card.pending-outpass::before { background: #ffc107; }
        .stat-card.complaints::before { background: #dc3545; }
        .stat-card.fines::before { background: #198754; }
        .stat-card.maintenance::before { background: #0dcaf0; }

        .stat-icon {
            font-size: 3rem;
            opacity: 0.08;
            position: absolute;
            right: 20px;
            bottom: 10px;
            transition: 0.3s;
        }

        .stat-card:hover .stat-icon {
            opacity: 0.15;
            transform: scale(1.1) rotate(-10deg);
        }

        .stat-value {
            font-size: 36px;
            font-weight: 850;
            margin: 5px 0;
            letter-spacing: -1px;
        }

        .stat-label {
            color: #666;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        /* QUICK ACTION BUTTONS */
        .action-card {
            background: white;
            border-radius: 22px;
            padding: 30px 20px;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .action-card:hover {
            background: #fff;
            border-color: var(--primary-red);
            box-shadow: 0 15px 40px rgba(179, 0, 0, 0.08);
            transform: translateY(-5px);
        }

        .action-icon {
            width: 70px;
            height: 70px;
            background: #fff5f5;
            color: var(--primary-red);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
            transition: 0.3s;
        }

        .action-card:hover .action-icon {
            background: var(--primary-red);
            color: white;
            transform: rotateY(180deg);
        }

        .btn-premium {
            background: var(--primary-red);
            color: white;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px 25px;
            border: none;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .btn-premium:hover {
            background: #800000;
            color: white;
            box-shadow: 0 8px 20px rgba(179, 0, 0, 0.3);
            transform: scale(1.02);
        }

        .section-title {
            position: relative;
            padding-left: 15px;
            margin-bottom: 30px;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: var(--primary-red);
            border-radius: 2px;
        }

    </style>
</head>

<body>

<nav class="navbar navbar-custom mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fa-solid fa-hotel me-2"></i> RKU HOSTEL <span class="fw-light">ADMIN</span></a>
        <div class="d-flex align-items-center">
            <div class="me-3 d-none d-md-block">
                <div class="text-white small fw-bold">Administrator</div>
                <div class="text-white-50 smaller">Logged in: <?php echo date('H:i'); ?></div>
            </div>
            <a href="../logout.php" class="btn btn-light btn-sm fw-bold px-4 py-2 rounded-pill shadow-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">

    <!-- 🔥 STATS ROW -->
    <h5 class="section-title fw-bold text-dark">Dashboard Overview</h5>
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <a href="students.php" style="text-decoration: none;">
                <div class="stat-card students">
                    <div class="stat-label text-primary">Total Students</div>
                    <div class="stat-value text-dark"><?php echo $students; ?></div>
                    <i class="fa-solid fa-users stat-icon"></i>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <div class="stat-card pending-outpass">
                <div class="stat-label text-warning">Pending Outpass</div>
                <div class="stat-value text-warning"><?php echo $outpass; ?></div>
                <i class="fa-solid fa-clock-rotate-left stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card complaints">
                <div class="stat-label text-danger">New Complaints</div>
                <div class="stat-value text-danger"><?php echo $complaints; ?></div>
                <i class="fa-solid fa-circle-exclamation stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card fines">
                <div class="stat-label text-success">Unpaid Fines</div>
                <div class="stat-value text-success">₹<?php echo number_format($fines, 2); ?></div>
                <i class="fa-solid fa-indian-rupee-sign stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <a href="manage_maintenance.php" style="text-decoration: none;">
                <div class="stat-card maintenance">
                    <div class="stat-label text-info">Room Repairs</div>
                    <div class="stat-value text-info"><?php echo $maintenance; ?></div>
                    <i class="fa-solid fa-tools stat-icon"></i>
                </div>
            </a>
        </div>

    </div>

    <!-- 🔥 QUICK ACTIONS SECTION -->
    <h5 class="section-title fw-bold text-dark">Management Controls</h5>
    
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-users"></i></div>
                <h6 class="fw-bold mb-2">Students</h6>
                <p class="text-muted small mb-4">View and manage all registered students.</p>
                <a href="students.php" class="btn btn-premium w-100 mt-auto">Manage Students</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h6 class="fw-bold mb-2">Fee Payments</h6>
                <p class="text-muted small mb-4">View submitted fee payments from students.</p>
                <a href="view_fee_payments.php" class="btn btn-premium w-100 mt-auto">View Payments</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-hotel"></i></div>
                <h6 class="fw-bold mb-2">Room Management</h6>
                <p class="text-muted small mb-4">Manage floor-wise student allocations.</p>
                <a href="room_management.php" class="btn btn-premium w-100 mt-auto">Open Manager</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-money-check-dollar"></i></div>
                <h6 class="fw-bold mb-2">Fees Structure</h6>
                <p class="text-muted small mb-4">Create and manage hostel fee structures.</p>
                <a href="manage_fees.php" class="btn btn-premium w-100 mt-auto">Manage Fees</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-id-card"></i></div>
                <h6 class="fw-bold mb-2">Outpass System</h6>
                <p class="text-muted small mb-4">Approve or reject student outpass requests.</p>
                <a href="manage_outpass.php" class="btn btn-premium w-100 mt-auto">Manage</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-headset"></i></div>
                <h6 class="fw-bold mb-2">Complaints</h6>
                <p class="text-muted small mb-4">View and resolve student complaints.</p>
                <a href="manage_complaints.php" class="btn btn-premium w-100 mt-auto">Open Portal</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-receipt"></i></div>
                <h6 class="fw-bold mb-2">Fines Management</h6>
                <p class="text-muted small mb-4">Manage student fines and payments.</p>
                <a href="manage_fines.php" class="btn btn-premium w-100 mt-auto">Manage Fines</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-bowl-food"></i></div>
                <h6 class="fw-bold mb-2">Mess Management</h6>
                <p class="text-muted small mb-4">View and update the weekly food menu.</p>
                <a href="mess_menu.php" class="btn btn-premium w-100 mt-auto">Update Menu</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <h6 class="fw-bold mb-2">Maintenance</h6>
                <p class="text-muted small mb-4">Manage room repair and maintenance requests.</p>
                <a href="manage_maintenance.php" class="btn btn-premium w-100 mt-auto">Open Requests</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-door-open"></i></div>
                <h6 class="fw-bold mb-2">Room Change</h6>
                <p class="text-muted small mb-4">Manage student room change requests.</p>
                <a href="room_change_requests.php" class="btn btn-premium w-100 mt-auto">Open Requests</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-bullhorn"></i></div>
                <h6 class="fw-bold mb-2">Notice Board</h6>
                <p class="text-muted small mb-4">Broadcast announcements to students.</p>
                <a href="manage_notices.php" class="btn btn-premium w-100 mt-auto">Post Notice</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-gavel"></i></div>
                <h6 class="fw-bold mb-2">Discipline</h6>
                <p class="text-muted small mb-4">Issue disciplinary warnings to students.</p>
                <a href="add_disciplinary.php" class="btn btn-premium w-100 mt-auto">Issue Action</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>