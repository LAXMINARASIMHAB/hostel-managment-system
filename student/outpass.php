<?php
include("auth.php");

$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM outpass WHERE student_id='$student_id' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Outpass Requests | RKU Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container { max-width: 1000px; margin-top: 50px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .table thead { background: #b30000; color: white; }
    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">My Outpass Requests</h3>
        <div>
            <a href="apply_outpass.php" class="btn btn-danger me-2"><i class="fa-solid fa-plus me-1"></i> New Request</a>
            <a href="dashboard.php" class="btn btn-outline-danger">← Dashboard</a>
        </div>
    </div>

    <div class="card p-4">
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" id="search" class="form-control border-start-0" placeholder="Search requests...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="myTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Reason</th>
                        <th>Out Date</th>
                        <th>In Date</th>
                        <th>Destination</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td class="text-muted"><?php echo htmlspecialchars($row['reason']); ?></td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo date('M d, Y', strtotime($row['date'])); ?></div>
                                <div class="small text-muted"><?php echo $row['out_time']; ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo date('M d, Y', strtotime($row['in_date'])); ?></div>
                                <div class="small text-muted"><?php echo $row['in_time']; ?></div>
                            </td>
                            <td><span class="small"><?php echo htmlspecialchars($row['destination']); ?></span></td>
                            <td>
                                <?php if ($row['status'] == "Pending") { ?>
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                <?php } elseif ($row['status'] == "Approved") { ?>
                                    <span class="badge bg-success px-3 py-2">Approved</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger px-3 py-2">Rejected</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == "Approved") { ?>
                                    <a href="outpass_slip.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-dark px-3 rounded-pill">
                                        <i class="fa-solid fa-download me-1"></i> Slip
                                    </a>
                                <?php } else { ?>
                                    <button class="btn btn-sm btn-light px-3 rounded-pill disabled">
                                        <i class="fa-solid fa-lock me-1"></i> Locked
                                    </button>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById("search").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#myTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>