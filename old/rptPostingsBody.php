<?php
//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	$sqlVacantSince = 	"SELECT
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							posting.FromDate
						FROM
							hrtpost
							Inner Join hrpersonnel ON hrpersonnel.EmpID=hrtpost.EmpID
							Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
							Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							Inner Join
							(
							SELECT 
								hrposting.EmpID,
								MAX(hrposting.FromDate) AS FromDate
							FROM hrposting
							GROUP BY hrposting.EmpID
							) AS posting ON posting.EmpID=hrtpost.EmpID
						WHERE
							hrtpost.EmpID!=0
						ORDER BY ".$sortedby." ASC";
?>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: Current Postings of Officers</td></tr>
	<tr align="right"><td><a href="rptPostingsExcel.php" style="text-decoration:none; color:#CC0000; font-weight:bold">Export to Excel</a></td></tr>
</table>

<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:100px"><a href="rptPostings.php?s=GradationNo">Gradation No.</a></td>
		<td style="width:200px"><a href="rptPostings.php?s=FullName">Full Name</a></td>
		<td style="width:160px"><a href="rptPostings.php?s=PostName">Designation</a></td>
		<td style="width:220px"><a href="rptPostings.php?s=OfficeName">Office Name</a></td>
		<td style="width:100px" align="right"><a href="rptPostings.php?s=FromDate">From Date</a></td>
	</tr>
<?php
	$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
	$i=0;
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) {
		$i++;
 	?>
		<tr>
			<td><?php echo $rsVacantSince['GradationNo']; ?></td>
			<td><?php echo $rsVacantSince['FullName']; ?></td>
			<td><?php echo $rsVacantSince['PostName']; ?></td>
			<td><?php echo $rsVacantSince['OfficeName']; ?></td>
			<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>
		</tr>
	<?php } ?>
		<tr>
			<td colspan="5" align="center"><b>Total <?php echo $i;?> postings listed</b></td>
		</tr>
</table>
