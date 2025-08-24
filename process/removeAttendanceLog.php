<?php 
    include "../../connection.php";
   $data = json_decode(file_get_contents("php://input"));
 
   $id = $data->id;
   $removedLog = $data->removedLog;
   $log = json_encode($removedLog);
   $update = mysqli_query($connection, "UPDATE dtr SET schedule_date = '$log' WHERE eid = '$id' ");
   if(mysqli_affected_rows($connection)>0){
       echo "updated";
   }else{
       echo mysqli_error($connection);
   }
?>