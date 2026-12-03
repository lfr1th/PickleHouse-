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

$result0=sqlsrv_query($connect,"SELECT USERID FROM USERS WHERE loggedin=1 AND userrole='admin'");
if($result0==false || sqlsrv_fetch_array($result0)==false){
    header("location: index.php?status=loginfirst");
}

$status="";
if(isset($_GET['status'])){
    $status=$_GET['status'];
}

$messages=[

];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin | PickleHouse</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg bg-navy">
    <div class="container">
      <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="admin.php"><span class="dball"><i class="fa-solid fa-star"></i></span>PickleHouse <span class="badge bg-warning text-dark ms-2">ADMIN</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="admin.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-bookings.php">Bookings</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-open-plays.php">Open Plays</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-court-rental.php">Court Rental</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php?role=admin">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="dball-strip text-center py-1"><span class="dball-lg">★</span><span class="dball-lg">★★</span><span class="dball-lg">★★★</span><span class="dball-lg">★★★★</span><span class="dball-lg">★★★★★</span><span class="dball-lg">★★★★★★</span><span class="dball-lg">★★★★★★★</span></div>

  <section class="bg-cream py-5">
    <div class="container">
      <h1 class="display-4 fw-bold text-orange mb-0">ADMIN PAGE</h1>
      <p class="text-secondary mb-4">Control bookings, open plays and court rental.</p>
      <div class="row g-4">
        <div class="col-12 col-md-4">
          <div class="card h-100 shadow-sm border-0"><div class="card-body">
            <h5 class="fw-bold">MANAGE BOOKINGS</h5>
            <p class="text-secondary small">Confirm or cancel court bookings</p>
            <a href="manage-bookings.php" class="btn btn-sm btn-orange w-100">Open</a>
          </div></div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card h-100 shadow-sm border-0"><div class="card-body">
            <h5 class="fw-bold">MANAGE OPEN PLAYS</h5>
            <p class="text-secondary small">Create, edit and delete open plays</p>
            <a href="manage-open-plays.php" class="btn btn-sm btn-blue w-100">Open</a>
          </div></div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card h-100 shadow-sm border-0"><div class="card-body">
            <h5 class="fw-bold">MANAGE COURT RENTAL</h5>
            <p class="text-secondary small">Add up to 2 venues and set their courts</p>
            <a href="manage-court-rental.php" class="btn btn-sm btn-orange w-100">Open</a>
          </div></div>
        </div>
      </div>
    </div>
  </section>

<?php if(isset($messages[$status])){ $m=$messages[$status]; ?>
  <div class="modal fade show d-block" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-<?php echo $m[0]; ?> text-white">
          <h5 class="modal-title"><?php echo $m[1]; ?></h5>
          <a href="admin.php" class="btn-close"></a>
        </div>
        <div class="modal-body text-center py-4">
          <?php if($m[0]=="success"){ ?><i class="fa-solid fa-circle-check text-success fa-4x mb-3"></i><?php } else { ?><i class="fa-solid fa-circle-xmark text-danger fa-4x mb-3"></i><?php } ?>
          <p class="mb-0"><?php echo $m[2]; ?></p>
        </div>
        <div class="modal-footer"><a href="admin.php" class="btn btn-orange w-100">OK</a></div>
      </div>
    </div>
  </div>
  <div class="modal-backdrop fade show"></div>
<?php } ?>

  <section class="bg-navy text-light text-center small py-3">&copy; 2026 PickleHouse. All rights reserved.</section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
