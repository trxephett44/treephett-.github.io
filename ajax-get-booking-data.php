<?php
include('includes/dbconnection.php');

if(isset($_GET['year'])) {
    $year = intval($_GET['year']);
} else {
    $year = date('Y');
}

try {
    
    $sql = "SELECT ID, name FROM tblservices WHERE Status = 1 AND delete_flag = 0 ORDER BY name";
    $query = $dbh->prepare($sql);
    $query->execute();
    $vehicleTypes = $query->fetchAll(PDO::FETCH_ASSOC);
    
    
    $result = array();
    
    foreach($vehicleTypes as $vehicle) {
        
        $vehicleData = array(
            'vehicleType' => $vehicle['name'],
            'vehicleTypeId' => $vehicle['ID'],
            'months' => array_fill(0, 12, 0) 
        );
        
       
        $sql = "SELECT 
                MONTH(ShiftingDate) as booking_month,
                SUM(truck_quantity) as total_trucks
            FROM 
                tblrequests
            WHERE 
                BreifItems = :vehicle_id
                AND Status = '1' 
                AND YEAR(ShiftingDate) = :year
            GROUP BY 
                MONTH(ShiftingDate)
            ORDER BY 
                booking_month";
                
        $query = $dbh->prepare($sql);
        $query->bindParam(':vehicle_id', $vehicle['ID'], PDO::PARAM_INT);
        $query->bindParam(':year', $year, PDO::PARAM_INT);
        $query->execute();
        
        $bookings = $query->fetchAll(PDO::FETCH_ASSOC);
        
        
        foreach($bookings as $booking) {
            $month_index = intval($booking['booking_month']) - 1; 
            $vehicleData['months'][$month_index] = intval($booking['total_trucks']);
        }
        
    
        $result[] = $vehicleData;
    }
    
   
    header('Content-Type: application/json');
    echo json_encode($result);
    
} catch (PDOException $e) {
 
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(array('error' => $e->getMessage()));
}
?>