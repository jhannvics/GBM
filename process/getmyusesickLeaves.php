<?php 
    include "../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $vaID = $data->vaID;
   date_default_timezone_set("Asia/Manila");
   $datenow = date('Y-m-d');
   $year = date('Y', strtotime($datenow));
   $compareDate = date($year.'-'.'01'.'-'.'01');
	$firstdate = date($compareDate);


      $select = mysqli_query($connection, "SELECT * FROM leave_application WHERE va_id = '$vaID' AND status = 'Approved' && leave_type = 'Paid Sick Leave' && date_submitted >= '$firstdate' ");
		if(mysqli_affected_rows($connection)>0){
	       while($row = mysqli_fetch_array($select)){
	               $response[] = array("id"=> $row['id'],
	                               "type" => $row['leave_type'],
	                               "reason" => $row['reason'],
	                               "datestarted" => $row['started_date'],
	                               "enddate" => $row['end_date'],
					"credit" => $row['credit'],
					"firstdate" => $firstdate,
					"comparedate" => $compareDate
	           );
	             
	       }
	        echo json_encode($response);die();
	   }
   
?>