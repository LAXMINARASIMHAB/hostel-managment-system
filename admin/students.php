<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students | RKU Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #b30000;
            --sidebar-bg: #1a1a1a;
        }

        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1200px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        
        .table thead { 
            background: var(--sidebar-bg); 
            color: white; 
            text-transform: uppercase; 
            font-size: 13px; 
            letter-spacing: 0.5px;
        }
        .table thead th { padding: 18px 20px; border: none; }
        .table tbody td { padding: 18px 20px; border-bottom: 1px solid #f0f0f0; }
        .table-hover tbody tr:hover { background-color: #fff9f9; }

        .btn-outline-danger {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-outline-danger:hover {
            background: var(--primary-red);
            box-shadow: 0 5px 15px rgba(179, 0, 0, 0.2);
        }

        .badge { border-radius: 8px; padding: 6px 12px; font-weight: 600; }
        .badge-total { background: var(--primary-red); font-size: 14px; }
        
        .student-name { font-weight: 700; color: #2c3e50; }
        .enrollment-no { color: var(--primary-red); font-weight: 600; font-family: 'Monaco', monospace; }

        .action-btn {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-right: 5px;
            transition: 0.3s;
        }
        .action-btn:hover { transform: scale(1.1); }
    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-2">Registered Students</h3>
            <span class="badge badge-total"><i class="fa-solid fa-users me-2"></i>Total: <?php echo $result->num_rows; ?> Students</span>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" id="studentSearch" class="form-control border-start-0" placeholder="Search by name or enrollment..." style="border-radius: 0 12px 12px 0; padding: 10px;">
            </div>
            <a href="pre_register_student.php" class="btn btn-danger shadow-sm"><i class="fa-solid fa-plus me-2"></i> Add Student</a>
            <a href="dashboard.php" class="btn btn-outline-danger shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
        </div>
    </div>

    <?php if (isset($_SESSION['success_msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_msg'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Enrollment No</th>
                        <th>Student Name</th>
                        <th>Contact Details</th>
                        <th>Room / Hostel</th>
                        <th class="text-center">Quick Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                    <?php if (!empty($row['photo_path']) && file_exists("../" . $row['photo_path'])) { ?>
                                        <img src="../<?php echo $row['photo_path']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php } else { ?>
                                        <i class="fa-solid fa-user text-muted" style="font-size: 14px;"></i>
                                    <?php } ?>
                                </div>
                            </td>
                            <td><span class="enrollment-no"><?php echo $row['enrollment_no']; ?></span></td>
                            <td>
                                <a href="view_student.php?id=<?php echo $row['id']; ?>" class="text-decoration-none">
                                    <div class="student-name"><?php echo $row['name']; ?></div>
                                </a>
                                <div class="small text-muted"><i class="fa-solid fa-envelope me-1"></i><?php echo $row['email']; ?></div>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark"><i class="fa-solid fa-phone me-1"></i><?php echo $row['phone'] ?? 'N/A'; ?></div>
                                <div class="small text-danger fw-bold"><i class="fa-solid fa-person-breastfeeding me-1"></i>P: <?php echo $row['parent_phone'] ?? 'N/A'; ?></div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark mb-1 d-block" style="width: fit-content;">Room: <?php echo $row['room_no']; ?></span>
                                <span class="small text-muted d-block"><i class="fa-solid fa-building me-1"></i><?php echo $row['hostel']; ?></span>
                            </td>
                            <td class="text-center">
                                <a href="view_student.php?id=<?php echo $row['id']; ?>" class="action-btn btn btn-primary" title="View Profile"><i class="fa-solid fa-eye"></i></a>
                                <a href="add_fine.php?student_id=<?php echo $row['id']; ?>" class="action-btn btn btn-warning" title="Add Fine"><i class="fa-solid fa-receipt"></i></a>
                                <a href="add_disciplinary.php?student_id=<?php echo $row['id']; ?>" class="action-btn btn btn-danger" title="Issue Warning"><i class="fa-solid fa-gavel"></i></a>
                                <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="action-btn btn btn-dark" title="Delete Student" onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.')"><i class="fa-solid fa-trash-can"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('studentSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        let name = row.querySelector('.student-name').textContent.toLowerCase();
        let enroll = row.querySelector('.enrollment-no').textContent.toLowerCase();
        if (name.includes(filter) || enroll.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>