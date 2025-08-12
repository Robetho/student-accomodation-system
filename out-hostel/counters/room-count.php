<?php
    include '../includes/dbconn.php';
    $id = $_SESSION['id'];
    $sql = "SELECT * FROM out_hostel_details WHERE owner_id = '$id'";
                $query = $mysqli->query($sql);
                echo "$query->num_rows";
?>