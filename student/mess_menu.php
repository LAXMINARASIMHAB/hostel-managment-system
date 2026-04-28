<?php
include("auth.php");

$today = date('l');
$menu_items = $conn->query("SELECT * FROM mess_menu ORDER BY FIELD(day_name, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mess Menu | RKU Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1200px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 15px 45px rgba(0,0,0,0.06); overflow: hidden; }
        .day-header { background: var(--sidebar-bg); color: white; padding: 15px 25px; font-weight: 700; }
        .today-badge { background: #ff4757; color: white; padding: 4px 12px; border-radius: 20px; font-size: 11px; text-transform: uppercase; }
        .today-card { border: 2px solid var(--primary-red) !important; }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold text-dark mb-1">Weekly Mess Menu</h3>
            <p class="text-muted small mb-0">Check out the daily food schedule at the RKU Hostel Mess.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="row g-4">
        <?php while ($day = $menu_items->fetch_assoc()) { 
            $is_today = ($day['day_name'] == $today);
        ?>
            <div class="col-md-4">
                <div class="card h-100 <?php echo $is_today ? 'today-card' : ''; ?>">
                    <div class="day-header d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-calendar-day me-2"></i> <?php echo $day['day_name']; ?></span>
                        <?php if($is_today) echo '<span class="today-badge">TODAY</span>'; ?>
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
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>