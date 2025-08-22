<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'config.php';

$message = "";
$otp_sent = false;
$otp_verified = false;
$otp_expired = false;
$email_found = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();

    // Step 1: Check if email exists in the database
    if (isset($_POST['check_email'])) {
        if (isset($_POST['email'])) {
            $input_email = $conn->real_escape_string($_POST['email']);

            // Check if email exists in the database
            $query = "SELECT * FROM user_profile WHERE email = '$input_email'";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $user_email = $user['email'];
                $user_name = $user['name'];
                $email_found = true; // Email found in the database
                $_SESSION['email'] = $user_email; // Save email for future steps
                $message = "Account found. Proceed to verify your OTP.";
            } else {
                $message = "No account found with that email.";
            }
        } else {
            $message = "Please enter your email.";
        }
    }

    // Step 2: Send OTP after email is verified
    if (isset($_POST['send_otp'])) {
        if (isset($_SESSION['email'])) {
            $input_email = $_POST['email'];
            $user_name = $_SESSION['name'];
            

            // Generate OTP
            $otp = rand(100000, 999999);

            // Set OTP expiration time (5 minutes from now)
            $otp_expiration = time() + 300; // OTP expires in 5 minutes

            // Send OTP via email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'varunkumar89235@gmail.com';  // Your email
                $mail->Password = 'pvhj ztgt pxyw cmmd'; // Your app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use STARTTLS instead of SSL
                $mail->Port = 587; // Port for TLS
                $mail->setFrom('varunkumar89235@gmail.com', 'iDESIGN');
                $mail->addAddress($input_email); // Recipient email
                $mail->isHTML(true);
                $mail->Subject = 'Your OTP Code';
                $mail->Body    = "Hello <strong>$user_name</strong>,<br><br>Your OTP code is: <strong>$otp</strong><br><br>Thank you for using our service!";
                $mail->send();
                
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_expiration'] = $otp_expiration;
                $otp_sent = true;
                $message = "OTP has been sent to your registered email.";
            } catch (Exception $e) {
                $message = "Error: OTP could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }
    }

    // Step 3: OTP Verification
    if (isset($_POST['verify_otp'])) {
        if (isset($_SESSION['otp']) && isset($_POST['otp'])) {
            $entered_otp = $_POST['otp'];
            
            // Check if OTP has expired
            if (isset($_SESSION['otp_expiration']) && time() > $_SESSION['otp_expiration']) {
                $message = "OTP has expired. Please request a new OTP.";
                unset($_SESSION['otp']);
                unset($_SESSION['otp_expiration']);
                $otp_expired = true;
            } elseif ($entered_otp == $_SESSION['otp']) {
                // OTP is verified
                unset($_SESSION['otp']);
                unset($_SESSION['otp_expiration']);
                $otp_verified = true;
                $message = "OTP verified successfully!";
            } else {
                // Invalid OTP
                $message = "Invalid OTP. Please try again.";
            }
        } else {
            $message = "Please enter the OTP.";
        }
    }

    /// Step 4: Resend OTP
    if (isset($_POST['resend_otp'])) {
        // Resend OTP functionality
        if (isset($_SESSION['email'])) {
            $user_email = $_SESSION['email'];
            $input_name = $_SESSION['name'];

            // Generate new OTP
            $otp = rand(100000, 999999);

            // Set new OTP expiration time (5 minutes from now)
            $otp_expiration = time() + 300; // OTP expires in 5 minutes

            // Send OTP via email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'varunkumar89235@gmail.com';  // Your email
                $mail->Password = 'pvhj ztgt pxyw cmmd'; // Your app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use STARTTLS instead of SSL
                $mail->Port = 587; // Port for TLS
                $mail->setFrom('varunkumar89235@gmail.com', 'iDESIGN');
                $mail->addAddress($user_email); // Recipient email
                $mail->isHTML(true);
                $mail->Subject = 'Your OTP Code';
                $mail->Body    = "Hello <strong>$input_name</strong>,<br><br>Your OTP code is: <strong>$otp</strong><br><br>Thank you for using our service!";
                $mail->send();

                $_SESSION['otp'] = $otp;
                $_SESSION['otp_expiration'] = $otp_expiration;
                $otp_sent = true;
                $message = "A new OTP has been sent to your registered email.";
            } catch (Exception $e) {
                $message = "Error: OTP could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }
    }

}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>iDESIGN - Login</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/interior.png" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Oswald:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <script>
// Check if OTP is set and expired
<?php if (isset($_SESSION['otp_expiration'])): ?>
    // Fixed countdown time of 1 minute (60 seconds)
    var timeLeft = 60; // 1 minute = 60 seconds

    var countdownInterval = setInterval(function() {
        timeLeft--;
        var minutes = Math.floor(timeLeft / 60);
        var seconds = timeLeft % 60;

        // Update the countdown timer next to the Verify OTP button
        document.getElementById('countdownTimer').innerText = '(' + minutes + ':' + (seconds < 10 ? '0' : '') + seconds + ')';

        // If the time expires, stop the countdown and show "Resend OTP" and "Verify OTP" buttons
        if (timeLeft <= 0) {
            clearInterval(countdownInterval);
            document.getElementById('countdownTimer').innerText = ''; // Clear the timer text
            document.getElementById('verifyOtpBtn').disabled = false; // Enable button after OTP expiration
            document.getElementById('resendOtpBtn').style.display = 'block'; // Show resend button
        }
    }, 1000); // Update every second

<?php endif; ?>
</script>


</head>

<body>
    <!-- Navbar Start -->
    <div class="container-fluid position-relative nav-bar p-0">
        <div class="container position-relative" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-secondary navbar-dark py-3 py-lg-0 pl-3 pl-lg-5">
                <a href="" class="navbar-brand">
                    <h1 class="m-0 display-5 text-white"><span class="text-primary">i</span>DESIGN</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
                        <a href="index.php" class="nav-item nav-link">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="service.php" class="nav-item nav-link">Service</a>
                        <a href="project.php" class="nav-item nav-link">Project</a>
                        <a href="contact.php" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Under Nav Start -->
    <div class="container-fluid bg-white py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 text-left mb-3 mb-lg-0">
                    <div class="d-inline-flex text-left">
                        <h1 class="flaticon-office font-weight-normal text-primary m-0 mr-3"></h1>
                        <div class="d-flex flex-column">
                            <h5>Our Office</h5>
                            <p class="m-0">Bareilly,India</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-left text-lg-center mb-3 mb-lg-0">
                    <div class="d-inline-flex text-left">
                        <h1 class="flaticon-email font-weight-normal text-primary m-0 mr-3"></h1>
                        <div class="d-flex flex-column">
                            <h5>Email Us</h5>
                            <p class="m-0">info@idesign.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-left text-lg-right mb-3 mb-lg-0">
                    <div class="d-inline-flex text-left">
                        <h1 class="flaticon-telephone font-weight-normal text-primary m-0 mr-3"></h1>
                        <div class="d-flex flex-column">
                            <h5>Call Us</h5>
                            <p class="m-0">+012 345 6789</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Under Nav End -->

    <!-- Page Header Start -->
    <div class="container-fluid bg-secondary py-5">
        <div class="container py-5">
            <div class="row align-items-center py-4">
                <div class="col-md-6 text-center text-md-left">
                    <h1 class="mb-4 mb-md-0 text-primary text-uppercase">Forgot Password</h1>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="btn btn-outline-primary" href="index.php">Home</a>
                        <i class="fas fa-angle-double-right text-primary mx-2"></i>
                        <a class="btn btn-outline-primary disabled" href="">Forgot Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <div class="container-fluid bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mb-5 my-lg-5 py-5 pl-lg-5">
                    <div class="contact-form">
                        
                        <div id="success"></div>
                        <h2 class="text-primary mb-4">Forgot Password of Your Account</h2>    
                        <!-- Display message -->
                        <?php if (!empty($message)): ?>
                            <div class="alert <?php echo $otp_verified ? 'alert-success' : ($otp_sent ? 'alert-info' : 'alert-danger'); ?>" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Name and Email Form -->
                        <?php if (!$otp_sent && !$otp_verified): ?>
                            <form name="sendOtpForm" id="sendOtpForm" action="forgot_password.php" method="post">
                                <!-- <div class="control-group">
                                    <input type="text" class="form-control p-4" id="name" name="name" placeholder="Your Name" required />
                                </div> -->
                                <div class="control-group mt-3">
                                    <input type="email" class="form-control p-4" id="email" name="email" placeholder="Your Email" required />
                                </div>
                                <div>
                                    <button id="sendOtpBtn" class="btn btn-primary py-3 px-5 mt-4" type="submit" name="send_otp" onclick="disableSendOtpButton()">Send OTP</button>
                                </div>
                            </form>

                        <?php endif; ?>

                        <!-- OTP Verification Form -->
                        <?php if ($otp_sent && !$otp_verified): ?>
                            <form name="verifyOtpForm" id="verifyOtpForm" action="forgot_password.php" method="post" class="mt-4">
                                <div class="control-group">
                                    <input type="text" class="form-control p-4" name="otp" placeholder="Enter OTP" required />
                                </div>

                                <!-- Display countdown timer -->
                                <div id="otpCountdown" class="mt-3">
                                    <button class="btn btn-primary py-3 px-5 mt-3" type="submit" name="verify_otp" id="verifyOtpBtn">Verify OTP</button>
                                    <span id="countdownTimer" class="ml-3"></span> <!-- Timer will be displayed here -->
                                </div>
                            </form>

                            <!-- Resend OTP Button -->
                            <form name="resendOtpForm" id="resendOtpForm" action="forgot_password.php" method="post" class="mt-3" style="display: none;" id="resendOtpBtn">
                                <button class="btn btn-secondary py-3 px-5" type="submit" name="resend_otp">Resend OTP</button>
                            </form>
                        <?php endif; ?>




                        <!-- Success Message -->
                        <?php if ($otp_verified): ?>
                            <div class="alert alert-success mt-4">
                                <strong>OTP Verified!</strong> <a href="reset_password.php">Click here to reset your password.</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="d-flex flex-column justify-content-center bg-primary h-100 p-5">
                        <div class="d-inline-flex border border-secondary p-4 mb-4">
                            <h1 class="flaticon-user font-weight-normal text-secondary m-0 mr-3"></h1>
                            <div class="d-flex flex-column">
                                <h4>Already a Member?</h4>
                                <p class="m-0 text-white">Log in to access your account.</p>
                                <a href="login.php" class="btn btn-secondary text-white mt-3">Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- Footer Start -->
<div class="container-fluid bg-dark text-white py-5 px-sm-3 px-md-5">
        <div class="row pt-5">
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-primary mb-4">Get In Touch</h4>
                <p><i class="fa fa-map-marker-alt mr-2"></i>Bareilly, India</p>
                <p><i class="fa fa-phone-alt mr-2"></i>+012 345 67890</p>
                <p><i class="fa fa-envelope mr-2"></i>info@idesign.com</p>
                <div class="d-flex justify-content-start mt-4">
                    <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://www.facebook.com/profile.php?id=61571096330291&mibextid=ZbWKwL"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 38px; height: 38px;" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 38px; height: 38px;" href="https://www.instagram.com/idesign5123"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-primary mb-4">Quick Links</h4>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Home</a>
                    <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>About Us</a>
                    <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Our Services</a>
                    <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Our Projects</a>
                    <a class="text-white" href="#"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
                </div>
            </div>
        </div>
        <div class="container border-top border-secondary pt-5">
            <p class="m-0 text-center text-white">
                &copy;2024 <a class="text-white font-weight-bold" href="#">iDESIGN</a>. All Rights Reserved. Designed by
                <a class="text-white font-weight-bold" href="#">VFA</a>
            </p>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/isotope/isotope.pkgd.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
