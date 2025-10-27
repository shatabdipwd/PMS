<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>
	<?php include("third_party.php"); ?>
</head>


<body onLoad="setfocus();" style="border:1px solid #ccc;">
<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:968px; border:1px solid #ccc;">

<tr><td colspan="2"><?php include_once("common/header1.php"); ?></td></tr>

<tr>
<td valign="top" style="width:220px;"><?php include_once("common/inner_left.php"); ?></td>

<td valign="top" style="width:740px">
<!-- main content body start -->

<div class="maincontent" >

<div class="main_block_title">Leave History</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">

<?php
//$sqlPromotionUpd	= "SELECT * FROM hrpromotion WHERE PromotionID=".$_SESSION['sessEmpID'];
	//$resultPromotionUpd	= mysql_query($sqlPromotionUpd, $connHR);
	//$rsPromotionUpd = mysql_fetch_array($resultPromotionUpd);
?>
<table class="form_table">
<tr>
<td>Leave Type:</td>
<td>
<select name="cboLeaveType">
<?php
$sqlLeave		= "SELECT * FROM hrtleavetype";
$resultLeave	= mysql_query($sqlLeave, $connHR);

while ($rsLeave = mysql_fetch_array($resultLeave)) { ?>
<option value="<?php echo $rsLeave['LeaveTypeID']; ?>" <?php if($rsLeaveHistoryUpd['LeaveTypeID'] == $rsLeave['LeaveTypeID']) echo "selected" ?> ><?php echo $rsLeave['LeaveName']; ?></option>
<?php } ?>
</select>
                </td>
</tr>

<tr>
    <td>Remarks:</td>
    <td><textarea name="txtRemarks"><?php echo $rsLeaveHistoryUpd['Remarks']; ?></textarea></td>
</tr>


</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

    <tr>
    <td>From Date:</td>
    <td><?php
					$strFromDate = $rsLeaveHistoryUpd['FromDate'];

					$strYear	= substr($strFromDate, 0,4);
					$strMonth	= substr($strFromDate, 5, 2);
					$strDate	= substr($strFromDate, 8, 2);
					if($strFromDate == "") {
						$strFromDate = "";
					} else {
						$strFromDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:200px" value="<?php echo $strFromDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    <tr>
    <td>To Date:</td>
    <td><?php
					$strToDate = $rsLeaveHistoryUpd['ToDate'];

					$strYear	= substr($strToDate, 0,4);
					$strMonth	= substr($strToDate, 5, 2);
					$strDate	= substr($strToDate, 8, 2);
					if($strToDate == "") {
						$strToDate = "";
					} else {
						$strToDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:200px" value="<?php echo $strToDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    
    
    
   <tr>
    <td colspan="2" align="right">
    <input type="reset" name="btnReset" value="Cancel" style="width:100px" />
    <input type="submit" name="btnInsert" value="Add Now" style="width:100px" />
    </td>
</tr> 
</table>
</div>

-->

<div class="mainblock" style="float:left; width:100%;">
<table class="custom_table" style="width:100%;">
<thead>
    <tr>
    <th>Sl.</th>
    <th>Leave Type</th>
    <th>From Date</th>
    <th>To Date</th>
    <th>Remarks</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
		$sqlLeaveHistory = "SELECT
			LeaveHistoryID, 
			hrtleavetype.LeaveName,
			hrleavehistory.FromDate,
			hrleavehistory.ToDate,
			hrleavehistory.Remarks
		FROM
			hrtleavetype
			Inner Join hrleavehistory ON hrtleavetype.LeaveTypeID = hrleavehistory.LeaveTypeID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			LeaveHistoryID ASC";

		$resultLeaveHistory	= mysql_query($sqlLeaveHistory, $connHR);
		$count = 0;
		while ($rsLeaveHistory = mysql_fetch_array($resultLeaveHistory)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsLeaveHistory['LeaveName']; ?></td>
    <td><?php echo $rsLeaveHistory['FromDate']; ?></td>
    <td><?php echo $rsLeaveHistory['ToDate']; ?></td>
    <td><?php echo $rsLeaveHistory['Remarks']; ?></td>
    <!--<td align="center"><a href="leaveUpdate.php?updateid=<?php echo $rsLeaveHistory['LeaveHistoryID']; ?>" title="Edit this Record">Edit</a></td>-->
   </tr>
    <?php } ?>
    
    </tbody>
 </table>
 </div>


</div>

<!-- Manin content body end -->
</td>
</tr>
    


<tr bgcolor="#4B8F3C"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>

</table>
</body>
</html>
