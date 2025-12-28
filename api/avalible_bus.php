<?php
include 'database.php';
connection();
global $con;
@header('Content-Type:application/json; charset=UTF-8');
@header('Content-Type: application/x-www-form-urlencoded');
@header('Access-Control-Allow-Origin: *');
@header('Access-Control-Allow-Methods: POST');
@header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');
//$data = json_decode(file_get_contents("php://input"),true);
$pickupPoint = $_POST['pickup_point'];
    $destination = $_POST['destination'];
    //  $matchedBuses = array();

	$query = "SELECT * FROM nbus_Admin WHERE Status='1' AND Up_depot IN('{$pickupPoint}','{$destination}') AND Down_depot IN('{$pickupPoint}','{$destination}')";

		$result = mysqli_query($con,$query);
		$countrecord = mysqli_num_rows($result);
		if($countrecord>0)
		{
				while($record = mysqli_fetch_assoc($result))
			{
				$getrecord[] = $record;
			}
            
			echo json_encode(array('msg'=>'Record Found','data'=>$getrecord,'status'=>"true"));
		}

		else
		{
			echo json_encode(array('msg'=>'Record Not Found','status'=>"false"));
		}
	
?>


