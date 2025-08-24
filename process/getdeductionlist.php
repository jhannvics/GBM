<?php
   include "../../connection.php";
   $data = json_decode(file_get_contents("php://input"));
   $response = array();
   date_default_timezone_set("Asia/Manila");
   $datenow = date('Y-m-d');
   $tomorrow = date("Y-m-d", time() + 86400);
   $time = date('h:i A');

   $update3 = mysqli_query($connection, "UPDATE deduction SET status = 'Paid' WHERE paymentsof = '0' ");

   $select = mysqli_query($connection, "SELECT * FROM deduction WHERE status =  'Ongoing' ");
       while($row = mysqli_fetch_array($select)){
           $vaid = $row['employee_id'];
           $selectva = mysqli_query($connection, "SELECT * FROM va WHERE id = '$vaid' ");
           $varow = mysqli_fetch_array($selectva);
           $fullname = $varow['firstname']. " " .$varow['lastname'];
               
               $response[] = array("id"=> $row['id'],
                               "eid" => $row['employee_id'],
                               "fullname" => $fullname,
                               "type" => $row['type'],
                               "description" => $row['description'],
                               "value" => $row['value'],
                               "deduction" => $row['deduction'],
                               "term" => $row['term'],	
                               "occurrence" => $row['paymentsof'],	
                               "startdate" => $row['start_date'],	
                               "enddate" => $row['end_date']	

           );
             
       }

   

    echo json_encode($response);
?>