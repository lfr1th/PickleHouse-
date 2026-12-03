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

$bookingid=$_POST['bookingid'];

$sql1="SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='player'";
$result1=sqlsrv_query($connect,$sql1);
$accountarray=sqlsrv_fetch_array($result1);

if($accountarray==false){
    header("location: index.php?status=loginfirst");
}
else{
    $userid=$accountarray['USERID'];

    $sql2="UPDATE BOOKINGS SET datefinished=GETDATE() WHERE BOOKINGID='$bookingid' AND USERID='$userid' AND bookingstatus='Confirmed' AND datefinished IS NULL AND bookingdate<=CONVERT(VARCHAR(10), GETDATE(), 23)";
    $result2=sqlsrv_query($connect,$sql2);

    $status="finished";
    if($result2==false){
        $status="error";
    }

    header("location: profile.php?status=$status");
}

?>
