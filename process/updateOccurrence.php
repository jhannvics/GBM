<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
 
    $id = $data->id;
    $occurrence = $data->occurrence;
            mysqli_query($connection, "UPDATE deduction SET paymentsof = '$occurrence' WHERE id = '$id' ");
            if(mysqli_affected_rows($connection) > 0){
                echo "updated";die();
            } else{
                echo mysqli_error($connection);die();
            }
 ?>