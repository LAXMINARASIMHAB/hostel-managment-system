<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Refactored to use JOIN for efficiency and to avoid 'null' errors
$result = $conn->query("SELECT fines.*, students.enrollment_no 
                        FROM fines 
                        LEFT JOIN students ON fines.student_id = students.id 
                        ORDER BY fines.id DESC");

if (isset($_GET['paid'])) {
    $id = $_GET['paid'];
    $stmt = $conn->prepare("UPDATE fines SET status='Paid' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_fines.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Fines</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-red: #b30000;
            --sidebar-bg: #1a1a1a;
        }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1100px; margin-top: 50px; margin-bottom: 50px; }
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

        .btn-danger {
            border-radius: 12px;
            padding: 10px 24px;
            font-weight: 600;
            background: var(--primary-red);
            border: none;
            transition: 0.3s;
        }
        .btn-danger:hover {
            background: #800000;
            box-shadow: 0 5px 15px rgba(179, 0, 0, 0.3);
        }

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

        .enrollment-text { color: var(--primary-red); font-family: 'Monaco', monospace; font-weight: 700; font-size: 14px; }
        .amount-text { font-weight: 800; color: #198754; font-size: 16px; }
    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Fines Management</h3>
            <p class="text-muted small mb-0">Monitor student rule violations and track fine payments.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="add_fine.php" class="btn btn-danger shadow-sm"><i class="fa-solid fa-plus me-2"></i> Issue Fine</a>
            <a href="dashboard.php" class="btn btn-outline-danger shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Fine ID</th>
                        <th>Student Enrollment</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                            <td>
                                <span class="enrollment-text">
                                    <?php echo $row['enrollment_no'] ?? '<span class="text-danger">Deleted Student</span>'; ?>
                                </span>
                            </td>
                            <td><div class="amount-text">₹<?php echo number_format($row['amount'], 2); ?></div></td>
                            <td>
                                <?php if ($row['status'] == 'Paid') { ?>
                                    <span class="badge status-badge bg-success">Paid</span>
                                <?php } else { ?>
                                    <span class="badge status-badge bg-warning text-dark">Unpaid</span>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status'] == 'Unpaid') { ?>
                                    <a href="?paid=<?php echo $row['id']; ?>" class="btn btn-success btn-sm px-4 rounded-pill fw-bold shadow-sm">Mark as Paid</a>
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