<?php
session_start();
error_reporting(); // Set to E_ALL for development, 0 for production
include('includes/dbconn.php'); // Ensure this path is correct and establishes $mysqli connection

$loginError = '';
$loginSuccess = '';

if (isset($_POST['login'])) {
    $usernameOrEmail = $_POST['username_email'];
    $password = md5($_POST['password']); // Hashing the password

    if (empty($usernameOrEmail) || empty($password)) {
        $loginError = "Please fill all fields.";
    } else {
        $foundUser = false;
        $redirectUrl = '';

        // Try Admin Login (NIT Warden)
        $stmt_admin = $mysqli->prepare("SELECT id, username FROM admin WHERE (username = ? OR email = ?) AND password = ?");
        $stmt_admin->bind_param('sss', $usernameOrEmail, $usernameOrEmail, $password);
        $stmt_admin->execute();
        $stmt_admin->store_result();
        if ($stmt_admin->num_rows > 0) {
            $stmt_admin->bind_result($id, $username);
            $stmt_admin->fetch();
            $_SESSION['id'] = $id;
            $_SESSION['login'] = $username;
            $_SESSION['role'] = 'admin';
            $redirectUrl = 'admin/dashboard.php';
            $foundUser = true;
        }
        $stmt_admin->close();

        // If not admin, try Out Hostel Owner Login
        if (!$foundUser) {
            $stmt_owner = $mysqli->prepare("SELECT id, email FROM out_hostel_owner WHERE email = ? AND password = ?");
            $stmt_owner->bind_param('ss', $usernameOrEmail, $password);
            $stmt_owner->execute();
            $stmt_owner->store_result();
            if ($stmt_owner->num_rows > 0) {
                $stmt_owner->bind_result($id, $email);
                $stmt_owner->fetch();
                $_SESSION['id'] = $id;
                $_SESSION['login'] = $email;
                $_SESSION['role'] = 'owner';
                $redirectUrl = 'out-hostel/dashboard.php';
                $foundUser = true;
            }
            $stmt_owner->close();
        }

        // If not owner, try Student Login
        if (!$foundUser) {
            // Modified for student login to use username or email
            $stmt_student = $mysqli->prepare("SELECT id, regNo, email FROM userregistration WHERE (regNo = ? OR email = ?) AND password = ?");
            $stmt_student->bind_param('sss', $usernameOrEmail, $usernameOrEmail, $password);
            $stmt_student->execute();
            $stmt_student->store_result();
            if ($stmt_student->num_rows > 0) {
                $stmt_student->bind_result($id, $db_username, $email);
                $stmt_student->fetch();
                $_SESSION['id'] = $id;
                $_SESSION['login'] = $email; // Store username in session
                $_SESSION['role'] = 'student';
                $redirectUrl = 'student/dashboard.php';
                $foundUser = true;

                // Log user activity for students
                $uip = $_SERVER['REMOTE_ADDR'];
                $geopluginURL = 'http://www.geoplugin.net/php.gp?ip=' . $uip;
                $addrDetailsArr = @unserialize(file_get_contents($geopluginURL));
                $city = $addrDetailsArr['geoplugin_city'] ?? 'Unknown';
                $country = $addrDetailsArr['geoplugin_countryName'] ?? 'Unknown';

                $log_stmt = $mysqli->prepare("INSERT INTO userlog(userId, userEmail, userIp, city, country) VALUES(?, ?, ?, ?, ?)");
                $log_stmt->bind_param('issss', $id, $email, $uip, $city, $country);
                $log_stmt->execute();
                $log_stmt->close();
            }
            $stmt_student->close();
        }

        if ($foundUser) {
            header("location: " . $redirectUrl);
            exit();
        } else {
            $loginError = "Invalid Username/Email or Password.";
            // Set session error to display it immediately if login failed
            $_SESSION['login_error'] = $loginError;
            // Redirect to index.php to ensure message is displayed after refresh
            header("location: index.php");
            exit();
        }
    }
}

// Check for login errors from previous attempt or registration success messages
if (isset($_SESSION['login_error'])) {
    $loginError = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
if (isset($_SESSION['success_registration'])) {
    $loginSuccess = $_SESSION['success_registration'];
    unset($_SESSION['success_registration']);
}
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="NIT Student Accommodation System - Managing hostel and out-campus accommodation for students at National Institute of Transport.">
        <meta name="author" content="NIT STUDENTS ACCOMMODATION SYSTEM">
        <title>NIT Student Accommodation System | Home</title>
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">
        <link href="assets/css/bootstrap-icons.css" rel="stylesheet">
        <link href="assets/css/index.css" rel="stylesheet">
        <link rel="icon" href="logo/logo.jpg">
        <style>
            /* Custom styles for the new sections */
            body {
                overflow-x: hidden; /* Prevent horizontal scrollbar from side navigation */
            }

            #main-content {
                transition: margin-right 0.5s ease; /* Smooth transition for pushing content */
            }

            .hero-section {
                background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('home-picture/campus-hero.jpg'); /* Add a relevant hero image */
                background-size: cover;
                background-position: center;
                color: #fff;
                text-align: center;
                padding: 120px 20px;
                position: relative;
            }
            .hero-section h1 {
                font-family: 'Playfair Display', serif;
                font-size: 3.8em;
                margin-bottom: 20px;
                text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.4);
            }
            .hero-section p {
                font-size: 1.4em;
                max-width: 800px;
                margin: 0 auto 40px;
                line-height: 1.6;
            }
            .hero-section .btn-primary {
                background-color: #3498db;
                border-color: #3498db;
                padding: 15px 30px;
                font-size: 1.2em;
                border-radius: 30px;
                transition: background-color 0.3s ease, border-color 0.3s ease;
            }
            .hero-section .btn-primary:hover {
                background-color: #2980b9;
                border-color: #2980b9;
            }

            .system-overview {
                padding: 80px 20px;
                background-color: #f8f9fa;
                text-align: center;
            }
            .system-overview h2 {
                font-family: 'Playfair Display', serif;
                font-size: 2.5em;
                color: #34495e;
                margin-bottom: 30px;
                position: relative;
                padding-bottom: 10px;
            }
            .system-overview h2::after {
                content: '';
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                bottom: 0;
                width: 80px;
                height: 3px;
                background-color: #3498db;
                border-radius: 2px;
            }
            .system-overview p {
                max-width: 900px;
                margin: 0 auto 50px;
                font-size: 1.1em;
                line-height: 1.8;
                color: #555;
            }

            .roles-section {
                padding: 80px 20px;
                background-color: #fff;
            }
            .roles-section h2 {
                font-family: 'Playfair Display', serif;
                font-size: 2.5em;
                color: #34495e;
                text-align: center;
                margin-bottom: 50px;
                position: relative;
                padding-bottom: 10px;
            }
            .roles-section h2::after {
                content: '';
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                bottom: 0;
                width: 80px;
                height: 3px;
                background-color: #3498db;
                border-radius: 2px;
            }

            .roles-container {
                display: flex;
                flex-wrap: wrap; /* Allows items to wrap on smaller screens */
                justify-content: center;
                gap: 40px; /* Space between role cards */
            }
            .role-card {
                background-color: #f8f9fa;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
                padding: 30px;
                width: calc(33% - 40px); /* Three columns, accounting for gap */
                max-width: 350px; /* Max width for consistency */
                text-align: center;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .role-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            }
            .role-card .bi {
                font-size: 3em;
                color: #3498db;
                margin-bottom: 20px;
            }
            .role-card h3 {
                font-family: 'Playfair Display', serif;
                font-size: 1.6em;
                color: #34495e;
                margin-bottom: 15px;
            }
            .role-card p {
                font-size: 1em;
                color: #666;
                line-height: 1.7;
            }

            /* --- New Sidenav Styles --- */
            .sidenav {
                height: 100%;
                width: 0; /* 0 width to hide it by default */
                position: fixed;
                z-index: 1050; /* Above navbar and other content */
                top: 0;
                right: 0; /* Position to the right */
                background-color: #f8f9fa; /* Light background */
                overflow-x: hidden;
                transition: 0.5s; /* Smooth transition effect */
                padding-top: 60px;
                box-shadow: -5px 0 15px rgba(0,0,0,0.2);
            }

            .sidenav-inner-content {
                padding: 20px;
                max-width: 400px; /* Max width for the form within sidenav */
                margin: 0 auto; /* Center the content */
                text-align: center;
            }

            .sidenav .closebtn {
                position: absolute;
                top: 0;
                right: 25px;
                font-size: 36px;
                margin-left: 50px;
                color: #555;
                text-decoration: none;
            }

            .sidenav .closebtn:hover {
                color: #3498db;
            }

            .sidenav h2 {
                font-family: 'Playfair Display', serif;
                font-size: 2em;
                color: #34495e;
                margin-bottom: 25px;
                position: relative;
                padding-bottom: 10px;
                text-align: center;
            }
            .sidenav h2::after {
                content: '';
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                bottom: 0;
                width: 60px;
                height: 3px;
                background-color: #3498db;
                border-radius: 2px;
            }

            .sidenav .login-form-container {
                background-color: #fff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                text-align: left;
            }
            .sidenav .login-form-container .form-group {
                margin-bottom: 15px;
            }
            .sidenav .login-form-container label {
                display: block;
                margin-bottom: 5px;
                font-weight: bold;
                color: #555;
            }
            .sidenav .login-form-container .form-control {
                width: 100%;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 5px;
                font-size: 1em;
                box-sizing: border-box;
            }
            .sidenav .login-form-container .btn-login {
                width: 100%;
                padding: 12px;
                background-color: #28a745; /* Green for login */
                color: white;
                border: none;
                border-radius: 5px;
                font-size: 1.1em;
                font-weight: bold;
                cursor: pointer;
                transition: background-color 0.3s ease;
                margin-top: 15px;
            }
            .sidenav .login-form-container .btn-login:hover {
                background-color: #218838;
            }
            .sidenav .login-form-container .text-center {
                margin-top: 20px;
                font-size: 0.9em;
                text-align: center;
            }
            .sidenav .login-form-container .text-center a {
                color: #3498db;
                text-decoration: none;
            }
            .sidenav .login-form-container .text-center a:hover {
                text-decoration: underline;
            }
            /* Message Boxes for login form within sidenav */
            .sidenav .alert {
                padding: 10px;
                margin-bottom: 15px;
                border-radius: 5px;
                text-align: center;
                font-size: 0.9em;
            }
            .sidenav .alert-danger {
                background: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
            .sidenav .alert-success {
                background-color:rgba(38,185,154,0.88);
                color:#fff;
                border: 1px solid rgba(38,185,154,1);
            }

            /* Responsive adjustments */
            @media (max-width: 992px) {
                .hero-section h1 {
                    font-size: 3em;
                }
                .hero-section p {
                    font-size: 1.2em;
                }
                .role-card {
                    width: calc(50% - 30px); /* Two columns on medium screens */
                }
                .sidenav {
                    width: 100%; /* Sidenav takes full width on smaller screens */
                    padding-top: 15px; /* Adjust padding for smaller screens */
                }
                .sidenav-inner-content {
                    padding: 10px;
                }
            }

            @media (max-width: 768px) {
                .hero-section {
                    padding: 80px 15px;
                }
                .hero-section h1 {
                    font-size: 2.5em;
                }
                .hero-section p {
                    font-size: 1em;
                }
                .system-overview h2, .roles-section h2, .sidenav h2 {
                    font-size: 2em;
                }
                .role-card {
                    width: 90%; /* One column on small screens */
                }
                .site-header .d-flex {
                    flex-direction: column;
                    align-items: center;
                }
                .site-header p {
                    margin-bottom: 10px !important;
                }
            }
        </style>
    </head>

    <body id="section_1">

        <header class="site-header">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-12 d-flex flex-wrap">
                        <p class="d-flex me-4 mb-0">
                            <i class="bi-geo-alt me-2"></i>
                            Mabibo, Dar-Es-salaam, TANZANIA
                        </p>
                        <p class="d-flex mb-0">
                            <i class="bi-envelope me-2"></i>
                            <a href="mailto:info@nit.ac.tz">
                                info@nit.ac.tz
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <nav class="navbar navbar-expand-lg bg-light shadow-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="logo/logo.png" class="logo img-fluid" alt="NIT Logo">
                    <span>
                        <span style="text-transform:uppercase;"> NIT Student Accommodation System</span>
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="#section_1">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#system-description">About System</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#our-hostels">Our Hostels</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#roles">Who Does What</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link custom-login-link" href="#">Login / Register</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div id="main-content">
            <main>
                <section class="hero-section">
                    <div class="container">
                        <h1>Welcome to NIT Student Accommodation System</h1>
                        <p>Your ultimate solution for managing on-campus and off-campus student housing at National Institute of Transport (NIT).</p>
                        <a href="#" class="btn btn-primary custom-login-link">Get Started</a>
                    </div>
                </section>

                <section class="system-overview" id="system-description">
                    <div class="container">
                        <h2>About Our System</h2>
                        <p>The NIT Student Accommodation System streamlines the entire process of student housing, from room allocation within NIT hostels to managing external accommodation options provided by private hostel owners. Our goal is to provide a seamless, transparent, and efficient experience for students, wardens, and hostel owners.</p>
                        <div class="row text-center">
                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="card h-100 p-3 shadow-sm">
                                    <div class="card-body">
                                        <i class="bi-building text-primary mb-3" style="font-size: 2.5em;"></i>
                                        <h5 class="card-title">On-Campus Hostels</h5>
                                        <p class="card-text">Manage room availability, allocation, and student details for hostels within NIT campus.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="card h-100 p-3 shadow-sm">
                                    <div class="card-body">
                                        <i class="bi-house-door text-success mb-3" style="font-size: 2.5em;"></i>
                                        <h5 class="card-title">Out-Campus Accommodation</h5>
                                        <p class="card-text">Connect students with verified external hostel owners, facilitating booking and management.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="card h-100 p-3 shadow-sm">
                                    <div class="card-body">
                                        <i class="bi-shield-check text-info mb-3" style="font-size: 2.5em;"></i>
                                        <h5 class="card-title">Secure & Efficient</h5>
                                        <p class="card-text">Ensuring data security, easy access, and efficient record-keeping for all stakeholders.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section-padding section-bg" id="section_2">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6 col-12 mb-5 mb-lg-0">
                                <img src="home-picture/pic-3.jpg" class="custom-text-box-image img-fluid" alt="NIT Campus">
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="custom-text-box">
                                    <h2 class="mb-2">Our Story</h2>
                                    <h5 class="mb-3">National Institute of Transport</h5>
                                    <p class="mb-0">The National Institute of Transport (NIT) is a Public Higher Learning Institution established by NIT Act Cap 187 with the primary objective of providing Education and Training, conducting Research and Consultancy in the field of Logistics, Management and Transport Technology. The Institute is operating under the Ministry of Transport.</p>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="custom-text-box mb-lg-0">
                                            <h5 class="mb-3">Our Mission</h5>
                                            <ul class="custom-list mt-4">
                                                <li class="custom-list-item d-flex">
                                                    <i class="bi-check custom-text-box-icon me-2"></i>
                                                    To provide facilities for the study and training in the principles, procedures and techniques of transport operations, physical distribution and such other related subjects as the Council may decide from time to time
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section-padding" id="our-hostels">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-12 text-center mb-4">
                                <h2>Our Hostels</h2>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                <div class="custom-block-wrap">
                                    <img src="home-picture/pic-12.jpg" class="custom-block-image img-fluid" alt="Available Rooms">
                                    <div class="custom-block">
                                        <div class="custom-block-body">
                                            <h5 class="mb-3">Available Rooms</h5>
                                            <p>Check real-time availability of rooms in NIT hostels and external accommodations.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="custom-block-wrap">
                                    <img src="images/causes/african-woman-pouring-water-recipient-outdoors.jpg" class="custom-block-image img-fluid" alt="Pure drinking water">
                                    <div class="custom-block">
                                        <div class="custom-block-body">
                                            <h5 class="mb-3">Pure Drinking Water</h5>
                                            <p>Ensuring access to clean and safe drinking water for all residents.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                <div class="custom-block-wrap">
                                    <img src="home-picture/pic-1.jpg" class="custom-block-image img-fluid" alt="Construction Development">
                                    <div class="custom-block">
                                        <div class="custom-block-body">
                                            <h5 class="mb-3">Construction Development</h5>
                                            <p>Ongoing improvements and expansion of hostel facilities for better living.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="roles-section" id="roles">
                    <div class="container">
                        <h2>Who Does What?</h2>
                        <div class="roles-container">
                            <div class="role-card">
                                <i class="bi-person-badge me-2"></i>
                                <h3>NIT Warden</h3>
                                <p>Manages on-campus hostel allocations, student records, and general administration for NIT students.</p>
                            </div>
                            <div class="role-card">
                                <i class="bi-house me-2"></i>
                                <h3>Out Hostel Warden</h3>
                                <p>Manages properties, available rooms, bookings, and payments for private hostels listed on the system.</p>
                            </div>
                            <div class="role-card">
                                <i class="bi-mortarboard me-2"></i>
                                <h3>Student</h3>
                                <p>Applies for hostel rooms, manages personal details, and checks accommodation status.</p>
                            </div>
                        </div>
                    </div>
                </section>

            </main>

            <div class="site-footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <p class="copyright-text mb-0">Copyright © <?php echo date('Y'); ?> All Rights are Preserved.
                                Designed and developed by: NIT STUDENTS ACCOMMODATION SYSTEM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div> <div id="mySidenav" class="sidenav">
            <a href="javascript:void(0)" class="closebtn">&times;</a>
            <div class="sidenav-inner-content">
                <h2>Access Your Account</h2>
                <img src="logo/logo.png" alt="NIT Logo" class="img-fluid mb-4" style="max-width: 100px;">

                <?php if ($loginError): ?>
                    <div class="alert alert-danger"><?php echo $loginError; ?></div>
                <?php endif; ?>
                <?php if ($loginSuccess): ?>
                    <div class="alert alert-success"><?php echo $loginSuccess; ?></div>
                <?php endif; ?>

                <div class="login-form-container">
                    <form method="post" action="index.php"> <div class="form-group">
                            <label for="username_email">Username or Email:</label>
                            <input type="text" class="form-control" id="username_email" name="username_email" placeholder="Enter your username or email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" name="login" class="btn-login">Login</button>
                    </form>

                    <div class="text-center">
                        <p>Don't have an account?</p>
                        <a href="student-signup.php" class="btn btn-outline-primary btn-sm mb-2 d-block">Register as Student</a>
                        <a href="owner-signup.php" class="btn btn-outline-info btn-sm d-block">Register as Hostel Owner</a>
                        <p class="mt-3"><a href="#">Forgot Password?</a></p>
                    </div>
                </div>
            </div>
        </div>


        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/jquery.sticky.js"></script>
        <script src="assets/js/click-scroll.js"></script>
        <script src="assets/js/counter.js"></script>
        <script src="assets/js/custom.js"></script>
        <script>
            // JavaScript for the Sidenav (off-canvas menu)
            var sidenavWidth = "450px"; // Adjust as needed
            var mainContentMargin = "450px"; // Should match sidenavWidth

            function openNav() {
                document.getElementById("mySidenav").style.width = sidenavWidth;
                document.getElementById("main-content").style.marginRight = mainContentMargin;
                document.body.style.backgroundColor = "rgba(0,0,0,0.4)"; /* Darken background */
            }

            function closeNav() {
                document.getElementById("mySidenav").style.width = "0";
                document.getElementById("main-content").style.marginRight = "0";
                document.body.style.backgroundColor = "white"; /* Restore background */
            }

            $(document).ready(function() {
                // Attach click handlers to all elements with class 'custom-login-link'
                $('.custom-login-link').on('click', function(e) {
                    e.preventDefault(); // Prevent default link behavior
                    openNav();
                });

                // Attach click handler to the close button
                $('.closebtn').on('click', function(e) {
                    e.preventDefault();
                    closeNav();
                });

                // If there's an error/success message from login attempt, open the sidenav
                <?php if ($loginError || $loginSuccess): ?>
                    openNav();
                <?php endif; ?>
            });

            // Adjust sidenav width for smaller screens
            $(window).on('resize', function() {
                if ($(window).width() < 768) {
                    sidenavWidth = "100%";
                    mainContentMargin = "0"; // No push effect on small screens if sidenav is full width
                } else {
                    sidenavWidth = "450px";
                    mainContentMargin = "450px";
                }
                // If sidenav is open, re-apply the width/margin based on new screen size
                if (document.getElementById("mySidenav").style.width !== "0px") {
                     document.getElementById("mySidenav").style.width = sidenavWidth;
                     document.getElementById("main-content").style.marginRight = mainContentMargin;
                }
            });
            // Initial call to set correct width on load
            $(window).trigger('resize');

            // Handle session messages display
            // This part is already handled by PHP at the top, just ensure it's within the sidenav content
        </script>

    </body>
</html>