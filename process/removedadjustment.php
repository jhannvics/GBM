<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
 
    $id = $data->aid;
            mysqli_query($connection, "DELETE FROM adjustment WHERE id = '$id' ");
            if(mysqli_affected_rows($connection) > 0){
                echo "removed";die();
            } else{
                echo mysqli_error($connection);die();
            }
 ?>