<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>HELPZ - Free Charity Website</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="Free Website" name="keywords">
        <meta content="Free Website" name="description">
        <!-- Favicon -->
        <link href="./node_modules//favicon" rel="icon">
        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- CSS Libraries -->
        <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet"> -->
        <link href="./node_modules/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
        <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <style>
            body {
                background-color:rgb(247, 243, 206);
            }
            .navbar {
                background: #1f2b37;
                padding: 15px 0;
                transition: all 0.3s ease;
            }
            
            .navbar-brand {
                font-size: 2rem;
                font-weight: 700;
            }
            
            .nav-link {
                font-weight: 500;
                padding: 10px 15px !important;
                transition: all 0.3s ease;
            }
            
            .nav-link:hover {
                color: #26d0ce !important;
                transform: translateY(-5px);
            }
    
            /* Enhanced carousel styling */
            .carousel-item {
                height: 100vh;
                background-size: cover;
                background-position: center;
            }
            
            .carousel-text {
                background: rgba(0, 0, 0, 0);
                padding: 30px;
                border-radius: 15px;
                max-width: 800px;
                margin: 0 auto;
            }
            
            /* Improved section headers */
            .section-header {
                margin-bottom: 60px;
            }
            
            .section-header p {
                color: #26d0ce;
                font-size: 1.2rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 2px;
            }
            
            .section-header h2 {
                color: #1a2980;
                font-size: 2.5rem;
                font-weight: 700;
                margin-top: 10px;
            }
            
            /* Enhanced cards and hover effects */
            .causes-item, .event-item, .team-item {
                transition: all 0.3s ease;
                border-radius: 15px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            
            .causes-item:hover, .event-item:hover, .team-item:hover {
                transform: translateY(-10px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            }
            
            /* Improved buttons */
            .btn-custom {
                background: linear-gradient(135deg, #1a2980, #26d0ce);
                border: none;
                padding: 12px 25px;
                border-radius: 8px;
                font-weight: 500;
                transition: all 0.3s ease;
            }
            
            .btn-custom:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(26, 41, 128, 0.3);
            }
            
            /* Enhanced facts section */
            .facts {
                background: linear-gradient(135deg, rgba(26, 41, 128, 0.9), rgba(38, 208, 206, 0.9));
                padding: 80px 0;
            }
            
            .facts-item {
                text-align: center;
                color: white;
                padding: 30px;
            }
            
            .facts-item i {
                font-size: 3rem;
                margin-bottom: 20px;
            }
        </style>
    </head>

    <body>
        <!-- Top bar -->
        <div class="top-bar d-none d-md-block">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="top-bar-left">
                            <div class="text">
                                <i class="fa fa-phone-alt"></i>
                                <p>+95 9454360787</p>
                            </div>
                            <div class="text">
                                <i class="fa fa-envelope"></i>
                                <p>helpz@gmail.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="top-bar-right">
                            <div class="social">
                                <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-twitter"></i></a>
                                <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-linkedin-in"></i></a>
                                <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Nav Bar Start -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
    <div class="d-flex align-items-center mb-3 pb-1">
  <i class="fas fa-cubes fa-2x me-3" style="color: #ff6219;"></i>
  <span class="h1 fw-bold mb-0" style="color: white;">Helpz</span>
</div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#cause">Causes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#event">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#contact">Contact</a>
                </li>
               
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle " href="#" id="pagesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Pages
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="pagesDropdown">
                        <li><a class="dropdown-item " href="single.php">Detail Page</a></li>
                        <li><a class="dropdown-item " href="#service">What We Do</a></li>
                        <li><a class="dropdown-item " href="#team">Meet The Team</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#blog">Blog</a>
                </li>
               
            </ul>
        </div>
    </div>
</nav>

        <!-- Nav Bar End -->

        <!-- Carousel Start -->
        <div class="carousel">
            <div class="">
                <div class="owl-carousel">
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/carousel-1.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>Empowering Change, One Donation at a Time Join Us in Making a Difference!</h1>
                            <p>
                                Welcome to our Donation System, where every contribution brings us closer to building a brighter future. With secure online payments, you can support impactful campaigns and create meaningful change.
                            </p>
                            <div class="carousel-btn">
                                    <a href="single.php" class="btn btn-primary">Donate Now</a>
                            </div>

                        </div>
                    </div>
                    <div class="carousel-item">
                       
                        <div class="carousel-img">
                            <img src="img/carousel-2.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>Get Involved with helping hand</h1>
                            <p>
                                Step into a world where your generosity sparks hope and transforms lives!
                            </p>
                            <div class="carousel-btn">
                                    <a href="single.php" class="btn btn-primary">Donate Now</a>
                            </div>
                            
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/carousel-3.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>Bringing smiles to millions</h1>
                            <p>
                                Your support has the power to brighten lives and create endless possibilities. Together, we can bring smiles to millions by offering hope, care, and a helping hand to those in need. 
                            </p>
                            <div class="carousel-btn">
                            <div class="carousel-btn">
                                    <a href="single.php" class="btn btn-primary">Donate Now</a>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->

        <!-- Video Modal Start-->
        <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>        
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="" id="video"  allowscriptaccess="always" allow="autoplay"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <!-- Video Modal End -->
        
        <!-- About Start -->
        <div class="about" id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-img" data-parallax="scroll" data-image-src="img/about1.jpg"></div>
            </div>
            <div class="col-lg-6">
                <div class="section-header">
                    <p>Learn About Us</p>
                    <h2>Helpz Donation Service</h2>
                </div>
                <div class="about-tab">
                    <ul class="nav nav-pills nav-justified">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="pill" href="#tab-content-1">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#tab-content-2">Mission</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#tab-content-3">Vision</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div id="tab-content-1" class="container tab-pane active">
                            Our service simplifies the act of giving and maximizes its impact. By exclusively accepting monetary donations, we ensure that your contributions are directed efficiently to those who need them most. Whether you're supporting vital campaigns, uplifting communities, or driving meaningful change, every donation plays a crucial role. With a focus on security, transparency, and accessibility, we empower you to make a difference with confidence. Together, let’s transform generosity into action and create a brighter future for all.
                        </div>
                        <div id="tab-content-2" class="container tab-pane fade">
                            Our mission is to create a seamless and secure platform for monetary donations, empowering individuals and organizations to support meaningful causes and transform lives. We strive to maximize the impact of every contribution by fostering trust, transparency, and efficiency in the donation process, ensuring that every act of generosity drives lasting change and uplifts communities in need.
                        </div>
                        <div id="tab-content-3" class="container tab-pane fade">
                            We envision a world where compassion knows no boundaries, and everyone has the opportunity to contribute to a brighter future. By leveraging technology and innovation, we aim to become a leading force in global philanthropy, connecting donors to impactful campaigns and inspiring a culture of giving that brings hope, joy, and opportunity to millions.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- About End -->


        <!-- Service Start -->
        <div class="service" id="service">
            <div class="container">
                <div class="section-header text-center">
                    <p>What We Do?</p>
                    <h2>We believe that we can save more lifes with you</h2>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon">
                                <i class="flaticon-diet"></i>
                            </div>
                            <div class="service-text">
                                <h3>Healthy Food</h3>
                                <p> Promote wellness by supporting campaigns that provide access to nutritious and balanced meals</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon">
                                <i class="flaticon-water"></i>
                            </div>
                            <div class="service-text">
                                <h3>Pure Water</h3>
                                <p>Bring safe drinking water to communities in need.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon">
                                <i class="flaticon-healthcare"></i>
                            </div>
                            <div class="service-text">
                                <h3>Health Care</h3>
                                <p>Provide essential services, medicines, and preventative care to those with limited access</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon">
                                <i class="flaticon-education"></i>
                            </div>
                            <div class="service-text">
                                <h3>Primary Education</h3>
                                <p>Education is the foundation of opportunity! Shaping a brighter future for the next generation</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon">
                                <i class="flaticon-home"></i>
                            </div>
                            <div class="service-text">
                                <h3>Residence Facilities</h3>
                                <p>Help create a foundation for sustainable growth, improving access to education, healthcare, and clean water while fostering economic development</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon">
                                <i class="flaticon-social-care"></i>
                            </div>
                            <div class="service-text">
                                <h3>Social Care</h3>
                                <p>Uplift the most vulnerable members of society</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service End -->
        
        
        <!-- Facts Start -->
        <div class="facts" data-parallax="scroll" data-image-src="">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="facts-item">
                    <i class="flaticon-home"></i>
                    <div class="facts-text">
                        <h3 class="facts-plus" data-toggle="counter-up"><?php include 'db.php';

/// Fetch total raised amount from the database
$sql3= "SELECT count(location) AS total_location FROM events";
$result3 = $conn->query($sql3);


if (!$result3) {
    die("Query failed: " . $conn->error);
}

$location = 0; // Default value if no data
if ($result3->num_rows > 0) {
    $row = $result3->fetch_assoc(); // Use result2
    $location = $row['total_location'] ?? 0; // Use null coalescing to avoid undefined index error
}

echo  $location;

$conn->close(); ?>

</h3>
                        <p>Regions</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="facts-item">
                    <i class="flaticon-kindness"></i>
                    <div class="facts-text">
                        <h3 class="facts-dollar" data-toggle="counter-up"><?php
                include 'db.php';

                // Fetch the latest goal amount
                $sql5 = "SELECT goal_amount FROM goals ORDER BY updated_at DESC LIMIT 1";
                $result5 = $conn->query($sql5);
                $goal_amount = ($result5->num_rows > 0) ? $result5->fetch_assoc()['goal_amount'] : 0;

                echo number_format($goal_amount, 2); 
                ?></h3>
                        <p>Our Goal</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="facts-item">
                    <i class="flaticon-donation"></i>
                    <div class="facts-text">
                        <h3 class="facts-dollar" data-toggle="counter-up">
                            <?php include 'db.php';

// Events Fetch Query
$sql = "SELECT * FROM events ORDER BY date DESC";
$result = $conn->query($sql);




/// Fetch total raised amount from the database
$sql2 = "SELECT SUM(amount) AS total_amount FROM donations";
$result2 = $conn->query($sql2);

// Debugging: Check if query executes properly
if (!$result2) {
    die("Query failed: " . $conn->error);
}

$amount = 0; // Default value if no data
if ($result2->num_rows > 0) {
    $row = $result2->fetch_assoc(); // Use result2
    $amount = $row['total_amount'] ?? 0; // Use null coalescing to avoid undefined index error
}

// Debugging: Display the amount value
echo  $amount;

$conn->close(); ?></h3>
                        <p>Raised</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        <!-- Facts End -->
        
        
        <!-- Event Start -->
        <div class="event" id="event">
    <div class="container">
        <div class="section-header text-center">
            <p>Upcoming Events</p>
            <h2>Be ready for our upcoming charity events</h2>
        </div>
        <div class="row">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-lg-6 mb-4">
                    <div class="event-item card h-100">
                        <div class="img-container">
                            <img src="img/<?php echo htmlspecialchars($row['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['title']); ?>" 
                                 class="card-img-top img-fluid rounded" 
                                 style="height: 300px; object-fit: cover;">
                        </div>
                        <div class="event-content card-body d-flex flex-column">
                            <div class="event-meta mb-2">
                                <p><i class="fa fa-calendar-alt"></i> <?php echo htmlspecialchars($row['date']); ?></p>
                                <p><i class="far fa-clock"></i> <?php echo htmlspecialchars($row['time']); ?></p>
                                <p><i class="fa fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['location']); ?></p>
                            </div>
                            <div class="event-text flex-grow-1">
                                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                <p>
                                    <?php echo substr(htmlspecialchars($row['description']), 0, 150) . '...'; ?>
                                </p>
                            </div>
                            <!-- Pass the event ID to donate.php -->
                            <a class="btn btn-primary mt-auto" href="donate.php?event_id=<?php echo $row['id']; ?>">Donate Now</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <!-- More Events Button -->
        <div class="text-center mt-4">
            <a class="btn btn-primary">More Events</a>
        </div>
    </div>
</div>

        <!-- Event End -->
        
        
        <div class="team" id="team">
            <div class="container">
                <div class="section-header text-center">
                    <p>Meet Our Team</p>
                    <h2>Awesome guys behind our charity activities</h2>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item">
                            <div class="team-img">
                                <img src="img/team-1.jpg" alt="Team Image">
                            </div>
                            <div class="team-text">
                                <h2>Phone Kyaw Hein</h2>
                                <p>Founder & CEO</p>
                                <div class="team-social">
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-twitter"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item">
                            <div class="team-img">
                                <img src="img/team-2.jpg" alt="Team Image">
                            </div>
                            <div class="team-text">
                                <h2>Ei Ya Mone Phoo</h2>
                                <p>Chef Executive</p>
                                <div class="team-social">
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-twitter"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item">
                            <div class="team-img">
                                <img src="img/team-3.jpg" alt="Team Image">
                            </div>
                            <div class="team-text">
                                <h2>Lin Latt Wati Oo</h2>
                                <p>Chef Advisor</p>
                                <div class="team-social">
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-twitter"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item">
                            <div class="team-img">
                                <img src="img/team-4.jpg" alt="Team Image">
                            </div>
                            <div class="team-text">
                                <h2>Hsu Myat Noe</h2>
                                <p>Advisor</p>
                                <div class="team-social">
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-twitter"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 ">
                        <div class="team-item">
                            <div class="team-img">
                                <img src="img/team-2.jpg" alt="Team Image">
                            </div>
                            <div class="team-text">
                                <h2>Theint Nay Chi Kyaw</h2>
                                <p>Chef Executive</p>
                                <div class="team-social">
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-twitter"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Team End -->
        
        
       
        
        

 <!-- Testimonial Section -->
<div class="testimonial py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <p class="text-primary h5">Testimonial</p>
            <h2 class="font-weight-bold">What people are saying about our charity activities</h2>
        </div>

        <div class="position-relative">
            <!-- Left & Right Buttons -->
            <button class="testimonial-prev btn btn-outline-primary position-absolute" style="top: 50%; left: -40px; transform: translateY(-50%); z-index: 10;">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="testimonial-next btn btn-outline-primary position-absolute" style="top: 50%; right: -40px; transform: translateY(-50%); z-index: 10;">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Owl Carousel -->
            <div class="owl-carousel testimonial-carousel">
                <?php
                include 'db.php';
                $sql = "SELECT * FROM posts ORDER BY created_at DESC LIMIT 3";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <div class="testimonial-item">
                            <div class="card shadow-sm p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <img src="./img/255-defaault-avatar.png" 
                                         alt="<?php echo htmlspecialchars($row['name']); ?>" 
                                         class="rounded-circle me-3" 
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($row['name']); ?></h5>
                                        <small class="text-muted"><?php echo htmlspecialchars($row['subject']); ?></small>
                                    </div>
                                </div>
                                <p class="card-text"><?php echo htmlspecialchars($row['message']); ?></p>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p class='text-center'>No testimonials yet.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>
</div>


<!-- Testimonial End -->

        
 <!-- Contact Start -->
<div class="contact py-5" id="contact">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="font-weight-bold">Message Us</h2>
            <p class="text-muted">Get in touch for any query</p>
        </div>
        <div class="row">
            <!-- Contact Form -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="save_contact.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Your Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea name="message" class="form-control" placeholder="Message" rows="4" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Contact Information -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Contact Information</h4>
                        <ul class="list-unstyled">
                        <a href="https://www.google.com/maps?q=Parami+Rd,+Yangon,+Myanmar" target="_blank" style="text-decoration: none; color: inherit;">
    <li class="mb-2">
        <i class="fas fa-map-marker-alt me-2 text-primary"></i> Parami Rd, Yangon, Myanmar (Burma)
    </li>
</a>
                            <li class="mb-2"><i class="fas fa-phone-alt me-2 text-primary"></i> +95 9697171999</li>
                            <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i> uit.edu.mm</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->




        <!-- Blog Start -->
        <div class="blog" id="blog">
    <div class="container">
        <div class="section-header text-center">
            <p>Our Blog</p>
            <h2>Latest news & articles directly from our blog</h2>
        </div>
        <div class="row">
            <?php
            include 'db.php';
            $sql = "SELECT * FROM blogs ORDER BY created_at DESC LIMIT 3"; 
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="col-lg-4">
                        <div class="blog-item">
                            <div class="blog-img">
                               <img src="' . htmlspecialchars($row["image"]) . '" alt="Blog Image" onerror="this.onerror=null; this.src=\'default.jpg\';">


                            </div>
                            <div class="blog-text">
                                <h3><a href="#">' . htmlspecialchars($row["title"]) . '</a></h3>
                                <p>' . substr(htmlspecialchars($row["description"]), 0, 150) . '...</p>
                            </div>
                          
                        </div>
                    </div>';
                }
            } else {
                echo "<p class='text-center'>No blogs available.</p>";
            }

            $conn->close();
            ?>
        </div>
    </div>
</div>

        <!-- Blog End -->


        <!-- Footer Start -->
        <div class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-contact">
                            <h2>Our Head Office</h2>
                            <p><i class="fa fa-map-marker-alt"></i>Parai Rd, Yangon, Myanmar(Burma)</p>
                            <p><i class="fa fa-phone-alt"></i>+95 9697171999</p>
                            <p><i class="fa fa-envelope"></i>uit.edu.mm</p>
                            <div class="footer-social">
                                <a class="btn btn-primary" href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-primary" href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-primary" href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-youtube"></i></a>
                                <a class="btn btn-primary" href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-instagram"></i></a>
                                <a class="btn btn-primary" href="https://youtu.be/tvTRZJ-4EyI?t=66"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-link">
                            <h2>Popular Links</h2>
                            <a href="#about">About Us</a>
                            <a href="#contact">Contact Us</a>
                            <a href="#blog">Popular Causes</a>
                            <a href="#event">Upcoming Events</a>
                            
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-link">
                            <h2>Useful Links</h2>
                            <a href="termOfUse.html">Terms of use</a>
                            <a href="credentials.html">Privacy policy</a>
                            <a href="">Cookies</a>
                        
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                    <div class="footer-link">
                            
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                            <a href="admin_login.php"> Developer</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container copyright">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; <a href="#">HELPZ</a>, All Right Reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <p>Designed By <a href="#">UIT</a></p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

      
        
        <!-- Back to top button -->
        <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
        
        <!-- Pre Loader -->
        <div id="loader" class="show">
            <div class="loader"></div>
        </div>


        <!-- Qr Script -->

        <script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>


        <!-- JavaScript Libraries -->
        <!-- <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script> -->
        <!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script> -->
        <!-- <script src="./node_modules/jquery/dist/jquery.min.js"></script> -->
        <script src="./node_modules//jquery//dist//jquery.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="./node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/counterup/counterup.min.js"></script>
        <script src="lib/parallax/parallax.min.js"></script>
        
        <!-- Contact Javascript File -->
        <script src="mail/jqBootstrapValidation.min.js"></script>
        <script src="mail/contact.js"></script>

        <!-- Template Javascript -->


        <script src="js/main.js"></script>

        <!-- Initialize Owl Carousel -->
        
<script>
    $(document).ready(function(){
        var owl = $(".testimonial-carousel").owlCarousel({
            loop: true,
            margin: 20,
            nav: false, // Disable default nav
            dots: false,
            autoplay: false, // Disable autoplay
            responsive:{
                0:{ items:1 },
                768:{ items:2 },
                1024:{ items:3 }
            }
        });

        // Custom Navigation
        $(".testimonial-prev").click(function() {
            owl.trigger("prev.owl.carousel");
        });
        $(".testimonial-next").click(function() {
            owl.trigger("next.owl.carousel");
        });
    });
</script>

        

    </body>
</html>
