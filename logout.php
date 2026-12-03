<?php

$servername="LAPTOP-N1TK52NE\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"webdev",
    "Uid"=>"",
    "pwd"=>""
];

$connect = sqlsrv_connect($servername, $connectionOptions);

if($connect==false)
    die("Error, unable to connect to the database.");

$role="player";
if(isset($_GET['role'])){
    $role=$_GET['role'];
}

$sql1="UPDATE USERS SET loggedin=0 WHERE userrole='$role'";
$result1=sqlsrv_query($connect,$sql1);

header("location: index.php");

?>
