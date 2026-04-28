<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['parent_id'];

// FETCH STUDENT INFO
$student_stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$student_stmt->bind_param("i", $id);
$student_stmt->execute();
$student = $student_stmt->get_result()->fetch_assoc();
$student_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ward Details | RKU Parent Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 800px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); padding: 40px; background: white; }
        .student-photo { width: 150px; height: 150px; border-radius: 20px; object-fit: cover; border: 5px solid #fdf2f2; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .detail-row { display: flex; margin-bottom: 15px; border-bottom: 1px solid #f8f8f8; padding-bottom: 10px; }
        .detail-label { width: 180px; font-weight: 700; color: #666; font-size: 13px; text-transform: uppercase; }
        .detail-value { flex: 1; font-weight: 600; color: #000; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Ward Information</h3>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm px-4 rounded-pill">← Back</a>
    </div>

    <div class="card text-center mb-4">
        <?php if (!empty($student['photo_path'])) { ?>
            <img src="../<?php echo $student['photo_path']; ?>" class="student-photo mx-auto mb-4">
        <?php } ?>
        <h2 class="fw-bold mb-1"><?php echo $student['name']; ?></h2>
        <p class="text-danger fw-bold mb-4"><?php echo $student['enrollment_no']; ?></p>

        <div class="text-start mt-4">
            <div class="detail-row">
                <span class="detail-label">Email</span>
                <span class="detail-value"><?php echo $student['email']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Phone</span>
                <span class="detail-value"><?php echo $student['phone']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Gender</span>
                <span class="detail-value"><?php echo $student['gender']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Hostel</span>
                <span class="detail-value"><?php echo $student['hostel']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Room Number</span>
                <span class="detail-value"><?php echo $student['room_no']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Parent Phone</span>
                <span class="detail-value"><?php echo $student['parent_phone']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Guardian Name</span>
                <span class="detail-value"><?php echo $student['guardian_name']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Registered On</span>
                <span class="detail-value"><?php echo date('d M, Y', strtotime($student['created_at'])); ?></span>
            </div>
        </div>
    </div>
</div>

</body>
</html>
