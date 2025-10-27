<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: education.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:780px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:780px">
		<tr class="pageHeading"><td>Educational Information:</td></tr>
	</table>
</td></tr>

<tr><td>
	<form name="frmEmployeeSearch" action="education.php" method="post">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if(!isset($_SESSION['sessGradationNo'])) { ?>
		<tr  bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> (Gradation No. <b><?php echo $_SESSION['sessGradationNo']; ?></b>)</font></td>
		</tr>
		<?php } ?>

		<tr  bgcolor="#FFFF99">
			<td align="center">
			<b>Enter Gradation No.:</b>
			<input type="text" name="txtSearchGradation" size="15" maxlength="16" value="<?php echo $_SESSION['sessGradationNo']; ?>" />&nbsp;
			<input type="submit" name="btnSearch" value=" Go " />&nbsp;&nbsp;
			<a href="javascript: showSearch();"><img src="images/search.gif" alt="Search Employee" border="0" /></a>
			</td>
		</tr>
	</table>
	</form>
</td></tr>

<tr><td>
	<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlEducationUpd	= "SELECT * FROM hreducation WHERE EducationID=".$_SESSION['UpdateID'];
	$resultEducationUpd	= mysql_query($sqlEducationUpd, $connHR);
	$rsEducationUpd		= mysql_fetch_array($resultEducationUpd);
	?>
	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmEducation" action="educationBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmEducation" action="educationUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:780px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:81px">Degree</td>
			<td style="width:102px">Subject/ Major</td>
			<td style="width:130px">Name of Institute</td>
			<td style="width:35px">Year</td>
			<td style="width:75px">Div/ CGPA</td>
			<td style="width:100px">Country</td>
			<td style="width:74px">Distinction</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
				<select name="cboDegree" style="width:80px">
				<?php
					$sqlDegree		= "SELECT * FROM hrtdegree";
					$resultDegree	= mysql_query($sqlDegree, $connHR);
	
					while ($rsDegree = mysql_fetch_array($resultDegree)) { ?>
					<option value="<?php echo $rsDegree['DegreeID']; ?>" <?php if($rsEducationUpd['DegreeID'] == $rsDegree['DegreeID']) echo "selected" ?> ><?php echo $rsDegree['DegreeName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td>
				<select name="cboSubject" style="width:100px">
				<?php
					$sqlSubject		= "SELECT * FROM hrtsubject ORDER BY SubjectName";
					$resultSubject	= mysql_query($sqlSubject, $connHR);
	
					while ($rsSubject = mysql_fetch_array($resultSubject)) { ?>
					<option value="<?php echo $rsSubject['SubjectID']; ?>" <?php if($rsEducationUpd['MajorID'] == $rsSubject['SubjectID']) echo "selected" ?> ><?php echo $rsSubject['SubjectName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td><input type="text" name="txtNameOfInstitute" maxlength="250" border="1" style="width:120px" value="<?php echo $rsEducationUpd['Institution']; ?>" /></td>
			<td><input type="text" name="txtPassingYear" maxlength="4" border="1" style="width:30px" value="<?php echo $rsEducationUpd['PassingYr']; ?>" /></td>
			<td><input type="text" name="txtResult" maxlength="250" border="1" style="width:70px" value="<?php echo $rsEducationUpd['DivCGPA']; ?>" /></td>
			<td>
				<select name="cboCountry" style="width:100px">
				<?php
					$sqlCountry		= "SELECT * FROM hrtcountry";
					$resultCountry	= mysql_query($sqlCountry, $connHR);
	
					while ($rsCountry = mysql_fetch_array($resultCountry)) { ?>
					<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsEducationUpd['CountryID'] == $rsCountry['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td><input type="text" name="txtDistinction" maxlength="250" border="1" style="width:70px" value="<?php echo $rsEducationUpd['Distinction']; ?>" /></td>
			<td>
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:70px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:70px" />
			<?php } ?>
			</td>
		</tr>
	</table>
	</form>
</td></tr>

<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:780px; border-collapse:collapse">
	<?php
		$sqlEdication = "SELECT
			EducationID,
			hrtdegree.DegreeName,
			hrtsubject.SubjectName,
			hreducation.Institution,
			hreducation.PassingYr,
			hreducation.DivCGPA,
			hrtcountry.CountryName,
			hreducation.Distinction
		FROM
			hreducation
			Inner Join hrtdegree ON hrtdegree.DegreeID = hreducation.DegreeID
			Inner Join hrtsubject ON hrtsubject.SubjectID = hreducation.MajorID
			Inner Join hrtcountry ON hrtcountry.CountryID = hreducation.CountryID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			EducationID ASC";


		//$sqlEdication		= "SELECT * FROM hreducation WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY EducationID ASC";
		$resultEdication	= mysql_query($sqlEdication, $connHR);

		while ($rsEdication = mysql_fetch_array($resultEdication)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:81px"><?php echo $rsEdication['DegreeName']; ?></td>
			<td style="width:102px"><?php echo $rsEdication['SubjectName']; ?></td>
			<td style="width:130px"><?php echo $rsEdication['Institution']; ?></td>
			<td style="width:47px"><?php echo $rsEdication['PassingYr']; ?></td>
			<td style="width:100px"><?php echo $rsEdication['DivCGPA']; ?></td>
			<td style="width:105px"><?php echo $rsEdication['CountryName']; ?></td>
			<td style="width:100px"><?php echo $rsEdication['Distinction']; ?></td>
			<td align="center"><a href="educationUpdate.php?updateid=<?php echo $rsEdication['EducationID']; ?>" title="Edit this Record">Edit</a></td>
		</tr>
	<?php } ?>
	</table>
</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>