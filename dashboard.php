<?php session_start();

include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{
    
  ?>
<!DOCTYPE html>
<html>

<head>
    
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | หน้าแรก</title>
    
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
   <link href="assets/css/style.css" rel="stylesheet" />
   
      <link href="assets/css/main-style.css" rel="stylesheet" />

<script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
<script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>

</head>

<body>
    
    <div id="wrapper">
        
      <?php include_once('includes/header.php');?>
        
        <?php include_once('includes/sidebar.php');?>
        
          <div id="page-wrapper">
            <div class="row">
                
                <div class="col-lg-12">
                    <h1 class="page-header">หน้าแรก</h1>
                </div>
                
            </div>

            <div class="row">
               
                <div class="col-lg-4">
                     
                    <div class="alert alert-danger text-center">
                        <?php 
$sql ="SELECT ID from tblcontact ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalquery=$query->rowCount();
?><div class="panel-body blue" style="background-color:rgb(94, 177, 245);">

                        <i class="fa fa-pencil-square-o fa-3x"></i> <h5 style="font-size:18px;">
                        <a href="all-queries.php" style="color:#FFFFFF;"><?php echo htmlentities($totalquery);?> คำถามทั้งหมด </a> </h5>
</div>
                    </div>
                </div>
                <div class="col-lg-4">
                    
                    <div class="alert alert-success text-center">
                        <?php 
$sql ="SELECT ID from tblcontact where IsRead is null ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalunreadquery=$query->rowCount();
?><div class="panel-body white" style="background-color:rgb(94, 177, 245);" >
                         <i class="fa fa-pencil-square-o fa-3x"></i> 
                        <h5 style="font-size:18px;"><a href="unread-queries.php" style="color:#FFFFFF;"><?php echo htmlentities($totalunreadquery);?> คำถามที่ยังไม่ได้อ่าน</a></h5>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="alert alert-info text-center">
                        <?php 
$sql ="SELECT ID from tblcontact where IsRead='1' ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalreadquery=$query->rowCount();
?><div class="panel-body red" style="background-color:rgb(94, 177, 245);">
                        <i class="fa fa-pencil-square-o fa-3x"></i>  <h5 style="font-size:18px;">
                            <a href="read-queries.php" target="_blank" style="color:#fff;">
                                <?php echo htmlentities($totalreadquery);?>  คำถามที่อ่านแล้ว</a></h5>
</div>
                    </div>
                </div>




                <div class="col-lg-4">
                    <div class="alert alert-info text-center">
                        <?php 
$sql ="SELECT ID from tblrequests ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totaloldbooking=$query->rowCount();
?><div class="panel-body blue" style="background-color:rgb(94, 177, 245);">
                        <i class="fa  fa-file fa-3x"></i>       
                        <h5 style="font-size:18px; color:#fff;">
                   <a href="all-booking.php" style="color:#fff;" target="_blank"><?php echo htmlentities($totaloldbooking);?> การจองทั้งหมด</a></h5>
</div>
                    </div>
                </div>







                <div class="col-lg-4">
                    <div class="alert alert-warning text-center">
                        <?php 
$sql ="SELECT ID from tblrequests where Status is null ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalnewbooking=$query->rowCount();
?><div class="panel-body yellow" style="background-color:rgb(94, 177, 245);">
                        <i class="fa  fa-file fa-3x"></i> 
                        <h5 style="font-size:18px;">
                            <a href="new-booking.php" style="color:#FFFFFF;"><?php echo htmlentities($totalnewbooking);?> การจองใหม่</a></h5>
                    </div>
                    </div>
                </div>

                  <div class="col-lg-4">
                    <div class="alert alert-info text-center">
                        <?php 
$sql ="SELECT ID from tblrequests where Status='1' ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totaloldbooking=$query->rowCount();
?><div class="panel-body green" style="background-color:rgb(94, 177, 245);">
                        <i class="fa  fa-file fa-3x"></i>       
                        <h5 style="font-size:18px;">
                     <a href="approved-booking.php"  style="color:#FFFFFF;"><?php echo htmlentities($totaloldbooking);?> การจองที่อนุมัติแล้ว</a></h5>
</div>
                    </div>
                </div>



           <div class="col-lg-4">
                    <div class="alert alert-info text-center">
                        <?php 
$sql ="SELECT ID from tblrequests where Status='2' ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalrejectedbooking=$query->rowCount();
?><div class="panel-body red" style="background-color:rgb(94, 177, 245);">
                        <i class="fa  fa-file fa-3x"></i>       
                        <h5 style="font-size:18px;">
                     <a href="rejected-bookings.php"  target="_blank" style="color:#fff"><?php echo htmlentities($totalrejectedbooking);?> การจองที่ถูกปฏิเสธ</a></h5>
</div>
                    </div>
                </div>



           <div class="col-lg-4">
                     
                    <div class="alert alert-danger text-center">
                        <?php 
$sql ="SELECT ID from tblservices ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalserv=$query->rowCount();
?><div class="panel-body blue" style="background-color:rgb(94, 177, 245);">
                        <i class="fa fa-files-o fa-3x"></i><h5 style="font-size:18px;">
                        <a href="manage-services.php" style="color:#fff;"><?php echo htmlentities($totalserv);?> บริการทั้งหมด</a> </h5>
</div>
                    </div>
                </div>


                <div class="col-lg-4">
                    <div class="alert alert-warning text-center">
                        <?php 
$sql ="SELECT ID from tbluser";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalusers=$query->rowCount();
?><div class="panel-body yellow" style="background-color:rgb(94, 177, 245);">
                        <i class="fa  fa-users fa-3x"></i> 
                        <h5 style="font-size:18px;">
                            <a href="registered-users.php" style="color:#FFFFFF;"><?php echo htmlentities($totalusers);?> จำนวนผู้ใช้ที่ลงทะเบียนแล้ว</a></h5>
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