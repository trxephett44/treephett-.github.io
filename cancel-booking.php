<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
} else {
  
  if(isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);
    
    $sql = "SELECT * FROM tblrequests WHERE ID = :id AND Status = '1'";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $booking_id, PDO::PARAM_INT);
    $query->execute();
    $booking = $query->fetch(PDO::FETCH_OBJ);
    
    if($booking) {
      $today = date('Y-m-d');
      $shifting_date = $booking->ShiftingDate;
      $cancel_fee = 0;
      $need_compensation = false;
      $status = '3'; 
      
    
      if($today == $shifting_date) {
        $cancel_fee = $booking->transport_price * 0.5;
        $need_compensation = true;
      }
      
     
      $sql = "UPDATE tblrequests SET 
              Status = :status, 
              cancel_date = :cancel_date,
              cancel_fee = :cancel_fee,
              needs_compensation = :need_compensation,
              UpdationDate = :upd
              WHERE ID = :id";
      
      $query = $dbh->prepare($sql);
      $query->bindParam(':status', $status, PDO::PARAM_STR);
      $query->bindParam(':cancel_date', $today, PDO::PARAM_STR);
      $query->bindParam(':cancel_fee', $cancel_fee, PDO::PARAM_STR);
      $query->bindParam(':need_compensation', $need_compensation, PDO::PARAM_BOOL);
      $query->bindParam(':id', $booking_id, PDO::PARAM_INT);
      $datetime = date('Y-m-d H:i:s');
      $query->bindParam(':upd', $datetime, PDO::PARAM_STR);
      
      if($query->execute()) {
        if($need_compensation) {
          echo "<script>alert('ยกเลิกการจองสำเร็จ โดยมีค่าชดเชย " . number_format($cancel_fee, 2) . " บาท เนื่องจากยกเลิกในวันที่เข้ารับสินค้า');</script>";
        } else {
          echo "<script>alert('ยกเลิกการจองสำเร็จ');</script>";
        }
        echo "<script>window.location.href='cancelled-booking.php'</script>";
      } else {
        echo "<script>alert('เกิดข้อผิดพลาด โปรดลองอีกครั้ง');</script>";
        echo "<script>window.location.href='old-booking.php'</script>";
      }
    } else {
      echo "<script>alert('ไม่พบข้อมูลการจอง หรือการจองไม่ได้รับการอนุมัติ');</script>";
      echo "<script>window.location.href='old-booking.php'</script>";
    }
  } else {
    header('location:old-booking.php');
  }
}
?>