<?php
    session_start();
    error_reporting();
    $conn = mysqli_connect("localhost", "root", "","nit_accomodation");
    if(isset($_POST['register'])){
        $fname          = $_POST['firstname'];
        $mname          = $_POST['middlename'];
        $lname          = $_POST['lastname'];
        $admission_no   = $_POST['admission_no'];
        $contact        = $_POST['contact'];
        $gender         = $_POST['gender'];
        $category       = $_POST['category'];
        $s_programme    = $_POST['programme_name'];
        $email          = $_POST['email'];
        $password       = $_POST['password'];
        $password       = md5($password); 

        $upic           = $_FILES["student_picture"]["name"];
        $extension = substr($upic,strlen($upic)-4,strlen($upic));
        $allowed_extensions = array(".jpg","jpeg",".png");


        if (empty($email) || empty($password) || empty($fname) || empty($mname) || empty($lname) || empty($gender) || 
            empty($category) || empty($s_programme) || empty($contact) || empty($admission_no)) {
            $_SESSION['error'] = "Please fill all fields";
        }else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $_SESSION['error'] = "Sorry! Invalid Email Format. Please Try Again";
        }else if (!in_array($extension,$allowed_extensions)) {
              $_SESSION['error'] = "Failed to Passport Size, Invalid File format. PNG, JPG nad JPEG files format are allowed";
        }else{
            $check_email = mysqli_query($conn, "SELECT * FROM userregistration WHERE email = '$email'");
            if (mysqli_num_rows($check_email) > 0) {
                $_SESSION['error'] = "Sorry! Email Entered is already taken. Please Try another";
            }else{
                move_uploaded_file($_FILES['student_picture']['tmp_name'], 'uploads-photo/'.$upic);
                $insert = mysqli_query($conn, "INSERT INTO userregistration(firstName,middleName,lastName,regNo, profile_photo,contactNo,gender,email,password,category,programme_name) VALUES 
                    ('$fname','$mname', '$lname','$admission_no', '$upic','$contact', '$gender', '$email', '$password', '$category','$s_programme')");
                if ($insert) {
                    $_SESSION['success'] = "Successfully registered. Please Login here";
                    header("location: index.php");
                }else{
                    $_SESSION['error'] = "Something Went Wrong. please Try Again";
                    header("location: index.php");
                }
            }
        }
   }
?>
<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="logo/logo.jpg">
    <title>NIT Student Accomodation System</title>
    <!-- Custom CSS -->
    <style>
      .error{
        color: red;
      }
      .success{
        color: green;
      }
    </style>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">

    <link href="../assets/css/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/index.css" rel="stylesheet">
    <link href="../dist/css/style.min.css" rel="stylesheet">

    <script type="text/javascript">
    function valid() {
    if(document.registration.password.value!= document.registration.cpassword.value){
        alert("Password and Re-Type Password Field do not match  !!");
    document.registration.cpassword.focus();
    return false;
        }
    return true;
        }
    </script>

</head>

<!-- By CodeAstro - codeastro.com -->
<body>

        <nav class="navbar navbar-expand-lg bg-light shadow-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="logo/logo.png" class="logo img-fluid" alt="Kind Heart Charity">
                    <span>
                        <span style="text-transform:uppercase;"> NIT student accomodation system</span>
                        <!-- <small >Education Is Not A Way of Escaping Poverty, <br>
                        It Is A Way Of Fighting It</small> -->
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link " href="../admin/index.php">NIT Warden Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " href="../out-hostel/index.php">Out Hostel Warden Login</a>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </nav>
    <div class="main-wrapper" style="margin-top: -110px;">
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <!-- <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div> -->
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <!-- By CodeAstro - codeastro.com -->
        <!-- ============================================================== -->
        <!-- register box.scss -->
        <!-- ============================================================== -->
        <div class="auth-wrapper d-flex no-block justify-content-center align-items-center position-relative"
            >
            <div class="auth-box row" style="width: 100%;"> 
                <div class="col-lg-12 col-md-12 bg-white" >
                    <div class="p-3">
                        <div class="text-center">
                            <img src="logo/logo.jpg" width="70" alt="wrapkit">
                        </div>
                        <h2 class="mt-3 text-center">Student Registration</h2>
                        
                        <form class="mt-4" method="POST" enctype="multipart/form-data">
                            <?php  
                                if (isset($_SESSION['error'])) {
                                    echo "
                                         <div class='alert alert-danger' role='alert'>
                                            ".$_SESSION['error']."
                                         </div>
                                      ";

                                   unset($_SESSION['error']);
                                }
                            ?>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="uname">First Name</label>
                                        <input class="form-control" name="firstname" id="firstname" type="text"
                                            placeholder="Enter your Firstname" >
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="uname">Middle Name</label>
                                        <input class="form-control" name="middlename" id="middlename" type="text"
                                            placeholder="Enter your Middlename" >
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="text-dark" for="uname">Last Name</label>
                                            <input class="form-control" name="lastname" id="lastname" type="text"
                                                placeholder="Enter your Lastname" >
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="text-dark" for="uname">Registration No# / Admission No#</label>
                                            <input class="form-control" name="admission_no" id="admission_no" type="text"
                                                placeholder="Eg. NIT/BCICT/2000/2222 OR NIT/BD/2000/1233" >
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-dark" for="uname">Passport Size</label>
                                            <input class="form-control" name="student_picture" id="" type="file">
                                            <span style="color: red;">Note: File format allowed are png, jpg, and jpeg</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="uname">Contact Number</label>
                                        <input class="form-control" name="contact" id="contact" type="number"
                                            placeholder="Eg. 255689099009" >
                                        <span id="message"></span>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group ">
                                        <label class="text-dark" for="uname">Gender</label>
                                        <select class="form-control" name="gender" required >
                                            <option selected disabled> ~~ Select one ~~ </option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group ">
                                        <label class="text-dark" for="uname">Category</label>
                                        <select class="form-control" name="category" required >
                                            <option selected disabled> ~~ Select one ~~ </option>
                                            <option value="Degree">Degree</option>
                                            <option value="Diploma">Diploma</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="uname">Selected Programme</label>
                                        <input class="form-control" name="programme_name" id="programme_name" type="text"
                                            placeholder="Eg. Basic Technician Certificate in Computing and Communication Technology" >
                                    </div>
                                </div>
                            </div>
                                <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="uname">Email</label>
                                        <input class="form-control" name="email" id="uname" type="email"
                                            placeholder="Enter your email" >
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="pwd">Password</label>
                                        <input class="form-control" name="password" id="pwd" type="password"
                                            placeholder="Enter your password" >
                                    </div>
                                </div>
                            </div>
                                <div class="col-lg-12 text-center">
                                    <button type="submit" name="register" id="submit-btn" class="btn btn-block btn-dark">Register</button>
                                </div>
                                <div class="col-lg-12 mt-5">
                                    <a href="index.php"  class="text-info">You already have Account ? Login Here</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- By CodeAstro - codeastro.com -->
        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- All Required js -->
    <!-- ============================================================== -->
    <script src="assets/libs/jquery/dist/jquery.min.js "></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="assets/libs/popper.js/dist/umd/popper.min.js "></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.min.js "></script>
    <!-- ============================================================== -->
    <!-- This page plugin js -->
    <!-- ============================================================== -->
    <script>
        $(".preloader ").fadeOut();
    </script>
</body>

</html>
<script>
      document.addEventListener('DOMContentLoaded', function() {
          const phoneInput = document.getElementById('contact');
          const submitbtn  = document.getElementById('submit-btn');
          const message = document.getElementById('message');

          phoneInput.addEventListener('input', function() {
              const phone = phoneInput.value;
              const msg   = CheckPhonevalidity(phone);

              displayMessage(msg);
              submitbutton(msg);
          });

          //document.addEventListener("keyup", function() {
            //let name = fname.value.trim();

            

          //})
          function CheckPhonevalidity(phone){
              const pattern = /^(?:255)[6,7][^36, 2][0-9]{7}$/;
              let msg = 'invalid';
              if (phone.length > 0) {
                  if (pattern.test(phone)) {
                      msg = 'valid';
                  }else{
                      msg = 'invalid';
                  }
              }else{
                msg = "";
              }

              return msg;
          }

          function displayMessage(msg){
              message.textContent = `Phone number is ${msg}`;
              message.className = '';

              if (msg === 'valid') {
                  message.classList.add('success');
              }else if (msg === 'invalid') {
                  message.classList.add('error');
              }
          }

          function submitbutton(msg){
              submitbtn.disabled = (msg !== 'valid');
          }
      })
    </script>