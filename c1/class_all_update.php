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

<td valign="top" style="width:960px">
<!-- main content body start -->

<div class="maincontent" >

<div class="main_block_title" style="margin-bottom:15px; clear:both;">Personal Information</div>
<?php 
$sqlSpouseUpd		= "SELECT * FROM hrpersonnel  WHERE EmpID=".$_GET['id'];
$resultSpouseUpd	= mysql_query($sqlSpouseUpd, $connHR);
$rsSpouseUpd		= mysql_fetch_array($resultSpouseUpd);
?>
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<form name="form1" method="post" action="class1_all_update_process.php">
<table class="form_table">
<input type="hidden" name="EmpID" value="<?php echo $_GET['id'];?>" />
<tr>
    <td>Full Name:</td>
    <td><input type="text" name="FullName" value="<?php echo $rsSpouseUpd['FullName']; ?>"  disabled="disabled"/></td>
</tr>


<tr>
    <td>Gradation Number:</td>
    <td><input type="text" name="GradationNo" value="<?php echo $rsSpouseUpd['GradationNo']; ?>" disabled="disabled" /></td>
</tr>


<!--<tr>
    <td>Order ID:</td>
    <td><input type="text" name="OrderID" value="<?php echo $rsSpouseUpd['OrderID']; ?>" /></td>
</tr> -->

<tr>
    <td>Date of Birth:</td>
    <td><input type="text" name="DOB" value="<?php echo date('d-m-Y',strtotime($rsSpouseUpd['DOB'])); ?>" id="DOB" />
    <a href="#" onClick="cdp1.showCalendar(this, 'DOB'); return false;"><img src="images/calendar.png" border="0"></a>	
    </td>
</tr>


<tr>
    <td>National ID:</td>
    <td><input type="text" name="NationalID" value="<?php echo $rsSpouseUpd['NationalID']; ?>" /></td>
</tr>

<!--<tr>
    <td>Civil or E/M:</td>
    <td><input type="radio" name="ce" value="1" <?php if($rsSpouseUpd['ce']==1) echo 'checked="checked"'; ?> />Civil &nbsp;&nbsp;&nbsp; <input type="radio" name="ce" value="2" <?php if($rsSpouseUpd['ce']==2) echo 'checked="checked"'; ?> />E/M</td>
    
</tr> -->

<tr>
<td>&nbsp;</td>
    <td align="left"><input type="submit" name="btnInsert" value="Save" style="width:100px" />
    <input type="button" name="btnReset" value="Cancel" style="width:100px" /> 
    </td>
</tr>
 
    
</table>
</form>
</div>



</div>

<!-- Manin content body end -->
</td>
</tr>
    


<tr bgcolor="#4B8F3C"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>

</table>

<?php require_once "calendar_table.php"; ?>
</body>
</html>
