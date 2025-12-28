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




$getemail = "SELECT * FROM nbus_ticket WHERE orderid='{$orderid}'";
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

else if(!empty($orderid) )
{
    $query = "SELECT * FROM nbus_ticket WHERE orderid='{$orderid}'";

          
          $result=mysqli_query($con,$query);
          if($result){
                    $getRowAssoc = mysqli_fetch_assoc($result);
                    $busname = $getRowAssoc['busname'];
                    $orderid = $getRowAssoc['orderid'];
                    $start = $getRowAssoc['start'];
                    $end = $getRowAssoc['end'];
                    $date = $getRowAssoc['date'];
                    $time = $getRowAssoc['time'];
                    $seatno = $getRowAssoc['seatno'];
                    $amount = $getRowAssoc['amount'];
                    $booking_status = $getRowAssoc['status'];
                    $userid = $getRowAssoc['userid'];
                    $username = $getRowAssoc['username'];
                    $busid = $getRowAssoc['busid'];

                    echo json_encode(array('msg'=>'get Success','status'=>true,'busname'=>$busname,'start'=>$start,'end'=>$end,'time'=>$time,'date'=>$date,'amount'=>$amount,'id'=>$orderid,'seat'=>$seatno,'booking_status'=>$booking_status,'username'=>$username,'busid'=>$busid,'userid'=>$userid,));


          }
	
	
	else
	{
		echo json_encode(array('msg'=>'get Fail','status'=>false));
	}

          }

    // $date = date('y-m-d h:i:s');
    

else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>