<?php
session_start();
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
    $(".sendEmailButton").click(function(){
        var designType = $(this).data("design-type"); // Get the design type from button data
        var button = $(this); // The clicked button

        // Show a loading indicator or change the button text immediately
        button.text("Sending...").attr("disabled", true);

        $.ajax({
            url: "send_email.php",
            type: "POST",
            data: {
                action: "send_email",
                design_type: designType
            },
            success: function(response) {
                alert(response);  // Show success message
                button.text("Sent").attr("disabled", true);  // Disable the button and change text
            },
            error: function(xhr, status, error) {
                alert("There was an error sending the email.");
                button.text("Try Again").attr("disabled", false);  // Reset the button
            }
        });
    });
});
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
                        <a href="design_input.php" class="nav-item nav-link">Home</a>
                        <a href="about.html" class="nav-item nav-link disabled">About</a>
                        <a href="service.html" class="nav-item nav-link disabled">Service</a>
                        <a href="project.html" class="nav-item nav-link disabled">Project</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle disabled" data-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="blog.html" class="dropdown-item">Blog Grid</a>
                                <a href="single.html" class="dropdown-item">Blog Detail</a>
                            </div>
                        </div>
                        <a href="contact.html" class="nav-item nav-link disabled">Contact</a>

                        <!-- Profile with Logout Option -->
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-user-circle text-white mr-2"></i>Profile
                            </a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="#" class="dropdown-item">View Profile</a>
                                <a href="logout.php" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Under Nav Start -->
    <div class="container-fluid bg-white py-3" style="margin-top: 80px; z-index: 1; position: relative;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 text-left mb-3 mb-lg-0">
                    <div class="d-inline-flex text-left">
                        <h1 class="flaticon-office font-weight-normal text-primary m-0 mr-3"></h1>
                        <div class="d-flex flex-column">
                            <h5>Our Office</h5>
                            <p class="m-0">Bareilly, India</p>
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
                    <h1 class="mb-4 mb-md-0 text-primary text-uppercase">Kitchen Interior Designs</h1>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="btn btn-outline-primary" href="design_input.php">Home</a>
                        <i class="fas fa-angle-double-right text-primary mx-2"></i>
                        <a class="btn btn-outline-primary disabled" href="">Kitchen Interior Designs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Start -->

    <!-- Kitchen Designs Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <h1 class="mb-4 section-title">Explore Our Kitchen Interior Designs</h1>
            <p>Our Kitchen Interior Designs are focused on functionality, aesthetics, and comfort. We offer a wide range of designs to help you create the perfect cooking space, whether it's sleek and modern or classic and rustic.</p>
            <div class="row">
                <!-- Kitchen Design 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex flex-column text-center bg-light p-4">
                        <img src="img/kitchen1.jpg" alt="Kitchen Design 1" class="img-fluid mb-3">
                        <h5>Modern Modular Kitchen</h5>
                        <p class="m-0">A stylish and functional kitchen with modern appliances, ample storage, and a sleek design.</p>
                        <!-- Button to trigger sending the email with the design type -->
                        <button class="btn btn-primary sendEmailButton" data-design-type="Modern Modular Kitchen">Send Email</button>
                    </div>
                </div>
                <!-- Kitchen Design 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex flex-column text-center bg-light p-4">
                        <img src="img/kitchen2.jpg" alt="Kitchen Design 2" class="img-fluid mb-3">
                        <h5>Luxury Kitchen Suite</h5>
                        <p class="m-0">An elegant kitchen with top-of-the-line materials, offering both luxury and functionality.</p>
                        <!-- Button to trigger sending the email with the design type -->
                        <button class="btn btn-primary sendEmailButton" data-design-type="Luxury Kitchen Suite">Send Email</button>
                    </div>
                </div>
                <!-- Kitchen Design 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex flex-column text-center bg-light p-4">
                        <img src="img/kitchen3.jpg" alt="Kitchen Design 3" class="img-fluid mb-3">
                        <h5>Cozy Cottage Kitchen</h5>
                        <p class="m-0">A charming kitchen with a cozy, cottage-like feel, featuring rustic elements and a warm ambiance.</p>
                        <<!-- Button to trigger sending the email with the design type -->
                        <button class="btn btn-primary sendEmailButton" data-design-type="Cozy Cottage Kitchen">Send Email</button>
                    </div>
                </div>
                <!-- Kitchen Design 4 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex flex-column text-center bg-light p-4">
                        <img src="img/kitchen4.jpg" alt="Kitchen Design 4" class="img-fluid mb-3">
                        <h5>Contemporary Open Kitchen</h5>
                        <p class="m-0">A contemporary kitchen with open spaces and a modern layout, perfect for cooking and entertaining.</p>
                        <!-- Button to trigger sending the email with the design type -->
                        <button class="btn btn-primary sendEmailButton" data-design-type="Contemporary Open Kitchen">Send Email</button>
                    </div>
                </div>
                <!-- Kitchen Design 5 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex flex-column text-center bg-light p-4">
                        <img src="img/kitchen5.jpg" alt="Kitchen Design 5" class="img-fluid mb-3">
                        <h5>Rustic Farmhouse Kitchen</h5>
                        <p class="m-0">A farmhouse-inspired kitchen with wooden accents, open shelving, and vintage charm.</p>
                        <!-- Button to trigger sending the email with the design type -->
                        <button class="btn btn-primary sendEmailButton" data-design-type="Rustic Farmhouse Kitchen">Send Email</button>
                    </div>
                </div>
                <!-- Kitchen Design 6 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex flex-column text-center bg-light p-4">
                        <img src="img/kitchen6.jpg" alt="Kitchen Design 6" class="img-fluid mb-3">
                        <h5>Industrial Style Kitchen</h5>
                        <p class="m-0">A bold, industrial-style kitchen featuring exposed brick, metal finishes, and modern lighting.</p>
                        <!-- Button to trigger sending the email with the design type -->
                        <button class="btn btn-primary sendEmailButton" data-design-type="Industrial Style Kitchen">Send Email</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Kitchen Designs End -->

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
    
    <!-- Chatbot Trigger Button (Left) -->
    <button type="button" class="btn btn-primary chatbot-btn position-fixed" style="bottom: 30px; left: 30px; z-index: 999;" onclick="window.location.href='design_input.php';">
        <i class="fas fa-wallet"></i> Get Estimated Cost
    </button>

    <!-- Back to Top (Right) -->
    <a href="#" class="btn btn-lg btn-primary back-to-top position-fixed" style="bottom: 30px; right: 30px; z-index: 999;">
        <i class="fa fa-angle-double-up"></i>
    </a>

    <!-- CSS for Blinking/Pulsating Effect -->
    <style>
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
            }
        }

        .chatbot-btn {
            animation: pulse 2s infinite;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
        }

        .back-to-top {
            font-size: 30px;
        }
    </style>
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
