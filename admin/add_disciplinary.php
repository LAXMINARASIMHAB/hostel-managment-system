<?php
session_start();
include("../config/db.php");

/* SECURITY */
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['warden_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";

/* FETCH STUDENTS */
$students_result = $conn->query("SELECT id, name, enrollment_no, hostel, room_no, phone, email FROM students ORDER BY name ASC");

/* SUBMIT */
if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $type = $_POST['type'];
    $message = trim($_POST['message']);

    $issued_by = isset($_SESSION['admin_id']) ? "Admin" : "Warden";

    // Using Prepared Statement for Security
    $stmt = $conn->prepare("INSERT INTO disciplinary_actions (student_id, action_type, message, issued_by) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $student_id, $type, $message, $issued_by);

    if ($stmt->execute()) {
        $msg = "Action Issued Successfully";
    } else {
        $msg = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Issue Disciplinary Action</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
        :root {
            --primary-red: #b30000;
            --sidebar-bg: #1a1a1a;
        }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 900px; margin-top: 60px; margin-bottom: 60px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; padding: 40px; background: white; }
        
        .btn-premium { 
            background: var(--primary-red); 
            color: white; 
            border-radius: 12px; 
            font-weight: 700; 
            padding: 14px; 
            border: none; 
            transition: 0.3s; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-premium:hover { background: #800000; box-shadow: 0 8px 25px rgba(179, 0, 0, 0.3); transform: translateY(-2px); color: white; }
        
        .form-label { font-weight: 700; color: #444; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
        .form-control, .select2-container--default .select2-selection--single { border-radius: 12px !important; padding: 10px !important; border: 1px solid #e0e0e0 !important; background: #fafafa !important; transition: 0.3s !important; height: auto !important; }
        .form-control:focus { border-color: var(--primary-red) !important; background: #fff !important; box-shadow: 0 0 0 0.25rem rgba(179, 0, 0, 0.05) !important; }
        
        .info-box {
            background: #fffafa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: none;
            border: 1px solid #ffebeb;
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .back-link { color: #888; text-decoration: none; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; }
        .back-link:hover { color: var(--primary-red); }
        
        .info-label { font-weight: 700; color: #999; text-transform: uppercase; font-size: 10px; letter-spacing: 0.5px; }
        .info-value { font-weight: 600; color: #333; font-size: 14px; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard</a>
        <div class="text-end">
            <h3 class="fw-bold text-dark mb-0">Issue Disciplinary Action</h3>
            <p class="text-muted small mb-0">Record student conduct violations and issue warnings.</p>
        </div>
    </div>

    <?php if($msg!=""){ ?>
        <div class="alert alert-info alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-info me-2"></i>
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="card">
        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Search Student</label>
                <select id="studentSelect" name="student_id" class="form-control select2" required>
                    <option value="">-- Start typing enrollment or name --</option>
                    <?php 
                    $students_result->data_seek(0);
                    while($row = $students_result->fetch_assoc()){ 
                        $selected = (isset($_GET['student_id']) && $_GET['student_id'] == $row['id']) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>
                                data-name="<?php echo $row['name']; ?>"
                                data-enroll="<?php echo $row['enrollment_no']; ?>"
                                data-hostel="<?php echo $row['hostel']; ?>"
                                data-room="<?php echo $row['room_no']; ?>"
                                data-phone="<?php echo $row['phone']; ?>"
                                data-email="<?php echo $row['email']; ?>">
                            <?php echo $row['enrollment_no']." - ".$row['name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div id="studentInfo" class="info-box">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="info-label">Student Name</div>
                        <div class="info-value" id="info_name">-</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-label">Enrollment</div>
                        <div class="info-value text-primary" id="info_enroll">-</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-label">Location</div>
                        <div class="info-value" id="info_location">-</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Contact Phone</div>
                        <div class="info-value" id="info_phone">-</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Email Address</div>
                        <div class="info-value" id="info_email">-</div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Action Severity</label>
                <div class="d-flex gap-3 mt-1">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="typeWarning" value="Warning" checked>
                        <label class="form-check-label fw-bold text-warning" for="typeWarning">Standard Warning</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="typeStrict" value="Strict">
                        <label class="form-check-label fw-bold text-danger" for="typeStrict">Strict Disciplinary Action</label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Detailed Incident Report</label>
                <textarea name="message" class="form-control" rows="5" placeholder="Describe the incident in detail, including date, time, and witnesses..." required></textarea>
            </div>

            <button name="submit" type="submit" class="btn btn-premium w-100 shadow-sm mt-2">
                <i class="fa-solid fa-gavel me-2"></i> Submit Disciplinary Action
            </button>
        </form>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    $('.select2').select2({
        placeholder: "Search student...",
        allowClear: true
    });

    $('#studentSelect').on('change', function(){
        var selected = $(this).find(':selected');

        if(selected.val() != "")
        {
            $('#studentInfo').show();

            $('#name').text(selected.data('name'));
            $('#enroll').text(selected.data('enroll'));
            $('#hostel').text(selected.data('hostel'));
            $('#room').text(selected.data('room'));
            $('#phone').text(selected.data('phone'));
            $('#email').text(selected.data('email'));
        }
        else
        {
            $('#studentInfo').hide();
        }
    });

});
</script>

</body>
</html>