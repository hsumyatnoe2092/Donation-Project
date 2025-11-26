<?php

// Database connection
$conn = new mysqli("localhost", "root", "", "DonationManagement");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch posts from the database
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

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
        <!-- <link rel="stylesheet" href="./css/styles.css"> -->

        <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <style>
            .navbar {
                background: rgba(245, 217, 166, 0.95) !important;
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
                transform: translateY(-2px);
            }
    
            /* Enhanced carousel styling */
            .carousel-item {
                height: 100vh;
                background-size: cover;
                background-position: center;
            }
            
            .carousel-text {
                background: rgba(0, 0, 0, 0.6);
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
            #blog{
                background: #f9f9f9;
                padding: 100px 0;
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
                                <a href=""><i class="fab fa-twitter"></i></a>
                                <a href=""><i class="fab fa-facebook-f"></i></a>
                                <a href=""><i class="fab fa-linkedin-in"></i></a>
                                <a href=""><i class="fab fa-instagram"></i></a>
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
                        <li><a class="dropdown-item " href="donate.php">Donate Now</a></li>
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
        
        
       
        
        <!-- Blog Start -->
        <div class="container-fluid my-5" id="blog">
    <h1 class="text-center mb-4">Review Posts</h1>
    <div class="row">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <?php if ($row['image_path']) { ?>
                        <img src="<?php echo htmlspecialchars($row['image_path']); ?>" class="card-img-top" alt="Post Image">
                    <?php } ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['subject']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['message']); ?></p>
                        <p class="text-muted">By <?php echo htmlspecialchars($row['name']); ?> on <?php echo $row['created_at']; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php
$conn->close();
?>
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
                                <a class="btn btn-custom" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-custom" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-custom" href=""><i class="fab fa-youtube"></i></a>
                                <a class="btn btn-custom" href=""><i class="fab fa-instagram"></i></a>
                                <a class="btn btn-custom" href=""><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-link">
                            <h2>Popular Links</h2>
                            <a href="#about">About Us</a>
                            <a href="#contact">Contact Us</a>
                            <a href="#cause">Popular Causes</a>
                            <a href="#event">Upcoming Events</a>
                            
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-link">
                            <h2>Useful Links</h2>
                            <a href="">Terms of use</a>
                            <a href="">Privacy policy</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                            <a href="admin_login.php"> Developer</a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-newsletter">
                            <h2>Newsletter</h2>
                            <form>
                                <input class="form-control" placeholder="Email goes here">
                                <button class="btn btn-custom">Submit</button>
                                <label>Don't worry, we don't spam!</label>
                            </form>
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
        
    </body>
</html>
