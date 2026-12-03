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

$sql1="SELECT s.SESSIONID, s.opname, s.optime, s.price, s.slots, COUNT(j.JOINID) AS joined FROM OPENPLAYSESSIONS s LEFT JOIN OPENPLAYJOINS j ON s.SESSIONID=j.SESSIONID AND j.status='Ongoing' GROUP BY s.SESSIONID, s.opname, s.optime, s.price, s.slots";
$result1=sqlsrv_query($connect,$sql1);
$status="";
if(isset($_GET['status'])){
    $status=$_GET['status'];
}

$messages=[
    "joined"=>["success","Accepted!","You have joined this open play."],
    "full"=>["danger","Not Accepted","Sorry, this open play is already full."],
    "already"=>["danger","Not Accepted","You have already joined this open play."],
    "error"=>["danger","Not Saved","Something went wrong. Please check the details and try again."]
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Open Play | PickleHouse</title>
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
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="open-play.php">Open Play</a></li>
          <li class="nav-item"><a class="nav-link" href="court-rental.php">Court Rental</a></li>
          <li class="nav-item"><a class="nav-link" href="profile.php">My Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php?role=player">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="dball-strip text-center py-1"><span class="dball-lg">★</span><span class="dball-lg">★★</span><span class="dball-lg">★★★</span><span class="dball-lg">★★★★</span><span class="dball-lg">★★★★★</span><span class="dball-lg">★★★★★★</span><span class="dball-lg">★★★★★★★</span></div>

  <section class="bg-sky py-5">
    <div class="container">
      <h1 class="text-center fw-bold text-orange mb-4">OPEN PLAYS</h1>
      <div class="row g-4">
<?php $n=0; while($result1 && ($row=sqlsrv_fetch_array($result1))){ $n++; ?>
    <?php $left=$row['slots']-$row['joined']; ?>
    <div class="col-12 col-md-4">
      <div class="card h-100 shadow-sm border-0 text-center">
        <img src="https://images.unsplash.com/photo-1659318006095-4d44845f3a1b?q=80&w=1810&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" class="img-fluid rounded mb-3" alt="PickleHouse">
        <div class="card-body">
          <h5 class="fw-bold"><?php echo $row['opname']; ?></h5>
          <p class="text-secondary mb-1">All Levels</p>
          <p class="fw-bold mb-1"><?php echo $row['optime']; ?></p>
          <p class="fw-bold text-orange mb-2">₱<?php echo $row['price']; ?></p>
          <?php if($left<=0){ ?><span class="badge bg-danger">FULL</span><?php } else { ?><span class="badge bg-success"><?php echo $left; ?> of <?php echo $row['slots']; ?> slots left</span><?php } ?>
        </div>
        <form action="join-play.php" method="post" class="card-footer bg-transparent border-0">
          <input type="hidden" name="playid" value="<?php echo $row['SESSIONID']; ?>">
          <button type="submit" class="btn btn-orange w-100">JOIN GAME</button>
        </form>
      </div>
    </div>
<?php } if($n==0){ ?>
    <p class="text-center text-secondary">No open plays yet.</p>
<?php } ?>
      </div>
    </div>
  </section>

<?php if(isset($messages[$status])){ $m=$messages[$status]; ?>
  <div class="modal fade show d-block" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-<?php echo $m[0]; ?> text-white">
          <h5 class="modal-title"><?php echo $m[1]; ?></h5>
          <a href="open-play.php" class="btn-close"></a>
        </div>
        <div class="modal-body text-center py-4">
          <?php if($m[0]=="success"){ ?><i class="fa-solid fa-circle-check text-success fa-4x mb-3"></i><?php } else { ?><i class="fa-solid fa-circle-xmark text-danger fa-4x mb-3"></i><?php } ?>
          <p class="mb-0"><?php echo $m[2]; ?></p>
        </div>
        <div class="modal-footer"><a href="open-play.php" class="btn btn-orange w-100">OK</a></div>
      </div>
    </div>
  </div>
  <div class="modal-backdrop fade show"></div>
<?php } ?>

  <section class="bg-navy text-light text-center small py-3">&copy; 2026 PickleHouse. All rights reserved.</section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
