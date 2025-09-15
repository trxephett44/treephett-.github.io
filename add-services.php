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
$image=$_FILES["image"]["name"];
$extension = substr($image,strlen($image)-4,strlen($image));
$allowed_extensions = array(".jpg","jpeg",".png",".gif");
if(!in_array($extension,$allowed_extensions))
{
echo "<script>alert('Pics has Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
}
else
{

$img=md5($image).time().$extension;
 move_uploaded_file($_FILES["image"]["tmp_name"],"images/".$img);
 $sql="insert into tblservices(name,Description,Image)values(:title,:des,:img)";
$query=$dbh->prepare($sql);
$query->bindParam(':title',$title,PDO::PARAM_STR);
$query->bindParam(':des',$des,PDO::PARAM_STR);
$query->bindParam(':img',$img,PDO::PARAM_STR);

 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>alert("บริการได้ถูกเพิ่มแล้ว")</script>';
echo "<script>window.location.href ='add-services.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }

  
}
}
?>

<!DOCTYPE html>
<html>

<head>
    
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | เพิ่มบริการ</title>
    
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
                    <h1 class="page-header">เพิ่มบริการ</h1>
                </div>
                
            </div>
            <div class="row">
                <div class="col-lg-12">
                    
                    <div class="panel panel-default">
                       
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <form method="post" enctype="multipart/form-data"> 
                                    
    <div class="form-group"> <label for="exampleInputEmail1">หัวข้อ</label> <input type="text" name="title" value="" class="form-control" required='true'> </div>
    <div class="form-group"> <label for="exampleInputEmail1">คำอธิบาย</label> <textarea type="text" name="description" value="" class="form-control" required='true'></textarea> </div>
    <div class="form-group"> <label for="exampleInputEmail1">รูปภาพ</label><input type="file" name="image" value=""  class="form-control" required='true'> </div>
     
     <p style="padding-left: 5px"><button type="submit" class="btn btn-primary" name="submit" id="submit">เพิ่ม</button></p> </form>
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