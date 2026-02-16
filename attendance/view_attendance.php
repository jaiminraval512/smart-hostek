<?php
include "../includes/header.php";

include "../sql/db.php"; 

if (!isset($_SESSION['student_id'])) {
   header("Location: ../auth/login.php");
   exit();
}

$sid = $_SESSION['student_id'];

$from = $_POST['from'] ?? '';
$to   = $_POST['to']   ?? '';

$where = "WHERE student_id='$sid'";

if ($from != "" && $to != "") {
   $where .= " AND att_date BETWEEN '$from' AND '$to'";
}

$att = mysqli_query($cnn,
"SELECT * FROM student_attendance $where
 ORDER BY att_date DESC");

$total = mysqli_num_rows($att);

$present_q =
"SELECT * FROM student_attendance
 WHERE student_id='$sid'
 AND status='Present'";

if ($from && $to) {
   $present_q .= " AND att_date BETWEEN '$from' AND '$to'";
}

$present = mysqli_num_rows(mysqli_query($cnn, $present_q));

$absent_q =
"SELECT * FROM student_attendance
 WHERE student_id='$sid'
 AND status='Absent'";

if ($from && $to) {
   $absent_q .= " AND att_date BETWEEN '$from' AND '$to'";
}

$absent = mysqli_num_rows(mysqli_query($cnn, $absent_q));

$per = $total > 0 ? round($present / $total * 100, 2) : 0;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Attendance</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
/* Page level tuning for attendance controls */
.att-container{
   padding: 6px;
}

.att-filter {
   margin: 14px 0;
}

.att-filter form .btn {
   min-height: 42px;
}

.present{color:#15803d;font-weight:700}
.absent{color:#dc2626;font-weight:700}

@media (max-width: 768px) {
   .att-container h2 {
      font-size: 24px;
   }
}

</style>

<script>
function printPage(){
 window.print();
}

function downloadPDF(){
 window.location='download_pdf.php?from=<?= $from ?>&to=<?= $to ?>';
}
</script>

</head>

<body>

<div class="dashboard-layout">

<!-- SIDEBAR LEFT -->
<?php include "../includes/sidebar.php"; ?>

<!-- MAIN RIGHT -->
<main class="main-content">

<div class="att-container">

<h2>My Attendance</h2>

<!-- SUMMARY -->
<div class="att-summary">

<div class="att-card">
Total<br>
<b><?= $total ?></b>
</div>

<div class="att-card">
Present<br>
<b style="color:green"><?= $present ?></b>
</div>

<div class="att-card">
Absent<br>
<b style="color:red"><?= $absent ?></b>
</div>

<div class="att-card">
Percentage<br>
<b><?= $per ?> %</b>
</div>

</div>

<!-- FILTER -->
<div class="att-filter">

<form method="post">

From:
<input type="date" name="from"
 value="<?= $from ?>">

To:
<input type="date" name="to"
 value="<?= $to ?>">

<button class="btn">Search</button>

<a href="" class="btn">Reset</a>

<button type="button" onclick="printPage()" class="btn">
Print
</button>

<button type="button" onclick="downloadPDF()" class="btn">
PDF
</button>

</form>

</div>

<!-- TABLE -->
<table class="att-table">

<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php while ($a = mysqli_fetch_assoc($att)) { ?>

<tr>
<td><?= $a['att_date']; ?></td>

<td class="<?= strtolower($a['status']); ?>">
<?= $a['status']; ?>
</td>
</tr>

<?php } ?>

</table>

</div>
</main>
</div>
<?php include "../includes/footer.php" ?>
</body>
</html>
