<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{
    
?>
<!DOCTYPE html>
<html>

<head>
    
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | รายงานคำค้นหา</title>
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
                    <h1 class="page-header">คำถามระหว่างวันที่</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                       
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <form method="post" name="bwdatesreport" action="queries-bwdates-reports-details.php"> 
                                    
    <div class="form-group"> <label for="exampleInputEmail1">จากวันที่</label><input type="date" id="fromdate" name="fromdate" value="" class="form-control" required="true"> </div>
    <div class="form-group"> <label for="exampleInputEmail1">ถึงวันที่</label><input type="date" id="todate" name="todate" value="" class="form-control" required="true"> </div>
   
     <p style="padding-left: 5px"><button type="submit" class="btn btn-primary" name="submit" id="submit">ยืนยัน</button></p> </form>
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