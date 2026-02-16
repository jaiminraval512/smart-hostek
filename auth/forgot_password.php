<?php
include "../sql/db.php";
include "../sql/user_helper.php";
session_start();

if (!function_exists('ensure_admin_users_table')) {
    function ensure_admin_users_table($cnn)
    {
        mysqli_query($cnn, "CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id VARCHAR(60) NOT NULL UNIQUE,
            full_name VARCHAR(120) NOT NULL,
            email VARCHAR(120) NOT NULL,
            mobile VARCHAR(20) NOT NULL,
            password VARCHAR(120) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }
}

$recover_type = isset($_GET['role']) && $_GET['role'] === 'authority' ? 'authority' : 'student';

if(isset($_POST['submit'])){
    $recover_type = isset($_POST['recover_type']) && $_POST['recover_type'] === 'authority' ? 'authority' : 'student';

    $student_id = mysqli_real_escape_string($cnn, $_POST['student_id']);
    $email = mysqli_real_escape_string($cnn, $_POST['email']);
    $mobile = mysqli_real_escape_string($cnn, $_POST['mobile']);
    $new_password = mysqli_real_escape_string($cnn, $_POST['new_password']);

    if ($recover_type === 'authority') {
        ensure_admin_users_table($cnn);
        $check = mysqli_query(
            $cnn,
            "SELECT * FROM admin_users
             WHERE admin_id='$student_id'
             AND email='$email'
             AND mobile='$mobile'"
        );

        if ($check && mysqli_num_rows($check) > 0) {
            $update = mysqli_query(
                $cnn,
                "UPDATE admin_users SET password='$new_password' WHERE admin_id='$student_id'"
            );
            if ($update) {
                $success = "Authority password updated successfully!";
            }
        } else {
            $error = "Authority details not matched! Please check again.";
        }
    } else {
        $idCol = users_col($cnn, ['student_id', 'user_id'], 'student_id');
        $mobileCol = users_col($cnn, ['mobile', 'mobile_number', 'phone'], 'mobile');

        $check = mysqli_query($cnn, 
            "SELECT * FROM users 
             WHERE `$idCol`='$student_id' 
             AND email='$email' 
             AND `$mobileCol`='$mobile'"
        );

        if($check && mysqli_num_rows($check) > 0){
            $update = mysqli_query($cnn,
                "UPDATE users SET password='$new_password' 
                 WHERE `$idCol`='$student_id'"
            );

            if($update){
                $success = "Password updated successfully!";
            }

        } else {
            $error = "Details not matched! Please check again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recover Account | Smart Hostel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-container">
    
    <div class="auth-info-box">
        <div>
            <h2>Account Recovery</h2>
            <p>Verify your details to reset password securely.</p>
            <img src="../assets/images/login_graphic_2-removebg-preview.png">
            <p class="copyright">© 2026 Smart Hostel</p>
        </div>
    </div>

    <div class="auth-form-box">
        <form method="POST">

            <div class="form-header">
                <h2>Recover Password</h2>
                <p>Enter correct details to continue</p>
            </div>

            <div class="input-group">
                <label>Recovery Type</label>
                <div class="auth-role-select">
                    <label><input type="radio" name="recover_type" value="student" <?php echo $recover_type === 'student' ? 'checked' : ''; ?>> Student</label>
                    <label><input type="radio" name="recover_type" value="authority" <?php echo $recover_type === 'authority' ? 'checked' : ''; ?>> Authority</label>
                </div>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if(isset($success)): ?>
                <div class="alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="input-group">
                <label>Student / Authority ID</label>
                <input type="text" name="student_id" required>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" required>
            </div>

            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="new_password" required>
            </div>

            <button type="submit" name="submit" class="auth-btn">
                Verify & Reset Password
            </button>

            <p class="switch-auth">
                Back to <a href="login.php">Login</a>
            </p>

        </form>
    </div>

</div>

</body>
</html>
