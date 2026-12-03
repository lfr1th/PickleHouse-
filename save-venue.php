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
    $venueid=$_POST['venueid'];
    $status="saved";

    $sql1="SELECT COUNT(*) AS total FROM VENUES";
    $result1=sqlsrv_query($connect,$sql1);
    $totalarray=sqlsrv_fetch_array($result1);

    if($action=="delete"){
        $sql2="DELETE FROM BOOKINGS WHERE VENUEID='$venueid'";
        $result2=sqlsrv_query($connect,$sql2);
        $sql3="DELETE FROM VENUES WHERE VENUEID='$venueid'";
        $result3=sqlsrv_query($connect,$sql3);
        $status="deleted";
        if($result3==false){
            $status="error";
        }
    }
    else if($venueid=="" && $totalarray['total']>=2){
        $status="limit";
    }
    else{
        $venuename=$_POST['venue_name'];
        $location=$_POST['location'];
        $courtcount=$_POST['court_count'];
        $about=$_POST['about'];

        $photo="";
        if($_FILES['photo']['name']!=""){
            $photo="uploads/".basename($_FILES['photo']['name']);
            $filetype=pathinfo($photo, PATHINFO_EXTENSION);

            if(in_array(strtolower($filetype),array('jpg','png','jpeg'))){
                move_uploaded_file($_FILES['photo']['tmp_name'],$photo);
            }
            else{
                $status="badtype";
            }
        }

        if($status=="saved"){
            if($venueid==""){
                $sql4="INSERT INTO VENUES(venuename, location, courtcount, about, photo)
                VALUES('$venuename','$location','$courtcount','$about','$photo')";
            }
            else{
                $sql4="UPDATE VENUES SET venuename='$venuename', location='$location', courtcount='$courtcount', about='$about' WHERE VENUEID='$venueid'";
            }
            $result4=sqlsrv_query($connect,$sql4);

            if($result4==false){
                $status="error";
            }
            else if($photo!="" && $venueid!=""){
                $sql5="UPDATE VENUES SET photo='$photo' WHERE VENUEID='$venueid'";
                $result5=sqlsrv_query($connect,$sql5);
            }
        }
    }

    header("location: manage-court-rental.php?status=$status");
}

?>
