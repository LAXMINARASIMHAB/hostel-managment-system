<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle status update
if (isset($_GET['resolve'])) {
    $id = $_GET['resolve'];
    $stmt = $conn->prepare("UPDATE complaints SET status='Resolved' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_complaints.php");
    exit();
}

$result = $conn->query("SELECT complaints.*, students.enrollment_no 
                        FROM complaints 
                        JOIN students ON complaints.student_id = students.id 
                        ORDER BY complaints.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints | RKU Hostel</title>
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

        .enrollment-no { color: var(--primary-red); font-family: 'Monaco', monospace; font-size: 14px; font-weight: 700; }
        .complaint-msg { font-size: 14px; color: #444; line-height: 1.6; }

        .action-btn { border-radius: 10px; font-weight: 700; padding: 10px 20px; transition: 0.3s; font-size: 12px; }
        .action-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Student Complaints Portal</h3>
            <p class="text-muted small mb-0">Monitor and resolve issues reported by students across all hostels.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Category</th>
                        <th>Complaint Details</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                            <td><span class="enrollment-no"><?php echo $row['enrollment_no']; ?></span></td>
                            <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill small fw-bold"><?php echo $row['category']; ?></span></td>
                            <td style="max-width: 350px;">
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
                                    <span class="badge status-badge bg-warning text-dark">Pending</span>
                                <?php } else { ?>
                                    <span class="badge status-badge bg-success">Resolved</span>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <a href="?resolve=<?php echo $row['id']; ?>" class="action-btn btn btn-success shadow-sm">
                                        <i class="fa-solid fa-check-double me-1"></i> Mark Resolved
                                    </a>
                                <?php } else { ?>
                                    <span class="badge bg-light text-muted border px-4 py-2 rounded-pill">Settled</span>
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