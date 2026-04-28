<?php
include("auth.php");

$id = $_SESSION['student_id'];

// Using Prepared Statement for Security
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

/* Count complaints */
$complaints_stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE student_id = ?");
$complaints_stmt->bind_param("i", $id);
$complaints_stmt->execute();
$complaintCount = $complaints_stmt->get_result()->fetch_assoc()['total'];

/* Count fines */
$fines_stmt = $conn->prepare("SELECT COUNT(*) as total FROM fines WHERE student_id = ?");
$fines_stmt->bind_param("i", $id);
$fines_stmt->execute();
$fineCount = $fines_stmt->get_result()->fetch_assoc()['total'];

/* Count outpass */
$outpass_stmt = $conn->prepare("SELECT COUNT(*) as total FROM outpass WHERE student_id = ?");
$outpass_stmt->bind_param("i", $id);
$outpass_stmt->execute();
$outpassCount = $outpass_stmt->get_result()->fetch_assoc()['total'];

$stmt->close();
$complaints_stmt->close();
$fines_stmt->close();
$outpass_stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #b30000;
            --accent-red: #ff1a1a;
            --sidebar-bg: #1a1a1a;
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

        .container { max-width: 1000px; margin-top: 50px; margin-bottom: 50px; }

        /* PROFILE HEADER */
        .profile-header {
            background: linear-gradient(rgba(179, 0, 0, 0.85), rgba(255, 26, 26, 0.85)), url('../assets/rku.jpg');
            background-size: cover;
            background-position: center;
            border-radius: 30px;
            padding: 50px 30px;
            color: white;
            text-align: center;
            box-shadow: 0 15px 40px rgba(179, 0, 0, 0.2);
            margin-bottom: -60px;
            position: relative;
            z-index: 1;
        }

        .profile-img-container {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 50px;
            color: var(--primary-red);
            border: 5px solid rgba(255,255,255,0.3);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* PROFILE CONTENT */
        .profile-card {
            background: white;
            border-radius: 30px;
            padding: 100px 40px 40px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.05);
            border: none;
        }

        .info-row {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-row:last-child { border-bottom: none; }

        .info-icon {
            width: 45px;
            height: 45px;
            background: #fff5f5;
            color: var(--primary-red);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-right: 20px;
        }

        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
            color: #999;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
        }

        /* STAT CARDS */
        .stat-box {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.04);
            transition: 0.3s;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.02);
        }

        .stat-box:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(179, 0, 0, 0.08); }

        .stat-num { font-size: 32px; font-weight: 850; color: var(--primary-red); margin-bottom: 5px; }
        .stat-txt { font-size: 13px; font-weight: 700; color: #666; text-transform: uppercase; letter-spacing: 0.5px; }

        .btn-back {
            background: var(--sidebar-bg);
            color: white;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            border: none;
        }

        .btn-back:hover { background: #000; color: white; transform: translateX(-5px); }

    </style>
</head>

<body>

<nav class="navbar navbar-custom">
    <div class="container mt-0 mb-0">
        <a class="navbar-brand" href="dashboard.php"><i class="fa-solid fa-graduation-cap me-2"></i> RKU STUDENT PORTAL</a>
        <div class="d-flex align-items-center">
            <a href="../logout.php" class="btn btn-outline-light btn-sm fw-bold px-3 rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    
    <div class="d-flex justify-content-between mb-4">
        <a href="dashboard.php" class="btn-back shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
        <a href="edit_profile.php" class="btn btn-premium rounded-pill px-4 shadow-sm"><i class="fa-solid fa-user-pen me-2"></i> Edit Profile</a>
    </div>

    <!-- PROFILE HEADER OVERLAP -->
    <div class="profile-header">
        <div class="profile-img-container">
            <?php if (!empty($data['photo_path']) && file_exists("../" . $data['photo_path'])) { ?>
                <img src="../<?php echo $data['photo_path']; ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
            <?php } else { ?>
                <i class="fa-solid fa-user-graduate"></i>
            <?php } ?>
        </div>
        <h2 class="fw-bold mb-1"><?php echo htmlspecialchars($data['name']); ?></h2>
        <p class="opacity-75 mb-0">Student of RK University Hostel</p>
    </div>

    <!-- MAIN PROFILE CARD -->
    <div class="profile-card">
        <div class="row g-5">
            <!-- PERSONAL INFO -->
            <div class="col-md-6">
                <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">Personal Information</h5>
                
                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['email']); ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <div class="info-label">Contact Number</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['phone']); ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-person-breastfeeding"></i></div>
                    <div>
                        <div class="info-label">Parent's Phone</div>
                        <div class="info-value text-danger fw-bold"><?php echo htmlspecialchars($data['parent_phone'] ?? 'Not Provided'); ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-user-shield"></i></div>
                    <div>
                        <div class="info-label">Guardian Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['guardian_name'] ?? 'Not Provided'); ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-id-card-clip"></i></div>
                    <div>
                        <div class="info-label">Enrollment No.</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['enrollment_no']); ?></div>
                    </div>
                </div>
            </div>

            <!-- ACADEMIC / HOSTEL INFO -->
            <div class="col-md-6">
                <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">Hostel Allocation</h5>
                
                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-building"></i></div>
                    <div>
                        <div class="info-label">Hostel Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['hostel'] ?? 'Assigned Soon'); ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-door-open"></i></div>
                    <div>
                        <div class="info-label">Room Number</div>
                        <div class="info-value"><span class="badge bg-danger rounded-pill px-3"><?php echo htmlspecialchars($data['room_no']); ?></span></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <div>
                        <div class="info-label">Registration Date</div>
                        <div class="info-value"><?php echo date('M d, Y', strtotime($data['created_at'])); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATS GRID -->
        <div class="row g-4 mt-5 pt-4 border-top">
            <div class="col-md-4">
                <div class="stat-box">
                    <div class="stat-num"><?php echo $complaintCount; ?></div>
                    <div class="stat-txt">Total Complaints</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <div class="stat-num"><?php echo $fineCount; ?></div>
                    <div class="stat-txt">Fines Issued</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <div class="stat-num"><?php echo $outpassCount; ?></div>
                    <div class="stat-txt">Outpass Requests</div>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>