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




$getemail = "SELECT orderid FROM nbus_ticket WHERE orderid='{$orderid}'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);
// $getRowAssoc = mysqli_fetch_assoc($getresult);
// $semail = $getRowAssoc['email'];
if($getrecord<0)
{
// 	if($semail == $email)
// 	{
	echo json_encode(array('msg'=>'not Exist.','status'=>false));
// 	}
}

else if(!empty($orderid))
{
          

	$query1 = "UPDATE nbus_ticket SET status='3' WHERE orderid='{$orderid}'";
          $query = "UPDATE nbus_booking SET booking_status='0'  WHERE order_id='{$orderid}'";


	$result = mysqli_query($con,$query);
	$result2 = mysqli_query($con,$query1);
	if($result && $result2)
	{
		echo json_encode(array('msg'=>'booking Success','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'booking Fail','status'=>false));
	}

          }

    // $date = date('y-m-d h:i:s');
    

else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>