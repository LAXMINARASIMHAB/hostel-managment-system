<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['warden_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

/* FETCH STUDENTS */
$students_result = $conn->query("SELECT id, name, enrollment_no, hostel, room_no, phone, email FROM students ORDER BY name ASC");

if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $type = $_POST['type'];
    $message = trim($_POST['message']);
    $issued_by = "Warden";

    if (empty($student_id) || empty($type) || empty($message)) {
        $msg = "Please fill in all fields.";
        $msg_type = "danger";
    } else {
        // Using Prepared Statement for Security
        $stmt = $conn->prepare("INSERT INTO disciplinary_actions (student_id, action_type, message, issued_by) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $student_id, $type, $message, $issued_by);

        if ($stmt->execute()) {
            $msg = "Disciplinary action issued successfully!";
            $msg_type = "success";
        } else {
            $msg = "Error: " . $stmt->error;
            $msg_type = "danger";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Discipline | RKU Warden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 700px; margin-top: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .info-box { background: #fff5f5; padding: 15px; border-radius: 12px; margin-bottom: 20px; display: none; border: 1px solid #ffebeb; }
        .btn-premium { background: #1a1a1a; color: white; border-radius: 12px; font-weight: 600; padding: 12px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #000; box-shadow: 0 5px 15px rgba(0,0,0,0.2); color: white; }
        .form-control { border-radius: 10px; padding: 10px; border: 1px solid #eee; }
        .select2-container--default .select2-selection--single { border-radius: 10px; height: 45px; border: 1px solid #eee; padding-top: 8px; }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Issue Disciplinary Action</h3>
        <p class="text-muted">Maintain hostel discipline and record violations</p>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-3" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card p-4">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Student</label>
                <select name="student_id" id="studentSelect" class="form-control select2" required>
                    <option value="">-- Search Student --</option>
                    <?php while($row = $students_result->fetch_assoc()){ 
                        $selected = (isset($_GET['student_id']) && $_GET['student_id'] == $row['id']) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $row['id']; ?>"
                                <?php echo $selected; ?>
                                data-name="<?php echo $row['name']; ?>"
                                data-enroll="<?php echo $row['enrollment_no']; ?>"
                                data-hostel="<?php echo $row['hostel']; ?>"
                                data-room="<?php echo $row['room_no']; ?>">
                            <?php echo $row['enrollment_no']." - ".$row['name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div id="studentInfo" class="info-box mb-3">
                <div class="row small">
                    <div class="col-6"><strong>Name:</strong> <span id="info_name"></span></div>
                    <div class="col-6"><strong>Enroll:</strong> <span id="info_enroll"></span></div>
                    <div class="col-6"><strong>Hostel:</strong> <span id="info_hostel"></span></div>
                    <div class="col-6"><strong>Room:</strong> <span id="info_room"></span></div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Action Type</label>
                <select name="type" class="form-control" required>
                    <option value="Warning">Warning</option>
                    <option value="Strict">Strict Action</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Violation Message</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Describe the incident..." required></textarea>
            </div>

            <button name="submit" type="submit" class="btn btn-premium w-100">
                <i class="fa-solid fa-gavel me-2"></i> Submit Disciplinary Action
            </button>
        </form>
    </div>

    <div class="text-center mt-4 mb-5">
        <a href="dashboard.php" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('#studentSelect').select2({
        placeholder: "Search student...",
        allowClear: true
    }).on('change', function() {
        var selected = $(this).find(':selected');
        if (selected.val() != "") {
            $('#studentInfo').fadeIn();
            $('#info_name').text(selected.data('name'));
            $('#info_enroll').text(selected.data('enroll'));
            $('#info_hostel').text(selected.data('hostel'));
            $('#info_room').text(selected.data('room'));
        } else {
            $('#studentInfo').hide();
        }
    });
});
</script>
</body>
</html>