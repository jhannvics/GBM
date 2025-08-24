<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    date_default_timezone_set("Asia/Manila");
    $time = date('h:i A');
    $date = date('Y-m-d');
    $emp_id = $data->emp_id;
    $ajustment_and_tax = $data->ajustment_and_tax;
    $deduction = $data->deduction;
    $add_adjustment = json_encode($ajustment_and_tax);
    $coopdeduction = json_encode($deduction);
    $biMonthly = $data->biMonthly;
    $workdays = $data->workdays;
    $absences = $data->absences;
    $basepay = $data->basepay;
    $sss = $data->sss;
    $sssemployershare = $data->sssemployershare;
    $phealth = $data->phealth;
    $hdmf = $data->hdmf;
    $benifitless = $data->benifitless;
    $nightDiff = $data->nightDiff;
    $paidLeaves = $data->paidLeaves;
    $holidayPremium = $data->holidayPremium;
    $attbonus = $data->attbonus;
    $netTakehome = $data->netTakehome;
    $payperiod = $data->payperiod;
    $taxablePay = $data->taxablePay;
    $tax = $data->tax;
    $retro = $data->retro;
    $totalcoopdeduction = $data->totaldeduction;
    $totaladjustment = $data->totaladjustment;
    $dailyTotaldeduction = $data->dailyTotaldeduction;
    $overtimeTotalPay = $data->overtimeTotalPay;
    $tardi_undertime_hour = $data->tardi_undertime_hour;
    $absent_deduction = $data->absent_deduction;
    $tardi_undertimededuction = $data->tardi_undertimededuction;
    $paidUnworked = $data->paidUnworked;
    $clientpaidleaves = $data->clientpaidleaves;

    $last_thirteenMonth = $data->last_thirteenMonth;
    $sickleavePay = $data->sickleavePay;
    $unpaid_weekends = $data->unpaid_weekends;
    $weekend_total_deduction = $data->weekend_total_deduction;

    
   
    $select = mysqli_query($connection, "SELECT * FROM lastpay WHERE eid = '$emp_id' AND status = 'new' ");
                   
    if(mysqli_affected_rows($connection)>0){
      echo 'existed';
      die();
    }else{
       $insert = mysqli_query($connection, "INSERT INTO lastpay(eid,bi_monthly,workdays,unworkdays,basepay,sss,phealth,hdmf,lessbenifits,nigthdeff,pleaves,holiday,deduction,adjustment_and_tax,taxablepay,attendance_bunos,net_takehome,pay_period,date,employersss_share,status,tax,totaldeduction,totaladjustment,daily_deduction_total,retro,totalovertimepay,absentDeduction,undertime_tardi_deduction,undertime_tardi_hour,paidunworked_days,clientpaid_leaves,thirteenMonth,sickleavepay,unpaid_weekends,weekend_total_deduction)VALUES('$emp_id','$biMonthly','$workdays','$absences','$basepay','$sss','$phealth','$hdmf','$benifitless','$nightDiff','$paidLeaves','$holidayPremium','$coopdeduction','$add_adjustment','$taxablePay','$attbonus',' $netTakehome','$payperiod','$date','$sssemployershare','new','$tax','$totalcoopdeduction','$totaladjustment','$dailyTotaldeduction','$retro','$overtimeTotalPay','$absent_deduction','$tardi_undertimededuction','$tardi_undertime_hour','$paidUnworked','$clientpaidleaves','$last_thirteenMonth','$sickleavePay','$unpaid_weekends','$weekend_total_deduction')");
       if(mysqli_affected_rows($connection)>0){
        // $remove = mysqli_query($connection, "DELETE FROM lastpay WHERE eid = '$emp_id' AND pay_period = '$payperiod' && status = 'returned' ");
        echo "inserted";
       }
      else{
        echo mysqli_error($connection);
      }
    }

  
    
?>