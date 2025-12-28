<?php
include 'database.php';
connection();
global $con;
@header('Content-Type:application/json; charset=UTF-8');
@header('Content-Type: application/x-www-form-urlencoded');
@header('Access-Control-Allow-Origin: *');
@header('Access-Control-Allow-Methods: GET');
@header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');
//$data = json_decode(file_get_contents("php://input"),true);
$busid = $_POST['busid'] ?? NULL;
$d = $_POST['date'] ?? NULL;
$date = date('Y-m-d', strtotime($d));
$start = $_POST['start'] ?? NULL;


	$query = "SELECT * FROM nbus_ticket WHERE busid='{$busid}' AND date='{$date}' AND start='{$start}'";

		$result = mysqli_query($con,$query);
		$countrecord = mysqli_num_rows($result);
		if($countrecord>0)
		{
				while($record = mysqli_fetch_assoc($result))
			{
				$getrecord[] = $record;
			}
			echo json_encode(array('msg'=>'Record Found','data'=>$getrecord,'status'=>true));
		}

		else
		{
			echo json_encode(array('msg'=>'Record Not Found','status'=>false));
		}
	
?>


