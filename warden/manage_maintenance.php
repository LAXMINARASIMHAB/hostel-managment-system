<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['warden_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

// HANDLE STATUS UPDATE
if (isset($_GET['status']) && isset($_GET['id'])) {
    $status = $_GET['status'];
    $id = $_GET['id'];
    $conn->query("UPDATE maintenance_requests SET status = '$status' WHERE id = '$id'");
    header("Location: manage_maintenance.php?msg=Updated");
    exit();
}

$requests = $conn->query("SELECT mr.*, s.name as student_name, s.enrollment_no 
                         FROM maintenance_requests mr 
                         JOIN students s ON mr.student_id = s.id 
                         ORDER BY CASE WHEN mr.status = 'Pending' THEN 0 WHEN mr.status = 'In Progress' THEN 1 ELSE 2 END, mr.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Maintenance | RKU Warden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1300px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; }
        
        .table thead { background: var(--sidebar-bg); color: white; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        .table thead th { padding: 20px; border: none; }
        .table tbody td { padding: 20px; border-bottom: 1px solid #f8f8f8; }
        .table-hover tbody tr:hover { background-color: #fffafa; }

        .status-badge { border-radius: 10px; padding: 8px 16px; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        .status-Pending { background: #ffa502; color: white; }
        .status-In-Progress { background: #2e86de; color: white; }
        .status-Resolved { background: #2ed573; color: white; }

        .action-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; transition: 0.3s; }
        .action-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Room Maintenance Portal</h3>
            <p class="text-muted small mb-0">Review and update status of repair requests from students.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Student & Room</th>
                        <th>Category</th>
                        <th>Issue Details</th>
                        <th>Status</th>
                        <th class="text-center">Verification & Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $requests->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo $row['student_name']; ?></div>
                                <div class="small text-muted mb-1"><?php echo $row['enrollment_no']; ?></div>
                                <div class="small text-danger fw-bold"><i class="fa-solid fa-door-open me-1"></i>Room: <?php echo $row['room_no']; ?></div>
                            </td>
                            <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill small fw-bold"><?php echo $row['category']; ?></span></td>
                            <td style="max-width: 350px;">
                                <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['description']); ?></div>
                                <div class="text-muted smaller"><i class="fa-regular fa-clock me-1"></i><?php echo date('d M, Y', strtotime($row['created_at'])); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo str_replace(' ', '-', $row['status']); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <?php if ($row['status'] == 'Pending') { ?>
                                        <a href="?status=In Progress&id=<?php echo $row['id']; ?>" class="action-btn btn btn-primary btn-sm"><i class="fa-solid fa-wrench me-1"></i> Mark Progress</a>
                                    <?php } elseif ($row['status'] == 'In Progress') { ?>
                                        <a href="?status=Resolved&id=<?php echo $row['id']; ?>" class="action-btn btn btn-success btn-sm"><i class="fa-solid fa-check me-1"></i> Mark Resolved</a>
                                    <?php } else { ?>
                                        <span class="badge bg-light text-muted border px-4 py-2 rounded-pill">Completed</span>
                                    <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if ($requests->num_rows == 0) { ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No maintenance requests found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>