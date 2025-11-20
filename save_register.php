<?php
include("conn.php");
//$txtID=addslashes(trim($_POST['txtID']));
$txt_type=addslashes(trim($_POST['cbo_type']));
if (trim($_POST['cbo_type'])=="6"){
$txt_etc=addslashes(trim($_POST['txt_etc']));
}else{
$txt_etc="";
}
$txt_school=addslashes(trim($_POST['cbo_school']));
$txt_group=addslashes(trim($_POST['txt_group']));
$txt_name=addslashes(trim($_POST['txt_name']));
$txt_pos=addslashes(trim($_POST['txt_pos']));
$txt_class=addslashes(trim($_POST['txt_class']));
$txt_salary=addslashes(trim($_POST['txt_salary']));
$txt_assistant=addslashes(trim($_POST['txt_assistant']));
$txt_tel=addslashes(trim($_POST['txt_tel']));
$txt_letter=addslashes(trim($_POST['cbo_letter']));
$date1=addslashes(trim($_POST['date1']));
$date2=addslashes(trim($_POST['date2']));
$txt_other=addslashes(trim($_POST['txt_other']));
$txt_get=addslashes(trim($_POST['selection_get']));
if (trim($_POST['selection_get'])=="2"){
$txt_email=addslashes(trim($_POST['txt_email']));
}else{
$txt_email="";    
}
//echo $txt_type.'/'.$txt_etc.'/'.$txt_school.'/'.$txt_group.'/'.$txt_name.'/'.$txt_pos.'/'.$txt_class.'/'.$txt_salary.'/'.$txt_assistant.'/'.$txt_tel.':'.$txt_letter.':'.$date1.':'.$date2.':'.$txt_other.':'.$txt_get.':'.$txt_email;
$database = "1stops" ;
date_default_timezone_set('Asia/Bangkok');
$now_date=date("Y/m/d H:i:s");
$sql = "INSERT INTO register (type_person,type_other,name,position,office,group_name,level,salary,assistant,tel,type_reg,date_start,date_now,reason,type_keep,email,status,date_reg)
VALUES ('$txt_type', '$txt_etc', '$txt_name', '$txt_pos', '$txt_school', '$txt_group', '$txt_class', '$txt_salary', '$txt_assistant', '$txt_tel', '$txt_letter', '$date1', '$date2', '$txt_other', '$txt_get', '$txt_email', '1','$now_date')";
echo $sql;
if ($result = mysqli_query($conn,$sql)) {
    echo "Insert  successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
echo "<script>window.open('reg_list.php', '_self');</script>";

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title></title>
</head>
<body>
</body>
</html>