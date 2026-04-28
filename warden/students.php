<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['warden_id'])) {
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
    <title>Registered Students | RKU Warden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #fdf2f2; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 1100px; margin-top: 50px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .table thead { background: #1a1a1a; color: white; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Registered Students</h3>
            <span class="badge bg-dark">Total: <?php echo $result->num_rows; ?> Students</span>
        </div>
        <a href="dashboard.php" class="btn btn-outline-dark">← Back to Dashboard</a>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Enrollment No</th>
                        <th>Student Name</th>
                        <th>Room / Hostel</th>
                        <th>Contact</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <div style="width: 35px; height: 35px; border-radius: 50%; overflow: hidden; background: #eee; display: flex; align-items: center; justify-content: center;">
                                    <?php if (!empty($row['photo_path']) && file_exists("../" . $row['photo_path'])) { ?>
                                        <img src="../<?php echo $row['photo_path']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php } else { ?>
                                        <i class="fa-solid fa-user text-muted" style="font-size: 12px;"></i>
                                    <?php } ?>
                                </div>
                            </td>
                            <td class="text-primary fw-bold"><?php echo $row['enrollment_no']; ?></td>
                            <td class="fw-bold text-dark"><?php echo $row['name']; ?></td>
                            <td>
                                <span class="badge bg-info text-dark mb-1 d-block" style="width: fit-content;">Room: <?php echo $row['room_no']; ?></span>
                                <div class="small text-muted"><?php echo $row['hostel']; ?></div>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark">S: <?php echo $row['phone']; ?></div>
                                <div class="small text-danger fw-bold">P: <?php echo $row['parent_phone']; ?></div>
                            </td>
                            <td>
                                <a href="fines.php?student_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning" title="Add Fine"><i class="fa-solid fa-receipt"></i></a>
                                <a href="discipline.php?student_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" title="Issue Warning"><i class="fa-solid fa-gavel"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>