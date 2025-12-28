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
$email= $_POST['email'] ?? NULL;
$pass = $_POST['pass'] ?? NULL;
$getemail = "SELECT Email FROM nbus_signin WHERE Email='".$email."'";
$getresult = mysqli_query($con,$getemail);
$getrecord = mysqli_num_rows($getresult);




if($getrecord<=0)
{
	echo json_encode(array('msg'=>'No user Found','status'=>"false"));
}

 else if(!empty($pass) )
{
	
	
	
	
	
	
	    $query = "UPDATE  nbus_signin SET Password ='{$pass}' WHERE Email ='{$email}'";
   
	    $result = mysqli_query($con,$query);
        if($result){
            echo json_encode(array('msg'=>'change successfully!','status'=>"true",'pass'=>$pass));
        }
        else{
            echo json_encode(array('msg'=>' change fail','status'=>"false",));
            
        }
      
    
	
}
else
{
	echo json_encode(array('msg'=>'Sorry Try Again...','status'=>"false"));
}
?>