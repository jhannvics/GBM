<?php
include "../../connection.php";
$data = json_decode(file_get_contents("php://input"));
$userID = $data->userID;
session_start();
$sessionid = session_id();
$response = array();

/* for attendance */
date_default_timezone_set("Asia/Manila");
$currentTime = date('Y-m-d');

// $sel = mysqli_query($connection, "SELECT * FROM va WHERE session_id='$sessionid'");
$sel = mysqli_query($connection, "SELECT * FROM va WHERE id='$userID'");
if (mysqli_affected_rows($connection) > 0) {
	$a = mysqli_fetch_array($sel);
	$fullname = ucfirst($a['firstname']) . ' ' . ucfirst($a['lastname']);
	$contact = $a['contact'];
	$email = $a['email'];
	$bdate = $a['birthdate'];
	$address = $a['address'];
	$skill = $a['skills'];
	$image = $a['image'];
	$vid = $a['id'];
	$empstatus = $a['emp_status'];
	$vaRegularization = $a['employment_status'];

	$response[] = array(
		"firstname" => ucfirst($a['firstname']),
		"lastname" => ucfirst($a['lastname']),
		"fullname" => $fullname,
		"contact" => $contact,
		"email" => $email,
		"bdate" => $bdate,
		"address" => $address,
		"skill" => $skill,
		"session" => $sessionid,
		"image" => $image,
		"id" => $vid,
		"birthdate" => $bdate,
		"username" => $a['username'],
		"password" => $a['password'],
		"empstatus" => $empstatus,
		"vaRegularization" => $vaRegularization,
		"sick_credit" => $a['sick_credit'],
		"vacation_credit" => $a['vacation_credit'],
		"currentTime"       =>  $currentTime
	);
}

echo json_encode($response);
die();
