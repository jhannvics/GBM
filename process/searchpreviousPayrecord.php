<?php 
    include "../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $daterange = mysqli_real_escape_string($connection,$data->daterange);
   
     date_default_timezone_set("Asia/Manila");
   $datenow = date('Y-m-d');
   $year = date('Y', strtotime($datenow));

   $thisyear = (int)$year;
   $lastyear = $thisyear - 1;
   $compareDate = date($lastyear.'-'.'12'.'-'.'01');
	$lastyeardec = date($compareDate);

     $select = mysqli_query($connection, "SELECT * FROM payslips WHERE pay_period = '$daterange'");
   if(mysqli_affected_rows($connection)>0){
       while($row = mysqli_fetch_array($select)){
           $vaid = $row['eid'];
           $total += $row['basepay'];
           $totalabsent = (float)$row['unworkdays'] + (float)$row['undertime_tardi_hour'];
           $statben = (float)$row['sss'] + (float)$row['phealth'] + (float)$row['hdmf'];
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
                               "retro" => $row['retro'],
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
                       "totalabsent" => $totalabsent,
                       "statben" => round($statben, 2),
                               "employersss_share" => $row['employersss_share'],
                               "tax" => $row['tax'],
                               "daily_deduction_total" => $row['daily_deduction_total'],
                               "totalcoopdeduction" => $row['totaldeduction'],
                               "totaladjustment" => $row['totaladjustment'],
                               "totalovertimepay" => $row['totalovertimepay'],
                               "absentDeduction" => $row['absentDeduction'],
                               "undertime_tardi_deduction" => $row['undertime_tardi_deduction'],
                               "undertime_tardi_hour" => $row['undertime_tardi_hour'],
                               "paidunworked_days" => $row['paidunworked_days'],
                               "clientpaid_leaves" => $row['clientpaid_leaves'],
                               "deduction" => json_decode($row['deduction']),
                               "adjustment_and_tax" => json_decode($row['adjustment_and_tax'])

           );
             
       }
       echo json_encode($response);
   }
   else{
        echo mysqli_error($connection);
   }

    
?>