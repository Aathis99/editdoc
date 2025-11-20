
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title></title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<style>
 
</style>
<body>
<?php
session_start();
include("conn.php");
$loginuser=addslashes(trim($_POST['loginuser']));
$loginpass=addslashes(trim($_POST['loginpass']));

$sql="select * from users where username='$loginuser' and passname='$loginpass'";
$rt=mysqli_query($conn,$sql);
$c=mysqli_num_rows($rt);
$rc=mysqli_fetch_array($rt);


if($c<1){
?>
<script type="text/javascript">
//	alert("กรุณากรอกรหัสผู้ใช้และรหัสผ่านให้ถูกต้อง");
swal({
    title: "รหัสผ่านไม่ถูกต้อง !",
    text: "โปรดตรวจสอบ",
    type: "error",
  confirmButtonText: "ตกลง"
},
function(isConfirm){
  if (isConfirm) {
window.location = "login.php";
  }
});
</script>
<?php
}else{
$_SESSION["user"]=$rc['username'];
$_SESSION["pw"]=$rc['passname'];
$_SESSION["type"]=$rc['typeuser']; // ดึงค่า typeuser จากฐานข้อมูลโดยตรง
?>
<script type="text/javascript">
window.location='reg_list.php'; 
</script>';
<?php
}
?>
</body>
</html>