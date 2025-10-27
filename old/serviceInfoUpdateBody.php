<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: serviceInfo.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Official Information:</td></tr>
	</table>
</td></tr>

<tr><td>
	<form name="frmEmployeeSearch" action="serviceInfo.php" method="post">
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

	$sqlOfficialUpd		= "SELECT * FROM hrofficial WHERE OfficialID=".$_SESSION['UpdateID'];
	$resultOfficialUpd	= mysql_query($sqlOfficialUpd, $connHR);
	$rsOfficialUpd		= mysql_fetch_array($resultOfficialUpd);
	?>
	<!-- Table 01 :: Start -->
	<form name="frmServiceInfo" action="serviceInfoUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr>
			<td style="width:115px">Cadre Name:</td>
			<td style="width:290px"><input type="text" name="txtCadreName" maxlength="32" border="1" style="width:245px" value="<?php echo $rsOfficialUpd['CadreName']; ?>" /></td>
			<td style="width:115px">Class:</td>
			<td style="width:290px">
				<select name="cboEmpClass" style="width:250px">
					<!-- Restricting unauthorized editing of Emp Class -->
					<?php						
						if($_SESSION['sessUserType'] == 1) {
							$sqlEmpClass = "SELECT * FROM hrtempclass";
						}elseif($_SESSION['sessUserType'] == 2) {
							$sqlEmpClass = "SELECT * FROM hrtempclass WHERE EmpClassID = 2";
						}elseif($_SESSION['sessUserType'] == 3) {
							$sqlEmpClass = "SELECT * FROM hrtempclass WHERE EmpClassID = 3";
						}
						$resultEmpClass		= mysql_query($sqlEmpClass, $connHR);
		
						while ($rsEmpClass	= mysql_fetch_array($resultEmpClass)) { ?>
						<option value="<?php echo $rsEmpClass['EmpClassID']; ?>" <?php if($rsOfficialUpd['ClassID'] == $rsEmpClass['EmpClassID']) echo " selected"; ?> ><?php echo $rsEmpClass['EmpClassName']; ?></option>
					<?php }; ?>
				</select>
			</td>
		</tr>
		<tr>
			<td>BSC Batch:</td>
			<td>
				<select name="cboBSCBatch" style="width:250px">
					<?php
						$sqlBCSBatch		= "SELECT * FROM hrtbcsbatch";
						$resultBCSBatch		= mysql_query($sqlBCSBatch, $connHR);
		
						while ($rsBCSBatch	= mysql_fetch_array($resultBCSBatch)) { ?>
						<option value="<?php echo $rsBCSBatch['BatchID']; ?>" <?php if($rsOfficialUpd['BCSBatch'] == $rsBCSBatch['BatchID']) echo " selected"; ?> ><?php echo $rsBCSBatch['BatchName']; ?></option>
					<?php }; ?>
				</select>
			</td>
			<td>Entry Pay Scale:</td>
			<td>
			<select name="cboPayScale" style="width:250px">
				<?php
					$sqlPayScale	= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
					$resultPayScale	= mysql_query($sqlPayScale, $connHR);
	
					while ($rsPayScale = mysql_fetch_array($resultPayScale)) { ?>
					<option value="<?php echo $rsPayScale['PayScaleID']; ?>" <?php if($rsOfficialUpd['EntryPayScaleID'] == $rsPayScale['PayScaleID']) echo "selected" ?> ><?php echo $rsPayScale['PayScaleName']; ?></option>
				<?php }; ?>
			</select>
			</td>
		</tr>
		<tr>
			<td>Entry Designation:</td>
			<td>
			<select name="cboEntryDesignation" style="width:250px">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation";
					$resultDesignation	= mysql_query($sqlDesignation, $connHR);
	
					while ($rsDesignation = mysql_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($rsOfficialUpd['EntryDesignationID'] == $rsDesignation['DesignationID']) echo "selected" ?> ><?php echo $rsDesignation['DesignationName']; ?></option>
				<?php }; ?>
			</select>
			</td>
			<td>Current Desig.:</td>
			<td>
			<select name="cboCurrentDesignation" style="width:250px">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation";
					$resultDesignation	= mysql_query($sqlDesignation, $connHR);
	
					while ($rsDesignation = mysql_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($rsOfficialUpd['CurrentDesignationID'] == $rsDesignation['DesignationID']) echo "selected" ?> ><?php echo $rsDesignation['DesignationName']; ?></option>
				<?php }; ?>
			</select>
			</td>			
			</tr>

		<tr>
			<td valign="top" colspan="2">
			<!-- Table 03 :: Start Service history-->
				<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:400px; border-collapse:collapse">
				<tr bgcolor="#CCCCCC" style="font-weight:bold">
					<td>Service History</td>
					<td>Memo No.</td>
					<td>Date</td>
					<td>Exempted</td>
				</tr>
				<tr>
					<td>1st Recruitment:</td>
					<td><input type="text" name="txtRecruitementMemoNo" maxlength="50" border="1" style="width:100px" value="<?php echo $rsOfficialUpd['RecruitementMemoNo']; ?>" /></td>
					<td>
						<?php
							$strRecruitementMemoDate = $rsOfficialUpd['RecruitementMemoDate'];
							$strYear	= substr($strRecruitementMemoDate, 0,4);
							$strMonth	= substr($strRecruitementMemoDate, 5, 2);
							$strDate	= substr($strRecruitementMemoDate, 8, 2);
							$strRecruitementMemoDate = $strDate."-".$strMonth."-".$strYear;
						?>
						<input type="text" name="txtRecruitementDate" id="txtRecruitementDate" border="1" style="width:70px" value="<?php echo $strRecruitementMemoDate; ?>" />
						<a href="#" onClick="cdp1.showCalendar(this, 'txtRecruitementDate'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center">&nbsp;</td>
				</tr>
				<tr>
					<td>Confirmation:</td>
					<td><input type="text" name="txtConfMemoNo" maxlength="50" border="1" style="width:100px" value="<?php echo $rsOfficialUpd['ConfMemoNo']; ?>" /></td>
					<td>
						<?php
							$strConfDate = $rsOfficialUpd['ConfDate'];

							$strYear	= substr($strConfDate, 0,4);
							$strMonth	= substr($strConfDate, 5, 2);
							$strDate	= substr($strConfDate, 8, 2);
							$strConfDate = $strDate."-".$strMonth."-".$strYear;
						?>
						<input type="text" name="txtConfDate" id="txtConfDate" border="1" style="width:70px" value="<?php echo $strConfDate; ?>" />
						<a href="#" onClick="cdp1.showCalendar(this, 'txtConfDate'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkConfExempted" <?php if($rsOfficialUpd['ConfExempted'] == 1) {echo "checked"; } ?> /></td>
				</tr>
				<tr>
					<td>Selection Grade 1:</td>
					<td><input type="text" name="txtSelGrade1MemoNo" maxlength="50" border="1" style="width:100px" value="<?php echo $rsOfficialUpd['SelGrade1MemoNo']; ?>" /></td>
					<td>
						<?php
							$strSelGrade1Date = $rsOfficialUpd['SelGrade1Date'];

							$strYear	= substr($strSelGrade1Date, 0,4);
							$strMonth	= substr($strSelGrade1Date, 5, 2);
							$strDate	= substr($strSelGrade1Date, 8, 2);
							$strSelGrade1Date = $strDate."-".$strMonth."-".$strYear;
						?>
						<input type="text" name="txtSelGrade1Date" id="txtSelGrade1Date" border="1" style="width:70px" value="<?php echo $strSelGrade1Date; ?>" />
						<a href="#" onClick="cdp1.showCalendar(this, 'txtSelGrade1Date'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkSelGrade1Exempted" <?php if($rsOfficialUpd['SelGrade1Exempted'] == 1) {echo "checked"; } ?> /></td>
				</tr>
				<tr>
					<td>Senior Scale:</td>
					<td><input type="text" name="txtSeniorScaleMemoNo" maxlength="50" border="1" style="width:100px" value="<?php echo $rsOfficialUpd['SeniorScaleMemoNo']; ?>" /></td>
					<td>
						<?php
							$strSeniorScaleDate = $rsOfficialUpd['SeniorScaleDate'];

							$strYear	= substr($strSeniorScaleDate, 0,4);
							$strMonth	= substr($strSeniorScaleDate, 5, 2);
							$strDate	= substr($strSeniorScaleDate, 8, 2);
							$strSeniorScaleDate = $strDate."-".$strMonth."-".$strYear;
						?>
						<input type="text" name="txtSeniorScaleMemoNoDate" id="txtSeniorScaleMemoNoDate" border="1" style="width:70px" value="<?php echo $strSeniorScaleDate; ?>" />
						<a href="#" onClick="cdp1.showCalendar(this, 'txtSeniorScaleMemoNoDate'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkSeniorScaleExempted" <?php if($rsOfficialUpd['SeniorScaleExempted'] == 1) {echo "checked"; } ?> /></td>
				</tr>
				<tr>
					<td>Selection Grade 2:</td>
					<td><input type="text" name="txtSelGrade2MemoNo" maxlength="50" border="1" style="width:100px" value="<?php echo $rsOfficialUpd['SelGrade2MemoNo']; ?>" /></td>
					<td>
						<?php
							$strSelGrade2Date = $rsOfficialUpd['SelGrade2Date'];

							$strYear	= substr($strSelGrade2Date, 0,4);
							$strMonth	= substr($strSelGrade2Date, 5, 2);
							$strDate	= substr($strSelGrade2Date, 8, 2);
							$strSelGrade2Date = $strDate."-".$strMonth."-".$strYear;
						?>
						<input type="text" name="txtSelGrade2Date" id="txtSelGrade2Date" border="1" style="width:70px" value="<?php echo $strSelGrade2Date; ?>" />
						<a href="#" onClick="cdp1.showCalendar(this, 'txtSelGrade2Date'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkSelGrade2Exempted"  <?php if($rsOfficialUpd['SelGrade2Exempted'] == 1) {echo "checked"; } ?> /></td>
				</tr>
				</table>
			<!-- Table 03 :: End Service history -->
			</td>
			
			<td colspan="2">
			<!-- Recruitment History Table -->
			<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:323px; border-collapse:collapse">
			<tr bgcolor="#CCCCCC" style="font-weight:bold">
				<td>Recruitment History</td>
				<td>Date</td>
			</tr>
			<tr>
			<td>Govt. Service (Adhoc):</td>
			<td>
			<?php
				$strGovtServiceAdhoc = $rsOfficialUpd['GovtServiceAdhoc'];

				$strYear	= substr($strGovtServiceAdhoc, 0,4);
				$strMonth	= substr($strGovtServiceAdhoc, 5, 2);
				$strDate	= substr($strGovtServiceAdhoc, 8, 2);
				$strGovtServiceAdhoc = $strDate."-".$strMonth."-".$strYear;
			?>
			<input type="text" name="txtGovtServiceAdhoc" id="txtGovtServiceAdhoc" border="1" style="width:70px" value="<?php echo $strGovtServiceAdhoc; ?>" />
			<a href="#" onClick="cdp1.showCalendar(this, 'txtGovtServiceAdhoc'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
		</tr>
		<tr>
			<td>Govt. Service (PSC):</td>
			<td>
			<?php
				$strGovtServicePSC = $rsOfficialUpd['GovtServicePSC'];

				$strYear	= substr($strGovtServicePSC, 0, 4);
				$strMonth	= substr($strGovtServicePSC, 5, 2);
				$strDate	= substr($strGovtServicePSC, 8, 2);
				$strGovtServicePSC = $strDate."-".$strMonth."-".$strYear;
			?>
			<input type="text" name="txtGovtServicePSC" id="txtGovtServicePSC" border="1" style="width:70px" value="<?php echo $strGovtServicePSC; ?>" />
			<a href="#" onClick="cdp1.showCalendar(this, 'txtGovtServicePSC'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
		</tr>
		<tr>
			<td>Work Charge:</td>
			<td>
			<?php
				$strWorkCharge = $rsOfficialUpd['WorkCharge'];

				$strYear	= substr($strWorkCharge, 0,4);
				$strMonth	= substr($strWorkCharge, 5, 2);
				$strDate	= substr($strWorkCharge, 8, 2);
				$strWorkCharge = $strDate."-".$strMonth."-".$strYear;
			?>
			<input type="text" name="txtWorkCharge" id="txtWorkCharge" border="1" style="width:70px" value="<?php echo $strWorkCharge; ?>" />
			<a href="#" onClick="cdp1.showCalendar(this, 'txtWorkCharge'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
		</tr>
		<tr>
			<td>Gazetted:</td>
			<td>
				<?php
					$strGazetted = $rsOfficialUpd['Gazetted'];

					$strYear	= substr($strGazetted, 0,4);
					$strMonth	= substr($strGazetted, 5, 2);
					$strDate	= substr($strGazetted, 8, 2);
					$strGazetted = $strDate."-".$strMonth."-".$strYear;
				?>
				<input type="text" name="txtGazetted" id="txtGazetted" border="1" style="width:70px" value="<?php echo $strGazetted; ?>" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtGazetted'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
		</tr>
		<tr>
			<td>Encadrement:</td>
			<td>
				<?php
					$strEncadrement = $rsOfficialUpd['Encadrement'];

					$strYear	= substr($strEncadrement, 0,4);
					$strMonth	= substr($strEncadrement, 5, 2);
					$strDate	= substr($strEncadrement, 8, 2);
					$strEncadrement = $strDate."-".$strMonth."-".$strYear;
				?>
				<input type="text" name="txtEncadrement" id="txtEncadrement" border="1" style="width:70px" value="<?php echo $strEncadrement; ?>" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtEncadrement'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
		</tr>
		<tr>
			<td>National Seniority:</td>
			<td>
				<?php
					$strNationalSeniority = $rsOfficialUpd['NationalSeniority'];

					$strYear	= substr($strNationalSeniority, 0,4);
					$strMonth	= substr($strNationalSeniority, 5, 2);
					$strDate	= substr($strNationalSeniority, 8, 2);
					$strNationalSeniority = $strDate."-".$strMonth."-".$strYear;
				?>
				<input type="text" name="txtNationalSeniority" id="txtNationalSeniority" border="1" style="width:70px" value="<?php echo $strNationalSeniority; ?>" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtNationalSeniority'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
		</tr>
		</table>
		<!-- End of Recruitment history table -->
		</td>
		</tr>
		<tr>
		<td colspan="2"></td>
		<td colspan="2" align="center">
			<input type="submit" name="btnUpdate" value="Update" style="width:100px" />
			<input type="reset" name="btnReset" value="Cancel" style="width:100px" />
		</td></tr>
	</table>
	<!-- Table 01 :: End -->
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