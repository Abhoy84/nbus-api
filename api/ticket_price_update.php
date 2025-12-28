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


$price = $_POST['price'] ?? NULL;




$getregno = "SELECT Ticket_price FROM nbus_Admin WHERE Reg_no='".$regno."'";
$getresult = mysqli_query($con,$getregno);
$getrecord = mysqli_num_rows($getresult);
$getRowAssoc = mysqli_fetch_assoc($getresult);
$ticket_price = $getRowAssoc['Ticket_price'];

if( $getrecord>0)
{
  if(!empty($price))
  {
       if($ticket_price!=$price){
           $query = "UPDATE  nbus_Admin SET Ticket_price='{$price}' WHERE Reg_no='{$regno}'";
   
	$result = mysqli_query($con,$query);
	if($result)
	{
		 echo json_encode(array('msg'=>'Price Upate Successfully!','status'=>true,'newprice'=>$price));
	}
	else
	{
		echo json_encode(array('msg'=>'Price Updation Fail','status'=>false));
	}
           
       }
       else{
           echo json_encode(array('msg'=>'No need to change','status'=>false));
           
       }
  }
  else{
      echo json_encode(array('msg'=>'Price not found!','status'=>false));
      
  }
}

else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>