<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
} else {

if($_GET['action']=='delete')
{
  $id=intval($_GET['id']);
  $sql ="delete from tblrequests where Status='1' and ID =:id";
  $query = $dbh -> prepare($sql);
  $query -> bindParam(':id', $id, PDO::PARAM_STR);
  $query->execute();
  echo "<script>alert('Data deleted.');</script>";
  echo "<script>window.location.href='old-booking.php'</script>";
}

// Complete the payment status update functionality
if(isset($_GET['paymentaction'])) {
  $requestid = intval($_GET['requestid']);
  $paymentstatus = intval($_GET['paymentstatus']);
  
  $newstatus = ($paymentstatus == 0) ? 1 : 0;
  
  $sql = "UPDATE tblrequests SET PaymentStatus=:newstatus WHERE ID=:requestid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':newstatus', $newstatus, PDO::PARAM_INT);
  $query->bindParam(':requestid', $requestid, PDO::PARAM_INT);
  $query->execute();
  
  echo "<script>alert('สถานะการชำระเงินถูกอัพเดทแล้ว');</script>";
  echo "<script>window.location.href='approved-booking.php'</script>";
}

?>
<!DOCTYPE html>
<html>

<head>
   
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | การจองที่ได้รับการอนุมัติ</title>
    
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />
    <link href="assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />

    <style>
      .status-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
      }
      .status-responded {
        background-color: #5cb85c;
        color: white;
      }
      .status-not-responded {
        background-color: #f0ad4e;
        color: white;
      }
    </style>
</head>

<body>
   
    <div id="wrapper">
        
       <?php include_once('includes/header.php');?>
        
        <?php include_once('includes/sidebar.php');?>
        
        <div id="page-wrapper">

            
            <div class="row">
               
                <div class="col-lg-12">
                    <h1 class="page-header">การจองที่ได้รับการอนุมัติแล้ว</h1>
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
                                            <th>สถานะชำระเงิน</th>
                                            <th>การดำเนินการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        
$sql="SELECT * from tblrequests where Status='1' ORDER BY RequestDate DESC";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                  <td><?php echo htmlentities($cnt);?></td>
                  <td><?php echo htmlentities($row->requestNo);?></td>
                  <td><?php echo htmlentities($row->company);?></td>
                  <td><?php echo htmlentities($row->Email);?></td>
                  <td><?php 
    $phone = htmlentities($row->MobileNumber);
   
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></td>
                  <td><?php echo htmlentities($row->Name);?></td>
                  <td><?php echo htmlentities($row->RequestDate);?></td>
                  <td><?php echo htmlentities($row->ShiftingDate);?></td>
                  <td><button class="btn btn-success btn-xs">ได้รับการอนุมัติ</button></td>
                 
                  <td>
                    <a href="approved-booking.php?paymentaction=toggle&requestid=<?php echo $row->ID;?>&paymentstatus=<?php echo $row->PaymentStatus;?>" class="status-badge <?php echo $row->PaymentStatus ? 'status-responded' : 'status-not-responded'; ?>">
                      <?php echo $row->PaymentStatus ? 'จ่ายแล้ว' : 'ยังไม่ได้จ่าย'; ?>
                    </a>
                  </td>

                  <td>
  <a href="view-users-detail.php?viewid=<?php echo htmlentities($row->ID);?>" target="blank" class="btn btn-primary btn-sm">รายละเอียด</a>
  <a href="cancel-booking.php?id=<?php echo htmlentities($row->ID);?>" class="btn btn-danger btn-sm" onclick="return confirm('คุณต้องการยกเลิกการจองนี้ใช่หรือไม่?');">ยกเลิก</a>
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