<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: disciplinaryActions.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Disciplinary Actions/Criminal Prosecutions:</td></tr>
	</table>
</td></tr>

<tr><td>
	<form name="frmEmployeeSearch" action="disciplinaryActions.php" method="post">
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

<tr><td>
	<?php
		$iUpdateID				= $_REQUEST['updateid'];
		$_SESSION['UpdateID']	= $iUpdateID;

		$sqlDisciplinaryActionUpd	= "SELECT * FROM hrdisciplinaryaction WHERE DisciplinaryActionID=".$_SESSION['UpdateID'];
		$resultDisciplinaryActionUpd	= mysql_query($sqlDisciplinaryActionUpd, $connHR);
		$rsDisAcDetailsUpd 			= mysql_fetch_array($resultDisciplinaryActionUpd);
	?>

		<?php if ($_SESSION['UpdateID'] == NULL) { ?>
		<form name="frmDisciplinaryActions" action="disciplinaryActionsBodyAction.php" method="post" onsubmit="return checkEmpty();">
		<?php } else { ?>
		<form name="frmDisciplinaryActions" action="disciplinaryActionsUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
		<?php } ?>
		<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:80px">Disciplinary Case Filed</td>
			<td style="width:80px">Proceeding Drawn</td>
			<td style="width:140px">Nature of Offence</td>
			<td style="width:140px">Punishment</td>
			<td style="width:100px">Date</td>
			<td style="width:150px">Remarks</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td align="center"><input type="checkbox" name="chkDisciplinaryCaseFiled" <?php if ($rsDisAcDetailsUpd['DisciplinaryCaseFiled'] == 1) {echo "checked='checked'";} ?> ></td>
			<td align="center"><input type="checkbox" name="chkProceedingDrawn" <?php if ($rsDisAcDetailsUpd['ProceedingDrawn'] == 1) {echo "checked='checked'";} ?> ></td>
			<td><input type="text" name="txtNatureOfOffence" maxlength="1000" border="1" style="width:130px" value="<?php echo $rsDisAcDetailsUpd['NatureOfOffence']; ?>" /></td>
			<td><input type="text" name="txtPunishment" maxlength="1000" border="1" style="width:130px" value="<?php echo $rsDisAcDetailsUpd['Punished']; ?>" /></td>
			<td>
				<?php
					$strPunishedDate = $rsDisAcDetailsUpd['PunishedDate'];

					$strYear	= substr($strPunishedDate, 0,4);
					$strMonth	= substr($strPunishedDate, 5, 2);
					$strDate	= substr($strPunishedDate, 8, 2);
					if($strPunishedDate == "") {
						$strPunishedDate = "";
					} else {
						$strPunishedDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateOffence" id="txtDateOffence" border="1" style="width:70px" value="<?php echo $strPunishedDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateOffence'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td><input type="text" name="txtRemarks" maxlength="1000" border="1" style="width:140px" value="<?php echo $rsDisAcDetailsUpd['Remarks']; ?>" /></td>
			<td>
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:60px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:60px" />
			<?php } ?>
			</td>
		</tr>
	</table>
	</form>
</td></tr>

<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px;">
	<?php
		$iCounter = 0;
		$sqlDisAcDetails	= "SELECT * FROM hrdisciplinaryaction WHERE EmpID=".$_SESSION['sessEmpID'];
		$resultDisAcDetails	= mysql_query($sqlDisAcDetails, $connHR);

		while ($rsDisAcDetails = mysql_fetch_array($resultDisAcDetails)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:78px" align="center"><?php if ($rsDisAcDetails['DisciplinaryCaseFiled'] == 1){echo "Yes";} else {echo "No";} ?></td>
			<td style="width:79px" align="center"><?php if ($rsDisAcDetails['ProceedingDrawn'] == 1){echo "Yes";} else {echo "No";} ?></td>
			<td style="width:149px"><?php echo $rsDisAcDetails['NatureOfOffence']; ?>&nbsp;</td>
			<td style="width:149px"><?php echo $rsDisAcDetails['Punished']; ?>&nbsp;</td>
			<td style="width:100px"><?php echo $rsDisAcDetails['PunishedDate']; ?>&nbsp;</td>
			<td style="width:149px"><?php echo $rsDisAcDetails['Remarks']; ?>&nbsp;</td>
			<td align="center"><a href="disciplinaryActionsUpdate.php?updateid=<?php echo $rsDisAcDetails['DisciplinaryActionID']; ?>" title="Edit this Record">Edit</a></td>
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