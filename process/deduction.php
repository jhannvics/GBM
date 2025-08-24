<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $category = $data->category;
    $type = $data->type;
    $description = mysqli_real_escape_string($connection, $data->description);
    $value = $data->value;
    $deduction = $data->deduction;
    $employee = mysqli_real_escape_string($connection, $data->employee);
    $term = $data->term;
    $paymentsof = $term;
    $startDate = $data->startDate;
    $endDate = $data->endDate;
    $status = $data->status;

    $lastname = explode(', ',$employee)[0];
    $firstname = explode(', ',$employee)[1];
    if($type == 'Contribution'){
         $sel = mysqli_query($connection, "SELECT * FROM va WHERE firstname='$firstname' AND lastname='$lastname'");
            $a = mysqli_fetch_array($sel);
            $employeeID = $a['id'];

            mysqli_query($connection, "INSERT INTO deduction(employee_id,category,type,description,value,deduction,term,start_date,end_date,status,paymentsof)VALUES('$employeeID','$category','$type','$description','$value','$deduction','$term','$startDate','$endDate','Ongoing','$paymentsof')");
            if(mysqli_affected_rows($connection) > 0){
                echo "success";die();
            } else{
                echo mysqli_error($connection);die();
            }
    }
    else{
        $sel = mysqli_query($connection, "SELECT * FROM va WHERE firstname='$firstname' AND lastname='$lastname'");
        $a = mysqli_fetch_array($sel);
        $employeeID = $a['id'];

        mysqli_query($connection, "INSERT INTO deduction(employee_id,category,type,description,value,deduction,term,start_date,end_date,status,paymentsof)VALUES('$employeeID','$category','$type','$description','$value','$deduction','$term','$startDate','$endDate','$status','$paymentsof')");
        if(mysqli_affected_rows($connection) > 0){
            echo "success";die();
        } else{
            echo mysqli_error($connection);die();
        } 
    }

   
 
?>