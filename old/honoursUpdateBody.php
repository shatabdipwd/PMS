<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: honours.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Honours/Awards:</td></tr>
	</table>
</td></tr>
	
<tr><td>
	<form name="frmEmployeeSearch" action="honours.php" method="post">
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

	$sqlHonoursUpd		= "SELECT * FROM hrhonours WHERE HonoursID=".$_SESSION['UpdateID'];
	$resultHonoursUpd	= mysql_query($sqlHonoursUpd, $connHR);
	$rsHonoursUpd		= mysql_fetch_array($resultHonoursUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmHonour" action="honoursBodyAction.php" method="post" onSubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmHonour" action="honoursUpdateBodyAction.php" method="post" onSubmit="return checkEmpty();">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:200px">Title of Honour/Award</td>
			<td style="width:200px">Awarded By</td>
			<td style="width:100px">Date</td>
			<td style="width:200px">Ground</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><input type="text" name="txtHonour" maxlength="250" border="1" style="width:190px" value="<?php echo $rsHonoursUpd['HonoursTitle']; ?>" /></td>
			<td><input type="text" name="txtInstitution" maxlength="250" border="1" style="width:190px" value="<?php echo $rsHonoursUpd['Institute']; ?>" /></td>
			<td style="width:200px">
				<?php
					$strHonoursDate = $rsHonoursUpd['HonoursDate'];

					$strYear	= substr($strHonoursDate, 0, 4);
					$strMonth	= substr($strHonoursDate, 5, 2);
					$strDate	= substr($strHonoursDate, 8, 2);
					if($strHonoursDate == "") {
						$strHonoursDate = "";
					} else {
						$strHonoursDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtHonoursDate" id="txtHonoursDate" border="1" style="width:70px" value="<?php echo $strHonoursDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtHonoursDate'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td><input type="text" name="txtGround" maxlength="250" border="1" style="width:190px" value="<?php echo $rsHonoursUpd['Ground']; ?>" /></td>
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
		$iCounter = 0;
		$sqlHonours		= "SELECT * FROM hrhonours WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY HonoursID ASC";
		$resultHonours	= mysql_query($sqlHonours, $connHR);

		while ($rsHonours = mysql_fetch_array($resultHonours)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:199px"><?php echo $rsHonours['HonoursTitle']; ?></td>
			<td style="width:196px"><?php echo $rsHonours['Institute']; ?></td>
			<td style="width:122px"><?php echo $rsHonours['HonoursDate']; ?></td>
			<td style="width:198px"><?php echo $rsHonours['Ground']; ?></td>
			<td align="center"><a href="honoursUpdate.php?updateid=<?php echo $rsHonours['HonoursID']; ?>" title="Edit this Record">Edit</a></td>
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
