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

$sql1="SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='player'";
$result1=sqlsrv_query($connect,$sql1);
$accountarray=sqlsrv_fetch_array($result1);
if($accountarray==false){
    header("location: index.php?status=loginfirst");
}
else{
    $userid=$accountarray['USERID'];

    $sql2="UPDATE USERS SET fullname='$fullname', email='$email' WHERE USERID='$userid'";
    $result2=sqlsrv_query($connect,$sql2);

    $status="saved";
    if($result2==false){
        $errors=sqlsrv_errors();
        $status="error";
        if($errors[0]['code']==2627){
            $status="emailtaken";
        }
    }
    else{
        if($_FILES['photo']['name']!=""){
            $photo="uploads/user".$userid."_".basename($_FILES['photo']['name']);
            $filetype=pathinfo($photo, PATHINFO_EXTENSION);

            if(in_array(strtolower($filetype),array('jpg','png','jpeg'))){
                move_uploaded_file($_FILES['photo']['tmp_name'],$photo);
            }
            else{
                $status="badtype";
            }
        }

        if($status=="saved" && $_FILES['photo']['name']!=""){
            $sql3="UPDATE USERS SET photo='$photo' WHERE USERID='$userid'";
            $result3=sqlsrv_query($connect,$sql3);
        }
    }

    header("location: profile.php?status=$status");
}

?>
