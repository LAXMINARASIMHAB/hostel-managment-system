<?php
include("auth.php");

$id = $_SESSION['student_id'];

// Check for session messages
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    $msg_type = $_SESSION['msg_type'];
    unset($_SESSION['msg']);
    unset($_SESSION['msg_type']);
} else {
    $msg = "";
    $msg_type = "";
}

// Fetch current room info
$student_stmt = $conn->prepare("SELECT room_no, hostel FROM students WHERE id = ?");
$student_stmt->bind_param("i", $id);
$student_stmt->execute();
$student_data = $student_stmt->get_result()->fetch_assoc();
$current_room = $student_data['room_no'];
$current_hostel = $student_data['hostel'];
$student_stmt->close();

// Handle New Request
if (isset($_POST['submit_request'])) {
    $new_room = trim($_POST['new_room']);
    $reason = trim($_POST['reason']);

    if (empty($new_room) || empty($reason)) {
        $_SESSION['msg'] = "Please fill in all fields.";
        $_SESSION['msg_type'] = "danger";
    } else {
        $stmt = $conn->prepare("INSERT INTO room_change_requests (student_id, current_room, new_room_requested, reason) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $id, $current_room, $new_room, $reason);
        
        if ($stmt->execute()) {
            $_SESSION['msg'] = "Room change request submitted successfully!";
            $_SESSION['msg_type'] = "success";
        } else {
            $_SESSION['msg'] = "Error submitting request.";
            $_SESSION['msg_type'] = "danger";
        }
        $stmt->close();
    }
    header("Location: room_change.php");
    exit();
}

// Fetch Previous Requests
$requests = $conn->query("SELECT * FROM room_change_requests WHERE student_id = '$id' ORDER BY requested_at DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Change Request | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 900px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); padding: 30px; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 12px 25px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .form-control, .form-select { border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0; background: #fafafa; }
        .status-badge { padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .status-Pending { background: #fff3cd; color: #856404; }
        .status-Approved { background: #d4edda; color: #155724; }
        .status-Rejected { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Room Change Request</h3>
            <p class="text-muted small mb-0">Submit a request to change your current room allocation.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger rounded-pill px-4">← Dashboard</a>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="row g-4">
        <!-- FORM -->
        <div class="col-md-5">
            <div class="card h-100">
                <h5 class="fw-bold mb-4">New Request</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">CURRENT ROOM</label>
                        <input type="text" class="form-control" value="<?php echo $current_room . ' (' . $current_hostel . ')'; ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">REQUESTED ROOM NO</label>
                        <input type="text" name="new_room" class="form-control" placeholder="e.g. G5, 204" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">REASON FOR CHANGE</label>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Briefly explain why you want to change..." required></textarea>
                    </div>
                    <button type="submit" name="submit_request" class="btn btn-premium w-100 shadow-sm">
                        <i class="fa-solid fa-paper-plane me-2"></i> Submit Request
                    </button>
                </form>
            </div>
        </div>

        <!-- HISTORY -->
        <div class="col-md-7">
            <div class="card h-100">
                <h5 class="fw-bold mb-4">Request History</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="text-muted small">
                            <tr>
                                <th>New Room</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $requests->fetch_assoc()) { ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo $row['new_room_requested']; ?></div>
                                        <div class="small text-muted text-truncate" style="max-width: 150px;"><?php echo htmlspecialchars($row['reason']); ?></div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span>
                                        <?php if (!empty($row['admin_remark'])) { ?>
                                            <div class="small text-muted mt-1" style="font-size: 10px;">Remark: <?php echo $row['admin_remark']; ?></div>
                                        <?php } ?>
                                    </td>
                                    <td class="small text-muted">
                                        <?php echo date('d M, Y', strtotime($row['requested_at'])); ?>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if ($requests->num_rows == 0) { ?>
                                <tr><td colspan="3" class="text-center text-muted py-4">No previous requests found.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
