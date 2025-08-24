<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    date_default_timezone_set("Asia/Manila");
    $time = date('h:i A');
    $date = date('Y-m-d');
    $emp_id = $data->emp_id;
    $type = $data->type;
    $desc = $data->desc;
    $amount = $data->amount;


                   
    

   $insert = mysqli_query($connection, "INSERT INTO adjustment(eid,type,description,amount,date,sub_status)VALUES('$emp_id','$type','$desc','$amount','$date','new')");
     if(mysqli_affected_rows($connection)>0){
     	echo "inserted";
     }
    else{
    	echo mysqli_error($connection);
    }
    
?>