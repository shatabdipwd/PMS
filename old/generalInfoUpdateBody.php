<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: generalInfo.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>General Information:</td></tr>
	</table>
</td></tr>

<tr><td>
	<form name="frmEmployeeSearch" action="generalInfo.php" method="post" onSubmit="return checkEmptyGradation();">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if(!isset($_SESSION['sessGradationNo'])) { ?>
		<tr  bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> (Gradation No. <b><?php echo $_SESSION['sessGradationNo']; ?></b>)</font></td>
		</tr>
		<?php } ?>

		<tr bgcolor="#FFFF99">
			<td align="center">
			<b>Enter Gradation No.:</b>
			<input type="text" name="txtSearchGradation" size="15" maxlength="16" value="<?php echo $_SESSION['sessGradationNo']; ?>" />&nbsp;
			<input type="submit" name="btnSearch" value=" Go " />&nbsp;&nbsp;
			<a href="javascript: showSearch();"><img src="images/search.gif" alt="Search Employee" border="0" /></a>
			</td>
		</tr>
	</table>
	</form>
</td></tr>
<tr><td>&nbsp;</td></tr>


<tr><td>
<?php
	if(isset($_REQUEST['updateid'])) {
		$iUpdateID = $_REQUEST['updateid'];
	} else {
		$iUpdateID = $_SESSION['sessEmpID'];
	}
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlPersonnelUpd	= "SELECT * FROM hrpersonnel WHERE EmpID=".$_SESSION['UpdateID'];
	$resultPersonnelUpd	= mysql_query($sqlPersonnelUpd, $connHR);
	$rsPersonnelUpd		= mysql_fetch_array($resultPersonnelUpd);
?>
	<form name="frmGeneralInformation" action="generalInfoUpdateBodyAction.php" enctype="multipart/form-data" method="post" onSubmit="return checkEmpty();">
	<!-- Table 02 :: START -->
	<table align="left" cellpadding="0" cellspacing="0" border="0" style="width:810px">
	<tr><td valign="top" style="width:600px">
	<!-- Table 03 :: START -->
		<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
		<tr>
			<td style="width:115px">&nbsp;Gradation No.:</td>
			<td style="width:485px"><input type="text" name="txtGradationNo" maxlength="100" border="1" style="width:100px" value="<?php echo $rsPersonnelUpd['GradationNo']; ?>" /></td>
		</tr>
		<tr>
			<td>&nbsp;Full Name:</td>
			<td><input type="text" name="txtFullName" maxlength="1000" border="1" style="width:450px" value="<?php echo $rsPersonnelUpd['FullName']; ?>" /></td>
		</tr>
		<tr>
			<td>&nbsp;Father's Name:</td>
			<td><input type="text" name="txtFatherName" maxlength="255" border="1" style="width:450px" value="<?php echo $rsPersonnelUpd['FatherName']; ?>" /></td>
		</tr>
		<tr>
			<td>&nbsp;Mother's Name:</td>
			<td><input type="text" name="txtMotherName" maxlength="255" border="1" style="width:450px" value="<?php echo $rsPersonnelUpd['MotherName']; ?>" /></td>
		</tr>

		<tr><td colspan="2">
			<!-- Innser Table :: START -->
			<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
			<tr>
				<td style="width:110px">&nbsp;National ID No.:</td>
				<td style="width:180px"><input type="text" name="txtNationalID" maxlength="100" border="1" style="width:142px" value="<?php echo $rsPersonnelUpd['NationalID']; ?>" /></td>
				<td style="width:110px">Date of Birth:</td>
				<td style="width:180px">
				<?php
					if($rsPersonnelUpd['DOB'] != "") {
						$strDateOfBirth = $rsPersonnelUpd['DOB'];

						$strYear	= substr($strDateOfBirth, 0,4);
						$strMonth	= substr($strDateOfBirth, 5, 2);
						$strDate	= substr($strDateOfBirth, 8, 2);
						$strDateOfBirth = $strDate."-".$strMonth."-".$strYear;
					} else {
						$strDateOfBirth = "";
					}
				?>
					<input type="text" name="txtDateOfBirth" id="txtDateOfBirth" border="1" value="<?php echo $strDateOfBirth; ?>" />
					<a href="#" onClick="cdp1.showCalendar(this, 'txtDateOfBirth'); return false;"><img src="images/calendar.png" border="0"></a>
				</td>
			</tr>
			<tr>
				<td style="width:110px">&nbsp;Home District:</td>
				<td style="width:180px">
				<select name="cboDistrict" style="width:145px">
				<?php
					$sqlDistrict	= "SELECT * FROM hrtdistrict";
					$resultDistrict	= mysql_query($sqlDistrict, $connHR);
	
					while ($rsDistrict = mysql_fetch_array($resultDistrict)) { ?>
					<option value="<?php echo $rsDistrict['DistrictID']; ?>" <?php if($rsPersonnelUpd['DistrictID'] == $rsDistrict['DistrictID']) echo "selected"; ?> ><?php echo $rsDistrict['DistrictName']; ?></option>
				<?php }; ?>
				</select>
				</td>
				<td>Gender:</td>
				<td>
				<select name="cboGender" style="width:145px">
				<?php
					$sqlSex		= "SELECT * FROM hrtsex";
					$resultSex	= mysql_query($sqlSex, $connHR);
	
					while ($rsSex = mysql_fetch_array($resultSex)) { ?>
					<option value="<?php echo $rsSex['SexID']; ?>" <?php if($rsPersonnelUpd['SexID'] == $rsSex['SexID']) echo "selected"; ?> ><?php echo $rsSex['SexName']; ?></option>
				<?php }; ?>
				</select>
				</td>
			</tr>
			<tr>
				<td>&nbsp;Religion:</td>
				<td>
				<select name="cboReligion" style="width:145px">
				<?php
					$sqlReligion	= "SELECT * FROM hrtreligion";
					$resultReligion	= mysql_query($sqlReligion, $connHR);
	
					while ($rsReligion = mysql_fetch_array($resultReligion)) { ?>
					<option value="<?php echo $rsReligion['ReligionID']; ?>" <?php if($rsPersonnelUpd['ReligionID'] == $rsReligion['ReligionID']) echo "selected"; ?> ><?php echo $rsReligion['ReligionName']; ?></option>
				<?php }; ?>
				</select>
				</td>
				<td>Marital Status:</td>
				<td>
				<select name="cboMaritalStatus" style="width:145px">
				<?php
					$sqlMaritalStatus	= "SELECT * FROM hrtmaritalstatus";
					$resultMaritalStatus	= mysql_query($sqlMaritalStatus, $connHR);
	
					while ($rsMaritalStatus = mysql_fetch_array($resultMaritalStatus)) { ?>
					<option value="<?php echo $rsMaritalStatus['MaritalStatusID']; ?>" <?php if($rsPersonnelUpd['MaritalStatusID'] == $rsMaritalStatus['MaritalStatusID']) echo "selected"; ?> ><?php echo $rsMaritalStatus['MaritalStatusName']; ?></option>
				<?php }; ?>
				</select>
				</td>
			</tr>
			<tr>
				<td>&nbsp;Blood Group:</td>
				<td>
				<select name="cboBloodGroup" style="width:145px">
				<?php
					$sqlBloodGroup	= "SELECT * FROM hrtbloodgroup";
					$resultBloodGroup	= mysql_query($sqlBloodGroup, $connHR);
	
					while ($rsBloodGroup = mysql_fetch_array($resultBloodGroup)) { ?>
					<option value="<?php echo $rsBloodGroup['BloodGroupID']; ?>" <?php if($rsPersonnelUpd['BloodGroupID'] == $rsBloodGroup['BloodGroupID']) echo "selected"; ?> ><?php echo $rsBloodGroup['BloodGroupName']; ?></option>
				<?php }; ?>
				</select>
				</td>
				<td>Select Image:</td>
				<td><input type="file" name="txtImage" border="1" size="10" /></td>
			</tr>
			</table>
			<!-- Innser Table :: END -->
		</td></tr>
		</table>
		<!-- Table 03 :: END -->
		</td>
		<td align="center" valign="top">
			<?php if($rsPersonnelUpd['ImagePath'] == "" ) { ?>
			<img src="images/PP/PP.gif" width="150px" height="200px" border="1px" title="Photograph" />
			<?php }else { ?>
			<img src="images/PP/<?php echo $rsPersonnelUpd['ImagePath']; ?>" border="1px" title="Photograph" />
			<?php } ?>
		</td>
		</tr>
	</table>
	<!-- Table 02 :: END -->
</td></tr>

<tr><td>
	<!-- Table 04 :: START -->
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
		<tr>
			<td>&nbsp;Phone (Residence):</td>
			<td><input type="text" name="txtPhoneResidence" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['PhoneRes']; ?>" /></td>
			<td>Phone (Mobile):</td>
			<td><input type="text" name="txtPhoneMobile" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['PhoneMobile']; ?>" /></td>
		</tr>


		<tr>
			<td valign="top" style="width:115px">&nbsp;Present Address:</td>
			<td style="width:290px"><textarea name="txtPresentAddress" rows="2" style="width:240px"><?php echo $rsPersonnelUpd['AddressPresent']; ?></textarea></td>
			<td valign="top" style="width:115px">
				Permanent Address:<br />
				Post Office:
			</td>
			<td style="width:290px">
				<input type="text" name="txtPermanentAddress" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['AddressPermanent']; ?>" />
				<input type="text" name="txtPermanentPO" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['PerPO']; ?>" />
			</td>
		</tr>


		<tr>
			<td valign="top" style="width:115px">&nbsp;Thana:</td>
			<td style="width:290px"><input type="text" name="txtPresentThana" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['PreThana']; ?>" /></td>
			<td valign="top" style="width:115px">&nbsp;Thana:</td>
			<td style="width:290px"><input type="text" name="txtPermanentThana" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['PerThana']; ?>" /></td>
		</tr>
		<tr>
			<td valign="top" style="width:115px">&nbsp;District:</td>
			<td style="width:290px">
				<select name="cboPresentDistrict" style="width:245px">
				<?php
					$sqlDistrict1	= "SELECT * FROM hrtdistrict";
					$resultDistrict1	= mysql_query($sqlDistrict1, $connHR);
	
					while ($rsDistrict1 = mysql_fetch_array($resultDistrict1)) { ?>
					<option value="<?php echo $rsDistrict1['DistrictID']; ?>" <?php if($rsPersonnelUpd['PreDistrictID'] == $rsDistrict1['DistrictID']) echo "selected"; ?> ><?php echo $rsDistrict1['DistrictName']; ?></option>
				<?php }; ?>
				</select>
			</td>
			<td valign="top" style="width:115px">&nbsp;District:</td>
			<td style="width:290px">
				<select name="cboPermanentDistrict" style="width:245px">
				<?php
					$sqlDistrict2	= "SELECT * FROM hrtdistrict";
					$resultDistrict2	= mysql_query($sqlDistrict2, $connHR);
	
					while ($rsDistrict2 = mysql_fetch_array($resultDistrict2)) { ?>
					<option value="<?php echo $rsDistrict2['DistrictID']; ?>" <?php if($rsPersonnelUpd['PerDistrictID'] == $rsDistrict2['DistrictID']) echo "selected"; ?> ><?php echo $rsDistrict2['DistrictName']; ?></option>
				<?php }; ?>
				</select>
			</td>
		</tr>


		<tr>
			<td>&nbsp;Email (personal):</td>
			<td><input type="text" name="txtEmail" maxlength="255" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['Email']; ?>" /></td>
			<td>Tax ID No.:</td>
			<td><input type="text" name="txtTaxID" maxlength="255" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['TaxID']; ?>" /></td>
		</tr>
		<tr>
			<td colspan="2">&nbsp;I am currently availing Govt. Accommodation: <input type="checkbox" name="rdoGovtAccomodation" <?php if ($rsPersonnelUpd['GovtAccomodation'] == 1) { echo "checked";} ?> /></td>
			<td colspan="2">I am a Freedom Fighter: <input type="checkbox" name="rdoFreedomFighter" <?php if ($rsPersonnelUpd['FreedomFighter'] == 1) { echo "checked";} ?> /></td>
		</tr>
		<tr><td colspan="4" align="center">
			<input type="submit" name="btnUpdate" value="Update" style="width:100px" />
			<input type="reset" name="btnReset" value="Cancel" style="width:100px" />
		</td></tr>
	</table>
	<!-- Table 04 :: END -->
	</form>
</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>




<table id="calendarTable">
	<tbody id="calendarTableHead">
		<tr>
			<td colspan="4" align="left">
				<select id="selectMonth">
					<option value="0">January</option>
					<option value="1">February</option>
					<option value="2">March</option>
					<option value="3">April</option>
					<option value="4">May</option>
					<option value="5">June</option>
					<option value="6">July</option>
					<option value="7">August</option>
					<option value="8">September</option>
					<option value="9">October</option>
					<option value="10">November</option>
					<option value="11">December</option>
				</select>
			</td>
			<td colspan="2" align="center"><select id="selectYear"></select></td>
			<td align="right"><a href="#" id="closeCalendarLink">X</a></td>
		</tr>
	</tbody>
	<tbody id="calendarTableDays">
		<tr id="calenderDaysIndex">
			<td>Mo</td><td>Tu</td><td>We</td><td>Thu</td><td>Fr</td><td>Sa</td><td>Su</td>
		</tr>
	</tbody>
	<tbody id="calendar"></tbody>
</table>