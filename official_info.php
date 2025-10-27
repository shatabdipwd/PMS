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

<div class="main_block_title" style="margin-bottom:15px; clear:both;">Official Information</div>


<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">

<?php 
$sqlOfficialUpd		= "SELECT * FROM hrofficial WHERE OfficialID=".$_SESSION['sessEmpID'];
	$resultOfficialUpd	= mysql_query($sqlOfficialUpd, $connHR);
	$rsOfficialUpd		= mysql_fetch_array($resultOfficialUpd);
?>
<table class="custom_table">
<tr>
    <td>Cadre Name:</td>
	<td><?php echo $rsOfficialUpd['CadreName']; ?></td>
</tr>


<tr>
    <td>BSC Batch:</td>
<td>
<?php
$sqlBCSBatch		= "SELECT * FROM hrtbcsbatch where BatchID='".$rsOfficialUpd['BCSBatch']."'";
$resultBCSBatch		= mysql_query($sqlBCSBatch, $connHR);
$rsBCSBatch	= mysql_fetch_array($resultBCSBatch);
echo $rsBCSBatch['BatchName']; ?>
</td>
</tr>

<tr>
    <td>Entry Designation:</td>
    <td>
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation where DesignationID='".$rsOfficialUpd['EntryDesignationID']."'";
					$resultDesignation	= mysql_query($sqlDesignation, $connHR);
					$rsDesignation = mysql_fetch_array($resultDesignation);
					echo $rsDesignation['DesignationName']; ?></td>
</tr>

</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

<tr>
<td>Class:</td>
<td>

<!-- Restricting unauthorized editing of Emp Class -->
<?php						
$sqlEmpClass = "SELECT * FROM hrtempclass where EmpClassID = '".$rsOfficialUpd['ClassID']."'";
$resultEmpClass		= mysql_query($sqlEmpClass, $connHR);
$rsEmpClass	= mysql_fetch_array($resultEmpClass); 
echo $rsEmpClass['EmpClassName']; ?>
                </td>
</tr>

<tr>
<td>Entry Pay Scale:</td>
<td>
				<?php
					$sqlPayScale	= "SELECT * FROM hrtpayscale where PayScaleID='".$rsOfficialUpd['EntryPayScaleID']."' ORDER BY PayScaleName";
					$resultPayScale	= mysql_query($sqlPayScale, $connHR);
					$rsPayScale = mysql_fetch_array($resultPayScale);
					echo $rsPayScale['PayScaleName']; ?></td>
</tr>

<tr>
<td>Current Desig.</td>
<td>
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation where DesignationID='".$rsOfficialUpd['CurrentDesignationID']."'";
					$resultDesignation	= mysql_query($sqlDesignation, $connHR);
					$rsDesignation = mysql_fetch_array($resultDesignation);
					echo $rsDesignation['DesignationName']; ?></td>
</tr>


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
