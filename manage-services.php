<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['mpmsaid'] == 0)) {
    header('location:logout.php');
} else {

    
    if (isset($_POST['status']) && isset($_POST['id'])) {
        $status = $_POST['status']; 
        $id = $_POST['id'];
    
      
        $status_value = ($status == '1') ? 1 : 0;
    
       
        $sql = "UPDATE tblservices SET Status = :status WHERE ID = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $status_value, PDO::PARAM_INT);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
    
        echo "<script>alert('สถานะถูกอัปเดตแล้ว');</script>";
        echo "<script>window.location.href='manage-services.php'</script>";
}


    
    if ($_GET['action'] == 'delete') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM tblservices WHERE ID = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        echo "<script>alert('ข้อมูลถูกลบแล้ว');</script>";
        echo "<script>window.location.href='manage-services.php'</script>";
    }
    
    
    $sql = "SELECT * FROM tblservices";
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
?>


<!DOCTYPE html>
<html>

<head>
   
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | จัดการบริการ</title>
   
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
      <link href="assets/css/main-style.css" rel="stylesheet" />
      <head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
</head>


   
    <link href="assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <head>
    
    <script>
    function updateStatusColor(selectElement) {
        let indicator = selectElement.nextElementSibling; 
        if (selectElement.value == "1") {
            indicator.classList.add("active");
            indicator.classList.remove("inactive");
        } else {
            indicator.classList.add("inactive");
            indicator.classList.remove("active");
        }
        selectElement.form.submit(); 
    }
</script>

</head>


</head>

<body>
   
    <div id="wrapper">
      
       <?php include_once('includes/header.php');?>
      

       
        <?php include_once('includes/sidebar.php');?>
       
        <div id="page-wrapper">

            
            <div class="row">
                
                <div class="col-lg-12">
                    <h1 class="page-header">จัดการบริการ</h1>
                </div>
                 
            </div>
            <div class="row">
                <div class="col-lg-12">
                    
                    
                  
                    <div class="panel panel-default">
                        
                        
                      
                        <div class="panel-body">
                            <div class="table-responsive">
                                
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                               
                                <thead>
    <tr>
        <th colspan="5" class="text-right"> 
            <a href="./add-services.php" id="create_new" class="btn btn-flat btn-primary">
                <span class="fas fa-plus"></span> สร้างใหม่
            </a>
        </th>
    </tr>
    <tr>
        <th>หมายเลขลำดับ</th>
        <th>รูปภาพ</th>
        <th>หัวข้อ</th>
        <th>วันที่สร้าง</th>
        <th>การดำเนินการ</th>
    </tr>
</thead>

                                    <tbody>
                                        <?php
                                        
$sql="SELECT * from tblservices";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
<tr>
    <td><?php echo htmlentities($cnt);?></td>
    <td><img src="images/<?php echo $row->Image;?>" width="50" height="50"></td>
    <td><?php echo htmlentities($row->name);?></td>
    <td><?php echo htmlentities($row->CreationDate);?></td>
    <td>
        <a href="edit-services-detail.php?editid=<?php echo htmlentities($row->ID);?>" class="btn btn-primary btn-sm">แก้ไข</a>

        <form action="manage-services.php" method="POST" style="display:inline-block;">
            <input type="hidden" name="id" value="<?php echo $row->ID; ?>">
            <select name="status" class="form-control form-control-sm" onchange="updateStatusColor(this)">
                <option value="1" <?php echo ($row->Status == 1) ? 'selected' : ''; ?>>เปิดใช้งาน</option>
                <option value="0" <?php echo ($row->Status == 0) ? 'selected' : ''; ?>>ปิดใช้งาน</option>
            </select>
            <span class="status-indicator"></span> 
        </form>

    </td>
</tr>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".status-dropdown").forEach(function (dropdown) {
        function updateDropdownText(dropdown) {
            let selectedOption = dropdown.options[dropdown.selectedIndex];
            dropdown.dataset.placeholder = selectedOption.text;
        }

       
        updateDropdownText(dropdown);

        dropdown.addEventListener("change", function () {
            updateDropdownText(this);
        });
    });
});
</script>




               <?php $cnt=$cnt+1;}} ?>  
                                       
                                        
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
    $(document).ready(function () {
        $('#dataTables-example').dataTable({
            "language": {
                "paginate": {
                    "previous": "ก่อนหน้า",
                    "next": "ถัดไป"
                },
                "search": "ค้นหา:",
                "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",
                "lengthMenu": "แสดง _MENU_ รายการต่อหน้า"
            }
        });
    });
</script>

</body>

</html>
<?php }  ?>