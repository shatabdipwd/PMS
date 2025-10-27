<table align="left" border="0" style="width:810px">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Create or Edit Posts of PWD:</td></tr>
	</table>
</td></tr>

<!-- Data Editing Form               -->
<tr><td>
	<form name="frmPosting" action="setPost.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="0" class="post-table" style="width:790px">
		<tr bgcolor="#999999">
			<td style="width:325px"><b>Select Office:</b></td>
			<td><b>Posts of the selected office:</b></td>
		</tr>


		<!-- Select Offices START -->
		<tr>
			<td valign="top" style="border-right:1px solid #999999;"?>
				<select name="cboZone" id="cboZone" onchange="listPosts()" onfocus="listPosts()" style="width:320px" size="20">
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['cboZone'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID<>0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['cboZone'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID<>0 AND DivisionID=0 ORDER BY OfficeName	";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['cboZone'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>
				<?php } 
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID<>0 ORDER BY OfficeName	";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['cboZone'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>
				<?php }	?>
				</select>
			</td>
					
			<!-- Other Post Information START -->
			<td valign="top">
				<div id="post_list_table"></div>
				<table border="1" cellpadding="3" cellspacing="0" width="100%" id="post-entry" style="border-collapse: collapse;display:none;">
					<tr>
						<td width="45%" align="left"><b>Post Name:</b></td>
						<td width="55%" align="left"><input type="text" name="PostName" id="PostName"  /></td>
					</tr>
					<tr>
					<?php 
						$sqlDes="SELECT DesignationID, DesignationName FROM hrtdesignation";
						$resultDes= mysql_query($sqlDes, $connHR);
					?>
					<td align="left"><b>Equivalent Designation:</b></td>
					<td align="left">
						<select name="DesignationID" id="DesignationID" onchange="JavaScript: document.frmPosting.PostName.value=this.options[this.selectedIndex].text">												
						<?php while ($rsDes = mysql_fetch_array($resultDes)) { ?>
						<option value="<?php echo $rsDes['DesignationID']; ?>"><?php echo $rsDes['DesignationName']; ?></option>
						<?php } ?>
						</select>
					</td>
					</tr>
					<tr>
					<?php 
						$sqlDes="SELECT OfficeID, OfficeName FROM hrtoffice ORDER BY OfficeName";
						$resultDes= mysql_query($sqlDes, $connHR);
					?>
					<td align="left"><b>Office Name:</b></td>
					<td align="left">
						<select name="NewOfficeID" id="NewOfficeID">												
						<?php while ($rsDes = mysql_fetch_array($resultDes)) { ?>
						<option value="<?php echo $rsDes['OfficeID'];?>"><?php echo $rsDes['OfficeName']; ?></option>
						<?php } ?>
						</select>
					</td>
					</tr>
					<tr>
						<td width="45%" align="left"><b>Phone (Off.):</b></td>
						<td width="55%" align="left"><input type="text" name="Phone" id="Phone"  /></td>
					</tr>
					<tr>
						<td width="45%" align="left"><b>Phone (Res.):</b></td>
						<td width="55%" align="left"><input type="text" name="PhoneRes" id="PhoneRes"  /></td>
					</tr>
					<tr>
						<td width="45%" align="left"><b>Fax:</b></td>
						<td width="55%" align="left"><input type="text" name="Fax" id="Fax"  /></td>
					</tr>
					<tr>
						<td width="45%" align="left"><b>Email:</b></td>
						<td width="55%" align="left"><input type="text" name="PEmail" id="PEmail"  /></td>
					</tr>
					<tr>
						<td align="right">&nbsp;</td>
						<td align="left"><input type="hidden" name="post_edit" id="post_edit" value="add"  /><input type="submit" name="post_save" value="Save" style="width:60px;float:left;margin-right:5px;" class="pointer_cursor" /><span onclick="hidePostEntry()" class="cancel_btn pointer_cursor">Cancel</span></td>
					</tr>
				</table>					
			</td>
			<!-- Other Posting Information END -->
		</tr>
		<!-- Select Offices END -->
	</table>
	</form>
</td></tr>		
</table>