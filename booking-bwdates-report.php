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


    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />
    <link href="assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <style>
        .invoice-header {
            border-bottom: 2px solid #ddd;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .company-details {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .total-section {
            margin-top: 20px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            font-weight: bold;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-after: always;
            }
            .invoice-container {
                padding: 20px;
            }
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
                    <h1 class="page-header">ใบสรุปแจ้งหนี้รายเดือน</h1>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <form method="post" action="">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>จากวันที่</label>
                                            <input type="date" name="fromdate" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>ถึงวันที่</label>
                                            <input type="date" name="todate" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>เลือกบริษัท</label>
                                            <select name="company" class="form-control">
                                                <option value="">ทุกบริษัท</option>
                                                <?php
                                                $sql = "SELECT DISTINCT CompanyName FROM tbluser";
                                                $query = $dbh->prepare($sql);
                                                $query->execute();
                                                $companies = $query->fetchAll(PDO::FETCH_OBJ);
                                                foreach($companies as $company) {
                                                    echo '<option value="'.htmlentities($company->CompanyName).'">'.htmlentities($company->CompanyName).'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <button type="submit" name="search" class="btn btn-primary">แสดงใบแจ้งหนี้</button>
                                    </div>
                                </div>
                            </form>
                            
                            <?php
                            if(isset($_POST['search'])) {
                                $fdate = $_POST['fromdate'];
                                $tdate = $_POST['todate'];
                                $company = $_POST['company'];
                                
                                $companySql = "SELECT DISTINCT tbluser.CompanyName, tbluser.Address, tbluser.Email, tbluser.MobileNumber 
                                              FROM tblrequests 
                                              LEFT JOIN tbluser ON tblrequests.Email = tbluser.Email 
                                              WHERE date(tblrequests.RequestDate) BETWEEN :fdate AND :tdate 
                                              AND tblrequests.Status='1'";
                                
                                if(!empty($company)) {
                                    $companySql .= " AND tbluser.CompanyName = :company";
                                }
                                
                                $companyQuery = $dbh->prepare($companySql);
                                $companyQuery->bindParam(':fdate', $fdate, PDO::PARAM_STR);
                                $companyQuery->bindParam(':tdate', $tdate, PDO::PARAM_STR);
                                
                                if(!empty($company)) {
                                    $companyQuery->bindParam(':company', $company, PDO::PARAM_STR);
                                }
                                
                                $companyQuery->execute();
                                $companyResults = $companyQuery->fetchAll(PDO::FETCH_OBJ);
                                
                                if($companyQuery->rowCount() > 0) {
                                    foreach($companyResults as $companyRow) {
                                        $currentCompany = $companyRow->CompanyName;
                            ?>
                            
                            <div class="invoice-container page-break" id="invoice-<?php echo preg_replace('/\s+/', '-', $currentCompany); ?>">
                                <div class="row invoice-header">
                                    <div class="col-md-12 text-center">
                                        <h2>ใบสรุปแจ้งหนี้</h2>
                                        <h4>ประจำวันที่ <?php echo date('d/m/Y', strtotime($fdate)); ?> ถึง <?php echo date('d/m/Y', strtotime($tdate)); ?></h4>
                                    </div>
                                </div>
                                
                                <div class="row company-details">
                                    <div class="col-md-6">
                                        <h4>ข้อมูลบริษัท:</h4>
                                        <p><strong>ชื่อบริษัท:</strong> <?php echo htmlentities($companyRow->CompanyName); ?></p>
                                        <p><strong>ที่อยู่:</strong> <?php echo htmlentities($companyRow->Address); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlentities($companyRow->Email); ?></p>
                                        <p><strong>เบอร์โทรศัพท์:</strong> <?php 
    $phone = htmlentities($companyRow->MobileNumber);
    
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></p>
                                    </div>
                                    <div class="col-md-6 text-right">
                                    <h4>เลขที่ใบแจ้งหนี้: INV-<?php echo date('Ymd', strtotime($fdate)).'-'.sprintf("%04d", $invoiceNumber); ?></h4>

                                        <p><strong>วันที่ออกใบแจ้งหนี้:</strong> <?php echo date('d/m/Y'); ?></p>
                                    </div>
                                </div>
                                <?php

$cancelSql = "SELECT tblrequests.* 
             FROM tblrequests 
             LEFT JOIN tbluser ON tblrequests.Email = tbluser.Email 
             WHERE date(tblrequests.ShiftingDate) BETWEEN :fdate AND :tdate 
             AND tblrequests.Status='3' 
             AND tblrequests.needs_compensation = 1
             AND tblrequests.PaymentStatus=0
             AND tbluser.CompanyName = :company
             ORDER BY tblrequests.ShiftingDate ASC";

$cancelQuery = $dbh->prepare($cancelSql);
$cancelQuery->bindParam(':fdate', $fdate, PDO::PARAM_STR);
$cancelQuery->bindParam(':tdate', $tdate, PDO::PARAM_STR);
$cancelQuery->bindParam(':company', $currentCompany, PDO::PARAM_STR);
$cancelQuery->execute();
$canceledBookings = $cancelQuery->fetchAll(PDO::FETCH_OBJ);
$totalCompensation = 0;


if($cancelQuery->rowCount() > 0) {
  
    foreach($canceledBookings as $canceledBooking) {
        $totalCompensation += $canceledBooking->cancel_fee;
    }
?>

<h4 class="text-center">รายการยกเลิกที่มีค่าชดเชย</h4>
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ลำดับ</th>
            <th>เลขที่คำขอ</th>
            <th>ชื่อ-นามสกุล</th>
            <th>วันที่ส่งคำขอ</th>
            <th>วันที่ยกเลิก</th>
            <th>ค่าชดเชย (บาท)</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $cancelCnt = 1;
        foreach($canceledBookings as $canceledBooking) {
        ?>
        <tr>
            <td><?php echo $cancelCnt; ?></td>
            <td><?php echo htmlentities($canceledBooking->requestNo); ?></td>
            <td><?php echo htmlentities($canceledBooking->Name); ?></td>
            <td><?php echo date('d/m/Y', strtotime($canceledBooking->RequestDate)); ?></td>
            <td><?php echo date('d/m/Y', strtotime($canceledBooking->cancel_date)); ?></td>
            <td class="text-right"><?php echo number_format($canceledBooking->cancel_fee, 2); ?></td>
        </tr>
        <?php
            $cancelCnt++;
        }
        ?>
    </tbody>
    <tfoot>
        <tr class="total-section">
            <td colspan="5" class="text-right">ยอดรวมค่าชดเชย:</td>
            <td class="text-right"><?php echo number_format($totalCompensation, 2); ?> บาท</td>
        </tr>
    </tfoot>
</table>
<?php
} 
?>
                                <div class="table-responsive">
                                <table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ลำดับ</th>
            <th>เลขที่คำขอ</th>
            <th>ชื่อ-นามสกุล</th>
            <th>วันที่ส่งคำขอ</th>
            <th>วันที่เข้ารับสินค้า</th>
            <th>ราคา (บาท)</th>
        </tr>
    </thead>
    <tbody>
        <?php
       $bookingSql = "SELECT tblrequests.* 
       FROM tblrequests 
       LEFT JOIN tbluser ON tblrequests.Email = tbluser.Email 
       WHERE date(tblrequests.ShiftingDate) BETWEEN :fdate AND :tdate 
       AND tblrequests.Status='1' 
       AND tblrequests.PaymentStatus=0
       AND tbluser.CompanyName = :company
       ORDER BY tblrequests.ShiftingDate ASC";
        
        $bookingQuery = $dbh->prepare($bookingSql);
        $bookingQuery->bindParam(':fdate', $fdate, PDO::PARAM_STR);
        $bookingQuery->bindParam(':tdate', $tdate, PDO::PARAM_STR);
        $bookingQuery->bindParam(':company', $currentCompany, PDO::PARAM_STR);
        $bookingQuery->execute();
        $bookings = $bookingQuery->fetchAll(PDO::FETCH_OBJ);
        
        $cnt = 1;
        $totalAmount = 0;
        
        if($bookingQuery->rowCount() > 0) {
            foreach($bookings as $booking) {
                $totalAmount += $booking->total_price;
        ?>
        <tr>
            <td><?php echo $cnt; ?></td>
            <td><?php echo htmlentities($booking->requestNo); ?></td>
            <td><?php echo htmlentities($booking->Name); ?></td>
            <td><?php echo date('d/m/Y', strtotime($booking->RequestDate)); ?></td>
            <td><?php echo date('d/m/Y', strtotime($booking->ShiftingDate)); ?></td>
            <td class="text-right"><?php echo number_format($booking->total_price, 2); ?></td>
        </tr>
        <?php
                $cnt++;
            }
        } else {
        ?>
        <tr>
            <td colspan="6" class="text-center">ไม่พบข้อมูลการจอง</td>
        </tr>
        <?php
        }
        ?>
    </tbody>
    <tfoot>
    <tr class="total-section">
        <td colspan="5" class="text-right">ยอดรวมค่าขนส่ง:</td>
        <td class="text-right"><?php echo number_format($totalAmount, 2); ?> บาท</td>
    </tr>
    <?php if($cancelQuery->rowCount() > 0): ?>
    <tr>
        <td colspan="5" class="text-right">ยอดรวมค่าชดเชย:</td>
        <td class="text-right"><?php echo number_format($totalCompensation, 2); ?> บาท</td>
    </tr>
    <?php endif; ?>
    <tr>
        <td colspan="5" class="text-right">ยอดรวมก่อนภาษี:</td>
        <td class="text-right"><?php echo number_format($totalAmount + $totalCompensation, 2); ?> บาท</td>
    </tr>
    <tr>
        <td colspan="5" class="text-right">ภาษีมูลค่าเพิ่ม (7%):</td>
        <td class="text-right"><?php echo number_format(($totalAmount + $totalCompensation) * 0.07, 2); ?> บาท</td>
    </tr>
    <tr class="total-section">
        <td colspan="5" class="text-right">ยอดรวมสุทธิ:</td>
        <td class="text-right"><?php echo number_format(($totalAmount + $totalCompensation) * 1.07, 2); ?> บาท</td>
    </tr>
</tfoot>
</table>
                                </div>
                                
                                <div class="row">
    <div class="col-md-8">
        <h4>เงื่อนไขการชำระเงิน:</h4>
        <p>1. กรุณาชำระเงินภายใน 30 วันนับจากวันที่ออกใบแจ้งหนี้</p>
        <p>2. โอนเงินเข้าบัญชี: ธนาคารออมสิน สาขาคลองหลวง เลขที่บัญชี 123-4-56789-0</p>
        <p style="padding-left: 20px;">ชื่อบัญชี บจก. ลำลูกกาพลาสติกและขนส่ง จำกัด</p>
        <p>3. หากมีข้อสงสัยเกี่ยวกับใบแจ้งหนี้ กรุณาติดต่อ ฝ่ายบัญชี โทร. 02-345-6789</p>
    </div>
</div>
                                <div class="row no-print" style="margin-top: 20px;">
                                    <div class="col-md-12 text-center">
                                        <button class="btn btn-primary print-invoice" data-company="<?php echo preg_replace('/\s+/', '-', $currentCompany); ?>">
                                            <i class="fa fa-print"></i> พิมพ์ใบแจ้งหนี้
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <?php
                                    }
                                } else {
                            ?>
                            <div class="alert alert-info">
                                ไม่พบข้อมูลการจองในช่วงเวลาที่กำหนด
                            </div>
                            <?php
                                }
                            }
                            ?>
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
        $('.print-invoice').click(function() {
    var companyId = $(this).data('company');
    var invoiceContent = $('#invoice-' + companyId).clone();
   
    invoiceContent.find('.no-print').remove();
    invoiceContent.find('*:contains("localhost/mpms/admin/booking-bwdates-reports-details.php")').remove();
    
    var originalContent = $('body').html();
    $('body').html(invoiceContent);
    
    var originalTitle = document.title;
    document.title = ".";
    
    window.print();
    
    $('body').html(originalContent);
    document.title = originalTitle;
    
    location.reload();
});
        $(document).ready(function() {
            
            $('.print-invoice').click(function() {
                var companyId = $(this).data('company');
                var invoiceContent = $('#invoice-' + companyId).clone();
                invoiceContent.find('.no-print').remove();
                
                var originalContent = $('body').html();
                $('body').html(invoiceContent);
                window.print();
                $('body').html(originalContent);
                
                location.reload();
            });
        });
    </script>
</body>

</html>
<?php }  ?>