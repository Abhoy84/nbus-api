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

$name = $_POST['name'] ?? NULL;
$phone = $_POST['phone'] ?? NULL;
$email = $_POST['email'] ?? NULL;
$passcode = $_POST['passcode'] ?? NULL;
$bus_name = $_POST['busname'] ?? NULL;
$reg_no = $_POST['regno'] ?? NULL;
$seat = $_POST['seatno'] ?? NULL;
$type = $_POST['type'] ?? NULL;
$up_depot = $_POST['updepot'] ?? NULL;
$up_time = $_POST['uptime'] ?? NULL;
$up_tv_time = $_POST['uptraveltime'] ?? NULL;
$down_depot = $_POST['downdepot'] ?? NULL;
$down_time = $_POST['downtime'] ?? NULL;
$down_tv_time = $_POST['downtraveltime'] ?? NULL;
$busstatus = $_POST['status'] ?? NULL;
$ticketprice = $_POST['ticketprice'] ?? NULL;

$getregno = "SELECT Reg_no FROM nbus_Admin WHERE Reg_no='".$reg_no."'";
$getresult = mysqli_query($con,$getregno);
$getrecord = mysqli_num_rows($getresult);
// $getRowAssoc = mysqli_fetch_assoc($getresult);
// $semail = $getRowAssoc['email'];
if($getrecord>0)
{
// 	if($semail == $email)
// 	{
	echo json_encode(array('msg'=>'Bus Number alreadey Exist.','status'=>false));
// 	}
}

else if(!empty($name) ||!empty($phone) || !empty($email) || !empty($passcode) || !empty($bus_name) || !empty($reg_no) || !empty($seat) || !empty($type) || !empty($up_depot) || !empty($up_time) || !empty($up_tv_time) || !empty($down_depot) || !empty($down_time) || !empty($down_tv_time))
{
    // $date = date('y-m-d h:i:s');
    $query = "INSERT INTO nbus_Admin(Name,Phone,Email,Passcode,Bus_name,Reg_no,Seat_no,Type,Up_depot,Up_time,Up_travel_time,Down_depot,Down_time,Down_travel_time,Ticket_price) VALUES('{$name}','{$phone}','{$email}','{$passcode}','{$bus_name}','{$reg_no}','{$seat}','{$type}','{$up_depot}','{$up_time}','{$up_tv_time}','{$down_depot}','{$down_time}','{$down_tv_time}','{$ticketprice}')";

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