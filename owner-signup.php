<?php
    session_start();
    error_reporting(0);
    // Correct path for dbconn.php relative to owner-signup.php
    include('includes/dbconn.php'); // Assuming owner-signup.php is in the root, if not adjust path
    $conn = $mysqli; // Use the connection from dbconn.php

    if(isset($_POST['register'])){
        $fname         = $_POST['firstname'];
        $mname         = $_POST['middlename'];
        $lname         = $_POST['lastname'];
        $contact       = $_POST['contact'];
        $gender        = $_POST['gender'];
        $email         = $_POST['email'];
        $password      = $_POST['password'];
        $password      = md5($password);

        if (empty($email) || empty($password) || empty($fname) || empty($mname) || empty($lname) || empty($gender) ||
            empty($contact)) {
            $_SESSION['error'] = "Please fill all fields";
            header("location: owner-signup.php"); // Redirect back to this page
            exit();
        } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $_SESSION['error'] = "Sorry! Invalid Email Format. Please Try Again";
            header("location: owner-signup.php");
            exit();
        } else {
            $check_email_query = $conn->prepare("SELECT * FROM out_hostel_owner WHERE email = ?");
            $check_email_query->bind_param('s', $email);
            $check_email_query->execute();
            $check_email_query->store_result();

            if ($check_email_query->num_rows > 0) {
                $_SESSION['error'] = "Sorry! Email Entered is already taken. Please Try another";
                header("location: owner-signup.php");
                exit();
            } else {
                $insert_query = $conn->prepare("INSERT INTO out_hostel_owner(firstname,middlename,lastname,phone,gender,email,password) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $insert_query->bind_param('sssssss', $fname, $mname, $lname, $contact, $gender, $email, $password);
                $insert = $insert_query->execute();

                if ($insert) {
                    $_SESSION['success_registration'] = "Successfully registered as Hostel Owner. Please Login here.";
                    header("location: index.php"); // Redirect to homepage
                    exit();
                } else {
                    $_SESSION['error'] = "Something Went Wrong. Please Try Again: " . $conn->error;
                    header("location: owner-signup.php");
                    exit();
                }
            }
            $check_email_query->close();
            $insert_query->close();
        }
    }
?>
<!DOCTYPE html>
<html dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="logo/logo.jpg">
    <title>NIT Student Accomodation System - Hostel Warden Registration</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/index.css" rel="stylesheet"> <link href="dist/css/style.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f8ff; /* Light background */
        }
        .auth-box {
            max-width: 700px; /* Adjust width as needed */
            margin: 20px auto;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .error{ color: red; }
        .success{ color: green; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="auth-wrapper d-flex no-block justify-content-center align-items-center position-relative">
            <div class="auth-box row">
                <div class="col-lg-12 col-md-12 bg-white">
                    <div class="p-3">
                        <div class="text-center">
                            <img src="logo/logo.jpg" width="70" alt="NIT Logo">
                        </div>
                        <h2 class="mt-3 text-center">Hostel Warden Registration</h2>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger" role="alert"><?php echo $_SESSION['error']; ?></div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success" role="alert"><?php echo $_SESSION['success']; ?></div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <form class="mt-4" method="POST" name="registration" onsubmit="return valid();">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="firstname">First Name</label>
                                        <input class="form-control" name="firstname" id="firstname" type="text" placeholder="Enter your Firstname" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="middlename">Middle Name</label>
                                        <input class="form-control" name="middlename" id="middlename" type="text" placeholder="Enter your Middlename" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="lastname">Last Name</label>
                                        <input class="form-control" name="lastname" id="lastname" type="text" placeholder="Enter your Lastname" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="contact">Contact Number</label>
                                        <input class="form-control" name="contact" id="contact" type="text" placeholder="Eg. 255689099009" required>
                                        <span id="message"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group ">
                                        <label class="text-dark" for="gender">Gender</label>
                                        <select class="form-control" name="gender" required>
                                            <option selected disabled> ~~ Select one ~~ </option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="email">Email</label>
                                        <input class="form-control" name="email" id="email" type="email" placeholder="Enter your email" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="password">Password</label>
                                        <input class="form-control" name="password" id="password" type="password" placeholder="Enter your password" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 text-center">
                                    <button type="submit" name="register" id="submit-btn" class="btn btn-block btn-dark mt-3">Register</button>
                                </div>
                                <div class="col-lg-12 mt-4 text-center">
                                    <p>Already have an account? <a href="index.php" class="text-info">Login Here</a></p>
                                    <p><a href="index.php" class="text-info">Back To Home</a></p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('contact');
            const submitBtn = document.getElementById('submit-btn');
            const message = document.getElementById('message');

            function CheckPhonevalidity(phone){
                const pattern = /^(?:255)[6,7][0-9]{8}$/; // Corrected pattern for common Tanzanian numbers
                let msg = 'invalid';
                if (phone.length > 0) {
                    if (pattern.test(phone)) {
                        msg = 'valid';
                    } else {
                        msg = 'invalid';
                    }
                } else {
                    msg = "";
                }
                return msg;
            }

            function displayMessage(msg){
                message.textContent = `Phone number is ${msg}`;
                message.className = '';
                if (msg === 'valid') {
                    message.classList.add('success');
                } else if (msg === 'invalid') {
                    message.classList.add('error');
                }
            }

            function submitbutton(msg){
                submitBtn.disabled = (msg !== 'valid');
            }

            // Initial check on load if there's any pre-filled value
            displayMessage(CheckPhonevalidity(phoneInput.value));
            submitbutton(CheckPhonevalidity(phoneInput.value));

            phoneInput.addEventListener('input', function() {
                const phone = phoneInput.value;
                const msg = CheckPhonevalidity(phone);
                displayMessage(msg);
                submitbutton(msg);
            });
        });

        // This function needs to be global or attached properly if used with onsubmit
        function valid() {
            if(document.registration.password.value != document.registration.cpassword.value){ // Assuming you have a cpassword field for confirmation
                alert("Password and Re-Type Password Field do not match !!");
                document.registration.cpassword.focus();
                return false;
            }
            return true;
        }
    </script>
</body>
</html>