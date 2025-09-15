<?php
include('includes/dbconnection.php');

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

if (isset($_GET['vehicle_type']) && isset($_GET['date']) && isset($_GET['current_request']) && isset($_GET['truck_quantity'])) {
    $vehicleType = $_GET['vehicle_type'];
    $date = $_GET['date'];
    $currentRequest = $_GET['current_request'];
    $truckQuantity = $_GET['truck_quantity'];
    
    $sql = "SELECT SUM(truck_quantity) as booked_count 
            FROM tblrequests 
            WHERE ShiftingDate = :date AND BreifItems = :vehicle_type 
            AND Status != '2' AND ID != :current_request";
    $query = $dbh->prepare($sql);
    $query->bindParam(':date', $date, PDO::PARAM_STR);
    $query->bindParam(':vehicle_type', $vehicleType, PDO::PARAM_STR);
    $query->bindParam(':current_request', $currentRequest, PDO::PARAM_STR);
    $query->execute();
    $booked = $query->fetch(PDO::FETCH_OBJ);
    
    $total_count = getVehicleCountForDate($dbh, $vehicleType, $date);
    
    if ($booked) {
        $booked_count = $booked->booked_count ?: 0;
        $available_before_this = $total_count - $booked_count;
    } else {
        $booked_count = 0;
        $available_before_this = $total_count;
    }
    
   
    header('Content-Type: application/json');
    echo json_encode([
        'total' => $total_count,
        'booked' => $booked_count,
        'available' => $available_before_this,
        'required' => $truckQuantity
    ]);
} else {
  
    header('Content-Type: application/json');
    echo json_encode(['error' => 'ข้อมูลไม่ครบถ้วน']);
}
?>