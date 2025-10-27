<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: qualification.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Professional Qualifications/Affiliations:</td></tr>
	</table>
</td></tr>


<tr><td>
	<form name="frmEmployeeSearch" action="qualification.php" method="post">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if(!isset($_SESSION['sessGradationNo'])) { ?>
		<tr  bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> (Gradation No. <b><?php echo $_SESSION['sessGradationNo']; ?></b>)</font></td>
		</tr>
		<?php } ?>

		<tr  bgcolor="#FFFF99">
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
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlQualificationUpd	= "SELECT * FROM hrqualification WHERE QualificationID=".$_SESSION['UpdateID'];
	$resultQualificationUpd	= mysql_query($sqlQualificationUpd, $connHR);
	$rsQualificationUpd		= mysql_fetch_array($resultQualificationUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmQualification" action="qualificationBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmQualification" action="qualificationUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:200px">Affiliation</td>
			<td style="width:200px">Institution/ Organization</td>
			<td style="width:100px">Date</td>
			<td style="width:200px">Remarks</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
				<select name="cboAffiliation" style="width:180px">
				<?php
					$sqlAffiliation	= "SELECT * FROM hrtaffiliation ORDER BY AffiliationName";
					$resultAffiliation	= mysql_query($sqlAffiliation, $connHR);

					while ($rsAffiliation = mysql_fetch_array($resultAffiliation)) { ?>
					<option value="<?php echo $rsAffiliation['AffiliationID']; ?>" <?php if($rsAffiliation['AffiliationID'] == $rsQualificationUpd['AffiliationID']) echo "selected" ?> ><?php echo $rsAffiliation['AffiliationName']; ?></option>
				<?php }; ?>
				</select>
			</td>
			<td><input type="text" name="txtInstitution" maxlength="250" border="1" style="width:190px" value="<?php echo $rsQualificationUpd['Institute']; ?>" /></td>
			<td>
				<?php
					if($rsQualificationUpd['QualificationDate'] == ""){
						$strQualificationDate = "";
					} else {
						$strQualificationDate = $rsQualificationUpd['QualificationDate'];

						$strYear	= substr($strQualificationDate, 0,4);
						$strMonth	= substr($strQualificationDate, 5, 2);
						$strDate	= substr($strQualificationDate, 8, 2);
						$strQualificationDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtQualificationDate" id="txtQualificationDate" border="1" value="<?php echo $strQualificationDate; ?>" style="width:70px" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtQualificationDate'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td><input type="text" name="txtRemarks" maxlength="250" border="1" style="width:190px" value="<?php echo $rsQualificationUpd['Remarks']; ?>" /></td>
			<td align="center">
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:70px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:70px" />
			<?php } ?>
			</td>
		</tr>
	</table>
	</form>
</td></tr>



<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<?php
		$sqlQualification		= "SELECT *, hrtaffiliation.AffiliationName FROM hrqualification INNER JOIN hrtaffiliation ON hrqualification.AffiliationID=hrtaffiliation.AffiliationID WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY hrtaffiliation.AffiliationName ASC";
		$resultQualification	= mysql_query($sqlQualification, $connHR);

		while ($rsQualification = mysql_fetch_array($resultQualification)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:200px"><?php echo $rsQualification['AffiliationName']; ?></td>
			<td style="width:200px"><?php echo $rsQualification['Institute']; ?></td>
			<td style="width:100px"><?php echo $rsQualification['QualificationDate']; ?></td>
			<td style="width:200px"><?php echo $rsQualification['Remarks']; ?></td>
			<td align="center"><a href="qualificationUpdate.php?updateid=<?php echo $rsQualification['QualificationID']; ?>" title="Edit this Record">Edit</a></td>
		</tr>
	<?php } ?>
	</table>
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
