<?php
require_once("conn.php");

$type="";
session_start();
if (isset($_SESSION['user'])){
$user=$_SESSION['user'];
//echo $user;
$type=$_SESSION['type'];
//echo $type;
//session_unregister("type"); // This function is deprecated
// session_destroy(); // << ลบบรรทัดนี้ออกเพื่อไม่ให้ session ถูกทำลาย
}

      mysqli_query($conn, "SET NAMES 'utf8' ");
      error_reporting( error_reporting() & ~E_NOTICE );
      date_default_timezone_set('Asia/Bangkok');
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Reister List</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<style> 
input[type=button], input[type=submit], input[type=reset] {
  background-color: #4CAF50;
  border: none;
  color: white;
  padding: 16px 32px;
  text-decoration: none;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
}
</style>
  <LINK REL="SHORTCUT ICON" HREF="images/1stop.png" style="width:50px; height:50px;">
<meta charset="utf-8">
</head>
<style type="text/css">
table {
  border-collapse: collapse;
}
div.a {
  font-size: 15px;
}

div.b {
  font-size: large;
}

div.c {
  font-size: 20px;
}
</style>
<!--<body class="homepage"> -->
<body  leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table style="width:1000px"  border="0" align="center" >
    <tr>
    <td align="left" width="50%"><a href="index.php"><img SRC="images/BackButton-150x150.png" style="width:50px; height:50px;" title="กลับหน้าหลัก"></a></td>
    <td align="right" width="50%">
        <?php if($type=='admin'){
            echo '<img SRC="images/admin.png" style="width:100px; vertical-align: middle;" title="Administrator">';
            echo ' <a href="logout.php" style="text-decoration: none; background-color: #f44336; color: white; padding: 10px 15px; border-radius: 5px; margin-left: 10px; font-family: sans-serif; font-size: 14px;">Logout</a>';
        } ?> 
    </td>
  </tr>
</table>
<table style="width:1000px"  border="0" align="center" >
  <tr>
    <th colspan="2"><img src="images/banner_one_stop.png"alt="" style="width:1000px; height:210px;"></th>
  </tr>
</table>
<script>
function reload(){
location.reload();
}
</script>
<form id="form1" name="form1" method="post">
<div align="center">
<?php
if(isset($_POST['txt1'])){
$txt1=$_POST['txt1'];
}else
{
$txt1='';
}
$database = "register"; // MySQL table name
$results_per_page = 100; // number of results per page
?> 
          <?php
if (isset($_GET["page"])) { $page  = $_GET["page"]; $txt1=''; } else { $page=1; };
$start_from = ($page-1) * $results_per_page;
//if($txt1 == null){
//$sql="SELECT ROW_NUMBER() OVER(ORDER BY db.school_id ) AS Rank,db.school_id as ID,concat(per.title,per.name,' ',per.sur_name)as full_name,db.file_word as word,db.file_pdf as pdf";
$sql="SELECT db.id,tp.type_name as tp_name,db.name,db.position,tr.type_name as tr_name,db.pdf,db.date_reg,db.status ";
$sql.="from $database db";
$sql.=" LEFT JOIN type_person tp ON db.type_person=tp.type_id";
$sql.=" LEFT JOIN type_reg tr ON db.type_reg=tr.type_id";
//$sql.=" ORDER BY ID ASC LIMIT $start_from, ".$results_per_page;
//}
//echo $sql;
				 $rs_result =mysqli_query($conn,$sql);
				 ?>
<div class="c">
<br>
<table width="1000" border="1"  bordercolor="Black" >
<?php if($type !='admin'){
  echo '<tr><td align="center" valign="center" colspan="7" height="50px"><font size="4" color="red"><b>ระบบจะแสดงสถานะการดำเนินการขอหนังสือรับรอง</b></font></td></tr>';
} ?>
      <tr>
        <td width="5%" align="center" valign="top"><font size="3" color="black">ลำดับ</td>
        <td width="20%" align="center" valign="top"><font size="3" color="black">ประเภทบุคคล</td>
        <td width="25%" align="center" valign="top"><font size="3" color="black">ชื่อ-นามสกุล</td>
        <td width="25%" align="center" valign="top"><font size="3" color="black">ตำแหน่ง</td>        
        <td width="10%" align="center" valign="top"><font size="3" color="black">หนังสือรับรอง</td>   
        <td width="10%" align="center" valign="top"><font size="3" color="black">วันที่อนุญาต</td> 
<?php if($type == 'admin'){
    echo '<td width="5%" align="center" valign="top"><font size="3" color="black">สถานะ</font></td>';
    echo '<td width="10%" align="center" valign="top"><font size="3" color="black">อัพเดทสถานะ</font></td>';
    echo '<td width="5%" align="center" valign="top"><font size="3" color="black">Pdf</font></td>';
 } else {
    echo '<td width="10%" align="center" valign="top"><font size="3" color="black">สถานะ</font></td>';
    echo '<td width="10%" align="center" valign="top"><font size="3" color="black">ดาวน์โหลด</font></td>';
 } ?>
      </tr>
	  <?php
$path="UploadFile/";    
$img_n1="pdf-icon.png";
$img_n2="wait-icon.png";
$img_n3="green-check.png";
/*
$img_n3="no_photo_symbol.png";
$img_n4="word-icon.png";
$img_n5="pdf-icon.png";
*/
//$Rank=1;
while($row = mysqli_fetch_array($rs_result)) {
  	  ?>     
      <tr>
        <td align="center" valign="center"><font size="2" color="blue"><?php echo  $row['id']; ?></font></td>
        <td align="center" valign="center"><font size="3" color="blue"><?php echo  $row['tp_name'];?></font></td>
        <td align="left" valign="center"><font size="3" color="blue"><?php echo  $row['name'];?></font></td>
        <td align="left" valign="center"><font size="3" color="blue"><?php echo  $row['position'];?></font></td>
        <td align="center" valign="center"><font size="3" color="blue"><?php echo  $row['tr_name'];?></font></td>        
        <td align="center" valign="center"><font size="3" color="blue"><?php echo  $row['date_reg'];?></font></td>                
<?php
    if($type == 'admin'){
        // --- แสดงผลสำหรับ Admin ---
        // คอลัมน์ "สถานะ"
        echo '<td align="center" valign="center">';
        echo ($row['status'] == 2) ? '<img src="images/'.$img_n3.'" width="50" height="50"/>' : '<img src="images/'.$img_n2.'" width="50" height="50"/>';
        echo '</td>';
        // คอลัมน์ "จัดการ" (รวม view และ edit)
        echo '<td align="center" valign="center">';
        echo '<form action="edit_status.php" method="post" style="margin:0;">';
        echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
        echo '<button type="submit" style="background: none; border: none; padding: 5px; cursor: pointer; border-radius: 5px;" title="จัดการข้อมูล"><img src="images/updateicon.png" alt="จัดการ" style="width: 50px; height: 50px; display: block;"></button>';
        echo '</form>';
        echo '</td>';
        // คอลัมน์ "Pdf"
        echo '<td align="center" valign="center">';
        if (!empty($row['pdf'])) {
            echo "<a target=\"_blank\" href=\"UploadFile/".  $row['pdf']."\">". '<img src="images/'.$img_n1.'" width="50" height="50"/></a>';
        }
        echo '</td>';
    } else {
        // --- แสดงผลสำหรับผู้ใช้ทั่วไป ---
        echo '<td align="center" valign="center">';
        echo ($row['status'] == 2) ? '<img src="images/'.$img_n3.'" width="50" height="50"/>' : '<img src="images/'.$img_n2.'" width="50" height="50"/>';
        echo '</td>';
        // คอลัมน์ "ดาวน์โหลด" สำหรับผู้ใช้ทั่วไป
        echo '<td align="center" valign="center">';
        if ($row['status'] == 2 && !empty($row['pdf'])) {
            echo "<a target=\"_blank\" href=\"UploadFile/".  $row['pdf']."\">". '<img src="images/'.$img_n1.'" width="50" height="50"/></a>';
        }
        echo '</td>';
    }
?>
	  </tr>
<?php
}; 
?>    
      </table>
<table style="width:1000px"  border="0" align="center" >
  <tr>
    <td width="5%"><img src="images/wait-icon.png"alt="Wait" style="width:50px;"></td>
    <td width="10%"><font size="3" color="red">: รอดำเนินการ</font></td>
    <td width="5%"><img src="images/green-check.png"alt="Wait" style="width:50px;"></td>
    <td><font size="3" color="red">: ดำเนินการเสร็จแล้ว</font></td>    
  </tr>
</table>      
    </form>
	  <p>
<font size="3" color="brown"><strong>แจ้งปัญหา : หากท่านใดมีปัญหาเกี่ยวกับการขอออกหนังสือรับรองออนไลน์ สพม.ลำปา ลำพูน ติดต่อ : 
<font color="blue">054-010790 กด 5</strong></font>
</p>
      </div>
	        </div>
<div id="copyright">
  <div class="5grid-layout">
    <div class="row">
      <div class="12u" align="center">
			<img src="images/footer-person.png"alt="" width="50%">
	  </div>
    </div>
  </div>
</div>
<script language="JavaScript" type="text/javascript">
function confirmDelete(data_del) {
var arr = data_del.split("|");   
swal({
  title: "คุณแน่ใจที่จะลบ 2 ไฟล์นี้ ?",
  text: "เมื่อรายการนี้ถูกลบ คุณไม่สามารถกู้คืนได้ !",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willDelete) => {
  if (willDelete) {

    // TODO: Handle your delete url by ajax
    // ...
	window.open('del.php?id='+arr[0]+'&word='+arr[1]+'&pdf='+arr[2], '_self');
//-------------------------- alert Massage
	swal("2 ไฟล์นี้ได้ลบออกจากฐานข้อมูลแล้ว !", {
      icon: "success",
    });
  } else {
    swal("ไฟล์นี้ยังเก็บรักษาในฐานข้อมูล !");
  }
});
}
</script>
</body>
</html>
