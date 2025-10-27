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

<div class="main_block_title">Education Information</div>


<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Degree Name:</td>
    <td><select name="cboDegree">
				<?php
					$sqlDegree		= "SELECT * FROM hrtdegree";
					$resultDegree	= mysql_query($sqlDegree, $connHR);
	
					while ($rsDegree = mysql_fetch_array($resultDegree)) { ?>
					<option value="<?php echo $rsDegree['DegreeID']; ?>" <?php if($rsEducationUpd['DegreeID'] == $rsDegree['DegreeID']) echo "selected" ?> ><?php echo $rsDegree['DegreeName']; ?></option>
				<?php } ?>
				</select></td>
</tr>


<tr>
    <td>Subject/Major:</td>
    <td><select name="cboSubject">
				<?php
					$sqlSubject		= "SELECT * FROM hrtsubject ORDER BY SubjectName";
					$resultSubject	= mysql_query($sqlSubject, $connHR);
	
					while ($rsSubject = mysql_fetch_array($resultSubject)) { ?>
					<option value="<?php echo $rsSubject['SubjectID']; ?>" <?php if($rsEducationUpd['MajorID'] == $rsSubject['SubjectID']) echo "selected" ?> ><?php echo $rsSubject['SubjectName']; ?></option>
				<?php } ?>
				</select></td>
</tr>


<tr>
    <td>Name of Institute:</td>
    <td><input type="text" name="txtOrganization"/></td>
    
</tr>


 <tr>
    <td>Year of Passing:</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
    
        
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

 <tr>
    <td>Div / GPA:</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
<tr>
<td>Country:</td>
    <td>
    <select name="cboCountry">
				<?php
					$sqlCountry		= "SELECT * FROM hrtcountry";
					$resultCountry	= mysql_query($sqlCountry, $connHR);
	
					while ($rsCountry = mysql_fetch_array($resultCountry)) { ?>
					<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsEducationUpd['CountryID'] == $rsCountry['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
				<?php } ?>
				</select>
    </td>
    </tr>
    
       
<tr>
    <td>Distinction</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
    
   <tr>
    <td colspan="2" align="right">
    <input type="reset" name="btnReset" value="Cancel" style="width:100px" />
    <input type="submit" name="btnInsert" value="Add Now" style="width:100px" />
    </td>
</tr> 
</table>
</div>

-->

<div class="mainblock" style="float:left; width:100%;">
<table class="custom_table" style="width:100%;">
<thead>
    <tr>
    <th>Sl.</th>
    <th>Degree Name</th>
    <th>Subject/ Major</th>
    <th>Name of Institute</th>
    <th>Year</th>
    <th>Div/ CGPA</th>
    <th>Country</th>
    <th>Distinction</th>
    </tr>
    </thead>
    
    <tbody>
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
			EmpID='".$_SESSION['sessEmpID']."'
		ORDER BY
			EducationID ASC";
		$resultEdication	= mysql_query($sqlEdication, $connHR);
		$count=0;
		while ($rsEdication = mysql_fetch_array($resultEdication)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsEdication['DegreeName']; ?></td>
    <td><?php echo $rsEdication['SubjectName']; ?></td>
    <td><?php echo $rsEdication['Institution']; ?></td>
    <td><?php echo $rsEdication['PassingYr']; ?></td>
    <td><?php echo $rsEdication['DivCGPA']; ?></td>
    <td><?php echo $rsEdication['CountryName']; ?></td>
    <td><?php echo $rsEdication['Distinction']; ?></td>
    <!--<td><a href="educationUpdate.php?updateid=<?php echo $rsEdication['EducationID']; ?>" title="Edit this Record">Edit</a></td>-->
    </tr>
    <?php } ?>
    
    </tbody>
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
