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
$fid=$_POST['fort_id'];
$view=$_POST['view'];
$action=$_POST['action'];
$sql="SELECT * FROM FORTS WHERE fort_id='$fid' AND owner_id='$uid'";
$result=sqlsrv_query($conn,$sql);
if($result==false)
die(print_r(sqlsrv_errors(),true));
$fort=sqlsrv_fetch_array($result);
if($fort==false){
    header("Location: myforts.php");
    exit;
}
if($action=="addcourt"){
    $cn=str_replace("'","''",$_POST['court_name']);
    $sp=str_replace("'","''",$_POST['sport']);
    $rate=$_POST['rate'];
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
    $sql="INSERT INTO COURTS(fort_id,court_name,sport,rate,image) VALUES('$fid','$cn','$sp','$rate','$targetfilepath')";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
}
if($action=="delcourt"){
    $cid=$_POST['court_id'];
    $sql="DELETE FROM BOOKINGS WHERE court_id='$cid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM BLOCKED WHERE court_id='$cid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM COURTS WHERE court_id='$cid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
}
if($action=="closefort"){
    $sql="SELECT COUNT(*) AS c FROM FORT_CLOSED WHERE fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $cl=sqlsrv_fetch_array($result);
    if($cl['c']==0){
        $sql="INSERT INTO FORT_CLOSED(fort_id) VALUES('$fid')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
    }
}
if($action=="openfort"){
    $sql="DELETE FROM FORT_CLOSED WHERE fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
}
if($action=="delfort"){
    $sql="DELETE FROM BOOKINGS WHERE court_id IN (SELECT court_id FROM COURTS WHERE fort_id='$fid')";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM BLOCKED WHERE court_id IN (SELECT court_id FROM COURTS WHERE fort_id='$fid')";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM COURTS WHERE fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM ROSTER WHERE play_id IN (SELECT play_id FROM OPENPLAYS WHERE fort_id='$fid')";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM OPENPLAYS WHERE fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM FORT_PHOTOS WHERE fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM FORT_CLOSED WHERE fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM FORTS WHERE fort_id='$fid' AND owner_id='$uid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    header("Location: myforts.php");
    exit;
}
if($action=="addphotos"){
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
        if($targetfilepath!=""){
            $sql="INSERT INTO FORT_PHOTOS(fort_id,image) VALUES('$fid','$targetfilepath')";
            $result=sqlsrv_query($conn,$sql);
            if($result==false)
            die(print_r(sqlsrv_errors(),true));
        }
        $i++;
    }
}
if($action=="delphoto"){
    $phid=$_POST['photo_id'];
    $sql="DELETE FROM FORT_PHOTOS WHERE photo_id='$phid' AND fort_id='$fid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
}
if($action=="addplay"){
    $t=str_replace("'","''",$_POST['title']);
    $d=str_replace("'","''",$_POST['desc']);
    $pd=$_POST['play_date'];
    $pt=$_POST['play_time'];
    $cap=$_POST['capacity'];
    $fee=$_POST['fee'];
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
    $sql="INSERT INTO OPENPLAYS(fort_id,title,description,play_date,play_time,capacity,fee,image) VALUES('$fid','$t','$d','$pd','$pt','$cap','$fee','$targetfilepath')";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
}
if($action=="delplay"){
    $pid=$_POST['play_id'];
    $sql="DELETE FROM ROSTER WHERE play_id='$pid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $sql="DELETE FROM OPENPLAYS WHERE play_id='$pid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
}
if($action=="block"){
    $cid=$_POST['court_id'];
    $bd=$_POST['block_date'];
    $from=$_POST['from_hour'];
    $to=$_POST['to_hour'];
    $reason=str_replace("'","''",$_POST['reason']);
    $h=$from;
    while($h<=$to){
        $sql="INSERT INTO BLOCKED(court_id,block_date,slot_hour,reason) VALUES('$cid','$bd','$h','$reason')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        $h++;
    }
}
if($action=="unblock"){
    $bid=$_POST['block_id'];
    $sql="DELETE FROM BLOCKED WHERE block_id='$bid'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
}
$sql="SELECT fort_id,fort_name FROM FORTS WHERE owner_id='$uid'";
$myforts=sqlsrv_query($conn,$sql);
if($myforts==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT COUNT(*) AS c FROM FORT_CLOSED WHERE fort_id='$fid'";
$result=sqlsrv_query($conn,$sql);
if($result==false)
die(print_r(sqlsrv_errors(),true));
$cl=sqlsrv_fetch_array($result);
$sql="SELECT photo_id,image FROM FORT_PHOTOS WHERE fort_id='$fid'";
$photos=sqlsrv_query($conn,$sql);
if($photos==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT * FROM COURTS WHERE fort_id='$fid'";
$courts=sqlsrv_query($conn,$sql);
if($courts==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT court_id,court_name FROM COURTS WHERE fort_id='$fid'";
$courtlist=sqlsrv_query($conn,$sql);
if($courtlist==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT play_id,title,play_date,play_time,capacity,fee FROM OPENPLAYS WHERE fort_id='$fid'";
$plays=sqlsrv_query($conn,$sql);
if($plays==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT b.block_id,b.block_date,b.slot_hour,b.reason,c.court_name FROM BLOCKED b JOIN COURTS c ON b.court_id=c.court_id WHERE c.fort_id='$fid'";
$blocks=sqlsrv_query($conn,$sql);
if($blocks==false)
die(print_r(sqlsrv_errors(),true));
$sql="SELECT b.book_date,b.slot_hour,b.amount,c.court_name,pr.name,pr.contact FROM BOOKINGS b JOIN COURTS c ON b.court_id=c.court_id JOIN PROFILES pr ON pr.user_id=b.user_id WHERE c.fort_id='$fid' AND pr.profile_id=(SELECT MAX(profile_id) FROM PROFILES WHERE user_id=b.user_id)";
$books=sqlsrv_query($conn,$sql);
if($books==false)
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
  <a href="myforts.php" class="back-btn"><span>&#8249;</span> Back</a>
  <h1 class="wf-title"><?php echo $fort['fort_name']; ?></h1>

  <div class="toolbar"><form action="manage.php" method="POST" class="row g-2 align-items-center">
    <input type="hidden" name="action" value="view">
    <input type="hidden" name="view" value="<?php echo $view; ?>">
    <div class="col-12 col-md-3"><select name="fort_id" class="wf-input toolbar-select auto-submit">
      <?php while($mf=sqlsrv_fetch_array($myforts)){ ?>
      <option value="<?php echo $mf['fort_id']; ?>" <?php if($mf['fort_id']==$fid){ echo "selected"; } ?>><?php echo $mf['fort_name']; ?></option>
      <?php } ?>
    </select></div>
    <div class="col-12 col-md-3"><button type="submit" name="view" value="courts" class="pill-btn w-100 <?php if($view=="courts"){ echo "active"; } ?>">Manage Fort</button></div>
    <div class="col-12 col-md-3"><button type="submit" name="view" value="plays" class="pill-btn w-100 <?php if($view=="plays"){ echo "active"; } ?>">Edit Open Plays</button></div>
    <div class="col-12 col-md-3"><button type="submit" name="view" value="schedule" class="pill-btn w-100 <?php if($view=="schedule"){ echo "active"; } ?>">Schedule &amp; Bookings</button></div>
  </form></div>

  <?php if($view=="courts"){ ?>
  <div class="card mb-4"><div class="card-body"><div class="row align-items-center g-3">
    <div class="col-12 col-md-7">
      <h4 class="panel-title mb-1">Availability</h4>
      <p class="mb-0 text-secondary">A closed fort is hidden from Rentals, Home and Open Plays.</p>
    </div>
    <div class="col-12 col-md-5"><div class="row g-2 align-items-center"><div class="col-4"><span class="badge fs-6 <?php if($cl['c']>0){ echo 'badge-closed'; } else { echo 'badge-open'; } ?>"><?php if($cl['c']>0){ echo "CLOSED"; } else { echo "OPEN"; } ?></span></div>
      <div class="col-8"><form action="manage.php" method="POST">
        <input type="hidden" name="action" value="<?php if($cl['c']>0){ echo 'openfort'; } else { echo 'closefort'; } ?>">
        <input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>">
        <button type="submit" class="btn-wf border-0"><?php if($cl['c']>0){ echo "Reopen Fort"; } else { echo "Close Fort"; } ?></button>
      </form></div>
    </div></div></div>
  </div></div>

  <div class="card mb-4"><div class="card-body"><div class="row align-items-center g-3">
    <div class="col-12 col-md-7">
      <h4 class="panel-title mb-1">Remove Fort</h4>
      <p class="mb-0 text-secondary">Permanently deletes this fort with all its courts, bookings, open plays and photos. This cannot be undone.</p>
    </div>
    <div class="col-12 col-md-5">
      <form action="manage.php" method="POST" class="confirm-form">
        <input type="hidden" name="action" value="delfort">
        <input type="hidden" name="fort_id" value="<?php echo $fid; ?>">
        <button type="submit" class="btn-wf btn-wf-light border-0">Remove Fort</button>
      </form>
    </div>
  </div></div>

  <div class="card mb-4"><div class="card-body">
    <h4 class="panel-title">Fort Photos</h4>
    <div class="row g-3 mb-3">
      <?php while($ph=sqlsrv_fetch_array($photos)){ ?>
      <div class="col-6 col-md-3 photo-item">
        <img src="<?php echo $ph['image']; ?>" alt="Fort photo">
        <form action="manage.php" method="POST" class="confirm-form"><input type="hidden" name="action" value="delphoto"><input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>"><input type="hidden" name="photo_id" value="<?php echo $ph['photo_id']; ?>"><button type="submit" class="btn btn-sm btn-danger w-100">Remove</button></form>
      </div>
      <?php } ?>
    </div>
    <form action="manage.php" method="POST" enctype="multipart/form-data" class="row g-2">
      <input type="hidden" name="action" value="addphotos">
      <input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>">
      <div class="col-12 col-md-4"><input type="file" name="img1" class="form-control" accept=".jpeg,.jpg,.png"></div>
      <div class="col-12 col-md-4"><input type="file" name="img2" class="form-control" accept=".jpeg,.jpg,.png"></div>
      <div class="col-12 col-md-4"><input type="file" name="img3" class="form-control" accept=".jpeg,.jpg,.png"></div>
      <div class="col-12"><button type="submit" class="btn-wf border-0">Add Photos</button></div>
    </form>
  </div></div>

  <div class="card mb-4"><div class="card-body">
    <h4 class="panel-title">Court Rentals</h4>
    <form action="manage.php" method="POST" enctype="multipart/form-data" class="row g-2 mb-3">
      <input type="hidden" name="action" value="addcourt">
      <input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>">
      <div class="col-12 col-md-4"><input type="text" name="court_name" class="form-control" placeholder="Court name" required></div>
      <div class="col-12 col-md-4"><input type="text" name="sport" class="form-control" placeholder="Sport" required></div>
      <div class="col-12 col-md-4"><input type="number" name="rate" class="form-control" placeholder="Rate per hour" min="0" required></div>
      <div class="col-12 col-md-8"><input type="file" name="img" class="form-control" accept=".jpeg,.jpg,.png"></div>
      <div class="col-12 col-md-4"><button type="submit" class="btn-wf border-0">Add Court</button></div>
    </form>
    <div class="table-responsive"><table class="table align-middle">
      <thead class="table-success"><tr><th>Court</th><th>Sport</th><th>Rate</th><th></th></tr></thead>
      <?php while($c=sqlsrv_fetch_array($courts)){ ?>
      <tr>
        <td><?php echo $c['court_name']; ?></td><td><?php echo $c['sport']; ?></td><td>PHP <?php echo $c['rate']; ?></td>
        <td><form action="manage.php" method="POST" class="confirm-form"><input type="hidden" name="action" value="delcourt"><input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>"><input type="hidden" name="court_id" value="<?php echo $c['court_id']; ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form></td>
      </tr>
      <?php } ?>
    </table></div>
  </div></div>
  <?php } ?>

  <?php if($view=="plays"){ ?>
  <div class="card mb-4"><div class="card-body">
    <h4 class="panel-title">Create Open Play</h4>
    <form action="manage.php" method="POST" enctype="multipart/form-data" class="row g-2 mb-3">
      <input type="hidden" name="action" value="addplay">
      <input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>">
      <div class="col-12 col-md-6"><input type="text" name="title" class="form-control" placeholder="Title" required></div>
      <div class="col-6 col-md-3"><input type="date" name="play_date" class="form-control" required></div>
      <div class="col-6 col-md-3"><input type="time" name="play_time" class="form-control" required></div>
      <div class="col-12"><textarea name="desc" class="form-control" rows="2" placeholder="Description" maxlength="300"></textarea></div>
      <div class="col-6 col-md-3"><input type="number" name="capacity" class="form-control" placeholder="Slots" min="1" required></div>
      <div class="col-6 col-md-3"><input type="number" name="fee" class="form-control" placeholder="Fee per slot" min="0" required></div>
      <div class="col-12 col-md-6"><input type="file" name="img" class="form-control" accept=".jpeg,.jpg,.png"></div>
      <div class="col-12 col-md-4"><button type="submit" class="btn-wf border-0">Create Open Play</button></div>
    </form>
    <div class="table-responsive"><table class="table align-middle">
      <thead class="table-success"><tr><th>Title</th><th>Date</th><th>Time</th><th>Slots</th><th>Fee</th><th></th></tr></thead>
      <?php while($p=sqlsrv_fetch_array($plays)){ ?>
      <tr>
        <td><?php echo $p['title']; ?></td><td><?php echo $p['play_date']; ?></td><td><?php echo $p['play_time']; ?></td><td><?php echo $p['capacity']; ?></td><td>PHP <?php echo $p['fee']; ?></td>
        <td><form action="manage.php" method="POST" class="confirm-form"><input type="hidden" name="action" value="delplay"><input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>"><input type="hidden" name="play_id" value="<?php echo $p['play_id']; ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form></td>
      </tr>
      <?php } ?>
    </table></div>
  </div></div>
  <?php } ?>

  <?php if($view=="schedule"){ ?>
  <div class="card mb-4"><div class="card-body">
    <h4 class="panel-title">Block Out Hours</h4>
    <form action="manage.php" method="POST" class="row g-2 mb-3">
      <input type="hidden" name="action" value="block">
      <input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>">
      <div class="col-12 col-md-3"><select name="court_id" class="form-select">
        <?php while($c=sqlsrv_fetch_array($courtlist)){ ?>
        <option value="<?php echo $c['court_id']; ?>"><?php echo $c['court_name']; ?></option>
        <?php } ?>
      </select></div>
      <div class="col-12 col-md-3"><input type="date" name="block_date" class="form-control" required></div>
      <div class="col-6 col-md-2"><input type="number" name="from_hour" class="form-control" placeholder="From (6-21)" min="6" max="21" required></div>
      <div class="col-6 col-md-2"><input type="number" name="to_hour" class="form-control" placeholder="To (6-21)" min="6" max="21" required></div>
      <div class="col-12 col-md-2"><button type="submit" class="btn-wf border-0">Block</button></div>
      <div class="col-12"><input type="text" name="reason" class="form-control" placeholder="Reason (maintenance, holiday)"></div>
    </form>
    <div class="table-responsive"><table class="table align-middle">
      <thead class="table-success"><tr><th>Court</th><th>Date</th><th>Hour</th><th>Reason</th><th></th></tr></thead>
      <?php while($b=sqlsrv_fetch_array($blocks)){ ?>
      <tr><td><?php echo $b['court_name']; ?></td><td><?php echo $b['block_date']; ?></td><td><?php echo $b['slot_hour']; ?>:00</td><td><?php echo $b['reason']; ?></td>
      <td><form action="manage.php" method="POST"><input type="hidden" name="action" value="unblock"><input type="hidden" name="fort_id" value="<?php echo $fid; ?>"><input type="hidden" name="view" value="<?php echo $view; ?>"><input type="hidden" name="block_id" value="<?php echo $b['block_id']; ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr>
      <?php } ?>
    </table></div>
  </div></div>
  <div class="card mb-4"><div class="card-body">
    <h4 class="panel-title">Bookings</h4>
    <div class="table-responsive"><table class="table align-middle">
      <thead class="table-success"><tr><th>Player</th><th>Contact</th><th>Court</th><th>Date</th><th>Hour</th><th>Paid</th></tr></thead>
      <?php while($b=sqlsrv_fetch_array($books)){ ?>
      <tr><td><?php echo $b['name']; ?></td><td><?php echo $b['contact']; ?></td><td><?php echo $b['court_name']; ?></td><td><?php echo $b['book_date']; ?></td><td><?php echo $b['slot_hour']; ?>:00</td><td>PHP <?php echo $b['amount']; ?></td></tr>
      <?php } ?>
    </table></div>
  </div></div>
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