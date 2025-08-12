<?php
    session_start();
    include('../includes/dbconn.php');
    include('../includes/check-login.php');
    check_login();

    $id=$_GET['id'];
    if (isset($_POST['update'])) {
        $status = $_POST['status'];
        $upd = mysqli_query($mysqli, "UPDATE out_hostel_rooms_booking SET status = '$status' WHERE id = '$id'");
        if ($upd) {
            echo "<script>alert('Status Has been updated successfully');</script>";
        }else{
            echo "<script>alert('Something Went Wrong');</script>";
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
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
    <title>Hostel Management System</title>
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
                    <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Full Details</h4>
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
            <div class="container-fluid">

                <!--Table Column -->
                
                <div class="card">
                 
                 <div class="card-body">
                 
                    <div class="row">
                    
                    <div class="table-responsive">
                                  <table id="zctb" class="table table-striped table-bordered no-wrap">

                                      <tbody>

                                      <?php	
                                      
                                      $id=$_GET['id'];
                                        $ret="SELECT * from out_hostel_rooms_booking, out_hostel_details where out_hostel_rooms_booking.owner_id = out_hostel_details.owner_id AND out_hostel_rooms_booking.id=?";
                                        $stmt= $mysqli->prepare($ret) ;
                                    $stmt->bind_param('i',$id);
                                    $stmt->execute() ;//ok
                                    $res=$stmt->get_result();
                                    //$cnt=1;
                                    while($row=$res->fetch_object())
                                    {
                                              ?>
                                        

                                          <tr>
                                                <td colspan="3" style="font-weight: bold;">Date & Time of Registration: <?php echo $row->postingDate;?></td>
                                                
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold;">Hostel Name</td>
                                                <td><?= $row->hostel_name?></td>
                                                <td style="font-weight: bold;">Hostel Restriction</td>
                                                <td><?= $row->hostel_restriction?></td>
                                                <td style="font-weight: bold;">Location </td>
                                                <td><?= $row->location .", its about ". $row->length_from_institute . ' Length'?></td>
                                            </tr>

                                            <tr>

                                            <td style="font-weight: bold;">Room no :</td>
                                            <td><?php echo $row->room_no;?></td>

                                            <td style="font-weight: bold;">Starting Date :</td>
                                            <td><?php echo $row->stayfrom;?></td>

                                            <td style="font-weight: bold;">Booked Seat :</td>
                                            <td><?php echo $row->seater_quantity;?></td>
                                            <!-- By CodeAstro - codeastro.com -->

                                            </tr>

                                            <tr>

                                            <td style="font-weight: bold;">Duration:</td>
                                            <td><?php echo $row->time_duration;?></td>

                                            <td style="font-weight: bold;">Fees Per <?php echo $row->time_duration;?> :</td>
                                            <td>Tsh: <?php echo number_format($row->total_price,2);?></td>
                                            </tr>

                                            <tr>
                                            <td colspan="6">Total Fees (Tsh): <?php echo number_format($row->total_price,2);?>
                                            </td>
                                            </tr>


                                            <tr>
                                            <td style="font-weight: bold;">Full Name :</td>
                                            <td><?php echo $row->user_firstname;?> <?php echo $row->user_lastname;?></td>
                                            <td style="font-weight: bold;">Email Address:</td>
                                            <td><?php echo $row->user_email;?></td>
                                            <td style="font-weight: bold;">Student Contact :</td>
                                            <td><?php echo $row->user_contact;?></td>
                                            </tr>


                                            <tr>
                                            <td style="font-weight: bold;">Guardian Name :</td>
                                            <td><?php echo $row->guardianName;?></td>
                                            <td style="font-weight: bold;">Guardian Relation :</td>
                                            <td><?php echo $row->guardianRelation;?></td>
                                            <td style="font-weight: bold;">Current Address :</td>
                                            <td><?php echo $row->corresAddress;?></td>
                                            </tr>

                                            <tr>
                                            <td style="font-weight: bold;">Guardian Contact No. :</td>
                                            <td colspan="6"><?php echo $row->guardianContactno;?></td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold;"> Hostel's Owner Status</td>
                                                <td colspan="5"><?php echo $row->status;?> </td>
                                            </tr>
                                            <tr>
                                                
                                                    <?php
                                                    if ($row->status == 'pending') {
                                                      ?>   
                                                    <form method="POST">
                                                        <td colspan="6">
                                                        <select class="custom-select mr-sm-2" name="status">
                                                            <option selected disabled>select</option>
                                                            <option value="comfirmed">Comfirmed</option>
                                                            <option value="rejected">Rejected</option>
                                                        </select><br><br>
                                                        <center><button type="submit" class="btn btn-success" name="update">Update</button></center>
                                                        </td>
                                                    </form>
                                                      <?php  
                                                    }else{

                                                        echo "<td colspan='6'><p style='color: red'> Application has been already updated</p></td>";
                                                    }
                                                     ?> 
                                                
                                            </tr>


                                          


                                          <?php } ?>

                                      </tbody>
                                  </table>
                                 
                              </div>
                    
                    
                    </div>
                 
                 
                 </div>
               
               
               </div>

              <!-- Table column end -->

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