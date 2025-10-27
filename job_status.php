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

<div class="main_block_title">Job Status</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">

<?php
//$sqlPromotionUpd	= "SELECT * FROM hrpromotion WHERE PromotionID=".$_SESSION['sessEmpID'];
	//$resultPromotionUpd	= mysql_query($sqlPromotionUpd, $connHR);
	//$rsPromotionUpd = mysql_fetch_array($resultPromotionUpd);
?>
<table class="form_table">
<tr>
<td>Select Office:</td>
<td><select name="office"><option value="">Select Office Name</option></select></td>
</tr>

<tr>
<td>Select Post:</td>
<td><select name="post"><option value="">Select Post Name</option></select></td>
</tr>

<tr>
<td>From Date:</td>
<td><input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:200px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a></td>
</tr>

<tr>
<td>To Date:</td>
<td><input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:200px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a></td>
</tr>
    
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

    <tr>
    <td>Pay Scale:</td>
    <td><select name="cboPayScale">
					<?php
						$sqlPayScale		= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
						$resultPayScale		= mysql_query($sqlPayScale, $connHR);
					
						while ($rsPayScale = mysql_fetch_array($resultPayScale)) { ?>
						<option value="<?php echo $rsPayScale['PayScaleID']; ?>"><?php echo $rsPayScale['PayScaleName']; ?></option>
					<?php } ?>
					</select></td>
    </tr>
    
    <tr>
    <td>Last Drawn Pay:</td>
    <td><input type="text" name="txtLastPay"/></td>
    </tr>
    
    <tr>
    <td>Reserve Info:</td>
    <td><input type="text" name="txtDeputation"/></td>
    </tr>
    
    <tr>
    <td>Country:</td>
    <td><select name="cboCountry">
					<?php
						$sqlCountry		= "SELECT * FROM hrtcountry";
						$resultCountry	= mysql_query($sqlCountry, $connHR);
					
						while ($rsCountry = mysql_fetch_array($resultCountry)) { ?>
						<option value="<?php echo $rsCountry['CountryID']; ?>"><?php echo $rsCountry['CountryName']; ?></option>
					<?php } ?>
					</select></td>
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
    
    <th>Job Status</th>
    <th>Status Date</th>
    <th>Remarsk</th>
    </tr>
    </thead>
    
    <tbody>
    
    <?php
		$sqlCurrStatusUpd		= "SELECT JobStatusID, JobStatusDate, JobStatusRemarks FROM hrofficial WHERE OfficialID=".$_SESSION['UpdateID'];
		$resultCurrStatusUpd	= mysql_query($sqlCurrStatusUpd, $connHR);
		$rsCurrStatusUpd		= mysql_fetch_array($resultCurrStatusUpd);
			?>
    <tr>
    
   <td><?php if($rsCurrStatusUpd['JobStatusID'] == 1) { echo 'Currently Working'; } else if ($rsCurrStatusUpd['JobStatusID'] == 2) {echo 'Retired';} else if($rsCurrStatusUpd['JobStatusID'] == 3) { echo 'Resigned';} else { echo 'Terminated';} ?></td>
   <td><?php echo $rsCurrStatusUpd['JobStatusDate'];?></td>
   <td><?php echo $rsCurrStatusUpd['JobStatusRemarks'];?></td>
			
   </tr>
    <?php  ?>
    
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
