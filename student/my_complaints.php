<?php
include("auth.php");

$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM complaints WHERE student_id='$student_id' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1000px; margin-top: 50px; margin-bottom: 50px; }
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

        .priority-badge {
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
        }
        .priority-High { background-color: #ffe5e5; color: #d63031; border: 1px solid #fab1a0; }
        .priority-Medium { background-color: #fff4e5; color: #e67e22; border: 1px solid #f39c12; }
        .priority-Low { background-color: #e5f9f1; color: #27ae60; border: 1px solid #2ecc71; }

        .complaint-msg { font-size: 14px; color: #444; line-height: 1.6; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">My Complaint History</h3>
            <p class="text-muted small mb-0">Track the status of your reported issues and their resolutions.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="complaint.php" class="btn btn-danger shadow-sm fw-bold px-4 rounded-pill"><i class="fa-solid fa-plus me-2"></i> New Complaint</a>
            <a href="dashboard.php" class="btn btn-outline-danger shadow-sm px-4 rounded-pill">← Dashboard</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Complaint Details</th>
                        <th>Priority</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows == 0) { ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fa-solid fa-comment-slash fa-3x text-muted mb-3 opacity-25"></i>
                                <p class="text-muted">You haven't raised any complaints yet.</p>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                            <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill small fw-bold"><?php echo $row['category']; ?></span></td>
                            <td style="max-width: 400px;">
                                <div class="complaint-msg"><?php echo htmlspecialchars($row['complaint']); ?></div>
                                <div class="text-muted smaller mt-2"><i class="fa-regular fa-clock me-1"></i><?php echo date('d M, Y', strtotime($row['created_at'])); ?></div>
                            </td>
                            <td>
                                <span class="priority-badge priority-<?php echo $row['priority']; ?>">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i><?php echo $row['priority']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <span class="badge status-badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                                <?php } elseif ($row['status'] == 'In Progress') { ?>
                                    <span class="badge status-badge bg-primary"><i class="fa-solid fa-spinner fa-spin me-1"></i> In Progress</span>
                                <?php } else { ?>
                                    <span class="badge status-badge bg-success"><i class="fa-solid fa-check-circle me-1"></i> Resolved</span>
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
