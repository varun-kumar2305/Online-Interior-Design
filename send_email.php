<?php
// Start the session
session_start();

// Database configuration
$host = "localhost"; // Replace with your database host
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "interior_design"; // Replace with your database name

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Require the autoloader (if you're using Composer)
require 'vendor/autoload.php';

// Include PHPMailer files if you're not using Composer autoload
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// Check if the session has the user's email
if (isset($_SESSION['user_email'])) {
    $userEmail = $_SESSION['user_email'];  // The recipient email from the session

    // Create a MySQLi connection to the database
    $conn = new mysqli($host, $username, $password, $dbname);

    // Check if the connection is successful
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query the database to get the user's name based on the email
    $sql = "SELECT name FROM user_profile WHERE email = '$userEmail'"; // Use $userEmail to query the name
    $result = $conn->query($sql);

    // Check if the query was successful
    if ($result->num_rows > 0) {
        // Fetch the user's name
        $row = $result->fetch_assoc();
        $recipientName = $row['name'];  // The recipient's name from the database
    } else {
        echo "User not found in the database.";
        exit;
    }

    // Close the database connection
    $conn->close();

    // Check if the AJAX request is sent and 'action' is 'send_email'
    if (isset($_POST['action']) && $_POST['action'] == 'send_email') {
        // Get the design type from the AJAX request
        if (isset($_POST['design_type'])) {
            $designType = $_POST['design_type'];
        } else {
            echo "Design type is missing.";
            exit;
        }

        // Create an instance of PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // SMTP server (Gmail in this case)
            $mail->SMTPAuth = true;
            $mail->Username = 'varunkumar89235@gmail.com'; // Your email address
            $mail->Password = 'pvhj ztgt pxyw cmmd';  // App-specific password or your email password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587; // The SMTP port

            // Recipients
            $mail->setFrom('varunkumar89235@gmail.com', 'iDesign'); // Sender email and name
            $mail->addAddress($userEmail, $recipientName); // Use the recipient's email and name from the session and database

            // Content
            $mail->isHTML(true);
            $mail->Subject = $designType . ' Inquiry'; // Set dynamic subject based on design type
            $mail->Body    = 'Hello ' . $recipientName . ',<br><br>Thank you for choosing ' . $designType . ' design. We will connect with you shortly.'; // Set dynamic body based on design type

            // Send the email
            $mail->send();
            echo 'Message has been sent successfully.';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "Invalid request.";
    }
} else {
    echo 'User email not found. Please log in first.';
}
?>
