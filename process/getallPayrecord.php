<?php 
    include "../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $vaID = $data->vaID;
   
     date_default_timezone_set("Asia/Manila");
   $datenow = date('Y-m-d');
   $year = date('Y', strtotime($datenow));

   $thisyear = (int)$year;
   $lastyear = $thisyear - 1;
   $compareDate = date($lastyear.'-'.'12'.'-'.'01');
	$lastyeardec = date($compareDate);

     $select = mysqli_query($connection, "SELECT * FROM payslips WHERE eid='$vaID' AND date >= '$lastyeardec' ");
   if(mysqli_affected_rows($connection)>0){
       while($row = mysqli_fetch_array($select)){
           $vaid = $row['eid'];
           $total += $row['basepay'];
           $selectva = mysqli_query($connection, "SELECT * FROM va WHERE id = '$vaid' ORDER BY firstname ");
           $varow = mysqli_fetch_array($selectva);
           $fullname = $varow['firstname']. " " .$varow['lastname'];
               $response[] = array("id"=> $row['id'],
                               "eid" => $row['eid'],
                               "fullname" => $fullname,
                               "lastyear" => $lastyeardec,
                               "bimonthly" => $row['bi_monthly'],
                               "pay_period" => $row['pay_period'],
                               "id_number" => $varow['id_number'],
                               "payroll" => $varow['payroll'],
                               "basepay" => $row['basepay'],
                               "totalbasepay" => $total,
                               "date" => $row['date']

           );
             
       }

   }

    echo json_encode($response);
?>