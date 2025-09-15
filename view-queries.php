<?php
session_start();

include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{
$vid=$_GET['viewid'];
$isread=1;
$sql="update tblcontact set IsRead=:isread where ID=:vid";
$query=$dbh->prepare($sql);
$query->bindParam(':isread',$isread,PDO::PARAM_STR);
$query->bindParam(':vid',$vid,PDO::PARAM_STR);
$query->execute();
?>

<!DOCTYPE html>
<html>
<head> 
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | ดูคำถาม</title>
   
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
                    <h1 class="page-header"> รายละเอียดคำถาม</h1>
                </div>
                
            </div>
            <div class="row">
                <div class="col-lg-12">
                    
                    <div class="panel panel-default">
                       
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                     
                                      <?php

$sql="SELECT * from  tblcontact where ID=$vid";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                    
    <table border="1" class="table table-bordered">
 <tr align="center">
<td colspan="4" style="font-size:20px;color:blue">
รายละเอียดคำถาม</td></tr>

    <tr>
    <th scope>ชื่อ</th>
    <td><?php  echo ($row->Name);?></td>
    <th scope>เบอร์โทรศัพท์มือถือ</th>
    <td><?php 
    $phone = htmlentities($row->Telephone);
    
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></td>
  </tr>
  <tr>
    <th scope>Email</th>
    <td><?php  echo ($row->Email);?></td>
    <th>หัวข้อ</th>
    <td><?php  echo ($row->Subject);?></td>
  </tr>

  <tr>
    <th scope>วันที่ส่งคำถาม</th>
    <td colspan="3"><?php  echo ($row->RequestDate);?></td>
  </tr>

  <tr>
    
     <th >ข้อความ</th>
    <td colspan="3"><?php  echo ($row->Message);?></td>
  </tr>

   
<?php $cnt=$cnt+1;}} ?>
</table>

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