<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['parent_id'];
$msg = "";
$msg_type = "";

// HANDLE APPROVE / REJECT
if (isset($_POST['update_status'])) {
    $outpass_id = $_POST['outpass_id'];
    $status = $_POST['update_status'];

    $stmt = $conn->prepare("UPDATE outpass SET parent_status = ? WHERE id = ? AND student_id = ?");
    $stmt->bind_param("sii", $status, $outpass_id, $id);
    
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Outpass request " . strtolower($status) . " successfully!";
        $_SESSION['msg_type'] = ($status == 'Approved') ? "success" : "warning";
    } else {
        $_SESSION['msg'] = "Error updating status.";
        $_SESSION['msg_type'] = "danger";
    }
    $stmt->close();
    header("Location: outpass_history.php");
    exit();
}

// Get messages from session
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    $msg_type = $_SESSION['msg_type'];
    unset($_SESSION['msg']);
    unset($_SESSION['msg_type']);
}

// Fetch Previous Requests
// Since parents login using student's ID (stored in $_SESSION['parent_id']), we use $id directly
$requests = $conn->query("SELECT * FROM outpass WHERE student_id = '$id' ORDER BY date DESC, out_time DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outpass History | RKU Parent Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1000px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); padding: 30px; background: white; }
        .status-badge { padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .status-Pending { background: #fff3cd; color: #856404; }
        .status-Approved { background: #d4edda; color: #155724; }
        .status-Rejected { background: #f8d7da; color: #721c24; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 8px 20px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Outpass History</h3>
            <p class="text-muted small mb-0">Review and approve your ward's outpass requests.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4">← Dashboard</a>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="text-muted small">
                    <tr>
                        <th>Destination</th>
                        <th>Out Date/Time</th>
                        <th>In Date/Time</th>
                        <th>Parent Status</th>
                        <th>Final Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $requests->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['destination']); ?></div>
                                <div class="small text-muted text-truncate" style="max-width: 150px;"><?php echo htmlspecialchars($row['reason']); ?></div>
                            </td>
                            <td>
                                <div class="small fw-bold"><?php echo date('d M, Y', strtotime($row['date'])); ?></div>
                                <div class="small text-muted"><?php echo date('h:i A', strtotime($row['out_time'])); ?></div>
                            </td>
                            <td>
                                <div class="small fw-bold"><?php echo date('d M, Y', strtotime($row['in_date'])); ?></div>
                                <div class="small text-muted"><?php echo date('h:i A', strtotime($row['in_time'])); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $row['parent_status'] ?: 'Pending'; ?>"><?php echo $row['parent_status'] ?: 'Pending'; ?></span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $row['status'] ?: 'Pending'; ?>"><?php echo $row['status'] ?: 'Pending'; ?></span>
                            </td>
                            <td>
                                <?php if (($row['parent_status'] ?: 'Pending') == 'Pending') { ?>
                                    <form method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="outpass_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="update_status" value="Approved" class="btn btn-sm btn-success rounded-pill px-3">Approve</button>
                                        <button type="submit" name="update_status" value="Rejected" class="btn btn-sm btn-outline-danger rounded-pill px-3">Reject</button>
                                    </form>
                                <?php } else { ?>
                                    <span class="small text-muted"><i class="fa-solid fa-lock"></i></span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if ($requests->num_rows == 0) { ?>
                        <tr><td colspan="6" class="text-center text-muted py-5">No outpass requests found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
