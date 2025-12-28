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


$orderid = $_POST['orderid'] ?? NULL;
$from = $_POST['from'] ?? NULL;
$to = $_POST['to'] ?? NULL;
$time = $_POST['time'] ?? NULL;
$amount = $_POST['amount'] ?? NULL;
$busname = $_POST['busname'] ?? NULL;
$username = $_POST['username'] ?? NULL;
$busid = $_POST['busid'] ?? NULL;



$getemail = "SELECT orderid FROM nbus_ticket WHERE orderid='{$orderid}'";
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

else if(!empty($orderid) &&!empty($from) && !empty($to) && !empty($time) && !empty($amount)&& !empty($busname)&& !empty($username)&& !empty($busid))
{
          $query2 = "SELECT * FROM nbus_booking WHERE order_id='{$orderid}'";
          $result2=mysqli_query($con,$query2);
          if($result2){
                    $getRowAssoc = mysqli_fetch_assoc($result2);
                    $userid = $getRowAssoc['userid'];
                    $date = $getRowAssoc['booking_date'];
                    $seat = $getRowAssoc['seat'];

          $query = "INSERT INTO nbus_ticket(busname,orderid,start,end,date,time,seatno,amount,status,userid,username,busid) VALUES('{$busname}','{$orderid}','{$from}','{$to}','{$date}','{$time}','{$seat}','{$amount}','1','{$userid}','{$username}','{$busid}')";
	$query1 = "UPDATE nbus_booking SET booking_status='2' WHERE Reg_no='{$busid}' AND userid='{$userid}' AND booking_date='{$date}' AND updepot='{$from}'";

	$result = mysqli_query($con,$query);
	$result1 = mysqli_query($con,$query1);
	if($result && $result1)
	{
		echo json_encode(array('msg'=>'booking Success','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'booking Fail','status'=>false));
	}

          }

    // $date = date('y-m-d h:i:s');
    
}
else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>