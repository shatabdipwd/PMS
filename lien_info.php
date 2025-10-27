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

<div class="main_block_title">Lien Information</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">

<?php
//$sqlPromotionUpd	= "SELECT * FROM hrpromotion WHERE PromotionID=".$_SESSION['sessEmpID'];
	//$resultPromotionUpd	= mysql_query($sqlPromotionUpd, $connHR);
	//$rsPromotionUpd = mysql_fetch_array($resultPromotionUpd);
?>
<table class="form_table">
<tr>
<td>Position:</td>
<td><input type="text" name="txtPosition" value="<?php echo $rsPostingUpd['LPosition']; ?>" /></td>
</tr>

<tr>
<td>Employer:</td>
<td><input type="text" name="txtOrganization" value="<?php echo $rsPostingUpd['LOrganization']; ?>" /></td>
</tr>

<tr>
<td>Organization:</td>
<td><input type="text" name="txtAddress" value="<?php echo $rsPostingUpd['LAddress']; ?>" /></td>
</tr>

<tr>
<td>Country:</td>
<td>
<select name="cboCountry">
<?php
$sqlCountry		= "SELECT * FROM hrtcountry";
$resultCountry	= mysql_query($sqlCountry, $connHR);

while ($rsCountry = mysql_fetch_array($resultCountry)) { ?>
<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsCountry['CountryID'] == $rsPostingUpd['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
<?php } ?>
</select>
</td>
</tr>
    
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

    <tr>
    <td>From Date:</td>
    <td><?php
					if($rsPostingUpd['FromDate'] <> "") {
						$strFromDate = $rsPostingUpd['FromDate'];
						$strYear	= substr($strFromDate, 0,4);
						$strMonth	= substr($strFromDate, 5, 2);
						$strDate	= substr($strFromDate, 8, 2);
						$strFromDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:200px" value="<?php echo $strFromDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    <tr>
    <td>To Date:</td>
    <td><?php
					if($rsPostingUpd['ToDate'] <> "") {
						$strToDate = $rsPostingUpd['ToDate'];
						$strYear	= substr($strToDate, 0,4);
						$strMonth	= substr($strToDate, 5, 2);
						$strDate	= substr($strToDate, 8, 2);
						$strToDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:200px" value="<?php echo $strToDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    <tr>
    <td>Remarks:</td>
    <td><textarea name=""><?php echo $rsPostingUpd['LRemarks']; ?></textarea></td>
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
    <th>Position</th>
    <th>Employer</th>
    <th>Organization</th>
    <th>Country</th>
    <th>From Date</th>
    <th>To Date</th>
    <th>Remarks</th>
    </tr>
    </thead>
    
    <tbody>
    
    <?php
		$sqlPosting	= "SELECT
			PostingID,
			hrposting.LPosition,
			hrposting.LOrganization,
			hrposting.LAddress,
			hrtcountry.CountryName,
			hrposting.FromDate,
			hrposting.ToDate,
			hrposting.LRemarks
		FROM
			hrtcountry
			Inner Join hrposting ON hrtcountry.CountryID = hrposting.CountryID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
			AND InLien=1
		ORDER BY
			hrposting.FromDate ASC";
		$resultPosting	= mysql_query($sqlPosting, $connHR);
		$count = 0;
		while ($rsPosting = mysql_fetch_array($resultPosting)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsPosting['LPosition']; ?></td>
    <td><?php echo $rsPosting['LOrganization']; ?></td>
    <td><?php echo $rsPosting['LAddress']; ?></td>
    <td><?php echo $rsPosting['CountryName']; ?></td>
    <td><?php echo $rsPosting['FromDate']; ?></td>
    <td><?php echo $rsPosting['ToDate']; ?></td>
    <td><?php echo $rsPosting['LRemarks']; ?></td>
    <!--<td align="center"><a href="lienUpdate.php?updateid=<?php echo $rsPosting['PostingID']; ?>" title="Edit this Record">Edit</a></td>-->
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
