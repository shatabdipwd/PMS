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

<div class="main_block_title">Previous Service</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Employer:</td>
	<td><input type="text" name="txtNameOfEmployee" value="<?php echo $rsOtherServicesUpd['NameOfEmployee']; ?>" /></td>
</tr>


<tr>
    <td>Employer Address:</td>
    <td><input type="text" name="txtEmployerAddress" value="<?php echo $rsOtherServicesUpd['EmployerAddress']; ?>" /></td>
</tr>

<tr>
    <td>Type of Service:</td>
    <td><input type="text" name="txtTypeOfService" value="<?php echo $rsOtherServicesUpd['TypeOfService']; ?>" /></td>
</tr>

</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

<tr>
<td>Designation:</td>
<td><input type="text" name="txtPosition" value="<?php echo $rsOtherServicesUpd['Position']; ?>" /></td>
</tr>

<tr>
<td>Start Date:</td>
<td>
<?php
$strFromDate = $rsOtherServicesUpd['FromDate'];
$strYear	= substr($strFromDate, 0,4);
$strMonth	= substr($strFromDate, 5, 2);
$strDate	= substr($strFromDate, 8, 2);
if($strFromDate == ""){
$strFromDate = "";
} else {
$strFromDate = $strDate."-".$strMonth."-".$strYear;
}
?>
<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:200px" value="<?php echo $strFromDate; ?>" />
<a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a></td>
</tr>


<tr>
<td>End Date:</td>
<td>
<?php
$strToDate = $rsOtherServicesUpd['ToDate'];
$strYear	= substr($strToDate, 0,4);
$strMonth	= substr($strToDate, 5, 2);
$strDate	= substr($strToDate, 8, 2);
if($strToDate == ""){
$strToDate = "";
} else {
$strToDate	= $strDate."-".$strMonth."-".$strYear;
}
?>
<input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:200px" value="<?php echo $strToDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a>
</td>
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
    <th>Employer</th>
    <th>Employer Address</th>
    <th>Type of Service</th>
    <th>Position</th>
    <th>From</th>
    <th>To</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
		$sqlOtherServices		= "SELECT * FROM hrotherservices WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY OtherServicesID ASC";
		$resultOtherServices	= mysql_query($sqlOtherServices, $connHR);
		$count = 0;
		while ($rsOtherServices = mysql_fetch_array($resultOtherServices)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsOtherServices['NameOfEmployee']; ?></td>
    <td><?php echo $rsOtherServices['EmployerAddress']; ?></td>
    <td><?php echo $rsOtherServices['TypeOfService']; ?></td>
    <td><?php echo $rsOtherServices['Position']; ?></td>
    <td><?php echo date('M d, Y',strtotime($rsOtherServices['FromDate'])); ?></td>
    <td><?php echo date('M d, Y',strtotime($rsOtherServices['ToDate'])); ?></td>
    <!--<td align="center"><a href="otherServicesUpdate.php?updateid=<?php echo $rsOtherServices['OtherServicesID']; ?>" title="Edit this Record">Edit</a></td>-->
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
