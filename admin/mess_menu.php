<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

// INITIALIZE MENU IF EMPTY
$check = $conn->query("SELECT COUNT(*) as c FROM mess_menu")->fetch_assoc();
if($check['c'] == 0){
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    foreach($days as $day){
        $conn->query("INSERT INTO mess_menu (day_name, breakfast, lunch, snacks, dinner) VALUES ('$day', 'Not Set', 'Not Set', 'Not Set', 'Not Set')");
    }
}

// UPDATE MENU
if (isset($_POST['update_menu'])) {
    $id = $_POST['day_id'];
    $breakfast = trim($_POST['breakfast']);
    $lunch = trim($_POST['lunch']);
    $snacks = trim($_POST['snacks']);
    $dinner = trim($_POST['dinner']);

    $stmt = $conn->prepare("UPDATE mess_menu SET breakfast=?, lunch=?, snacks=?, dinner=? WHERE id=?");
    $stmt->bind_param("ssssi", $breakfast, $lunch, $snacks, $dinner, $id);
    
    if ($stmt->execute()) {
        $msg = "Mess menu updated successfully!";
        $msg_type = "success";
    } else {
        $msg = "Error updating menu.";
        $msg_type = "danger";
    }
    $stmt->close();
}

$menu_items = $conn->query("SELECT * FROM mess_menu ORDER BY FIELD(day_name, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Mess Menu | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1200px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; }
        .btn-premium { background: var(--primary-red); color: white; border-radius: 12px; font-weight: 700; padding: 10px 20px; border: none; transition: 0.3s; }
        .btn-premium:hover { background: #800000; transform: translateY(-2px); color: white; }
        .day-header { background: var(--sidebar-bg); color: white; padding: 15px 25px; font-weight: 700; }
        .form-control { border-radius: 10px; padding: 10px; background: #fafafa; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Weekly Mess Menu</h3>
            <p class="text-muted small mb-0">Manage and update the daily food schedule for students (Admin View).</p>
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
        <?php while ($day = $menu_items->fetch_assoc()) { ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="day-header d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-calendar-day me-2"></i> <?php echo $day['day_name']; ?></span>
                        <button class="btn btn-sm btn-light rounded-circle" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $day['id']; ?>">
                            <i class="fa-solid fa-pen-to-square text-danger"></i>
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <div class="text-muted small fw-bold text-uppercase mb-1"><i class="fa-solid fa-mug-hot me-2"></i> Breakfast</div>
                            <div class="fw-bold text-dark"><?php echo $day['breakfast']; ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small fw-bold text-uppercase mb-1"><i class="fa-solid fa-plate-wheat me-2"></i> Lunch</div>
                            <div class="fw-bold text-dark"><?php echo $day['lunch']; ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small fw-bold text-uppercase mb-1"><i class="fa-solid fa-cookie me-2"></i> Snacks</div>
                            <div class="fw-bold text-dark"><?php echo $day['snacks']; ?></div>
                        </div>
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-1"><i class="fa-solid fa-utensils me-2"></i> Dinner</div>
                            <div class="fw-bold text-dark"><?php echo $day['dinner']; ?></div>
                        </div>
                    </div>
                </div>

                <!-- EDIT MODAL -->
                <div class="modal fade" id="editModal<?php echo $day['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius: 20px;">
                            <form method="POST">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold">Update <?php echo $day['day_name']; ?> Menu</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <input type="hidden" name="day_id" value="<?php echo $day['id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted">BREAKFAST</label>
                                        <input type="text" name="breakfast" class="form-control" value="<?php echo htmlspecialchars($day['breakfast']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted">LUNCH</label>
                                        <input type="text" name="lunch" class="form-control" value="<?php echo htmlspecialchars($day['lunch']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted">SNACKS</label>
                                        <input type="text" name="snacks" class="form-control" value="<?php echo htmlspecialchars($day['snacks']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted">DINNER</label>
                                        <input type="text" name="dinner" class="form-control" value="<?php echo htmlspecialchars($day['dinner']); ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="submit" name="update_menu" class="btn btn-premium w-100 shadow-sm">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
