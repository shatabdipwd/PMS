<?php
	session_start();
	include_once("common/connection.php");
?>

<table width="100%" align="center" cellpadding="0" cellspacing="0" border="0" >
<tr height="100">
	<td align="center" valign="middle" style="background-image:url('../mages/banner1.jpg');">
		<div class="header">
<div class="header_left"></div>
<?php if($_SESSION['adminuserid']) { ?>
<div class="header_right" style="color:#fff; font-weight:bold; margin-right:20px;"> <?php echo ucfirst($_SESSION['fullname']);?> <br />
<span style="font-weight:normal;"><?php echo ucfirst($_SESSION['designation']);?></span>
<br />

<a href="logout.php">Logout</a><br />

</div>
<?php } ?>
</div>


	</td>
	
</tr>
</table>