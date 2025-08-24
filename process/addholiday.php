<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $htype = $data->htype;
    $hname = mysqli_real_escape_string($connection, $data->hname);
    $datemilliseconds = $data->datemilliseconds;
    $selectedDate = $data->selectedDate;
    $year = date('Y', strtotime($selectedDate));
  
    

    $insert = mysqli_query($connection, "INSERT INTO calendar_holidays(date_in_milliseconds,date,year,holiday_name,type) VALUES('$datemilliseconds','$selectedDate','$year','$hname','$htype')");
    if(mysqli_affected_rows($connection)>0){
    	echo "added";
    }
    else{
    	echo mysqli_error($connection);
    }
    
?>