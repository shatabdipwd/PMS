<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: List of Officers in Lien</td></tr>
</table>

<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:50px"><a href="rptOfficersInLien.php?s=GradationNo">Grad. #</a></td>
		<td style="width:135px"><a href="rptOfficersInLien.php?s=FullName">Full Name</a></td>
		<td style="width:135px"><a href="rptOfficersInLien.php?s=DesignationName">Designation</a></td>
		<td style="width:135px"><a href="rptOfficersInLien.php?s=LPosition">Lien Position</a></td>
		<td style="width:135px"><a href="rptOfficersInLien.php?s=LOrganization">Organization</a></td>
		<td style="width:135px"><a href="rptOfficersInLien.php?s=LAddress">Address</a></td>
		<td style="width:70px" align="right"><a href="rptOfficersInLien.php?s=FromDate">From</a></td>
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
							hrtdesignation.DesignationName,
							hrposting.LPosition,
							hrposting.LOrganization,
							hrposting.LAddress,
							hrposting.LRemarks,
							hrposting.FromDate						
						FROM
							hrpersonnel
						Inner Join 
							hrposting ON hrpersonnel.EmpID = hrposting.EmpID
						Inner Join 
							hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
						Left Join 
							hrtdesignation ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
						WHERE
							hrofficial.JobStatusID = 1 AND
							hrposting.InLien = 1 AND
							hrposting.PostingID
							IN(SELECT MAX(PostingID) FROM hrposting GROUP BY EmpID) 
						ORDER BY ".$sortedby." ASC";

	$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
	
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) {
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['LPosition']; ?></td>
		<td><?php echo $rsVacantSince['LOrganization']; ?></td>
		<td><?php echo $rsVacantSince['LAddress']; ?></td>
		<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>
	</tr>
<?php } ?>
</table>
