<?php include_once __DIR__ . "/app_config.php"; ?>
 <footer>

     <div class="footer-container">


         <div class="footer-about">
             <img src="<?php echo app_url('assets/images/white_logo.png'); ?>" alt="logo">


         </div>

         <div class="usefull-link">
             <ul class="ul">
                 <li><a href="<?php echo app_url('index.php#about-section'); ?>">Privacy Policy</a></li>
                 <li><a href="<?php echo app_url('index.php#about-section'); ?>">Terms & Conditions</a></li>
                 <li><a href="<?php echo app_url('complaint.php'); ?>">Help / Support</a></li>
                 <li><a href="<?php echo app_url('weekly_menu.php'); ?>">FAQ</a></li>
                 <li><a href="<?php echo app_url('index.php#about-section'); ?>">About</a></li>
                 <li><a href="<?php echo app_url('index.php#facilities-section'); ?>">Facilities</a></li>
                 <li><a href="<?php echo app_url('index.php#contact-us'); ?>">Contact</a></li>
                 <li><a href="<?php echo app_url('auth/register.php'); ?>">Register</a></li>
                 <li><a href="<?php echo app_url('auth/login.php'); ?>">Login</a></li>
             </ul>
         </div>
         <div class="footer-contact" id="contact-us">
             <h4>Contact Us</h4>
             <p>Email: support@smarthostel.com</p>
             <p>Phone: +91-9714626549</p>
             <p><i class="fas fa-map-marker-alt"></i> India</p>
         </div>

     </div>



     <div class="footer-bottom">
         <p>© 2026 Smart Hostel | All Rights Reserved</p>
         <div class="footer-social">
             <a href="#"><i class="fab fa-facebook-f"></i></a>
             <a href="#"><i class="fab fa-instagram"></i></a>
             <a href="#"><i class="fab fa-linkedin-in"></i></a>
             <a href="#"><i class="fab fa-twitter"></i></a>
         </div>
         <div></div>
     </div>

 </footer>
