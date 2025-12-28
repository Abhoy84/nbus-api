<?php
include 'database.php';
connection();
global $con;
@header('Content-Type:application/json; charset=UTF-8');
@header('Content-Type: application/x-www-form-urlencoded');
@header('Access-Control-Allow-Origin: *');
@header('Access-Control-Allow-Methods: POST');
@header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');



// $email = $_POST['Email'] ?? NULL;
$regno= $_POST['regno'] ?? NULL;
$passcode = $_POST['passcode'] ?? NULL;
$getemail = "SELECT * FROM nbus_Admin WHERE Reg_no='".$regno."'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);


if($getrecord<=0)
{
	echo json_encode(array('msg'=>'No Admin Found','status'=>"false"));
}

 else if( !empty($passcode))
{
	$getRowAssoc = mysqli_fetch_assoc($getresult);
    $name=$getRowAssoc['Name'];
    $phone=$getRowAssoc['Phone'];
	$semail = $getRowAssoc['Email'];
	$spasscode=$getRowAssoc['Passcode'];
    $bus_name=$getRowAssoc['Bus_name'];
	$reg_no=$getRowAssoc['Reg_no'];
    $seat_no=$getRowAssoc['Seat_no'];
	$type=$getRowAssoc['Type'];
    $up_depot=$getRowAssoc['Up_depot'];
	$up_time=$getRowAssoc['Up_time'];
    $up_tv_time=$getRowAssoc['Up_travel_time'];
    $down_depot=$getRowAssoc['Down_depot'];
	$down_time=$getRowAssoc['Down_time'];
    $down_tv_time=$getRowAssoc['Down_travel_time'];
	$busstatus=$getRowAssoc['Status'];
	$ticketprice=$getRowAssoc['Ticket_price'];
	$busimage=$getRowAssoc['Bus_image'];
	
	
	
	if($spasscode==$passcode)
	{
        echo json_encode(array('msg'=>'Login Successfull','status'=>"true",
        'email'=>$semail,
        'passcode'=>$spasscode,
        'name'=>$name,
        'phone'=>$phone,
        'busname'=>$bus_name,
        
        'regno'=>$reg_no,
        'seatno'=>$seat_no,
        'type'=>$type,
        'updepot'=>$up_depot,
        'uptime'=>$up_time,
        'uptvtime'=>$up_tv_time,
        'downdepot'=>$down_depot,
        'downtime'=>$down_time,
        'downtvtime'=>$down_tv_time,
        'busstatus'=>$busstatus,
        'ticketprice'=>$ticketprice,
        'busimage'=>$busimage));
    }
	
	else
	{
		echo json_encode(array('msg'=>'Incorrect Passcode','status'=>"false"));
	}
}
else
{
	echo json_encode(array('msg'=>'Sorry Try Again...','status'=>"false"));
}
?>