<?php
    include('../includes/pdoconfig.php');
    if(!empty($_POST["roomid"])) {	
    $id=$_POST['roomid'];
    $stmt = $DB_con->prepare("SELECT * FROM rooms WHERE room_no = :id");
    $stmt->execute(array(':id' => $id));
    ?>
    <?php
        while($row=$stmt->fetch(PDO::FETCH_ASSOC))
        {
    ?>
    <?php echo htmlentities($row['seater']); ?>
    <?php
    }
}



if(!empty($_POST["rid"])) {	
    $id=$_POST['rid'];
    $stmt = $DB_con->prepare("SELECT * FROM rooms WHERE room_no = :id");
    $stmt->execute(array(':id' => $id));
    ?>
    <?php
    while($row=$stmt->fetch(PDO::FETCH_ASSOC))
    {
    ?>
    <?php echo htmlentities($row['fees']); ?>
    <?php
    }
}
if(!empty($_POST["sfpm"])) { 
    $id=$_POST['sfpm'];
    $stmt = $DB_con->prepare("SELECT * FROM rooms WHERE room_no = :id");
    $stmt->execute(array(':id' => $id));
    ?>
    <?php
    while($row=$stmt->fetch(PDO::FETCH_ASSOC))
    {
        $second=$row['fees']*2;
    ?>
    <?php echo htmlentities($second); ?>
    <?php
    }
}
   if(!empty($_POST["remain"])) {   
    $id=$_POST['remain'];
    $stmt = $DB_con->prepare("SELECT * FROM rooms WHERE room_no = :id");
    $stmt->execute(array(':id' => $id));
    ?>
    <?php
        while($row=$stmt->fetch(PDO::FETCH_ASSOC))
        {
    ?>
    <?php echo htmlentities($row['remaining_seater']); ?>
    <?php
    }
}

?>