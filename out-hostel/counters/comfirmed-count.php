<?php
    include '../includes/dbconn.php';
    $id = $_SESSION['id'];
    $sql = "SELECT * FROM out_hostel_rooms_booking WHERE owner_id = '$id' AND status = 'comfirmed' ";
                $query = $mysqli->query($sql);
                echo "$query->num_rows";
?>