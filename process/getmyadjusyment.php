<?php 
    include "../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $vaID = $data->vaID;
   


      $select = mysqli_query($connection, "SELECT * FROM adjustment WHERE eid = '$vaID' AND sub_status = 'new' ");
		if(mysqli_affected_rows($connection)>0){
	       while($row = mysqli_fetch_array($select)){
	               $response[] = array("id"=> $row['id'],
	                               "type" => $row['type'],
	                               "description" => $row['description'],
	                               "amount" => $row['amount'],
	                               "date" => $row['date'],
	           );
	             
	       }
	        echo json_encode($response);die();
	   }
   
?>