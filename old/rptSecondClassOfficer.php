<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management :: Reports</title>
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
</head>


<body>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px" bgcolor="#c0c0c0"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading">
	  <td>Report: List of Class 2 Officers</td>
	</tr>
</table>

<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:30px">Sl.</td>
		<td style="width:50px">Grad No.</td>
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
		<td style="width:150px">Posting</td>
	</tr>
<?php		
	$sqlVacantSince = 	"SELECT 
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
						WHERE hrofficial.JobStatusID=1 AND hrofficial.ClassID=3 
						ORDER BY (GradationNo+0)";

	$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
	$i=0;
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php echo $i; ?></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
	</tr>
<?php 	} 
		echo "<tr><td colspan='5' align='center'><b>Total ".$i." officers listed</b></td></tr>";
?>
</table>

	
	</td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>