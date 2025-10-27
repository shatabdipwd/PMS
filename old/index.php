<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>

	<link rel="stylesheet" type="text/css" href="common/hr.css" />
    <link rel="stylesheet" type="text/css" href="common/custom.css" />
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


<body onLoad="setfocus();" style="border:1px solid #ccc;">
<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:968px; border:1px solid #ccc;">

<tr><td colspan="2"><?php include_once("common/header1.php"); ?></td></tr>

<tr>
<td valign="top" style="width:220px;"><?php include_once("common/home_left.php"); ?></td>

<td valign="top" style="width:740px"><?php include_once("indexbodynew.php"); ?></td>
</tr>
    

<!-- <tr><td align="center" valign="middle"><?php include_once("indexBody.php"); ?></td></tr> -->

<tr bgcolor="#4B8F3C"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>

</table>
</body>
</html>
