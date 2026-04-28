<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['warden_id'])) {
    header("Location: login.php");
    exit();
}

// COUNTS
$students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$outpass = $conn->query("SELECT COUNT(*) as c FROM outpass WHERE status='Pending'")->fetch_assoc()['c'];
$complaints = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='Pending'")->fetch_assoc()['c'];
$fines = $conn->query("SELECT COUNT(*) as c FROM fines WHERE status='Unpaid'")->fetch_assoc()['c'];
$maintenance = $conn->query("SELECT COUNT(*) as c FROM maintenance_requests WHERE status='Pending'")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warden Dashboard | RKU Hostel</title>

    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-red: #b30000;
            --accent-red: #ff1a1a;
            --warden-dark: #1a1a1a;
        }

        body { 
            background: #fdf2f2; 
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #333;
        }

        /* PREMIUM NAVBAR */
        .navbar-custom {
            background: var(--warden-dark);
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

        .stat-card.students::before { background: #0d6efd; }
        .stat-card.outpass::before { background: #ffc107; }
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
            background: var(--warden-dark);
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
            background: #000;
            color: white;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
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

        a { text-decoration: none; color: inherit; }

    </style>
</head>

<body>

<nav class="navbar navbar-custom mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fa-solid fa-user-shield me-2"></i> RKU WARDEN <span class="fw-light">PORTAL</span></a>
        <div class="d-flex align-items-center">
            <div class="me-3 d-none d-md-block">
                <div class="text-white small fw-bold">Campus Warden</div>
                <div class="text-white-50" style="font-size: 10px;">RK University Hostel</div>
            </div>
            <a href="../logout.php" class="btn btn-light btn-sm fw-bold px-4 py-2 rounded-pill shadow-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">

    <!-- 🔥 STATS ROW -->
    <h5 class="section-title fw-bold text-dark">Warden Insights</h5>
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <a href="students.php">
                <div class="stat-card students">
                    <div class="stat-label text-primary">Total Students</div>
                    <div class="stat-value text-primary"><?php echo $students; ?></div>
                    <i class="fa-solid fa-users stat-icon"></i>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="outpass_requests.php">
                <div class="stat-card outpass">
                    <div class="stat-label text-warning">Pending Outpass</div>
                    <div class="stat-value text-warning"><?php echo $outpass; ?></div>
                    <i class="fa-solid fa-clock-rotate-left stat-icon"></i>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="complaints.php">
                <div class="stat-card complaints">
                    <div class="stat-label text-danger">New Complaints</div>
                    <div class="stat-value text-danger"><?php echo $complaints; ?></div>
                    <i class="fa-solid fa-circle-exclamation stat-icon"></i>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="fines.php">
                <div class="stat-card fines">
                    <div class="stat-label text-success">Unpaid Fines</div>
                    <div class="stat-value text-success"><?php echo $fines; ?></div>
                    <i class="fa-solid fa-receipt stat-icon"></i>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="manage_maintenance.php">
                <div class="stat-card maintenance">
                    <div class="stat-label text-info">Pending Repairs</div>
                    <div class="stat-value text-info"><?php echo $maintenance; ?></div>
                    <i class="fa-solid fa-screwdriver-wrench stat-icon"></i>
                </div>
            </a>
        </div>

    </div>

    <!-- 🔥 QUICK ACTIONS SECTION -->
    <h5 class="section-title fw-bold text-dark">Administrative Controls</h5>
    
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-tools"></i></div>
                <h6 class="fw-bold mb-2">Room Repairs</h6>
                <p class="text-muted small mb-4">Update status of maintenance requests.</p>
                <a href="manage_maintenance.php" class="btn btn-premium w-100 mt-auto">Open Portal</a>
            </div>
        </div>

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
                <div class="action-icon"><i class="fa-solid fa-id-card"></i></div>
                <h6 class="fw-bold mb-2">Outpass Requests</h6>
                <p class="text-muted small mb-4">Review and approve student outpass applications.</p>
                <a href="outpass_requests.php" class="btn btn-premium mt-auto">Open Requests</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-headset"></i></div>
                <h6 class="fw-bold mb-2">Complaints</h6>
                <p class="text-muted small mb-4">View issues reported by students in your hostel.</p>
                <a href="complaints.php" class="btn btn-premium mt-auto">View Complaints</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-bowl-food"></i></div>
                <h6 class="fw-bold mb-2">Mess Menu</h6>
                <p class="text-muted small mb-4">Update the weekly food schedule for students.</p>
                <a href="mess_menu.php" class="btn btn-premium mt-auto">Update Menu</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-users-viewfinder"></i></div>
                <h6 class="fw-bold mb-2">Visitors</h6>
                <p class="text-muted small mb-4">Approve or reject student visitor pass requests.</p>
                <a href="manage_visitors.php" class="btn btn-premium mt-auto">Manage Visitors</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <h6 class="fw-bold mb-2">Room Repairs</h6>
                <p class="text-muted small mb-4">Manage student room maintenance and repair tickets.</p>
                <a href="manage_maintenance.php" class="btn btn-premium mt-auto">Open Tickets</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-gavel"></i></div>
                <h6 class="fw-bold mb-2">Discipline</h6>
                <p class="text-muted small mb-4">Manage student conduct and disciplinary actions.</p>
                <a href="discipline.php" class="btn btn-premium mt-auto">Manage Discipline</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>