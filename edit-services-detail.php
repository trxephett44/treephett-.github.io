<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {

$mpmsaid=$_SESSION['mpmsaid'];
 $title=$_POST['title'];
$des=$_POST['description'];
$eid=$_GET['editid'];
$sql="update tblservices set name=:title, Description=:des where ID=:eid";
$query=$dbh->prepare($sql);
$query->bindParam(':title',$title,PDO::PARAM_STR);
$query->bindParam(':des',$des,PDO::PARAM_STR);
$query->bindParam(':eid',$eid,PDO::PARAM_STR);

 $query->execute();

   echo '<script>alert("รายละเอียดบริการได้ถูกอัปเดตแล้ว")</script>';
  

}
?>

<!DOCTYPE html>
<html>

<head>
    
    <title>ระบบจองรถบรรทุกขนส่งสินค้า| อัปเดตบริการ</title>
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
                    <h1 class="page-header">อัปเดตบริการ</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                       
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <form method="post" enctype="multipart/form-data"> 
                                      <?php
$eid=$_GET['editid'];
$sql="SELECT * from  tblservices where ID=$eid";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                    
                                    <div class="form-group"> <label for="exampleInputEmail1">หัวข้อ</label> <input type="text" name="title" value="<?php echo $row->name;?>" class="form-control" required='true'> </div>
    <div class="form-group"> <label for="exampleInputEmail1">คำอธิบาย</label> <textarea type="text" name="description" value="" class="form-control" required='true'><?php  echo $row->Description;?></textarea> </div>
    <div class="form-group"> <label for="exampleInputEmail1">รูปภาพ</label><img src="images/<?php echo $row->Image;?>" width="100" height="100" value="<?php  echo $row->Image;?>"><a href="changeimage.php?editid=<?php echo $row->ID;?>"> &nbsp; แก้ไขรูปภาพ</a> </div>
     <?php $cnt=$cnt+1;}} ?>
     <p style="padding-left: 5px"><button type="submit" class="btn btn-primary" name="submit" id="submit">อัปเดต</button></p> </form>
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

</body>

</html>
<?php }  ?>