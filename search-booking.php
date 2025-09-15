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
   
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | ค้นหาการจอง</title>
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
                    <h1 class="page-header">ค้นหาการจอง</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        
                        <div class="panel-body">
<form method="post">
                                <div class="form-group">
                                    <label>ค้นหาด้วยชื่อ/หมายเลขโทรศัพท์มือถือ/หมายเลขคำขอ</label>
                                    <input id="searchdata" type="text" name="searchdata" required="true" class="form-control"></div>
                                
                                <br>
                                <button type="submit" class="btn btn-primary" name="search" id="submit">ค้นหา</button>
                            </form>

                           
                            <div class="table-responsive">
                                 <?php
if(isset($_POST['search']))
{ 

$sdata=$_POST['searchdata'];
  ?>
  <h4 align="center">ผลลัพธ์ "<?php echo $sdata;?>" คำค้นหา </h4>
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th>หมายเลขลำดับ</th>
                                            <th>เลขที่คำ</th>
                                            <th>ชื่อ</th>
                                            <th>Email</th>
                                            <th>เบอร์โทรศัพท์มือถือ</th>
                                               <th>คำขอวันที</th>
                                            <th>วันที่รับสินค้า</th>
                                            <th>สถานะ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
$sql="SELECT * from tblrequests where Name like '$sdata%' || MobileNumber like '$sdata%' || requestNo like '$sdata%'";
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
            <td><?php  echo htmlentities($row->Name);?></td>
                  <td><?php  echo htmlentities($row->Email);?></td>
                  <td><?php  echo htmlentities($row->MobileNumber);?></td>
                              <td><?php  echo htmlentities($row->RequestDate);?></td>
                  <td><?php  echo htmlentities($row->ShiftingDate);?></td>
                  <td><a href="view-users-detail.php?viewid=<?php echo htmlentities ($row->ID);?>" target="blank" class="btn btn-primary btn-sm">ดูรายละเอียด</a></td>
                </tr>
               <?php 
$cnt=$cnt+1;
} } else { ?>
  <tr>
    <td colspan="8"> ไม่มีรายการที่ตรงกับการค้นหานี้</td>

  </tr>
   
<?php } }?> 
                                       
                                        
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
            "lengthMenu": "แสดง _MENU_ รายการต่อหน้า",
            "emptyTable": "ไม่มีข้อมูลในตาราง",
            "zeroRecords": "ไม่พบข้อมูลที่ค้นหา",
            "infoEmpty": "แสดง 0 ถึง 0 จาก 0 รายการ",
            "infoFiltered": "(กรองจากทั้งหมด _MAX_ รายการ)"
        }
    });
});
    </script>

</body>

</html>
<?php }  ?>