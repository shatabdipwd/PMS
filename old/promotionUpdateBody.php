<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Promotion Particulars:</td></tr>
	</table>
</td></tr>


<tr><td>
	<form name="frmEmployeeSearch" action="promotion.php" method="post">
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

	$sqlPromotionUpd	= "SELECT * FROM hrpromotion WHERE PromotionID=".$_SESSION['UpdateID'];
	$resultPromotionUpd	= mysql_query($sqlPromotionUpd, $connHR);
	$rsPromotionUpd = mysql_fetch_array($resultPromotionUpd);
	?>
	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmPromotion" action="promotionBodyAction.php" method="post" onSubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmPromotion" action="promotionUpdateBodyAction.php" method="post">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:165px">Designation</td>
			<td style="width:140px">Nature of Promotion</td>
			<td style="width:90px">Memo No.</td>
			<td style="width:100px">Memo Date</td>
			<td style="width:100px">Date of Joining</td>
			<td style="width:120px">Pay Scale</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
				<select name="cboDesignation" style="width:160px">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation";
					$resultDesignation	= mysql_query($sqlDesignation, $connHR);

					while ($rsDesignation = mysql_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($rsPromotionUpd['DesignationID'] == $rsDesignation['DesignationID']) echo "selected" ?> ><?php echo $rsDesignation['DesignationName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td>
				<select name="cboNatureOfPromotion" style="width:135px">
					<option value="1" <?php if($rsPromotionUpd['NatureOfPromotionID'] == 1) echo "selected" ?> >Current Charge</option>
					<option value="2" <?php if($rsPromotionUpd['NatureOfPromotionID'] == 2) echo "selected" ?> >Regular</option>
				</select>
			</td>	
			<td><input type="text" name="txtMemoNo" maxlength="100" border="1" style="width:80px" value="<?php echo $rsPromotionUpd['MemoNo']; ?>" /></td>
			<td>
				<?php
					$strMemoDate = $rsPromotionUpd['MemoDate'];

					$strYear	= substr($strMemoDate, 0,4);
					$strMonth	= substr($strMemoDate, 5, 2);
					$strDate	= substr($strMemoDate, 8, 2);
					if($strMemoDate == "") {
						$strMemoDate = "";
					} else {
						$strMemoDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateMemo" id="txtDateMemo" border="1" style="width:70px" value="<?php echo $strMemoDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateMemo'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
				<?php
					$strJoinDate = $rsPromotionUpd['JoinDate'];

					$strYear	= substr($strJoinDate, 0,4);
					$strMonth	= substr($strJoinDate, 5, 2);
					$strDate	= substr($strJoinDate, 8, 2);
					if($strJoinDate == "") {
						$strJoinDate = "";
					} else {
						$strJoinDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateOfJoining" id="txtDateOfJoining" border="1" style="width:70px" value="<?php echo $strJoinDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateOfJoining'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
				<select name="cboPayScale" style="width:110px">
				<?php
					$sqlPayScale		= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
					$resultPayScale		= mysql_query($sqlPayScale, $connHR);

					while ($rsPayScale = mysql_fetch_array($resultPayScale)) { ?>
					<option value="<?php echo $rsPayScale['PayScaleID']; ?>" <?php if($rsPromotionUpd['PayScaleID'] == $rsPayScale['PayScaleID']) echo "selected" ?> ><?php echo $rsPayScale['PayScaleName']; ?></option>
				<?php } ?>
				</select>
			</td>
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
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<?php
		$sqlPromotion	= "SELECT
			PromotionID,
			hrtdesignation.DesignationName,
			hrpromotion.NatureOfPromotionID,
			hrpromotion.MemoNo,
			hrpromotion.MemoDate,
			hrpromotion.JoinDate,
			hrtpayscale.PayScaleName
		FROM
			hrpromotion
			Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrpromotion.DesignationID
			Inner Join hrtpayscale ON hrtpayscale.PayScaleID = hrpromotion.PayScaleID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			PromotionID ASC";
		$resultPromotion	= mysql_query($sqlPromotion, $connHR);


		$iCounter = 0;
		while ($rsPromotion = mysql_fetch_array($resultPromotion)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:165px"><?php echo $rsPromotion['DesignationName']; ?></td>
			<td style="width:139px">
				<?php
					if($rsPromotion['NatureOfPromotionID'] == 1) {
						echo "Current Charge";
					} else {
						echo "Regular";
					}
				?>
			</td>
			<td style="width:90px"><?php echo $rsPromotion['MemoNo']; ?></td>
			<td style="width:100px"><?php echo $rsPromotion['MemoDate']; ?></td>
			<td style="width:100px"><?php echo $rsPromotion['JoinDate']; ?></td>
			<td style="width:120px"><?php echo $rsPromotion['PayScaleName']; ?></td>
			<td align="center"><a href="promotionUpdate.php?updateid=<?php echo $rsPromotion['PromotionID']; ?>" title="Edit this Record">Edit</a></td>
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
