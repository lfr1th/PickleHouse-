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
    $action=$_POST['action'];
    $playid=$_POST['playid'];
    $status="saved";

    if($action=="delete"){
        $sql1="DELETE FROM OPENPLAYJOINS WHERE SESSIONID='$playid'";
        $result1=sqlsrv_query($connect,$sql1);
        $sql2="DELETE FROM OPENPLAYSESSIONS WHERE SESSIONID='$playid'";
        $status="deleted";
    }
    else{
        $opname=$_POST['opname'];
        $optime=$_POST['optime'];
        $price=$_POST['price'];
        $slots=$_POST['slots'];

        if($playid==""){
            $sql2="INSERT INTO OPENPLAYSESSIONS(opname, optime, price, slots)
            VALUES('$opname','$optime','$price','$slots')";
        }
        else{
            $sql2="UPDATE OPENPLAYSESSIONS SET opname='$opname', optime='$optime', price='$price', slots='$slots' WHERE SESSIONID='$playid'";
        }
    }

    $result2=sqlsrv_query($connect,$sql2);
    if($result2==false){
        $status="error";
    }

    header("location: manage-open-plays.php?status=$status");
}

?>
