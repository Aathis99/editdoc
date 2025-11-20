<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>Login Upload Content</title>
<LINK REL="SHORTCUT ICON" HREF="images/thinking-cartoon.png" style="width:50px; height:50px;">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<!-- 
<LINK REL="SHORTCUT ICON" HREF="images/icon-emoji-teacher-png.png" style="width:50px; height:50px;">
 -->
<style> 
input {
    border: none;
    background: transparent;
	 line-height: 1.2em;
  font-size:15.83px;
font-family:inherit;
}
button {  
  color: white;    
margin: 0px 0;  
  border: none;  
  cursor: pointer;  
  
 padding: 0px 0px;  
  width: 10%;  
  opacity: 0.9;  
}  
/* The following tag selector hover use the opacity property for the Button which select button when you mouse over it. */  
button:hover {  
opacity: 1;  
} 
</style> 
</head>

<body bgcolor="#ffffff" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" style="height:100%">
<center>
<div class="centered-content">
<form action="chklogin.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" >
<table style="width:1000px"  border="0" align="center" >
    <tr>
    <td align="left" width="50%"><a href="index.php"><img SRC="images/BackButton-150x150.png" style="width:50px; height:50px;"></a></td>
  </tr>
</table>
<!-- Save for Web Slices (bg-login.psd) -->
<table id="Table_01" width="1360" height="653" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td>
			<img src="images/bg-login_01.gif" width="682" height="380" alt=""></td>
		<td colspan="5">
			<img src="images/bg-login_02.gif" width="187" height="380" alt=""></td>
		<td>
			<img src="images/bg-login_03.gif" width="491" height="380" alt=""></td>
	</tr>
	<tr>
		<td>
			<img src="images/bg-login_04.gif" width="682" height="21" alt=""></td>
		<td colspan="5">
<!--			<img src="images/bg-login_05.gif" width="187" height="21" alt=""> -->
<div class="abc">
        <input name="loginuser" type="text" id="loginuser" size="17" width="102" placeholder="User Log In" autocomplete="nope"/>
</div>		
			</td>
		<td>
			<img src="images/bg-login_06.gif" width="491" height="21" alt=""></td>
	</tr>
	<tr>
		<td>
			<img src="images/bg-login_07.gif" width="682" height="19" alt=""></td>
		<td colspan="5">
			<img src="images/bg-login_08.gif" width="187" height="19" alt=""></td>
		<td>
			<img src="images/bg-login_09.gif" width="491" height="19" alt=""></td>
	</tr>
	<tr>
		<td>
			<img src="images/bg-login_10.gif" width="682" height="22" alt=""></td>
		<td colspan="5">
	<!--		<img src="images/bg-login_11.gif" width="187" height="22" alt="">  -->
        <input name="loginpass"  type="password" id="loginpass" size="17" width="102" placeholder="User Password" autocomplete="new-password"/>			
			</td>
		<td>
			<img src="images/bg-login_12.gif" width="491" height="22" alt=""></td>
	</tr>
	<tr>
		<td colspan="7">
			<img src="images/bg-login_13.gif" width="1360" height="34" alt=""></td>
	</tr>
	<tr>
		<td colspan="2">
			<img src="images/bg-login_14.gif" width="699" height="32" alt=""></td>
		<td>
<!--			<img src="images/bg-login_15.gif" width="79" height="32" alt="">  -->
	<input type="image" src="images/bg-login_15.gif" alt="Submit">		
			</td>
		<td>
			<img src="images/bg-login_16.gif" width="9" height="32" alt=""></td>
		<td>
<!--			<img src="images/bg-login_17.gif" width="77" height="32" alt="">   -->
<button type="reset" height="32"><img src="images/bg-login_17.gif" height="32" alt="Clear"></button>
			</td>
		<td colspan="2">
			<img src="images/bg-login_18.gif" width="496" height="32" alt=""></td>
	</tr>
	<tr>
		<td colspan="2">
			<img src="images/bg-login_19.gif" width="699" height="144" alt=""></td>
		<td colspan="3">
			<img src="images/bg-login_20.gif" width="165" height="144" alt=""></td>
		<td colspan="2">
			<img src="images/bg-login_21.gif" width="496" height="144" alt=""></td>
	</tr>
	<tr>
		<td>
			<img src="images/spacer.gif" width="682" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="17" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="79" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="9" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="77" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="5" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="491" height="1" alt=""></td>
	</tr>
</table>
<!-- End Save for Web Slices -->
<script>
$(function(){
  $("#loginuser").focus();
});
$(document).ready(function(){
    $('.abc input:text').val('');    
});
</script>
</form>
</div>
</center>
</body>
</html>