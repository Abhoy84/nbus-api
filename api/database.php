<!-- <?php
$con;
function connection()
{
	global $con;
	$hostname = "localhost";
	$username = "bca21app";
	$password = "bca21app";
	$db = "bca21db";
	$con = mysqli_connect($hostname,$username,$password,$db);
}
?> -->


<?php
$con = null;

function connection() {
    global $con;

    $con = mysqli_connect(
        getenv("MYSQLHOST"),
        getenv("MYSQLUSER"),
        getenv("MYSQLPASSWORD"),
        getenv("MYSQLDATABASE"),
        getenv("MYSQLPORT")
    );

    if (!$con) {
        echo json_encode([
            "status" => false,
            "msg" => "Database connection failed"
        ]);
        exit;
    }
}
?>
