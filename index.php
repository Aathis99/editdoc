<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8">
  <LINK REL="SHORTCUT ICON" HREF="images/1stop.png" style="width:50px; height:50px;">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <link data-require="sweet-alert@*" data-semver="0.4.2" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<link type="text/css" href="css/ui-lightness/jquery-ui-1.8.10.custom.css" rel="stylesheet" />	
	<script type="text/javascript" src="js/jquery-1.4.4.min.js"></script>
	<script type="text/javascript" src="js/jquery-ui-1.8.10.offset.datepicker.min.js"></script>
	<script type="text/javascript">      
		  $(function () {
		    var d = new Date();
		    var toDay = d.getDate() + '/' + (d.getMonth() + 1) + '/' + (d.getFullYear() + 543);


		    // กรณีต้องการใส่ปฏิทินลงไปมากกว่า 1 อันต่อหน้า ก็ให้มาเพิ่ม Code ที่บรรทัดด้านล่างด้วยครับ (1 ชุด = 1 ปฏิทิน)

		    $("#datepicker-th").datepicker({ dateFormat: 'dd/mm/yy', isBuddhist: true, defaultDate: toDay, dayNames: ['อาทิตย์', 'จันทร์', 'อังคาร', 'พุธ', 'พฤหัสบดี', 'ศุกร์', 'เสาร์'],
              dayNamesMin: ['อา.','จ.','อ.','พ.','พฤ.','ศ.','ส.'],
              monthNames: ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'],
              monthNamesShort: ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.']});

		    $("#datepicker-th-2").datepicker({ changeMonth: true, changeYear: true,dateFormat: 'dd/mm/yy', isBuddhist: true, defaultDate: toDay,dayNames: ['อาทิตย์','จันทร์','อังคาร','พุธ','พฤหัสบดี','ศุกร์','เสาร์'],
              dayNamesMin: ['อา.','จ.','อ.','พ.','พฤ.','ศ.','ส.'],
              monthNames: ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'],
              monthNamesShort: ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.']});

		    $("#datepicker-th-3").datepicker({ changeMonth: true, changeYear: true,dateFormat: 'dd/mm/yy', isBuddhist: true, defaultDate: toDay,dayNames: ['อาทิตย์','จันทร์','อังคาร','พุธ','พฤหัสบดี','ศุกร์','เสาร์'],
              dayNamesMin: ['อา.','จ.','อ.','พ.','พฤ.','ศ.','ส.'],
              monthNames: ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'],
              monthNamesShort: ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.']});              

     		$("#datepicker-en").datepicker({ dateFormat: 'dd/mm/yy'});

		    $("#inline").datepicker({ dateFormat: 'dd/mm/yy', inline: true });


			});
		</script>  
  <title>การขอหนังสือรับรอง</title>
  
</head>
<?php
include("conn.php");
?>
<script type="text/javascript">
   var globalSum= 0;
   function summerize(formfieldObj)
   {
globalSum = 0;
formulaObj = $(formfieldObj).parents("form");
$(formulaObj).find("input[type='radio']:checked").each(function()
{
 globalSum = parseInt($(this).val()) + globalSum;

//globalSum=  (globalSum*100)/20;
 $("#totalprice").html(globalSum);
 $("#totalprice-2").html(globalSum);
 $(formulaObj).find("input[name='total']").val(globalSum);
});
//alert(globalSum);
}
function getDate(){
    var today = new Date();
    document.getElementById("date").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
}
</script>

<style>
.swal-button--confirm {
      background-color: #DD6B55;
    }
body {
  padding: 0;
  margin: 0;
  align-items: center;
  justify-content: center;
 }
 input[type=button], input[type=submit], input[type=reset] {
  background-color: #4CAF50;
  font-size: 18px;
  border: none;
  border-radius: 10px;
  color: white;
  padding: 18px 32px;
  text-decoration: none;
  margin: 4px 2px;
  cursor: pointer;
}
a.button {
  background-color: #FF5733;
  font-size: 18px;
  border: none;
  border-radius: 10px;
  color: white;
  padding: 18px 32px;
  text-decoration: none;
  margin: 4px 2px;
  cursor: pointer;
}
/* The container */
.container {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Hide the browser's default radio button */
.container input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

/* Create a custom radio button */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 25px;
  width: 25px;
  background-color: #eee;
  border-radius: 50%;
}

/* On mouse-over, add a grey background color */
.container:hover input ~ .checkmark {
  background-color: #ccc;
}

/* When the radio button is checked, add a blue background */
.container input:checked ~ .checkmark {
  background-color: #2196F3;
}

/* Create the indicator (the dot/circle - hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the indicator (dot/circle) when checked */
.container input:checked ~ .checkmark:after {
  display: block;
}

/* Style the indicator (dot/circle) */
.container .checkmark:after {
 	top: 9px;
	left: 9px;
	width: 8px;
	height: 8px;
	border-radius: 50%;
	background: white;
}
.styled-select select {
    font-size: 20px; 
    border-radius: 15px;
    background:rgba(211, 250, 234, 1);    
    border: 1;
    overflow: hidden;
    padding-top: 5px;
    height: 45px;
    text-indent: 10px;
    color: #b30000;
    -webkit-appearance: none;
  -moz-border-radius:25px;
  -moz-box-shadow: 1px 1px 1px #ccc;
  -webkit-box-shadow: 1px 1px 1px 1px #ccc;
  box-shadow: 1px 2px 2px 2px #ccc;
}
input[type=text] {
  font-size:18px;
  padding: 8px 10px;
  margin: 8px 0;
  box-sizing: border-box;
}
input[type=text]:focus {
  background-color: lightblue;
}
.gray {
  border:2px solid #b3b3b3;
  background: #dddddd;
  border-radius:15px;
  -moz-border-radius:25px;
  -moz-box-shadow: 1px 1px 1px #ccc;
  -webkit-box-shadow: 1px 1px 1px 1px #ccc;
  box-shadow: 1px 2px 2px 2px #ccc;
}
.tbox {
border:2px solid #b3b3b3;
background:#cce6ff;
border-radius:15px;
-moz-border-radius:25px;
-moz-box-shadow: 1px 1px 1px #ccc;
-webkit-box-shadow: 1px 1px 1px 1px #ccc;
box-shadow: 1px 2px 2px 2px #ccc;
}

#myButton:hover {
  background-color: blue;
  color: white;
}
			.demoHeaders { margin-top: 2em; }
			#dialog_link {padding: .4em 1em .4em 20px;text-decoration: none;position: relative;}
			#dialog_link span.ui-icon {margin: 0 5px 0 0;position: absolute;left: .2em;top: 50%;margin-top: -8px;}
			ul#icons {margin: 0; padding: 0;}
			ul#icons li {margin: 2px; position: relative; padding: 4px 0; cursor: pointer; float: left;  list-style: none;}
			ul#icons span.ui-icon {float: left; margin: 0 4px;}
			ul.test {list-style:none; line-height:30px;}
</style>
<body>
  
<form action = "save_register.php" method = "post"  name="form1" id="form1" target="_self">
<table style="width:100%"  border="0" align="center" >
    <tr>
      <th colspan="4">
<!--      <img style="width:65%;" title="Help" src="images/banner_help.png" onmouseover="this.src='images/banner_help2.png'" onmouseout="this.src='images/banner_help.png'" /> -->
      <img style="width:75%;height:250px;"  title="Help" src="images/banner_one_stop.png" />      
    </th>
  </tr>
    <tr>
    <td  align="center" colspan="4"><div style="height: 80px; overflow:hidden;"><font size="6" color="#2300e6ff">💻 วัตถุประสงค์เพื่ออำนวยความสะดวกให้แก่บุคลากรในสังกัด 📲</div>
  </td>
  </tr> 
  <tr>
    <th  align="right" width="20%"><font size="4" color="#5c5c8a"><span style='font-size:30px;'>&#128227;</span> <u>หมายเหตุ</u></th>
    <td  align="right" width="30%"><a href="manual_register.pdf" target="_blank"><img SRC="images/manual.png" style="width:120px;"></a></td>
    <td  align="center" width="8%"><a href="login.php"><img SRC="images/login.png" style="width:120px;"></a></td>
    <td  align="left" width="42%"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>วันที่ขอหนังสือรับรอง</font>
    <input type="text" name="txt_date" id="txt_date" style="width: 120px;" class="gray" value="<?php echo date('Y-m-d'); ?>" readonly/></span>
    </td>        
  </tr>   
  <tr>
    <td  align="right"></td>
    <td align="left" colspan="2"><font size="4" color="#5c5c8a">&#128204; แบบฟอร์มนี้ออกแบบเพื่อให้บุคลากรยื่นความประสงค์ขอออกหนังสือรับรองในรูปแบบออนไลน์</td>
    <td align="left" rowspan="2"><a href="reg_list.php"><img SRC="images/Button-Blue-Image.png" style="width:200px;"></a></td>
  </tr> 
  <tr>
    <td  align="right"></td>
    <td  align="left"  colspan="2"><font size="4" color="#5c5c8a"><div style="height: 50px; overflow:hidden;">&#128204; ข้อมูลส่วนตัวของผู้ยื่นคำขอจะถือเป็น<font size="4" color="red">ความลับ<font size="4" color="#5c5c8a">เพื่อใช้การขออนุญาตออกหนังสือรับรองเท่านั้น</div></td>
  </tr>
  <tr>
    <td  align="center" colspan="4"><div style="height: 50px; overflow:hidden;"><font size="5" color="brown">👨‍🦰 กรุณาแจ้ง ชื่อ นามสกุล และรายละเอียดส่วนตัวในแบบฟอร์ม 👩‍🦰</div></td>
  </tr>
  <tr>
  <th  align="right" ><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ประเภทผู้ขอ</th>
  <td  align="left">
    <div class="styled-select">
        <select name="cbo_type" id="cbo_type" style="width: 500px;" required="true">
          <option value="1" selected="selected">ข้าราชการครูและบุคลากรทางการศึกษา </option>
          <option value="2">ข้าราชการบำนาญ</option>
          <option value="3">ลูกจ้างประจำ</option>
          <option value="4">พนักงานราชการ</option>
          <option value="5">อัตราจ้าง</option>
          <option value="6">อื่นๆ โปรดระบุ 👇</option>          
        </select>     
            <font size="3" color="red"><strong> *:เลือก</strong>
      </div>        
  </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>อื่นๆ ระบุ </th>
  <td  align="left">
      <input type="text" style="width: 500px;" name="txt_etc" id="txt_etc" class="gray"/ disabled></span>
  </td>  
  </tr> 
  <tr>
    <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ชื่อโรงเรียน</th>
    <td  align="left">
    <?php
				 $tmpnameschool=array();
		 
//				 $sql="select * from school where status=1 order by school_id";
				 $sql="select * from school order by school_id";         
				 $rt=mysqli_query($conn,$sql);
				 $countschool=mysqli_num_rows($rt);
				 $countschool--;
				 while($rc=mysqli_fetch_array($rt)){
					 $tmpidschool[]=$rc['school_id'];
					 $tmpnameschool[]=$rc['school_name'];
				 }
				 //print_r($tmpnameschool);
				 ?>
<div class="styled-select">                 
      <select name="cbo_school" id="cbo_school" style="width: 500px;">
            <option disabled selected value="">โปรดเลือก หน่วยงาน/โรงเรียน &#128071;</option>
              <?php 
				 for($i=0;$i<=$countschool;$i++){
				?>
            <option value="<?php echo $tmpidschool[$i];?>"><?php echo $tmpnameschool[$i];?></option>
              <?php
				 }
				 ?>
            </select>  
          </div>
    </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>กลุ่มงาน</font></th>
  <td  align="left">
      <input type="text" name="txt_group" id="txt_group" class="tbox" style="width: 500px;"/></span>
  </td>
  </tr>
  <tr>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ชื่อ-นามสกุล</font></th>
  <td  align="left">
      <input type="text" name="txt_name" id="txt_name" class="tbox" style="width: 500px;"/></span>
  </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ตำแหน่ง</font></th>
  <td  align="left">
      <input type="text" name="txt_pos" id="txt_pos" class="tbox" style="width: 500px;"/></span>
  </td>
  </tr> 
  <tr>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ระดับ/อันดับ</font></th>
  <td  align="left">
      <input type="text" name="txt_class" id="txt_class" class="tbox" style="width: 500px;"/></span>
  </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>อัตราเงินเดือน</font></th>
  <td  align="left">
      <input type="text" name="txt_salary" id="txt_salary" class="tbox" style="width: 500px;"/></span>
  </td>
  </tr> 
  <tr>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ปัจจุบันช่วยราชการที่</font></th>
  <td  align="left">
      <input type="text" name="txt_assistant" id="txt_assistant" class="tbox" style="width: 500px;"/></span><font size="3" color="red"><strong> :ถ้ามี</strong>
  </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>หมายเลขโทรศัพท์</font></th>
  <td  align="left">
      <input type="text" name="txt_tel" id="txt_tel" class="tbox" style="width: 500px;" required/></span>
      <font size="3" color="red"><strong> *:จำเป็น</strong>
  </td>
  </tr>
  <tr>
  <th  align="right" ><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>หนังสือรับรองประเภท</th>
  <td  align="left">
    <div class="styled-select">
        <select name="cbo_letter" id="cbo_letter" style="width: 500px;" required="true">
          <option value="1" selected="selected">เงินเดือน</option>
          <option value="2">การค้ำประกันบุคคล</option>
          <option value="3">การเป็นข้าราชการ</option>
          <option value="4">ความประพฤติ</option>
          <option value="5">การปฏิบัติงาน</option>
        </select>     
            <font size="3" color="red"><strong> *:เลือก</strong>
      </div>        
  </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>เริ่มปฏิบัติงานวันที่</font></th>
  <td  align="left">
      <input type="text" size="10" id="datepicker-th-2" name="date1" class="tbox" style="width: 500px;" placeholder="คลิกเลือกปฏิทิน &#128197;"/> </span>
      <font size="3" color="red"><strong> *:ระบุ</strong>
  </td>
  </tr> 
  <tr>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ถึงวันที่</font></th>
  <td  align="left">
      <input type="text" size="10" id="datepicker-th-3" name="date2" class="tbox" style="width: 500px;" placeholder="คลิกเลือกปฏิทิน &#128197;"/> </span>
      <font size="3" color="red"><strong> *:ระบุ</strong>
  </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>เพื่อนำไปใช้ประกอบเรื่อง</font></th>
  <td  align="left">
      <input type="text" name="txt_other" id="txt_other" class="tbox" style="width: 500px;"/></span><font size="3" color="red"><strong> :ระบุ</strong>
  </td>
  </tr>
  <tr>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>ช่องทางการรับเอกสาร</font></th>
  <td  align="left">
<label class="container">รับเอกสารด้วยตนเอง
  <input type="radio" checked="checked" name="selection_get" id="option1" value="1"> <!-- get_by_person=1 -->
  <span class="checkmark"></span>
</label>
<label class="container">รับเอกสารทางอีเมล์
  <input type="radio" name="selection_get" id="option2" value="2"> <!-- get_by_email=2 -->
  <span class="checkmark"></span>
</label>
      <font size="3" color="red"><strong> *:จำเป็น</strong>
  </td>
  <th  align="right"><font size="4" color="#5c5c8a"><span style='font-size:30px;'></span>อีเมล์ (e-mail) </font></th>
  <td  align="left">
      <input type="text" name="txt_email" id="txt_email" class="gray"style="width: 500px;" disabled/></span><font size="3" color="red"><strong> :ระบุ</strong>
  </td>  
  </tr>              
   <tr>  
  <td align="center" colspan="4">                    
  <input type="submit" id="myButton" class="button" value="ยืนยันบันทึกส่งคำร้อง 🖊"/>
  </td>              
  </tr>
  </table>
  
<script type="text/javascript">
// Get references to the select box and the input text field
//const mySelect = document.getElementById('Select-type');
const mySelect = document.getElementById('cbo_type');
const myInput1 = document.getElementById('txt_etc');
//const myInput2 = document.getElementById('txt_room');
// Add an event listener to the select box for the 'change' event
mySelect.addEventListener('change', function() {
  // Check if the selected value is 'disable'
  if (mySelect.value != '6') { //disable when select student
    // If it is, disable the input text field
    myInput1.disabled = true;
    myInput1.className = 'gray';    
    myInput2.disabled = true;
    myInput2.className = 'gray';    
  } else {
    // Otherwise, enable the input text field
    myInput1.disabled = false;
    myInput1.className = 'tbox';
    myInput2.disabled = false;
    myInput2.className = 'tbox';    
  }
});
// Optional: Set initial state on page load
// If the 'disable' option is selected by default, disable the input initially
if (mySelect.value === 'disable') {
  myInput.disabled = true;
}
//------------------------------------- Enable e-mail
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="selection_get"]');
    const myTextInput = document.getElementById('txt_email');

    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value == '2') {
                myTextInput.disabled = false;
                myTextInput.className = 'tbox';
            } else {
                myTextInput.disabled = true;
                myTextInput.className = 'gray';
                myTextInput.value = ''; // Optionally clear the text input when disabled
            }
        });
    });

    // Initial state: disable text input if 'disableText' is checked on load
    if (document.getElementById('option2').checked) {
        myTextInput.disabled = true;
        myTextInput.className = 'gray';
    }
});
</script>
  </form>
  <script>
   /* 
    document.querySelector('#form1').addEventListener('submit', function(e) {
      var form = this;
      var score = document.getElementById("totalprice").innerText;
      var q10 = document.forms.form1.question_10.value;
      var q11 = document.forms.form1.question_11.value;
  switch (true) {
  case score >= 20 : case q10==1: case q11==1:
    summary = 'มีภาวะซึมเศร้ารุนแรง';
    recommend = 'ควรปรึกษาแพทย์ เพื่อวินิจฉัยและบำบัดรักษา';
    icon_logo ="error";
    break;
  case score >= 15 && score < 20: // Multiple conditions in one case
    summary = 'มีภาวะซึมเศร้ามาก';
    recommend = 'ควรปรึกษาแพทย์ เพื่อวินิจฉัยและบำบัดรักษา';
    icon_logo ="error";        
    break;
  case score >= 10 && score < 15:
    summary = 'มีภาวะซึมเศร้าปานกลาง';
    recommend = 'ควรปรึกษาแพทย์ เพื่อวินิจฉัยและบำบัดรักษา';    
    icon_logo ="warning";    
    break;
  case score >= 5 && score < 10:
    summary = 'มีภาวะซึมเศร้าเล็กน้อย';
    recommend = 'ควรหากิจกรรมที่ช่วยผ่อนคลายอารมณ์';    
    icon_logo ="info";    
    break;
  default:
    summary = 'ไม่มีภาวะซึมเศร้า';
    recommend = 'ขณะนี้ยังไม่พบภาวะซึมเศร้าที่ชัดเจน';    
    icon_logo ="success";    
}
      e.preventDefault();
swal({
    title: "คุณ"+ summary,
    text: recommend,
    type: "success",
    icon: icon_logo,
}).then(function() {
//    window.location.href = "save_survey.php";
document.getElementById("score").value = score;
    form.submit();
});
    });

function enablePath() {
    document.getElementById('cbo_type').disabled= "";
}
  </script>
  <style>
    .swal-button--confirm {
      background-color:rgb(2, 128, 33);
    }
  </style>
  <div id="copyright">
  <div class="5grid-layout">
    <div class="row">
      <div class="12u" align="center">
			<img src="images/footer-person.png"alt="" width="60%">
	  </div>
    </div>
  </div>
</div>  
</body>
</html>
