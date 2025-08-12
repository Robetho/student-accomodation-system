<?php
    include '../includes/dbconn.php';
    $uid=$_SESSION['login'];
    $sql = "SELECT * FROM out_hostel_rooms_booking WHERE user_email = '$uid'";
                $query = $mysqli->query($sql);
                echo "$query->num_rows";
?>