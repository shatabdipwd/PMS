<?php
	session_start();
	include_once("common/connection.php");
?>

<table width="100%" align="center" cellpadding="0" cellspacing="0" border="0" >
<tr height="100">
	<td align="center" valign="middle" style="background-image:url('mages/banner1.jpg');">
		<div class="header">
<div class="header_left"></div>
<?php if($_SESSION['sessGradationNo']) { ?>
<div class="header_right" style="color:#fff; font-weight:bold; margin-right:20px;"> <?php echo ucfirst($_SESSION['FullName']);?> <br />
<span style="font-weight:normal;"><?php echo ucfirst($_SESSION['DesignationName']);?></span>
<br />
<?php if($_SESSION['OfficeName']) { ?><span style="font-weight:normal;"><?php echo ucfirst($_SESSION['OfficeName']);?></span> <br />  <?php } ?>
<a href="logout.php">Logout</a><br />
<a href="fullpds.php" style="margin-right:30px; color:#fff; text-decoration:underline;" target="_blank">Show Full PDS</a> <a href="#" style="color:#fff; text-decoration:underline;">Download PDS Form</a>
</div>
<?php } ?>
</div>


	</td>
	
</tr>
</table>