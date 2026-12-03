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

$joinid=$_POST['joinid'];
$playstatus=$_POST['status'];

$sql1="SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='player'";
$result1=sqlsrv_query($connect,$sql1);
$accountarray=sqlsrv_fetch_array($result1);
if($accountarray==false){
    header("location: index.php?status=loginfirst");
}
else{
    $userid=$accountarray['USERID'];

    if($playstatus=="Finished"){
        $sql2="UPDATE OPENPLAYJOINS SET status='Finished', datefinished=GETDATE() WHERE JOINID='$joinid' AND USERID='$userid'";
    }
    else{
        $sql2="UPDATE OPENPLAYJOINS SET status='Ongoing', datefinished=NULL WHERE JOINID='$joinid' AND USERID='$userid'";
    }
    $result2=sqlsrv_query($connect,$sql2);

    $status="saved";
    if($result2==false){
        $status="error";
    }

    header("location: profile.php?status=$status");
}

?>
