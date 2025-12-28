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
$pid = $_POST['userid'] ?? NULL;

$updepot = $_POST['updepot'] ?? NULL;
$regno = $_POST['busid'] ?? NULL;




$getorderid = "SELECT orderid FROM nbus_ticket WHERE date='{$date}' AND busid='{$regno}' AND userid='{$pid}'AND start='{$updepot}'";
$getresult = mysqli_query($con,$getorderid);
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

else if(!empty($date) && !empty($pid) && !empty($regno))
{
    // $date = date('y-m-d h:i:s');
    $query = "SELECT * FROM nbus_ticket WHERE date='{$date}' AND busid='{$regno}' AND userid='{$pid}'AND start='{$updepot}' AND status='1'";



	$result = mysqli_query($con,$query);
	if($result)
	{
                    $getRowAssoc = mysqli_fetch_assoc($result);
                    $orderid = $getRowAssoc['orderid'];
		echo json_encode(array('msg'=>' Success','orderid'=>$orderid,'status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'Fail','status'=>false,));
	}
}
else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>