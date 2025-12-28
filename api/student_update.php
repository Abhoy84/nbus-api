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
$temail=$_POST['temail']?? NULL;
$fname = $_POST['firstname'] ?? NULL;
$phone = $_POST['phone'] ?? NULL;
$u_id = $_POST['uid'] ?? NULL;

// $semester = $_POST['semester'] ?? NULL;
// $mob_no = $_POST['mob_no'] ?? NULL;
$email = $_POST['email'] ?? NULL;




$getemail = "SELECT Email,Firstname,Phone FROM nbus_signin WHERE Email='".$temail."'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);
$getRowAssoc = mysqli_fetch_assoc($getresult);
$semail = $getRowAssoc['Email'];
$sname = $getRowAssoc['Firstname'];
$sphone = $getRowAssoc['Phone'];
if( $semail != $email)
{
   $query = "UPDATE  nbus_signin SET Email='{$email}',Firstname='{$fname}',Phone='{$phone}' WHERE userid='{$u_id}'";
   
	$result = mysqli_query($con,$query);
	if($result)
	{
		 echo json_encode(array('msg'=>'Email Upate Successfully!','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'Email Updation Fail','status'=>false));
	}
}

// if($getrecord>0)
else if( $fname!=$sname && $sphone!=$phone)
{
    $query = "UPDATE  nbus_signin SET Firstname='{$fname}',Phone='{$phone}' WHERE userid='{$u_id}'";
   
	$result = mysqli_query($con,$query);
	if($result)
	{
		 echo json_encode(array('msg'=>'name & Phone Upated!','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'Updation Fail','status'=>false));
	}
// 	if($semail == $email)
// 	{
// 	echo json_encode(array('msg'=>'Email alreadey Exist.','status'=>false));
// 	}
}

else if($fname!=$sname)

{
    // $query = "UPDATE  signin SET Firstname='{$fname}',Phone='{$phone}',Email='{$email}' WHERE userid='{$u_id}'";
   $query = "UPDATE  nbus_signin SET Firstname='{$fname}' WHERE userid='{$u_id}'";
	$result = mysqli_query($con,$query);
	if($result)
	{
		 echo json_encode(array('msg'=>'Username Changed!','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'Username Changed Fail!','status'=>false));
	}
}
// sjgjuf
else if($sphone!=$phone)
{
    $query = "UPDATE  nbus_signin SET Firstname='{$fname}',Phone='{$phone}' WHERE userid='{$u_id}'";
   
	$result = mysqli_query($con,$query);
	if($result)
	{
		 echo json_encode(array('msg'=>'Phone Numer Changed!','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'Phone Numer Changed Fail!','status'=>false));
	}
}
else if($semail==$email && $fname==$sname && $sphone==$phone){
     echo json_encode(array('msg'=>'No need to Update','status'=>true));
    
}
else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>