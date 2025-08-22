<?php
// Include PHPMailer library
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Validate form data
    if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid form inputs. Please ensure all fields are filled correctly.";
        exit;
    }

    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'varunkumar89235@gmail.com'; // Replace with your SMTP username
        $mail->Password = 'pvhj ztgt pxyw cmmd'; // Replace with your SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587; // Common SMTP port

        // Email settings
        $mail->setFrom('varunkumar89235@gmail.com', 'iDesign'); // Replace with your "From" email and name
        $mail->addAddress($email, $name); // Recipient's email and name
        $mail->Subject = 'Newsletter Subscription';
        $mail->isHTML(true); // Email format
        $mail->Body = "<h1>Thank You for Subscribing!</h1><p>Hello $name,</p><p>We're excited to have you on board for our newsletter. Stay tuned for updates!</p>";
        $mail->AltBody = "Thank you for subscribing! We're excited to have you on board for our newsletter. Stay tuned for updates!";

        // Send email
        $mail->send();

        echo "Newsletter email has been sent successfully!";
    } catch (Exception $e) {
        echo "Error sending email: " . $mail->ErrorInfo;
    }
} else {
    echo "Invalid request method.";
}
?>
