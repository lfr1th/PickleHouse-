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

$sql1="SELECT SESSIONID, opname, optime, price, slots FROM OPENPLAYSESSIONS";
$result1=sqlsrv_query($connect,$sql1);
$status="";
if(isset($_GET['status'])){
    $status=$_GET['status'];
}

$messages=[
    "saved"=>["success","Saved!","Your changes were saved."],
    "deleted"=>["success","Deleted!","The item was deleted."],
    "error"=>["danger","Not Saved","Something went wrong. Please check the details and try again."]
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Open Plays | PickleHouse</title>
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
          <li class="nav-item"><a class="nav-link" href="admin.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-bookings.php">Bookings</a></li>
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="manage-open-plays.php">Open Plays</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-court-rental.php">Court Rental</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php?role=admin">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="dball-strip text-center py-1"><span class="dball-lg">★</span><span class="dball-lg">★★</span><span class="dball-lg">★★★</span><span class="dball-lg">★★★★</span><span class="dball-lg">★★★★★</span><span class="dball-lg">★★★★★★</span><span class="dball-lg">★★★★★★★</span></div>

  <section class="bg-cream py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h1 class="fw-bold text-orange mb-0">MANAGE OPEN PLAYS</h1>
          <p class="text-secondary mb-0">Create, edit and delete open plays</p>
        </div>
        <button type="button" class="btn btn-orange" data-bs-toggle="modal" data-bs-target="#create">+ Create Open Play</button>
      </div>
      <div class="row g-4">
<?php $n=0; while($result1 && ($row=sqlsrv_fetch_array($result1))){ $n++; ?>
      <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <span class="badge bg-warning text-dark mb-2"><?php echo $row['optime']; ?></span>
            <h5 class="fw-bold"><?php echo $row['opname']; ?></h5>
            <p class="text-secondary mb-1"><?php echo $row['slots']; ?> Slots</p>
            <p class="fw-bold text-orange mb-0">₱<?php echo $row['price']; ?></p>
          </div>
          <div class="card-footer bg-transparent border-0"><button type="button" class="btn btn-sm btn-blue w-100" data-bs-toggle="modal" data-bs-target="#edit<?php echo $row['SESSIONID']; ?>">Edit</button></div>
        </div>

  <div class="modal fade" id="edit<?php echo $row['SESSIONID']; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="save-openplay.php" method="post">
          <div class="modal-header">
            <h5 class="modal-title">Edit Open Play</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="playid" value="<?php echo $row['SESSIONID']; ?>">
            <div class="mb-3">
              <label class="form-label fw-bold">Name</label>
              <input type="text" class="form-control" name="opname" value="<?php echo $row['opname']; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Time (example: 5:00AM - 9:00AM)</label>
              <input type="text" class="form-control" name="optime" value="<?php echo $row['optime']; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Price</label>
              <input type="text" class="form-control" name="price" value="<?php echo $row['price']; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Slots (maximum players)</label>
              <input type="number" class="form-control" name="slots" value="<?php echo $row['slots']; ?>" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="action" value="delete" class="btn btn-outline-danger">Delete</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="action" value="save" class="btn btn-orange">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
      </div>
<?php } if($n==0){ ?>
      <p class="text-secondary">No open plays yet. Click Create Open Play to add one.</p>
<?php } ?>
      </div>
    </div>
  </section>

  <div class="modal fade" id="create" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="save-openplay.php" method="post">
          <div class="modal-header">
            <h5 class="modal-title">Create Open Play</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="playid" value="">
            <div class="mb-3">
              <label class="form-label fw-bold">Name</label>
              <input type="text" class="form-control" name="opname" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Time (example: 5:00AM - 9:00AM)</label>
              <input type="text" class="form-control" name="optime" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Price</label>
              <input type="text" class="form-control" name="price" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Slots (maximum players)</label>
              <input type="number" class="form-control" name="slots" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="action" value="save" class="btn btn-orange">Save</button>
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
          <a href="manage-open-plays.php" class="btn-close"></a>
        </div>
        <div class="modal-body text-center py-4">
          <?php if($m[0]=="success"){ ?><i class="fa-solid fa-circle-check text-success fa-4x mb-3"></i><?php } else { ?><i class="fa-solid fa-circle-xmark text-danger fa-4x mb-3"></i><?php } ?>
          <p class="mb-0"><?php echo $m[2]; ?></p>
        </div>
        <div class="modal-footer"><a href="manage-open-plays.php" class="btn btn-orange w-100">OK</a></div>
      </div>
    </div>
  </div>
  <div class="modal-backdrop fade show"></div>
<?php } ?>

  <section class="bg-navy text-light text-center small py-3">&copy; 2026 PickleHouse. All rights reserved.</section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
