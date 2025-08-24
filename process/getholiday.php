<?php
    include "../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $year = $data->year;
    $response = array();
    

    $getCredit = mysqli_query($connection, "SELECT * FROM calendar_holidays WHERE year='$year'");
   while($row = mysqli_fetch_array($getCredit)){
 
    
    $response[] = array("id"=>$row['id'],
    					"date"=>$row['date'],
    					"htype"=>$row['type'],
    					"hname"=>$row['holiday_name'],
                        
                    );
    }
    
    echo json_encode($response); 
?>