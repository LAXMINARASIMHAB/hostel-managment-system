<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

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
if (isset($_POST['post_notice'])) {
    $title = trim($_POST['title']);
    $message = trim($_POST['message']);
    $priority = $_POST['priority'];

    $stmt = $conn->prepare("INSERT INTO notices (title, message, priority) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $message, $priority);
    
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Notice posted successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error posting notice.";
        $_SESSION['msg_type'] = "danger";
    }
    $stmt->close();
    header("Location: manage_notices.php");
    exit();
}

// HANDLE DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM notices WHERE id = '$id'");
    header("Location: manage_notices.php?msg=Deleted");
    exit();
}

$notices = $conn->query("SELECT * FROM notices ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices | RKU Admin</title>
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
        .badge-priority { border-radius: 8px; padding: 6px 12px; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        .priority-Urgent { background: #ff4757; color: white; }
        .priority-High { background: #ffa502; color: white; }
        .priority-Normal { background: #2f3542; color: white; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Notice Board Management</h3>
            <p class="text-muted small mb-0">Broadcast important announcements to all hostel students.</p>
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
        <!-- POST NOTICE FORM -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-4">Post New Notice</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Notice Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Holiday Announcement" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Priority Level</label>
                        <select name="priority" class="form-control" required>
                            <option value="Normal">Normal</option>
                            <option value="High">High Priority</option>
                            <option value="Urgent">Urgent / Emergency</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Message Content</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Write the notice details here..." required></textarea>
                    </div>
                    <button type="submit" name="post_notice" class="btn btn-premium w-100 shadow-sm">
                        <i class="fa-solid fa-paper-plane me-2"></i> Broadcast Notice
                    </button>
                </form>
            </div>
        </div>

        <!-- RECENT NOTICES LIST -->
        <div class="col-md-8">
            <div class="card p-0">
                <div class="bg-dark text-white p-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-bullhorn me-2"></i> Live Notice Board</h6>
                    <span class="badge bg-danger rounded-pill"><?php echo $notices->num_rows; ?> Active</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Title & Message</th>
                                <th>Priority</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $notices->fetch_assoc()) { ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?php echo date('d M', strtotime($row['created_at'])); ?></div>
                                        <div class="small text-muted"><?php echo date('H:i', strtotime($row['created_at'])); ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['title']); ?></div>
                                        <div class="small text-muted text-truncate" style="max-width: 300px;"><?php echo htmlspecialchars($row['message']); ?></div>
                                    </td>
                                    <td>
                                        <span class="badge badge-priority priority-<?php echo $row['priority']; ?>">
                                            <?php echo $row['priority']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-0 rounded-pill" onclick="return confirm('Delete this notice?')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if ($notices->num_rows == 0) { ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No notices posted yet.</td></tr>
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