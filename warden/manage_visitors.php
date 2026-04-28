<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['warden_id'])) {
    header("Location: login.php");
    exit();
}

// HANDLE ACTION
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    $conn->query("UPDATE visitor_requests SET status = '$action' WHERE id = '$id'");
    header("Location: manage_visitors.php?msg=Updated");
    exit();
}

$requests = $conn->query("SELECT vr.*, s.name as student_name, s.enrollment_no, s.room_no 
                         FROM visitor_requests vr 
                         JOIN students s ON vr.student_id = s.id 
                         ORDER BY CASE WHEN vr.status = 'Pending' THEN 0 ELSE 1 END, vr.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Visitors | RKU Warden</title>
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
        .status-Approved { background: #2ed573; color: white; }
        .status-Rejected { background: #ff4757; color: white; }
        .action-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; transition: 0.3s; }
        .action-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Visitor Pass Management</h3>
            <p class="text-muted small mb-0">Review and approve requests for hostel visitors.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Student Details</th>
                        <th>Visitor Details</th>
                        <th>Date & Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $requests->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?php echo $row['student_name']; ?></div>
                                <div class="small text-muted"><?php echo $row['enrollment_no']; ?> | Room: <?php echo $row['room_no']; ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo $row['visitor_name']; ?></div>
                                <div class="small text-danger fw-bold"><?php echo $row['relation']; ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo date('d M, Y', strtotime($row['visit_date'])); ?></div>
                                <div class="small text-muted"><?php echo date('H:i', strtotime($row['visit_time'])); ?></div>
                            </td>
                            <td><div class="small text-muted" style="max-width: 250px;"><?php echo htmlspecialchars($row['reason']); ?></div></td>
                            <td>
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="?action=Approved&id=<?php echo $row['id']; ?>" class="action-btn btn btn-success btn-sm"><i class="fa-solid fa-check me-1"></i> Approve</a>
                                        <a href="?action=Rejected&id=<?php echo $row['id']; ?>" class="action-btn btn btn-danger btn-sm"><i class="fa-solid fa-xmark me-1"></i> Reject</a>
                                    </div>
                                <?php } else { ?>
                                    <span class="badge bg-light text-muted border px-4 py-2 rounded-pill">Processed</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if ($requests->num_rows == 0) { ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No visitor requests found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>