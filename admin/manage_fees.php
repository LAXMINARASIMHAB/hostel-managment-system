<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM fees ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Fees | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
        
        .fee-title { font-weight: 750; color: #1a1a1a; font-size: 15px; }
        .amount-text { font-weight: 800; color: #198754; font-size: 16px; }
        .due-badge { border-radius: 10px; padding: 8px 16px; font-weight: 700; font-size: 11px; text-transform: uppercase; }
    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Fee Structures</h3>
            <p class="text-muted small mb-0">Define and manage various fee types and their respective deadlines.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="add_fee.php" class="btn btn-danger shadow-sm"><i class="fa-solid fa-plus me-2"></i> Create Fee</a>
            <a href="assign_fees.php" class="btn btn-warning shadow-sm fw-bold text-dark"><i class="fa-solid fa-user-plus me-2"></i> Assign Students</a>
            <a href="dashboard.php" class="btn btn-outline-danger shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fee Title</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Created On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                            <td><div class="fee-title"><?php echo $row['fee_title']; ?></div></td>
                            <td><div class="amount-text">₹<?php echo number_format($row['amount'], 2); ?></div></td>
                            <td><span class="badge due-badge bg-warning text-dark"><i class="fa-regular fa-clock me-1"></i><?php echo date('M d, Y', strtotime($row['due_date'])); ?></span></td>
                            <td><span class="text-muted small fw-semibold"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></span></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>

</body>
</html>
