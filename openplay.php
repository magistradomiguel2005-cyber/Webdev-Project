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
$pid=$_POST['play_id'];
$action=$_POST['action'];
if($action=="leave"){
    $sql="DELETE FROM ROSTER WHERE play_id='$pid' AND user_id='$uid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    header("Location: openplays.php");
    exit;
}
if($action=="join"){
    $slots=$_POST['slots'];
    $sql="SELECT capacity FROM OPENPLAYS WHERE play_id='$pid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $cap=sqlsrv_fetch_array($result);
    $sql="SELECT slots FROM ROSTER WHERE play_id='$pid'";
    $roster=sqlsrv_query($conn,$sql);
    if($roster==false)
    die(print_r(sqlsrv_errors(),true));
    $taken=0;
    while($r=sqlsrv_fetch_array($roster)){
        $taken=$taken+$r['slots'];
    }
    $left=$cap['capacity']-$taken;
    $sql="SELECT roster_id FROM ROSTER WHERE play_id='$pid' AND user_id='$uid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $check=sqlsrv_fetch_array($result);
    if($check==false && $slots>0 && $slots<=$left){
        $sql="INSERT INTO ROSTER(play_id,user_id,slots,joined_at) VALUES('$pid','$uid','$slots',GETDATE())";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        header("Location: openplays.php");
        exit;
    }
}
$sql="SELECT o.title,o.description,o.play_date,o.play_time,o.capacity,o.fee,o.image,f.fort_name FROM OPENPLAYS o JOIN FORTS f ON o.fort_id=f.fort_id WHERE o.play_id='$pid'";
$result=sqlsrv_query($conn,$sql);
if($result==false)
die(print_r(sqlsrv_errors(),true));
$p=sqlsrv_fetch_array($result);
$sql="SELECT r.user_id,r.slots,pr.name FROM ROSTER r JOIN PROFILES pr ON pr.user_id=r.user_id WHERE r.play_id='$pid' AND pr.profile_id=(SELECT MAX(profile_id) FROM PROFILES WHERE user_id=r.user_id)";
$roster=sqlsrv_query($conn,$sql);
if($roster==false)
die(print_r(sqlsrv_errors(),true));
$taken=0;
$mine=0;
$names="";
while($r=sqlsrv_fetch_array($roster)){
    $taken=$taken+$r['slots'];
    if($r['user_id']==$uid){
        $mine=1;
    }
    $names=$names."<span class='badge bg-success roster-badge me-1 mb-1'>".$r['name']." x".$r['slots']."</span>";
}
$left=$p['capacity']-$taken;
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
  <a href="openplays.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title"><?php echo $p['title']; ?></h1>
  <div class="row g-5">
    <div class="col-12 col-md-6">
      <img src="<?php if($p['image']!=""){ echo $p['image']; } else { echo 'https://placehold.co/600x600/E43D12/EBE9E1?text=Open+Play'; } ?>" class="img-box" alt="Open Play">
      <p class="text-center mt-4 fs-5"><?php echo $p['description']; ?></p>
    </div>
    <div class="col-12 col-md-6">
      <p class="mb-1 fs-5"><strong><?php echo $p['fort_name']; ?></strong></p>
      <p class="mb-1"><?php echo $p['play_date']." ".$p['play_time']; ?></p>
      <p class="mb-3">PHP <?php echo $p['fee']; ?> per slot | <strong><?php echo $left; ?> of <?php echo $p['capacity']; ?></strong> slots available</p>
      <h5 class="fw-bold">Players</h5>
      <div class="mb-4"><?php echo $names; ?></div>
      <?php if($mine==1){ ?>
      <form action="openplay.php" method="POST" class="confirm-form">
        <input type="hidden" name="action" value="leave">
        <input type="hidden" name="play_id" value="<?php echo $pid; ?>">
        <button type="submit" class="btn-wf border-0">Leave</button>
      </form>
      <?php } else { ?>
        <?php if($left>0){ ?>
        <form action="openplay.php" method="POST">
          <input type="hidden" name="action" value="join">
          <input type="hidden" name="play_id" value="<?php echo $pid; ?>">
          <label class="wf-label">NUMBER OF SLOTS</label>
          <input type="number" name="slots" class="wf-input mb-3" min="1" max="<?php echo $left; ?>" value="1" required>
          <button type="submit" class="btn-wf border-0">Join</button>
        </form>
        <?php } else { ?>
        <button class="btn-wf btn-wf-light border-0" disabled>Full</button>
        <?php } ?>
      <?php } ?>
    </div>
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
