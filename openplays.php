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
$sql="SELECT o.play_id,o.title,o.description,o.play_date,o.play_time,o.image,f.fort_name FROM OPENPLAYS o JOIN FORTS f ON o.fort_id=f.fort_id WHERE o.play_date>=GETDATE()-1 AND (SELECT COUNT(*) FROM FORT_CLOSED WHERE FORT_CLOSED.fort_id=f.fort_id)=0";
$plays=sqlsrv_query($conn,$sql);
if($plays==false)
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
  <h1 class="wf-title">Open Plays</h1>
  <div class="row g-5">
    <?php while($p=sqlsrv_fetch_array($plays)){ ?>
    <div class="col-12 col-md-4 reveal">
      <form action="openplay.php" method="POST" class="wf-card">
        <input type="hidden" name="action" value="view">
        <input type="hidden" name="play_id" value="<?php echo $p['play_id']; ?>">
        <img src="<?php if($p['image']!=""){ echo $p['image']; } else { echo 'https://placehold.co/600x600/E43D12/EBE9E1?text=Open+Play'; } ?>" class="img-box" alt="Open Play">
        <h3><?php echo $p['title']; ?></h3>
        <p><?php echo $p['fort_name']." - ".$p['description']; ?></p>
        <button type="submit" class="btn-wf border-0"><?php echo $p['play_date']." ".$p['play_time']; ?></button>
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
