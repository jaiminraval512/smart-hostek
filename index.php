<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Hostel</title>
    <link rel="shortcut icon" href="assets/images/favicon2.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet"> -->
</head>

<body class="home-page">

<?php include "includes/header.php"; ?>
    <div class="dashboard-layout">
        <?php include "includes/sidebar.php"; ?>
        <main class="main-content home-main" name="main-content">

            <section class="home-hero" id="home-section">
                <img src="assets/images/hostel_photo.jpg" alt="Smart Hostel Building" class="home-hero-img">
                <div class="home-hero-overlay"></div>
                <div class="home-hero-content">
                    <p class="home-kicker">Safe Student Living</p>
                    <h1>Find Your Perfect Home Away From Home</h1>
                    <p class="home-subtitle">Smart Hostel gives students a secure, comfortable and disciplined living space with complete digital hostel management.</p>
                    <div class="home-hero-actions">
                        <a href="<?php echo app_url('students/add_student.php'); ?>" class="home-primary-btn">Book Your Room</a>
                        <a href="<?php echo app_url('rooms/rooms.php'); ?>" class="home-secondary-btn">Explore Rooms</a>
                    </div>
                </div>
            </section>

            <section class="home-strip">
                <article class="strip-item">
                    <i class="fas fa-user-shield"></i>
                    <div>
                        <h3>24x7 Security</h3>
                        <p>CCTV coverage and secure entry with strict hostel policies.</p>
                    </div>
                </article>
                <article class="strip-item">
                    <i class="fas fa-concierge-bell"></i>
                    <div>
                        <h3>Healthy Mess Service</h3>
                        <p>Balanced weekly menu with hygiene-first kitchen standards.</p>
                    </div>
                </article>
                <article class="strip-item">
                    <i class="fas fa-laptop-house"></i>
                    <div>
                        <h3>Study-Friendly Space</h3>
                        <p>Quiet floors, routine discipline and student-focused facilities.</p>
                    </div>
                </article>
            </section>

            <section class="home-about" id="about-section">
                <div class="about-content">
                    <p class="section-tag">About Smart Hostel</p>
                    <h2>Modern hostel experience with complete transparency</h2>
                    <p>
                        From admission to attendance, fee tracking, complaints and leave applications, every process is managed in one system. Students and parents get confidence, while hostel management gets control.
                    </p>
                    <ul class="about-list">
                        <li><i class="fas fa-check-circle"></i> Digital student onboarding and room allocation</li>
                        <li><i class="fas fa-check-circle"></i> Real-time attendance and leave status</li>
                        <li><i class="fas fa-check-circle"></i> Transparent fee records and payment history</li>
                        <li><i class="fas fa-check-circle"></i> Fast complaint resolution workflow</li>
                    </ul>
                </div>
                <div class="about-image-wrap">
                    <img src="assets/images/hostel_img1.jpg" alt="Hostel campus" class="about-image">
                </div>
            </section>

            <section class="home-facilities" id="facilities-section">
                <div class="section-head">
                    <p class="section-tag">Facilities</p>
                    <h2>Everything students need for daily comfort</h2>
                </div>
                <div class="facilities-grid">
                    <article class="facility-card">
                        <i class="fas fa-bed"></i>
                        <h3>Comfortable Rooms</h3>
                        <p>Clean, ventilated and student-friendly shared rooms.</p>
                    </article>
                    <article class="facility-card">
                        <i class="fas fa-wifi"></i>
                        <h3>High Speed Wi-Fi</h3>
                        <p>Strong internet support for classes, projects and study.</p>
                    </article>
                    <article class="facility-card">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Safety First</h3>
                        <p>Security checks, visitor monitoring and safe environment.</p>
                    </article>
                    <article class="facility-card">
                        <i class="fas fa-utensils"></i>
                        <h3>Nutritious Meals</h3>
                        <p>Organized mess schedule with quality-focused meals.</p>
                    </article>
                    <article class="facility-card">
                        <i class="fas fa-broom"></i>
                        <h3>Daily Housekeeping</h3>
                        <p>Common areas and floors are cleaned on regular basis.</p>
                    </article>
                    <article class="facility-card">
                        <i class="fas fa-user-clock"></i>
                        <h3>Quick Support</h3>
                        <p>Fast issue reporting and timely hostel staff response.</p>
                    </article>
                </div>
            </section>

            <section class="home-cta">
                <h2>Looking for a secure and smart hostel stay?</h2>
                <p>Apply now and reserve your seat with hassle-free digital process.</p>
                <a href="<?php echo app_url('students/add_student.php'); ?>" class="home-primary-btn">Start Admission</a>
            </section>
        </main>
    </div>
    <?php include "includes/footer.php" ?>

</body>
    <div id="loader-wrapper">
    <div class="loader-content">
        <div class="spinner"></div>
        <h2 class="loader-text">Smart <span>Hostel</span></h2>
    </div>
</div>
</html>
