<?php include"../../connection.php";
    $data = json_decode(file_get_contents("php://input"));
    $vaID = $data->vaID;
    $workemail = mysqli_real_escape_string($connection, $data->workemail);
    $personalemail = mysqli_real_escape_string($connection, $data->personalemail);
    $contact = mysqli_real_escape_string($connection, $data->contact);
    $birthplace = mysqli_real_escape_string($connection, $data->birthplace);
    $presentaddress = mysqli_real_escape_string($connection, $data->presentaddress);
    $permanentaddress = mysqli_real_escape_string($connection, $data->permanentaddress);
    $birthdate =$data->birthdate;

    mysqli_query($connection, "UPDATE va SET email='$workemail',personal_email='$personalemail',contact='$contact',birthplace='$birthplace',address='$presentaddress',permanent_address='$permanentaddress',birthdate='$birthdate' WHERE id='$vaID'");
    
?>