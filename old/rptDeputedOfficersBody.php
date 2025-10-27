<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: Officers in Deputation</td></tr>
</table>

<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:100px"><a href="rptDeputedOfficers.php?s=GradationNo">Gradation No.</a></td>
		<td style="width:200px"><a href="rptDeputedOfficers.php?s=FullName">Full Name</a></td>
		<td style="width:160px"><a href="rptDeputedOfficers.php?s=PostName">Designation</a></td>
		<td style="width:220px"><a href="rptDeputedOfficers.php?s=OfficeName">Office Name</a></td>
		<td style="width:100px" align="right"><a href="rptDeputedOfficers.php?s=FromDate">Date of Joining</a></td>
	</tr>
<?php
	//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	$sqlVacantSince = 	"SELECT
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							hrposting.FromDate							
						FROM
							hrpersonnel
						Inner Join 
							hrtpost ON hrpersonnel.EmpID = hrtpost.EmpID
						Inner Join
							hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
						Inner Join 
							hrposting ON hrposting.EmpID = hrpersonnel.EmpID
						WHERE hrposting.ToDate = '000-00-00' AND  hrtpost.OfficeID IN
						(SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID = 165
						UNION
						SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.CircleID IN 
						(SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID = 165)
						UNION
						SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.CircleID IN
						(SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.CircleID IN
						(select hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID = 165)))
						ORDER BY ".$sortedby." ASC";
						//OfficeID of Deputation = 165

	$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
	
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) {
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['PostName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>
	</tr>
<?php } ?>
</table>
