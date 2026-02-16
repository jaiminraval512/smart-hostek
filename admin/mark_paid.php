<?php
include "../sql/db.php";
include __DIR__ . "/includes/auth.php";

if (!function_exists('admin_alert_and_back')) {
    function admin_alert_and_back($message)
    {
        $safe = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        echo "<script>alert('{$safe}'); window.location.href='fees_table.php';</script>";
        exit;
    }
}

if (!function_exists('ensure_room_allocation_table')) {
    function ensure_room_allocation_table($cnn)
    {
        $sql = "CREATE TABLE IF NOT EXISTS room_allocation (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id VARCHAR(60) NOT NULL,
            room_number VARCHAR(30) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_student_active (student_id, status)
        )";

        return mysqli_query($cnn, $sql);
    }
}

if (!isset($_GET['id'])) {
    header("Location: fees_table.php");
    exit;
}

if (!ensure_room_allocation_table($cnn)) {
    admin_alert_and_back("Room allocation table setup failed. " . mysqli_error($cnn));
}

$student_id = mysqli_real_escape_string($cnn, $_GET['id']);

$admission_q = mysqli_query(
    $cnn,
    "SELECT room_number FROM student_admission WHERE student_id='$student_id' LIMIT 1"
);

if (!$admission_q || mysqli_num_rows($admission_q) === 0) {
    admin_alert_and_back("Admission record not found for this student.");
}

$admission = mysqli_fetch_assoc($admission_q);
$room_number = mysqli_real_escape_string($cnn, $admission['room_number']);

$room_q = mysqli_query(
    $cnn,
    "SELECT r.capacity, COALESCE(occ.occupied, 0) AS occupied
     FROM rooms r
     LEFT JOIN (
         SELECT ra.room_number, COUNT(*) AS occupied
         FROM room_allocation ra
         INNER JOIN student_fees sf ON sf.student_id = ra.student_id AND sf.status = 'paid'
         WHERE ra.status='Active'
         GROUP BY ra.room_number
     ) occ ON occ.room_number = r.room_number
     WHERE r.room_number='$room_number'
     LIMIT 1"
);

if (!$room_q || mysqli_num_rows($room_q) === 0) {
    admin_alert_and_back("Selected room not found.");
}

$room = mysqli_fetch_assoc($room_q);
$capacity = (int) $room['capacity'];
$occupied = (int) $room['occupied'];

$already_active_q = mysqli_query(
    $cnn,
    "SELECT student_id FROM room_allocation WHERE student_id='$student_id' AND status='Active' LIMIT 1"
);
$already_allocated = $already_active_q && mysqli_num_rows($already_active_q) > 0;

if (!$already_allocated && $occupied >= $capacity) {
    admin_alert_and_back("Cannot approve fees: selected room is already full.");
}

$fee_update_q = mysqli_query($cnn, "UPDATE student_fees SET status='paid' WHERE student_id='$student_id'");
if (!$fee_update_q) {
    admin_alert_and_back("Fee approval failed. " . mysqli_error($cnn));
}

if ($already_allocated) {
    $alloc_q = mysqli_query(
        $cnn,
        "UPDATE room_allocation SET room_number='$room_number', status='Active' WHERE student_id='$student_id'"
    );
} else {
    $alloc_q = mysqli_query(
        $cnn,
        "INSERT INTO room_allocation (student_id, room_number, status) VALUES ('$student_id', '$room_number', 'Active')"
    );
}

if (!$alloc_q) {
    admin_alert_and_back("Room allocation update failed. " . mysqli_error($cnn));
}

echo "<script>alert('Fees approved and room allocation confirmed.'); window.location.href='fees_table.php';</script>";
exit;
?>
