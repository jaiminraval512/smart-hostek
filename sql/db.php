<?php
$hostName = $_SERVER['HTTP_HOST'] ?? 'localhost';
$isLocal = in_array($hostName, ['localhost', '127.0.0.1'], true);

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'smart-hostel';

if (!$isLocal) {
    // InfinityFree credentials
    // Replace these 4 values with your panel values.
   $dbHost = 'sql206.infinityfree.com';
$dbUser = 'if0_41166095';
$dbPass = 'qBKDxkPoTXd';
$dbName = 'if0_41166095_smart_hostel';

}

$cnn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if (!$cnn) {
    die("Database not connect: " . mysqli_connect_error());
}
?>
