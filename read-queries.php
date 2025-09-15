<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{

// Handle delete action
if($_GET['action']=='delete')
{
  $id=intval($_GET['id']);
  $sql ="delete from tblcontact where IsRead=1 and ID =:id";
  $query = $dbh -> prepare($sql);
  $query -> bindParam(':id', $id, PDO::PARAM_STR);
  $query->execute();
  echo "<script>alert('ลบข้อมูล');</script>";
  echo "<script>window.location.href='read-queries.php'</script>";
}

// Handle toggle response status action
if($_GET['action']=='toggleResponse')
{
  $id=intval($_GET['id']);
  $currentStatus=intval($_GET['status']);
  $newStatus = $currentStatus ? 0 : 1; // Toggle between 0 and 1
  
  $sql ="UPDATE tblcontact SET IsResponded=:status WHERE ID=:id";
  $query = $dbh -> prepare($sql);
  $query -> bindParam(':status', $newStatus, PDO::PARAM_INT);
  $query -> bindParam(':id', $id, PDO::PARAM_INT);
  $query->execute();
  
  echo "<script>window.location.href='read-queries.php'</script>";
}
  ?>
<!DOCTYPE html>
<html>

<head>
   
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | จัดการบริการ</title>
    
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />
    <link href="assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    
    <style>
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .status-not-responded {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-responded {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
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
                    <h1 class="page-header">คำถามที่อ่านแล้ว</h1>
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
                                            <th>ชื่อ-นามสกุล</th>
                                            <th>Email</th>
                                            <th>เบอร์โทรศัพท์มือถือ</th>
                                            <th>วันที่</th>
                                            <th>สถานะ</th>
                                            <th>การดำเนินการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
$sql="SELECT * from tblcontact WHERE IsRead='1'";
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
                  <td><?php echo htmlentities($row->Name);?></td>
                  <td><?php echo htmlentities($row->Email);?></td>
                  <td><?php 
                      $phone = htmlentities($row->Telephone);
                      echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
                  ?></td>
                  <td><?php echo htmlentities($row->RequestDate);?></td>
                  <td>
                      <a href="read-queries.php?action=toggleResponse&id=<?php echo $row->ID;?>&status=<?php echo $row->IsResponded;?>" class="status-badge <?php echo $row->IsResponded ? 'status-responded' : 'status-not-responded'; ?>">
                          <?php echo $row->IsResponded ? 'ตอบกลับแล้ว' : 'ยังไม่ได้ตอบกลับ'; ?>
                      </a>
                  </td>
                  <td>
                      <a href="view-queries.php?viewid=<?php echo htmlentities($row->ID);?>" class="btn btn-primary btn-sm">ดูรายละเอียด</a>
                      <a href="read-queries.php?action=delete&&id=<?php echo $row->ID;?>" onclick="return confirm('คุณต้องการลบใช่หรือไม่')" class="btn btn-danger btn-sm">ลบ</a>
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