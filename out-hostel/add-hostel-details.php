<?php
    session_start();
    include('../includes/dbconn.php');
    include('../includes/check-login.php');
    check_login();
    $ai=$_SESSION['id'];
    if(isset($_POST['submit'])){
        $aid                    =$_SESSION['id'];
        $hostel_name            =$_POST['hostel_name'];
        $price                  =$_POST['price'];
        $hostel_restriction     =$_POST['hostel_restriction'];
        $hostel_description     =$_POST['hostel_description'];
        $location               =$_POST['location'];
        $total_rooms            =$_POST['total_rooms'];
        $length_from_institute  =$_POST['length_from_institute'];

        $upic           = $_FILES["hostel_picture"]["name"];
        $extension = substr($upic,strlen($upic)-4,strlen($upic));
        $allowed_extensions = array(".jpg","jpeg",".png");

        $sql=mysqli_query($mysqli, "SELECT hostel_name FROM out_hostel_details where hostel_name='$hostel_name'");
        $row_cnt=mysqli_num_rows($sql);
        if($row_cnt>0){
            echo"<script>alert('Hostel Name already exist!');</script>";
        } else {
            move_uploaded_file($_FILES['hostel_picture']['tmp_name'], 'uploads-hostel-picture/'.$upic);
            $query=mysqli_query($mysqli, "INSERT INTO out_hostel_details (owner_id,picture,hostel_name, total_rooms,price,hostel_restriction,location,length_from_institute,hostel_description) 
                VALUES('$aid','$upic','$hostel_name','$total_rooms','$price','$hostel_restriction','$location','$length_from_institute','$hostel_description')");
                echo"<script>alert('Hostel name has been added');
                    window.location.href='registered-hostel.php';
                </script>";
        }
    }
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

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
    <link href="../assets/extra-libs/c3/c3.min.css" rel="stylesheet">
    <link href="../assets/libs/chartist/dist/chartist.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../dist/css/style.min.css" rel="stylesheet">
    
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
            <?php include 'includes/navigation.php'?>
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
                <?php include 'includes/sidebar.php'?>
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                    <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Add Rooms</h4>
                        <div class="d-flex align-items-center">
                            <!-- <nav aria-label="breadcrumb">
                                
                            </nav> -->
                        </div>
                    </div>
                    
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <?php if(isset($_POST['submit']))
            { ?>
            <!-- <p style="color: red"><?php echo htmlentities($_SESSION['msg']); ?><?php echo htmlentities($_SESSION['msg']=""); ?></p> -->
            <?php } ?>

            <div class="container-fluid">

                <form method="POST" enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">hostel Name</h4>
                                        <div class="form-group">
                                            <input type="text" name="hostel_name" id="hostel_name" placeholder="Enter Hostel Name" required="required" class="form-control">
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Total Rooms</h4>
                                        <div class="form-group">
                                            <input type="number" name="total_rooms" id="total_rooms" placeholder="" required="required" class="form-control">
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Price (Tsh)</h4>
                                        <div class="form-group">
                                            <input type="number" name="price" id="price" placeholder="" required="required" class="form-control">
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Hostel Restriction</h4>
                                        <div class="form-group mb-4">
                                            <select class="custom-select mr-sm-2" id="hostel_restriction" name="hostel_restriction" required="required">
                                                <option selected disabled>Select one</option>
                                                <option value="Only Boys">Only Boys </option>
                                                <option value="Only Girls">Only Girls</option>
                                                <option value="Both Boys and Girls">Both Boys and Girls</option>
                                            </select>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Location</h4>
                                        <div class="form-group">
                                            <input type="text" name="location" id="location" placeholder="Location" required="required" class="form-control">
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Hostel Picture</h4>
                                        <div class="form-group">
                                            <input name="hostel_picture" id="" type="file" required="required" class="form-control">
                                            <span style="color: red;">Note: File format allowed are png, jpg, and jpeg</span>
                                        </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Length From Institute (KiloMetre or Metre)</h4>
                                        <div class="form-group">
                                            <input type="text" name="length_from_institute" id="length_from_institute" placeholder="Length from institute" required="required" class="form-control">
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-8">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Hostel Description</h4>
                                        <div class="form-group">
                                            <textarea rows="10" cols="10" name="hostel_description" id="hostel_description" placeholder="Type here ..................." required="required" class="form-control"></textarea>
                                        </div>
                                </div>
                            </div>
                        </div>



                    </div>
                

                        <div class="form-actions">
                            <div class="text-center">
                                <button type="submit" name="submit" class="btn btn-success">Insert</button>
                                <button type="reset" class="btn btn-danger">Reset</button>
                            </div>
                        </div>
                
                </form>


            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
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
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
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

</html>