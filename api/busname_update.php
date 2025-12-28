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


$busname = $_POST['busname'] ?? NULL;




$getregno = "SELECT Bus_name FROM nbus_Admin WHERE Reg_no='".$regno."'";
$getresult = mysqli_query($con,$getregno);
$getrecord = mysqli_num_rows($getresult);
$getRowAssoc = mysqli_fetch_assoc($getresult);
$semail = $getRowAssoc['Bus_name'];

if( $getrecord>0)
{
  if(!empty($busname))
  {
       $query = "UPDATE  nbus_Admin SET Bus_name='{$busname}' WHERE Reg_no='{$regno}'";
   
	$result = mysqli_query($con,$query);
	if($result)
	{
		 echo json_encode(array('msg'=>'Bus name Upate Successfully!','status'=>true,'newname'=>$busname));
	}
	else
	{
		echo json_encode(array('msg'=>'Bus name Updation Fail','status'=>false));
	}
  }
  else{
      echo json_encode(array('msg'=>'Bus name not found!','status'=>false));
      
  }
}

else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>