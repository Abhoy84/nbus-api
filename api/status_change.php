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
// $passcode = $_POST['passcode'] ?? NULL;
$getemail = "SELECT Status FROM nbus_Admin WHERE Reg_no='".$regno."'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);
$getRowAssoc = mysqli_fetch_assoc($getresult);
$busstatus=$getRowAssoc['Status'];


if($getrecord<=0)
{
	echo json_encode(array('msg'=>'No bus Found','status'=>"false"));
}

 else if($busstatus=='0'||$busstatus=='1' )
{
	
	
	
	
	
	if($busstatus=='0')
	{
	    $busstatus='1';
	    $query = "UPDATE  nbus_Admin SET Status ='{$busstatus}' WHERE Reg_no ='{$regno}'";
   
	    $result = mysqli_query($con,$query);
        if($result){
            echo json_encode(array('msg'=>'ON','status'=>"true",'st'=>$busstatus));
        }
        else{
            echo json_encode(array('msg'=>'ON change fail','status'=>"false",));
            
        }
      
    }
	
	else
	{
	    $busstatus='0';
	     $query = "UPDATE  nbus_Admin SET Status='{$busstatus}' WHERE Reg_no='{$regno}'";
   
	    $result = mysqli_query($con,$query);
        if($result){
            echo json_encode(array('msg'=>'OFF','status'=>"true",'st'=>$busstatus));
        }
        else{
            echo json_encode(array('msg'=>'OFF change fail','status'=>"false",));
            
        }
	
	}
}
else
{
	echo json_encode(array('msg'=>'Sorry Try Again...','status'=>"false"));
}
?>