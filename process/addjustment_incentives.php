<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    date_default_timezone_set("Asia/Manila");
    $time = date('h:i A');
    $date = date('Y-m-d');
    $emp_id = $data->vaID;
    $transaction_added = $data->transaction_added;
    $tax_status = $data->tax_status;
    $amount = $data->amount;
    $pay_period = $data->pay_period;


                   
    

   $insert = mysqli_query($connection, "INSERT INTO incentives_and_adjustment(emp_id,transaction_added,tax_status,amount,pay_period)
   VALUES('$emp_id','$transaction_added','$tax_status','$amount','$pay_period')");
     if(mysqli_affected_rows($connection)>0){
     	echo "inserted";
     }
    else{
    	echo mysqli_error($connection);
    }
    
?>