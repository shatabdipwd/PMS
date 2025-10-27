<?php
	$iFlag = 0;
	if($_POST['btnSearch'] != "") {
		if($_SESSION['sessUserType'] == 1) {
			$sqlSearch = "SELECT * FROM hrpersonnel WHERE GradationNo='".fFormatString($_POST['txtSearchGradation'])."'";
		} else {
			$sqlSearch = "SELECT
					hrpersonnel.EmpID,
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,
					hrofficial.ClassID
				FROM
					hrpersonnel
				Inner Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
				WHERE
					hrpersonnel.GradationNo = '".fFormatString($_POST['txtSearchGradation']) ."' AND hrofficial.ClassID = " . $_SESSION['sessUserType'];
					
		}
		$resultSearch = mysql_query($sqlSearch, $connHR);
		$rsSearch = mysql_fetch_array($resultSearch);
		$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
		$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
		$_SESSION['sessFullName'] = $rsSearch['FullName'];
		check_editing_access($rsSearch['ClassID']);
		$iFlag = 1;
	}
?>

<table align="center" style="width:800px;">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:805px;">
		<tr class="pageHeading"><td>Posting Records:</td></tr>
	</table>
</td></tr>
<!-- Page Caption -->

<!-- Search by emp id -->
<tr><td>
	<form name="frmEmployeeSearch" action="posting.php" method="post">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if($_SESSION['sessEmpID'] == "") { ?>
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

<!-- Searched Result Display -->
<tr><td>
	<?php
		$strGNo			=	$_SESSION['sessEmpID'];
		$strSQLSearch	= "SELECT
			hrpersonnel.EmpID,
			hrpersonnel.FullName AS SFullName,
			hrtpost.PostName AS SPostName,
			hrtoffice.OfficeName,
			hrposting.PostingID,
			hrtpayscale.PayScaleName,
			hrposting.FromDate,
			hrposting.ToDate
		FROM
			hrpersonnel
			Inner Join hrposting ON hrpersonnel.EmpID = hrposting.EmpID
			Inner Join hrtpost ON hrposting.PostID = hrtpost.postID
			Inner Join hrtoffice ON hrposting.OfficeID = hrtoffice.OfficeID
			LEFT JOIN hrtpayscale ON hrtpayscale.PayScaleID = hrposting.PayScaleID
		WHERE
			hrpersonnel.EmpID = ".$strGNo." ORDER BY hrposting.FromDate";
	
		$resultSQLSearch	= mysql_query($strSQLSearch, $connHR);
	
		if(mysql_num_rows($resultSQLSearch) > 0) {
	?>
		
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="border-collapse:collapse; width:810px;" bordercolor="#CC0000">
		<tr class="MenuCap"><td colspan="6">Posting History of <?php echo $_SESSION['sessFullName']; ?>:</td></tr>
		<tr bgcolor="#FFFFCC" class="HiRow">
			<td style="width:215px"><b>Post Name</b></td>
			<td style="width:215px"><b>Office Name</b></td>
			<td style="width:85px"><b>From</b></td>
			<td style="width:85px"><b>To</b></td>
			<td style="width:100px"><b>Pay Scale</b></td>
			<td style="width:75px" align="center"><b>Action</b></td>
		</tr>
		<?php while($rsSQLSearch = mysql_fetch_array($resultSQLSearch)) { ?>
		<tr class="HiRow">
			<td><?php echo $rsSQLSearch['SPostName']; ?></td>
			<td><?php echo $rsSQLSearch['OfficeName']; ?></td>
			<td><?php echo $rsSQLSearch['FromDate']; ?></td>
			<td><?php
				if($rsSQLSearch['ToDate'] == "0000-00-00") {
					echo "Till Date";
				} else {
					echo $rsSQLSearch['ToDate'];
				}
			?></td>
			<td><?php echo $rsSQLSearch['PayScaleName'];?></td>
			<td align="center"><a href="postingUpdate.php?updateid=<?php echo $rsSQLSearch['PostingID']; ?>">Edit</a> | <a href="postingDelete.php?id=<?php echo $rsSQLSearch['PostingID']; ?>" onclick="JavaScript:return(confirm('Are you sure to delete this posting?'));">Delete</a></td>
		</tr>
	<?php } //while ?>
	</table>

	<?php } //if any record found
	else { 
		if($_SESSION['sessEmpID'] != "") { //if any employee is is set in session
	?>
	<table align="center" cellpadding="2" cellspacing="0" border="1" width="100%" style="border-collapse:collapse" bordercolor="#CC0000">
		<tr bgcolor="#FFFF99">
			<td><font color="#FF0000">No Posting Records Found.</font></td>
		</tr>
	</table>
	<?php 
		}//if there is any emp in session
	} // end if no records found ?>	
</td></tr>
<!-- Searched Result Display -->

<tr height="20"><td valign="bottom"><b>Add Posting Info.</b></td></tr>


<!-- Data Editing Form               -->
<tr><td>
	<form name="frmPosting" action="postingBodyInsertAction.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="1" width="100%" style="border-collapse:collapse" bordercolor="#999999">
		<tr bgcolor="#999999">
			<td style="width:400px"><b>Select Newly Posted Office:</b></td>
			<td><b>Other Posting Info.:</b></td>
		</tr>


		<!-- Select Offices START -->
		<tr>
			<td valign="top" align="center">
				<select name="cboZone" onfocus="listPosts(this.value)" onchange="listPosts(this.value)" style="width:390px" size="15">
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
				<?php } 
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID<>0 ORDER BY OfficeName	";
					$resultZone	= mysql_query($sqlZone, $connHR);

					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>
				<?php }	?>
				</select>
			</td>
			<!-- Other Posting Information START -->
			<td>
				<table border="0" cellpadding="2" cellspacing="0" width="100%">
				<tr>
					<td><b>Post:</b></td>
					<td>						
					<!-- place holder for post combo -->
					<div id="holderPosts"><font color="#FF0000">Select an office from left side</font></div>
					</td>
				</tr>
				<tr>
					<td width="35%"><b>From Date:</b></td>
					<td width="65%"><input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:100px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a> (dd-mm-yyyy)</td>
				</tr>
				<tr>
					<td><b>To Date:</b></td>
					<td><input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:100px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a> (dd-mm-yyyy)</td>
				</tr>
				<tr>
					<td><b>Pay Scale:</b></td>
					<td>
					<select name="cboPayScale" style="width:110px">
					<?php
						$sqlPayScale		= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
						$resultPayScale		= mysql_query($sqlPayScale, $connHR);
					
						while ($rsPayScale = mysql_fetch_array($resultPayScale)) { ?>
						<option value="<?php echo $rsPayScale['PayScaleID']; ?>"><?php echo $rsPayScale['PayScaleName']; ?></option>
					<?php } ?>
					</select>
					</td>
				</tr>
				<tr>
					<td><b>Last Drawn Pay:</b></td>
					<td><input type="text" name="txtLastPay" maxlength="250" border="1" style="width:100px" /></td>
				</tr>
				<tr>
					<td><b>Reserve Info.:</b></td>
					<td><input type="text" name="txtDeputation" maxlength="250" border="1" style="width:215px" /></td>
				</tr>
				<tr>
					<td><b>Country:</b></td>
					<td>
					<select name="cboCountry" style="width:220px">
					<?php
						$sqlCountry		= "SELECT * FROM hrtcountry";
						$resultCountry	= mysql_query($sqlCountry, $connHR);
					
						while ($rsCountry = mysql_fetch_array($resultCountry)) { ?>
						<option value="<?php echo $rsCountry['CountryID']; ?>"><?php echo $rsCountry['CountryName']; ?></option>
					<?php } ?>
					</select>
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td><input type="submit" name="btnInsert" value="Save" style="width:80px" /></td>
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
