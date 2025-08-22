<?php
// Inside the OTP verification section
if (isset($_POST['verify_otp'])) {
    if (isset($_SESSION['otp']) && isset($_POST['otp']) && $_POST['otp'] == $_SESSION['otp']) {
        // OTP is verified
        unset($_SESSION['otp']); // Clear OTP after successful verification
        $otp_verified = true;
        $message = "OTP verified successfully!";

        // Store the email in session for the password reset page
        $_SESSION['email'] = $_SESSION['email']; // Email is already stored in session

        // Redirect to the reset password page
        header("Location: reset_password.php");
        exit();
    } else {
        $message = "Invalid OTP. Please try again.";
    }
}
?>
