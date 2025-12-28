<?php
include 'database.php';
connection();
global $con;
@header('Content-Type:application/json; charset=UTF-8');
@header('Content-Type: application/x-www-form-urlencoded');
@header('Access-Control-Allow-Origin: *');
@header('Access-Control-Allow-Methods: POST');
@header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');



$email = $_POST['Email'] ?? NULL;
$password = $_POST['Password'] ?? NULL;
$getemailpass = "select * from nbus_signin where Email = BINARY '".$email."'";
$getresult = mysqli_query($con,$getemailpass);
$getrecord = mysqli_num_rows($getresult);


if($getrecord<=0)
{
	echo json_encode(array('msg'=>'No User Found','status'=>"false"));
}

 else if(!empty($email) || !empty($password))
{
	$getRowAssoc = mysqli_fetch_assoc($getresult);
	$semail = $getRowAssoc['Email'];
	$spassword=$getRowAssoc['Password'];
	$Fname=$getRowAssoc['Firstname'];
	$phone=$getRowAssoc['Phone'];
	$uid=$getRowAssoc['userid'];
	$image=$getRowAssoc['image'];
	if($spassword==$password)
	{
        echo json_encode(array('msg'=>'Login Successfull','status'=>"true",'email'=>$semail,'password'=>$spassword,'fname'=>$Fname,'phone'=>$phone,'uid'=>$uid,'image'=>$image));
    }
	
	else
	{
		echo json_encode(array('msg'=>'Incorrect Password','status'=>"false"));
	}
}
else
{
	echo json_encode(array('msg'=>'Sorry Try Again...','status'=>"false"));
}
?>