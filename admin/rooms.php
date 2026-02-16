<?php
include "../sql/db.php";
include __DIR__ . "/includes/auth.php";

$rooms = mysqli_query(
    $cnn,
    "SELECT r.room_number, r.floor, r.room_type, r.capacity, COALESCE(occ.occupied, 0) AS occupied
     FROM rooms r
     LEFT JOIN (
         SELECT ra.room_number, COUNT(*) AS occupied
         FROM room_allocation ra
         INNER JOIN student_fees sf ON sf.student_id = ra.student_id AND sf.status='paid'
         WHERE ra.status='Active'
         GROUP BY ra.room_number
     ) occ ON occ.room_number = r.room_number
     ORDER BY r.room_number"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <div class="main_container">
        <?php include "admin_sidebar.php"; ?>
        <div class="content_body">
            <header class="top_header">
                <h1><i class="fas fa-door-open"></i> Room Capacity Status</h1>
            </header>

            <div class="table_container">
                <table class="data_table">
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Floor</th>
                            <th>Type</th>
                            <th>Capacity</th>
                            <th>Occupied (Paid)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($room = mysqli_fetch_assoc($rooms)) { ?>
                            <?php
                            $capacity = (int) $room['capacity'];
                            $occupied = (int) $room['occupied'];
                            $isFull = $occupied >= $capacity;
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($room['room_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($room['floor']); ?></td>
                                <td><?php echo htmlspecialchars($room['room_type']); ?></td>
                                <td><?php echo $capacity; ?></td>
                                <td><?php echo $occupied; ?></td>
                                <td>
                                    <span class="status_badge status-<?php echo $isFull ? 'rejected' : 'approved'; ?>">
                                        <?php echo $isFull ? 'Full' : 'Available'; ?>
                                    </span>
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
