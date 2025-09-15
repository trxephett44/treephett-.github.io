<?php

include('includes/dbconnection.php');

if(isset($_POST['update_booking'])) {
    $vid = $_GET['viewid'];
    $vehicle_type = $_POST['vehicle_type'];
    $shifting_date = $_POST['shifting_date'];
    $truck_quantity = $_POST['truck_quantity'];
    
   
    $date = $shifting_date;
    
   
    $sql = "SELECT SUM(truck_quantity) as booked_count 
            FROM tblrequests 
            WHERE ShiftingDate = :date AND BreifItems = :vehicle_type 
            AND Status != '2' AND ID != :current_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':date', $date, PDO::PARAM_STR);
    $query->bindParam(':vehicle_type', $vehicle_type, PDO::PARAM_STR);
    $query->bindParam(':current_id', $vid, PDO::PARAM_STR);
    $query->execute();
    $booked = $query->fetch(PDO::FETCH_OBJ);
    
    $total_count = getVehicleCountForDate($dbh, $vehicle_type, $date);
    
    if ($booked) {
        $booked_count = $booked->booked_count ?: 0;
        $available = $total_count - $booked_count;
    } else {
        $booked_count = 0;
        $available = $total_count;
    }
    
    
    if ($available >= $truck_quantity) {
       
        $sql = "UPDATE tblrequests SET 
                BreifItems=:vehicle_type, 
                ShiftingDate=:shifting_date, 
                truck_quantity=:truck_quantity,
                UpdationDate=:upd
                WHERE ID=:vid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':vehicle_type', $vehicle_type, PDO::PARAM_STR);
        $query->bindParam(':shifting_date', $shifting_date, PDO::PARAM_STR);
        $query->bindParam(':truck_quantity', $truck_quantity, PDO::PARAM_INT);
        $query->bindParam(':vid', $vid, PDO::PARAM_STR);
        $datetime = date('Y-m-d H:i:s');
        $query->bindParam(':upd', $datetime, PDO::PARAM_STR);
        $query->execute();
        
        echo "<script>alert('แก้ไขการจองสำเร็จ');</script>";
        echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "?viewid=$vid'</script>";
    } else {
       
        echo "<script>alert('ไม่สามารถแก้ไขการจองได้ เนื่องจากรถไม่เพียงพอ');</script>";
    }
}

function getVehicleCountForDate($dbh, $serviceId, $date) {
    
    $sql = "SELECT d.total_count 
            FROM tbldailyvehiclecount d
            JOIN tblvehiclecount v ON d.vehicle_id = v.id
            WHERE v.service_id = :service_id AND d.count_date = :date";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':service_id', $serviceId, PDO::PARAM_INT);
    $query->bindParam(':date', $date, PDO::PARAM_STR);
    $query->execute();
    
    if ($query->rowCount() > 0) {
       
        $result = $query->fetch(PDO::FETCH_OBJ);
        return $result->total_count;
    } else {
        
        $sql = "SELECT total_count FROM tblvehiclecount WHERE service_id = :service_id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':service_id', $serviceId, PDO::PARAM_INT);
        $query->execute();
        
        if ($query->rowCount() > 0) {
            $result = $query->fetch(PDO::FETCH_OBJ);
            return $result->total_count;
        }
    }
    
    
    return 0;
}


function getAllVehiclesAvailability($dbh, $date) {
    
    $sql = "SELECT r.BreifItems as service_id, SUM(r.truck_quantity) as booked_count 
            FROM tblrequests r 
            WHERE r.ShiftingDate = :date AND r.Status != '2' 
            GROUP BY r.BreifItems";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':date', $date, PDO::PARAM_STR);
    $query->execute();
    $booked = $query->fetchAll(PDO::FETCH_KEY_PAIR);
    
    
    $sql = "SELECT s.ID, s.name, v.total_count, v.id as vehicle_count_id 
            FROM tblservices s 
            LEFT JOIN tblvehiclecount v ON s.ID = v.service_id 
            WHERE s.Status = 1 AND s.delete_flag = 0";
    
    $query = $dbh->prepare($sql);
    $query->execute();
    $services = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $availability = [];
    foreach ($services as $service) {
        $service_id = $service['ID'];
        
        
        $total_count = getVehicleCountForDate($dbh, $service_id, $date);
        
        
        if (!$total_count && isset($service['total_count'])) {
            $total_count = $service['total_count'];
        }
        
        $booked_count = isset($booked[$service_id]) ? $booked[$service_id] : 0;
        $available = $total_count - $booked_count;
        
        $availability[$service_id] = [
            'id' => $service_id,
            'name' => $service['name'],
            'total' => $total_count,
            'booked' => $booked_count,
            'available' => $available,
            'vehicle_count_id' => $service['vehicle_count_id']
        ];
    }
    
    return $availability;
}


if(isset($_GET['action']) && $_GET['action'] == 'getAllVehiclesAvailability') {
    $date = $_GET['date'];
    $all_vehicles = getAllVehiclesAvailability($dbh, $date);
    header('Content-Type: application/json');
    echo json_encode($all_vehicles);
    exit;
}


if(isset($_POST['update'])) {
    $vid = $_GET['viewid'];
    $status = $_POST['rstatus'];
    $remark = $_POST['remark'];
    
    $transport_price = $_POST['transport_price'];
    $additional_price = $_POST['additional_price'];
    $total_price = $transport_price + $additional_price;
    
    $sql = "UPDATE tblrequests SET Status=:status, Remark=:remark, UpdationDate=:upd, 
    transport_price=:transport_price, additional_price=:additional_price, total_price=:total_price
    WHERE ID=:vid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':status', $status, PDO::PARAM_STR);
    $query->bindParam(':remark', $remark, PDO::PARAM_STR);
    $query->bindParam(':vid', $vid, PDO::PARAM_STR);
    $query->bindParam(':transport_price', $transport_price, PDO::PARAM_STR);
    $query->bindParam(':additional_price', $additional_price, PDO::PARAM_STR);
    $query->bindParam(':total_price', $total_price, PDO::PARAM_STR);
    $datetime = date('Y-m-d H:i:s');
    $query->bindParam(':upd', $datetime, PDO::PARAM_STR);
    $query->execute();
    
    echo "<script>alert('อัพเดตสถานะสำเร็จ');</script>";
    echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "?viewid=$vid'</script>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | ดูผู้ใช้</title>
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
                    <h1 class="page-header">รายละเอียดการจอง/คำขอ</h1>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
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
                                   $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt = 1;
                                    if($query->rowCount() > 0) {
                                        foreach($results as $row) {
                                    ?>
                                    
                                    <table border="1" class="table table-bordered">
                                        <tr align="center">
                                            <td colspan="4" style="font-size:24px;color:blue">
                                                #<?php echo ($row->requestNo);?> รายละเอียด
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope>หมายเลขคำขอ</th>
                                            <td colspan="3"><?php echo ($row->requestNo);?></td>
                                        </tr>
                                        <tr>
                                            <th scope>ชื่อ-นามสกุล</th>
                                            <td><?php echo ($row->Name);?></td>
                                            <th scope>เบอร์โทรศัพท์</th>
                                            <td><?php 
    $phone = htmlentities($row->MobileNumber);
    
    echo (!empty($phone) && $phone[0] != '0') ? '0'.$phone : $phone;
?></td>
                                        </tr>
                                        <tr>
                                            <th scope>Email</th>
                                            <td><?php echo ($row->Email);?></td>
                                            <tr>
                                            <tr>
    <th scope>ชื่อบริษัท</th>
    <td><?php echo htmlspecialchars($row->CompanyName ?? ''); ?></td>
    <th scope>ที่อยู่บริษัท</th>
    <td><?php echo htmlspecialchars($row->Address ?? ''); ?></td>
</tr>
                                            <th>จุดรับสินค้า</th>
                                            <td><?php echo ($row->Location);?></td>
                                        </tr>
                                        <tr>
                                            <th>จุดส่งสินค้า</th>
                                            <td><?php echo ($row->ShiftingLoc);?></td>
                                            <th>วันที่เข้ารับสินค้า</th>
                                            <td><?php echo ($row->ShiftingDate);?></td>
                                        </tr>
                                        <tr>
                                            <th>หมายเหตุ</th>
                                            <td><?php echo ($row->notes);?></td>
                                            <th>รายละเอียดสินค้า</th>
                                            <td><?php echo ($row->Items);?></td>
                                        </tr>
                                        
                                        <?php
                                       
$date = $row->ShiftingDate;
$vehicle_type = $row->BreifItems;

$current_request_quantity = isset($row->truck_quantity) && $row->truck_quantity > 0 ? $row->truck_quantity : 1;


$sql = "SELECT SUM(truck_quantity) as booked_count 
        FROM tblrequests 
        WHERE ShiftingDate = :date AND BreifItems = :vehicle_type 
        AND Status != '2' AND ID != :current_id";
$query = $dbh->prepare($sql);
$query->bindParam(':date', $date, PDO::PARAM_STR);
$query->bindParam(':vehicle_type', $vehicle_type, PDO::PARAM_STR);
$query->bindParam(':current_id', $vid, PDO::PARAM_STR);
$query->execute();
$booked = $query->fetch(PDO::FETCH_OBJ);

$total_count = getVehicleCountForDate($dbh, $vehicle_type, $date);

if ($booked) {
    $booked_count = $booked->booked_count ?: 0;
    $available_before_this = $total_count - $booked_count;
    $available_if_approved = $available_before_this - $current_request_quantity;
} else {
    $booked_count = 0;
    $available_before_this = $total_count;
    $available_if_approved = $available_before_this - $current_request_quantity;
}
                                        ?>

<tr>
    <th>ประเภทรถที่ต้องการ</th>
    <td>
        <?php echo !empty($row->service_name) ? $row->service_name : $row->BreifItems; ?>
        <?php if($row->Status == '' || $row->Status == '0'): ?>
        <div class="mt-2">
            <div class="alert <?php echo $available_before_this >= $current_request_quantity ? 'alert-success' : 'alert-danger'; ?>">
                <?php if($available_before_this >= $current_request_quantity): ?>
                    มีรถพร้อมให้บริการ: <?php echo $available_before_this; ?> คัน 
                    (จะเหลือ <?php echo $available_if_approved; ?> คัน หลังอนุมัติคำขอนี้)
                    จากทั้งหมด <?php echo $total_count; ?> คัน
                <?php else: ?>
                    รถไม่เพียงพอ! มีรถว่าง <?php echo $available_before_this; ?> คัน 
                    แต่ลูกค้าต้องการ <?php echo $current_request_quantity; ?> คัน
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </td>
    <tr>
    <th>จำนวนรถที่ต้องการ</th>
    <td><?php echo $current_request_quantity; ?> คัน</td>
</tr>
    <th>คำขอวันที่</th>
    <td colspan="3"><?php echo $row->RequestDate; ?></td>
</tr>

                                        
                                        <?php if($row->Remark == ""): ?>
                                        <form name="update_form" method="post">
                                            <tr>
                                                <th>สถานะ</th>
                                                <td colspan="3">
                                                    <select class="form-control" name="rstatus" required>
                                                        <option value="">เลือก</option>
                                                        <option value="1" <?php echo $available_before_this < $current_request_quantity ? 'disabled' : ''; ?>>
                                                            อนุมัติแล้ว
                                                        </option>
                                                        <option value="2">ถูกปฏิเสธ</option>
                                                    </select>
                                                    <?php if($available_before_this < $current_request_quantity): ?>
                                                    <small class="text-danger">ไม่สามารถอนุมัติได้เนื่องจากรถไม่เพียงพอ</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            
                                           
                                            <tr>
                                                <th>ราคาขนส่ง</th>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="number" name="transport_price" id="transport_price" class="form-control" min="0" step="0.01" required>
                                                        <span class="input-group-addon">บาท</span>
                                                    </div>
                                                </td>
                                                <th>ราคาใช้จ่ายเพิ่มเติม</th>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="number" name="additional_price" id="additional_price" class="form-control" min="0" step="0.01" value="">
                                                        <span class="input-group-addon">บาท</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>ราคารวมทั้งหมด</th>
                                                <td colspan="3">
                                                    <div class="input-group">
                                                        <input type="text" id="total_price" class="form-control" readonly>
                                                        <span class="input-group-addon">บาท</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <th>หมายเหตุจากผู้ดูแลระบบ</th>
                                                <td colspan="3">
                                                    <textarea name="remark" class="form-control" required="true"></textarea>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>&nbsp;</td>
                                                <td colspan="3">    
                                                    <button type="submit" class="btn btn-primary pull-left" name="update">
                                                        อัพเดต <i class="fa fa-arrow-circle-right"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </form>
                                        
                                        <tr>
                                        <th>สถานะ</th>
<td colspan="3">
    <?php $rstatus = $row->Status;
    if($rstatus == ''): ?>
        <button class="btn btn-warning btn-xs">ยังไม่ได้อัปเดต</button>
    <?php elseif($rstatus == '2'): ?>
        <button class="btn btn-danger btn-xs">ถูกปฏิเสธ</button>
    <?php elseif($rstatus == '1'): ?>
        <button class="btn btn-success btn-xs">อนุมัติแล้ว</button>
    <?php elseif($rstatus == '3'): ?>
        <button class="btn btn-default btn-xs">ยกเลิกแล้ว</button>
        <?php if($row->needs_compensation): ?>
            <span class="text-danger">(มีค่าชดเชย <?php echo number_format($row->cancel_fee, 2); ?> บาท)</span>
        <?php endif; ?>
    <?php endif; ?>
</td>
                                        </tr>
                                        
                            
            
                                        <?php endif; ?>
                                        
                                        <?php 
                                        $cnt = $cnt + 1;
                                        }
                                        } 
                                        ?>
                                        <?php if($row->Status == '' || $row->Status == '0'): ?>
<tr>
    <th colspan="4" class="text-center bg-info">แก้ไขข้อมูลการจอง</th>
</tr>
<form name="update_booking_form" method="post">
    <input type="hidden" id="viewid" value="<?php echo $vid; ?>">
    <tr>
        <th>ประเภทรถที่ต้องการ</th>
        <td>
            <select name="vehicle_type" id="vehicle_type" class="form-control" required>
                <?php
               
                $sql = "SELECT ID, name FROM tblservices WHERE Status = 1 AND delete_flag = 0 ORDER BY name";
                $query = $dbh->prepare($sql);
                $query->execute();
                $services = $query->fetchAll(PDO::FETCH_OBJ);
                foreach($services as $service) {
                    $selected = ($service->ID == $row->BreifItems) ? 'selected' : '';
                    echo "<option value='" . $service->ID . "' " . $selected . ">" . $service->name . "</option>";
                }
                ?>
            </select>
        </td>
        <th>วันที่รับสินค้า</th>
        <td>
            <input type="date" name="shifting_date" id="shifting_date" class="form-control" 
                   value="<?php echo $row->ShiftingDate; ?>" required />
        </td>
    </tr>
    <tr>
        <th>จำนวนรถที่ต้องการ</th>
        <td>
            <input type="number" name="truck_quantity" id="truck_quantity" class="form-control" 
                   min="1" value="<?php echo isset($row->truck_quantity) ? $row->truck_quantity : 1; ?>" required />
        </td>
        
        <td colspan="2">
            <div id="vehicle_availability_info" class="alert alert-info">
                กรุณาเลือกประเภทรถและวันที่เพื่อตรวจสอบความพร้อม
            </div>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            
            <button type="submit" name="update_booking" class="btn btn-primary">
                บันทึกการแก้ไข
            </button>
        </td>
    </tr>
</form>
<?php endif; ?>
<?php if($row->Status == '1'): ?>
<tr>
    <th>ราคาขนส่ง</th>
    <td><?php echo number_format($row->transport_price, 2); ?> บาท</td>
    <th>ค่าใช้จ่ายเพิ่มเติม</th>
    <td><?php echo number_format($row->additional_price, 2); ?> บาท</td>
</tr>
<tr>
    <th>ราคารวมทั้งหมด</th>
    <td colspan="3" style="font-weight: bold; color: #d9534f;">
        <?php echo number_format($row->total_price, 2); ?> บาท
    </td>
</tr>
<?php endif; ?>
                                    </table>
                                    
                                    <?php if($row->Status == '1'): ?>
    <button id="printBtn" class="btn btn-success btn-sm" onclick="printRequestDetails()"> 
        <i class="fa fa-print"></i> พิมพ์ 
    </button>
<?php endif; ?>
                                    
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
    
    <script>
        function printRequestDetails() {
    var currentUrl = window.location.href;
    var viewidMatch = currentUrl.match(/viewid=(\d+)/);
    var viewid = viewidMatch ? viewidMatch[1] : '';
    
    
    <?php if($row->Status == '1'): ?>
        window.open('print-receipt.php?viewid=' + viewid + '&autoprint=true', '_blank', 'width=800,height=600');
    <?php else: ?>
        alert('ต้องอนุมัติคำขอก่อนจึงจะพิมพ์ได้');
    <?php endif; ?>
}

$(document).ready(function() {
    
    $("#check_availability").click(function() {
        checkVehicleAvailability();
    });
    
    
    $("#shifting_date, #vehicle_type").change(function() {
        checkVehicleAvailability();
    });
   
    function checkVehicleAvailability() {
        var vehicleType = $("#vehicle_type").val();
        var shiftingDate = $("#shifting_date").val();
        var truckQuantity = $("#truck_quantity").val();
        var requestId = $("#viewid").val();
        
        if(vehicleType && shiftingDate) {
            $.ajax({
                url: "?action=getAllVehiclesAvailability",
                type: "GET",
                data: {
                    date: shiftingDate
                },
                dataType: "json",
                success: function(data) {
                   
                    var tableHtml = '<div class="table-responsive"><table class="table table-bordered table-striped">';
                    tableHtml += '<thead><tr><th>ประเภทรถ</th><th>จำนวนทั้งหมด</th><th>จองแล้ว</th><th>คงเหลือ</th></tr></thead>';
                    tableHtml += '<tbody>';
                    
                    var selectedVehicleInfo = null;
                    
                   
                    $.each(data, function(key, vehicle) {
                        var rowClass = (vehicle.id == vehicleType) ? 'success' : '';
                        
                        if (vehicle.id == vehicleType) {
                            selectedVehicleInfo = vehicle;
                        }
                        
                        tableHtml += '<tr class="' + rowClass + '">';
                        tableHtml += '<td>' + vehicle.name + '</td>';
                        tableHtml += '<td>' + vehicle.total + ' คัน</td>';
                        tableHtml += '<td>' + vehicle.booked + ' คัน</td>';
                        tableHtml += '<td>' + vehicle.available + ' คัน</td>';
                        tableHtml += '</tr>';
                    });
                    
                    tableHtml += '</tbody></table></div>';
                    
                   
                    var alertHtml = '';
                    if (selectedVehicleInfo) {
                        if (selectedVehicleInfo.available >= truckQuantity) {
                            alertHtml = '<div class="alert alert-success">' +
                                        '<strong>มีรถพร้อมให้บริการ:</strong> ' + selectedVehicleInfo.available + 
                                        ' คัน (ต้องการ ' + truckQuantity + ' คัน)</div>';
                        } else {
                            alertHtml = '<div class="alert alert-danger">' +
                                        '<strong>รถไม่เพียงพอ!</strong> มีรถว่าง ' + selectedVehicleInfo.available + 
                                        ' คัน แต่ต้องการ ' + truckQuantity + ' คัน</div>';
                        }
                    } else {
                        alertHtml = '<div class="alert alert-warning">ไม่พบข้อมูลรถประเภทที่เลือก</div>';
                    }
                    
                   
                    $("#vehicle_availability_info").html(alertHtml + tableHtml);
                },
                error: function() {
                    $("#vehicle_availability_info").html('<div class="alert alert-danger">เกิดข้อผิดพลาดในการตรวจสอบความพร้อม</div>');
                }
            });
        } else {
            $("#vehicle_availability_info").html('<div class="alert alert-warning">กรุณาเลือกประเภทรถและวันที่</div>');
        }
    }
    
    
    if($("#vehicle_type").val() && $("#shifting_date").val()) {
        checkVehicleAvailability();
    }
});
      
document.addEventListener('DOMContentLoaded', function() {
   
    const transportPriceInput = document.getElementById('transport_price');
    const additionalPriceInput = document.getElementById('additional_price');
    const totalPriceDisplay = document.getElementById('total_price');
    
   
    function formatNumber(number) {
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    function parseFormattedNumber(formattedNumber) {
        return parseFloat(formattedNumber.replace(/,/g, '')) || 0;
    }
    
   
    function calculateTotal() {
        
        const transportPrice = parseFloat(transportPriceInput.value) || 0;
        const additionalPrice = parseFloat(additionalPriceInput.value) || 0;
        
        
        const totalPrice = transportPrice + additionalPrice;
        
        
        totalPriceDisplay.value = formatNumber(totalPrice.toFixed(2));
    }
    
    
    transportPriceInput.addEventListener('input', calculateTotal);
    additionalPriceInput.addEventListener('input', calculateTotal);
    
    
    calculateTotal();
    
    const statusSelect = document.querySelector('select[name="rstatus"]');
    if (statusSelect) {
        const priceRows = document.querySelectorAll('tr:has(#transport_price), tr:has(#total_price)');
        
        function togglePriceFieldsVisibility() {
            if (statusSelect.value === '2') {
                priceRows.forEach(row => {
                    row.style.display = 'none';
                });
                
                transportPriceInput.removeAttribute('required');
                transportPriceInput.value = '0';
                additionalPriceInput.value = '0';
            } else {
                priceRows.forEach(row => {
                    row.style.display = '';
                });
                
                transportPriceInput.setAttribute('required', 'true');
                
                if (transportPriceInput.value === '0') {
                    transportPriceInput.value = '';
                }
                if (additionalPriceInput.value === '0') {
                    additionalPriceInput.value = '';
                }
            }
            calculateTotal();
        }
        
        togglePriceFieldsVisibility();
        statusSelect.addEventListener('change', togglePriceFieldsVisibility);
    }
});
    </script>
</body>

</html>