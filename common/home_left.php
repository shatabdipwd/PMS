<form name="form1" method="post" action="#">
<table cellpadding="3" cellspacing="0" border="0" width="220px" style="border:1px solid #E4E3E6;">
		<tr>
			<td colspan="2" align="left" valign="middle" bgcolor="#E7E6EB" style="padding:9px 5px;"><font color="CC0000"><B>User Login Form</B></font></td></tr>
		<tr>
			<td align="left" width="100px">Date of Birth:</td>
			<td><input type="text" name="dateofbirth" border="1" title="dd-mm--yyyy" style="width:120px" /><br />
            &nbsp;&nbsp; dd-mm-yyyy</td>
		</tr>
		<tr>
			<td align="left">National ID:</td>
			<td><input type="text" name="nationalid" border="1" title="Enter National ID No" style="width:120px" /></td>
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
        
        
        
        <div class="links">
        <table cellpadding="3" cellspacing="0" border="0" width="220px" style="border:1px solid #E4E3E6;">
		
        <tr>
	<td colspan="2" align="left" valign="middle" bgcolor="#E7E6EB" style="padding:9px 5px;"><font color="CC0000"><B>Quick Links</B></font></td>
        </tr>
        </table>
        <ul>
        <li><a href="class1.php">Grade 9 & Above Officers List</a></li>
        <li><a href="class2.php">Sub-Assistant Engineers List</a></li>
        <li><a href="deputation.php">Officers in Deputation</a></li>
         <li><a href="lien.php">Officers on Lien</a></li>
          <li><a href="reserve.php">Officers in Reserve</a></li>

        </ul>
        </div>
        
        <table cellpadding="3" cellspacing="0" border="0" width="220px" style="border:1px solid #E4E3E6;">
		<tr>
			<td colspan="2" align="left" valign="middle" bgcolor="#E7E6EB" style="padding:9px 5px;"><font color="CC0000"><B>Query Form</B></font></td></tr>
		<tr>
			<td align="left" width="100px">Fullname:</td>
			<td><input type="text" name="fullname" border="1" title="Enter User Name" style="width:120px" /></td>
		</tr>
        
        <tr>
			<td align="left" width="100px">Designation:</td>
			<td><input type="text" name="designation" border="1" title="Enter User Name" style="width:120px" /></td>
		</tr>
        
		<tr>
			<td align="left" valign="middle">Message:</td>
			<td><textarea style="width:120px"></textarea></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td align="left">
            <input type="submit" name="btnSubmit" value="Send" title="Click to Sign In" style="width:60px" />
			</td>
		</tr>
		<tr>
			<td colspan="2" align="center" height="10px" bgcolor="#FFFFFF"><?php if(isset($_REQUEST['err'])) echo '<font color="#FF0000"><b>'.$_REQUEST['err'].'</b></font>'; else echo '&nbsp;'?></td>
		</tr>
		</table>