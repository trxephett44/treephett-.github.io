<?php

$conn = mysqli_connect("localhost", "root", "", "mpmsdb");


mysqli_set_charset($conn, "utf8");


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$viewid = isset($_GET['viewid']) ? $_GET['viewid'] : '';


if (empty($viewid)) {
    die("กรุณาระบุหมายเลขคำขอ");
}


$sql = "SELECT r.*, r.truck_quantity, r.transport_price, r.additional_price, r.total_price, u.Name, u.MobileNumber, u.Email, u.CompanyName 
        FROM tblrequests r 
        LEFT JOIN tbluser u ON r.UserId = u.ID 
        WHERE r.ID = '$viewid'";
$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) == 0) {
    die("ไม่พบข้อมูลคำขอหมายเลข: " . $viewid);
}


$row = mysqli_fetch_assoc($result);

$status = "รอการอนุมัติ";
if ($row['Status'] == '1') {
    $status = "อนุมัติแล้ว";
} else if ($row['Status'] == '2') {
    $status = "ไม่อนุมัติ";
}


$pageSql = "SELECT * FROM tblpage WHERE PageType='contactus'";
$pageResult = mysqli_query($conn, $pageSql);
$pageRow = mysqli_fetch_assoc($pageResult);

$serviceID = trim($row['BreifItems']);
$serviceSql = "SELECT name FROM tblservices WHERE ID = '$serviceID'";
$serviceResult = mysqli_query($conn, $serviceSql);
if (mysqli_num_rows($serviceResult) > 0) {
    $serviceRow = mysqli_fetch_assoc($serviceResult);
    $truckType = $serviceRow['name'];
} else {
    $truckType = $row['BreifItems'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>ใบแจ้งหนี้ #<?php echo htmlspecialchars($row['requestNo']); ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    @page {
      size: A4;
      margin: 0;
    }

    @media print {
      html, body {
        width: 210mm;
        height: 297mm;
        margin: 0;
        padding: 0;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .no-print {
        display: none !important;
      }
      .invoice-container {
        border: none !important;
        box-shadow: none !important;
      }
    }

    body {
      font-family: 'Sarabun', sans-serif;
      margin: 0;
      padding: 0;
      color: #333;
      font-size: 12px;
      line-height: 1.3;
      background-color: #f9f9f9;
    }
    
    .invoice-container {
      width: 210mm;
      height: 297mm;
      margin: 0 auto;
      background-color: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      box-sizing: border-box;
      position: relative;
      overflow: hidden;
    }
    
    .invoice-header {
      background-color: #002855;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .company-logo {
      font-size: 22px;
      font-weight: bold;
    }
    
    .company-subtitle {
      font-size: 14px;
      margin-top: 5px;
      font-weight: 500;
    }
    
    .invoice-title {
      text-align: right;
      font-size: 24px;
      margin: 0;
    }
    
    .invoice-info {
      display: flex;
      justify-content: space-between;
      padding: 15px 20px;
      border-bottom: 1px solid #eee;
    }
    
    .invoice-info-left, .invoice-info-right {
      width: 48%;
    }
    
    .invoice-number {
      font-size: 16px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #002855;
    }
    
    .client-info, .company-details {
      background-color: #f8f8f8;
      padding: 10px;
      border-radius: 5px;
      margin-top: 10px;
    }
    
    .client-info h3, .company-details h3 {
      margin-top: 0;
      margin-bottom: 8px;
      font-size: 14px;
      color: #002855;
      border-bottom: 1px solid #ddd;
      padding-bottom: 5px;
    }
    
    .invoice-body {
      padding: 15px 20px;
    }
    
    .section-title {
      font-size: 16px;
      color: #002855;
      margin-bottom: 10px;
      padding-bottom: 5px;
      border-bottom: 2px solid #002855;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    
    th, td {
      padding: 8px 10px;
      border: 1px solid #ddd;
      text-align: left;
    }
    
    th {
      background-color: #f2f2f2;
      font-weight: 500;
    }
    
    .total-section {
      margin-top: 20px;
      text-align: right;
    }
    
    .total-row {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 5px;
    }
    
    .total-label {
      width: 150px;
      text-align: right;
      padding-right: 20px;
      font-weight: 500;
    }
    
    .total-value {
      width: 120px;
      text-align: right;
    }
    
    .grand-total {
      font-size: 16px;
      font-weight: bold;
      color: #002855;
      padding-top: 5px;
      margin-top: 5px;
      border-top: 2px solid #002855;
    }
    
    .signature-section {
      display: flex;
      justify-content: space-between;
      margin-top: 40px;
      padding: 0 20px;
    }
    
    .signature-box {
      width: 45%;
      text-align: center;
    }
    
    .signature-line {
      border-top: 1px solid #333;
      margin: 50px auto 0;
      width: 80%;
    }
    
    .signature-name {
      margin-top: 10px;
      font-weight: 500;
    }
    
    .invoice-footer {
      position: absolute;
      bottom: 0;
      width: 100%;
      padding: 15px 20px;
      background-color: #f8f8f8;
      border-top: 1px solid #ddd;
      text-align: center;
      box-sizing: border-box;
      font-size: 11px;
      color: #666;
    }
    
    .print-button {
      display: block;
      margin: 20px auto;
      padding: 10px 30px;
      background-color: #002855;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    
    .print-button:hover {
      background-color: #001c3d;
    }
    
    .status-badge {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 500;
      color: white;
    }
    
    .status-pending {
      background-color: #f39c12;
    }
    
    .status-approved {
      background-color: #27ae60;
    }
    
    .status-rejected {
      background-color: #e74c3c;
    }
    
    .shipping-details {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    
    .shipping-box {
      width: 48%;
      padding: 10px;
      background-color: #f8f8f8;
      border-radius: 5px;
    }
    
    .shipping-title {
      font-weight: 500;
      margin-bottom: 5px;
      color: #002855;
    }
  </style>
</head>
<body>
  <div class="invoice-container">
    <div class="invoice-header">
      <div>
        <div class="company-logo">บริษัท ลำลูกกาพลาสติกและขนส่ง จำกัด</div>
        <div class="company-subtitle">LAM LUK KA PLASTIC AND TRANSPORT CO., LTD.</div>
      </div>
      <h1 class="invoice-title">ใบแจ้งหนี้</h1>
    </div>
    
    <div class="invoice-info">
      <div class="invoice-info-left">
        <div class="invoice-number">
          เลขที่: INV-<?php echo htmlspecialchars($row['requestNo']); ?>
        </div>
        <div>วันที่ออกเอกสาร: <?php echo date('d/m/Y'); ?></div>
        <div>วันที่รับสินค้า: <?php echo htmlspecialchars($row['ShiftingDate']); ?></div>
        <div>สถานะ: 
          <span class="status-badge <?php 
            if ($row['Status'] == '1') echo 'status-approved';
            else if ($row['Status'] == '2') echo 'status-rejected';
            else echo 'status-pending';
          ?>">
            <?php echo htmlspecialchars($status); ?>
          </span>
        </div>
        
        <div class="client-info">
          <h3>ข้อมูลลูกค้า</h3>
          <div><strong>ชื่อ:</strong> <?php echo htmlspecialchars($row['Name']); ?></div>
          <div><strong>บริษัท:</strong> <?php echo htmlspecialchars($row['CompanyName']); ?></div>
          <div><strong>เบอร์โทร:</strong> <?php echo htmlspecialchars($row['MobileNumber']); ?></div>
          <div><strong>อีเมล:</strong> <?php echo htmlspecialchars($row['Email']); ?></div>
        </div>
      </div>
      
      <div class="invoice-info-right">
        <div class="company-details">
          <h3>ข้อมูลบริษัท</h3>
          <div><?php echo htmlspecialchars($pageRow['PageDescription']); ?></div>
          <div><strong>โทร:</strong> <?php echo htmlspecialchars($pageRow['MobileNumber']); ?></div>
          <div><strong>อีเมล:</strong> <?php echo htmlspecialchars($pageRow['Email']); ?></div>
          <div><strong>เลขประจำตัวผู้เสียภาษี:</strong> X-XXXX-XXXXX-XX</div>
        </div>
      </div>
    </div>
    
    <div class="invoice-body">
      <div class="shipping-details">
        <div class="shipping-box">
          <div class="shipping-title">จุดรับสินค้า</div>
          <div><?php echo htmlspecialchars($row['Location']); ?></div>
        </div>
        
        <div class="shipping-box">
          <div class="shipping-title">จุดส่งสินค้า</div>
          <div><?php echo htmlspecialchars($row['ShiftingLoc']); ?></div>
        </div>
      </div>
      
      <div class="section-title">รายละเอียดการขนส่ง</div>
<table>
  <tr>
    <th style="width: 5%;">ลำดับ</th>
    <th style="width: 50%;">รายการ</th>
    <th style="width: 15%;">จำนวน</th>
    <th style="width: 15%;">ราคาต่อ/คัน</th>
    <th style="width: 15%;">จำนวนเงิน</th>
  </tr>
  <tr>
    <td style="text-align: center;">1</td>
    <td>บริการขนส่งสินค้า (<?php echo htmlspecialchars($truckType); ?>)</td>
    <td style="text-align: center;"><?php echo htmlspecialchars($row['truck_quantity']); ?> คัน</td>
    <td style="text-align: right;"><?php echo number_format($row['transport_price'] / $row['truck_quantity'], 2); ?> บาท</td>
    <td style="text-align: right;"><?php echo number_format($row['transport_price'], 2); ?> บาท</td>
  </tr>
  <?php if ($row['additional_price'] > 0) : ?>
  <tr>
    <td style="text-align: center;">2</td>
    <td>ค่าบริการเพิ่มเติม</td>
    <td style="text-align: center;"></td>
    <td style="text-align: right;"></td>
    <td style="text-align: right;"><?php echo number_format($row['additional_price'], 2); ?> บาท</td>
  </tr>
  <?php endif; ?>
</table>
      
      <div class="section-title">รายละเอียดสินค้า</div>
      <table>
        <tr>
          <th>รายละเอียด</th>
          <th>ข้อมูล</th>
        </tr>
        <tr>
          <td style="width: 30%;">รายละเอียดสินค้า</td>
          <td><?php echo htmlspecialchars($row['Items']); ?></td>
        </tr>
        <tr>
          <td>หมายเหตุ</td>
          <td><?php echo htmlspecialchars($row['notes']); ?></td>
        </tr>
        
      </table>
      
      <div class="total-section">
        <div class="total-row">
          <div class="total-label">รวมค่าขนส่ง:</div>
          <div class="total-value"><?php echo number_format($row['transport_price'], 2); ?> บาท</div>
        </div>
        <div class="total-row">
          <div class="total-label">ค่าบริการเพิ่มเติม:</div>
          <div class="total-value"><?php echo number_format($row['additional_price'], 2); ?> บาท</div>
        </div>
        <div class="total-row">
          <div class="total-label">ราคารวมทั้งสิ้น:</div>
          <div class="total-value grand-total"><?php echo number_format($row['total_price'], 2); ?> บาท</div>
        </div>
      </div>
      
      <div class="signature-section">
        <div class="signature-box">
          <div class="signature-line"></div>
          <div class="signature-name">ผู้ออกเอกสาร</div>
          <div>วันที่ _____________________</div>
        </div>
        <div class="signature-box">
          <div class="signature-line"></div>
          <div class="signature-name">ผู้รับสินค้า</div>
          <div>วันที่ _____________________</div>
        </div>
      </div>
    </div>
    
    <div class="invoice-footer">
      <p>ขอบคุณที่ใช้บริการ บริษัท ลำลูกกาพลาสติกและขนส่ง จำกัด</p>
      <p>เอกสารฉบับนี้ออกโดยระบบคอมพิวเตอร์ สามารถใช้เป็นหลักฐานในการลดหย่อนภาษีได้</p>
    </div>
  </div>
  
  <div class="no-print">
    <button onclick="printInvoice()" class="print-button">พิมพ์ใบแจ้งหนี้</button>
  </div>
  
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      if (window.location.search.indexOf('autoprint=true') !== -1) {
        setTimeout(printInvoice, 500);
      }
    });
    
    function printInvoice() {
      document.title = "ใบแจ้งหนี้ #<?php echo htmlspecialchars($row['requestNo']); ?>";
      window.print();
      return false;
    }
  </script>
</body>
</html>
<?php
mysqli_close($conn);
?>