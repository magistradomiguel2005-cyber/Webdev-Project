<?php
session_start();
$serverName="MiggysWorkstation\SQLEXPRESS";
$connectionOptions=[
"Database"=>"DLSU",
"Uid"=>"",
"PWD"=>""
];
$conn=sqlsrv_connect($serverName, $connectionOptions);
if($conn==false)
die(print_r(sqlsrv_errors(),true));
if($_SESSION==false){
    header("Location: login.html");
    exit;
}
$uid=$_SESSION['uid'];
$fid=$_POST['fort_id'];
$cid=$_POST['court_id'];
$date=$_POST['date'];
$action=$_POST['action'];
if($action=="book"){
    $hour=$_POST['hour'];
    $sql="SELECT c.court_name,c.rate,f.fort_name FROM COURTS c JOIN FORTS f ON c.fort_id=f.fort_id WHERE c.court_id='$cid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $c=sqlsrv_fetch_array($result);
    $sql="SELECT COUNT(*) AS c FROM BOOKINGS WHERE court_id='$cid' AND book_date='$date' AND slot_hour='$hour'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $r1=sqlsrv_fetch_array($result);
    $sql="SELECT COUNT(*) AS c FROM BLOCKED WHERE court_id='$cid' AND block_date='$date' AND slot_hour='$hour'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $r2=sqlsrv_fetch_array($result);
    $ok=0;
    if($r1['c']==0 && $r2['c']==0){
        $rate=$c['rate'];
        $sql="INSERT INTO BOOKINGS(user_id,court_id,book_date,slot_hour,amount,booked_at) VALUES('$uid','$cid','$date','$hour','$rate',GETDATE())";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        $ok=1;
    }
}
else{
    $sql="SELECT * FROM FORTS WHERE fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $fort=sqlsrv_fetch_array($result);
    $sql="SELECT * FROM COURTS WHERE fort_id='$fid'";
    $courts=sqlsrv_query($conn,$sql);
    if($courts==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="SELECT image FROM FORT_PHOTOS WHERE fort_id='$fid'";
    $photos=sqlsrv_query($conn,$sql);
    if($photos==false)
    die(print_r(sqlsrv_errors(),true));
    $more=0;
}
$sql="SELECT avatar FROM PROFILES WHERE profile_id=(SELECT MAX(profile_id) FROM PROFILES WHERE user_id='$uid')";
$result=sqlsrv_query($conn,$sql);
if($result==false)
die(print_r(sqlsrv_errors(),true));
$me=sqlsrv_fetch_array($result);
$avatar=$me['avatar'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PickleFort</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<link rel="stylesheet" href="style.css?v=3">
</head>
<body>
<nav class="wf-nav">
  <div class="row align-items-center g-0">
    <div class="col-3"><button class="burger" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideMenu" aria-label="Menu"><span></span><span></span><span></span></button></div>
    <div class="col-6 text-center"><a class="wf-brand" href="home.php"><span class="logo"></span>PickleFort</a></div>
    <div class="col-3 text-end"><a class="wf-avatar" href="profile.php"><?php if($avatar!=""){ echo "<img src='".$avatar."' alt='Profile'>"; } ?></a></div>
  </div>
</nav>
<div class="offcanvas offcanvas-start" tabindex="-1" id="sideMenu">
  <div class="offcanvas-header"><h5 class="offcanvas-title fw-bold">PickleFort</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
  <div class="offcanvas-body">
    <a class="side-link" href="home.php">Home</a>
    <a class="side-link" href="openplays.php">Open Plays</a>
    <a class="side-link" href="rentals.php">Rentals</a>
    <?php if($_SESSION['role']=="manager"){ ?>
    <a class="side-link" href="myforts.php">My Forts</a>
    <?php } ?>
    <a class="side-link" href="profile.php">My Profile</a>
    <a class="side-link" href="logout.php">Logout</a>
  </div>
</div>
<main>
<div class="container pb-5">
  <?php if($action=="book"){ ?>
  <a href="rentals.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title">Booking Confirmation</h1>
  <div class="auth-box text-center" style="max-width:500px">
    <?php if($ok==1){ ?>
    <div class="alert alert-success">Your court is booked!</div>
    <p class="mb-1"><strong>Fort:</strong> <?php echo $c['fort_name']; ?></p>
    <p class="mb-1"><strong>Court:</strong> <?php echo $c['court_name']; ?></p>
    <p class="mb-1"><strong>Date:</strong> <?php echo $date; ?></p>
    <p class="mb-1"><strong>Time:</strong> <?php echo $hour; ?>:00</p>
    <p class="mb-4"><strong>Total Paid:</strong> PHP <?php echo $c['rate']; ?></p>
    <a href="profile.php" class="btn-wf mb-3">View My Bookings</a>
    <?php } else { ?>
    <div class="alert alert-danger">Sorry, that time is no longer available.</div>
    <?php } ?>
    <a href="rentals.php" class="btn-wf btn-wf-light">Back to Rentals</a>
  </div>
  <?php } else { ?>
  <a href="rentals.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title"><?php echo $fort['fort_name']; ?></h1>
  <div class="row g-5">
    <div class="col-12 col-md-6">
      <div id="fortCarousel" class="carousel slide fort-carousel" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
          <div class="carousel-item active"><img src="<?php if($fort['image']!=""){ echo $fort['image']; } else { echo 'https://placehold.co/600x600/E43D12/EBE9E1?text=Fort'; } ?>" class="img-box" alt="Fort"></div>
          <?php while($ph=sqlsrv_fetch_array($photos)){ $more=1; ?>
          <div class="carousel-item"><img src="<?php echo $ph['image']; ?>" class="img-box" alt="Fort photo"></div>
          <?php } ?>
        </div>
        <?php if($more==1){ ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#fortCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#fortCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        <?php } ?>
      </div>
      <p class="text-center mt-4 fs-5"><?php echo $fort['description']; ?></p>
      <p class="text-center text-secondary"><?php echo $fort['location']; ?></p>
    </div>
    <div class="col-12 col-md-6">
      <form action="fort.php" method="POST" class="mb-3">
        <input type="hidden" name="action" value="view">
        <input type="hidden" name="fort_id" value="<?php echo $fid; ?>">
        <input type="date" name="date" class="date-btn mb-3" value="<?php echo $date; ?>" required>
        <select name="court_id" class="wf-input mb-3">
          <?php while($co=sqlsrv_fetch_array($courts)){ ?>
          <option value="<?php echo $co['court_id']; ?>" <?php if($co['court_id']==$cid){ echo "selected"; } ?>><?php echo $co['court_name']." - PHP ".$co['rate']."/hr"; ?></option>
          <?php } ?>
        </select>
        <button type="submit" class="btn-wf btn-wf-light border-0">Check Times</button>
      </form>
      <form action="fort.php" method="POST">
        <input type="hidden" name="action" value="book">
        <input type="hidden" name="fort_id" value="<?php echo $fid; ?>">
        <input type="hidden" name="court_id" value="<?php echo $cid; ?>">
        <input type="hidden" name="date" value="<?php echo $date; ?>">
        <div class="scroll-col mb-3">
          <?php
          $h=6;
          while($h<22){
              $sql="SELECT COUNT(*) AS c FROM BOOKINGS WHERE court_id='$cid' AND book_date='$date' AND slot_hour='$h'";
              $result=sqlsrv_query($conn,$sql);
              if($result==false)
              die(print_r(sqlsrv_errors(),true));
              $r1=sqlsrv_fetch_array($result);
              $sql="SELECT COUNT(*) AS c FROM BLOCKED WHERE court_id='$cid' AND block_date='$date' AND slot_hour='$h'";
              $result=sqlsrv_query($conn,$sql);
              if($result==false)
              die(print_r(sqlsrv_errors(),true));
              $r2=sqlsrv_fetch_array($result);
              $busy=$r1['c']+$r2['c'];
              echo "<input type='radio' class='btn-check' name='hour' id='h".$h."' value='".$h."' required";
              if($busy>0){
                  echo " disabled";
              }
              echo ">";
              echo "<label class='btn-wf btn-wf-light mb-3' for='h".$h."'>".$h.":00</label>";
              $h++;
          }
          ?>
        </div>
        <button type="submit" class="btn-wf border-0">Book Selected Time</button>
      </form>
    </div>
  </div>
  <?php } ?>
</div>
</main>
<footer class="py-4 text-center text-white">
  <p class="mb-0">&copy; 2026 PickleFort</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src="script.js"></script>
</body>
</html>
