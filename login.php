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

$email=$_POST['email'];
$password=$_POST['password'];

$sql1="SELECT USERID, userrole FROM USERS WHERE email='$email' AND password='$password'";
$result1=sqlsrv_query($connect,$sql1);
$userArray=sqlsrv_fetch_array($result1);

if($userArray){
    $userid=$userArray['USERID'];
    $role=$userArray['userrole'];

    $sql2="UPDATE USERS SET loggedin=0 WHERE userrole='$role'";
    $result2=sqlsrv_query($connect,$sql2);
    $sql3="UPDATE USERS SET loggedin=1 WHERE USERID='$userid'";
    $result3=sqlsrv_query($connect,$sql3);

    if($role=="admin"){
        header("location: admin.php");
    }
    else{
        header("location: menu.php");
    }
}
else{
    header("location: index.php?status=loginfailed");
}

?>
