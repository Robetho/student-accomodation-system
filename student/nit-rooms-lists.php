<?php
session_start();
ini_set('display_errors', 1); // Enable error display for development
ini_set('display_startup_errors', 1); // Enable startup error display
error_reporting(E_ALL); // Report all types of errors

include('../includes/dbconn.php'); // Assumes this file establishes the $mysqli connection
include('../includes/check-login.php');
check_login(); // This function should redirect if the user is not logged in

// --- Start: Database Query for User's Gender ---
$gender = null; // Initialize gender variable
$available_rooms_count = 0; // Initialize room count

// Debugging: Check if $mysqli connection is established


// Check if user is logged in (session 'login' should exist from check_login())
if (isset($_SESSION['login'])) {
    $uid = $_SESSION['login']; // The email of the logged-in user
    //echo "<p style='color: blue;'>Debugging: Logged-in user email (UID): " . htmlspecialchars($uid) . "</p>";

    // Prepare the SQL statement to select the gender from the userregistration table
    if ($stmt_gender = $mysqli->prepare("SELECT gender FROM userregistration WHERE email = ?")) {
        $stmt_gender->bind_param('s', $uid);
        $stmt_gender->execute();
        $result_gender = $stmt_gender->get_result();

        if ($result_gender->num_rows > 0) {
            $user = $result_gender->fetch_assoc();
            $gender = $user['gender']; // Get the gender
           // echo "<p style='color: blue;'>Debugging: User Gender: " . htmlspecialchars($gender) . "</p>";

            // Now, fetch the count of available rooms based on gender
            $hostel_restriction = '';
            if ($gender === 'Male') {
                $hostel_restriction = 'Boys Only';
            } elseif ($gender === 'Female') {
                $hostel_restriction = 'Girls Only';
            } else {
                 //echo "<p style='color: orange;'>Warning: User gender is not Male or Female, or is null. Cannot determine hostel type.</p>";
            }

            if (!empty($hostel_restriction)) {
                // Prepare statement to count rooms with remaining_seater > 0 for the specific gender
                if ($stmt_rooms = $mysqli->prepare("SELECT COUNT(*) AS available_count FROM rooms WHERE restriction = ? AND remaining_seater > 0")) {
                    $stmt_rooms->bind_param('s', $hostel_restriction);
                    $stmt_rooms->execute();
                    $result_rooms = $stmt_rooms->get_result();
                    $room_data = $result_rooms->fetch_assoc(); // $room_data now holds the count
                    $available_rooms_count = $room_data['available_count'];

                    $stmt_rooms->close();
                } else {
                    //echo "<p style='color: red;'>Error: Failed to prepare statement for room count: " . htmlspecialchars($mysqli->error) . "</p>";
                    error_log("Failed to prepare statement for room count: " . $mysqli->error);
                }
            }


        } else {
            //echo "<p style='color: red;'>Error: User with email '$uid' not found in userregistration table for dashboard display.</p>";
            error_log("User with email '$uid' not found in userregistration table for dashboard display.");
        }
        $stmt_gender->close();
    } else {
        //echo "<p style='color: red;'>Error: Failed to prepare statement for user gender: " . htmlspecialchars($mysqli->error) . "</p>";
        error_log("Failed to prepare statement for user gender: " . $mysqli->error);
    }
} else {
    //echo "<p style='color: red;'>Error: Session 'login' not set on dashboard page. User might not be properly logged in.</p>";
    error_log("Session 'login' not set on dashboard page. User might not be properly logged in.");
}
// --- End: Database Query for User's Gender ---

?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="NIT Student Accommodation System Dashboard">
    <meta name="author" content="CodeAstro">
    <link rel="icon" type="image/png" sizes="16x16" href="logo/logo.jpg">
    <title>NIT Student Accommodation System</title>
    <link href="../assets/extra-libs/c3/c3.min.css" rel="stylesheet">
    <link href="../assets/libs/chartist/dist/chartist.min.css" rel="stylesheet">
    <link href="../dist/css/style.min.css" rel="stylesheet">
    
    </head>

<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <header class="topbar" data-navbarbg="skin6">
            <?php include '../includes/student-navigation.php'?>
        </header>
        <aside class="left-sidebar" data-sidebarbg="skin6">
            <div class="scroll-sidebar" data-sidebarbg="skin6">
                <?php include '../includes/student-sidebar.php'?>
            </div>
        </aside>
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                        <?php include '../includes/greetings.php'?>
                        <div class="d-flex align-items-center">
                            </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="card-group" style="width: 50%;">
                    <?php
                    // Display hostel options based on the retrieved gender
                    // The check for $hostel_restriction ensures the gender was valid and a query was attempted.
                    // The 'restriction' from $room_data is not directly available here because the query was COUNT(*).
                    // The logic is already inherently handled by setting $hostel_restriction based on $gender.
                    if ($gender === 'Male') {
                    ?>
                        <div class="card border-right" >
                            <div class="card-body" >
                                <div class="d-flex d-lg-flex d-md-block align-items-center">
                                    <div>
                                        <div class="d-inline-flex align-items-center">
                                            <h2 class="text-dark mb-1 font-weight-medium">
                                                <img src="../home-picture/pic-3.jpg" alt="Boys Hostel" width='100%'>
                                            </h2>
                                        </div>
                                        <h2 class="text-muted text-center font-weight-normal mb-0 w-100 text-truncate">
                                            <b>Boys Hostel</b>
                                        </h2>
                                        <p class="text-center text-dark mt-2 mb-0">Available Rooms: <strong><?php echo $available_rooms_count; ?></strong></p>
                                        <br>
                                        <a href="book-hostel.php?hostel_res=Boys Only" style="color: white; " class="btn btn-secondary">
                                            <span class="opacity-7 text-muted"><i data-feather="plus"></i> Book Now</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>&nbsp;
                    <?php
                    } elseif ($gender === 'Female') {
                    ?>
                        <div class="card border-right" >
                            <div class="card-body" >
                                <div class="d-flex d-lg-flex d-md-block align-items-center">
                                    <div>
                                        <div class="d-inline-flex align-items-center">
                                            <h2 class="text-dark mb-1 font-weight-medium">
                                                <img src="../home-picture/pic-10.jpg" alt="Girls Hostel" width='100%'>
                                            </h2>
                                        </div>
                                        <h2 class="text-muted text-center font-weight-normal mb-0 w-100 text-truncate">
                                            <b>Girls Hostel</b>
                                        </h2>
                                        <p class="text-center text-dark mt-2 mb-0">Available Rooms: <strong><?php echo $available_rooms_count; ?></strong></p>
                                        <br>
                                        <a href="book-hostel.php?hostel_res=Girls Only" style="color: white; " class="btn btn-secondary">
                                            <span class="opacity-7 text-muted"><i data-feather="plus"></i> Book Now</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>&nbsp;
                    <?php
                    } else {
                        // Fallback if gender is not male or female, or not retrieved
                        echo "<div class='card'><div class='card-body'><p class='alert alert-info'>Hostel options are not available at the moment, or your gender could not be determined. Please contact administration.</p></div></div>";
                    }
                    ?>
                </div>
            </div>
            <?php include '../includes/footer.php' ?>
        </div>
    </div>
    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../dist/js/app-style-switcher.js"></script>
    <script src="../dist/js/feather.min.js"></script>
    <script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="../dist/js/sidebarmenu.js"></script>
    <script src="../dist/js/custom.min.js"></script>
    <script src="../assets/extra-libs/c3/d3.min.js"></script>
    <script src="../assets/extra-libs/c3/c3.min.js"></script>
    <script src="../assets/libs/chartist/dist/chartist.min.js"></script>
    <script src="../assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <script src="../dist/js/pages/dashboards/dashboard1.min.js"></script>
</body>

</html>