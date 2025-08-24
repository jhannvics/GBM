<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $userID = $data->userID;
    $response = array();

    $sel = mysqli_query($connection, "SELECT * FROM va WHERE id='$userID'");
    $a = mysqli_fetch_array($sel);
    
    $response[] = array("fullname"      =>  ucwords($a['firstname'].' '.$a['lastname']),
                        "image"         =>  $a['image'],
                        "email"         =>  $a['email']);

    echo json_encode($response);die();

?>