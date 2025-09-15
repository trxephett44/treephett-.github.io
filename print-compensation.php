<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html>
<head>
    <title>.</title>
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 14px;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .invoice-header h1 {
            margin: 0;
            color: #d9534f;
        }
        .invoice-details {
            margin-bottom: 20px;
        }
        .invoice-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .invoice-details th, .invoice-details td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .invoice-details th {
            width: 30%;
        }
        .invoice-items {
            margin-bottom: 20px;
        }
        .invoice-items table {
            width: 100%;
            border-collapse: collapse;
        }
        .invoice-items th, .invoice-items td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .invoice-items th {
            background-color: #f5f5f5;
        }
        .invoice-total {
            text-align: right;
            margin-top: 20px;
            font-weight: bold;
            font-size: 16px;
        }
        .red {
            color: #d9534f;
        }
        .signature-area {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
        }
        .signature-box {
            width: 45%;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            margin-bottom: 10px;
        }
        .no-print {
            margin-top: 20px;
            text-align: center;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <?php
    $vid = $_GET['viewid'];
    $sql = "SELECT r.*, s.name as service_name, u.CompanyName, u.Address
            FROM tblrequests r
            LEFT JOIN tblservices s ON r.BreifItems = s.ID
            LEFT JOIN tbluser u ON r.Email = u.Email  
            WHERE r.ID=:viewid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':viewid', $vid, PDO::PARAM_INT);
    $query->execute();
    $row = $query->fetch(PDO::FETCH_OBJ);
    
    if($query->rowCount() > 0 && $row->Status == '3' && $row->needs_compensation) {
    ?>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1>ใบแจ้งหนี้ค่าชดเชย</h1>
            <p>เนื่องจากการยกเลิกการจองกะทันหัน</p>
        </div>
        
        <div class="invoice-details">
            <table>
                <tr>
                    <th>เลขที่คำขอ:</th>
                    <td><?php echo $row->requestNo; ?></td>
                </tr>
                <tr>
                    <th>วันที่ออกใบแจ้งหนี้:</th>
                    <td><?php echo date('d/m/Y'); ?></td>
                </tr>
                <tr>
                    <th>ชื่อบริษัท:</th>
                    <td><?php echo $row->CompanyName; ?></td>
                </tr>
                <tr>
                    <th>ที่อยู่:</th>
                    <td><?php echo $row->Address; ?></td>
                </tr>
                <tr>
                    <th>ชื่อผู้ติดต่อ:</th>
                    <td><?php echo $row->Name; ?></td>
                </tr>
                <tr>
                    <th>เบอร์โทรศัพท์:</th>
                    <td><?php echo $row->MobileNumber; ?></td>
                </tr>
                <tr>
                    <th>อีเมล:</th>
                    <td><?php echo $row->Email; ?></td>
                </tr>
            </table>
        </div>
        
        <div class="invoice-items">
            <table>
                <thead>
                    <tr>
                        <th>รายการ</th>
                        <th>รายละเอียด</th>
                        <th>จำนวนเงิน</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ค่าชดเชยการยกเลิก</td>
                        <td>การยกเลิกการจองรถ <?php echo $row->service_name; ?> จำนวน <?php echo $row->truck_quantity; ?> คัน <br>
                            วันที่จอง: <?php echo date('d/m/Y', strtotime($row->RequestDate)); ?> <br>
                            วันที่ยกเลิก: <?php echo date('d/m/Y', strtotime($row->cancel_date)); ?> <br>
                            วันที่นัดรับสินค้า: <?php echo date('d/m/Y', strtotime($row->ShiftingDate)); ?>
                        </td>
                        <td><?php echo number_format($row->cancel_fee, 2); ?> บาท</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="invoice-total">
            <p>ยอดรวมค่าชดเชยทั้งสิ้น: <span class="red"><?php echo number_format($row->cancel_fee, 2); ?> บาท</span></p>
        </div>
        
        <div class="signature-area">
            <div class="signature-box">
                <div class="signature-line"></div>
                <p>ลงชื่อ_______________________ผู้ออกใบแจ้งหนี้</p>
                <p>(______________________)</p>
                <p>วันที่_______________________</p>
            </div>
        </div>
    </div>
    
    <div class="no-print">
        <button onclick="window.print();" class="btn btn-primary">พิมพ์ใบแจ้งหนี้</button>
        <button onclick="window.close();" class="btn btn-default">ปิด</button>
    </div>
    
    <?php
    } else {
        echo '<div style="text-align: center; margin-top: 50px;">';
        echo '<h3>ไม่พบข้อมูลการยกเลิกที่ต้องชำระค่าชดเชย หรือคุณไม่มีสิทธิ์เข้าถึงหน้านี้</h3>';
        echo '<button onclick="window.close();" class="btn btn-default">ปิด</button>';
        echo '</div>';
    }
    ?>
    
    <script>
        // Auto print if parameter exists
        window.onload = function() {
            <?php if(isset($_GET['autoprint']) && $_GET['autoprint'] == 'true'): ?>
            window.print();
            <?php endif; ?>
        }
    </script>
</body>
</html>
<?php } ?>