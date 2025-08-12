<?php
    session_start();
    include('../includes/dbconn.php');
    include('../includes/check-login.php');
    check_login();

    $restrict = $_GET['hostel_res'];
    if(isset($_POST['submit'])){
        $roomno             = $_POST['room'];
        $total_booked       = $_POST['total_booked'];
        $stayfrom           = $_POST['stayf'];
        $duration           = $_POST['duration'];
        $programme          = $_POST['programme'];
        $category           = $_POST['category'];
        $regno              = $_POST['regno'];
        $fname              = $_POST['fname'];
        $mname              = $_POST['mname'];
        $lname              = $_POST['lname'];
        $gender             = $_POST['gender'];
        $contactno          = $_POST['contact'];
        $emailid            = $_POST['email'];
        $gurname            = $_POST['gname'];
        $gurrelation        = $_POST['grelation'];
        $gurcntno           = $_POST['gcontact'];
        $caddress           = $_POST['address'];
        $ccity              = $_POST['city'];
        $cpincode           = $_POST['pincode'];
        $paddress           = $_POST['paddress'];
        $pcity              = $_POST['pcity'];
        $ppincode           = $_POST['ppincode'];

        if ($duration == 1) {
            $select_room = mysqli_query($mysqli, "SELECT * FROM rooms WHERE room_no = '$roomno'");
            $rom = mysqli_fetch_assoc($select_room);

            $new = 'Four Month';
            $seater = $rom['seater'];
            $feespm = $duration * $rom['fees'];
            $total_price = $total_booked * $feespm;

            if ($rom['remaining_seater'] < $total_booked) {
                echo"<script>alert('Remaining Seat is less than you requested seat');
                        window.location.href='nit-rooms-lists.php';
                    </script>";
            }else{

                $remain_seater = $seater - $total_booked;
                //update remaining seater
                mysqli_query($mysqli, "UPDATE rooms SET remaining_seater = '$remain_seater' WHERE room_no = '$roomno'"); 


                $query=mysqli_query($mysqli, "INSERT into  registration
            (roomno,seater,feespm,total_price_after_book_room,total_booked,stayfrom,duration,programme_name,category,regno,firstName,middleName,lastName,gender,contactno,emailid,guardianName,guardianRelation,guardianContactno,corresAddress,corresCIty,corresPincode,pmntAddress,pmntCity,pmntPincode) values('$roomno','$seater','$feespm','$total_price','$total_booked','$stayfrom','$new','$programme','$category','$regno','$fname','$mname','$lname','$gender','$contactno','$emailid','$gurname','$gurrelation','$gurcntno','$caddress','$ccity','$cpincode','$paddress','$pcity','$ppincode')");
            echo"<script>alert('Requested Student Has Been Registered!');
                window.location.href='room-details.php';
            </script>";
            }
        }

        else{
            $select_room = mysqli_query($mysqli, "SELECT * FROM rooms WHERE room_no = '$roomno'");
            $rom = mysqli_fetch_assoc($select_room);

            $new = 'Eight Month';
            $seater = $rom['seater'];
            $feespm = $duration * $rom['fees'];
            $total_price = $total_booked * $feespm;

            if ($rom['remaining_seater'] < $total_booked) {
                echo"<script>alert('Remaining Seat is less than you requested seat');
                        window.location.href='nit-rooms-lists.php';
                    </script>";
            }else{

                $remain_seater = $seater - $total_booked;
                //update remaining seater
                mysqli_query($mysqli, "UPDATE rooms SET remaining_seater = '$remain_seater' WHERE room_no = '$roomno'"); 


                $query=mysqli_query($mysqli, "INSERT into  registration
            (roomno,seater,feespm,total_price_after_book_room,total_booked,stayfrom,duration,programme_name,category,regno,firstName,middleName,lastName,gender,contactno,emailid,guardianName,guardianRelation,guardianContactno,corresAddress,corresCIty,corresPincode,pmntAddress,pmntCity,pmntPincode) values('$roomno','$seater','$feespm','$total_price','$total_booked','$stayfrom','$new','$programme','$category','$regno','$fname','$mname','$lname','$gender','$contactno','$emailid','$gurname','$gurrelation','$gurcntno','$caddress','$ccity','$cpincode','$paddress','$pcity','$ppincode')");
            echo"<script>alert('Requested Student Has Been Registered!');
                window.location.href='room-details.php';
            </script>";
            }
        }
    }
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<!-- By CodeAstro - codeastro.com -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon"  href="../logo/logo.jpg">
    <title>NIT Student Accomodation System</title>
    <!-- Custom CSS -->
    <link href="../assets/extra-libs/c3/c3.min.css" rel="stylesheet">
    <link href="../assets/libs/chartist/dist/chartist.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../dist/css/style.min.css" rel="stylesheet">

    <script>
    function getSeater(val) {
        $.ajax({
        type: "POST",
        url: "get-seater.php",
        data:'roomid='+val,
        success: function(data){
        //alert(data);
        $('#seater').val(data);
        }
        });

        $.ajax({
        type: "POST",
        url: "get-seater.php",
        data:'rid='+val,
        success: function(data){
        //alert(data);
        $('#fpm').val(data);
        }
        });

        $.ajax({
        type: "POST",
        url: "get-seater.php",
        data:'sfpm='+val,
        success: function(data){
        //alert(data);
        $('#sfpm').val(data);
        }
        });

        $.ajax({
        type: "POST",
        url: "get-seater.php",
        data:'remain='+val,
        success: function(data){
        //alert(data);
        $('#remain').val(data);
        }
        });
    }
    </script>


    <!-- By CodeAstro - codeastro.com -->
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin6">
            <?php include '../includes/student-navigation.php'?>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar" data-sidebarbg="skin6">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar" data-sidebarbg="skin6">
                <?php include '../includes/student-sidebar.php'?>
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ===========================================onBlur="checkAvailability()"=================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                
                <?php

                    $uid=$_SESSION['login'];

                    $check = mysqli_query($mysqli, "SELECT * FROM rooms WHERE restriction = '$restrict' ");
                    if (mysqli_num_rows($check) > 0) {


                    $stmt=$mysqli->prepare("SELECT emailid FROM registration WHERE emailid=? ");
                    $stmt->bind_param('s',$uid);
                    $stmt->execute();
                    $stmt -> bind_result($email);
                    $rs=$stmt->fetch();
                    $stmt->close();

                    if(!$rs){ ?>
                        <form method="POST">
                
                


                <div class="col-7 align-self-center">
                        <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Hostel Bookings</h4>
                    </div>

                
                <div class="row">


                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Room Number</h4>
                                    <div class="form-group mb-4">
                                        <select class="custom-select mr-sm-2" name="room" id="room" onChange="getSeater(this.value);"  required id="inlineFormCustomSelect">
                                            <option selected>Select...</option>
                                            <?php 
                                            $query = mysqli_query($mysqli, "SELECT * FROM rooms WHERE remaining_seater > 0 AND restriction = '$restrict'");
                                            mysqli_num_rows($query);
                                            while($row = mysqli_fetch_assoc($query))
                                            {
                                            ?>
                                            <option value="<?php echo $row['room_no'];?>"> <?php echo $row['room_no'];?></option>
                                            <?php } ?>
                                        </select>
                                        <span id="room-availability-status" style="font-size:12px;"></span>
                                    </div>
                              
                            </div>
                        </div>
                    </div>
<!-- By CodeAstro - codeastro.com -->
                
 
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Start Date</h4>
                                    <div class="form-group">
                                        <input type="date" name="stayf" id="stayf" class="form-control" required>
                                    </div>
                                
                            </div>
                        </div>
                    </div>



                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Seater</h4>
                                    <div class="form-group">
                                        <input type="text" id="seater" name=""  disabled placeholder="Enter Seater No." required class="form-control">
                                    </div>
                            </div>
                        </div>
                    </div>

                       <div class="col-sm-12 col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">remain seat</h4>
                                    <div class="form-group">
                                        <input type="text" id="remain" name="" disabled required class="form-control">
                                    </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Total Fees Per one semister</h4>
                                    <div class="form-group">
                                        <input type="text" name="" id="fpm" disabled placeholder="Your total fees" class="form-control">
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Total Fees Per two semister</h4>
                                    <div class="form-group">
                                        <input type="text" name="" id="sfpm" disabled placeholder="Your total fees" class="form-control">
                                    </div>
                            </div>
                        </div>
                    </div>


                    
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Total Duration</h4>
                                    <div class="form-group mb-4">
                                        <select class="custom-select mr-sm-2" id="duration" name="duration">
                                            <option selected>Choose...</option>
                                            <option value="1">Four Month</option>
                                            <option value="2">Eight Month</option>
                                        </select>
                                    </div>
                              
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Total Number of Seat you want</h4>
                                    <div class="form-group">
                                        <input type="number" name="total_booked" id="total_booked"  placeholder="" class="form-control">
                                    </div>
                            </div>
                        </div>
                    </div>

                  
                
                </div>

                <h4 class="card-title mt-5">Student's Personal Information</h4>

                <div class="row">

                <?php   
                $aid=$_SESSION['id'];
                    $ret=mysqli_query($mysqli, "SELECT * FROM userregistration WHERE id='$aid'");
                    mysqli_num_rows($ret);
                    while($row=mysqli_fetch_assoc($ret))
                    {
                        ?>
                
                    <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Registration Number</h4>
                                        <div class="form-group">
                                            <input type="text" name="regno" id="regno" value="<?php echo $row['regNo'];?>" class="form-control" readonly>
                                        </div>
                                </div>
                            </div>
                        </div>


                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">First Name</h4>
                                    <div class="form-group">
                                        <input type="text" name="fname" id="fname" value="<?php echo $row['firstName'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Middle Name</h4>
                                    <div class="form-group">
                                        <input type="text" name="mname" id="mname" value="<?php echo $row['middleName'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Last Name</h4>
                                    <div class="form-group">
                                        <input type="text" name="lname" id="lname" value="<?php echo $row['lastName'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Email</h4>
                                    <div class="form-group">
                                        <input type="email" name="email" id="email" value="<?php echo $row['email'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Gender</h4>
                                    <div class="form-group">
                                        <input type="text" name="gender" id="gender" value="<?php echo $row['gender'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Contact Number</h4>
                                    <div class="form-group">
                                        <input type="number" name="contact" id="contact" value="<?php echo $row['contactNo'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">category</h4>
                                    <div class="form-group">
                                        <input type="text" name="category" id="category" value="<?php echo $row['category'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-5">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Programme</h4>
                                    <div class="form-group">
                                        <input type="text" name="programme" id="programme" value="<?php echo $row['programme_name'];?>" class="form-control" readonly>
                                    </div>
                            </div>
                        </div>
                    </div>

                    <?php }?>    
                </div>

                <h4 class="card-title mt-5">Guardian's Information</h4>

                    <div class="row">
                    
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Guardian Name</h4>
                                        <div class="form-group">
                                            <input type="text" name="gname" id="gname" class="form-control" placeholder="Enter Guardian's Name" required>
                                        </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Relation</h4>
                                        <div class="form-group">
                                            <input type="text" name="grelation" id="grelation" required class="form-control" placeholder="Student's Relation with Guardian">
                                        </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Contact Number</h4>
                                        <div class="form-group">
                                            <input type="text" name="gcontact" id="gcontact" required class="form-control" placeholder="Enter Guardian's Contact No.">
                                        </div>
                                </div>
                            </div>
                        </div>
                    
                    </div>

                    <h4 class="card-title mt-5">Current Address Information</h4>

                    <div class="row">
                    
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Address</h4>
                                        <div class="form-group">
                                            <input type="text" name="address" id="address" class="form-control" placeholder="Enter Address" required>
                                        </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">City</h4>
                                        <div class="form-group">
                                            <input type="text" name="city" id="city" class="form-control" placeholder="Enter City Name" required>
                                        </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Postal Code</h4>
                                        <div class="form-group">
                                            <input type="text" name="pincode" id="pincode" class="form-control" placeholder="Enter Postal Code" required>
                                        </div>
                                </div>
                            </div>
                        </div>

                    
                    </div>


                    <h4 class="card-title mt-5">Permanent Address Information</h4>


                    <div class="row">
                    
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-subtitle"><code>Ignore this CHECK BOX if you have different permanent address</code> </h6>
                                    <fieldset class="checkbox">
                                        <label>
                                            <input type="checkbox" value="1" name="adcheck"> My permanent address is same as above!
                                        </label>
                                    </fieldset>
                                   
                                </div>
                            </div>
                        </div>
                        
                    
                    </div>

                    
                    <h5 class="card-title mt-5">Please fill up the form "ONLY IF" you've different permanent address!</h5>


                    <div class="row">

                    
                    <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Address</h4>
                                        <div class="form-group">
                                            <input type="text" name="paddress" id="paddress" class="form-control" placeholder="Enter Address" required>
                                        </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">City</h4>
                                        <div class="form-group">
                                            <input type="text" name="pcity" id="pcity" class="form-control" placeholder="Enter City Name" required>
                                        </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Postal Code</h4>
                                        <div class="form-group">
                                            <input type="text" name="ppincode" id="ppincode" class="form-control" placeholder="Enter Postal Code" required>
                                        </div>
                                </div>
                            </div>
                        </div>
                    
                    
                    </div>


                    <div class="form-actions">
                        <div class="text-center">
                            <button type="submit" name="submit" class="btn btn-success">Submit</button>
                            <button type="reset" class="btn btn-dark">Reset</button>
                        </div>
                    </div>

                
                </form>
                    <?php }
                    else{
                        ?>
                        <div class="alert alert-primary alert-dismissible bg-danger text-white border-0 fade show" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                                <strong>Info: </strong> You have already booked a hostel!
                        </div>
                        <?php
                    }}else{
                        ?>
                        <div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                                <strong>Sorry: </strong> There is no room Uploaded yet for your choosen Gender/Sex [ <?= $restrict?> ]
                        </div>
                        <?php
                    }            
                ?>  
                

            </div>
            <!-- footer -->
            <!-- ============================================================== -->
            <?php include '../includes/footer.php' ?>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- apps -->
    <!-- apps -->
    <script src="../dist/js/app-style-switcher.js"></script>
    <script src="../dist/js/feather.min.js"></script>
    <script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="../dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="../dist/js/custom.min.js"></script>
    <!--This page JavaScript -->
    <script src="../assets/extra-libs/c3/d3.min.js"></script>
    <script src="../assets/extra-libs/c3/c3.min.js"></script>
    <script src="../assets/libs/chartist/dist/chartist.min.js"></script>
    <script src="../assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <script src="../dist/js/pages/dashboards/dashboard1.min.js"></script>


</body>

<!-- Custom Ft. Script Lines -->
<script type="text/javascript">
	$(document).ready(function(){
        $('input[type="checkbox"]').click(function(){
            if($(this).prop("checked") == true){
                $('#paddress').val( $('#address').val() );
                $('#pcity').val( $('#city').val() );
                $('#ppincode').val( $('#pincode').val() );
            } 
            
        });
    });
    </script>
    
    <script>
        function checkAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
        url: "check-availability.php",
        data:'roomno='+$("#room").val(),
        type: "POST",
        success:function(data){
            $("#room-availability-status").html(data);
            $("#loaderIcon").hide();
        },
            error:function (){}
            });
        }
    </script>


    <script type="text/javascript">

    $(document).ready(function() {
        $('#duration').keyup(function(){
            var fetch_dbid = $(this).val();
            $.ajax({
            type:'POST',
            url :"ins-amt.php?action=userid",
            data :{userinfo:fetch_dbid},
            success:function(data){
            $('.result').val(data);
            }
            });
            

    })});
    </script>

</html>