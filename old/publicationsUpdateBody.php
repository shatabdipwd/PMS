<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: publications.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Publications:</td></tr>
	</table>
</td></tr>


<tr><td>
	<form name="frmEmployeeSearch" action="publications.php" method="post">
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

	$sqlPublicationUpd		= "SELECT * FROM hrpublication WHERE PublicationID=".$_SESSION['UpdateID'];
	$resultPublicationUpd	= mysql_query($sqlPublicationUpd, $connHR);
	$rsPublicationUpd		= mysql_fetch_array($resultPublicationUpd);
	?>
	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmPublicationType" action="publicationsBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmPublicationType" action="publicationsUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:130px">Publication Type</td>
			<td style="width:250px">Title</td>
			<td style="width:250px">Description</td>
			<td style="width:100px">Date</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
				<select name="cboPublicationType" style="width:110px">
				<?php
					$sqlPublicationType		= "SELECT * FROM hrtpublicationtype";
					$resultPublicationType	= mysql_query($sqlPublicationType, $connHR);
	
					while ($rsPublicationType = mysql_fetch_array($resultPublicationType)) { ?>
					<option value="<?php echo $rsPublicationType['PublicationTypeID']; ?>" <?php if($rsPublicationUpd['PublicationType'] == $rsPublicationType['PublicationTypeID']) echo "selected" ?> ><?php echo $rsPublicationType['PublicationTypeName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td><input type="text" name="txtTitle" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPublicationUpd['PublicationTitle']; ?>" /></td>
			<td><input type="text" name="txtDescription" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPublicationUpd['Description']; ?>" /></td>
			<td>
				<?php
					$strPublicationDate = $rsPublicationUpd['PublicationDate'];

					$strYear	= substr($strPublicationDate, 0,4);
					$strMonth	= substr($strPublicationDate, 5, 2);
					$strDate	= substr($strPublicationDate, 8, 2);
					if($strPublicationDate == ""){
						$strPublicationDate = "";
					}else{
						$strPublicationDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtPublicationDate" id="txtPublicationDate" border="1" value="<?php echo $strPublicationDate; ?>" style="width:70px" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtPublicationDate'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td align="center">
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
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<?php
		$sqlPublication	= "SELECT
			PublicationID,
			hrtpublicationtype.PublicationTypeName,
			hrpublication.PublicationTitle,
			hrpublication.Description,
			hrpublication.PublicationDate
		FROM
			hrtpublicationtype
			Inner Join hrpublication ON hrtpublicationtype.PublicationTypeID = hrpublication.PublicationType
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			PublicationID ASC";

		
		//$sqlPublication		= "SELECT * FROM hrpublication WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY PublicationID ASC";
		$resultPublication	= mysql_query($sqlPublication, $connHR);

		$iCounter = 0;
		while ($rsPublication = mysql_fetch_array($resultPublication)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:127px"><?php echo $rsPublication['PublicationTypeName']; ?></td>
			<td style="width:250px"><?php echo $rsPublication['PublicationTitle']; ?></td>
			<td style="width:250px"><?php echo $rsPublication['Description']; ?></td>
			<td style="width:98px"><?php echo $rsPublication['PublicationDate']; ?></td>
			<td align="center"><a href="publicationsUpdate.php?updateid=<?php echo $rsPublication['PublicationID']; ?>" title="Edit this Record">Edit</a></td>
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
