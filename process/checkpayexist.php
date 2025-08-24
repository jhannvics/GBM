<?php 
    include "../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $vaID = $data->vaID;
      $select = mysqli_query($connection, "SELECT * FROM payslips WHERE eid = '$vaID' AND status = 'new' ");
		if(mysqli_affected_rows($connection)>0){
	       while($row = mysqli_fetch_array($select)){
	              $response[] = array("id"=> $row['id'],
                               "eid" => $row['eid']
              );
	             
	       }
	        echo json_encode($response);die();
	   }
   
?>