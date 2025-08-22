+<?php
// Include database configuration and PHPMailer
require 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Validate the input
    if (empty($name) || empty($email) || empty($message)) {
        echo "Name, Email, and Message are required fields.";
    } else {
        // Insert form data into the database
        $sql = "INSERT INTO comments (name, email, website, message) VALUES ('$name', '$email', '$website', '$message')";
        
        if ($conn->query($sql) === TRUE) {
            // Send confirmation email to the user via PHPMailer and SMTP

            $mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to Gmail
                $mail->SMTPAuth = true;
                $mail->Username = 'varunkumar89235@gmail.com'; // Your Gmail email address
                $mail->Password = 'pvhj ztgt pxyw cmmd'; // Your app-specific Gmail password (if 2FA is enabled)
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                //Recipients
                $mail->setFrom('varunkumar89235@gmail.com', 'iDesign');
                $mail->addAddress($email, $name); // Send confirmation email to user

                // Content
                $mail->isHTML(false);
                $mail->Subject = 'Thank You for Your Comment!';
                $mail->Body = "Dear $name,\n\nThank you for your comment on our website. We have received your message and will get back to you shortly.\n\nMessage:\n$message\n\nBest regards,\nYour Website Team";

                // Send the email
                $mail->send();
                echo "Thank you for your comment. We have sent a confirmation email to your inbox.";

            } catch (Exception $e) {
                echo "Error sending email: " . $mail->ErrorInfo;
            }

            // // Optional: Send an email to the website admin
            // $adminMail = new PHPMailer(true);
            // try {
            //     $adminMail->isSMTP();
            //     $adminMail->Host = 'smtp.gmail.com'; // Set the SMTP server to Gmail
            //     $adminMail->SMTPAuth = true;
            //     $adminMail->Username = 'your-email@gmail.com'; // Your Gmail email address
            //     $adminMail->Password = 'your-app-password'; // Your app-specific Gmail password (if 2FA is enabled)
            //     $adminMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            //     $adminMail->Port = 587;

            //     // Admin email settings
            //     $adminMail->setFrom('your-email@gmail.com', 'Your Website Name');
            //     $adminMail->addAddress('admin-email@example.com', 'Admin'); // Send notification to the admin email

            //     // Content
            //     $adminMail->isHTML(false);
            //     $adminMail->Subject = 'New Comment Received';
            //     $adminMail->Body = "You have received a new comment on your website:\n\nName: $name\nEmail: $email\nWebsite: $website\nMessage:\n$message";

            //     // Send the admin email
            //     $adminMail->send();

            // } catch (Exception $e) {
            //     echo "Error sending admin notification email: " . $adminMail->ErrorInfo;
            // }

        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Close the database connection
$conn->close();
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
</head>

<body>
    <!-- Topbar Start -->
    <!-- <div class="container-fluid bg-dark py-3">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-left mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-white pr-3" href="">FAQs</a>
                        <span class="text-white">|</span>
                        <a class="text-white px-3" href="">Help</a>
                        <span class="text-white">|</span>
                        <a class="text-white pl-3" href="">Support</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-white px-3" href="">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-white pl-3" href="">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid position-relative nav-bar p-0">
        <div class="container position-relative" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-secondary navbar-dark py-3 py-lg-0 pl-3 pl-lg-5">
                <a href="index.php" class="navbar-brand">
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
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle active" data-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="blog.php" class="dropdown-item">Blog Grid</a>
                                <a href="single.php" class="dropdown-item">Blog Detail</a>
                            </div>
                        </div>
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
                    <h1 class="mb-4 mb-md-0 text-primary text-uppercase">Blog Detail</h1>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="btn btn-outline-primary" href="index.php">Home</a>
                        <i class="fas fa-angle-double-right text-primary mx-2"></i>
                        <a class="btn btn-outline-primary disabled" href="">Blog Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Start -->


    <!-- Detail Start -->
    <div class="container py-5">
        <div class="row pt-5">
            <div class="col-lg-8">
                <div class="d-flex flex-column text-left mb-4">
                    <h6 class="text-primary font-weight-normal text-uppercase mb-3">Blog Detail Page</h6>
                    <h1 class="mb-4 section-title">IMPROVE YOUR LIVING SPACE</h1>
                    <div class="d-index-flex mb-2">
                        <span class="mr-3"><i class="fa fa-user text-primary"></i> Interior design team</span>
                        <span class="mr-3"><i class="fa fa-folder text-primary"></i> Home decor</span>
                        <span class="mr-3"><i class="fa fa-comments text-primary"></i> 75</span>
                    </div>
                </div>

                <div class="mb-5">
                    <img class="img-fluid w-100 mb-4" src="img/carousel-1.jpg" alt="Image">
                    <p>Browse our blog for articles on a wide range of home interior design topics. We cover every aspect of home interiors, whether you live in a small or large home.</p>
                    <p>iDESIGN covers the entire spectrum of interior design ideas for Indian homes.We cover everything you need to know about interior design styles, colour combinations, layouts, space-saving innovations,accessories, and decor ideas for your Indian home. Our blog will inspire you take the plunge and begin your home interior design project with us without a hitch! Read on to learn more.</p>
                    <h2 class="mb-4">Living Room Luxe: Where Comfort Meets Elegance</h2>
                    <img class="img-fluid w-50 float-left mr-4 mb-3" src="img/Livingroom.jpg" alt="Image">
                    <p>Step into a living room that redefines luxury—where every detail is crafted to balance unmatched comfort with sophisticated elegance. Soft, plush seating invites relaxation, 
                        while rich textures and high-end finishes create a sense of refined opulence. A harmonious color palette, enhanced by elegant lighting fixtures, sets the mood for both cozy 
                        evenings and lively gatherings. Thoughtfully curated accents, from statement artwork to sleek furnishings, complete the look, making this space a perfect blend of style and serenity. 
                        Welcome to a living room that feels as exquisite as it looks.</p>
                    <h3 class="mb-4">Timeless Comfort, Endless Style: Your Perfect Living Room</h3>
                    <img class="img-fluid w-50 float-right ml-4 mb-3" src="img/Livingroom2.jpg" alt="Image">
                    <p>A living room should be a harmonious blend of comfort and sophistication, offering a space to relax, entertain, and create lasting memories. 
                        Picture a room with plush seating, layered with soft textures and accent cushions for ultimate coziness. Elegant lighting fixtures cast a warm glow, 
                        complementing a neutral color palette enhanced with bold, stylish accents. Thoughtfully chosen decor, like curated art pieces and greenery, adds personality, 
                        while a functional layout ensures easy flow and conversation. This is more than a living room—it's a reflection of timeless style and modern living.
                 </p>
                </div>

                <div class="mb-5 mx-n3">
                    <h3 class="mb-4 ml-3 section-title">Related Post</h3>
                    <div class="owl-carousel service-carousel position-relative">
                        <div class="card border-0 mx-3">
                            <img class="card-img-top" src="img/Bathroom.jpg" alt="">
                            <div class="card-body bg-light p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <a class="btn btn-primary" href=""><i class="fa fa-link"></i></a>
                                    <h5 class="m-0 ml-3 text-truncate">Bathroom Design With Storage Space </h5>
                                </div>
                                <p>A modern bathroom with well-lit interiors. There is ample storage space for accessories and essentials. The minimal lighting with warm white colour blends with the room's theme.
                                  The colour palette of the room reflects light and makes it appear spacious.
                                  The shower area is separated by a glass partition. This beautiful space refines elegance and class.</p>
                                <div class="d-flex">
                                    <small class="mr-3"><i class="fa fa-user text-primary"></i> Olivia Davis</small>
                                    <small class="mr-3"><i class="fa fa-folder text-primary"></i> Bathroom Design</small>
                                    <small class="mr-3"><i class="fa fa-comments text-primary"></i> 45</small>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 mx-3">
                            <img class="card-img-top" src="img/exterior.jpg" alt="">
                            <div class="card-body bg-light p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <a class="btn btn-primary" href=""><i class="fa fa-link"></i></a>
                                    <h5 class="m-0 ml-3 text-truncate">Exterior Design of House</h5>
                                </div>
                                <p>Design blogs are filled with countless ideas for interiors. What about ideas for your exterior?
                                  How are you planning to envelop your home? A beautiful balcony heightens your enjoyment of the outdoors. Large, open-framed windows make
                                  the most of rural setting, while glass railings allow a comfy seat in an outdoor pod. House has a modern-looking facade.</p>
                                <div class="d-flex">
                                    <small class="mr-3"><i class="fa fa-user text-primary"></i>Chris Johnson</small>
                                    <small class="mr-3"><i class="fa fa-folder text-primary"></i>Exterior Design</small>
                                    <small class="mr-3"><i class="fa fa-comments text-primary"></i> 65</small>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 mx-3">
                            <img class="card-img-top" src="img/studyroom.jpg" alt="">
                            <div class="card-body bg-light p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <a class="btn btn-primary" href=""><i class="fa fa-link"></i></a>
                                    <h5 class="m-0 ml-3 text-truncate">Use Inspirational Posters For Study Room Wall Design</h5>
                                </div>
                                <p>Study room wall decoration is a task that involves creativity in enhancing the aesthetics of the room.
                                Believe it or not, inspirational images or quotes have a deep impact on your mind when you are trying to concentrate or trying to achieve something with a goal in mind.
                                 It works as a motivation as well as a perfect and effortless decor for the walls of your study room.</p>
                                <div class="d-flex">
                                    <small class="mr-3"><i class="fa fa-user text-primary"></i> Xavier Jones</small>
                                    <small class="mr-3"><i class="fa fa-folder text-primary"></i> Study Design</small>
                                    <small class="mr-3"><i class="fa fa-comments text-primary"></i> 35</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <h3 class="mb-4 section-title">Comments</h3>
                    <div class="media mb-4">
                        <img src="img/person1.jpg" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                        <div class="media-body">
                            <h6>Emily Lopez <small><i>01 Jan 2022 at 12:00pm</i></small></h6>
                            <p>This blog's exterior and interior of the house appeal to me! Do you have any further exterior photos? We're trying to figure out how we want to design our future home, and I like a lot of the details I see from this perspective. Please notify me. Thank you very much!!!  </p>
                            <button class="btn btn-sm btn-light">Reply</button>
                        </div>
                    </div>
                    <div class="media mb-4">
                        <img src="img/person2.jpg" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                        <div class="media-body">
                            <h6>Karolina Miller <small><i>12 Feb 2022 at 8:00am</i></small></h6>
                            <p>Hello, my name is Karolina Miller, and I'm an interior designer as well as an artist. I'm always admiring fantastic work and looking for ideas for modern interior design. All of the designs are amazing and thank you for sharing.</p>
                            <button class="btn btn-sm btn-light">Reply</button>
                            <div class="media mt-4">
                                <img src="img/user.jpg" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                                <div class="media-body">
                                    <h6>Liam Brown <small><i>4 Mar 2022 at 6:00pm</i></small></h6>
                                    <p>The blog has a lot of useful information. It offers us with a wide range of interior design styles that can alter the appearnce of a house.</p>
                                    <button class="btn btn-sm btn-light">Reply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-light p-5">
                    <h3 class="mb-4 section-title">Leave a comment</h3>
                    <form name="sentMessage" id="contactForm" action="single.php" method="post">
    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="form-group">
        <label for="website">Website</label>
        <input type="url" class="form-control" id="website" name="website">
    </div>
    <div class="form-group">
        <label for="message">Message *</label>
        <textarea id="message" name="message" cols="30" rows="5" class="form-control" required></textarea>
    </div>
    <div class="form-group mb-0">
        <input type="submit" value="Leave Comment" class="btn btn-primary px-3">
    </div>
</form>

                </div>
            </div>

            <div class="col-lg-4 mt-5 mt-lg-0">
                <div class="d-flex flex-column text-center bg-secondary mb-5 py-5 px-4">
                    <img src="img/william.jpg" class="img-fluid mx-auto mb-3" style="width: 120px;">
                    <h3 class="text-primary mb-3">William Rodriguez</h3>
                    <p class="text-white m-0">Visionaries, innovators and leaders are just some of the many roles, William and his team straddle with ease.
                      Together, they form iDESIGN's pillars of strength, a rock-solid foundation that has held strong for over a decade.</p>
                </div>
                <div class="mb-5">
                    <form action="">
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" placeholder="Keyword">
                            <div class="input-group-append">
                                <span class="input-group-text bg-transparent text-primary"><i
                                        class="fa fa-search"></i></span>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="mb-5">
                    <h3 class="mb-4 section-title">Categories</h3>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Home Interior Design
                            <span class="badge badge-primary badge-pill">150</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Modular Kitchen Interior Ideas
                            <span class="badge badge-primary badge-pill">131</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Living Room Design
                            <span class="badge badge-primary badge-pill">78</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                             Kids Bedroom Design
                            <span class="badge badge-primary badge-pill">56</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Study Room Design
                            <span class="badge badge-primary badge-pill">98</span>
                        </li>
                    </ul>
                </div>
                <div class="mb-5">
                    <img src="img/dinningroom.jpg" alt="" class="img-fluid">
                </div>
                <div class="mb-5">
                    <h3 class="mb-4 section-title">Recent Post</h3>
                    <div class="d-flex align-items-center border-bottom mb-3 pb-3">
                        <img class="img-fluid" src="img/nature.jpg" style="width: 130px; height: 80px;" alt="">
                        <div class="d-flex flex-column pl-3">
                            <a class="text-dark mb-2" href=""> <span style="font-size:15px;"> Nurture your love for nature by decorating your home with these biophilic interior design</span></a>
                            <div class="d-flex">
                                <small class="mr-3"><i class="fa fa-user text-primary"></i> Sophia Lee</small>
                                <small class="mr-3"><i class="fa fa-folder text-primary"></i> Home Interior Design</small>
                                <small class="mr-3"><i class="fa fa-comments text-primary"></i> 48</small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center border-bottom mb-3 pb-3">
                        <img class="img-fluid" src="img/office.jpg" style="width: 130px; height: 80px;" alt="">
                        <div class="d-flex flex-column pl-3">
                            <a class="text-dark mb-2" href=""> <span style="font-size:15px;">Easy Home Office Organization Tips You Didn’t Know About</span></a>
                            <div class="d-flex">
                                <small class="mr-3"><i class="fa fa-user text-primary"></i> Ryan Anderson</small>
                                <small class="mr-3"><i class="fa fa-folder text-primary"></i> Home Interior Design</small>
                                <small class="mr-3"><i class="fa fa-comments text-primary"></i> 55</small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center border-bottom mb-3 pb-3">
                        <img class="img-fluid" src="img/wardrobe.jpg" style="width: 130px; height: 80px;" alt="">
                        <div class="d-flex flex-column pl-3">
                            <a class="text-dark mb-2" href=""> <span style="font-size:15px;">A Wardrobe Designed With An In-built TV Unit </span></a>
                            <div class="d-flex">
                                <small class="mr-3"><i class="fa fa-user text-primary"></i> Joe Thompson</small>
                                <small class="mr-3"><i class="fa fa-folder text-primary"></i> Wardrobe Designs</small>
                                <small class="mr-3"><i class="fa fa-comments text-primary"></i> 18</small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center border-bottom mb-3 pb-3">
                        <img class="img-fluid" src="img/space.jpg" style="width: 130px; height: 80px;" alt="">
                        <div class="d-flex flex-column pl-3">
                            <a class="text-dark mb-2" href=""> <span style="font-size:15px;">A Space Saving Bar Unit Designed Under Staircase</span></a>
                            <div class="d-flex">
                                <small class="mr-3"><i class="fa fa-user text-primary"></i> Mia Hernandez</small>
                                <small class="mr-3"><i class="fa fa-folder text-primary"></i> Space Saving Unit</small>
                                <small class="mr-3"><i class="fa fa-comments text-primary"></i> 47</small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center border-bottom mb-3 pb-3">
                        <img class="img-fluid" src="img/home-office.jpg" style="width: 130px; height: 80px;" alt="">
                        <div class="d-flex flex-column pl-3">
                          <a class="text-dark mb-2" href=""> <span style="font-size:15px;">A Minimalist Home Office Tucked Into A Corner Of Your Bedroom</span></a>
                            <div class="d-flex">
                                <small class="mr-3"><i class="fa fa-user text-primary"></i> Amelia Scott</small>
                                <small class="mr-3"><i class="fa fa-folder text-primary"></i> Home Office</small>
                                <small class="mr-3"><i class="fa fa-comments text-primary"></i> 35</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-5">
                    <img src="img/apartment-balcony.jpg" alt="" class="img-fluid">
                </div>
                <div class="mb-5">
                    <h3 class="mb-4 section-title">Tag Cloud</h3>
                    <div class="d-flex flex-wrap m-n1">
                        <a href="" class="btn btn-outline-primary m-1">Home Interior Designing</a>
                        <a href="" class="btn btn-outline-primary m-1">Modular kitchen</a>
                        <a href="" class="btn btn-outline-primary m-1">Living Room Interior</a>
                        <a href="" class="btn btn-outline-primary m-1">Bathroom Designs</a>
                        <a href="" class="btn btn-outline-primary m-1">Home Office Design</a>
                        <a href="" class="btn btn-outline-primary m-1">Balcony Designs</a>
                    </div>
                </div>
                <div class="mb-5">
                    <img src="img/winter-decor.jpg" alt="" class="img-fluid">
                </div>
                <div>
                    <h3 class="mb-4 section-title">Turn Your Home Into A Warm And Cosy Haven With Winter Decor</h3>
                    We Indians have to bear the scorching heat for most of the year. Winter solstice comes as a breath of fresh air and lends a comforting vibe to our lives.
                    Here, we have got you some beautiful winter decor ideas to bring in a cosy quotient to every corner of your home and transform it into a winter haven.
                </div>
            </div>
        </div>
    </div>
    <!-- Detail End -->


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
                    <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 38px; height: 38px;" href=" https://www.instagram.com/idesign5123 "><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-primary mb-4">Quick Links</h4>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white mb-2" href="index.php"><i class="fa fa-angle-right mr-2"></i>Home</a>
                    <a class="text-white mb-2" href="about.php"><i class="fa fa-angle-right mr-2"></i>About Us</a>
                    <a class="text-white mb-2" href="service.php"><i class="fa fa-angle-right mr-2"></i>Our Services</a>
                    <a class="text-white mb-2" href="project.php"><i class="fa fa-angle-right mr-2"></i>Our Projects</a>
                    <a class="text-white" href="contact.php"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-primary mb-4">Popular Links</h4>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white mb-2" href="blog.php"><i class="fa fa-angle-right mr-2"></i>Blog</a>
                    <a class="text-white mb-2" href="testimonials.php"><i class="fa fa-angle-right mr-2"></i>Client Testimonials</a>
                    <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Design Inspiration</a>
                    <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shop</a>
                    <a class="text-white" href="#"><i class="fa fa-angle-right mr-2"></i>Terms & Conditions</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-primary mb-4">Newsletter</h4>
                <form action="send.php" method="post">
                    <div class="form-group">
                        <input type="text" name ="name" class="form-control border-0" placeholder="Your Name" required="required" />
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control border-0" placeholder="Your Email" required="required" />
                    </div>
                    <div>
                        <button class="btn btn-lg btn-primary btn-block border-0" type="submit">Submit Now</button>
                    </div>
                </form>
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

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
