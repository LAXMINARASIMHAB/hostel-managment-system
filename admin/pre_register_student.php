<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

include('../config/db.php');

$msg = "";

if (isset($_POST['pre_register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $enrollment = trim($_POST['enrollment']);
    $guardian_name = trim($_POST['guardian_name']);
    $phone = trim($_POST['phone']);
    $parent_phone = trim($_POST['parent_phone']);
    $gender = $_POST['gender'];
    $hostel = trim($_POST['hostel']);
    $room = trim($_POST['room']);
    $temp_password = trim($_POST['temp_password']);

    // 🟢 Server-side validation: Check each field individually
    if (empty($name)) { $msg = "Error: You must enter the student's Full Name."; }
    elseif (empty($email)) { $msg = "Error: You must enter the student's Email Address."; }
    elseif (empty($enrollment)) { $msg = "Error: You must enter the Enrollment Number."; }
    elseif (empty($guardian_name)) { $msg = "Error: You must enter the Guardian Name."; }
    elseif (empty($phone)) { $msg = "Error: You must enter the Student's Phone Number."; }
    elseif (empty($parent_phone)) { $msg = "Error: You must enter the Parent's Phone Number."; }
    elseif (empty($gender)) { $msg = "Error: You must select the Gender."; }
    elseif (empty($hostel)) { $msg = "Error: You must select the Hostel Assignment."; }
    elseif (empty($room)) { $msg = "Error: You must select a Room Number."; }
    elseif (empty($temp_password)) { $msg = "Error: You must set a 6-digit Temporary Password."; }
    
    // 🟢 Validate Enrollment Format (e.g., 24SOEAI11738)
    elseif (!preg_match("/^[0-9]{2}[A-Z]{5}[0-9]{5}$/", $enrollment)) {
        $msg = "Error: Invalid Enrollment Format. Example: 24SOEAI11738";
    }
    // 🟢 Validate Email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Error: Please enter a valid email address.";
    }
    // 🟢 Validate Phone Numbers (assuming 10 digits)
    elseif (!preg_match("/^[0-9]{10}$/", $phone) || !preg_match("/^[0-9]{10}$/", $parent_phone)) {
        $msg = "Error: Phone numbers must be exactly 10 digits.";
    }
    // 🟢 Validate Temporary Password (exactly 6 digits)
    elseif (!preg_match("/^[0-9]{6}$/", $temp_password)) {
        $msg = "Error: Temporary password must be exactly 6 digits.";
    }
    else {
        $hashed_password = password_hash($temp_password, PASSWORD_DEFAULT);

        // Check if enrollment number already exists
        $check_enrollment_stmt = $conn->prepare("SELECT id FROM students WHERE enrollment_no = ?");
        $check_enrollment_stmt->bind_param("s", $enrollment);
        $check_enrollment_stmt->execute();
        $check_enrollment_result = $check_enrollment_stmt->get_result();

        if ($check_enrollment_result->num_rows > 0) {
            $msg = "Error: Enrollment number already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO students (name, email, enrollment_no, guardian_name, phone, parent_phone, gender, hostel, room_no, password, temp_password, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'registered')");
            $stmt->bind_param("sssssssssss", $name, $email, $enrollment, $guardian_name, $phone, $parent_phone, $gender, $hostel, $room, $hashed_password, $temp_password);

            if ($stmt->execute()) {
                $msg = "Student registered successfully. Temporary password: " . $temp_password;
            } else {
                $msg = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check_enrollment_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student | Admin Panel</title>

    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-red: #b30000;
            --accent-red: #ff1a1a;
            --sidebar-bg: #1a1a1a;
        }

        body { 
            background: #fdf2f2; 
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container-box {
            max-width: 800px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.05);
            border: none;
            position: relative;
        }

        .container-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 8px;
            height: 100%;
            background: var(--primary-red);
            border-top-left-radius: 24px;
            border-bottom-left-radius: 24px;
        }

        .section-title {
            position: relative;
            padding-left: 15px;
            margin-bottom: 30px;
            font-weight: 800;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: var(--primary-red);
            border-radius: 2px;
        }

        .form-label {
            font-weight: 700;
            color: #555;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 18px;
            border: 1px solid #eee;
            background: #fcfcfc;
            transition: 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 4px rgba(179, 0, 0, 0.05);
            background: white;
        }

        .btn-premium {
            background: var(--primary-red);
            color: white;
            border-radius: 12px;
            font-weight: 600;
            padding: 14px 30px;
            border: none;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
            width: 100%;
        }

        .btn-premium:hover {
            background: #800000;
            color: white;
            box-shadow: 0 8px 25px rgba(179, 0, 0, 0.3);
            transform: translateY(-2px);
        }

        .btn-dashboard {
            background: white;
            color: var(--primary-red);
            border: 2px solid var(--primary-red);
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-dashboard:hover {
            background: var(--primary-red);
            color: white;
            box-shadow: 0 5px 15px rgba(179, 0, 0, 0.2);
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="container-box">
        
        <div class="top-header">
            <h4 class="section-title mb-0">Student Registration</h4>
            <a href="dashboard.php" class="btn-dashboard"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
        </div>

        <?php if ($msg != ""): ?>
            <div class="alert <?php echo (strpos($msg, 'Error') !== false) ? 'alert-danger' : 'alert-success'; ?> border-0 shadow-sm rounded-4 text-center py-3 mb-4">
                <i class="fa-solid <?php echo (strpos($msg, 'Error') !== false) ? 'fa-circle-xmark' : 'fa-circle-check'; ?> me-2"></i>
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" 
                        oninvalid="this.setCustomValidity('Please fill this field with Full Name')" 
                        oninput="this.setCustomValidity('')" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="example@rku.ac.in" 
                        oninvalid="this.setCustomValidity('Please fill this field with Email Address')" 
                        oninput="this.setCustomValidity('')" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Enrollment Number</label>
                    <input type="text" name="enrollment" class="form-control" placeholder="e.g. 24SOEAI11001" 
                        pattern="[0-9]{2}[A-Z]{5}[0-9]{5}" title="Format: 2 digits, 5 uppercase letters, 5 digits (e.g. 24SOEAI11738)" 
                        oninvalid="this.setCustomValidity('Please fill this field with Enrollment Number')" 
                        oninput="this.setCustomValidity('')" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Guardian Name</label>
                    <input type="text" name="guardian_name" class="form-control" placeholder="Parent/Guardian Name" 
                        oninvalid="this.setCustomValidity('Please fill this field with Guardian Name')" 
                        oninput="this.setCustomValidity('')" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Student Phone</label>
                    <input type="tel" name="phone" class="form-control" placeholder="10-digit phone number" 
                        pattern="[0-9]{10}" title="Please enter a 10-digit phone number" 
                        oninvalid="this.setCustomValidity('Please fill this field with Student Phone')" 
                        oninput="this.setCustomValidity('')" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Parent's Phone</label>
                    <input type="tel" name="parent_phone" class="form-control" placeholder="10-digit phone number" 
                        pattern="[0-9]{10}" title="Please enter a 10-digit phone number" 
                        oninvalid="this.setCustomValidity('Please fill this field with Parent\'s Phone')" 
                        oninput="this.setCustomValidity('')" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" 
                        oninvalid="this.setCustomValidity('Please select a Gender')" 
                        oninput="this.setCustomValidity('')" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Hostel Assignment</label>
                    <select name="hostel" class="form-select" 
                        oninvalid="this.setCustomValidity('Please select a Hostel')" 
                        oninput="this.setCustomValidity('')" required>
                        <option value="">Select Hostel</option>
                        <option value="MAIN HOSTEL C (AHIMANYU)">MAIN HOSTEL C (AHIMANYU)</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Floor</label>
                    <select id="floorSelect" class="form-select" 
                        oninvalid="this.setCustomValidity('Please select a Floor')" 
                        oninput="this.setCustomValidity('')" required onchange="generateRooms()">
                        <option value="">Select Floor</option>
                        <option value="G">Ground Floor</option>
                        <?php for($i=1; $i<=10; $i++) echo "<option value='$i'>Floor $i</option>"; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Room Number</label>
                    <select name="room" id="roomSelect" class="form-select" 
                        oninvalid="this.setCustomValidity('Please select a Room Number')" 
                        oninput="this.setCustomValidity('')" required>
                        <option value="">Select Room</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Set 6-Digit Temporary Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-key text-muted"></i></span>
                    <input type="text" name="temp_password" class="form-control border-start-0" placeholder="e.g. 123456" 
                        pattern="[0-9]{6}" title="Temporary password must be exactly 6 digits" 
                        oninvalid="this.setCustomValidity('Please enter a 6-digit Temporary Password')" 
                        oninput="this.setCustomValidity('')" required style="border-radius: 0 12px 12px 0;">
                </div>
                <div class="small text-muted mt-2"><i class="fa-solid fa-circle-info me-1"></i> Give this password to the student for their first login.</div>
            </div>

            <div class="mt-4">
                <button name="pre_register" class="btn-premium">
                    <i class="fa-solid fa-user-plus me-2"></i> Register Student Account
                </button>
            </div>
        </form>

    </div>
</div>

<script>
function generateRooms() {
    const floor = document.getElementById('floorSelect').value;
    const roomSelect = document.getElementById('roomSelect');
    roomSelect.innerHTML = '<option value="">Select Room</option>';
    
    if (floor === 'G') {
        for (let i = 1; i <= 10; i++) {
            let option = document.createElement('option');
            option.value = 'G' + i;
            option.text = 'Room G' + i;
            roomSelect.add(option);
        }
    } else if (floor !== "") {
        for (let i = 1; i <= 24; i++) {
            let roomNo = floor + (i < 10 ? '0' + i : i);
            let option = document.createElement('option');
            option.value = roomNo;
            option.text = 'Room ' + roomNo;
            roomSelect.add(option);
        }
    }
}
</script>

</body>
</html>
