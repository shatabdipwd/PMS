<?php
	// Formatting date
	if(($_POST["txtFromDate"] <> "" ) || ($_POST['txtFromDate'] <> "--")) {
		$strFromDate	= $_POST['txtFromDate'];

		$strDate	= substr($strFromDate, 0, 2);
		$strMonth	= substr($strFromDate, 3, 2);
		$strYear	= substr($strFromDate, 6,4);
		$strQryFromDate = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST["txtToDate"] <> "" ) || ($_POST['txtToDate'] <> "--")) {
		$strToDate	= $_POST['txtToDate'];

		$strDate	= substr($strToDate, 0, 2);
		$strMonth	= substr($strToDate, 3, 2);
		$strYear	= substr($strToDate, 6,4);
		$strQryToDate	= $strYear."-".$strMonth."-".$strDate;
	}
?>

<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: LPR Dates of Officers</td></tr>
</table>

<form name="frmLPRDate" action="rptLPRDates.php" method="post">
	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:420px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Search for LPR Dates:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">
		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="1" <?php if($_POST['rdoChoice']==1 || $_POST['rdoChoice']=='') echo "checked='checked'";?>  /></td>
			<td colspan="2"><span onclick="selRadio(0);" style="cursor:pointer">LPR date of all officers</span></td>
		</tr>

		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="2" <?php if($_POST['rdoChoice']==2) echo "checked='checked'";?> /></td>
			<td>From: <input type="text" name="txtFromDate" id="txtFromDate" readonly="true" border="1" value="<?php echo $strFromDate; ?>" style="width:100px" onfocus="selRadio(1);" /><a href="#" onClick="cdp1.showCalendar(this, 'txtFromDate'); selRadio(1);"><img src="images/calendar.png" border="0"></a></td>
			<td>To: <input type="text" name="txtToDate" id="txtToDate" readonly="true" border="1" value="<?php echo $strToDate; ?>" style="width:100px" onfocus="selRadio(1);" /><a href="#" onClick="cdp1.showCalendar(this, 'txtToDate'); selRadio(1);"><img src="images/calendar.png" border="0"></a></td>
		</tr>

		<tr class="HiRow">
			<td><strong>Sort By:</strong></td>
			<td colspan="3">
				<input type="checkbox" name="chkSortGradationNo" value="GradationNo" <?php if(isset($_POST["chkSortGradationNo"])) echo " checked='checked'" ?> />Gradation
				<input type="checkbox" name="chkSortDesignationName" value="DesignationName" <?php if(isset($_POST["chkSortDesignationName"])) echo " checked='checked'" ?> />Designation
				<input type="checkbox" name="chkSortOfficeName" value="OfficeName" <?php if(isset($_POST["chkSortOfficeName"])) echo " checked='checked'" ?> />Office Name
				<input type="checkbox" name="chkSortLPRDate" value="LPRDate" <?php if(isset($_POST["chkSortLPRDate"])) echo " checked='checked'" ?> />LPR Date
			</td>
		</tr>

		<tr><td align="center" colspan="4"><input type="submit" name="btnSearch" value="Search" style="width:100px" /></td></tr>
	</table>
	</td></tr>
	</table>
	<!-- end of search criteria -->
</form>


<?php
	//if search button is clicked only then the resuly will be displayed
	if($_POST['btnSearch'] != "") {
		$strOrder = "";
		if(isset($_POST["chkSortGradationNo"])) {
			$strGradationNo = $_POST["chkSortGradationNo"];			
		}

		if(isset($_POST["chkSortDesignationName"])) {
			if($strOrder <> "") {
				$strOrder	= $strOrder.", ".$_POST["chkSortDesignationName"];
			} else {
				$strOrder	= $_POST["chkSortDesignationName"];
			}
		}

		if(isset($_POST["chkSortOfficeName"])) {
			if($strOrder <> "") {
				$strOrder	= $strOrder.", ".$_POST["chkSortOfficeName"];
			} else {
				$strOrder	= $_POST["chkSortOfficeName"];
			}
		}

		if(isset($_POST["chkSortLPRDate"])) {
			if($strOrder <> "") {
				$strOrder	= $strOrder.", ".$_POST["chkSortLPRDate"];
			} else {
				$strOrder	= $_POST["chkSortLPRDate"];
			}
		}


		if($strOrder <> "") {
			$strOrder = " ORDER BY ".$strOrder;
		}
	}
?>

<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:80px">Gradation#</td>
		<td style="width:220px">Full Name</td>
		<td style="width:200px">Designation</td>
		<td style="width:200px">Current Office</td>
		<td style="width:80px" align="right">LPR Date</td>
	</tr>
<?php
		if($_POST["rdoChoice"] == 1) //all LPR dates
		{
			$sqlVacantSince = "SELECT
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,							
					hrtdesignation.DesignationName,
					hrtoffice.OfficeName,
					DATE_ADD(hrpersonnel.DOB, INTERVAL + 57 YEAR) AS LPRDate
				FROM
					hrpersonnel
					Left Join hrofficial ON hrpersonnel.EmpID = hrofficial.EmpID
					Left Join hrtdesignation ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID							
					Left Join hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
					Left Join hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
				WHERE hrofficial.JobStatusID=1 ".$strOrder;
		} else {
			
			$sqlVacantSince = "SELECT
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,
					hrtdesignation.DesignationName,
					hrtoffice.OfficeName,
					DATE_ADD(hrpersonnel.DOB, INTERVAL + 57 YEAR) AS LPRDate
				FROM
					hrpersonnel
					Left Join hrofficial ON hrpersonnel.EmpID = hrofficial.EmpID
					Left Join hrtdesignation ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
					Left Join hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
					Left Join hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
				WHERE
					DATE_ADD(hrpersonnel.DOB, INTERVAL + 57 YEAR)
					BETWEEN '".$strQryFromDate."' AND '".$strQryToDate."' ".$strOrder;
		}


	$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
	$i=0;
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) {
		$i++;
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		<td align="right"><?php echo $rsVacantSince['LPRDate']; ?></td>
	</tr>
<?php } ?>
	<tr>
		<td colspan="5" align="center"><b>Total <?php echo $i;?> officer(s) listed</b></td>
	</tr>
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