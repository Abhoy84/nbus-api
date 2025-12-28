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

$bdate = $_POST['date'] ?? NULL;
$date = date('Y-m-d', strtotime($bdate));
$pid = $_POST['pid'] ?? NULL;
$seat = $_POST['seat'] ?? NULL;
$updepot = $_POST['updepot'] ?? NULL;
$regno = $_POST['regno'] ?? NULL;
$seatno = $_POST['seatno'] ?? NULL;



$getemail = "SELECT order_id FROM nbus_booking WHERE booking_date='{$date}'AND updepot='{$updepot}' AND Reg_no='{$regno}'AND booking_status='2' AND userid='{$pid}'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);
// $getRowAssoc = mysqli_fetch_assoc($getresult);
// $semail = $getRowAssoc['email'];
if($getrecord>0)
{
// 	if($semail == $email)
// 	{
	echo json_encode(array('msg'=>'alreadey Exist.','status'=>false));
// 	}
}

else if(!empty($date) &&!empty($pid) && !empty($regno) && !empty($seat) && !empty($seatno))
{
    // $date = date('y-m-d h:i:s');
    $query = "INSERT INTO nbus_booking(booking_date,Reg_no,userid,booking_seat,booking_status,seat,updepot) VALUES('{$date}','{$regno}','{$pid}','{$seatno}','1','{$seat}','{$updepot}')";

	$result = mysqli_query($con,$query);
	if($result)
	{
		echo json_encode(array('msg'=>'booking Success','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'booking Fail','status'=>false));
	}
}
else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>