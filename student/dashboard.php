<?php
include("auth.php");

$id = $_SESSION['student_id'];

/* CHECK FINE */
$fine_check = $conn->query("SELECT COUNT(*) as total FROM fines WHERE student_id='$id' AND status='Unpaid'");
$fine_data = $fine_check->fetch_assoc();
$has_fine = $fine_data['total'] > 0;

/* CHECK DISCIPLINE */
$disc_check = $conn->query("SELECT COUNT(*) as total FROM disciplinary_actions WHERE student_id='$id'");
$disc_data = $disc_check->fetch_assoc();
$has_disc = $disc_data['total'] > 0;

/* TOTAL FINE */
$total_sql = $conn->query("SELECT SUM(amount) as total FROM fines WHERE student_id='$id' AND status='Unpaid'");
$total = $total_sql->fetch_assoc()['total'] ?? 0;

/* CHECK UNPAID FEES */
$unpaid_fees_sql = $conn->query("SELECT COUNT(*) as total FROM fee_assignments fa
                                 JOIN fees f ON fa.fee_id = f.id
                                 WHERE fa.student_id = '$id' 
                                 AND f.id NOT IN (SELECT fee_id FROM fee_payments WHERE student_id='$id' AND status='Approved')");
$unpaid_fees_count = $unpaid_fees_sql->fetch_assoc()['total'] ?? 0;
$has_unpaid_fees = $unpaid_fees_count > 0;

/* LATEST NOTICES */
$notices_res = $conn->query("SELECT * FROM notices ORDER BY id DESC LIMIT 3");

/* CHECK PENDING COMPLAINTS */
$complaints_check = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE student_id='$id' AND status!='Resolved'");
$pending_complaints = $complaints_check->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | RKU Hostel</title>

    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-red: #b30000;
            --accent-red: #ff1a1a;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        body { 
            background: #fdf2f2; 
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #333;
        }

        /* PREMIUM NAVBAR */
        .navbar-custom {
            background: var(--primary-red);
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(179, 0, 0, 0.2);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 24px;
            color: white !important;
            letter-spacing: 1px;
        }

        /* HERO SECTION */
        .hero-banner {
            background: linear-gradient(135deg, var(--primary-red), var(--accent-red));
            color: white;
            padding: 50px 0;
            border-radius: 0 0 50px 50px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(179, 0, 0, 0.1);
        }

        /* DASHBOARD CARDS */
        .action-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            height: 100%;
        }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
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
        }

        .btn-premium {
            background: var(--primary-red);
            color: white;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px 25px;
            border: none;
            transition: 0.3s;
        }

        .btn-premium:hover {
            background: #800000;
            color: white;
            box-shadow: 0 5px 15px rgba(179, 0, 0, 0.3);
        }

        /* ALERT BOX */
        .alert-premium {
            background: white;
            border-left: 5px solid #dc3545;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .alert-icon {
            font-size: 24px;
            color: #dc3545;
            margin-right: 20px;
        }

    </style>
</head>

<body>

<nav class="navbar navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fa-solid fa-graduation-cap me-2"></i> RKU STUDENT PORTAL</a>
        <div class="d-flex align-items-center">
            <a href="profile.php" class="btn btn-light btn-sm fw-bold px-3 rounded-pill me-2">Profile</a>
            <a href="../logout.php" class="btn btn-outline-light btn-sm fw-bold px-3 rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="hero-banner text-center">
    <div class="container">
        <h1 class="fw-bold mb-2">Welcome Back, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h1>
        <p class="opacity-75">Your hostel life, simplified and digitalized.</p>
    </div>
</div>

<div class="container">

    <!-- 🚨 ALERT SECTION -->
    <?php if ($has_fine || $has_disc || $has_unpaid_fees) { 
        $alert_link = "fees.php"; // Default
        if ($has_unpaid_fees) $alert_link = "fees.php";
        elseif ($has_fine) $alert_link = "fines.php";
        elseif ($has_disc) $alert_link = "disciplinary.php";
    ?>
        <a href="<?php echo $alert_link; ?>" style="text-decoration: none;">
            <div class="alert-premium animate__animated animate__headShake">
                <div class="alert-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1 text-danger">Pending Actions Required</h6>
                    <p class="mb-0 text-muted small">
                        <?php 
                            $alerts = [];
                            if ($has_unpaid_fees) $alerts[] = "You have $unpaid_fees_count pending hostel fees.";
                            if ($has_fine) $alerts[] = "You have unpaid fines of ₹" . number_format($total, 2) . ".";
                            if ($has_disc) $alerts[] = "You have new disciplinary warnings.";
                            echo implode(" ", $alerts);
                        ?>
                    </p>
                </div>
                <div class="ms-auto">
                    <i class="fa-solid fa-chevron-right text-muted small"></i>
                </div>
            </div>
        </a>
    <?php } ?>

    <!-- 📢 NOTICE BOARD -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card p-0 overflow-hidden shadow-sm border-0" style="border-radius: 20px;">
                <div class="bg-dark text-white p-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-bullhorn me-2"></i> Official Notice Board</h6>
                </div>
                <div class="p-4 bg-white">
                    <div class="row g-3">
                        <?php while ($notice = $notices_res->fetch_assoc()) { 
                            $p_color = ($notice['priority'] == 'Urgent') ? 'danger' : (($notice['priority'] == 'High') ? 'warning' : 'primary');
                        ?>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-4 h-100 bg-light-red" style="border-color: #ffe5e5 !important;">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-<?php echo $p_color; ?> rounded-pill small"><?php echo $notice['priority']; ?></span>
                                    <span class="small text-muted"><?php echo date('d M', strtotime($notice['created_at'])); ?></span>
                                </div>
                                <h6 class="fw-bold text-dark"><?php echo htmlspecialchars($notice['title']); ?></h6>
                                <p class="text-muted small mb-0"><?php echo nl2br(htmlspecialchars($notice['message'])); ?></p>
                            </div>
                        </div>
                        <?php } ?>
                        <?php if ($notices_res->num_rows == 0) { ?>
                            <div class="col-12 text-center text-muted py-3">No active notices at the moment.</div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔥 ACTION CARDS -->
    <div class="row g-4">

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h5 class="fw-bold">Fee Payment</h5>
                <p class="text-muted small">View assigned fees and make payments.</p>
                <div class="d-grid gap-2 mt-2">
                    <a href="fees.php" class="btn btn-premium btn-sm">Pay Fees</a>
                    <a href="payment_history.php" class="btn btn-outline-danger btn-sm">Payment History</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-wrench"></i></div>
                <h5 class="fw-bold">Maintenance</h5>
                <p class="text-muted small">Report issues like plumbing or electrical in your room.</p>
                <a href="maintenance.php" class="btn btn-premium w-100 mt-2">Report Issue</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-receipt"></i></div>
                <h5 class="fw-bold">Fines</h5>
                <p class="text-muted small">Total Due: <span class="fw-bold text-danger">₹<?php echo number_format($total, 2); ?></span></p>
                <a href="fines.php" class="btn btn-premium w-100 mt-2">View Fines</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-utensils"></i></div>
                <h5 class="fw-bold">Mess Menu</h5>
                <p class="text-muted small">View the weekly food schedule for the mess.</p>
                <a href="mess_menu.php" class="btn btn-premium w-100 mt-2">View Menu</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-id-badge"></i></div>
                <h5 class="fw-bold">Visitor Pass</h5>
                <p class="text-muted small">Apply for a pass for your friends or family.</p>
                <a href="visitor_requests.php" class="btn btn-premium w-100 mt-2">Request Pass</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-door-open"></i></div>
                <h5 class="fw-bold">Room Change</h5>
                <p class="text-muted small">Apply for a new room or track status.</p>
                <a href="room_change.php" class="btn btn-premium w-100 mt-2">Request Change</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card bg-danger text-white">
                <div class="action-icon bg-white text-danger"><i class="fa-solid fa-phone-volume"></i></div>
                <h5 class="fw-bold">Emergency SOS</h5>
                <p class="text-white-50 small">Quickly contact your warden in case of emergency.</p>
                <a href="tel:1234567890" class="btn btn-light w-100 mt-2 fw-bold text-danger">Call Warden</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h5 class="fw-bold">Discipline</h5>
                <p class="text-muted small">View your conduct and disciplinary record.</p>
                <a href="disciplinary.php" class="btn btn-premium w-100 mt-2">Check Status</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-plane-departure"></i></div>
                <h5 class="fw-bold">Outpass</h5>
                <p class="text-muted small">Apply for a new outpass or track status.</p>
                <div class="d-grid gap-2 mt-2">
                    <a href="apply_outpass.php" class="btn btn-premium btn-sm">Apply New</a>
                    <a href="outpass.php" class="btn btn-outline-danger btn-sm">My Requests</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="action-card">
                <div class="action-icon"><i class="fa-solid fa-comment-dots"></i></div>
                <h5 class="fw-bold">Complaints</h5>
                <p class="text-muted small">Pending: <span class="fw-bold text-danger"><?php echo $pending_complaints; ?></span></p>
                <div class="d-grid gap-2 mt-2">
                    <a href="complaint.php" class="btn btn-premium btn-sm">New Ticket</a>
                    <a href="my_complaints.php" class="btn btn-outline-danger btn-sm">My Complaints</a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>