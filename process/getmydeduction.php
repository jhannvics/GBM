<?php 
    include "../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $vaID = $data->vaID;
   


      $select = mysqli_query($connection, "SELECT * FROM deduction WHERE employee_id = '$vaID' AND paymentsof != 0 ");
		if(mysqli_affected_rows($connection)>0){
	       while($row = mysqli_fetch_array($select)){
	       		$totalDeduction += $row['deduction'];
	               $response[] = array("id"=> $row['id'],
	                               "category" => $row['category'],
	                               "type" => $row['type'],
	                               "description" => $row['description'],
	                               "value" => $row['value'],
	                               "amount_deduct" => $row['deduction'],
	                               "term" => $row['term'] . ' Months',
	                               "startdate" => $row['start_date'],
	                               "totalDeduction" => $totalDeduction,
	                               "enddate" => $row['end_date'],
	           );
	             
	       }
	        echo json_encode($response);die();
	   }
   
?>