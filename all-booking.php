<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{


if($_GET['action']=='delete')
{
$id=intval($_GET['id']);
$sql ="delete from tblrequests where Status is null and ID =:id";
$query = $dbh -> prepare($sql);
$query -> bindParam(':id', $id, PDO::PARAM_STR);
$query->execute();
 echo "<script>alert('Data deleted.');</script>";
 echo "<script>window.location.href='new-booking.php'</script>";

}

  ?>
<!DOCTYPE html>
<html>

<head>
   
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | การจองทั้งหมด</title>
    
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
      <link href="assets/css/main-style.css" rel="stylesheet" />

    
    <link href="assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />

</head>

<body>
    
    <div id="wrapper">
       
       <?php include_once('includes/header.php');?>
        
        <?php include_once('includes/sidebar.php');?>
       
        <div id="page-wrapper">

            
            <div class="row">
                
                <div class="col-lg-12">
                    <h1 class="page-header">การจองทั้งหมด</h1>
                </div>
                 
            </div>
            <div class="row">
                <div class="col-lg-12">
                  
                    <div class="panel panel-default">
                      
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th>ลำดับ</th>
                                            <th>เลขที่คำขอ</th>
                                            <th>ชื่อบริษัท</th>
                                            <th>Email</th>
                                            <th>เบอร์โทรศัพท์มือถือ</th>
                                            <th>ชื่อ-นามสกุล</th>
                                            <th>วันที่ส่งคำขอ</th>
                                            <th>วันที่เข้ารับสินค้า</th>
                                            <th>สถานะ</th>
                                            <th>การดำเนินการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

$sql="SELECT * from tblrequests ORDER BY RequestDate DESC";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                       <tr>
                  <td><?php echo htmlentities($cnt);?></td>
                  <td><?php  echo htmlentities($row->requestNo);?></td>
                  <td><?php echo htmlentities($row->company);?></td>
                  <td><?php  echo htmlentities($row->Email);?></td>
                  <td><?php 
    $phone = htmlentities($row->MobileNumber);
    
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></td>
                  <td><?php  echo htmlentities($row->Name);?></td>
                  <td><?php  echo htmlentities($row->RequestDate);?></td>
                  <td><?php  echo htmlentities($row->ShiftingDate);?></td>
                  <td><?php $rstatus=$row->Status;
if($rstatus==''): ?>
<button class="btn btn-warning btn-xs">ยังไม่ได้อัปเดต</button>
<?php elseif($rstatus=='2'): ?>
<button class="btn btn-danger btn-xs">ถูกปฏิเสธ</button>
<?php elseif($rstatus=='1'): ?>
<button class="btn btn-success btn-xs">อนุมัติแล้ว</button>
<?php elseif($rstatus=='3'): ?>
<button class="btn btn-danger btn-xs">ยกเลิก</button>
<?php endif;?>
</td>
                  <td><a href="view-users-detail.php?viewid=<?php echo htmlentities ($row->ID);?>" target="blank" class="btn btn-primary btn-sm">รายละเอียด</a>

                  </td>
                </tr>
               <?php $cnt=$cnt+1;}} ?>  
                                       
                                        
                                    </tbody>
                                </table>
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
    
    <script src="assets/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="assets/plugins/dataTables/dataTables.bootstrap.js"></script>
    <script>
    $(document).ready(function () {
        $('#dataTables-example').dataTable({
            "language": {
                "paginate": {
                    "previous": "ก่อนหน้า",
                    "next": "ถัดไป"
                },
                "search": "ค้นหา:",
                "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",
                "lengthMenu": "แสดง _MENU_ รายการต่อหน้า"
            }
        });
    });
</script>

</body>

</html>
<?php }  ?>