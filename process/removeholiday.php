<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    
    $selectedDate = $data->selectedDate;
    $year = date('Y', strtotime($selectedDate));
  
    

    $removed =  mysqli_query($connection, "DELETE FROM calendar_holidays  WHERE date = '$selectedDate' ");
     if(mysqli_affected_rows($connection)>0){
    	echo "removed";
    }
    else{
    	echo mysqli_error($connection);
    }
    
?>