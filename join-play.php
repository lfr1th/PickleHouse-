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

$playid=$_POST['playid'];

$sql1="SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='player'";
$result1=sqlsrv_query($connect,$sql1);
$accountarray=sqlsrv_fetch_array($result1);
if($accountarray==false){
    header("location: index.php?status=loginfirst");
}
else{
    $userid=$accountarray['USERID'];

    $sql2="SELECT slots FROM OPENPLAYSESSIONS WHERE SESSIONID='$playid'";
    $result2=sqlsrv_query($connect,$sql2);
    $playarray=sqlsrv_fetch_array($result2);

    $sql3="SELECT COUNT(*) AS joined FROM OPENPLAYJOINS WHERE SESSIONID='$playid' AND status='Ongoing'";
    $result3=sqlsrv_query($connect,$sql3);
    $joinarray=sqlsrv_fetch_array($result3);

    $sql4="SELECT JOINID FROM OPENPLAYJOINS WHERE SESSIONID='$playid' AND USERID='$userid' AND status='Ongoing'";
    $result4=sqlsrv_query($connect,$sql4);
    $alreadyarray=sqlsrv_fetch_array($result4);

    $status="joined";
    if($alreadyarray){
        $status="already";
    }
    else if($joinarray['joined']>=$playarray['slots']){
        $status="full";
    }
    else{
        $sql5="INSERT INTO OPENPLAYJOINS(SESSIONID, USERID, status)
        VALUES('$playid','$userid','Ongoing')";
        $result5=sqlsrv_query($connect,$sql5);

        if($result5==false){
            $status="error";
        }
    }

    header("location: open-play.php?status=$status");
}

?>
