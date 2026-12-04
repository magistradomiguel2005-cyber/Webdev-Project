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
$action="";
if($_POST==true){
    $action=$_POST['action'];
}
if($action=="save"){
    $name=str_replace("'","''",$_POST['name']);
    $contact=str_replace("'","''",$_POST['contact']);
    $skill=str_replace("'","''",$_POST['skill']);
    $bio=str_replace("'","''",$_POST['bio']);
    $avatar=str_replace("'","''",$_POST['old_avatar']);
$targetfilepath="";
if($_FILES['img']['name']!=""){
    $destination="uploads/";
    $filename=basename($_FILES['img']['name']);
    $path=$destination.$filename;
    $allowfile=array('jpg','jpeg','png');
    $filetype=pathinfo($path,PATHINFO_EXTENSION);
    if(in_array(strtolower($filetype),$allowfile)){
        $finalfolder=move_uploaded_file($_FILES['img']['tmp_name'],$path);
        if($finalfolder){
            $targetfilepath=str_replace("'","''",$path);
        }
    }
}
    if($targetfilepath!=""){
        $avatar=$targetfilepath;
    }
    $sql="INSERT INTO PROFILES(user_id,name,contact,skill,bio,avatar) VALUES('$uid','$name','$contact','$skill','$bio','$avatar')";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    header("Location: profile.php");
    exit;
}
$sql="SELECT u.email,u.birthday,pr.name,pr.contact,pr.skill,pr.bio,pr.avatar AS image FROM USERS u JOIN PROFILES pr ON u.user_id=pr.user_id WHERE u.user_id='$uid' AND pr.profile_id=(SELECT MAX(profile_id) FROM PROFILES WHERE user_id='$uid')";
$result=sqlsrv_query($conn,$sql);
if($result==false)
die(print_r(sqlsrv_errors(),true));
$u=sqlsrv_fetch_array($result);
$sql="SELECT o.play_id,o.title,o.play_date,o.play_time,o.image,r.slots,o.fee*r.slots AS paid,r.joined_at,f.fort_name FROM ROSTER r JOIN OPENPLAYS o ON r.play_id=o.play_id JOIN FORTS f ON o.fort_id=f.fort_id WHERE r.user_id='$uid' AND o.play_date>=GETDATE()-1";
$upplay=sqlsrv_query($conn,$sql);
if($upplay==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT o.play_id,o.title,o.play_date,o.play_time,o.image,r.slots,o.fee*r.slots AS paid,r.joined_at,f.fort_name FROM ROSTER r JOIN OPENPLAYS o ON r.play_id=o.play_id JOIN FORTS f ON o.fort_id=f.fort_id WHERE r.user_id='$uid' AND o.play_date<GETDATE()-1";
$hisplay=sqlsrv_query($conn,$sql);
if($hisplay==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT b.book_date,b.slot_hour,b.amount,b.booked_at,c.court_name,f.fort_name FROM BOOKINGS b JOIN COURTS c ON b.court_id=c.court_id JOIN FORTS f ON c.fort_id=f.fort_id WHERE b.user_id='$uid' AND b.book_date>=GETDATE()-1";
$upbook=sqlsrv_query($conn,$sql);
if($upbook==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT b.book_date,b.slot_hour,b.amount,b.booked_at,c.court_name,f.fort_name FROM BOOKINGS b JOIN COURTS c ON b.court_id=c.court_id JOIN FORTS f ON c.fort_id=f.fort_id WHERE b.user_id='$uid' AND b.book_date<GETDATE()-1";
$hisbook=sqlsrv_query($conn,$sql);
if($hisbook==false)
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
  <?php if($action=="edit"){ ?>
  <a href="profile.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title">Edit Profile</h1>
  <div class="row g-5">
  <div class="col-12 col-md-6">
  <div class="auth-box">
    <form action="profile.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="old_avatar" value="<?php echo $u['image']; ?>">
      <label class="wf-label">NAME</label>
      <input type="text" name="name" class="wf-input" value="<?php echo $u['name']; ?>" required>
      <label class="wf-label">CONTACT NO</label>
      <input type="tel" name="contact" class="wf-input" value="<?php echo $u['contact']; ?>">
      <label class="wf-label">SKILL LEVEL</label>
      <select name="skill" class="wf-input">
        <option value="2.0 Beginner" <?php if($u['skill']=="2.0 Beginner"){ echo "selected"; } ?>>2.0 Beginner</option>
        <option value="2.5 Advanced Beginner" <?php if($u['skill']=="2.5 Advanced Beginner"){ echo "selected"; } ?>>2.5 Advanced Beginner</option>
        <option value="3.0 Intermediate" <?php if($u['skill']=="3.0 Intermediate"){ echo "selected"; } ?>>3.0 Intermediate</option>
        <option value="3.5 Intermediate+" <?php if($u['skill']=="3.5 Intermediate+"){ echo "selected"; } ?>>3.5 Intermediate+</option>
        <option value="4.0 Advanced" <?php if($u['skill']=="4.0 Advanced"){ echo "selected"; } ?>>4.0 Advanced</option>
        <option value="4.5 Advanced+" <?php if($u['skill']=="4.5 Advanced+"){ echo "selected"; } ?>>4.5 Advanced+</option>
        <option value="5.0 Elite" <?php if($u['skill']=="5.0 Elite"){ echo "selected"; } ?>>5.0 Elite</option>
        <option value="5.5+ Pro" <?php if($u['skill']=="5.5+ Pro"){ echo "selected"; } ?>>5.5+ Pro</option>
      </select>
      <label class="wf-label">DESCRIPTION</label>
      <textarea name="bio" class="wf-input" rows="3" maxlength="200"><?php echo $u['bio']; ?></textarea>
      <label class="wf-label">AVATAR</label>
      <input type="file" name="img" class="wf-input" accept=".jpeg,.jpg,.png">
      <button type="submit" class="btn-wf mt-4 border-0">Save</button>
    </form>
  </div>
  </div>
  <div class="col-12 col-md-6">
    <div class="card"><div class="card-body">
      <h4 class="panel-title">Pickleball Skill Levels</h4>
      <table class="table align-middle mb-0">
        <thead class="table-success"><tr><th>Rating</th><th>Level</th><th>What it means</th></tr></thead>
        <tr><td>2.0</td><td>Beginner</td><td>Learning rules, basic strokes, limited control</td></tr>
        <tr><td>2.5</td><td>Advanced Beginner</td><td>Can rally short exchanges, learning positioning</td></tr>
        <tr><td>3.0</td><td>Intermediate</td><td>Consistent serves, improved shot selection</td></tr>
        <tr><td>3.5</td><td>Intermediate+</td><td>Uses dinks, drops, better court awareness</td></tr>
        <tr><td>4.0</td><td>Advanced</td><td>Strategic play, solid defense, teamwork</td></tr>
        <tr><td>4.5</td><td>Advanced+</td><td>Controls pace, aggressive net play</td></tr>
        <tr><td>5.0</td><td>Elite</td><td>High consistency, competitive tournament level</td></tr>
        <tr><td>5.5+</td><td>Pro</td><td>Professional-level speed, precision, and strategy</td></tr>
      </table>
    </div></div>
  </div>
  </div>
  <?php } else { ?>
  <a href="home.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title">My Profile</h1>
  <div class="row g-5">
    <div class="col-12 col-md-4">
      <img src="<?php if($u['image']!=""){ echo $u['image']; } else { echo 'https://placehold.co/600x600/E43D12/EBE9E1?text=User'; } ?>" class="img-box" alt="Avatar">
      <p class="text-center mt-4 fs-5"><?php echo $u['bio']; ?></p>
    </div>
    <div class="col-12 col-md-4">
      <h2 class="display-5 mb-3"><?php echo $u['name']; ?></h2>
      <p class="mb-1 fs-5"><?php echo $u['email']; ?></p>
      <p class="mb-1 fs-5"><?php echo $u['contact']; ?></p>
      <p class="mb-1 fs-5"><?php echo $u['birthday']; ?></p>
      <?php if($u['skill']!=""){ ?>
      <p class="mb-4"><span class="badge bg-success fs-6">Skill: <?php echo $u['skill']; ?></span></p>
      <?php } ?>
      <form action="profile.php" method="POST">
        <input type="hidden" name="action" value="edit">
        <button type="submit" class="btn-wf border-0">EDIT</button>
      </form>
    </div>
    <div class="col-12 col-md-4">
      <div class="row">
        <div class="col-4">
          <div class="nav flex-column nav-pills profile-tabs">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabPlays" type="button">UPCOMING PLAYS</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabHist" type="button">History</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabBook" type="button">Bookings</button>
          </div>
        </div>
        <div class="col-8">
          <div class="tab-content scroll-col">
            <div class="tab-pane fade show active" id="tabPlays">
              <?php while($p=sqlsrv_fetch_array($upplay)){ ?>
              <form action="openplay.php" method="POST" class="wf-card mb-4">
                <input type="hidden" name="action" value="view">
                <input type="hidden" name="play_id" value="<?php echo $p['play_id']; ?>">
                <img src="<?php if($p['image']!=""){ echo $p['image']; } else { echo 'https://placehold.co/600x600/E43D12/EBE9E1?text=Play'; } ?>" class="img-box mx-auto" style="max-width:130px" alt="Play">
                <button type="submit" class="btn-wf border-0 mt-3"><?php echo $p['title']; ?></button>
                <p class="mt-2 mb-0"><?php echo $p['play_date']." ".$p['play_time']; ?></p>
              </form>
              <?php } ?>
            </div>
            <div class="tab-pane fade" id="tabHist">
              <?php while($b=sqlsrv_fetch_array($hisbook)){ ?>
              <div class="border rounded p-2 mb-2 small"><strong>Court:</strong> <?php echo $b['fort_name']." - ".$b['court_name']."<br>".$b['book_date']." ".$b['slot_hour'].":00<br>Paid PHP ".$b['amount']."<br>Receipt: ".$b['booked_at']; ?></div>
              <?php } ?>
              <?php while($p=sqlsrv_fetch_array($hisplay)){ ?>
              <div class="border rounded p-2 mb-2 small"><strong>Open Play:</strong> <?php echo $p['fort_name']." - ".$p['title']." x".$p['slots']."<br>".$p['play_date']."<br>Paid PHP ".$p['paid']."<br>Receipt: ".$p['joined_at']; ?></div>
              <?php } ?>
            </div>
            <div class="tab-pane fade" id="tabBook">
              <?php while($b=sqlsrv_fetch_array($upbook)){ ?>
              <div class="border rounded p-2 mb-2 small"><strong><?php echo $b['court_name']; ?></strong><br><?php echo $b['fort_name']."<br>".$b['book_date']." ".$b['slot_hour'].":00"; ?></div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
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
