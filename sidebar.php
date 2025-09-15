<?php

error_reporting(0);

include('includes/dbconnection.php');
?>
        <nav class="navbar-default navbar-static-side" role="navigation">
            
            <div class="sidebar-collapse">
                
                <ul class="nav" id="side-menu">
                    <li>
                        
                        <div class="user-section">
                            
                            <div class="user-section-inner">
                                <img src="assets/img/user.jpg" alt="">
                            </div>
                            <div class="user-info">
                                <?php
$aid=$_SESSION['mpmsaid'];
$sql="SELECT AdminName from  tbladmin where ID=:aid";
$query = $dbh -> prepare($sql);
$query->bindParam(':aid',$aid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                <div><strong><?php  echo $row->AdminName;?></strong></div>
                                <div class="user-text-online">
                                    <span class="user-circle-online btn btn-success btn-circle "></span>&nbsp;ออนไลน์
                                </div>
                            </div>
                            <?php $cnt=$cnt+1;}} ?>
                        </div>
                        
                       
                    </li>

                    <li>
                        <a href="dashboard.php"><i class="fa fa-dashboard fa-fw"></i>หน้าแรก</a>
                    </li>
                    <li>
                        
                        <a href="manage-services.php"><i class="fa fa-bar-chart-o fa-fw"></i> จัดการบริการ</a>
                       
                       
                    </li>

           <li>
                        <a href="#"><i class="fa fa-files-o fa-fw"></i> การจอง<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                            <a href="all-booking.php">การจองทั้งหมด</a>
                                
                            </li>
                            <li>
                            <a href="new-booking.php">การจองใหม่</a>
                                
                            </li>
                              <li>
                              <a href="approved-booking.php">การจองที่อนุมัติแล้ว</a>
                                
                            </li>
                              <li>
                              <a href="rejected-bookings.php">การจองที่ถูกปฏิเสธ</a>
                                
                            </li>
                            <li>
    <a href="cancelled-booking.php"></>การจองที่ถูกยกเลิก</a>
</li>
                        </ul>
                        
                    </li>

      
                     <li>
                        <a href="#"><i class="fa fa-file fa-fw"></i>คำถามที่ติดต่อเรามา<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                            <a href="all-queries.php">คำถามทั้งหมด</a>
                                
                            </li>
                            <li>
                            
                                <a href="read-queries.php">คำถามที่อ่านแล้ว</a>
                            </li>
                            <li>
                            <a href="unread-queries.php">คำถามที่ยังไม่ได้อ่าน</a>
                                
                            </li>

                        </ul>
                       
                    </li>
          
                    <li>
    <a href="#"><i class="fa fa-user fa-fw"></i>จัดการผู้ใช้งาน<span class="fa arrow"></span></a>
    <ul class="nav nav-second-level">
    <li>
                            <a href="add-user.php">ลงทะเบียนผู้ใช้งาน</a>
                            </li>
                            <li>
                            <a href="registered-users.php">ผู้ใช้งานที่ลงทะเบียนแล้ว</a>
                            </li>
                        </ul>


                                  <li>
                        <a href="#"><i class="fa fa-files-o fa-fw"></i> หน้า<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="aboutus.php">เกี่ยวกับเรา</a>
                            </li>
                            <li>
                                <a href="contactus.php">ติดต่อเรา</a>
                            </li>
                        </ul>
                        <li>
                        <li>
    <a href="vehicle-management.php"><i class="fa fa-truck fa-fw"></i> จัดการจำนวนรถ</a>
</li>
                    <!--<li>
                        <a href="search-booking.php"><i class="fa fa-search"></i> ค้นหา<span class="fa arrow"></span></a>
                        
                        </li>-->
                         <li>
                        <a href="#"><i class="fa fa-folder"></i> รายงาน<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                        <li>
    <a href="income-summary.php"></i> สรุปรายได้</a>
</li>
                            <li>
                                <a href="booking-analytics.php">การวิเคราะห์การจองรถ</a>
                            </li>
                            <li>
                                <a href="booking-bwdates-report.php">ออกใบแจ้งหนี้</a>
                            </li>
                        </ul>
                        
                    </li>

                </ul>
               
            </div>
            
        </nav>