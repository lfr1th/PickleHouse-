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

$badge=["Confirmed"=>"bg-success","Pending"=>"bg-warning text-dark","Cancelled"=>"bg-secondary"];
$sql1="SELECT fullname, email, photo FROM USERS WHERE loggedin=1 AND userrole='player'";
$result1=sqlsrv_query($connect,$sql1);
$user=false;
if($result1){
    $user=sqlsrv_fetch_array($result1);
}

$name="Player";
$email="";
$photo="";
if($user){
    $name=$user['fullname'];
    $email=$user['email'];
    $photo=$user['photo'];
}
else{
    header("location: index.php?status=loginfirst");
}

$sql2="SELECT j.JOINID, s.opname, s.optime FROM OPENPLAYJOINS j JOIN OPENPLAYSESSIONS s ON j.SESSIONID=s.SESSIONID JOIN USERS u ON j.USERID=u.USERID WHERE u.loggedin=1 AND u.userrole='player' AND j.status='Ongoing' ORDER BY j.JOINID DESC";
$result2=sqlsrv_query($connect,$sql2);

$sql3="SELECT s.opname, s.optime FROM OPENPLAYJOINS j JOIN OPENPLAYSESSIONS s ON j.SESSIONID=s.SESSIONID JOIN USERS u ON j.USERID=u.USERID WHERE u.loggedin=1 AND u.userrole='player' AND j.status='Finished' ORDER BY j.datefinished DESC";
$result3=sqlsrv_query($connect,$sql3);

$sql4="SELECT b.BOOKINGID, v.venuename, b.courtno, b.bookingdate, b.starttime, b.bookingstatus FROM BOOKINGS b JOIN VENUES v ON b.VENUEID=v.VENUEID JOIN USERS u ON b.USERID=u.USERID WHERE u.loggedin=1 AND u.userrole='player' AND b.datefinished IS NULL ORDER BY b.bookingdate DESC";
$result4=sqlsrv_query($connect,$sql4);

$sql5="SELECT v.venuename, b.courtno, b.bookingdate, b.starttime FROM BOOKINGS b JOIN VENUES v ON b.VENUEID=v.VENUEID JOIN USERS u ON b.USERID=u.USERID WHERE u.loggedin=1 AND u.userrole='player' AND b.datefinished IS NOT NULL ORDER BY b.datefinished DESC";
$result5=sqlsrv_query($connect,$sql5);

$sql6="SELECT CONVERT(VARCHAR(10), GETDATE(), 23) AS today";
$result6=sqlsrv_query($connect,$sql6);
$todayarray=sqlsrv_fetch_array($result6);
$today=$todayarray['today'];

$status="";
if(isset($_GET['status'])){
    $status=$_GET['status'];
}

$messages=[
    "saved"=>["success","Saved!","Your changes were saved."],
    "finished"=>["success","Saved!","The booking was moved to your Play History."],
    "emailtaken"=>["danger","Not Accepted","This email is already registered. Please use a different email."],
    "badtype"=>["danger","Not Saved","The photo must be a jpg, jpeg or png file."],
    "error"=>["danger","Not Saved","Something went wrong. Please check the details and try again."]
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile | PickleHouse</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold text-orange d-flex align-items-center" href="menu.php"><span class="dball"><i class="fa-solid fa-star"></i></span>PickleHouse</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="menu.php">Main Menu</a></li>
          <li class="nav-item"><a class="nav-link" href="open-play.php">Open Play</a></li>
          <li class="nav-item"><a class="nav-link" href="court-rental.php">Court Rental</a></li>
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="profile.php">My Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php?role=player">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="dball-strip text-center py-1"><span class="dball-lg">★</span><span class="dball-lg">★★</span><span class="dball-lg">★★★</span><span class="dball-lg">★★★★</span><span class="dball-lg">★★★★★</span><span class="dball-lg">★★★★★★</span><span class="dball-lg">★★★★★★★</span></div>

  <section class="bg-sky py-5">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-12 col-md-6 d-flex align-items-center gap-4">
          <div>
            <h1 class="display-4 fw-bold text-orange">HELLO<br><?php echo $name; ?>!</h1>
            <p class="text-secondary mb-2"><?php echo $email; ?></p>
            <button type="button" class="btn btn-blue btn-sm" data-bs-toggle="modal" data-bs-target="#editProfile">EDIT PROFILE</button>
          </div>
          <div class="avatar d-flex align-items-center justify-content-center">
            <?php if($photo!=""){ ?><img src="<?php echo $photo; ?>" alt="Profile photo"><?php } else { ?><i class="fa-solid fa-user-ninja fa-4x"></i><?php } ?>
          </div>
        </div>
        <div class="col-12 col-md-6">
          <h3 class="mb-3">MY UPCOMING PLAYS:</h3>
<?php $n=0; while($result2 && ($row=sqlsrv_fetch_array($result2))){ $n++; ?>
          <div class="card shadow-sm border-0 mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <h6 class="fw-bold mb-0"><?php echo $row['opname']; ?></h6>
                <small class="text-muted"><?php echo $row['optime']; ?></small>
              </div>
              <button type="button" class="btn btn-sm btn-blue" data-bs-toggle="modal" data-bs-target="#status<?php echo $row['JOINID']; ?>">Update Status</button>
            </div>
          </div>

  <div class="modal fade" id="status<?php echo $row['JOINID']; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="update-status.php" method="post">
          <div class="modal-header">
            <h5 class="modal-title">Play Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="joinid" value="<?php echo $row['JOINID']; ?>">
              What is the status of <strong><?php echo $row['opname']; ?></strong>? Finished plays move to your Play History.
          </div>
          <div class="modal-footer">
            <button type="submit" name="status" value="Ongoing" class="btn btn-secondary">Ongoing</button>
            <button type="submit" name="status" value="Finished" class="btn btn-orange">Finished</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php } if($n==0){ ?>
          <div class="card shadow-sm border-0">
            <div class="card-body text-center">
              <p class="text-secondary mb-3">No upcoming plays yet.</p>
              <a href="open-play.php" class="btn btn-orange btn-sm">FIND AN OPEN PLAY</a>
            </div>
          </div>
<?php } ?>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-cream py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-12 col-md-6">
          <div class="card h-100 border-0 shadow-sm"><div class="card-body">
            <h5 class="fw-bold text-orange">PLAY HISTORY</h5>
<?php $n=0; while($result3 && ($row=sqlsrv_fetch_array($result3))){ $n++; ?>
            <p class="text-secondary mb-2"><strong>Open Play:</strong> <?php echo $row['opname']; ?>, <?php echo $row['optime']; ?> <span class="badge bg-success">Finished</span></p>
<?php } while($result5 && ($row=sqlsrv_fetch_array($result5))){ $n++; ?>
            <p class="text-secondary mb-2"><strong>Court Rental:</strong> <?php echo $row['venuename']; ?> Court <?php echo $row['courtno']; ?> · <?php echo $row['bookingdate']; ?>, <?php echo $row['starttime']; ?> <span class="badge bg-success">Finished</span></p>
<?php } if($n==0){ ?>
            <p class="text-secondary mb-0">No play history yet.</p>
<?php } ?>
          </div></div>
        </div>
        <div class="col-12 col-md-6">
          <div class="card h-100 border-0 shadow-sm"><div class="card-body">
            <h5 class="fw-bold text-orange">BOOKINGS</h5>
<?php $n=0; while($result4 && ($row=sqlsrv_fetch_array($result4))){ $n++; ?>
              <div class="mb-3">
                <p class="text-secondary mb-1"><?php echo $row['venuename']; ?> Court <?php echo $row['courtno']; ?> · <?php echo $row['bookingdate']; ?>, <?php echo $row['starttime']; ?> <span class="badge <?php echo $badge[$row['bookingstatus']]; ?>"><?php echo $row['bookingstatus']; ?></span></p>
                <?php if($row['bookingstatus']=="Confirmed" && $row['bookingdate']<=$today){ ?>
                <form action="finish-booking.php" method="post">
                  <input type="hidden" name="bookingid" value="<?php echo $row['BOOKINGID']; ?>">
                  <button type="submit" class="btn btn-sm btn-orange">Mark as Finished</button>
                </form>
                <?php } ?>
              </div>
<?php } if($n==0){ ?>
              <p class="text-secondary mb-0">No bookings yet.</p>
<?php } ?>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <div class="modal fade" id="editProfile" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="update-profile.php" method="post" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Edit Profile</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-bold">Full Name</label>
              <input type="text" class="form-control" name="full_name" value="<?php echo $name; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Email</label>
              <input type="email" class="form-control" name="email" value="<?php echo $email; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Profile Photo (optional, jpg, jpeg or png)</label>
              <input type="file" class="form-control" name="photo">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-orange">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php if(isset($messages[$status])){ $m=$messages[$status]; ?>
  <div class="modal fade show d-block" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-<?php echo $m[0]; ?> text-white">
          <h5 class="modal-title"><?php echo $m[1]; ?></h5>
          <a href="profile.php" class="btn-close"></a>
        </div>
        <div class="modal-body text-center py-4">
          <?php if($m[0]=="success"){ ?><i class="fa-solid fa-circle-check text-success fa-4x mb-3"></i><?php } else { ?><i class="fa-solid fa-circle-xmark text-danger fa-4x mb-3"></i><?php } ?>
          <p class="mb-0"><?php echo $m[2]; ?></p>
        </div>
        <div class="modal-footer"><a href="profile.php" class="btn btn-orange w-100">OK</a></div>
      </div>
    </div>
  </div>
  <div class="modal-backdrop fade show"></div>
<?php } ?>

  <section class="bg-navy text-light text-center small py-3">&copy; 2026 PickleHouse. All rights reserved.</section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
