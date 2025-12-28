<?php
include 'database.php';
connection();
global $con;
@header('Content-Type:application/json; charset=UTF-8');
@header('Content-Type: application/x-www-form-urlencoded');
@header('Access-Control-Allow-Origin: *');
@header('Access-Control-Allow-Methods: POST');
@header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');
// $data = json_decode(file_get_contents("php://input"),true);

date_default_timezone_set("Asia/Kolkata");

$fname = $_POST['Firstname'] ?? NULL;
$phone = $_POST['Phone'] ?? NULL;


// $semester = $_POST['semester'] ?? NULL;
// $mob_no = $_POST['mob_no'] ?? NULL;
$email = $_POST['Email'] ?? NULL;
$password = $_POST['Password'] ?? NULL;



$getemail = "SELECT Email FROM nbus_signin WHERE Email='".$email."'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);
// $getRowAssoc = mysqli_fetch_assoc($getresult);
// $semail = $getRowAssoc['email'];
if($getrecord>0)
{
// 	if($semail == $email)
// 	{
	echo json_encode(array('msg'=>'Email Number alreadey Exist.','status'=>false));
// 	}
}

else if(!empty($fname) ||!empty($phone) || !empty($email) || !empty($password))
{
    // $date = date('y-m-d h:i:s');
    $query = "INSERT INTO nbus_signin(Firstname,Phone,Email,Password) VALUES('{$fname}','{$phone}','{$email}','{$password}')";

	$result = mysqli_query($con,$query);
	if($result)
	{
		echo json_encode(array('msg'=>'Registration Success','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'Registration Fail','status'=>false));
	}
}
else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>