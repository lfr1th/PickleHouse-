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

$sql0="SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='admin'";
$result0=sqlsrv_query($connect,$sql0);
$adminarray=sqlsrv_fetch_array($result0);

if($adminarray==false){
    header("location: index.php?status=loginfirst");
}
else{
    $bookingid=$_POST['bookingid'];
    $bookingstatus=$_POST['bstatus'];

    if($bookingstatus!="Confirmed"){
        $bookingstatus="Cancelled";
    }

    $sql1="UPDATE BOOKINGS SET bookingstatus='$bookingstatus' WHERE BOOKINGID='$bookingid' AND datefinished IS NULL";
    $result1=sqlsrv_query($connect,$sql1);

    $status="saved";
    if($result1==false){
        $status="error";
    }

    header("location: manage-bookings.php?status=$status");
}

?>
