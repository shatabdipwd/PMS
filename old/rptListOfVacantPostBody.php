<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: List of Vacant Posts</td></tr>
</table>

<form name="frmPublicationType" action="rptListOfVacantPost.php" method="post">
	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:420px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Search for Vacant Posts:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">
		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="1" <?php if($_POST['rdoChoice']==1 || $_POST['rdoChoice']=='') echo "checked='checked'";?>  /></td>
			<td colspan="2"><span onclick="selRadio(0);" style="cursor:pointer">List All Vacant Posts of PWD</span></td>
		</tr>

		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="2" <?php if($_POST['rdoChoice']==2) echo "checked='checked'";?> /></td>
			<td style="width:110px">By Zone:</td>
			<td style="width:280px">
				<select name="cboZone" style="width:270px" onfocus="selRadio(1);">
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysql_query($sqlZone, $connHR);
	
					while ($rsZone = mysql_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['cboZone']==$rsZone['OfficeID']) echo "selected";?>><?php echo $rsZone['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="3" <?php if($_POST['rdoChoice']==3) echo "checked='checked'";?> /></td>
			<td>By Circle:</td>
			<td>
				<select name="cboCircle" style="width:270px" onfocus="selRadio(2);">
				<?php
					$sqlCircle		= "SELECT * FROM hrtoffice WHERE ZoneID<>0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultCircle	= mysql_query($sqlCircle, $connHR);
	
					while ($rsCircle = mysql_fetch_array($resultCircle)) { ?>
					<option value="<?php echo $rsCircle['OfficeID']; ?>" <?php if($_POST['cboCircle']==$rsCircle['OfficeID']) echo "selected";?>><?php echo $rsCircle['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="4" <?php if($_POST['rdoChoice']==4) echo "checked='checked'";?> /></td>
			<td>By Division:</td>
			<td>
				<select name="cboDivision" style="width:270px" onfocus="selRadio(3);">
				<?php
					$sqlDivision	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID<>0 AND DivisionID=0 ORDER BY OfficeName";
					$resultDivision	= mysql_query($sqlDivision, $connHR);
	
					while ($rsDivision = mysql_fetch_array($resultDivision)) { ?>
					<option value="<?php echo $rsDivision['OfficeID']; ?>" <?php if($_POST['cboDivision']==$rsDivision['OfficeID']) echo "selected";?>><?php echo $rsDivision['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="5" <?php if($_POST['rdoChoice']==5) echo "checked='checked'";?> /></td>
			<td>By Designation:</td>
			<td>
				<select name="cboDesignation" style="width:270px" onfocus="selRadio(4);">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation ORDER BY DesignationName";
					$resultDesignation	= mysql_query($sqlDesignation, $connHR);
	
					while ($rsDesignation = mysql_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['cboDesignation']==$rsDesignation['DesignationID']) echo "selected";?>><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<tr class="HiRow">
			<td>&nbsp;</td>
			<td><b>Sorted By:</b></td>
			<td>
				<input type="checkbox" name="chkSortPostName" value="PostName" <?php if(isset($_POST["chkSortPostName"])) echo " checked='checked'" ?> />Post
				<input type="checkbox" name="chkSortOfficeName" value="OfficeName" <?php if(isset($_POST["chkSortOfficeName"])) echo " checked='checked'" ?> />Office
				<input type="checkbox" name="chkSortVacantDate" value="VacantDate" <?php if(isset($_POST["chkSortVacantDate"])) echo " checked='checked'" ?> />Vacant Since
			</td>
		</tr>
		<tr>
			<td colspan="2">&nbsp;</td>
			<td align="left"><input type="submit" name="btnSearch" value="Search" style="width:100px" /></td>
		</tr>
	</table>
	</td></tr>
	</table>
	<!-- end of search criteria -->
</form>

<?php
	//if search button is clicked only then the resuly will be displayed
	if($_POST['btnSearch'] != "") {
		$strOrder = "";
		if(isset($_POST["chkSortPostName"])) {
			$strOrder 	= $_POST["chkSortPostName"];			
		}

		if(isset($_POST["chkSortOfficeName"])) {
			if($strOrder <> "") {
				$strOrder	= $strOrder.", ".$_POST["chkSortOfficeName"];
			} else {
				$strOrder	= $_POST["chkSortOfficeName"];
			}
		}

		if(isset($_POST["chkSortVacantDate"])) {
			if($strOrder <> "") {
				$strOrder	= $strOrder.", ".$_POST["chkSortVacantDate"];
			} else {
				$strOrder	= $_POST["chkSortVacantDate"];
			}
		}

		if($strOrder <> "") {
			$strOrder = " ORDER BY ".$strOrder;
		}
?>
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:200px">Post</td>
		<td style="width:330px">Office</td>
		<td style="width:150px">Equivalent Desig.</td>
		<td style="width:100px">Vacant Since</td>
	</tr>
	<?php
		if($_POST['rdoChoice']==1) //all vacant post
		{
			$sqlVacantSince = "SELECT
				hrtpost.PostID,
				hrtpost.PostName,
				hrtpost.VacantDate,
				hrtdesignation.DesignationName,
				hrtoffice.OfficeName
			FROM
				hrtpost
				Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
				Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
			WHERE
				(hrtoffice.OfficeID NOT IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE (hrtoffice.OfficeID=165) OR (hrtoffice.OfficeID=172) OR (hrtoffice.ZoneID=165) OR (hrtoffice.CircleID IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID=165)))) 
			AND (EmpID=0)".$strOrder;
		}

		if($_POST['rdoChoice']==2) //by zone
		{
			$sqlVacantSince = "SELECT
								hrtpost.PostID,
								hrtpost.PostName,
								hrtpost.VacantDate,
								hrtdesignation.DesignationName,
								hrtoffice.OfficeName
							FROM
								hrtpost
								Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
								Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							WHERE
								(hrtpost.EmpID=0)							
							AND (hrtoffice.OfficeID=".$_POST['cboZone']." OR hrtoffice.ZoneID=".$_POST['cboZone'].") ".$strOrder;
		}

		if($_POST['rdoChoice']==3) //by circle
		{
			$sqlVacantSince = "SELECT
								hrtpost.PostID,
								hrtpost.PostName,
								hrtpost.VacantDate,
								hrtdesignation.DesignationName,
								hrtoffice.OfficeName
							FROM
								hrtpost
								Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
								Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							WHERE
								hrtpost.EmpID=0
						AND (hrtoffice.OfficeID=".$_POST['cboCircle']." OR hrtoffice.CircleID=".$_POST['cboCircle'].") ".$strOrder;
		}

		if($_POST['rdoChoice']==4) //by division
		{
			$sqlVacantSince = "SELECT
								hrtpost.PostID,
								hrtpost.PostName,
								hrtpost.VacantDate,
								hrtdesignation.DesignationName,
								hrtoffice.OfficeName
							FROM
								hrtpost
								Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
								Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							WHERE
								hrtpost.EmpID=0
								AND hrtoffice.OfficeID=".$_POST['cboDivision']." ".$strOrder;
		}

		if($_POST['rdoChoice']==5) //by designation, excluding deputation postings
		{
			$sqlVacantSince =  "SELECT
								hrtpost.PostID,
								hrtpost.PostName,
								hrtpost.VacantDate,
								hrtdesignation.DesignationName,
								hrtoffice.OfficeName
							FROM
								hrtpost
								Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
								Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							WHERE
								(hrtpost.EmpID=0)
								AND (hrtoffice.OfficeID NOT IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE (hrtoffice.OfficeID=165) OR (hrtoffice.OfficeID=172) OR (hrtoffice.ZoneID=165) OR (hrtoffice.CircleID IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID=165))))
								AND (hrtpost.DesignationID=".$_POST['cboDesignation'].") ".$strOrder;
		}

		$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
		$i=0;
		while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) {
			$i++;
	 ?>
	 	<tr>
			<td><?php echo $rsVacantSince['PostName']; ?></td>
			<td><?php echo $rsVacantSince['OfficeName']; ?></td>
			<td><?php echo $rsVacantSince['DesignationName']; ?></td>
			<td><?php echo $rsVacantSince['VacantDate']; ?></td>
		</tr>
	<?php } ?>
		<tr>
			<td colspan="4" align="center"><b>Total <?php echo $i;?> vacant posts found</b></td>
		</tr>
</table>
<?php 
} // end of btnSearch
?>