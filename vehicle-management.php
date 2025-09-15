<?php
include('includes/dbconnection.php');

function updateBookingDetails($dbh, $requestId, $vehicleType, $shiftingDate, $truckQuantity) {
    
    $sql = "SELECT SUM(r.truck_quantity) as booked_count 
            FROM tblrequests r 
            WHERE r.ShiftingDate = :date AND r.BreifItems = :vehicle_type 
            AND r.Status != '2' AND r.ID != :request_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':date', $shiftingDate, PDO::PARAM_STR);
    $query->bindParam(':vehicle_type', $vehicleType, PDO::PARAM_STR);
    $query->bindParam(':request_id', $requestId, PDO::PARAM_STR);
    $query->execute();
    $booked = $query->fetch(PDO::FETCH_OBJ);
    $booked_count = $booked->booked_count ?: 0;
    
    
    $total_count = getVehicleCountForDate($dbh, $vehicleType, $shiftingDate);
    
    
    $available = $total_count - $booked_count;
    if ($available < $truckQuantity) {
        return [
            'status' => false,
            'message' => 'รถไม่เพียงพอ มีรถว่าง ' . $available . ' คัน แต่ต้องการ ' . $truckQuantity . ' คัน'
        ];
    }
    
    
    $sql = "UPDATE tblrequests 
            SET BreifItems = :vehicle_type, ShiftingDate = :shifting_date, truck_quantity = :truck_quantity 
            WHERE ID = :request_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':vehicle_type', $vehicleType, PDO::PARAM_STR);
    $query->bindParam(':shifting_date', $shiftingDate, PDO::PARAM_STR);
    $query->bindParam(':truck_quantity', $truckQuantity, PDO::PARAM_INT);
    $query->bindParam(':request_id', $requestId, PDO::PARAM_STR);
    
    if ($query->execute()) {
        return [
            'status' => true,
            'message' => 'อัพเดตข้อมูลการจองเรียบร้อยแล้ว',
            'available' => $available - $truckQuantity
        ];
    } else {
        return [
            'status' => false,
            'message' => 'เกิดข้อผิดพลาดในการอัพเดตข้อมูล กรุณาลองใหม่อีกครั้ง'
        ];
    }
}
if (isset($_POST['update_booking'])) {
    $requestId = $_GET['viewid'];
    $vehicleType = $_POST['vehicle_type'];
    $shiftingDate = $_POST['shifting_date'];
    $truckQuantity = $_POST['truck_quantity'];
    
    $result = updateBookingDetails($dbh, $requestId, $vehicleType, $shiftingDate, $truckQuantity);
    
    if ($result['status']) {
        echo "<script>alert('" . $result['message'] . "');</script>";
        echo "<script>window.location.href='view-booking-detail.php?viewid=" . $requestId . "';</script>";
    } else {
        echo "<script>alert('" . $result['message'] . "');</script>";
    }
}
function getAllVehicles($dbh) {
    $sql = "SELECT v.id, v.service_id, s.name, v.total_count 
            FROM tblvehiclecount v 
            JOIN tblservices s ON v.service_id = s.ID 
            WHERE s.Status = 1 AND s.delete_flag = 0
            ORDER BY s.name ASC";
    
    $query = $dbh->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getDailyVehicleCounts($dbh, $date) {
    $sql = "SELECT d.id, d.vehicle_id, d.count_date, d.total_count, v.service_id, s.name
            FROM tbldailyvehiclecount d
            JOIN tblvehiclecount v ON d.vehicle_id = v.id
            JOIN tblservices s ON v.service_id = s.ID
            WHERE d.count_date = :date
            ORDER BY s.name ASC";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':date', $date, PDO::PARAM_STR);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function updateVehicleCount($dbh, $id, $total_count) {
    $sql = "UPDATE tblvehiclecount SET total_count = :total_count WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':total_count', $total_count, PDO::PARAM_INT);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    return $query->execute();
}

function updateDailyVehicleCount($dbh, $vehicle_id, $date, $total_count) {
    
    $check_sql = "SELECT id FROM tbldailyvehiclecount 
                  WHERE vehicle_id = :vehicle_id AND count_date = :date";
    $check_query = $dbh->prepare($check_sql);
    $check_query->bindParam(':vehicle_id', $vehicle_id, PDO::PARAM_INT);
    $check_query->bindParam(':date', $date, PDO::PARAM_STR);
    $check_query->execute();
    
    if($check_query->rowCount() > 0) {
        
        $row = $check_query->fetch(PDO::FETCH_ASSOC);
        $sql = "UPDATE tbldailyvehiclecount 
                SET total_count = :total_count 
                WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':total_count', $total_count, PDO::PARAM_INT);
        $query->bindParam(':id', $row['id'], PDO::PARAM_INT);
    } else {
        
        $sql = "INSERT INTO tbldailyvehiclecount (vehicle_id, count_date, total_count) 
                VALUES (:vehicle_id, :date, :total_count)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':vehicle_id', $vehicle_id, PDO::PARAM_INT);
        $query->bindParam(':date', $date, PDO::PARAM_STR);
        $query->bindParam(':total_count', $total_count, PDO::PARAM_INT);
    }
    
    return $query->execute();
}


function isCurrentOrFutureDate($date) {
    $current_date = date('Y-m-d');
    return $date >= $current_date;
}


if(isset($_POST['update_vehicle'])) {
    $id = $_POST['vehicle_id'];
    $total_count = $_POST['total_count'];
    
    if($total_count < 0) {
        echo "<script>alert('จำนวนรถต้องไม่น้อยกว่า 0');</script>";
    } else {
        if(updateVehicleCount($dbh, $id, $total_count)) {
            echo "<script>alert('อัพเดตจำนวนรถสำเร็จ');</script>";
            echo "<script>window.location.href='vehicle-management.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด กรุณาลองใหม่');</script>";
        }
    }
}


if(isset($_POST['add_vehicle'])) {
    $service_id = $_POST['service_id'];
    $total_count = $_POST['total_count'];
    
    
    $check_sql = "SELECT id FROM tblvehiclecount WHERE service_id = :service_id";
    $check_query = $dbh->prepare($check_sql);
    $check_query->bindParam(':service_id', $service_id, PDO::PARAM_INT);
    $check_query->execute();
    
    if($check_query->rowCount() > 0) {
        echo "<script>alert('ประเภทรถนี้มีข้อมูลอยู่แล้ว กรุณาแก้ไขจำนวนแทน');</script>";
    } else {
        $sql = "INSERT INTO tblvehiclecount (service_id, total_count) VALUES (:service_id, :total_count)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':service_id', $service_id, PDO::PARAM_INT);
        $query->bindParam(':total_count', $total_count, PDO::PARAM_INT);
        
        if($query->execute()) {
            echo "<script>alert('เพิ่มข้อมูลรถสำเร็จ');</script>";
            echo "<script>window.location.href='vehicle-management.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด กรุณาลองใหม่');</script>";
        }
    }
}


if(isset($_POST['update_daily_vehicle'])) {
    $vehicle_id = $_POST['vehicle_id'];
    $count_date = $_POST['count_date'];
    $total_count = $_POST['total_count'];
    
   
    if(!isCurrentOrFutureDate($count_date)) {
        echo "<script>alert('ไม่สามารถแก้ไขข้อมูลย้อนหลังได้ กรุณาเลือกวันปัจจุบันหรือวันในอนาคต');</script>";
    } else if($total_count < 0) {
        echo "<script>alert('จำนวนรถต้องไม่น้อยกว่า 0');</script>";
    } else {
        if(updateDailyVehicleCount($dbh, $vehicle_id, $count_date, $total_count)) {
            echo "<script>alert('อัพเดตจำนวนรถรายวันสำเร็จ');</script>";
            echo "<script>window.location.href='vehicle-management.php?date=" . $count_date . "';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด กรุณาลองใหม่');</script>";
        }
    }
}


function getAvailableServices($dbh) {
    $sql = "SELECT s.ID, s.name 
            FROM tblservices s 
            LEFT JOIN tblvehiclecount v ON s.ID = v.service_id
            WHERE s.Status = 1 AND s.delete_flag = 0 AND v.id IS NULL
            ORDER BY s.name ASC";
    
    $query = $dbh->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}


$display_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');


$is_editable_date = isCurrentOrFutureDate($display_date);
?>

<!DOCTYPE html>
<html>

<head>
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | จัดการจำนวนรถ</title>
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />
    <link href="assets/plugins/datepicker/datepicker3.css" rel="stylesheet" />
</head>

<body>
    <div id="wrapper">
        <?php include_once('includes/header.php');?>
        <?php include_once('includes/sidebar.php');?>
        
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">จัดการจำนวนรถ</h1>
                </div>
            </div>
            
           
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-calendar fa-fw"></i> เลือกวันที่
                        </div>
                        <div class="panel-body">
    <form method="get" class="form-inline">
        <div class="form-group">
            <label>วันที่:</label>
            <input type="date" class="form-control" name="date" value="<?php echo $display_date; ?>" min="<?php echo date('Y-m-d'); ?>">
        </div>
        <button type="submit" class="btn btn-primary">แสดงข้อมูล</button>
    </form>
</div>
                    </div>
                </div>
            </div>
            
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <i class="fa fa-truck fa-fw"></i> รายการจำนวนรถประจำวันที่ <?php echo date('d/m/Y', strtotime($display_date)); ?>
                            <?php if(!$is_editable_date) { ?>
                            <span class="label label-danger">ไม่สามารถแก้ไขข้อมูลย้อนหลังได้</span>
                            <?php } ?>
                        </div>
                        <div class="panel-body">
                            <?php
                            $daily_vehicles = getDailyVehicleCounts($dbh, $display_date);
                            if(count($daily_vehicles) > 0) {
                            ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>ลำดับ</th>
                                            <th>ประเภทรถ</th>
                                            <th>จำนวนรถประจำวัน</th>
                                            <th>การจัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $count = 1;
                                        foreach($daily_vehicles as $vehicle) {
                                        ?>
                                        <tr>
                                            <td><?php echo $count++; ?></td>
                                            <td><?php echo htmlspecialchars($vehicle['name']); ?></td>
                                            <td><?php echo $vehicle['total_count']; ?></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs <?php echo !$is_editable_date ? 'disabled' : ''; ?>" 
                                                        data-toggle="modal" 
                                                        data-target="<?php echo $is_editable_date ? '#editDailyModal' : ''; ?>" 
                                                        data-id="<?php echo $vehicle['vehicle_id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($vehicle['name']); ?>"
                                                        data-count="<?php echo $vehicle['total_count']; ?>"
                                                        data-date="<?php echo $display_date; ?>">
                                                    <i class="fa fa-edit"></i> แก้ไข
                                                </button>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php } else { ?>
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i> ยังไม่มีข้อมูลจำนวนรถประจำวันที่ <?php echo date('d/m/Y', strtotime($display_date)); ?>
                            </div>
                            <?php } ?>
                            
                           
                            <button class="btn btn-success <?php echo !$is_editable_date ? 'disabled' : ''; ?>" 
                                    data-toggle="modal" 
                                    data-target="<?php echo $is_editable_date ? '#addDailyModal' : ''; ?>">
                                <i class="fa fa-plus"></i> เพิ่ม/แก้ไขจำนวนรถประจำวัน
                            </button>
                            <?php if(!$is_editable_date) { ?>
                            <div class="alert alert-warning mt-3">
                                <i class="fa fa-exclamation-triangle"></i> หมายเหตุ: ไม่สามารถแก้ไขข้อมูลย้อนหลังได้ กรุณาเลือกวันปัจจุบันหรือวันในอนาคตเพื่อทำการแก้ไข
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-truck fa-fw"></i> รายการจำนวนรถทั้งหมด (ค่าเริ่มต้น)
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>ลำดับ</th>
                                            <th>ประเภทรถ</th>
                                            <th>จำนวนรถทั้งหมด</th>
                                            <th>การจัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $vehicles = getAllVehicles($dbh);
                                        $count = 1;
                                        foreach($vehicles as $vehicle) {
                                        ?>
                                        <tr>
                                            <td><?php echo $count++; ?></td>
                                            <td><?php echo htmlspecialchars($vehicle['name']); ?></td>
                                            <td><?php echo $vehicle['total_count']; ?></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs" 
                                                        data-toggle="modal" 
                                                        data-target="#editModal" 
                                                        data-id="<?php echo $vehicle['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($vehicle['name']); ?>"
                                                        data-count="<?php echo $vehicle['total_count']; ?>">
                                                    <i class="fa fa-edit"></i> แก้ไข
                                                </button>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            
                           
                            <?php 
                            $available_services = getAvailableServices($dbh);
                            if(count($available_services) > 0) { 
                            ?>
                            <button class="btn btn-success" data-toggle="modal" data-target="#addModal">
                                <i class="fa fa-plus"></i> เพิ่มประเภทรถใหม่
                            </button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title" id="editModalLabel">แก้ไขจำนวนรถ</h4>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="vehicle_id" id="edit_vehicle_id">
                        <div class="form-group">
                            <label>ประเภทรถ:</label>
                            <input type="text" class="form-control" id="edit_vehicle_name" readonly>
                        </div>
                        <div class="form-group">
                            <label>จำนวนรถทั้งหมด:</label>
                            <input type="number" class="form-control" name="total_count" id="edit_total_count" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">ยกเลิก</button>
                        <button type="submit" name="update_vehicle" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title" id="addModalLabel">เพิ่มประเภทรถใหม่</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>ประเภทรถ:</label>
                            <select class="form-control" name="service_id" required>
                                <option value="">-- เลือกประเภทรถ --</option>
                                <?php foreach($available_services as $service) { ?>
                                <option value="<?php echo $service['ID']; ?>">
                                    <?php echo htmlspecialchars($service['name']); ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>จำนวนรถทั้งหมด:</label>
                            <input type="number" class="form-control" name="total_count" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">ยกเลิก</button>
                        <button type="submit" name="add_vehicle" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
   
    <div class="modal fade" id="addDailyModal" tabindex="-1" role="dialog" aria-labelledby="addDailyModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" id="addDailyForm">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title" id="addDailyModalLabel">เพิ่ม/แก้ไขจำนวนรถประจำวัน</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>วันที่:</label>
                            <input type="text" class="form-control datepicker" name="count_date" id="add_daily_date" value="<?php echo $display_date; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>ประเภทรถ:</label>
                            <select class="form-control" name="vehicle_id" required>
                                <option value="">-- เลือกประเภทรถ --</option>
                                <?php foreach($vehicles as $vehicle) { ?>
                                <option value="<?php echo $vehicle['id']; ?>">
                                    <?php echo htmlspecialchars($vehicle['name']); ?> (ค่าเริ่มต้น: <?php echo $vehicle['total_count']; ?> คัน)
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>จำนวนรถประจำวัน:</label>
                            <input type="number" class="form-control" name="total_count" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">ยกเลิก</button>
                        <button type="submit" name="update_daily_vehicle" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
   
    <div class="modal fade" id="editDailyModal" tabindex="-1" role="dialog" aria-labelledby="editDailyModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" id="editDailyForm">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title" id="editDailyModalLabel">แก้ไขจำนวนรถประจำวัน</h4>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="vehicle_id" id="edit_daily_vehicle_id">
                        <input type="hidden" name="count_date" id="edit_daily_date">
                        <div class="form-group">
                            <label>วันที่:</label>
                            <input type="text" class="form-control" id="display_daily_date" readonly>
                        </div>
                        <div class="form-group">
                            <label>ประเภทรถ:</label>
                            <input type="text" class="form-control" id="edit_daily_vehicle_name" readonly>
                        </div>
                        <div class="form-group">
                            <label>จำนวนรถประจำวัน:</label>
                            <input type="number" class="form-control" name="total_count" id="edit_daily_total_count" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">ยกเลิก</button>
                        <button type="submit" name="update_daily_vehicle" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="assets/plugins/jquery-1.10.2.js"></script>
    <script src="assets/plugins/bootstrap/bootstrap.min.js"></script>
    <script src="assets/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="assets/plugins/pace/pace.js"></script>
    <script src="assets/scripts/siminta.js"></script>
    <script src="assets/plugins/datepicker/bootstrap-datepicker.js"></script>
    <script src="assets/plugins/datepicker/locales/bootstrap-datepicker.th.js"></script>
    
    <script>
        $(document).ready(function() {
           
            $('#editModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var name = button.data('name');
                var count = button.data('count');
                
                var modal = $(this);
                modal.find('#edit_vehicle_id').val(id);
                modal.find('#edit_vehicle_name').val(name);
                modal.find('#edit_total_count').val(count);
            });
            
           
            $('#editDailyModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var name = button.data('name');
                var count = button.data('count');
                var date = button.data('date');
                
                var modal = $(this);
                modal.find('#edit_daily_vehicle_id').val(id);
                modal.find('#edit_daily_vehicle_name').val(name);
                modal.find('#edit_daily_total_count').val(count);
                modal.find('#edit_daily_date').val(date);
                modal.find('#display_daily_date').val(formatDate(date));
            });
            

$('.datepicker').datepicker({
    format: 'yyyy-mm-dd',
    todayBtn: true,
    language: 'th',
    todayHighlight: true,
    autoclose: true,
    startDate: new Date() 
}).on('changeDate', function(e) {
    
    $(this).closest('form').submit();
});
            
           
            function formatDate(date) {
                var d = new Date(date),
                    month = '' + (d.getMonth() + 1),
                    day = '' + d.getDate(),
                    year = d.getFullYear();
                
                if (month.length < 2) month = '0' + month;
                if (day.length < 2) day = '0' + day;
                
                return day + '/' + month + '/' + year;
            }
        });
      
function checkAvailableVehicles() {
    const vehicleType = $('#vehicle_type').val();
    const shiftingDate = $('#shifting_date').val();
    const currentRequest = $('#viewid').val();
    const truckQuantity = $('#truck_quantity').val();
    
    if (!vehicleType || !shiftingDate) return;
    
    $.ajax({
        url: 'check-available-vehicles.php',
        type: 'GET',
        data: {
            vehicle_type: vehicleType,
            date: shiftingDate,
            current_request: currentRequest,
            truck_quantity: truckQuantity
        },
        dataType: 'json',
        success: function(response) {
            const availabilityInfo = $('#availability_info');
            
            if (response.available >= truckQuantity) {
                availabilityInfo.html(`
                    <div class="alert alert-success">
                        มีรถพร้อมให้บริการ: ${response.available} คัน 
                        (จะเหลือ ${response.available - truckQuantity} คัน หลังอนุมัติคำขอนี้)
                        จากทั้งหมด ${response.total} คัน
                    </div>
                `);
                $('#update_booking_btn').prop('disabled', false);
            } else {
                availabilityInfo.html(`
                    <div class="alert alert-danger">
                        รถไม่เพียงพอ! มีรถว่าง ${response.available} คัน 
                        แต่ลูกค้าต้องการ ${truckQuantity} คัน
                    </div>
                `);
                $('#update_booking_btn').prop('disabled', true);
            }
        },
        error: function() {
            $('#availability_info').html(`
                <div class="alert alert-warning">
                    ไม่สามารถตรวจสอบข้อมูลรถได้ กรุณาลองใหม่อีกครั้ง
                </div>
            `);
        }
    });
}
    </script>
</body>

</html>