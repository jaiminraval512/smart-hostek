<?php
include "../sql/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['room'])) {
    die("Room not selected.");
}

$student_id = mysqli_real_escape_string($cnn, $_SESSION['student_id']);
$admission_res = mysqli_query($cnn, "SELECT student_id FROM student_admission WHERE student_id='$student_id' LIMIT 1");
if (!$admission_res || mysqli_num_rows($admission_res) === 0) {
    echo "<script>alert('Please submit admission form first.'); window.location.href='../students/add_student.php';</script>";
    exit;
}

$room_number = mysqli_real_escape_string($cnn, $_GET['room']);

$roomQuery = "
    SELECT r.room_number, r.capacity, r.floor, r.room_type, COALESCE(occ.occupied, 0) AS occupied
    FROM rooms r
    LEFT JOIN (
        SELECT ra.room_number, COUNT(*) AS occupied
        FROM room_allocation ra
        INNER JOIN student_fees sf ON sf.student_id = ra.student_id AND sf.status = 'paid'
        WHERE ra.status = 'Active'
        GROUP BY ra.room_number
    ) occ ON occ.room_number = r.room_number
    WHERE r.room_number = '$room_number'
    LIMIT 1
";
$result = mysqli_query($cnn, $roomQuery);

if (!$result) {
    die("Room Query Error: " . mysqli_error($cnn));
}

$room = mysqli_fetch_assoc($result);
if (!$room) {
    die("Room not found.");
}

$available = (int) $room['capacity'] - (int) $room['occupied'];

$studentsQuery = "
    SELECT sa.student_id, sa.full_name, sa.course_name
    FROM room_allocation ra
    INNER JOIN student_admission sa ON ra.student_id = sa.student_id
    INNER JOIN student_fees sf ON sf.student_id = ra.student_id
    WHERE ra.room_number = '$room_number'
      AND ra.status = 'Active'
      AND sf.status = 'paid'
    ORDER BY sa.full_name
";
$students = mysqli_query($cnn, $studentsQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Room Details</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="dashboard-layout">
<?php include "../includes/sidebar.php"; ?>

<main class="main-content">
    <h2 class="hos-main">Room <?php echo htmlspecialchars($room['room_number']); ?> Details</h2>

    <div class="room-summary-card">
        <div class="room-info-box">
            <div class="info-item"><i class="fas fa-layer-group"></i><span>Floor:</span><strong><?php echo htmlspecialchars($room['floor']); ?></strong></div>
            <div class="info-item"><i class="fas fa-users"></i><span>Total Capacity:</span><strong><?php echo (int) $room['capacity']; ?></strong></div>
            <div class="info-item"><i class="fas fa-user-check"></i><span>Occupied:</span><strong><?php echo (int) $room['occupied']; ?></strong></div>
            <div class="info-item"><i class="fas fa-bed"></i><span>Available Beds:</span><strong><?php echo max(0, $available); ?></strong></div>
        </div>

        <div class="room-status">
            <?php if ($available <= 0) { ?>
                <span class="status-badge full">Room Full</span>
            <?php } else { ?>
                <span class="status-badge available">Available</span>
            <?php } ?>
        </div>
    </div>

    <div class="tbl-container">
        <h3 class="tbl-title"><i class="fas fa-users"></i> Students in this Room</h3>
        <table class="tbl">
            <thead class="t-header">
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course</th>
                </tr>
            </thead>
            <tbody class="t-body">
                <?php if ($students && mysqli_num_rows($students) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="3">No paid students allocated in this room yet.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>
</div>

<?php include "../includes/footer.php"; ?>
</body>
</html>
