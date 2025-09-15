<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['mpmsaid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {
    $company=$_POST['company']; 
    $mobnum=$_POST['mobnum'];
    $companyRegNum=$_POST['companyRegNum'];
    $companyType=$_POST['companyType'];
    $address=$_POST['address'];
    $email=$_POST['email'];
    $name=$_POST['name'];
    $loginpwd=$_POST['loginpwd'];
    $confirmpwd=$_POST['confirmpwd'];
    
    if($loginpwd != $confirmpwd) {
        echo '<script>alert("รหัสผ่านไม่ตรงกัน กรุณาลองใหม่อีกครั้ง")</script>';
        return false;
    }

    $sql ="SELECT Email FROM tbluser WHERE Email=:email";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':email', $email, PDO::PARAM_STR);
    $query-> execute();
    $results = $query -> fetchAll(PDO::FETCH_OBJ);
    if($query -> rowCount() > 0){
        echo '<script>alert("อีเมลนี้ถูกลงทะเบียนแล้ว กรุณาลงทะเบียนด้วยอีเมลอื่น")</script>';
    } else{
        $sql="INSERT INTO tbluser(CompanyName, MobileNumber, CompanyRegNum, CompanyType, Address, Email, Name, userPassword) 
              VALUES(:company, :mobnum, :companyRegNum, :companyType, :address, :email, :name, :loginpwd)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':company',$company,PDO::PARAM_STR);
        $query->bindParam(':mobnum',$mobnum,PDO::PARAM_STR);
        $query->bindParam(':companyRegNum',$companyRegNum,PDO::PARAM_STR);
        $query->bindParam(':companyType',$companyType,PDO::PARAM_STR);
        $query->bindParam(':address',$address,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':name',$name,PDO::PARAM_STR); 
        $query->bindParam(':loginpwd',$loginpwd,PDO::PARAM_STR);
        $query->execute();
        $LastInsertId=$dbh->lastInsertId();
        if ($LastInsertId>0) {
            echo '<script>alert("การลงทะเบียนสำเร็จ")</script>';
        } else {
            echo '<script>alert("เกิดข้อผิดพลาดบางประการ กรุณาลองใหม่อีกครั้ง")</script>';
        }
    }
  }
?>
<!DOCTYPE html>
<html>

<head>
    
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | การสมัครสมาชิก</title>
    
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />

    <script>
    function checkemailAvailability() {
    $("#loaderIcon").show();
    jQuery.ajax({
    url: "check_availability.php",
    data:'emailid='+$("#emailid").val(),
    type: "POST",
    success:function(data){
    $("#email-availability-status").html(data);
    $("#loaderIcon").hide();
    },
    error:function (){}
    });
    }

    function validatePassword() {
        var password = document.getElementById("password").value;
        var confirmPassword = document.getElementById("confirmPassword").value;
        
        if(password != confirmPassword) {
            document.getElementById("password-match-status").innerHTML = "รหัสผ่านไม่ถูกต้อง!";
            document.getElementById("password-match-status").style.color = "red";
            document.getElementById("submit").disabled = true;
        } else {
            document.getElementById("password-match-status").innerHTML = "รหัสผ่านถูกต้อง";
            document.getElementById("password-match-status").style.color = "green";
            document.getElementById("submit").disabled = false;
        }
    }
    </script>

</head>

<body>
    
    <div id="wrapper">
       
      <?php include_once('includes/header.php');?>
      
       
        <?php include_once('includes/sidebar.php');?>
        
          <div id="page-wrapper">
            <div class="row">
                 
                <div class="col-lg-12">
                    <h1 class="page-header">ลงทะเบียนผู้ใช้งาน</h1>
                </div>
                
            </div>
            <div class="row">
                <div class="col-lg-12">
                    
                    <div class="panel panel-default">
                       
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                <form method="post">
    <h4>ข้อมูลบริษัท</h4>
    <br>
    
    <div class="form-group">
        <label for="company">ชื่อบริษัท</label>
        <input type="text" name="company" id="company" placeholder="ชื่อบริษัท" class="form-control" required="true">
    </div>

    <div class="form-group">
        <label for="companyRegNum">เลขจดทะเบียนบริษัท</label>
        <input type="text" name="companyRegNum" id="companyRegNum" placeholder="เลขจดทะเบียนบริษัท" class="form-control">
    </div>

    <div class="form-group">
        <label for="companyType">ประเภทบริษัท</label>
        <input type="text" name="companyType" id="companyType" placeholder="ประเภทบริษัท" class="form-control">
    </div>
    
    <div class="form-group">
        <label for="address">ที่อยู่บริษัท</label>
        <textarea name="address" id="address" placeholder="ที่อยู่สถานประกอบการ" rows="3" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label for="mobnum">เบอร์โทรศัพท์มือถือ</label>
        <input type="text" name="mobnum" id="mobnum" placeholder="เบอร์โทรศัพท์" class="form-control" required="true" maxlength="10" pattern="[0-9]+">
    </div>

    <div class="form-group">
        <label for="name">ชื่อ-นามสกุล (ผู้จอง)</label>
        <input type="text" name="name" id="name" placeholder="ชื่อผู้ติดต่อ" class="form-control" required="true">
    </div>

    <div class="form-group">
        <label for="emailid">Email:</label>
        <input type="email" name="email" id="emailid" placeholder="Email" class="form-control" required="true" 
               oninvalid="this.setCustomValidity('กรุณาใส่อีเมลให้ถูกต้อง โดยมีเครื่องหมาย @ ในอีเมล')" 
               oninput="this.setCustomValidity('')"
               onBlur="checkemailAvailability()">
        <span id="email-availability-status"></span>
    </div>

    <div class="form-group">
        <label for="password">รหัสผ่าน</label>
        <input type="password" name="loginpwd" id="password" placeholder="รหัสผ่าน" class="form-control" required="true" onkeyup="validatePassword()">
    </div>
    
    <div class="form-group">
        <label for="confirmPassword">ยืนยันรหัสผ่าน</label>
        <input type="password" name="confirmpwd" id="confirmPassword" placeholder="ยืนยันรหัสผ่าน" class="form-control" required="true" onkeyup="validatePassword()">
        <span id="password-match-status"></span>
    </div>
    
    <div class="form-group">
        <button type="submit" class="btn btn-primary" name="submit" id="submit">ยืนยัน</button>
        <button type="reset" class="btn btn-default">ล้าง</button>
    </div>
</form>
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