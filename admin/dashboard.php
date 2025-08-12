<?php
session_start();
include('../includes/dbconn.php'); // Assuming dbconn.php handles database connection
include('../includes/check-login.php');
check_login();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- START: PHP Data Retrieval for ALL Reports ---

// 1. Data for Total Registered Students (Corrected table name from 'students' to 'userregistration')
$totalRegisteredStudents = 0;
if (isset($mysqli)) {
    $sql_students = "SELECT COUNT(*) FROM userregistration"; // Corrected table name
    $stmt_students = $mysqli->prepare($sql_students);
    if ($stmt_students) { // Check if prepare was successful
        $stmt_students->execute();
        $stmt_students->bind_result($count);
        $stmt_students->fetch();
        $stmt_students->close();
        $totalRegisteredStudents = $count;
    } else {
        // Handle error if prepare fails (e.g., table truly doesn't exist or syntax error)
        error_log("Failed to prepare statement for total registered students: " . $mysqli->error);
    }
}

// 2. Data for Total Available Internal Rooms (Corrected table and column names based on your schema)
$totalAvailableInternalRooms = 0;
if (isset($mysqli)) {
    // Based on your schema for 'rooms' table: 'seater' (total seats in a room), 'remaining_seater' (remaining available seats)
    // The sum of 'remaining_seater' across all rooms should give available seats.
    $sql_available_rooms = "SELECT SUM(remaining_seater) FROM rooms";
    $stmt_available_rooms = $mysqli->prepare($sql_available_rooms);
    if ($stmt_available_rooms) {
        $stmt_available_rooms->execute();
        $stmt_available_rooms->bind_result($count);
        $stmt_available_rooms->fetch();
        $stmt_available_rooms->close();
        $totalAvailableInternalRooms = $count;
        if ($totalAvailableInternalRooms === null) {
            $totalAvailableInternalRooms = 0;
        }
    } else {
        error_log("Failed to prepare statement for total available rooms: " . $mysqli->error);
    }
}

// 3. Data for Total Booked Internal Rooms (Corrected table and column names based on your schema)
$totalBookedInternalRooms = 0;
if (isset($mysqli)) {
    // Total seats in all rooms - remaining seats in all rooms should give booked seats.
    // Or, count entries in 'registration' table (which signifies a booking).
    // Let's use 'registration' table for direct count of bookings.
    $sql_booked_rooms = "SELECT COUNT(*) FROM registration";
    $stmt_booked_rooms = $mysqli->prepare($sql_booked_rooms);
    if ($stmt_booked_rooms) {
        $stmt_booked_rooms->execute();
        $stmt_booked_rooms->bind_result($count);
        $stmt_booked_rooms->fetch();
        $stmt_booked_rooms->close();
        $totalBookedInternalRooms = $count;
    } else {
        error_log("Failed to prepare statement for total booked rooms: " . $mysqli->error);
    }
}

// 4. Data for Total Registered External Hostels (Table name: 'out_hostel_details')
$totalOutHostels = 0;
if (isset($mysqli)) {
    $sql_out_hostels = "SELECT COUNT(*) FROM out_hostel_details"; // Corrected table name
    $stmt_out_hostels = $mysqli->prepare($sql_out_hostels);
    if ($stmt_out_hostels) {
        $stmt_out_hostels->execute();
        $stmt_out_hostels->bind_result($count);
        $stmt_out_hostels->fetch();
        $stmt_out_hostels->close();
        $totalOutHostels = $count;
    } else {
        error_log("Failed to prepare statement for total external hostels: " . $mysqli->error);
    }
}

// 5. Data for Total External Hostel Bookings (Confirmed) (Table name: 'out_hostel_rooms_booking')
$totalOutHostelBookings = 0;
if (isset($mysqli)) {
    // 'status' column in 'out_hostel_rooms_booking' has values 'pending', 'rejected', 'comfirmed'
    $sql_out_bookings = "SELECT COUNT(*) FROM out_hostel_rooms_booking WHERE status = 'comfirmed'"; // Corrected table and column name
    $stmt_out_bookings = $mysqli->prepare($sql_out_bookings);
    if ($stmt_out_bookings) {
        $stmt_out_bookings->execute();
        $stmt_out_bookings->bind_result($count);
        $stmt_out_bookings->fetch();
        $stmt_out_bookings->close();
        $totalOutHostelBookings = $count;
    } else {
        error_log("Failed to prepare statement for total external hostel bookings: " . $mysqli->error);
    }
}

// 6. Data for Students by Gender Chart (Corrected table name from 'students' to 'userregistration')
$gender_data = array();
if (isset($mysqli)) {
    $sql_gender = "SELECT gender, COUNT(*) as count FROM userregistration GROUP BY gender"; // Corrected table name
    $stmt_gender = $mysqli->prepare($sql_gender);
    if ($stmt_gender) {
        $stmt_gender->execute();
        $result_gender = $stmt_gender->get_result();
        while ($row_gender = $result_gender->fetch_assoc()) {
            $gender_data[$row_gender['gender']] = (int)$row_gender['count'];
        }
        $stmt_gender->close();
    } else {
        error_log("Failed to prepare statement for gender chart: " . $mysqli->error);
    }
}
$gender_json_data = json_encode($gender_data);

// 7. Data for Students by Programme Chart (Corrected table name from 'students' to 'userregistration')
$programme_data = array();
if (isset($mysqli)) {
    $sql_programme = "SELECT programme_name, COUNT(*) as count FROM userregistration GROUP BY programme_name"; // Corrected table and column name
    $stmt_programme = $mysqli->prepare($sql_programme);
    if ($stmt_programme) {
        $stmt_programme->execute();
        $result_programme = $stmt_programme->get_result();
        while ($row_programme = $result_programme->fetch_assoc()) {
            $programme_data[$row_programme['programme_name']] = (int)$row_programme['count'];
        }
        $stmt_programme->close();
    } else {
        error_log("Failed to prepare statement for programme chart: " . $mysqli->error);
    }
}
$programme_json_data = json_encode($programme_data);

// --- Recent Internal Hostel Bookings Table Data (Corrected table and column names) ---
// Note: 'bookings' table from previous example is likely 'registration' in your schema
// 'students' table is 'userregistration'
// 'rooms' table is 'rooms'
// 'hostels' table does not exist directly, room no is in 'registration'
// Assuming internal bookings are captured in the `registration` table
$recentInternalBookings = [];
if (isset($mysqli)) {
    $sql_recent_internal = "SELECT 
                                ur.regNo, 
                                ur.firstName, 
                                ur.lastName, 
                                r.room_no, 
                                reg.postingDate as booking_date
                            FROM registration reg
                            JOIN userregistration ur ON reg.regno = ur.regNo
                            JOIN rooms r ON reg.roomno = r.room_no
                            ORDER BY reg.postingDate DESC LIMIT 5";
    $stmt_recent_internal = $mysqli->prepare($sql_recent_internal);
    if ($stmt_recent_internal) {
        $stmt_recent_internal->execute();
        $result_recent_internal = $stmt_recent_internal->get_result();
        while ($row = $result_recent_internal->fetch_assoc()) {
            $recentInternalBookings[] = $row;
        }
        $stmt_recent_internal->close();
    } else {
        error_log("Failed to prepare statement for recent internal bookings: " . $mysqli->error);
    }
}

// --- Recent External Hostel Bookings Table Data (Corrected table and column names) ---
// Note: 'external_bookings' from previous example is 'out_hostel_rooms_booking' in your schema
// 'students' is 'userregistration'
// 'external_hostels' is 'out_hostel_details'
$recentExternalBookings = [];
if (isset($mysqli)) {
    $sql_recent_external = "SELECT 
                                ur.regNo, 
                                ohrb.user_firstname, 
                                ohrb.user_lastname, 
                                ohd.hostel_name, 
                                ohrb.postingDate as booking_date 
                            FROM out_hostel_rooms_booking ohrb
                            JOIN userregistration ur ON ohrb.user_email = ur.email
                            JOIN out_hostel_details ohd ON ohrb.owner_id = ohd.owner_id AND ohrb.room_no IN (SELECT room_no FROM out_hostel_rooms WHERE hostel_id = ohd.id)
                            ORDER BY ohrb.postingDate DESC LIMIT 5";
    $stmt_recent_external = $mysqli->prepare($sql_recent_external);
    if ($stmt_recent_external) {
        $stmt_recent_external->execute();
        $result_recent_external = $stmt_recent_external->get_result();
        while ($row = $result_recent_external->fetch_assoc()) {
            $recentExternalBookings[] = $row;
        }
        $stmt_recent_external->close();
    } else {
        error_log("Failed to prepare statement for recent external bookings: " . $mysqli->error);
    }
}

// --- END: PHP Data Retrieval for ALL Reports ---

?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="logo/logo.jpg">
    <title>NIT Student Accomodation System - Admin Dashboard</title>
    <link href="../assets/extra-libs/c3/c3.min.css" rel="stylesheet">
    <link href="../assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <link href="../dist/css/style.min.css" rel="stylesheet">
    
</head>

<body>
    
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <header class="topbar" data-navbarbg="skin6">
            <?php include 'includes/navigation.php'?>
        </header>
        <aside class="left-sidebar" data-sidebarbg="skin6">
            <div class="scroll-sidebar" data-sidebarbg="skin6">
                <?php include 'includes/sidebar.php'?>
            </div>
            </aside>
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                       <?php include 'includes/greetings-a.php'?>
                        <div class="d-flex align-items-center">
                            </div>
                    </div>
                    
                </div>
            </div>
            <div class="container-fluid">
                <div class="card-group">
                    <div class="card border-right">
                        <div class="card-body">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <div class="d-inline-flex align-items-center">
                                        <h2 class="text-dark mb-1 font-weight-medium"><?php echo htmlentities($totalRegisteredStudents); ?></h2>
                                    </div>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Registered Students (Internal & External)</h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card border-right">
                        <div class="card-body">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <h2 class="text-dark mb-1 w-100 text-truncate font-weight-medium"><?php echo htmlentities($totalAvailableInternalRooms); ?></h2>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Available Internal Rooms
                                    </h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="grid"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card border-right">
                        <div class="card-body">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <div class="d-inline-flex align-items-center">
                                        <h2 class="text-dark mb-1 font-weight-medium"><?php echo htmlentities($totalBookedInternalRooms); ?></h2>
                                    </div>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Booked Internal Rooms</h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="book-open"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="card border-right">
                        <div class="card-body">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <div class="d-inline-flex align-items-center">
                                        <h2 class="text-dark mb-1 font-weight-medium"><?php echo htmlentities($totalOutHostels); ?></h2>
                                    </div>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Registered External Hostels</h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="home"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="card">
                        <div class="card-body">
                            <div class="d-flex d-lg-flex d-md-block align-items-center">
                                <div>
                                    <h2 class="text-dark mb-1 w-100 text-truncate font-weight-medium"><?php echo htmlentities($totalOutHostelBookings); ?></h2>
                                    <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">External Hostel Bookings (Confirmed)</h6>
                                </div>
                                <div class="ml-auto mt-md-3 mt-lg-0">
                                    <span class="opacity-7 text-muted"><i data-feather="bookmark"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Recent Internal Hostel Bookings</h4>
                                <h6 class="card-subtitle">Overview of the most recent student room allocations.</h6>
                                <?php
                                // Recent Internal Hostel Bookings Table
                                if (!empty($recentInternalBookings)) {
                                    ?>
                                    <div class="table-responsive">
                                        <table id="recent_bookings_table" class="table table-striped table-bordered no-wrap">
                                            <thead>
                                                <tr>
                                                    <th>Reg No</th>
                                                    <th>Student Name</th>
                                                    <th>Room No</th>
                                                    <th>Booking Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                foreach ($recentInternalBookings as $row_recent_internal) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo htmlentities($row_recent_internal['regNo']); ?></td>
                                                        <td><?php echo htmlentities($row_recent_internal['firstName'] . ' ' . $row_recent_internal['lastName']); ?></td>
                                                        <td><?php echo htmlentities($row_recent_internal['room_no']); ?></td>
                                                        <td><?php echo htmlentities($row_recent_internal['booking_date']); ?></td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php
                                } else {
                                    echo "<p>No recent internal bookings.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Recent External Hostel Bookings</h4>
                                <h6 class="card-subtitle">Overview of the most recent external hostel bookings.</h6>
                                <?php
                                // Recent External Hostel Bookings Table
                                if (!empty($recentExternalBookings)) {
                                    ?>
                                    <div class="table-responsive">
                                        <table id="recent_out_bookings_table" class="table table-striped table-bordered no-wrap">
                                            <thead>
                                                <tr>
                                                    <th>Student Reg No</th>
                                                    <th>Student Name</th>
                                                    <th>External Hostel</th>
                                                    <th>Booking Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                foreach ($recentExternalBookings as $row_recent_external) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo htmlentities($row_recent_external['regNo']); ?></td>
                                                        <td><?php echo htmlentities($row_recent_external['user_firstname'] . ' ' . $row_recent_external['user_lastname']); ?></td>
                                                        <td><?php echo htmlentities($row_recent_external['hostel_name']); ?></td>
                                                        <td><?php echo htmlentities($row_recent_external['booking_date']); ?></td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php
                                } else {
                                    echo "<p>No recent external bookings.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Students by Gender</h4>
                                <div id="gender-chart" class="c3"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Students by Programme</h4>
                                <div id="programme-chart" class="c3"></div>
                            </div>
                        </div>
                    </div>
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
    <script src="../assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <script src="../dist/js/pages/dashboards/dashboard1.min.js"></script>
    <script src="../assets/extra-libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../dist/js/pages/datatable/datatable-basic.init.js"></script>

    <script>
        // Initialize DataTables for the report tables
        $(document).ready(function() {
            $('#recent_bookings_table').DataTable();
            $('#recent_out_bookings_table').DataTable();

            // Data for Gender Chart directly from PHP
            var genderData = <?php echo $gender_json_data; ?>;
            var chartGenderData = [];
            for (var key in genderData) {
                chartGenderData.push([key, genderData[key]]);
            }
            var genderChart = c3.generate({
                bindto: '#gender-chart',
                data: {
                    columns: chartGenderData,
                    type: 'pie'
                },
                tooltip: {
                    format: {
                        value: function (value, ratio, id) {
                            return value + ' Students';
                        }
                    }
                }
            });

            // Data for Programme Chart directly from PHP
            var programmeData = <?php echo $programme_json_data; ?>;
            var chartProgrammeData = [];
            for (var key in programmeData) {
                chartProgrammeData.push([key, programmeData[key]]);
            }
            var programmeChart = c3.generate({
                bindto: '#programme-chart',
                data: {
                    columns: chartProgrammeData,
                    type: 'pie'
                },
                tooltip: {
                    format: {
                        value: function (value, ratio, id) {
                            return value + ' Students';
                        }
                    }
                }
            });
        });
    </script>

</body>

</html>