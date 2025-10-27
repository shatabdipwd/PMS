<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: serviceExam.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Service Examination</td></tr>
	</table>
</td></tr>

<tr><td>
	<form name="frmEmployeeSearch" action="serviceExam.php" method="post">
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

	$sqlServiceExamUpd	= "SELECT * FROM hrserviceexam WHERE ServiceExamID=".$_SESSION['UpdateID'];
	$resultServiceExam	= mysql_query($sqlServiceExamUpd, $connHR);
	$rsServiceExam 		= mysql_fetch_array($resultServiceExam);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmServiceExam" action="serviceExamBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmServiceExam" action="serviceExamUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>

	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:170px">Examination</td>
			<td style="width:110px">Gazet Memo No.</td>
			<td style="width:100px">Gazet Date</td>
			<td style="width:120px">Exemp. Memo No.</td>
			<td style="width:100px">Exemp. Date</td>
			<td style="width:100px">Remark</td>
			<td>&nbsp;</td>
		<tr>
			<td>
				<select name="cboExamination" style="width:150px">
				<?php
					$sqlExam		= "SELECT * FROM hrtexam";
					$resultExam		= mysql_query($sqlExam, $connHR);

					while ($rsExam = mysql_fetch_array($resultExam)) { ?>
					<option value="<?php echo $rsExam['ExamID']; ?>" <?php if($rsServiceExam['ExamID'] == $rsExam['ExamID']) echo "selected" ?> ><?php echo $rsExam['ExamTitle']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td><input type="text" name="txtGazetMemoNo" maxlength="250" border="1" style="width:100px" value="<?php echo $rsServiceExam['GazetMemoNo']; ?>" /></td>
			<td>
			<?php
				if($rsServiceExam['GazetDate'] != "" ) {
					$strGazetDate = $rsServiceExam['GazetDate'];

					$strYear	= substr($strGazetDate, 0,4);
					$strMonth	= substr($strGazetDate, 5, 2);
					$strDate	= substr($strGazetDate, 8, 2);
					$strGazetDate = $strDate."-".$strMonth."-".$strYear;
				} else {
					$strGazetDate = "";
				}
		?>
			<input type="text" name="txtGazetDate" id="txtGazetDate" border="1" style="width:70px" value="<?php echo $strGazetDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtGazetDate'); return false;"><img src="images/calendar.png" border="0"></a></td>
			<td><input type="text" name="txtExempMemoNo" maxlength="250" border="1" style="width:110px" value="<?php echo $rsServiceExam['ExempMemoNo']; ?>" /></td>
			<td>
			<?php
				if($rsServiceExam['ExempDate'] != "" ) {
					$strExempDate = $rsServiceExam['ExempDate'];

					$strYear	= substr($strExempDate, 0,4);
					$strMonth	= substr($strExempDate, 5, 2);
					$strDate	= substr($strExempDate, 8, 2);
					$strExempDate = $strDate."-".$strMonth."-".$strYear;
				} else {
					$strGazetDate = "";
				}
			?>
			<input type="text" name="txtExempDate" id="txtExempDate" border="1" style="width:70px" value="<?php echo $strExempDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtExempDate'); return false;"><img src="images/calendar.png" border="0"></a></td>
			<td><input type="text" name="txtRemark" maxlength="250" border="1" style="width:90px" value="<?php echo $rsServiceExam['Remark']; ?>" /></td>
			<td>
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
		$sqlExamUpd	= "SELECT
			hrserviceexam.ServiceExamID,
			hrtexam.ExamTitle,
			hrserviceexam.GazetMemoNo,
			hrserviceexam.GazetDate,
			hrserviceexam.ExempMemoNo,
			hrserviceexam.ExempDate,
			hrserviceexam.Remark
		FROM
			hrserviceexam
			Inner Join hrtexam ON hrtexam.ExamID = hrserviceexam.ExamID
		WHERE
			hrserviceexam.EmpID=".$_SESSION['sessEmpID'];


		$resultExamUpd	= mysql_query($sqlExamUpd, $connHR);
		while ($rsExamUpd = mysql_fetch_array($resultExamUpd)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:168px"><?php echo $rsExamUpd['ExamTitle']; ?></td>
			<td style="width:109px"><?php echo $rsExamUpd['GazetMemoNo']; ?></td>
			<td style="width:99px"><?php echo $rsExamUpd['GazetDate']; ?></td>
			<td style="width:119px"><?php echo $rsExamUpd['ExempMemoNo']; ?></td>
			<td style="width:99px"><?php echo $rsExamUpd['ExempDate']; ?></td>
			<td style="width:99px"><?php echo $rsExamUpd['Remark']; ?></td>
			<td align="center"><a href="serviceExamUpdate.php?updateid=<?php echo $rsExamUpd['ServiceExamID']; ?>" title="Edit this Record">Edit</a></td>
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
