<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management :: Reports</title>
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
<script type="text/javascript">
	function ShowMsg(i)
	{
		alert(i + " officers marked as retired.");
	}
</script>
</head>


<body>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px" bgcolor="#c0c0c0"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading">
	  <td>Class 1 Officers: Mark as Retired</td>
	</tr>
</table>

<?php 
	if(($_REQUEST['btnMarkRetired']=="Mark Retired"))
	{
		$markedEmpIDs = $_POST['EmpIDs'];
		$ln = count($markedEmpIDs);
		$success = 0;
		
		/* accessing array values for selected emp ids*/
		for($i=0; $i < $ln; $i++)
		{
			$sql = "CALL spMarkRetiredByEmpID(".$markedEmpIDs[$i].")";
			$dbResponse	= mysql_query($sql, $connHR) or die(mysql_error());
			/*counting successful entries*/
			if($dbResponse)
				++$success;
		}		
		if($success>0)
		{
			$msg = $success." officers marked as retired.";
		?>
			<script language="javascript" type="text/javascript">
				alert("<?php echo $msg;?>");
			</script>
<?php
		}
	}//if
?>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" name="f" id="f">
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:30px"></td>
		<td style="width:50px">Grad No.</td>
		<td style="width:120px">Full Name</td>
		<td style="width:120px">Designation</td>
		<td style="width:130px">Posting</td>
		<td style="width:80px">LPR Date</td>		
	</tr>
<?php		
	$sqlVacantSince = 	"SELECT 
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName,
							DATE_ADD(hrpersonnel.DOB, INTERVAL + 57 YEAR) AS LPRDate
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
						WHERE DATE_ADD(hrpersonnel.DOB, INTERVAL + 57 YEAR) < curdate() AND hrofficial.JobStatusID=1 AND hrofficial.ClassID=2
						ORDER BY DesignationName, LPRDate";

	$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
	$i=0;
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) 
	{		
 ?>
	<tr>
		<td align="center"><input type="checkbox" name="EmpIDs[]" value="<?php echo $rsVacantSince['EmpID']; ?>"></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		<td><?php echo DateDisplay($rsVacantSince['LPRDate']); ?></td>
	</tr>
<?php
	 	$i++;
	 	} 
?>		

<tr>
<td colspan='4' align='center'><b>
  Total <?php echo $i; ?> Class-1 officer(s) listed</b></td>
<td colspan='2' align='center'><input type="submit" value="Mark Retired" name="btnMarkRetired" onclick="return confirm('Are you sure to mark the selected officers as Retired?');"></td>
</tr>

</table>
</form>
	
	</td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>