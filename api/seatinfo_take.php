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


$reg_no = $_POST['regno'] ?? NULL;

$up_depot = $_POST['updepot'] ?? NULL;

$pid = $_POST['pid'] ?? NULL;
$keydate = $_POST['date'] ?? NULL;
$date = date('Y-m-d', strtotime($keydate));




$getregno = "SELECT * FROM nbus_seatinfo WHERE Reg_no='".$reg_no."'";
$getresult = mysqli_query($con,$getregno);
$getrecord = mysqli_num_rows($getresult);
// $getRowAssoc = mysqli_fetch_assoc($getresult);
// $semail = $getRowAssoc['email'];
if($getrecord<0)
{
// 	if($semail == $email)
// 	{
	echo json_encode(array('msg'=>'Bus Not found.','status'=>"false"));
// 	}
}
else if(!empty($reg_no) ||!empty($up_depot) || !empty($pid) || !empty($date))
{

    
    $query1 = "SELECT booking_seat FROM nbus_booking WHERE Reg_no='{$reg_no}' AND userid='{$pid}' AND booking_date='{$date}' AND booking_status='2' AND updepot='{$up_depot}'";
    $query2= "SELECT GROUP_CONCAT(booking_seat) FROM nbus_booking WHERE Reg_no='{$reg_no}' AND booking_date='{$date}' AND booking_status='2' AND updepot='{$up_depot}'";

    $result1 = mysqli_query($con,$query1);
    $result2 = mysqli_query($con,$query2);
	if($result1&& $result2)
	{
                  
                    $getRowAssoc = mysqli_fetch_assoc($result1);
	$userselected = $getRowAssoc['booking_seat'];
	$orderid=$getRowAssoc['order_id'];
	$getRowAssoc = mysqli_fetch_assoc($result2);
	$totalreserved = $getRowAssoc['GROUP_CONCAT(booking_seat)'];
	$getRowAssoc = mysqli_fetch_assoc($getresult);
	$row=$getRowAssoc['row'];
	$col=$getRowAssoc['col'];
	$inactive=$getRowAssoc['inactive'];



	if($totalreserved!=null && $userselected!=null){
		echo json_encode(array('msg'=>'data found','date'=>$date,'orderid'=>$orderid,'userselected'=>$userselected,'status'=>"alltrue",'totalreserved'=>$totalreserved,'row'=>$row,'col'=>$col,'inactive'=>$inactive));

	}
	else if($userselected==null && $totalreserved!=null){
		echo json_encode(array('msg'=>'data found','status'=>"onetrue",'totalreserved'=>$totalreserved,'row'=>$row,'col'=>$col,'inactive'=>$inactive));


	}
	else if($totalreserved==null && $userselected==null && $row!=null){
		echo json_encode(array('msg'=>'data found','status'=>"true",'row'=>$row,'col'=>$col,'inactive'=>$inactive));


	}
	else{
		echo json_encode(array('msg'=>'All false','status'=>false));


	}
	}
	
	else
	{
		echo json_encode(array('msg'=>'Sorry, some times...','status'=>false));
		
	}
}



else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>