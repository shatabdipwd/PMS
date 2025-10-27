<table align="center">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px;">
		<tr class="pageHeading"><td>Create and Edit Office Info.:</td></tr>
	</table>
</td></tr>
<!-- End of Page Caption -->
<!-- Data Editing Form -->
<tr><td>
	<form name="frmPosting" action="postingBodyInsertAction.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="1" width="100%" style="border-collapse:collapse" bordercolor="#999999">
		<tr bgcolor="#999999">
			<td style="width:400px"><b>Select an Office:</b></td>
			<td><b>List of Sub-Offices:</b></td>
		</tr>
		<!-- Select Offices START -->
		<tr>
			<td valign="top" align="center">
				<select name="cboZone" onfocus="listPosts(this.value)" onchange="listPosts(this.value)" style="width:390px" size="20">
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID<>0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID<>0 AND DivisionID=0 ORDER BY OfficeName	";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<!-- Other Posting Information START -->
			<td valign="top" align="center">
				<!-- place holder for offices diaplay-->
				<div id="holderPosts"><font color="#FF0000">Select an office from left side</font></div>
			</td>
			<!-- Other Posting Information END -->
		</tr>
		<!-- Select Offices END -->		
	</table>
	</form>
</td></tr>		
</table>