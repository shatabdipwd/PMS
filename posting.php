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

<div class="main_block_title">Posting History</div>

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
    <th>Sl.</th>
    <th>Post Name</th>
    <th>Office Name</th>
    <th>From Date</th>
    <th>To Date</th>
    <th>Pay Scale</th>
    </tr>
    </thead>
    
    <tbody>
    
    <?php
		$strGNo			=$_SESSION['sessEmpID'];
		$strSQLSearch	="SELECT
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
		$count = 0;
		while($rsSQLSearch = mysql_fetch_array($resultSQLSearch)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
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
			<!--<td align="center"><a href="postingUpdate.php?updateid=<?php echo $rsSQLSearch['PostingID']; ?>">Edit</a> | <a href="postingDelete.php?id=<?php echo $rsSQLSearch['PostingID']; ?>" onclick="JavaScript:return(confirm('Are you sure to delete this posting?'));">Delete</a></td>-->
   </tr>
    <?php } } ?>
    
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
