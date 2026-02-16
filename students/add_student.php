<?php
include "../includes/header.php";
include "../sql/user_helper.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../sql/db.php";

$session_student_id = $_SESSION['student_id'];
$escaped_student_id = mysqli_real_escape_string($cnn, $session_student_id);

$admission_check = mysqli_query(
    $cnn,
    "SELECT full_name, room_number, admission_date FROM student_admission WHERE student_id='$escaped_student_id' LIMIT 1"
);
$admission_exists = $admission_check && mysqli_num_rows($admission_check) > 0;
$admission_data = $admission_exists ? mysqli_fetch_assoc($admission_check) : null;

if (isset($_POST['submit'])) {
    $student_id = mysqli_real_escape_string($cnn, $_SESSION['student_id']);
    $max_upload_bytes = 5 * 1024 * 1024; // 5 MB per file
    $max_upload_label = "5 MB";

    $allowed_passport_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $allowed_doc_ext = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];

    $upload_rules = [
        'passport_photo' => [
            'label' => 'Passport Photo',
            'allowed' => $allowed_passport_ext,
        ],
        'aadhar_card' => [
            'label' => 'Aadhaar Card',
            'allowed' => $allowed_doc_ext,
        ],
        'marksheet' => [
            'label' => 'Previous Year Marksheet',
            'allowed' => $allowed_doc_ext,
        ],
    ];

    $idCol = users_col($cnn, ['student_id', 'user_id'], 'student_id');

    $user_exists = mysqli_query($cnn, "SELECT * FROM users WHERE `$idCol` = '$student_id'");
    if (!$user_exists || mysqli_num_rows($user_exists) == 0) {
        echo "<script>alert('Invalid Student ID! Please register your account first.'); window.history.back();</script>";
        exit;
    }

    $already_admitted = mysqli_query($cnn, "SELECT student_id FROM student_admission WHERE student_id = '$student_id'");
    if ($already_admitted && mysqli_num_rows($already_admitted) > 0) {
        echo "<script>alert('Admission form already submitted.'); window.location.href='../students/add_student.php';</script>";
        exit;
    }

    $full_name = mysqli_real_escape_string($cnn, $_POST['full_name']);
    $folder_name = strtolower($full_name);
    $folder_name = preg_replace('/[^a-z0-9 ]/i', '', $folder_name);
    $folder_name = str_replace(' ', '_', $folder_name);
    $folder_name = $folder_name . "_" . $student_id;

    $base_upload_dir = student_upload_dir_fs();
    $student_folder = $base_upload_dir . $folder_name . "/";

    if (!is_dir($student_folder) && !mkdir($student_folder, 0755, true)) {
        echo "<script>alert('Could not create upload folder on server. Please contact admin.'); window.history.back();</script>";
        exit;
    }

    foreach ($upload_rules as $field => $rule) {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            echo "<script>alert('Upload failed for {$rule['label']}. Please try again.'); window.history.back();</script>";
            exit;
        }

        if ((int) $_FILES[$field]['size'] > $max_upload_bytes) {
            echo "<script>alert('{$rule['label']} must be {$max_upload_label} or smaller.'); window.history.back();</script>";
            exit;
        }

        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        if ($ext === '' || !in_array($ext, $rule['allowed'], true)) {
            $allowed_list = strtoupper(implode(', ', $rule['allowed']));
            echo "<script>alert('Invalid file format for {$rule['label']}. Allowed: {$allowed_list}.'); window.history.back();</script>";
            exit;
        }
    }

    $passport_ext = strtolower(pathinfo($_FILES['passport_photo']['name'], PATHINFO_EXTENSION));
    $aadhar_ext = strtolower(pathinfo($_FILES['aadhar_card']['name'], PATHINFO_EXTENSION));
    $marksheet_ext = strtolower(pathinfo($_FILES['marksheet']['name'], PATHINFO_EXTENSION));

    $passport_name = "passport." . $passport_ext;
    $aadhar_name = "aadhar." . $aadhar_ext;
    $marksheet_name = "marksheet." . $marksheet_ext;

    $passport_path = $student_folder . $passport_name;
    $aadhar_path = $student_folder . $aadhar_name;
    $marksheet_path = $student_folder . $marksheet_name;

    $passport_ok = move_uploaded_file($_FILES['passport_photo']['tmp_name'], $passport_path);
    $aadhar_ok = move_uploaded_file($_FILES['aadhar_card']['tmp_name'], $aadhar_path);
    $marksheet_ok = move_uploaded_file($_FILES['marksheet']['tmp_name'], $marksheet_path);

    if (!$passport_ok || !$aadhar_ok || !$marksheet_ok) {
        echo "<script>alert('Document upload failed. Please check folder permissions and try again.'); window.history.back();</script>";
        exit;
    }

    $gender = mysqli_real_escape_string($cnn, $_POST['gender']);
    $date_of_birth = mysqli_real_escape_string($cnn, $_POST['date_of_birth']);
    $mobile_number = mysqli_real_escape_string($cnn, $_POST['mobile_number']);
    $email = mysqli_real_escape_string($cnn, $_POST['email']);
    $city = mysqli_real_escape_string($cnn, $_POST['city']);
    $state = mysqli_real_escape_string($cnn, $_POST['state']);
    $college_name = mysqli_real_escape_string($cnn, $_POST['college_name']);
    $year_sem = mysqli_real_escape_string($cnn, $_POST['year_sem']);
    $enrollment_no = mysqli_real_escape_string($cnn, $_POST['enrollment_no']);
    $course_name = mysqli_real_escape_string($cnn, $_POST['course_name']);
    $room_number = mysqli_real_escape_string($cnn, $_POST['room_number']);
    $admission_date = mysqli_real_escape_string($cnn, $_POST['admission_date']);
    $duration = mysqli_real_escape_string($cnn, $_POST['duration']);
    $guardian_name = mysqli_real_escape_string($cnn, $_POST['guardian_name']);
    $relation = mysqli_real_escape_string($cnn, $_POST['relation']);
    $guardian_mobile = mysqli_real_escape_string($cnn, $_POST['guardian_mobile']);
    $emergency_contact = mysqli_real_escape_string($cnn, $_POST['emergency_contact']);

    $passport_db = $folder_name . "/" . $passport_name;
    $aadhar_db = $folder_name . "/" . $aadhar_name;
    $marksheet_db = $folder_name . "/" . $marksheet_name;

    $insert_admission = "INSERT INTO student_admission (
        full_name, student_id, gender, date_of_birth, mobile_number, email,
        city, state, college_name, year_sem, enrollment_no,
        course_name, room_number, admission_date, duration,
        guardian_name, relation, guardian_mobile, emergency_contact,
        passport_photo, aadhar_card, marksheet
    ) VALUES (
        '$full_name', '$student_id', '$gender', '$date_of_birth', '$mobile_number', '$email',
        '$city', '$state', '$college_name', '$year_sem', '$enrollment_no',
        '$course_name', '$room_number', '$admission_date', '$duration',
        '$guardian_name', '$relation', '$guardian_mobile', '$emergency_contact',
        '$passport_db', '$aadhar_db', '$marksheet_db'
    )";

    $input = mysqli_query($cnn, $insert_admission);
    if (!$input) {
        echo "<script>alert('Registration failed. Please try again.');</script>";
        exit;
    }

    $admission_date_fees = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+15 days'));
    $fixed_fee = 30000;

    $has_fee = mysqli_query($cnn, "SELECT student_id FROM student_fees WHERE student_id='$student_id' LIMIT 1");
    if ($has_fee && mysqli_num_rows($has_fee) === 0) {
        mysqli_query(
            $cnn,
            "INSERT INTO student_fees (student_id, admission_date, due_date, fixed_fee, status)
             VALUES ('$student_id','$admission_date_fees','$due_date','$fixed_fee','unpaid')"
        );
    }

    echo "<script>alert('Student registration successful!'); window.location.href='../fees/add_fee.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Student Registration</title>
</head>
<body>
    <div class="dashboard-layout">
        <?php include "../includes/sidebar.php"; ?>
        <main class="main-content">
            <?php if ($admission_exists): ?>
                <h1>Admission Already Submitted</h1>
                <div class="registration-box" style="max-width:760px;">
                    <div class="part-box" style="padding:26px;">
                        <h3 style="margin-bottom:12px;">You have already submitted your admission form.</h3>
                        <p style="margin-bottom:8px;"><strong>Student ID:</strong> <?php echo htmlspecialchars($session_student_id); ?></p>
                        <p style="margin-bottom:8px;"><strong>Name:</strong> <?php echo htmlspecialchars($admission_data['full_name']); ?></p>
                        <p style="margin-bottom:8px;"><strong>Selected Room:</strong> <?php echo htmlspecialchars($admission_data['room_number']); ?></p>
                        <p style="margin-bottom:16px;"><strong>Admission Date:</strong> <?php echo htmlspecialchars($admission_data['admission_date']); ?></p>
                        <a href="../fees/add_fee.php" class="home-primary-btn" style="text-decoration:none;display:inline-flex;">Go to Fee Payment</a>
                    </div>
                </div>
            <?php else: ?>
                <h1>Student Admission Form</h1>
                <div class="registration-box">
                    <form action="" method="post" class="admission-form" enctype="multipart/form-data">
                        <h3>Personal Details</h3>
                        <div class="part-box">
                            <div class="one-line"><label>Full Name</label><input type="text" name="full_name" placeholder="Enter full name" required></div>
                            <div class="one-line"><label>Student ID</label><input type="text" name="student_id" value="<?php echo htmlspecialchars($_SESSION['student_id']); ?>" readonly required></div>
                            <div class="one-line"><label>Gender</label><select name="gender" required><option value="">Select Gender</option><option>Male</option><option>Female</option><option>Other</option></select></div>
                            <div class="one-line"><label>Date of Birth</label><input type="date" name="date_of_birth" required></div>
                            <div class="one-line"><label>Mobile Number</label><input type="text" name="mobile_number" placeholder="Enter mobile number" required></div>
                            <div class="one-line"><label>Email</label><input type="email" name="email" placeholder="Enter email address" required></div>
                            <div class="one-line"><label>City</label><input type="text" name="city" placeholder="Enter city" required></div>
                            <div class="one-line"><label>State</label><input type="text" name="state" placeholder="Enter state" required></div>
                        </div>

                        <h3>Academic Details</h3>
                        <div class="part-box">
                            <div class="one-line"><label>College / School Name</label><input type="text" name="college_name" placeholder="Enter college/school name" required></div>
                            <div class="one-line"><label>Year / Semester</label><input type="text" name="year_sem" placeholder="e.g. 1st Year / Sem 2" required></div>
                            <div class="one-line"><label>Enrollment No / Roll No</label><input type="text" name="enrollment_no" placeholder="Enter enrollment or roll number" required></div>
                            <div class="one-line"><label>Course Name</label><input type="text" name="course_name" placeholder="Enter course name" required></div>
                        </div>

                        <h3>Hostel Details</h3>
                        <div class="part-box">
                            <div class="one-line">
                                <label>Select Room</label>
                                <select name="room_number" required>
                                    <option value="">-- Select Room --</option>
                                    <?php
                                    $roomQuery = "
                                        SELECT r.room_number, r.capacity, COALESCE(occ.occupied, 0) AS occupied
                                        FROM rooms r
                                        LEFT JOIN (
                                            SELECT ra.room_number, COUNT(*) AS occupied
                                            FROM room_allocation ra
                                            INNER JOIN student_fees sf ON sf.student_id = ra.student_id AND sf.status = 'paid'
                                            WHERE ra.status = 'Active'
                                            GROUP BY ra.room_number
                                        ) occ ON occ.room_number = r.room_number
                                        WHERE COALESCE(occ.occupied, 0) < r.capacity
                                        ORDER BY r.room_number
                                    ";
                                    $roomRes = mysqli_query($cnn, $roomQuery);
                                    while ($room = mysqli_fetch_assoc($roomRes)) {
                                        $free = (int) $room['capacity'] - (int) $room['occupied'];
                                        echo "<option value='{$room['room_number']}'>Room {$room['room_number']} (Seats left: {$free})</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="one-line"><label>Admission Date</label><input type="date" name="admission_date" required></div>
                            <div class="one-line"><label for="duration">Stay Duration</label><select name="duration" id="duration" required><option value="">-- Select Duration --</option><option value="3 Months">3 Months</option><option value="6 Months">6 Months</option><option value="1 Year">1 Year</option><option value="2 Years">2 Years</option></select></div>
                        </div>

                        <h3>Guardian Details</h3>
                        <div class="part-box">
                            <div class="one-line"><label>Guardian Name</label><input type="text" name="guardian_name" placeholder="Enter guardian name" required></div>
                            <div class="one-line"><label>Relation</label><select name="relation" required><option value="Father">Father</option><option value="Mother">Mother</option><option value="Brother">Brother</option><option value="Sister">Sister</option><option value="Guardian">Guardian</option></select></div>
                            <div class="one-line"><label>Guardian Mobile Number</label><input type="text" name="guardian_mobile" placeholder="Enter guardian mobile number" required></div>
                            <div class="one-line"><label>Emergency Contact Number</label><input type="text" name="emergency_contact" placeholder="Enter emergency contact number" required></div>
                        </div>

                        <h3>Document Upload</h3>
                        <div class="part-box">
                            <div class="one-line">
                                <div class="field-label">
                                    <label for="passport_photo">Passport Size Photo</label>
                                    <small class="upload-help">Formats: JPG, JPEG, PNG, WEBP | Max size: 5 MB</small>
                                </div>
                                <input id="passport_photo" type="file" name="passport_photo" accept=".jpg,.jpeg,.png,.webp" required>
                            </div>
                            <div class="one-line">
                                <div class="field-label">
                                    <label for="aadhar_card">Aadhaar Card</label>
                                    <small class="upload-help">Formats: JPG, JPEG, PNG, WEBP, PDF | Max size: 5 MB</small>
                                </div>
                                <input id="aadhar_card" type="file" name="aadhar_card" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                            </div>
                            <div class="one-line">
                                <div class="field-label">
                                    <label for="marksheet">Previous Year Marksheet</label>
                                    <small class="upload-help">Formats: JPG, JPEG, PNG, WEBP, PDF | Max size: 5 MB</small>
                                </div>
                                <input id="marksheet" type="file" name="marksheet" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                            </div>
                        </div>

                        <h3>Hostel Rules & Declaration</h3>
                        <div class="part-box">
                            <div class="rules-box">
                                <label id="rull"><input type="checkbox" class="check"> I hereby declare that all the information provided is true and correct.</label><br>
                                <label id="rull"><input type="checkbox" class="check"> I will follow all hostel rules and regulations.</label><br>
                                <label id="rull"><input type="checkbox" class="check"> I am responsible for any damage caused to hostel property.</label><br>
                                <label id="rull"><input type="checkbox" class="check"> Note: The hostel fee must be paid within 15 days of admission.</label><br>
                                <label id="rull"><input type="checkbox" class="check"> Hostel fees are non-refundable as per hostel policy.</label>
                            </div>
                        </div>

                        <div class="sbm">
                            <input type="submit" name="submit" value="Submit Admission" id="submitBtn" disabled>
                            <input type="reset" value="Reset Form" id="reset">
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <?php include "../includes/footer.php"; ?>

    <script>
        const checkboxes = document.querySelectorAll(".rules-box input[type='checkbox']");
        const submitBtn = document.getElementById("submitBtn");

        function checkRules() {
            if (!submitBtn || !checkboxes.length) return;
            let allChecked = true;
            checkboxes.forEach(function (cb) {
                if (!cb.checked) {
                    allChecked = false;
                }
            });
            submitBtn.disabled = !allChecked;
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener("change", checkRules);
        });
    </script>
</body>
</html>
