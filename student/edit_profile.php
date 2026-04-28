<?php
include("auth.php");

$id = $_SESSION['student_id'];
$msg = "";
$msg_type = "";

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $parent_phone = trim($_POST['parent_phone']);
    $guardian_name = trim($_POST['guardian_name']);
    
    $photo_path = $data['photo_path']; // Keep existing if not changed

    // Photo Upload Logic
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = "../uploads/students/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES['photo']['name']);
        $target_file = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            // Delete old photo if exists
            if (!empty($data['photo_path']) && file_exists("../" . $data['photo_path'])) {
                unlink("../" . $data['photo_path']);
            }
            $photo_path = "uploads/students/" . $filename;
        }
    }

    $update_stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, parent_phone=?, guardian_name=?, photo_path=? WHERE id=?");
    $update_stmt->bind_param("ssssssi", $name, $email, $phone, $parent_phone, $guardian_name, $photo_path, $id);
    
    if ($update_stmt->execute()) {
        $msg = "Profile updated successfully!";
        $msg_type = "success";
        // Refresh data
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
    } else {
        $msg = "Error updating profile.";
        $msg_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 800px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); padding: 40px; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 12px 25px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0; }
        .profile-preview { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 20px; border: 3px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Edit My Profile</h3>
        <a href="profile.php" class="btn btn-outline-dark rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Back</a>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <div class="text-center">
                <?php if (!empty($data['photo_path']) && file_exists("../" . $data['photo_path'])) { ?>
                    <img src="../<?php echo $data['photo_path']; ?>" class="profile-preview">
                <?php } else { ?>
                    <div class="profile-preview d-inline-flex align-items-center justify-content-center bg-light">
                        <i class="fa-solid fa-user text-muted fa-3x"></i>
                    </div>
                <?php } ?>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted d-block">CHANGE PROFILE PHOTO</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-bold text-muted">FULL NAME</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($data['name']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-bold text-muted">GUARDIAN NAME</label>
                    <input type="text" name="guardian_name" class="form-control" value="<?php echo htmlspecialchars($data['guardian_name']); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-bold text-muted">MY PHONE</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($data['phone']); ?>" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label small fw-bold text-muted">PARENT'S PHONE</label>
                    <input type="text" name="parent_phone" class="form-control" value="<?php echo htmlspecialchars($data['parent_phone']); ?>" required>
                </div>
            </div>

            <button type="submit" name="update_profile" class="btn btn-premium w-100 shadow-sm">
                <i class="fa-solid fa-check-circle me-2"></i> Save Changes
            </button>
        </form>
    </div>
</div>

</body>
</html>