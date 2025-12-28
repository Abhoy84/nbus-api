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
$orderid= $_POST['orderid'] ?? NULL;
// $passcode = $_POST['passcode'] ?? NULL;
$getemail = "SELECT * FROM nbus_ticket WHERE orderid='".$orderid."'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);
$getRowAssoc = mysqli_fetch_assoc($getresult);
$busstatus=$getRowAssoc['status'];


if($getrecord<0)
{
	echo json_encode(array('msg'=>'No bus Found','status'=>"false"));
}

 else if($busstatus=='1' )
{
          $query = "UPDATE  nbus_ticket SET status ='2' WHERE orderid ='{$orderid}'";
   
          $result = mysqli_query($con,$query);
    if($result){
        echo json_encode(array('msg'=>'success','status'=>true));
    }
    else{
        echo json_encode(array('msg'=>' fail','status'=>false));
        
    }
	
	
	
	
}
else
{
	echo json_encode(array('msg'=>'Sorry Try Again...','status'=>"false"));
}
?>