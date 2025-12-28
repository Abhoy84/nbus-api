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

$regno = $_POST['regno'] ?? NULL;
$row = $_POST['row'] ?? NULL;


// $semester = $_POST['semester'] ?? NULL;
// $mob_no = $_POST['mob_no'] ?? NULL;
$column = $_POST['column'] ?? NULL;
$inactive = $_POST['inactive'] ?? NULL;



$getemail = "SELECT Reg_no FROM nbus_seatinfo WHERE Reg_no='".$regno."'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);
// $getRowAssoc = mysqli_fetch_assoc($getresult);
// $semail = $getRowAssoc['email'];
if($getrecord>0)
{
// 	if($semail == $email)
// 	{
	echo json_encode(array('msg'=>' alreadey Exist.','status'=>false));
// 	}
}

else if(!empty($regno) ||!empty($row) || !empty($column) || !empty($inactive))
{
    // $date = date('y-m-d h:i:s');
    $query = "INSERT INTO nbus_seatinfo(Reg_no,row,col,inactive) VALUES('{$regno}','{$row}','{$column}','{$inactive}')";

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