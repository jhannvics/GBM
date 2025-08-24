<?php
    include "../../connection.php";
     $data = json_decode(file_get_contents("php://input"));
   $response = array();

    $vaID = $data->va_id;
    
    $sel = mysqli_query($connection, "SELECT * FROM hmo_member WHERE emp_id = '$vaID' AND status = 'active' ");
    while($row = mysqli_fetch_array($sel)){
        $response[] = array("id"=>$row['id'],
                            "emp_id" => $row['emp_id'],
                            "emp_name" => $row['firstname'] . ' ' . $varow['lastname'],
                            "amortization" => $row['amortization'],
                            "start_date" => $row['start_date'],
                            "status" => $row['status'],
                        );
    }
    echo json_encode($response);
    
?>