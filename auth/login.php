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

        $countRes = mysqli_query($cnn, "SELECT COUNT(*) AS c FROM admin_users");
        if ($countRes) {
            $count = (int) mysqli_fetch_assoc($countRes)['c'];
            if ($count === 0) {
                mysqli_query(
                    $cnn,
                    "INSERT INTO admin_users (admin_id, full_name, email, mobile, password)
                     VALUES ('authority01', 'Hostel Authority', 'authority@smarthostel.com', '9999999999', 'admin123')"
                );
            }
        }
    }
}

$login_type = isset($_GET['role']) && $_GET['role'] === 'authority' ? 'authority' : 'student';

if (isset($_POST['submit'])) {
    $login_type = isset($_POST['login_type']) && $_POST['login_type'] === 'authority' ? 'authority' : 'student';
    $user_id = mysqli_real_escape_string($cnn, trim($_POST['user_id']));
    $password = mysqli_real_escape_string($cnn, $_POST['password']);

    if ($login_type === 'authority') {
        ensure_admin_users_table($cnn);
        $select = "SELECT * FROM admin_users WHERE (admin_id='$user_id' OR email='$user_id') AND password='$password'";
        $input = mysqli_query($cnn, $select);

        if ($input && mysqli_num_rows($input) > 0) {
            $admin = mysqli_fetch_assoc($input);
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            header("Location:../admin/dashboard.php");
            exit();
        }

        $error = "Invalid Authority ID/Email or Password!";
    } else {
        $idCol = users_col($cnn, ['student_id', 'user_id'], 'student_id');
        $select = "SELECT * FROM users WHERE `$idCol`='$user_id' AND password='$password'";
        $input = mysqli_query($cnn, $select);

        if ($input && mysqli_num_rows($input) > 0) {
            $_SESSION['student_id'] = $user_id;
            header("Location:../index.php?name=" . urlencode($user_id));
            exit();
        }

        $error = "Invalid Student ID or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Smart Hostel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

    <div class="auth-container">
        <div class="auth-info-box">
            <div class="info-content">
                <h2>Smart Hostel</h2>
                <p>Efficiency in managing student accommodation, room allocation, and records.</p>
                <img src="../assets/images/login_graphic_2-removebg-preview.png" alt="Hostel Management">
                <p class="copyright">&copy; 2026 Management System</p>
            </div>
        </div>

        <div class="auth-form-box">
            <form action="" method="POST">
                <div class="form-header">
                    <h2>Sign In</h2>
                    <p>Enter your credentials to access your account.</p>
                </div>

                <div class="input-group">
                    <label>Login Type</label>
                    <div class="auth-role-select">
                        <label>
                            <input type="radio" name="login_type" value="student" <?php echo $login_type === 'student' ? 'checked' : ''; ?>>
                            Student
                        </label>
                        <label>
                            <input type="radio" name="login_type" value="authority" <?php echo $login_type === 'authority' ? 'checked' : ''; ?>>
                            Authority
                        </label>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                <?php endif; ?>

                <div class="input-group">
                    <label>ID / Email</label>
                    <div class="input-field">
                        <input type="text" name="user_id" placeholder="Enter Student ID or Authority ID" required>
                    </div>
                </div>

                <div class="input-group">
                    
                    <label>Password</label>
                    <div class="input-field">
                       
                        <input type="password" name="password" placeholder="Enter Password" required>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                </div>

                <button type="submit" name="submit" class="auth-btn">Login Now</button>
                
                <p class="switch-auth">New User? <a href="register.php">Create Account</a></p>

                
            </form>
        </div>
    </div>

</body>
</html>

