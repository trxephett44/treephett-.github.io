<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {
    $adminid=$_SESSION['mpmsaid'];
    $AName=$_POST['adminname'];
  $mobno=$_POST['mobilenumber'];
  $email=$_POST['email'];
  $sql="update tbladmin set AdminName=:adminname,MobileNumber=:mobilenumber,Email=:email where ID=:aid";
     $query = $dbh->prepare($sql);
     $query->bindParam(':adminname',$AName,PDO::PARAM_STR);
     $query->bindParam(':email',$email,PDO::PARAM_STR);
     $query->bindParam(':mobilenumber',$mobno,PDO::PARAM_STR);
     $query->bindParam(':aid',$adminid,PDO::PARAM_STR);
$query->execute();
  echo '<script>alert("อัปเดตโปรไฟล์แล้ว")</script>';
     
    
  }
  ?>
<!DOCTYPE html>
<html>

<head>
    
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | Admin</title>
    
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
   <link href="assets/css/style.css" rel="stylesheet" />
      <link href="assets/css/main-style.css" rel="stylesheet" />



</head>

<body>
    
    <div id="wrapper">
       
      <?php include_once('includes/header.php');?>
      

       
        <?php include_once('includes/sidebar.php');?>
        
          <div id="page-wrapper">
            <div class="row">
                 
                <div class="col-lg-12">
                    <h1 class="page-header">โปรไฟล์ของ Admin</h1>
                </div>
                
            </div>
            <div class="row">
                <div class="col-lg-12">
                    
                    <div class="panel panel-default">
                       
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <form method="post"> 
                                    <?php

$sql="SELECT * from  tbladmin";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
    <div class="form-group"> <label for="exampleInputEmail1">ชื่อ</label> <input type="text" name="adminname" value="<?php  echo $row->AdminName;?>" class="form-control" required='true'> </div>
    <div class="form-group"> <label for="exampleInputEmail1">ชื่อผู้ใช้งาน</label> <input type="text" name="username" value="<?php  echo $row->UserName;?>" class="form-control" readonly=""> </div>
    <div class="form-group"> <label for="exampleInputEmail1">เบอร์โทรศัพท์ติดต่อ</label><input type="text" name="mobilenumber" value="<?php  echo $row->MobileNumber;?>"  class="form-control" maxlength='10' required='true' pattern="[0-9]+"> </div>
    <div class="form-group"> <label for="exampleInputEmail1">Email</label> <input type="email" name="email" value="<?php  echo $row->Email;?>" class="form-control" required='true'> </div> 
    <div class="form-group"> <label for="exampleInputPassword1">วันที่ลงทะเบียน</label> <input type="text" name="" value="<?php  echo $row->AdminRegdate;?>" readonly="" class="form-control"> </div><?php $cnt=$cnt+1;}} ?> 
     <p style="padding-left: 5px"><button type="submit" class="btn btn-primary" name="submit" id="submit">อัปเดต</button></p> </form>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                     
                </div>
            </div>
        </div>
        

    </div>
   


    <script src="assets/plugins/jquery-1.10.2.js"></script>
    <script src="assets/plugins/bootstrap/bootstrap.min.js"></script>
    <script src="assets/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="assets/plugins/pace/pace.js"></script>
    <script src="assets/scripts/siminta.js"></script>

</body>

</html>
<?php }  ?>