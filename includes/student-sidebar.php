<!-- Sidebar navigation-->
<nav class="sidebar-nav">

    <ul id="sidebarnav">
    
        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="dashboard.php"
        aria-expanded="false"><i data-feather="home" class="feather-icon"></i><span
         class="hide-menu">Dashboard</span></a></li>

        <li class="list-divider"></li>

        <li class="nav-small-cap"><span class="hide-menu">Features</span></li>
        

        <?php
        $uid=$_SESSION['login'];
        $stmt=$mysqli->prepare("SELECT emailid FROM registration WHERE emailid=? ");
        $stmt->bind_param('s',$uid);
        $stmt->execute();
        $stmt -> bind_result($email);
        $rs=$stmt->fetch();
        $stmt->close();
        if(!$rs){ 
            $stmt=$mysqli->prepare("SELECT user_email FROM out_hostel_rooms_booking WHERE user_email=? ");
        $stmt->bind_param('s',$uid);
        $stmt->execute();
        $stmt -> bind_result($email);
        $rs=$stmt->fetch();
        $stmt->close();
        if(!$rs){ 
            ?>
            <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="nit-rooms-lists.php"
        aria-expanded="false"><i class="fas fa-h-square"></i><span
        class="hide-menu">View NIT Hostel</span></a></li>
            <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="room-lists.php"
        aria-expanded="false"><i class="fas fa-h-square"></i><span
        class="hide-menu">View Out Hostel</span></a></li>
            <?php
        }else{
            ?>
                <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="view-out-hostel-booked-room-details.php"
            aria-expanded="false"><i class="fas fa-bed"></i><span
            class="hide-menu">My Room Details</span></a></li>
            <?php
        }
        }else{
            ?>
            

                <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="room-details.php"
            aria-expanded="false"><i class="fas fa-bed"></i><span
            class="hide-menu">My Room Details</span></a></li>
            <?php
        }?>

        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="log-activity.php"
        aria-expanded="false"><i class="fas fa-cogs"></i><span
        class="hide-menu">Log Activities</span></a></li>
                           
    </ul>
</nav>
<!-- End Sidebar navigation -->