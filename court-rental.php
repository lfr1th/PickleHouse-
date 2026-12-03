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

$result0=sqlsrv_query($connect,"SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='player'");
if($result0==false || sqlsrv_fetch_array($result0)==false){
    header("location: index.php?status=loginfirst");
}

$venueid=0;
$courtno=0;
$sql6="SELECT CONVERT(VARCHAR(10), GETDATE(), 23) AS today";
$result6=sqlsrv_query($connect,$sql6);
$todayarray=sqlsrv_fetch_array($result6);
$date=$todayarray['today'];
if(isset($_GET['venue'])){
    $venueid=$_GET['venue'];
}
if(isset($_GET['court'])){
    $courtno=$_GET['court'];
}
if(isset($_GET['date'])){
    $date=$_GET['date'];
}

$sql1="SELECT VENUEID, venuename, location, courtcount, about, photo FROM VENUES ORDER BY VENUEID";
$result1=sqlsrv_query($connect,$sql1);

$sql2="SELECT starttime FROM BOOKINGS WHERE VENUEID='$venueid' AND courtno='$courtno' AND bookingdate='$date' AND bookingstatus<>'Cancelled'";
$result2=sqlsrv_query($connect,$sql2);

$booked=[];
while($result2 && ($row=sqlsrv_fetch_array($result2))){
    $booked[$row['starttime']]=true;
}

$picked="";
$times=["6:00 AM","7:00 AM","8:00 AM","9:00 AM","10:00 AM","11:00 AM","12:00 PM","1:00 PM","2:00 PM","3:00 PM","4:00 PM","5:00 PM","6:00 PM","7:00 PM","8:00 PM","9:00 PM"];

$status="";
if(isset($_GET['status'])){
    $status=$_GET['status'];
}

$messages=[
    "booked"=>["success","Accepted!","Your booking was received. It is pending until the admin confirms it."],
    "taken"=>["danger","Not Accepted","Sorry, that time slot is already booked."],
    "pastdate"=>["danger","Not Accepted","You cannot book a date that has already passed."],
    "error"=>["danger","Not Saved","Something went wrong. Please check the details and try again."]
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Court Rental | PickleHouse</title>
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
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="court-rental.php">Court Rental</a></li>
          <li class="nav-item"><a class="nav-link" href="profile.php">My Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php?role=player">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="dball-strip text-center py-1"><span class="dball-lg">★</span><span class="dball-lg">★★</span><span class="dball-lg">★★★</span><span class="dball-lg">★★★★</span><span class="dball-lg">★★★★★</span><span class="dball-lg">★★★★★★</span><span class="dball-lg">★★★★★★★</span></div>

  <div class="bg-navy text-white text-center py-4"><h1 class="fw-bold mb-0">COURT RENTAL</h1></div>

  <div class="container py-5">
    <form action="court-rental.php" method="get" class="row g-2 mb-5">
      <input type="hidden" name="venue" value="<?php echo $venueid; ?>">
      <input type="hidden" name="court" value="<?php echo $courtno; ?>">
      <div class="col-8"><input type="date" class="form-control" name="date" value="<?php echo $date; ?>"></div>
      <div class="col-4"><button type="submit" class="btn btn-blue w-100">CHOOSE DATE</button></div>
    </form>

    <h3 class="mb-3">1. WHICH COURT DO YOU WANT TO PLAY ON?</h3>
    <div class="row g-4 mb-5">
<?php $n=0; while($result1 && ($row=sqlsrv_fetch_array($result1))){ $n++; ?>
      <?php if($venueid==$row['VENUEID']){ $picked=$row['venuename']; } ?>
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm border-0 <?php if($venueid==$row['VENUEID']){ echo "picked"; } ?>">
          <?php if($row['photo']!=""){ ?><img src="<?php echo $row['photo']; ?>" class="card-img-top thumb-lg" alt="Venue"><?php } ?>
          <div class="card-body">
            <h4 class="fw-bold mb-0"><?php echo $row['venuename']; ?></h4>
            <p class="text-secondary mb-2"><?php echo $row['location']; ?> · <?php echo $row['courtcount']; ?> courts</p>
            <?php if($row['about']!=""){ ?><p class="small"><?php echo $row['about']; ?></p><?php } ?>
            <?php for($i=1; $i<=$row['courtcount']; $i++){ ?>
            <a href="court-rental.php?venue=<?php echo $row['VENUEID']; ?>&court=<?php echo $i; ?>&date=<?php echo $date; ?>" class="btn btn-sm mb-1 <?php if($venueid==$row['VENUEID'] && $courtno==$i){ echo "btn-orange"; } else { echo "btn-blue"; } ?>">Court <?php echo $i; ?></a>
            <?php } ?>
          </div>
        </div>
      </div>
<?php } if($n==0){ ?>
      <p class="text-secondary">No venues yet.</p>
<?php } ?>
    </div>

    <?php if($picked!="" && $courtno>0){ ?>
    <h3 class="mb-3">2. PICK A TIME: <?php echo $picked; ?>, COURT <?php echo $courtno; ?> ON <?php echo $date; ?></h3>
    <form action="book-court.php" method="post">
      <input type="hidden" name="venueid" value="<?php echo $venueid; ?>">
      <input type="hidden" name="courtno" value="<?php echo $courtno; ?>">
      <input type="hidden" name="date" value="<?php echo $date; ?>">
      <div class="row g-2">
        <?php foreach($times as $time){ ?>
        <div class="col-6 col-md-3">
          <?php if(isset($booked[$time])){ ?><button type="button" class="btn btn-secondary w-100" disabled><?php echo $time; ?> BOOKED</button><?php } else { ?><button type="submit" name="time" value="<?php echo $time; ?>" class="btn btn-blue w-100"><?php echo $time; ?> OPEN</button><?php } ?>
        </div>
        <?php } ?>
      </div>
    </form>
    <?php } else { ?>
    <p class="text-secondary">Choose a court above to see its time slots.</p>
    <?php } ?>
  </div>

<?php if(isset($messages[$status])){ $m=$messages[$status]; ?>
  <div class="modal fade show d-block" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-<?php echo $m[0]; ?> text-white">
          <h5 class="modal-title"><?php echo $m[1]; ?></h5>
          <a href="court-rental.php?venue=<?php echo $venueid; ?>&court=<?php echo $courtno; ?>&date=<?php echo $date; ?>" class="btn-close"></a>
        </div>
        <div class="modal-body text-center py-4">
          <?php if($m[0]=="success"){ ?><i class="fa-solid fa-circle-check text-success fa-4x mb-3"></i><?php } else { ?><i class="fa-solid fa-circle-xmark text-danger fa-4x mb-3"></i><?php } ?>
          <p class="mb-0"><?php echo $m[2]; ?></p>
        </div>
        <div class="modal-footer"><a href="court-rental.php?venue=<?php echo $venueid; ?>&court=<?php echo $courtno; ?>&date=<?php echo $date; ?>" class="btn btn-orange w-100">OK</a></div>
      </div>
    </div>
  </div>
  <div class="modal-backdrop fade show"></div>
<?php } ?>

  <section class="bg-navy text-light text-center small py-3">&copy; 2026 PickleHouse. All rights reserved.</section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
