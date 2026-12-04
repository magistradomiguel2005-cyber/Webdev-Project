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
$sql="SELECT c.court_id,c.court_name,c.sport,c.rate,c.image,f.fort_id,f.fort_name,f.location FROM COURTS c JOIN FORTS f ON c.fort_id=f.fort_id WHERE (SELECT COUNT(*) FROM FORT_CLOSED WHERE FORT_CLOSED.fort_id=f.fort_id)=0";
if($_POST==true){
    $q=str_replace("'","''",$_POST['q']);
    $sql=$sql." AND (c.court_name='$q' OR f.location='$q' OR f.fort_name='$q')";
}
$courts=sqlsrv_query($conn,$sql);
if($courts==false)
die(print_r(sqlsrv_errors(),true));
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
  <a href="home.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title">Rentals</h1>
  <form action="rentals.php" method="POST" class="row g-2 mb-4">
    <div class="col-12 col-md-9"><input type="text" name="q" class="wf-input" placeholder="Search by location or court name" required></div>
    <div class="col-12 col-md-3"><button type="submit" class="btn-wf border-0">Search</button></div>
  </form>
  <div class="row g-5">
    <?php while($c=sqlsrv_fetch_array($courts)){ ?>
    <div class="col-12 col-md-4 reveal">
      <form action="fort.php" method="POST" class="wf-card">
        <input type="hidden" name="action" value="view">
        <input type="hidden" name="fort_id" value="<?php echo $c['fort_id']; ?>">
        <input type="hidden" name="court_id" value="<?php echo $c['court_id']; ?>">
        <img src="<?php if($c['image']!=""){ echo $c['image']; } else { echo 'https://placehold.co/600x600/E43D12/EBE9E1?text=Court'; } ?>" class="img-box" alt="Court">
        <h3><?php echo $c['court_name']; ?></h3>
        <p><?php echo $c['fort_name']." - ".$c['location']." - ".$c['sport']." - PHP ".$c['rate']."/hr"; ?></p>
        <input type="date" name="date" class="date-btn mb-3" required>
        <button type="submit" class="btn-wf border-0">Select Date</button>
      </form>
    </div>
    <?php } ?>
  </div>
</div>
</main>
<footer class="py-4 text-center text-white">
  <p class="mb-0">&copy; 2026 PickleFort</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src="script.js"></script>
</body>
</html>
