<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true;

// Initialize variables
$roomDimensions = "";
$roomType = "";
$numWalls = "";
$numWindows = "";
$budget = "";
$result = null; // To store calculation results

// Process form data here
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $roomDimensions = $_POST['room_dimensions'];
    $roomType = $_POST['room_type'];
    $numWalls = $_POST['num_walls'];
    $numWindows = $_POST['num_windows'];
    $budget = $_POST['num_budget'];

    // Calculate results (simple example: area calculation)
    $dimensions = explode('x', $roomDimensions); // Assuming user inputs "Length x Width"
    if (count($dimensions) == 2) {
        $length = trim($dimensions[0]);
        $width = trim($dimensions[1]);
        $area = $length * $width; // Calculate the area of the room

        // Example: calculating a cost based on room type (updated formulas)
        $cost = 0;
        $laborCost = 0;
        $lightingCost = 0;
        $time = 0;

        if ($roomType == 'bedroom') {
            $cost = $area * 100;
            $laborCost = $area * 30;
            $lightingCost = $area * 20;
            $time = 5; // Estimated time in hours
        } elseif ($roomType == 'bathroom') {
            $cost = $area * 120;
            $laborCost = $area * 40;
            $lightingCost = $area * 25;
            $time = 6;
        } elseif ($roomType == 'kitchen') {
            $cost = $area * 90;
            $laborCost = $area * 20;
            $lightingCost = $area * 15;
            $time = 4;
        } elseif ($roomType == 'living') {
            $cost = $area * 150;
            $laborCost = $area * 50;
            $lightingCost = $area * 30;
            $time = 7;
        }

        // Store calculation results
        $result = [
            'area' => $area,
            'cost' => $cost,
            'laborCost' => $laborCost,
            'lightingCost' => $lightingCost,
            'time' => $time
        ];
    } else {
        // Handle invalid room dimensions
        $error = "Invalid room dimensions. Please enter in 'Length x Width' format.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>iDESIGN - Design Input</title>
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

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

    <script>
        function handleSubmit(event) {
    event.preventDefault(); // Prevent the form from submitting and refreshing the page

    // Get form data
    var roomDimensions = $('#roomDimensions').val();
    var roomType = $('#roomType').val();
    var numWalls = $('#numWalls').val();
    var numWindows = $('#numWindows').val();
    var budget = $('#numBudget').val();

    // Validate room dimensions (assuming format "Length x Width")
    var dimensions = roomDimensions.split('x');
    if (dimensions.length === 2) {
        var length = parseFloat(dimensions[0].trim());
        var width = parseFloat(dimensions[1].trim());

        // Area calculation
        var area = length * width;

        // Cost calculation based on room type (updated formulas)
        var cost = 0;
        var laborCost = 0;
        var lightingCost = 0;
        var time = 0;

        if (roomType === 'bedroom') {
            cost = area * 100;
            laborCost = area * 30;
            lightingCost = area * 20;
            time = 5; // Estimated time in hours
        } else if (roomType === 'bathroom') {
            cost = area * 120;
            laborCost = area * 40;
            lightingCost = area * 25;
            time = 6;
        } else if (roomType === 'kitchen') {
            cost = area * 90;
            laborCost = area * 20;
            lightingCost = area * 15;
            time = 4;
        } else if (roomType === 'living') {
            cost = area * 150;
            laborCost = area * 50;
            lightingCost = area * 30;
            time = 7;
        }

        // Convert time from hours to days
        var timeInDays = time;  // Time in hours
        var timeInMonths = timeInDays / 30;  // Convert to months
        var timeInYears = timeInDays / 365;  // Convert to years

        var displayTime;

        // Choose the appropriate unit (days, months, or years)
        if (timeInDays < 30) {
            displayTime = timeInDays + ' day' + (timeInDays > 1 ? 's' : '');
        } else if (timeInDays >= 30 && timeInDays < 365) {
            displayTime = Math.round(timeInMonths) + ' month' + (Math.round(timeInMonths) > 1 ? 's' : '');
        } else {
            displayTime = Math.round(timeInYears) + ' year' + (Math.round(timeInYears) > 1 ? 's' : '');
        }

        // Create the buttons dynamically based on room type
        var roomDesignButtons = '';

        if (roomType === 'bedroom') {
            roomDesignButtons = `
                <button class="btn btn-secondary py-3 px-5" onclick="window.location.href='bedroom-designs.php'">View Bedroom Design</button>
            `;
        } else if (roomType === 'bathroom') {
            roomDesignButtons = `
                <button class="btn btn-secondary py-3 px-5" onclick="window.location.href='bathroom-designs.php'">View Bathroom Design</button>
            `;
        } else if (roomType === 'kitchen') {
            roomDesignButtons = `
                <button class="btn btn-secondary py-3 px-5" onclick="window.location.href='kitchen-designs.php'">View Kitchen Design</button>
            `;
        } else if (roomType === 'living') {
            roomDesignButtons = `
                <button class="btn btn-secondary py-3 px-5" onclick="window.location.href='living-room-designs.php'">View Living Room Design</button>
            `;
        }

        // Show the results in the modal along with the dynamic buttons
        $('#designModal .modal-body').html(
            '<h4>Calculation Results:</h4>' +
            '<p><strong>Room Area: </strong>' + area + ' m²</p>' +
            '<p><strong>Estimated Cost: </strong> ₹' + cost.toFixed(2) + '</p>' +
            '<p><strong>Labor Cost: </strong> ₹' + laborCost.toFixed(2) + '</p>' +
            '<p><strong>Lighting Cost: </strong> ₹' + lightingCost.toFixed(2) + '</p>' +
            '<p><strong>Estimated Time: </strong> ' + displayTime + '</p>' +
            roomDesignButtons + // Append the room-specific button
            '<button class="btn btn-primary py-3 px-5" onclick="window.location.href=\'design.php\'">View Design</button>'
        );

        // Show the modal with results
        $('#designModal').modal('show');
        
        // Reset the form after submission
        $('#designForm')[0].reset();
    } else {
        alert('Please enter valid room dimensions in the format "Length x Width"');
    }
}



    </script>
</head>
<body>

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
                        <a href="design.php" class="nav-item nav-link">Home</a>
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
                    <h1 class="mb-4 mb-md-0 text-primary text-uppercase">Estimated Cost Calculation</h1>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="btn btn-outline-primary" href="design.php">Home</a>
                        <i class="fas fa-angle-double-right text-primary mx-2"></i>
                        <a class="btn btn-outline-primary disabled" href="">Design</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Start -->

    <!-- Interior Design Tips Section Start -->
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="text-primary mb-4">Interior Design Cost Calculation</h2>
                <p class="mb-4">When planning an interior design project, it's important to understand the various factors that contribute to the overall cost. At iDESIGN, we help you estimate costs based on your preferences and room details. Here's how the process works:</p>
                <ul>
                    <li><strong>Room Dimensions:</strong> The size of the room plays a crucial role in cost estimation. Larger rooms typically require more materials and labor.</li>
                    <li><strong>Room Type:</strong> Different styles, such as modern, minimalist, or luxury, come with different pricing structures. Choose one that fits your vision and budget.</li>
                    <li><strong>Materials and Finishes:</strong> The type of flooring, wall treatments, and furniture you choose will also impact the overall cost.</li>
                    <li><strong>Labor and Complexity:</strong> Custom pieces, complex ceiling designs, or intricate flooring designs will require more labor and expertise, thus increasing costs.</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <h2 class="text-primary mb-4">Get Your Cost Estimate</h2>
                <p class="mb-4">Use our calculator to get an estimated cost for your design project. Simply provide the room dimensions, type, and details, and we'll give you a quick estimate.</p>
                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#designModal">
                        Start Designing
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Interior Design Tips Section End -->

    <!-- Modal Start -->
    <div class="modal fade" id="designModal" tabindex="-1" role="dialog" aria-labelledby="designModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="designModalLabel">Provide Design Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Form to Capture Design Information -->
                    <form id="designForm" onsubmit="handleSubmit(event)">
                        <div class="form-group">
                            <label for="areaType">Location</label>
                            <select class="form-control" id="areaType" name="area_type" required>
                                <option value="" class="disabled">Select</option>
                                <option value="urban" <?php echo (isset($areaType) && $areaType == 'urban') ? 'selected' : ''; ?>>Urban Area</option>
                                <option value="rural" <?php echo (isset($areaType) && $areaType == 'rural') ? 'selected' : ''; ?>>Rural Area</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="roomDimensions">Room Dimensions</label>
                            <input type="text" class="form-control p-4" id="roomDimensions" name="room_dimensions" value="<?php echo isset($roomDimensions) ? $roomDimensions : ''; ?>" placeholder="Length x Width" required />
                        </div>
                        <div class="form-group">
                            <label for="numWindows">Number of Windows</label>
                            <input type="number" class="form-control p-4" id="numWindows" name="num_windows" value="<?php echo isset($numWindows) ? $numWindows : ''; ?>" placeholder="Number of windows" required />
                        </div>
                        <div class="form-group">
                            <label for="roomType">Room Type (Which type you want)</label>
                            <select class="form-control" id="roomType" name="room_type" required>
                                <option value="" class="disabled">Select</option>
                                <option value="bedroom" <?php echo (isset($roomType) && $roomType == 'bedroom') ? 'selected' : ''; ?>>Bedroom</option>
                                <option value="bathroom" <?php echo (isset($roomType) && $roomType == 'bathroom') ? 'selected' : ''; ?>>Bathroom</option>
                                <option value="kitchen" <?php echo (isset($roomType) && $roomType == 'kitchen') ? 'selected' : ''; ?>>Kitchen</option>
                                <option value="living" <?php echo (isset($roomType) && $roomType == 'living') ? 'selected' : ''; ?>>Living Room</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="detailType">Level of Details</label>
                            <select class="form-control" id="detailType" name="detail_type" required>
                                <option value="" class="disabled">Select</option>
                                <option value="custom" <?php echo (isset($detailType) && $detailType == 'custom') ? 'selected' : ''; ?>>Custom Furniture</option>
                                <option value="complex" <?php echo (isset($detailType) && $detailType == 'complex') ? 'selected' : ''; ?>>Complex Ceiling Design</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="floorType">Flooring</label>
                            <select class="form-control" id="floorType" name="floor_type" required>
                                <option value="" class="disabled">Select</option>
                                <option value="hardware" <?php echo (isset($flooringType) && $flooringType == 'hardware') ? 'selected' : ''; ?>>Hardware</option>
                                <option value="tile" <?php echo (isset($flooringType) && $flooringType == 'tile') ? 'selected' : ''; ?>>Tile</option>
                                <option value="carpet" <?php echo (isset($flooringType) && $flooringType == 'carpet') ? 'selected' : ''; ?>>Carpet</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="finishingType">Soft Finishes</label>
                            <select class="form-control" id="finishingType" name="finishing_type" required>
                                <option value="" class="disabled">Select</option>
                                <option value="curtain" <?php echo (isset($finishingType) && $finishingType == 'curtain') ? 'selected' : ''; ?>>Curtains</option>
                                <option value="cushion" <?php echo (isset($finishingType) && $finishingType == 'cushion') ? 'selected' : ''; ?>>Cushions</option>
                                <option value="rug" <?php echo (isset($finishingType) && $finishingType == 'rug') ? 'selected' : ''; ?>>Rug</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="lightingType">Lighting</label>
                            <select class="form-control" id="lightingType" name="lighting_type" required>
                                <option value="" class="disabled">Select</option>
                                <option value="ambient" <?php echo (isset($lightingType) && $lightingType == 'ambient') ? 'selected' : ''; ?>>Ambient Lighting</option>
                                <option value="task" <?php echo (isset($lightingType) && $lightingType == 'task') ? 'selected' : ''; ?>>Task Lighting</option>
                                <option value="accent" <?php echo (isset($lightingType) && $lightingType == 'accent') ? 'selected' : ''; ?>>Accent Lighting</option>
                                <option value="decorative" <?php echo (isset($lightingType) && $lightingType == 'decorative') ? 'selected' : ''; ?>>Decorative Lighting</option>
                                <option value="natural" <?php echo (isset($lightingType) && $lightingType == 'natural') ? 'selected' : ''; ?>>Natural Lighting</option>
                            </select>
                        </div>
                        <div>
                            <button class="btn btn-primary py-3 px-5" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal End -->

    <!-- Display Results after Form Submission -->
    <div id="resultArea" style="display: none;">
        <!-- Results will be displayed dynamically here -->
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
                    <a class="text-white mb-2" href="design_input.php"><i class="fa fa-angle-right mr-2"></i>Home</a>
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

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>

