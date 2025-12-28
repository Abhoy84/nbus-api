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

$name = $_POST['name'] ?? NULL;
$age = $_POST['age'] ?? NULL;
$gender = $_POST['gender'] ?? NULL;
$orderid = $_POST['orderid'] ?? NULL;





// $getRowAssoc = mysqli_fetch_assoc($getresult);
// $semail = $getRowAssoc['email'];


 if(!empty($name) &&!empty($orderid) && !empty($gender) && !empty($age))
{
    // $date = date('y-m-d h:i:s');
    $query = "INSERT INTO nbus_passenger(name,age,gender,order_id) VALUES('{$name}','{$age}','{$gender}','{$orderid}')";

	$result = mysqli_query($con,$query);
	if($result)
	{
		echo json_encode(array('msg'=>'Add Success','status'=>true));
	}
	else
	{
		echo json_encode(array('msg'=>'Add Fail','status'=>false));
	}
}
else
{
	echo json_encode(array('msg'=>'Sorry, Please try after some times...','status'=>false));
}
?>