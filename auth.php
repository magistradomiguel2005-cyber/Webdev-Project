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
$action=$_POST['action'];
if($action=="login"){
    $email=str_replace("'","''",$_POST['email']);
    $pwd=$_POST['pwd'];
    $sql="SELECT user_id,role FROM USERS WHERE email='$email'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $row=sqlsrv_fetch_array($result);
    if($row){
        $id=$row['user_id'];
        $sql="SELECT pwd FROM CREDENTIALS WHERE cred_id=(SELECT MAX(cred_id) FROM CREDENTIALS WHERE user_id='$id')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        $row2=sqlsrv_fetch_array($result);
        if($row2['pwd']==$pwd){
            $_SESSION['uid']=$id;
            $_SESSION['role']=$row['role'];
            header("Location: home.php");
            exit;
        }
    }
}
if($action=="signup"){
    $name=str_replace("'","''",$_POST['name']);
    $email=str_replace("'","''",$_POST['email']);
    $contact=str_replace("'","''",$_POST['contact']);
    $pwd=str_replace("'","''",$_POST['pwd']);
    $bday=$_POST['bday'];
    $role=$_POST['role'];
    $sql="SELECT user_id FROM USERS WHERE email='$email'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $found=sqlsrv_fetch_array($result);
    if($found==false){
        $sql="INSERT INTO USERS(email,role,birthday) VALUES('$email','$role','$bday')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        $sql="SELECT MAX(user_id) AS NEWID FROM USERS";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        $last=sqlsrv_fetch_array($result);
        $newid=$last['NEWID'];
        $sql="INSERT INTO PROFILES(user_id,name,contact,skill,bio,avatar) VALUES('$newid','$name','$contact','','','')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        $sql="INSERT INTO CREDENTIALS(user_id,pwd) VALUES('$newid','$pwd')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
        header("Location: login.html");
        exit;
    }
}
if($action=="forgot"){
    $email=str_replace("'","''",$_POST['email']);
    $pwd=str_replace("'","''",$_POST['pwd']);
    $sql="SELECT user_id FROM USERS WHERE email='$email'";
    $result=sqlsrv_query($conn,$sql);
    if($result==false)
    die(print_r(sqlsrv_errors(),true));
    $found=sqlsrv_fetch_array($result);
    if($found){
        $id=$found['user_id'];
        $sql="INSERT INTO CREDENTIALS(user_id,pwd) VALUES('$id','$pwd')";
        $result=sqlsrv_query($conn,$sql);
        if($result==false)
        die(print_r(sqlsrv_errors(),true));
    }
}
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
    <div class="col-6 text-center"><a class="wf-brand" href="index.html"><span class="logo"></span>PickleFort</a></div>
    <div class="col-3 text-end"><span class="wf-avatar invisible"></span></div>
  </div>
</nav>
<div class="offcanvas offcanvas-start" tabindex="-1" id="sideMenu">
  <div class="offcanvas-header"><h5 class="offcanvas-title fw-bold">PickleFort</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
  <div class="offcanvas-body">
    <a class="side-link" href="index.html">Home</a>
    <a class="side-link" href="login.html">Log In</a>
    <a class="side-link" href="signup.html">Sign Up</a>
    <a class="side-link" href="fortholder.html">Be a Fort Holder</a>
  </div>
</div>
<main>
<div class="container py-5">
  <div class="auth-box text-center">
    <?php if($action=="login"){ ?>
    <div class="alert alert-danger">Invalid email or password</div>
    <a class="btn-wf" href="login.html">Back</a>
    <?php } ?>
    <?php if($action=="signup"){ ?>
    <div class="alert alert-danger">Email is already registered</div>
    <a class="btn-wf" href="signup.html">Back</a>
    <?php } ?>
    <?php if($action=="forgot"){ ?>
      <?php if($found){ ?>
      <div class="alert alert-success">Password changed. You can log in now.</div>
      <a class="btn-wf" href="login.html">Back to Login</a>
      <?php } else { ?>
      <div class="alert alert-danger">No account found with that email</div>
      <a class="btn-wf" href="forgot.html">Back</a>
      <?php } ?>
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
