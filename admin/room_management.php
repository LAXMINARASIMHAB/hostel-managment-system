<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

// HANDLE ALLOCATION
if (isset($_POST['allocate_room'])) {
    $student_id = $_POST['student_id'];
    $room_no = $_POST['room_no'];

    // Check if room has space (max 5)
    $check_count = $conn->query("SELECT COUNT(*) as c FROM students WHERE room_no = '$room_no'")->fetch_assoc();
    
    if ($check_count['c'] >= 5) {
        $msg = "Error: Room $room_no is already full (max 5 members).";
        $msg_type = "danger";
    } else {
        $stmt = $conn->prepare("UPDATE students SET room_no = ? WHERE id = ?");
        $stmt->bind_param("si", $room_no, $student_id);
        if ($stmt->execute()) {
            $msg = "Student successfully allocated to Room $room_no!";
            $msg_type = "success";
        } else {
            $msg = "Error updating room allocation.";
            $msg_type = "danger";
        }
        $stmt->close();
    }
}

// Fetch all students for the dropdown (only those with no room or to reallocate)
$students_res = $conn->query("SELECT id, name, enrollment_no FROM students ORDER BY name ASC");

// Fetch allocated students grouped by room
$allocated_students = [];
$room_data = $conn->query("SELECT id, name, enrollment_no, room_no, photo_path FROM students WHERE room_no IS NOT NULL AND room_no != ''");
while ($row = $room_data->fetch_assoc()) {
    $allocated_students[$row['room_no']][] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management | RKU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-red: #b30000; --sidebar-bg: #1a1a1a; }
        body { background: #fdf2f2; font-family: 'Inter', sans-serif; }
        .container-fluid { padding: 40px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        
        .floor-section { margin-bottom: 50px; }
        .floor-title { 
            background: var(--sidebar-bg); 
            color: white; 
            padding: 12px 25px; 
            border-radius: 15px; 
            display: inline-block; 
            margin-bottom: 25px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .room-box {
            background: white;
            border-radius: 18px;
            padding: 20px;
            border: 1px solid rgba(0,0,0,0.05);
            transition: 0.3s;
            position: relative;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .room-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(179, 0, 0, 0.15);
            border-color: var(--primary-red);
        }

        .room-number {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-red);
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #fdf2f2;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .member-list { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .member-item {
            font-size: 12px;
            margin-bottom: 6px;
            padding: 6px 10px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 3px solid #dee2e6;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: 0.2s;
        }
        .member-item:hover {
            background: #fff5f5;
            border-left-color: var(--primary-red);
            transform: translateX(5px);
        }
        .member-img {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            object-fit: cover;
            background: #eee;
        }
        .member-info { flex-grow: 1; }
        .member-name { font-weight: 700; color: #333; display: block; line-height: 1.2; }
        .member-enroll { font-size: 10px; color: #666; }

        .occupancy-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 4px; }
        .dot-filled { background: #dc3545; }
        .dot-empty { background: #e0e0e0; }

        .btn-allocate {
            background: var(--primary-red);
            color: white;
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            border: none;
        }
        .form-select, .form-control { border-radius: 10px; padding: 10px; }
        
        .floor-badge {
            position: absolute;
            top: -10px;
            right: 20px;
            background: var(--primary-red);
            color: white;
            padding: 4px 12px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
        }

        /* Room Modal Styles */
        .modal-room-title { font-size: 24px; font-weight: 850; color: var(--primary-red); }
        .room-student-card {
            border-radius: 15px;
            border: 1px solid #eee;
            padding: 15px;
            margin-bottom: 10px;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .room-student-card:hover {
            background: #fff5f5;
            border-color: var(--primary-red);
            transform: translateX(10px);
        }
        .student-modal-img {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1">Hostel Room Management</h2>
            <p class="text-muted">11 Floors | 24 Rooms Per Floor | 5 Members Max</p>
        </div>
        <div class="d-flex gap-3">
            <button class="btn btn-danger shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#allocateModal">
                <i class="fa-solid fa-user-plus me-2"></i> Allocate Student
            </button>
            <a href="dashboard.php" class="btn btn-outline-dark shadow-sm rounded-pill px-4">
                <i class="fa-solid fa-arrow-left me-2"></i> Dashboard
            </a>
        </div>
    </div>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <!-- GROUND FLOOR SECTION -->
    <div class="floor-section">
        <div class="floor-title">
            <i class="fa-solid fa-layer-group me-2"></i> Ground Floor 
            <span class="ms-2 badge bg-light text-dark fw-normal" style="font-size: 12px;">Rooms G1 - G10</span>
        </div>
        
        <div class="room-grid">
            <?php for ($r = 1; $r <= 10; $r++) { 
                $room_no = "G" . $r;
                $members = $allocated_students[$room_no] ?? [];
                $count = count($members);
            ?>
                <div class="room-box" onclick="showRoomDetails('<?php echo $room_no; ?>')">
                    <div class="room-number">
                        <span>Room <?php echo $room_no; ?></span>
                        <div class="d-flex gap-1">
                            <?php for($i=1; $i<=5; $i++) { ?>
                                <span class="occupancy-dot <?php echo ($i <= $count) ? 'dot-filled' : 'dot-empty'; ?>"></span>
                            <?php } ?>
                        </div>
                    </div>
                    
                    <div class="member-list">
                        <?php foreach ($members as $m) { ?>
                            <a href="view_student.php?id=<?php echo $m['id']; ?>" class="member-item" onclick="event.stopPropagation()">
                                <?php if (!empty($m['photo_path']) && file_exists("../" . $m['photo_path'])) { ?>
                                    <img src="../<?php echo $m['photo_path']; ?>" class="member-img">
                                <?php } else { ?>
                                    <div class="member-img d-flex align-items-center justify-content-center bg-light">
                                        <i class="fa-solid fa-user text-muted" style="font-size: 10px;"></i>
                                    </div>
                                <?php } ?>
                                <div class="member-info">
                                    <span class="member-name"><?php echo htmlspecialchars($m['name']); ?></span>
                                    <span class="member-enroll"><?php echo htmlspecialchars($m['enrollment_no']); ?></span>
                                </div>
                            </a>
                        <?php } ?>
                        <?php if ($count == 0) { ?>
                            <div class="text-center mt-4 opacity-25">
                                <i class="fa-solid fa-bed fa-2x"></i>
                                <p class="small mt-1 mb-0">Vacant</p>
                            </div>
                        <?php } elseif ($count < 5) { ?>
                            <div class="text-center mt-auto py-2">
                                <span class="text-muted" style="font-size: 10px;"><?php echo (5 - $count); ?> Spots Left</span>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- FLOOR LOOP -->
    <?php for ($f = 1; $f <= 11; $f++) { ?>
        <div class="floor-section">
            <div class="floor-title">
                <i class="fa-solid fa-layer-group me-2"></i> Floor <?php echo $f; ?> 
                <span class="ms-2 badge bg-light text-dark fw-normal" style="font-size: 12px;">Rooms <?php echo $f; ?>01 - <?php echo $f; ?>24</span>
            </div>
            
            <div class="room-grid">
                <?php for ($r = 1; $r <= 24; $r++) { 
                    $room_no = ($f * 100) + $r;
                    $members = $allocated_students[$room_no] ?? [];
                    $count = count($members);
                ?>
                    <div class="room-box" onclick="showRoomDetails('<?php echo $room_no; ?>')">
                        <div class="room-number">
                            <span>Room <?php echo $room_no; ?></span>
                            <div class="d-flex gap-1">
                                <?php for($i=1; $i<=5; $i++) { ?>
                                    <span class="occupancy-dot <?php echo ($i <= $count) ? 'dot-filled' : 'dot-empty'; ?>"></span>
                                <?php } ?>
                            </div>
                        </div>
                        
                        <div class="member-list">
                            <?php foreach ($members as $m) { ?>
                                <a href="view_student.php?id=<?php echo $m['id']; ?>" class="member-item" onclick="event.stopPropagation()">
                                    <?php if (!empty($m['photo_path']) && file_exists("../" . $m['photo_path'])) { ?>
                                        <img src="../<?php echo $m['photo_path']; ?>" class="member-img">
                                    <?php } else { ?>
                                        <div class="member-img d-flex align-items-center justify-content-center bg-light">
                                            <i class="fa-solid fa-user text-muted" style="font-size: 10px;"></i>
                                        </div>
                                    <?php } ?>
                                    <div class="member-info">
                                        <span class="member-name"><?php echo htmlspecialchars($m['name']); ?></span>
                                        <span class="member-enroll"><?php echo htmlspecialchars($m['enrollment_no']); ?></span>
                                    </div>
                                </a>
                            <?php } ?>
                            <?php if ($count == 0) { ?>
                                <div class="text-center mt-4 opacity-25">
                                    <i class="fa-solid fa-bed fa-2x"></i>
                                    <p class="small mt-1 mb-0">Vacant</p>
                                </div>
                            <?php } elseif ($count < 5) { ?>
                                <div class="text-center mt-auto py-2">
                                    <span class="text-muted" style="font-size: 10px;"><?php echo (5 - $count); ?> Spots Left</span>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>

<!-- ALLOCATION MODAL -->
<div class="modal fade" id="allocateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 25px;">
            <form method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Allocate Student to Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">SELECT STUDENT</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">-- Choose Student --</option>
                            <?php 
                            $students_res->data_seek(0);
                            while($s = $students_res->fetch_assoc()) { ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo $s['enrollment_no'] . " - " . $s['name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ENTER ROOM NUMBER</label>
                        <input type="text" name="room_no" class="form-control" placeholder="e.g. G1, 101, 1005" required>
                        <div class="form-text small text-muted">Format: G1-G10, 101-124, 1101-1124</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" name="allocate_room" class="btn btn-allocate w-100 shadow-sm">Confirm Allocation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ROOM DETAILS MODAL -->
<div class="modal fade" id="roomDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 25px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title modal-room-title" id="modalRoomNo">Room Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modalRoomBody">
                <!-- Students will be injected here -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const allocatedStudents = <?php echo json_encode($allocated_students); ?>;

function showRoomDetails(roomNo) {
    const students = allocatedStudents[roomNo] || [];
    const modalRoomNo = document.getElementById('modalRoomNo');
    const modalRoomBody = document.getElementById('modalRoomBody');
    
    modalRoomNo.innerText = 'Room ' + roomNo;
    
    if (students.length === 0) {
        modalRoomBody.innerHTML = `
            <div class="text-center py-5 opacity-25">
                <i class="fa-solid fa-bed fa-4x mb-3"></i>
                <h5 class="fw-bold">This room is vacant</h5>
            </div>
        `;
    } else {
        let html = '<p class="text-muted small fw-bold mb-3 text-uppercase">Current Occupants (' + students.length + '/5)</p>';
        students.forEach(s => {
            const photo = s.photo_path ? '../' + s.photo_path : '';
            const photoHtml = photo ? 
                `<img src="${photo}" class="student-modal-img">` : 
                `<div class="student-modal-img bg-light d-flex align-items-center justify-content-center"><i class="fa-solid fa-user text-muted"></i></div>`;
            
            html += `
                <a href="view_student.php?id=${s.id}" class="room-student-card">
                    ${photoHtml}
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark" style="font-size: 16px;">${s.name}</div>
                        <div class="small text-danger fw-bold font-monospace">${s.enrollment_no}</div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-muted small"></i>
                </a>
            `;
        });
        modalRoomBody.innerHTML = html;
    }
    
    const modal = new bootstrap.Modal(document.getElementById('roomDetailsModal'));
    modal.show();
}
</script>
</body>
</html>