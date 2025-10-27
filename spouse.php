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

<div class="main_block_title" style="margin-bottom:15px; clear:both;">Spouse Information</div>
<?php 
$sqlSpouseUpd		= "SELECT * FROM hrspouse WHERE EmpID=".$_SESSION['sessEmpID'];
$resultSpouseUpd	= mysql_query($sqlSpouseUpd, $connHR);
$rsSpouseUpd		= mysql_fetch_array($resultSpouseUpd);
?>
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Spouse Name:</td>
    <td><?php echo $rsSpouseUpd['SpouseName']; ?></td>
</tr>


<tr>
    <td>Profession:</td>
    <td><?php echo $rsSpouseUpd['Profession']; ?></td>
</tr>


<tr>
    <td>Organization:</td>
    <td><?php echo $rsSpouseUpd['Organization']; ?></td>
    
</tr>


 <tr>
    <td>Designation:</td>
    <td><?php echo $rsSpouseUpd['Designation']; ?></td>
    </tr>
    
    <tr>
    <td>Location:</td>
    <td><?php echo $rsSpouseUpd['Location']; ?></td>
    </tr>
    
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">
<tr>
<td>Home District:</td>
    <td>
				<?php
					$sqlDistrict	= "SELECT * FROM hrtdistrict where DistrictID='".$rsSpouseUpd['DistrictID']."'";
					$resultDistrict	= mysql_query($sqlDistrict, $connHR);
					$rsDistrict = mysql_fetch_array($resultDistrict);
					echo $rsDistrict['DistrictName']; ?>
    </td>
    </tr>
    
       
<tr>
<td valign="top">Remarks:</td>
<td><?php echo $rsSpouseUpd['Remarks']; ?></td>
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
