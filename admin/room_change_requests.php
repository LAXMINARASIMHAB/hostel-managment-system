<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

// HANDLE APPROVE / REJECT
if (isset($_POST['update_request'])) {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];
    $admin_remark = trim($_POST['admin_remark']);

    // Fetch request details
    $req_stmt = $conn->prepare("SELECT student_id, new_room_requested FROM room_change_requests WHERE id = ?");
    $req_stmt->bind_param("i", $request_id);
    $req_stmt->execute();
    $req_data = $req_stmt->get_result()->fetch_assoc();
    $req_stmt->close();

    if ($action == 'Approved') {
        // Start transaction for atomic room update
        $conn->begin_transaction();
        try {
            // Update request status
            $stmt1 = $conn->prepare("UPDATE room_change_requests SET status = 'Approved', admin_remark = ? WHERE id = ?");
            $stmt1->bind_param("si", $admin_remark, $request_id);
            $stmt1->execute();

            // Update student's room in students table
            $stmt2 = $conn->prepare("UPDATE students SET room_no = ? WHERE id = ?");
            $stmt2->bind_param("si", $req_data['new_room_requested'], $req_data['student_id']);
            $stmt2->execute();

            $conn->commit();
            $msg = "Room change request approved and student's room updated!";
            $msg_type = "success";
        } catch (Exception $e) {
            $conn->rollback();
            $msg = "Error updating room change: " . $e->getMessage();
            $msg_type = "danger";
        }
    } else {
        // Just update request status to Rejected
        $stmt = $conn->prepare("UPDATE room_change_requests SET status = 'Rejected', admin_remark = ? WHERE id = ?");
        $stmt->bind_param("si", $admin_remark, $request_id);
        if ($stmt->execute()) {
            $msg = "Room change request rejected.";
            $msg_type = "warning";
        } else {
            $msg = "Error updating request.";
            $msg_type = "danger";
        }
    }
}

// Fetch all requests
$requests = $conn->query("SELECT r.*, s.name as student_name, s.enrollment_no, s.photo_path 
                          FROM room_change_requests r 
                          JOIN students s ON r.student_id = s.id 
                          ORDER BY r.status = 'Pending' DESC, r.requested_at DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Change Requests | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1100px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); padding: 30px; background: white; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 10px 20px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .status-badge { padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .status-Pending { background: #fff3cd; color: #856404; }
        .status-Approved { background: #d4edda; color: #155724; }
        .status-Rejected { background: #f8d7da; color: #721c24; }
        .student-photo { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .form-control { border-radius: 12px; padding: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Room Change Requests</h3>
            <p class="text-muted small mb-0">Manage student requests for room reallocation across the hostel.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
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
                        <th>Student</th>
                        <th>Current Room</th>
                        <th>New Room Requested</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $requests->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($row['photo_path']) && file_exists("../" . $row['photo_path'])) { ?>
                                        <img src="../<?php echo $row['photo_path']; ?>" class="student-photo me-2">
                                    <?php } else { ?>
                                        <div class="student-photo me-2 d-flex align-items-center justify-content-center bg-light">
                                            <i class="fa-solid fa-user text-muted small"></i>
                                        </div>
                                    <?php } ?>
                                    <div>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['student_name']); ?></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($row['enrollment_no']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-bold"><?php echo $row['current_room']; ?></td>
                            <td class="fw-bold text-danger"><?php echo $row['new_room_requested']; ?></td>
                            <td>
                                <div class="small text-muted text-wrap" style="max-width: 250px;"><?php echo htmlspecialchars($row['reason']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span>
                                <?php if (!empty($row['admin_remark'])) { ?>
                                    <div class="small text-muted mt-1" style="font-size: 10px;">Remark: <?php echo $row['admin_remark']; ?></div>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <button class="btn btn-sm btn-dark px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#actionModal<?php echo $row['id']; ?>">Manage</button>
                                <?php } else { ?>
                                    <button class="btn btn-sm btn-light px-3 rounded-pill disabled"><i class="fa-solid fa-lock"></i></button>
                                <?php } ?>
                            </td>
                        </tr>

                        <!-- ACTION MODAL -->
                        <div class="modal fade" id="actionModal<?php echo $row['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius: 20px;">
                                    <form method="POST">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">Manage Request #<?php echo $row['id']; ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">CHOOSE ACTION</label>
                                                <select name="action" class="form-select" required>
                                                    <option value="Approved">Approve Request</option>
                                                    <option value="Rejected">Reject Request</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">ADMIN REMARK</label>
                                                <textarea name="admin_remark" class="form-control" rows="3" placeholder="Add a reason for approval/rejection..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="submit" name="update_request" class="btn btn-premium w-100 shadow-sm">Save Decision</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($requests->num_rows == 0) { ?>
                        <tr><td colspan="6" class="text-center text-muted py-5">No room change requests found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
