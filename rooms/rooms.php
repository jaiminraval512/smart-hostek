<?php
include "../includes/header.php";
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../sql/db.php";

$student_id = mysqli_real_escape_string($cnn, $_SESSION['student_id']);
$admission_res = mysqli_query($cnn, "SELECT student_id FROM student_admission WHERE student_id='$student_id' LIMIT 1");
$admission_done = $admission_res && mysqli_num_rows($admission_res) > 0;

$query = "
    SELECT r.room_number, r.capacity, COALESCE(occ.occupied, 0) AS occupied
    FROM rooms r
    LEFT JOIN (
        SELECT ra.room_number, COUNT(*) AS occupied
        FROM room_allocation ra
        INNER JOIN student_fees sf ON sf.student_id = ra.student_id AND sf.status = 'paid'
        WHERE ra.status = 'Active'
        GROUP BY ra.room_number
    ) occ ON occ.room_number = r.room_number
    ORDER BY r.room_number
";
$result = mysqli_query($cnn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Hostel | Rooms</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard-layout">
    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">
        <div class="main2">
            <header class="content-header">
                <h2 id="room-heading">Hostel Rooms</h2>
                <p class="subtitle">View hostel room availability and occupancy details</p>
            </header>

            <?php if (!$admission_done): ?>
                <div class="registration-box" style="max-width:820px;">
                    <div class="part-box" style="padding:26px;">
                        <h3 style="margin-bottom:10px;">Admission form required</h3>
                        <p style="margin-bottom:16px;">Room details are visible only after submitting the admission form.</p>
                        <a href="../students/add_student.php" class="home-primary-btn" style="display:inline-flex; text-decoration:none;">Fill Admission Form</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="room-grid" id="roomGrid">
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <?php
                        $availableBeds = (int) $row['capacity'] - (int) $row['occupied'];
                        $isFull = $availableBeds <= 0;
                        ?>
                        <div class="room-card">
                            <div class="room-status-badge <?php echo $isFull ? 'full' : 'available'; ?>">
                                <?php echo $isFull ? 'FULL' : 'AVAILABLE'; ?>
                            </div>

                            <div class="room-card-header">
                                <div class="icon-box"><i class="fas fa-door-open"></i></div>
                                <h3 class="room-number">Room <?php echo htmlspecialchars($row['room_number']); ?></h3>
                            </div>

                            <div class="room-card-body">
                                <div class="info-row">
                                    <i class="fas fa-users"></i>
                                    <span>Capacity: <strong><?php echo (int) $row['capacity']; ?> Persons</strong></span>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-user-check"></i>
                                    <span>Occupied: <strong><?php echo (int) $row['occupied']; ?></strong></span>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-bed"></i>
                                    <span>Available Beds: <strong><?php echo max(0, $availableBeds); ?></strong></span>
                                </div>
                            </div>

                            <div class="room-card-footer">
                                <a class="view-btn" href="room_view.php?room=<?php echo urlencode($row['room_number']); ?>">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include "../includes/footer.php"; ?>
</body>
</html>
