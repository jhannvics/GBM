<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    date_default_timezone_set("Asia/Manila");
    $time = date('h:i A');
    $date = date('Y-m-d');
    $year = date('Y');
    $emp_id = $data->emp_id;
    $gross_TM = $data->gross_TM;
    $net_TM = $data->net_TM;
    $added_TM = $data->added_TM;
      
    $select = mysqli_query($connection, "SELECT * FROM thirteenMonth WHERE eid = '$emp_id' AND year = '$year' ");
                   
    if(mysqli_affected_rows($connection)>0){
      echo 'existed';
      die();
    }else{
       $insert = mysqli_query($connection, "INSERT INTO thirteenMonth(eid,manual_added,total_basepay,net_thirteenmonth,year)VALUES('$emp_id','$added_TM','$gross_TM','$net_TM','$year')");
       if(mysqli_affected_rows($connection)>0){
        echo "inserted";
       }else{
        echo mysqli_error($connection);
       }
        
       
       }

  
    
?>