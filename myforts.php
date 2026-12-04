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
if($_SESSION['role']!="manager"){
    header("Location: home.php");
    exit;
}
$action="";
$view="";
if($_POST==true){
    $action=$_POST['action'];
    $view=$_POST['view'];
}
if($action=="save"){
    $fname=str_replace("'","''",$_POST['fort_name']);
    $location=str_replace("'","''",$_POST['location']);
    $desc=str_replace("'","''",$_POST['desc']);
    $p1="";
    $p2="";
    $p3="";
    $i=1;
    while($i<=3){
        $field="img".$i;
        $targetfilepath="";
        if($_FILES[$field]['name']!=""){
            $destination="uploads/";
            $filename=basename($_FILES[$field]['name']);
            $path=$destination.$filename;
            $allowfile=array('jpg','jpeg','png');
            $filetype=pathinfo($path,PATHINFO_EXTENSION);
            if(in_array(strtolower($filetype),$allowfile)){
                $finalfolder=move_uploaded_file($_FILES[$field]['tmp_name'],$path);
                if($finalfolder){
                    $targetfilepath=str_replace("'","''",$path);
                }
            }
        }
        if($i==1){
            $p1=$targetfilepath;
        }
        if($i==2){
            $p2=$targetfilepath;
        }
        if($i==3){
            $p3=$targetfilepath;
        }
        $i++;
    }
    $sql="INSERT INTO FORTS(owner_id,fort_name,location,description,image) VALUES('$uid','$fname','$location','$desc','$p1')";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="SELECT MAX(fort_id) AS NEWID FROM FORTS WHERE owner_id='$uid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $last=sqlsrv_fetch_array($result);
    $newid=$last['NEWID'];
    if($p2!=""){
        $sql="INSERT INTO FORT_PHOTOS(fort_id,image) VALUES('$newid','$p2')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
    }
    if($p3!=""){
        $sql="INSERT INTO FORT_PHOTOS(fort_id,image) VALUES('$newid','$p3')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
    }
    header("Location: myforts.php");
    exit;
}
$sql="SELECT * FROM FORTS WHERE owner_id='$uid'";
$forts=sqlsrv_query($conn,$sql);
if($forts==false)
die(print_r(sqlsrv_errors(),true));
$first=1;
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
  <?php if($view=="add"){ ?>
  <a href="myforts.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title">Add New Fort</h1>
  <div class="auth-box">
    <form action="myforts.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="view" value="add">
      <label class="wf-label">FORT NAME</label>
      <input type="text" name="fort_name" class="wf-input" required>
      <label class="wf-label">LOCATION</label>
      <input type="text" name="location" class="wf-input" required>
      <label class="wf-label">DESCRIPTION</label>
      <textarea name="desc" class="wf-input" rows="3" maxlength="300"></textarea>
      <label class="wf-label">COVER PHOTO</label>
      <input type="file" name="img1" class="wf-input" accept=".jpeg,.jpg,.png">
      <label class="wf-label">EXTRA PHOTO</label>
      <input type="file" name="img2" class="wf-input" accept=".jpeg,.jpg,.png">
      <label class="wf-label">EXTRA PHOTO</label>
      <input type="file" name="img3" class="wf-input" accept=".jpeg,.jpg,.png">
      <button type="submit" class="btn-wf mt-4 border-0">Add Fort</button>
    </form>
  </div>
  <?php } else { ?>
  <a href="home.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title">MY FORTS</h1>
  <form method="POST" class="row g-5 align-items-start">
    <input type="hidden" name="action" value="view">
    <div class="col-12 col-md-6">
      <div class="row g-4">
        <?php while($f=sqlsrv_fetch_array($forts)){
          $sql="SELECT COUNT(*) AS c FROM FORT_CLOSED WHERE fort_id='$f[fort_id]'";
          $result=sqlsrv_query($conn,$sql);
          if($result==false)
          die(print_r(sqlsrv_errors(),true));
          $cl=sqlsrv_fetch_array($result);
        ?>
        <div class="col-12 col-sm-6">
        <input type="radio" class="btn-check" name="fort_id" id="f<?php echo $f['fort_id']; ?>" value="<?php echo $f['fort_id']; ?>" <?php if($first==1){ echo "checked"; } ?> required>
        <label class="fort-card wf-card" for="f<?php echo $f['fort_id']; ?>">
          <img src="<?php if($f['image']!=""){ echo $f['image']; } else { echo 'https://placehold.co/600x600/E43D12/EBE9E1?text=Fort'; } ?>" class="img-box" alt="Fort">
          <h3><?php echo $f['fort_name']; ?></h3>
          <p><?php echo $f['description']; ?></p>
          <span class="badge <?php if($cl['c']>0){ echo 'badge-closed'; } else { echo 'badge-open'; } ?>"><?php if($cl['c']>0){ echo "CLOSED"; } else { echo "OPEN"; } ?></span>
        </label>
        </div>
        <?php $first=0; } ?>
      </div>
    </div>
    <div class="col-12 col-md-6">
      <button type="submit" formaction="manage.php" name="view" value="courts" class="btn-wf border-0 mb-4">Manage Forts</button>
      <button type="submit" formaction="manage.php" name="view" value="schedule" class="btn-wf border-0 mb-4">Manage Schedule and Bookings</button>
      <button type="submit" formaction="manage.php" name="view" value="plays" class="btn-wf border-0 mb-4">Edit</button>
      <button type="submit" formaction="myforts.php" formnovalidate name="view" value="add" class="btn-wf btn-wf-light border-0">Add New Fort</button>
    </div>
  </form>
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
