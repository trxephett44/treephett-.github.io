<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
} else {
   
    if(isset($_GET['paymentaction']) && $_GET['paymentaction'] == 'toggle' && isset($_GET['requestid']) && isset($_GET['payment_status'])) {
        $requestid = intval($_GET['requestid']);
        $current_status = intval($_GET['payment_status']);
        $new_status = $current_status ? 0 : 1; 
        
        $sql = "UPDATE tblrequests SET PaymentStatus=:status WHERE ID=:requestid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $new_status, PDO::PARAM_INT);
        $query->bindParam(':requestid', $requestid, PDO::PARAM_INT);
        $query->execute();
        
      
        header('location: cancelled-booking.php');
        exit;
    }
?>
<!DOCTYPE html>
<html>

<head>
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | การจองที่ถูกยกเลิก</title>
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
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            display: inline-block;
        }
        .status-responded {
            background-color: #5cb85c;
        }
        .status-not-responded {
            background-color: #d9534f;
        }
        .status-badge:hover {
            opacity: 0.8;
            color: #fff;
            text-decoration: none;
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
                    <h1 class="page-header">การจองที่ถูกยกเลิก</h1>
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
        <th>วันที่เข้ารับสินค้า</th>
        <th>วันที่ยกเลิก</th>
        <th>ราคาขนส่ง</th>       
        <th>ค่าชดเชย</th>
        <th>สถานะการชำระเงิน</th>
        <th>การดำเนินการ</th>
    </tr>
</thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT * from tblrequests where Status='3' ORDER BY cancel_date DESC";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);

                                        $cnt = 1;
                                        if($query->rowCount() > 0) {
                                            foreach($results as $row) {
                                        ?>
                                       <tr>
    <td><?php echo htmlentities($cnt);?></td>
    <td><?php echo htmlentities($row->requestNo);?></td>
    <td><?php echo htmlentities($row->company);?></td>
    <td><?php echo htmlentities($row->Email);?></td>
    <td><?php 
    $phone = htmlentities($row->MobileNumber);
    
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></td>
    <td><?php echo htmlentities($row->Name);?></td>
    <td><?php echo htmlentities($row->ShiftingDate);?></td>
    <td><?php echo htmlentities($row->cancel_date);?></td>
    <td>
        <?php 
        if(isset($row->transport_price)) {
            echo number_format($row->transport_price, 2) . ' บาท';
        } else {
            echo '-';
        }
        ?>
    </td>
    <td>
        <?php 
        if($row->needs_compensation) {
            echo '<span class="text-danger">' . number_format($row->cancel_fee, 2) . ' บาท</span>';
        } else {
            echo '-';
        }
        ?>
    </td>
    <td>
    <?php if($row->needs_compensation): ?>
        <a href="cancelled-booking.php?paymentaction=toggle&requestid=<?php echo $row->ID;?>&payment_status=<?php echo $row->PaymentStatus;?>" class="status-badge <?php echo $row->PaymentStatus ? 'status-responded' : 'status-not-responded'; ?>">
    <?php echo $row->PaymentStatus ? 'จ่ายแล้ว' : 'ยังไม่ได้จ่าย'; ?>
</a>
    <?php else: ?>
        <span class="status-badge" style="background-color: #777;">ไม่ต้องจ่าย</span>
    <?php endif; ?>
</td>
    <td>
    <a href="view-users-detail.php?viewid=<?php echo htmlentities($row->ID);?>" target="blank" class="btn btn-primary btn-sm">รายละเอียด</a>
    <?php if($row->needs_compensation): ?>
        <a href="print-compensation.php?viewid=<?php echo htmlentities($row->ID);?>&autoprint=true" target="blank" class="btn btn-danger btn-sm">
        </i> พิมพ์ใบแจ้งหนี้
        </a>
    <?php endif; ?>
</td>
</tr>
                                        <?php 
                                            $cnt++;
                                            }
                                        } 
                                        ?>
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
<?php } ?>