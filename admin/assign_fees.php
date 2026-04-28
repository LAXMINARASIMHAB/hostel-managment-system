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

// FETCH ALL FEES
$fees_res = $conn->query("SELECT * FROM fees ORDER BY id DESC");

// FETCH ALL STUDENTS
$students_res = $conn->query("SELECT id, name, enrollment_no, hostel, room_no FROM students ORDER BY enrollment_no ASC");

if (isset($_POST['assign_fee'])) {
    $fee_id = $_POST['fee_id'];
    $selected_students = $_POST['student_ids'] ?? [];

    if (empty($fee_id) || empty($selected_students)) {
        $_SESSION['msg'] = "Please select a fee structure and at least one student.";
        $_SESSION['msg_type'] = "danger";
    } else {
        $success_count = 0;
        $error_count = 0;

        foreach ($selected_students as $student_id) {
            $stmt = $conn->prepare("INSERT IGNORE INTO fee_assignments (student_id, fee_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $student_id, $fee_id);
            if ($stmt->execute()) {
                if ($conn->affected_rows > 0) $success_count++;
            } else {
                $error_count++;
            }
            $stmt->close();
        }

        if ($success_count > 0) {
            $_SESSION['msg'] = "Successfully assigned fee to $success_count student(s).";
            $_SESSION['msg_type'] = "success";
            if ($error_count > 0) $_SESSION['msg'] .= " ($error_count errors encountered)";
        } else {
            $_SESSION['msg'] = "Fee was already assigned to the selected students.";
            $_SESSION['msg_type'] = "warning";
        }
    }
    header("Location: assign_fees.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Fees | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1000px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; background: white; padding: 40px; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 12px 25px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; box-shadow: 0 8px 25px rgba(179, 0, 0, 0.3); transform: translateY(-2px); color: white; }
        .form-label { font-weight: 700; color: #444; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-select, .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0; background: #fafafa; }
        .student-list { max-height: 400px; overflow-y: auto; border: 1px solid #eee; border-radius: 12px; padding: 15px; background: #fff; }
        .student-item { padding: 10px; border-bottom: 1px solid #f8f8f8; display: flex; align-items: center; transition: 0.2s; }
        .student-item:hover { background: #fff5f5; }
        .student-item:last-child { border-bottom: none; }
        .enrollment-badge { font-family: 'Monaco', monospace; background: #f1f3f5; color: var(--primary-red); padding: 2px 8px; border-radius: 6px; font-size: 12px; font-weight: 700; }
        .search-box { margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Assign Fees to Students</h3>
            <p class="text-muted small mb-0">Select a fee structure and assign it to specific students using their enrollment number.</p>
        </div>
        <a href="manage_fees.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Back to Fees</a>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <i class="fa-solid <?php echo $msg_type == 'success' ? 'fa-circle-check' : 'fa-circle-xmark'; ?> me-2"></i>
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card">
        <form method="POST">
            <div class="mb-4">
                <label class="form-label">1. Select Fee Structure</label>
                <select name="fee_id" class="form-select" required>
                    <option value="">-- Choose a fee to assign --</option>
                    <?php while ($fee = $fees_res->fetch_assoc()) { ?>
                        <option value="<?php echo $fee['id']; ?>"><?php echo $fee['fee_title']; ?> (₹<?php echo number_format($fee['amount'], 2); ?>)</option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">2. Select Students (By Enrollment No)</label>
                <div class="search-box">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="studentSearch" class="form-control border-start-0" placeholder="Search by Enrollment or Name..." style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="toggleAll(true)">Select All</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="toggleAll(false)">Deselect All</button>
                </div>

                <div class="student-list" id="studentList">
                    <?php while ($student = $students_res->fetch_assoc()) { ?>
                        <div class="student-item" data-search="<?php echo strtolower($student['enrollment_no'] . ' ' . $student['name']); ?>">
                            <div class="form-check">
                                <input class="form-check-input student-checkbox" type="checkbox" name="student_ids[]" value="<?php echo $student['id']; ?>" id="s<?php echo $student['id']; ?>">
                                <label class="form-check-label ms-2" for="s<?php echo $student['id']; ?>">
                                    <span class="enrollment-badge"><?php echo $student['enrollment_no']; ?></span>
                                    <span class="fw-bold text-dark ms-2"><?php echo $student['name']; ?></span>
                                    <span class="small text-muted ms-2">(<?php echo $student['hostel'] . " - " . $student['room_no']; ?>)</span>
                                </label>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <button name="assign_fee" type="submit" class="btn btn-premium w-100 shadow-sm">
                <i class="fa-solid fa-user-check me-2"></i> Assign Selected Students
            </button>
        </form>
    </div>
</div>

<script>
// Search Functionality
document.getElementById('studentSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let items = document.querySelectorAll('.student-item');
    items.forEach(item => {
        let text = item.getAttribute('data-search');
        item.style.display = text.includes(filter) ? "" : "none";
    });
});

// Select All / Deselect All
function toggleAll(status) {
    let checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(cb => {
        if(cb.parentElement.parentElement.style.display !== 'none') {
            cb.checked = status;
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
