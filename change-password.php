<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
error_reporting(0);
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{
if(isset($_POST['submit']))
{
$adminid=$_SESSION['mpmsaid'];
$cpassword=md5($_POST['currentpassword']);
$newpassword=md5($_POST['newpassword']);
$sql ="SELECT ID FROM tbladmin WHERE ID=:adminid and Password=:cpassword";
$query= $dbh -> prepare($sql);
$query-> bindParam(':adminid', $adminid, PDO::PARAM_STR);
$query-> bindParam(':cpassword', $cpassword, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);

if($query -> rowCount() > 0)
{
$con="update tbladmin set Password=:newpassword where ID=:adminid";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':adminid', $adminid, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();

echo '<script>alert("Your password successully changed")</script>';
echo "<script>window.location.href ='change-password.php'</script>";
} else {
echo '<script>alert("Your current password is wrong")</script>';

}
}
  ?>
<!DOCTYPE html>
<html>

<head>
    
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | เปลี่ยนรหัสผ่าน</title>
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
   <link href="assets/css/style.css" rel="stylesheet" />
      <link href="assets/css/main-style.css" rel="stylesheet" />

<script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
}   

</script>

</head>

<body>
  
    <div id="wrapper">
    
      <?php include_once('includes/header.php');?>
      

       
        <?php include_once('includes/sidebar.php');?>
          <div id="page-wrapper">
            <div class="row">
                 
                <div class="col-lg-12">
                    <h1 class="page-header">เปลี่ยนรหัสผ่าน</h1>
                </div>
               
            </div>
            <div class="row">
                <div class="col-lg-12">
                    
                    <div class="panel panel-default">
                       
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <form name="changepassword" method="post" onsubmit="return checkpass();" action=""> 
                  
  <div class="form-group"> <label for="exampleInputEmail1">รหัสผ่านปัจจุบัน</label> <input type="password" name="currentpassword" id="currentpassword" class="form-control" required="true"> </div>
  <div class="form-group"> <label for="exampleInputEmail1">รหัสผ่านใหม่</label> <input type="password" name="newpassword"  class="form-control" required="true"> </div>
  <div class="form-group"> <label for="exampleInputEmail1">ยืนยันรหัสผ่าน</label><input type="password" name="confirmpassword" id="confirmpassword" value=""  class="form-control" required="true"> </div>
   
     <p style="padding-left: 5px"><button type="submit" class="btn btn-primary" name="submit" id="submit">เปลี่ยน</button></p> </form>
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