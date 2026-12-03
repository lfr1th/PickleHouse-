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

$fullname=$_POST['full_name'];
$email=$_POST['email'];
$password=$_POST['password'];

$sql1="INSERT INTO USERS(fullname, email, password, userrole)
VALUES('$fullname','$email','$password','player')";
$result1=sqlsrv_query($connect,$sql1);

if($result1){
    $sql2="SELECT MAX(USERID) AS USERID FROM USERS";
    $result2=sqlsrv_query($connect,$sql2);
    $accountarray=sqlsrv_fetch_array($result2);
    $userid=$accountarray['USERID'];

    $sql3="UPDATE USERS SET loggedin=0 WHERE userrole='player'";
    $result3=sqlsrv_query($connect,$sql3);
    $sql4="UPDATE USERS SET loggedin=1 WHERE USERID='$userid'";
    $result4=sqlsrv_query($connect,$sql4);

    header("location: menu.php?status=registered");
}
else{
    $errors=sqlsrv_errors();
    $status="error";
    if($errors[0]['code']==2627){
        $status="emailtaken";
    }
    header("location: index.php?status=$status");
}

?>
