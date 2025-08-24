<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $htype = $data->htype;
    $hname = mysqli_real_escape_string($connection, $data->hname);
    $selectedDate = $data->selectedDate;
    $year = date('Y', strtotime($selectedDate));
  
    

    $update =  mysqli_query($connection, "UPDATE calendar_holidays SET holiday_name = '$hname', type = '$htype' WHERE date = '$selectedDate' ");
     if(mysqli_affected_rows($connection)>0){
    	echo "updated";
    }
    else{
    	echo mysqli_error($connection);
    }
    
?>