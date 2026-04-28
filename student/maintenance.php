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
if (isset($_POST['submit_request'])) {
    $category = $_POST['category'];
    $description = trim($_POST['description']);
    
    // Get room no from student profile
    $profile = $conn->query("SELECT room_no FROM students WHERE id = '$student_id'")->fetch_assoc();
    $room_no = $profile['room_no'];

    $stmt = $conn->prepare("INSERT INTO maintenance_requests (student_id, category, description, room_no) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $student_id, $category, $description, $room_no);
    
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Request submitted successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error submitting request.";
        $_SESSION['msg_type'] = "danger";
    }
    $stmt->close();
    header("Location: maintenance.php");
    exit();
}

$requests = $conn->query("SELECT * FROM maintenance_requests WHERE student_id = '$student_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Requests | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1200px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 12px 25px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; box-shadow: 0 8px 25px rgba(179, 0, 0, 0.3); transform: translateY(-2px); color: white; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0; }
        .status-badge { border-radius: 8px; padding: 6px 12px; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        .status-Pending { background: #ffa502; color: white; }
        .status-In-Progress { background: #2e86de; color: white; }
        .status-Resolved { background: #2ed573; color: white; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Maintenance Requests</h3>
            <p class="text-muted small mb-0">Report any issues in your room (Plumbing, Electrical, etc.).</p>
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
        <!-- REPORT ISSUE FORM -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-4">Report New Issue</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Issue Category</label>
                        <select name="category" class="form-control" required>
                            <option value="Plumbing">Plumbing (Water, Taps, etc.)</option>
                            <option value="Electrical">Electrical (Fan, Lights, etc.)</option>
                            <option value="Furniture">Furniture (Bed, Table, etc.)</option>
                            <option value="Cleaning">Cleaning / Housekeeping</option>
                            <option value="Other">Other Issues</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Description</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Describe the problem..." required></textarea>
                    </div>
                    <button type="submit" name="submit_request" class="btn btn-premium w-100 shadow-sm">
                        <i class="fa-solid fa-tools me-2"></i> Submit Request
                    </button>
                </form>
            </div>
        </div>

        <!-- RECENT REQUESTS LIST -->
        <div class="col-md-8">
            <div class="card p-0">
                <div class="bg-dark text-white p-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-list-check me-2"></i> My Recent Requests</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $requests->fetch_assoc()) { ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?php echo date('d M', strtotime($row['created_at'])); ?></div>
                                    </td>
                                    <td><span class="fw-bold text-dark"><?php echo $row['category']; ?></span></td>
                                    <td><div class="small text-muted text-truncate" style="max-width: 300px;"><?php echo htmlspecialchars($row['description']); ?></div></td>
                                    <td>
                                        <span class="status-badge status-<?php echo str_replace(' ', '-', $row['status']); ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if ($requests->num_rows == 0) { ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No requests submitted yet.</td></tr>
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