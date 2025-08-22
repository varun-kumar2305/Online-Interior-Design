<?php
session_start();
$email = $_SESSION['email']; // Retrieve email from session

if (!$email) {
    header('Location: login.php'); // Redirect to login page if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>iDESIGN</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/interior.png" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Oswald:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Flaticon Font -->
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>
        /* Custom Styles */
        .design-btn {
            display: none;
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        .design-container {
            position: relative;
        }
    </style>
    <script>
// Function to show the clicked image in the modal and display the button
function showImage(imageSrc, designName) {
    // Update modal image
    document.getElementById('modalImage').src = imageSrc;

    // Update modal description
    document.getElementById('modalDescription').innerText = designName;

    // Show the select design button
    document.getElementById('selectDesignBtn').style.display = 'block';

    // Display the modal
    document.getElementById('modal').style.display = 'block';
}

// Function to send email when the "Select This Design" button is clicked
function sendEmail() {
    var userEmail = '<?php echo $email; ?>';  // Get the email from PHP session
    var designName = document.getElementById('modalDescription').innerText;
    var imageUrl = document.getElementById('modalImage').src;

    // Prepare data to send through AJAX
    var emailData = {
        email: userEmail,
        design_name: designName,
        image_url: imageUrl
    };

    // Create an AJAX request to send data to the server (PHP)
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'send_email.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    // Handle response from the PHP backend
    xhr.onload = function() {
        if (xhr.status === 200) {
            alert('Email sent successfully!');
            document.getElementById('modal').style.display = 'none'; // Close the modal
        } else {
            alert('Failed to send email.');
        }
    };

    // Send the AJAX request with the design details
    xhr.send('email=' + encodeURIComponent(emailData.email) +
        '&design_name=' + encodeURIComponent(emailData.design_name) +
        '&image_url=' + encodeURIComponent(emailData.image_url));
}
</script>


</head>
<body>
    <!-- Rest of your content (Navbar, Header, etc.) -->

    <!-- Bathroom Designs Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-4 section-title">Explore Our Bathroom Interior Designs</h1>
        <p>Our Bathroom Interior Designs focus on elegance, comfort, and efficiency. We offer a wide selection of designs, from modern minimalism to classic luxury, to suit any preference and space.</p>
        <div class="row">
            <!-- Bathroom Design 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="d-flex flex-column text-center bg-light p-4">
                    <img src="img/bathroom1.jpg" alt="Bathroom Design 1" class="img-fluid mb-3" data-toggle="modal" data-target="#imageModal" onclick="showImage('img/bathroom1.jpg', 'Modern Minimalist Bathroom')">
                    <h5>Modern Minimalist Bathroom</h5>
                    <p class="m-0">A sleek and modern bathroom with minimalist fixtures, spacious design, and natural lighting.</p>
                </div>
            </div>
            <!-- Repeat the above block for other designs -->
        </div>
    </div>
</div>
<!-- Bathroom Designs End -->

<!-- Modal for Image View -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Bathroom Design</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="Bathroom Design" class="img-fluid d-block mx-auto mb-3" style="max-height: 80vh;">
                <p id="modalDescription" class="mt-3 text-center"></p>
                <!-- Select Design Button -->
                <button id="selectDesignBtn" class="btn btn-primary btn-block mt-3" onclick="sendEmail()" style="display: none;">Select This Design</button>
            </div>
        </div>
    </div>
</div>

    <!-- Footer Start -->
    <!-- Footer Content -->

    <!-- Chatbot Trigger Button -->
    <button type="button" class="btn btn-primary chatbot-btn position-fixed" style="bottom: 30px; left: 30px; z-index: 999;" onclick="window.location.href='design_input.php';">
        <i class="fas fa-wallet"></i> Get Estimated Cost
    </button>

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary back-to-top position-fixed" style="bottom: 30px; right: 30px; z-index: 999;">
        <i class="fa fa-angle-double-up"></i>
    </a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

    <script>
        // Show the "Select Design" button when an image is clicked
        function showSelectButton(designTitle, description) {
            const button = document.getElementById(`btn-${designTitle.replace(/\s+/g, '').toLowerCase()}`);
            button.style.display = 'block'; // Show the button
        }

        // Trigger the email function when the "Select Design" button is clicked
        function selectDesign(designTitle, description) {
            const userEmail = prompt("Please enter your email to receive the design details:");
            if (userEmail) {
                sendEmail(userEmail, designTitle, description);
            }
        }

        // Send email function (This is just a mockup; replace with a backend service like PHP to send the email)
        function sendEmail(userEmail, designTitle, description) {
            // Mock sending email logic
            alert(`Design details have been sent to: ${userEmail}\n\nTitle: ${designTitle}\nDescription: ${description}`);

            // You can integrate an actual email sending service like PHP, Node.js, etc. here.
            // Here's an example PHP code to send an email:
            /*
            $.ajax({
                url: 'send_email.php', 
                method: 'POST',
                data: {
                    email: userEmail,
                    title: designTitle,
                    description: description
                },
                success: function(response) {
                    alert("Email sent successfully!");
                },
                error: function(error) {
                    alert("Failed to send email!");
                }
            });
            */
        }
    </script>

</body>

</html>
