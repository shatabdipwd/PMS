<?php $_SESSION['sessUserName'] = NULL; ?>
<form name="frmLogin" action="loginAction.php" method="post" onsubmit="return checkEmpty();">
	<table align="center" cellpadding="0" cellspacing="0" border="0" width="100%">
	<tr><td align="center" valign="middle" height="400">

	<table border="1" style="border-collapse:collapse; border-color:'#COCOCO'" cellpadding="0" cellspacing="0">
	<tr><td>
		<table cellpadding="3" cellspacing="0" border="0" width="250px">
		<tr>
			<td colspan="2" align="center" valign="middle" bgcolor="#COCOCO"><font color="CC0000" size="+1"><B>Sign In</B></font></td></tr>
		<tr>
			<td align="left" width="80px"><b>User Name:</b></td>
			<td><input type="text" name="txtUserName" border="1" title="Enter User Name" style="width:150px" /></td>
		</tr>
		<tr>
			<td align="left"><b>Password:</b></td>
			<td><input type="password" name="txtPassword" border="1" title="Enter Password" style="width:150px" /></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td align="center">
				<input type="submit" name="btnSubmit" value="Login" title="Click to Sign In" style="width:100px" />
			</td>
		</tr>
		<tr>
			<td colspan="2" align="center" height="10px" bgcolor="#FFFFFF"><?php if(isset($_REQUEST['err'])) echo '<font color="#FF0000"><b>'.$_REQUEST['err'].'</b></font>'; else echo '&nbsp;'?></td>
		</tr>
		</table>
	</td></tr>

	</table>
</form>