<?php
   include "../../connection.php";
   $data = json_decode(file_get_contents("php://input"));
   $response = array();
   date_default_timezone_set("Asia/Manila");
   $datenow = date('Y-m-d');
   $tomorrow = date("Y-m-d", time() + 86400);
   $yesterday = date("Y-m-d", time() - 86400);
   $time = date('h:i A');
  //mysqli_set_charset($connection,"utf8"); 
   // $datearray = array();
   $select = mysqli_query($connection, "SELECT * FROM payslips WHERE status = 'new' ");
   if(mysqli_affected_rows($connection)>0){
       while($row = mysqli_fetch_array($select)){
           $vaid = $row['eid'];
           $selectva = mysqli_query($connection, "SELECT * FROM va WHERE id = '$vaid' ORDER BY firstname ");
           $varow = mysqli_fetch_array($selectva);
           $fullname = $varow['firstname']. " " .$varow['lastname'];
               $response[] = array("id"=> $row['id'],
                               "eid" => $row['eid'],
                               "fullname" => $fullname,
                               "bimonthly" => $row['bi_monthly'],
                               "workdays" => $row['workdays'],
                               "unworkdays" => $row['unworkdays'],
                               "basepay" => $row['basepay'],
                               "sss" => $row['sss'],
                               "phealth" => $row['phealth'],
                               "hdmf" => $row['hdmf'],
                               "lessbenifits" => $row['lessbenifits'],
                               "nigthdeff" => $row['nigthdeff'],
                               "pleaves" => $row['pleaves'],
                               "holiday" => $row['holiday'],
                               "taxablepay" => $row['taxablepay'],
                               "attendance_bunos" => $row['attendance_bunos'],
                               "net_takehome" => $row['net_takehome'],
                               "pay_period" => $row['pay_period'],
                               "id_number" => $varow['id_number'],
                               "payroll" => $varow['payroll'],
                               "date" => $row['date'],
				               "status" => $row['status'],
                               "employersss_share" => $row['employersss_share'],
                               "tax" => $row['tax'],
                               "daily_deduction_total" => $row['daily_deduction_total'],
                               "totalcoopdeduction" => $row['totaldeduction'],
                               "totaladjustment" => $row['totaladjustment'],
                               "totalovertimepay" => $row['totalovertimepay'],
                               "deduction" => json_decode($row['deduction']),
                               "adjustment_and_tax" => json_decode($row['adjustment_and_tax'])

           );
             
       }

   }

    echo json_encode($response);
?>