<?php
include("auth.php");

$student_id = $_SESSION['student_id'];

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

// HANDLE POST
if (isset($_POST['submit_visitor'])) {
    $v_name = trim($_POST['visitor_name']);
    $relation = trim($_POST['relation']);
    $v_date = $_POST['visit_date'];
    $v_time = $_POST['visit_time'];
    $reason = trim($_POST['reason']);

    $stmt = $conn->prepare("INSERT INTO visitor_requests (student_id, visitor_name, relation, visit_date, visit_time, reason) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $student_id, $v_name, $relation, $v_date, $v_time, $reason);
    
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Visitor request submitted successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error submitting request.";
        $_SESSION['msg_type'] = "danger";
    }
    $stmt->close();
    header("Location: visitor_requests.php");
    exit();
}

$requests = $conn->query("SELECT * FROM visitor_requests WHERE student_id = '$student_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Requests | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1200px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 12px 25px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0; }
        .status-badge { border-radius: 8px; padding: 6px 12px; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        .status-Pending { background: #ffa502; color: white; }
        .status-Approved { background: #2ed573; color: white; }
        .status-Rejected { background: #ff4757; color: white; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Visitor Pass Requests</h3>
            <p class="text-muted small mb-0">Apply for a pass if you have family or friends visiting the hostel.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="row g-4">
        <!-- VISITOR REQUEST FORM -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-4">New Visitor Pass</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Visitor Name</label>
                        <input type="text" name="visitor_name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Relation</label>
                        <input type="text" name="relation" class="form-control" placeholder="e.g. Father, Mother, Friend" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Visit Date</label>
                            <input type="date" name="visit_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Visit Time</label>
                            <input type="time" name="visit_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Reason for Visit</label>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Brief reason..." required></textarea>
                    </div>
                    <button type="submit" name="submit_visitor" class="btn btn-premium w-100 shadow-sm">
                        <i class="fa-solid fa-id-badge me-2"></i> Submit Request
                    </button>
                </form>
            </div>
        </div>

        <!-- RECENT VISITOR REQUESTS LIST -->
        <div class="col-md-8">
            <div class="card p-0">
                <div class="bg-dark text-white p-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-id-card me-2"></i> My Recent Visitor Passes</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Visitor</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $requests->fetch_assoc()) { ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?php echo $row['visitor_name']; ?></div>
                                        <div class="small text-muted"><?php echo $row['relation']; ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo date('d M', strtotime($row['visit_date'])); ?></div>
                                        <div class="small text-muted"><?php echo date('H:i', strtotime($row['visit_time'])); ?></div>
                                    </td>
                                    <td><div class="small text-muted text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($row['reason']); ?></div></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $row['status']; ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == "Approved") { ?>
                                            <a href="visitor_slip.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-dark px-3 rounded-pill">
                                                <i class="fa-solid fa-download me-1"></i> Pass
                                            </a>
                                        <?php } else { ?>
                                            <button class="btn btn-sm btn-light px-3 rounded-pill disabled"><i class="fa-solid fa-lock me-1"></i></button>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if ($requests->num_rows == 0) { ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No visitor passes requested yet.</td></tr>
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