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

$venueid=$_POST['venueid'];
$courtno=$_POST['courtno'];
$date=$_POST['date'];
$time=$_POST['time'];

$sql1="SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='player'";
$result1=sqlsrv_query($connect,$sql1);
$accountarray=sqlsrv_fetch_array($result1);
if($accountarray==false){
    header("location: index.php?status=loginfirst");
}
else{
    $userid=$accountarray['USERID'];

    $sql2="SELECT courtcount FROM VENUES WHERE VENUEID='$venueid'";
    $result2=sqlsrv_query($connect,$sql2);
    $venuearray=sqlsrv_fetch_array($result2);

    $sql5="SELECT CONVERT(VARCHAR(10), GETDATE(), 23) AS today";
    $result5=sqlsrv_query($connect,$sql5);
    $todayarray=sqlsrv_fetch_array($result5);

    $status="booked";
    if($date < $todayarray['today']){
        $status="pastdate";
    }
    else if($courtno<1 || $courtno>$venuearray['courtcount']){
        $status="error";
    }
    else{
        $sql3="SELECT BOOKINGID FROM BOOKINGS WHERE VENUEID='$venueid' AND courtno='$courtno' AND bookingdate='$date' AND starttime='$time' AND bookingstatus<>'Cancelled'";
        $result3=sqlsrv_query($connect,$sql3);
        $takenarray=sqlsrv_fetch_array($result3);

        if($takenarray){
            $status="taken";
        }
        else{
            $sql4="INSERT INTO BOOKINGS(USERID, VENUEID, courtno, bookingdate, starttime, bookingstatus)
            VALUES('$userid','$venueid','$courtno','$date','$time','Pending')";
            $result4=sqlsrv_query($connect,$sql4);

            if($result4==false){
                $status="error";
            }
        }
    }

    header("location: court-rental.php?status=$status&venue=$venueid&court=$courtno&date=$date");
}

?>
