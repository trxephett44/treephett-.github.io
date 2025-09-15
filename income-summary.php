<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
} else {
  
$currentMonth = date('m');
$currentYear = date('Y');


if(isset($_POST['filter'])) {
  $selectedMonth = $_POST['month'];
  $selectedYear = $_POST['year'];
} else {
  $selectedMonth = $currentMonth;
  $selectedYear = $currentYear;
}

$startDate = "$selectedYear-$selectedMonth-01";
$endDate = date('Y-m-t', strtotime($startDate));


$sql = "SELECT (SELECT SUM(tr1.total_price) 
                FROM tblrequests tr1 
                WHERE tr1.Status = '1' 
                AND tr1.PaymentStatus = '1'
                AND DATE(tr1.UpdationDate) BETWEEN :startDate AND :endDate) +
              (SELECT COALESCE(SUM(tr2.cancel_fee), 0) 
                FROM tblrequests tr2 
                WHERE tr2.Status = '3' 
                AND tr2.PaymentStatus = '1'
                AND tr2.needs_compensation = '1'
                AND DATE(tr2.cancel_date) BETWEEN :startDate AND :endDate) as TotalIncome";
$query = $dbh->prepare($sql);
$query->bindParam(':startDate', $startDate, PDO::PARAM_STR);
$query->bindParam(':endDate', $endDate, PDO::PARAM_STR);
$query->execute();
$totalIncome = $query->fetch(PDO::FETCH_OBJ);


$sqlByTruck = "SELECT s.name as TruckType, COUNT(tr.ID) as BookingCount, 
               SUM(tr.total_price) as Income,
               SUM(tr.transport_price) as TransportIncome,
               SUM(tr.additional_price) as AdditionalIncome
              FROM tblrequests tr 
              JOIN tblservices s ON tr.BreifItems = s.ID
              WHERE tr.Status = '1' 
              AND tr.PaymentStatus = '1'
              AND DATE(tr.UpdationDate) BETWEEN :startDate AND :endDate
              GROUP BY s.name
              ORDER BY Income DESC";
$queryTruck = $dbh->prepare($sqlByTruck);
$queryTruck->bindParam(':startDate', $startDate, PDO::PARAM_STR);
$queryTruck->bindParam(':endDate', $endDate, PDO::PARAM_STR);
$queryTruck->execute();
$truckResults = $queryTruck->fetchAll(PDO::FETCH_OBJ);


$sqlDetails = "SELECT tr.requestNo, tr.Name, tr.truck_quantity,
               tr.transport_price, tr.additional_price, tr.total_price, 
               s.name as TruckType, tr.UpdationDate, tr.ShiftingDate,
               u.CompanyName as company
               FROM tblrequests tr 
               JOIN tblservices s ON tr.BreifItems = s.ID
               LEFT JOIN tbluser u ON tr.Email = u.Email
               WHERE tr.Status = '1' 
               AND tr.PaymentStatus = '1'
               AND DATE(tr.UpdationDate) BETWEEN :startDate AND :endDate
               ORDER BY tr.UpdationDate DESC";
$queryDetails = $dbh->prepare($sqlDetails);
$queryDetails->bindParam(':startDate', $startDate, PDO::PARAM_STR);
$queryDetails->bindParam(':endDate', $endDate, PDO::PARAM_STR);
$queryDetails->execute();
$detailResults = $queryDetails->fetchAll(PDO::FETCH_OBJ);


$sqlSummary = "SELECT COUNT(tr.ID) as TotalBookings, SUM(tr.truck_quantity) as TotalTrucks
               FROM tblrequests tr 
               WHERE tr.Status = '1' 
               AND tr.PaymentStatus = '1'
               AND DATE(tr.UpdationDate) BETWEEN :startDate AND :endDate";
$querySummary = $dbh->prepare($sqlSummary);
$querySummary->bindParam(':startDate', $startDate, PDO::PARAM_STR);
$querySummary->bindParam(':endDate', $endDate, PDO::PARAM_STR);
$querySummary->execute();

$sqlCompensation = "SELECT SUM(tr.cancel_fee) as TotalCompensation 
                    FROM tblrequests tr 
                    WHERE tr.Status = '3' 
                    AND tr.PaymentStatus = '1'
                    AND tr.needs_compensation = '1'
                    AND DATE(tr.cancel_date) BETWEEN :startDate AND :endDate";
$queryCompensation = $dbh->prepare($sqlCompensation);
$queryCompensation->bindParam(':startDate', $startDate, PDO::PARAM_STR);
$queryCompensation->bindParam(':endDate', $endDate, PDO::PARAM_STR);
$queryCompensation->execute();
$totalCompensation = $queryCompensation->fetch(PDO::FETCH_OBJ);


$sqlCompDetails = "SELECT tr.requestNo, tr.Name, tr.cancel_fee, tr.company,
                  tr.cancel_date, tr.ShiftingDate
                  FROM tblrequests tr 
                  WHERE tr.Status = '3' 
                  AND tr.PaymentStatus = '1'
                  AND tr.needs_compensation = '1'
                  AND DATE(tr.cancel_date) BETWEEN :startDate AND :endDate
                  ORDER BY tr.cancel_date DESC";
$queryCompDetails = $dbh->prepare($sqlCompDetails);
$queryCompDetails->bindParam(':startDate', $startDate, PDO::PARAM_STR);
$queryCompDetails->bindParam(':endDate', $endDate, PDO::PARAM_STR);
$queryCompDetails->execute();
$compDetailResults = $queryCompDetails->fetchAll(PDO::FETCH_OBJ);


$sqlCompSummary = "SELECT COUNT(tr.ID) as TotalCompItems
                  FROM tblrequests tr 
                  WHERE tr.Status = '3' 
                  AND tr.PaymentStatus = '1'
                  AND tr.needs_compensation = '1'
                  AND DATE(tr.cancel_date) BETWEEN :startDate AND :endDate";
$queryCompSummary = $dbh->prepare($sqlCompSummary);
$queryCompSummary->bindParam(':startDate', $startDate, PDO::PARAM_STR);
$queryCompSummary->bindParam(':endDate', $endDate, PDO::PARAM_STR);
$queryCompSummary->execute();
$compSummaryInfo = $queryCompSummary->fetch(PDO::FETCH_OBJ);
$summaryInfo = $querySummary->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html>
<head>
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | สรุปรายได้การจ่ายเงิน</title>
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />
    <link href="assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <style>
      .summary-card {
        background-color: #f9f9f9;
        border-radius: 5px;
        padding: 20px;
        margin-bottom: 20px;
        border-left: 4px solid #5cb85c;
      }
      .income-amount {
        font-size: 24px;
        font-weight: bold;
        color: #5cb85c;
      }
      .summary-info {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
      }
      .summary-info span {
        font-size: 16px;
        color: #666;
      }
      .truck-type-card {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 15px;
        padding: 15px;
        transition: all 0.3s ease;
      }
      .truck-type-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      }
      .truck-type-card h4 {
        margin-top: 0;
        color: #333;
      }
      .truck-type-card .income {
        font-size: 18px;
        font-weight: bold;
        color: #5cb85c;
      }
      .filter-container {
        background-color: #f5f5f5;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
      }
      .income-breakdown {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
      }
      .income-type {
        font-size: 14px;
        color: #666;
      }
      .page-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      .paid-badge {
        background-color: #5cb85c;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        font-weight: bold;
        font-size: 14px;
        margin-left: 10px;
      }
      .no-data {
        padding: 20px;
        text-align: center;
        color: #666;
      }
    </style>
</head>

<body>
    <div id="wrapper">
        <?php include_once('includes/header.php');?>
        <?php include_once('includes/sidebar.php');?>
        <br>
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title">
                        <h1>สรุปรายได้การขนส่ง <span class="paid-badge">เฉพาะรายการที่จ่ายเงินแล้ว</span></h1>
                    </div>
                </div>
            </div>
            
           
            <div class="row">
                <div class="col-lg-12">
                   <!-- ส่วนเลือกเดือนและปี (แก้ไขโค้ด) -->
<div class="filter-container">
    <form method="post" class="form-inline">
        <div class="form-group">
            <label for="month">เดือน:</label>
            <select name="month" id="month" class="form-control">
                <?php
                $thaiMonths = array(
                    '01' => 'มกราคม',
                    '02' => 'กุมภาพันธ์',
                    '03' => 'มีนาคม',
                    '04' => 'เมษายน',
                    '05' => 'พฤษภาคม',
                    '06' => 'มิถุนายน',
                    '07' => 'กรกฎาคม',
                    '08' => 'สิงหาคม',
                    '09' => 'กันยายน',
                    '10' => 'ตุลาคม',
                    '11' => 'พฤศจิกายน',
                    '12' => 'ธันวาคม'
                );
                
                foreach($thaiMonths as $value => $name) {
                    $selected = ($selectedMonth == $value) ? 'selected' : '';
                    echo "<option value='$value' $selected>$name</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group" style="margin-left: 10px;">
            <label for="year">ปี:</label>
            <select name="year" id="year" class="form-control">
                <?php
                $endYear = 2025;
                $startYear = 2023;
                for($y=$endYear; $y>=$startYear; $y--) {
                    $selected = ($selectedYear == $y) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" name="filter" class="btn btn-primary" style="margin-left: 10px;">กรอง</button>
    </form>
</div>
                </div>
            </div>
            
            
            <div class="row">
                <div class="col-lg-12">
                <div class="summary-card">
    <h3>รายได้รวมประจำเดือน <?php echo $thaiMonths[$month] . ' ' . $year; ?></h3>
    <div class="income-amount"><?php echo number_format($totalIncome->TotalIncome, 2); ?> บาท</div>
    <?php if($summaryInfo->TotalBookings > 0 || $compSummaryInfo->TotalCompItems > 0): ?>
    <div class="summary-info">
        <span>จำนวนรายการที่ชำระเงินแล้ว: <strong><?php echo $summaryInfo->TotalBookings; ?> รายการ</strong></span>
        <span>จำนวนรถทั้งหมด: <strong><?php echo $summaryInfo->TotalTrucks; ?> คัน</strong></span>
    </div>
    <div class="income-breakdown" style="margin-top: 10px;">
        <span class="income-type">รายได้จากค่าขนส่ง: <strong><?php echo number_format($totalIncome->TotalIncome - $totalCompensation->TotalCompensation, 2); ?> บาท</strong></span>
        <span class="income-type">รายได้จากค่าชดเชยการยกเลิก: <strong><?php echo number_format($totalCompensation->TotalCompensation, 2); ?> บาท</strong></span>
    </div>
    <?php endif; ?>
</div>
                </div>
            </div>
            
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            รายได้แยกตามประเภทรถ (เฉพาะรายการที่จ่ายเงินแล้ว)
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <?php
                                if($queryTruck->rowCount() > 0) {
                                    foreach($truckResults as $truck) {
                                ?>
                                <div class="col-md-4">
                                    <div class="truck-type-card">
                                        <h4><?php echo htmlentities($truck->TruckType); ?></h4>
                                        <p>จำนวนการจอง: <strong><?php echo htmlentities($truck->BookingCount); ?></strong></p>
                                        <p class="income"><?php echo number_format($truck->Income, 2); ?> บาท</p>
                                        <div class="income-breakdown">
                                            <span class="income-type">ค่าขนส่ง: <?php echo number_format($truck->TransportIncome, 2); ?> บาท</span>
                                            <span class="income-type">ค่าใช้จ่ายเพิ่มเติม: <?php echo number_format($truck->AdditionalIncome, 2); ?> บาท</span>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                    }
                                } else {
                                    echo "<div class='col-md-12'><div class='no-data'>ไม่พบข้อมูลรายได้ที่ชำระเงินแล้วในช่วงเวลาที่เลือก</div></div>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ส่วนแสดงผลค่าชดเชยการยกเลิก -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                รายได้จากค่าชดเชยการยกเลิก (เฉพาะรายการที่จ่ายเงินแล้ว)
            </div>
            <div class="panel-body">
                <div class="summary-card" style="border-left: 4px solid #d9534f;">
                    <h3>รายได้จากค่าชดเชยการยกเลิกประจำเดือน <?php 
                        echo $thaiMonths[$month] . ' ' . $year;
                    ?></h3>
                    <div class="income-amount" style="color: #d9534f;"><?php echo number_format($totalCompensation->TotalCompensation, 2); ?> บาท</div>
                    <?php if($compSummaryInfo->TotalCompItems > 0): ?>
                    <div class="summary-info">
                        <span>จำนวนรายการค่าชดเชยที่ชำระเงินแล้ว: <strong><?php echo $compSummaryInfo->TotalCompItems; ?> รายการ</strong></span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-compensation">
                        <thead>
                            <tr>
                                <th>ลำดับ</th>
                                <th>เลขที่คำขอ</th>
                                <th>บริษัท</th>
                                <th>ชื่อผู้จอง</th>
                                <th>วันที่ขนส่ง (ตามแผน)</th>
                                <th>วันที่ยกเลิก</th>
                                <th>ค่าชดเชยการยกเลิก</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cnt=1;
                            if($queryCompDetails->rowCount() > 0) {
                                foreach($compDetailResults as $detail) {
                            ?>
                            <tr>
                                <td><?php echo htmlentities($cnt);?></td>
                                <td><?php echo htmlentities($detail->requestNo);?></td>
                                <td><?php echo htmlentities($detail->company);?></td>
                                <td><?php echo htmlentities($detail->Name);?></td>
                                <td><?php echo htmlentities($detail->ShiftingDate);?></td>
                                <td><?php echo htmlentities($detail->cancel_date);?></td>
                                <td><?php echo number_format($detail->cancel_fee, 2);?> บาท</td>
                            </tr>
                            <?php
                                $cnt++;
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>ไม่พบข้อมูลค่าชดเชยในช่วงเวลาที่เลือก</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
            
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            รายละเอียดการชำระเงิน (เฉพาะรายการที่จ่ายเงินแล้ว)
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-income">
                                    <thead>
                                        <tr>
                                            <th>ลำดับ</th>
                                            <th>เลขที่คำขอ</th>
                                            <th>บริษัท</th>
                                            <th>ชื่อผู้จอง</th>
                                            <th>ประเภทรถ</th>
                                            <th>จำนวนรถ</th>
                                            <th>วันที่ขนส่ง</th>
                                            <th>วันที่จ่าย</th>
                                            <th>ค่าขนส่ง</th>
                                            <th>ค่าใช้จ่ายเพิ่มเติม</th>
                                            <th>รวม</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $cnt=1;
                                        if($queryDetails->rowCount() > 0) {
                                            foreach($detailResults as $detail) {
                                        ?>
                                        <tr>
                                            <td><?php echo htmlentities($cnt);?></td>
                                            <td><?php echo htmlentities($detail->requestNo);?></td>
                                            <td><?php echo htmlentities($detail->company);?></td>
                                            <td><?php echo htmlentities($detail->Name);?></td>
                                            <td><?php echo htmlentities($detail->TruckType);?></td>
                                            <td><?php echo htmlentities($detail->truck_quantity);?> คัน</td>
                                            <td><?php echo htmlentities($detail->ShiftingDate);?></td>
                                            <td><?php echo htmlentities($detail->UpdationDate);?></td>
                                            <td><?php echo number_format($detail->transport_price, 2);?> บาท</td>
                                            <td><?php echo number_format($detail->additional_price, 2);?> บาท</td>
                                            <td><?php echo number_format($detail->total_price, 2);?> บาท</td>
                                        </tr>
                                        <?php
                                            $cnt++;
                                            }
                                        } else {
                                            echo "<tr><td colspan='11' class='text-center'>ไม่พบข้อมูลการชำระเงินในช่วงเวลาที่เลือก</td></tr>";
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
        $('#dataTables-compensation').dataTable({
    "language": {
        "paginate": {
            "previous": "ก่อนหน้า",
            "next": "ถัดไป"
        },
        "search": "ค้นหา:",
        "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",
        "lengthMenu": "แสดง _MENU_ รายการต่อหน้า",
        "emptyTable": "ไม่พบข้อมูลค่าชดเชยในช่วงเวลาที่เลือก"
    }
});
    $(document).ready(function () {
        $('#dataTables-income').dataTable({
            "language": {
                "paginate": {
                    "previous": "ก่อนหน้า",
                    "next": "ถัดไป"
                },
                "search": "ค้นหา:",
                "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",
                "lengthMenu": "แสดง _MENU_ รายการต่อหน้า",
                "emptyTable": "ไม่พบข้อมูลการชำระเงินในช่วงเวลาที่เลือก"
            }
        });
    });
    </script>
</body>
</html>
<?php } ?>