<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT outpass.*, students.enrollment_no, students.name, students.parent_phone 
                        FROM outpass 
                        JOIN students ON outpass.student_id = students.id 
                        ORDER BY outpass.id DESC");

if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $stmt = $conn->prepare("UPDATE outpass SET status='Approved' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: outpass_requests.php");
    exit();
}

if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $stmt = $conn->prepare("UPDATE outpass SET status='Rejected' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: outpass_requests.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outpass Requests | RKU Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #b30000;
            --sidebar-bg: #1a1a1a;
        }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1200px; margin-top: 50px; margin-bottom: 50px; }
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
        }

        .student-name { font-weight: 750; color: #1a1a1a; font-size: 15px; }
        .enrollment-no { color: var(--primary-red); font-family: 'Monaco', monospace; font-size: 13px; }
        
        .schedule-info { font-size: 13px; color: #444; }
        .schedule-label { font-weight: 700; color: #888; text-transform: uppercase; font-size: 10px; display: inline-block; width: 35px; }

        .action-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; transition: 0.3s; }
        .action-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Outpass Management</h3>
            <p class="text-muted small mb-0">Review and manage student leave requests and return schedules.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Details</th>
                        <th>Reason & Destination</th>
                        <th>Out/In Schedule</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                            <td>
                                <div class="student-name"><?php echo $row['name']; ?></div>
                                <div class="enrollment-no"><?php echo $row['enrollment_no']; ?></div>
                                <div class="text-danger small mt-1"><i class="fa-solid fa-phone me-1"></i>P: <?php echo $row['parent_phone']; ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 14px;"><?php echo htmlspecialchars($row['reason']); ?></div>
                                <div class="small text-muted mt-1"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($row['destination']); ?></div>
                            </td>
                            <td>
                                <div class="schedule-info mb-1">
                                    <span class="schedule-label">Out:</span> 
                                    <span class="fw-bold"><?php echo date('d M', strtotime($row['date'])); ?></span> 
                                    <span class="text-muted">(<?php echo $row['out_time']; ?>)</span>
                                </div>
                                <div class="schedule-info">
                                    <span class="schedule-label">In:</span> 
                                    <span class="fw-bold"><?php echo date('d M', strtotime($row['in_date'])); ?></span> 
                                    <span class="text-muted">(<?php echo $row['in_time']; ?>)</span>
                                </div>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <div class="mb-1">
                                        <?php if ($row['parent_status'] == 'Approved') { ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle small"><i class="fa-solid fa-check-double me-1"></i> Parent Approved</span>
                                        <?php } elseif ($row['parent_status'] == 'Rejected') { ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle small"><i class="fa-solid fa-xmark me-1"></i> Parent Rejected</span>
                                        <?php } else { ?>
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle small"><i class="fa-solid fa-clock me-1"></i> Waiting Parent</span>
                                        <?php } ?>
                                    </div>
                                    <span class="badge status-badge bg-warning text-dark">Pending</span>
                                <?php } else { 
                                    $status_class = 'success';
                                    if ($row['status'] == 'Rejected') $status_class = 'danger';
                                ?>
                                    <span class="badge status-badge bg-<?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <?php if ($row['parent_status'] == 'Approved') { ?>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="?approve=<?php echo $row['id']; ?>" class="action-btn btn btn-success btn-sm shadow-sm"><i class="fa-solid fa-check me-1"></i> Approve</a>
                                            <a href="?reject=<?php echo $row['id']; ?>" class="action-btn btn btn-danger btn-sm shadow-sm"><i class="fa-solid fa-xmark me-1"></i> Reject</a>
                                        </div>
                                    <?php } else { ?>
                                        <button class="btn btn-light btn-sm border text-muted action-btn" disabled title="Waiting for parent approval"><i class="fa-solid fa-lock me-1"></i> Locked</button>
                                    <?php } ?>
                                <?php } else { ?>
                                    <span class="badge bg-light text-muted border px-4 py-2 rounded-pill">Processed</span>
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
