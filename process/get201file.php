<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $vaID = $data->vaID;
    $response = array();

    $sel = mysqli_query($connection, "SELECT * FROM va WHERE id='$vaID'");
    $a = mysqli_fetch_array($sel);

    $positionID = $a['position_id'];
    $selp = mysqli_query($connection, "SELECT * FROM tasks_information WHERE id='$positionID'");
    $b = mysqli_fetch_array($selp);

    $managerID = $a['manager_id'];
    $selm = mysqli_query($connection, "SELECT * FROM va WHERE id='$managerID'");
    $c = mysqli_fetch_array($selm);

    $response[] = array("fullname"          =>  strtoupper($a['firstname'].' '.$a['lastname'].' "'.$a['nickname'].'"'),
                        "idnumber"          =>  $a['id_number'],
                        "workemail"         =>  $a['email'],
                        "personalemail"     =>  $a['personal_email'],
                        "contact"           =>  $a['contact'],
                        "birthplace"        =>  $a['birthplace'],
                        "presentaddress"    =>  $a['address'],
                        "permanentaddress"  =>  $a['permanent_address'],
                        "birthdate"         =>  $a['birthdate'],
                        "gender"            =>  $a['gender'],
                        "civilstatus"       =>  $a['civilstatus'],
                        "position"          =>  ucwords($b['description']),
                        "manager"           =>  ucwords($c['firstname'].' '.$c['lastname']),
                        "startdate"         =>  $a['startdate'],
                        "image"             =>  $a['image']);

    echo json_encode($response);die();
?>