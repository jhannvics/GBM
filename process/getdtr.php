<?php
   include "../../connection.php";
   $data = json_decode(file_get_contents("php://input"));
   $response = array();
   date_default_timezone_set("Asia/Manila");
   $datenow = date('Y-m-d');
   $tomorrow = date("Y-m-d", time() + 86400);
   $time = date('h:i A');

   $vaNewId = $data->vaID;
   // $datearray = array();
   $select = mysqli_query($connection, "SELECT * FROM dtr WHERE eid='$vaNewId'");
   if(mysqli_affected_rows($connection)>0){

       while($row = mysqli_fetch_array($select)){
           $vaid = $row['eid'];
           $selectva = mysqli_query($connection, "SELECT * FROM va WHERE id = '$vaid' ");
           $varow = mysqli_fetch_array($selectva);
           $fullname = $varow['firstname']. " " .$varow['lastname'];
               // $datearray[] = array("datearray" => json_decode($row['schedule_date']));
               
               $response[] = array("id"=> $row['id'],
                               "eid" => $row['eid'],
                               "fullname" => $fullname,
                               "sfrom" => $row['schedule_from'],
                               "sto" => $row['schedule_to'],
                               "datenow" => $datenow,
                               "tommorow" => $tomorrow,
                               'timenow' => $time,
                               'holiday' => $hrow,
                               "date" => json_decode($row['schedule_date'])

           );
             
       }
       

   }

    echo json_encode($response);
?>