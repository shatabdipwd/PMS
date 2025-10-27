<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>

	<?php include("third_party.php"); ?>
	<script language="javascript">
	function setfocus() {
		document.frmLogin.txtUserName.focus();
	}

	function checkEmpty() {
		if(document.frmLogin.txtUserName.value == '')
		{
			alert('Type an User Name...');
			document.frmLogin.txtUserName.focus();
			return false;
		}
		if(document.frmLogin.txtPassword.value == '')
		{
			alert('Type Password...');
			document.frmLogin.txtPassword.focus();
			return false;
		}
	}
	</script>

</head>


<body onLoad="setfocus();">
<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:968px; border:1px solid #ccc;">

<tr><td><?php include_once("common/header1.php"); ?></td></tr>

<tr>
<td valign="top" style="width:960px">

<form name="form1" method="post" action="login.php">
<table cellpadding="3" cellspacing="0" border="0" width="350px" style="border:1px solid #E4E3E6; margin:100px auto;">
		<tr>
<td colspan="2" align="left" valign="middle" bgcolor="#E7E6EB" style="padding:9px 5px;"><font color="CC0000"><B>Class 1 (Promotion) Focal Point Login Form</B></font></td></tr>
		<tr>
			<td align="left" width="100px">Username:</td>
			<td><input type="text" name="username" border="1" title="dd-mm--yyyy" style="width:220px" /></td>
		</tr>
		<tr>
			<td align="left">Password:</td>
			<td><input type="password" name="password" border="1" title="Enter National ID No" style="width:220px" /></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td align="left">
            <input type="submit" name="btnSubmit" value="Login" title="Click to Sign In" style="width:60px" />
			</td>
		</tr>
		<tr>
			<td colspan="2" align="center" height="10px" bgcolor="#FFFFFF"><?php if(isset($_REQUEST['msg'])) echo '<font color="#FF0000"><b>'.$_REQUEST['msg'].'</b></font>'; else echo '&nbsp;'?></td>
		</tr>
		</table>
 </form> 


</td>
</tr>
    

<!-- <tr><td align="center" valign="middle"><?php include_once("indexBody.php"); ?></td></tr> -->

<tr bgcolor="#4B8F3C"><td><?php include_once("common/footer.php"); ?></td></tr>

</table>
</body>
</html>
