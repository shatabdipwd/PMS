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

<div class="main_block_title" style="margin-bottom:15px;">Basic Information</div>

<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td width="150">Gradation No.:</td>
    <td><input type="text" name="txtGradationNo"/></td>
</tr>

<tr>
    <td>Full Name:</td>
    <td><input type="text" name="txtFullName"/></td>
</tr>

<tr>
    <td>Father's Name:</td>
    <td><input type="text" name="txtFatherName"/></td>
</tr>

<tr>
    <td>Mother's Name:</td>
    <td><input type="text" name="txtMotherName"/></td>
</tr>

<tr>
    <td>National ID No.:</td>
    <td><input type="text" name="txtNationalID"/></td>
</tr>

<tr>
    <td>Date of Birth:</td>
    <td><input type="text" name="txtDateOfBirth" id="txtDateOfBirth" value="" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateOfBirth'); return false;"><img src="images/calendar.png" border="0"></a>
</td>


<tr>
    <td>Phone (Res.):</td>
    <td><input type="text" name="txtPhoneResidence"/></td>
</tr>

<tr>
    <td>Phone (Mobile):</td>
    <td><input type="text" name="txtPhoneMobile"/></td>
</tr>


<tr>
    <td>Present Address:</td>
    <td><textarea name="txtPresentAddress"></textarea></td>
</tr>

<tr>
    <td>Permanent Address:</td>
    <td><textarea name="txtPermanentAddress"></textarea></td>
</tr>



</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">

<table class="form_table">
<tr>
    <td>Home District:</td>
    <td>
    <select name="cboDistrict">
    <?php
    $sqlDistrict	= "SELECT * FROM hrtdistrict";
    $resultDistrict	= mysql_query($sqlDistrict, $connHR);
    
    while ($rsDistrict = mysql_fetch_array($resultDistrict)) { ?>
    <option value="<?php echo $rsDistrict['DistrictID']; ?>"><?php echo $rsDistrict['DistrictName']; ?></option>
    <?php }; ?>
    </select>
    </td>
</tr>

<tr>
    <td>Gender:</td>
    <td>
    <select name="cboGender">
    <?php
    $sqlSex		= "SELECT * FROM hrtsex";
    $resultSex	= mysql_query($sqlSex, $connHR);
    
    while ($rsSex = mysql_fetch_array($resultSex)) { ?>
    <option value="<?php echo $rsSex['SexID']; ?>"><?php echo $rsSex['SexName']; ?></option>
    <?php }; ?>
    </select>
    </td>
</tr>

<tr>
    <td>Religion:</td>
    <td>
    <select name="cboReligion">
    <?php
    $sqlReligion	= "SELECT * FROM hrtreligion";
    $resultReligion	= mysql_query($sqlReligion, $connHR);
    
    while ($rsReligion = mysql_fetch_array($resultReligion)) { ?>
    <option value="<?php echo $rsReligion['ReligionID']; ?>"><?php echo $rsReligion['ReligionName']; ?></option>
    <?php }; ?>
    </select>
    </td>
</tr>

<tr>
    <td>Marital Status:</td>
    <td>
    <select name="cboMaritalStatus">
    <?php
    $sqlMaritalStatus	= "SELECT * FROM hrtmaritalstatus";
    $resultMaritalStatus	= mysql_query($sqlMaritalStatus, $connHR);
    
    while ($rsMaritalStatus = mysql_fetch_array($resultMaritalStatus)) { ?>
    <option value="<?php echo $rsMaritalStatus['MaritalStatusID']; ?>"><?php echo $rsMaritalStatus['MaritalStatusName']; ?></option>
    <?php }; ?>
    </select>
    </td>
</tr>

<tr>
    <td>Blood Group:</td>
    <td>
    <select name="cboBloodGroup">
    <?php
    $sqlBloodGroup	= "SELECT * FROM hrtbloodgroup";
    $resultBloodGroup	= mysql_query($sqlBloodGroup, $connHR);
    
    while ($rsBloodGroup = mysql_fetch_array($resultBloodGroup)) { ?>
    <option value="<?php echo $rsBloodGroup['BloodGroupID']; ?>"><?php echo $rsBloodGroup['BloodGroupName']; ?></option>
    <?php }; ?>
    </select>
    </td>
</tr>



<tr>
    <td>Email (personal):</td>
    <td><input type="text" name="txtEmail"/></td>
</tr>

<tr>
    <td>Email (Official):</td>
    <td><input type="text" name="txtOffEmail"/></td>
</tr>

<tr>
    <td>TIN No.:</td>
    <td><input type="text" name="txtTaxID"/></td>
</tr>



<tr>
    <td>Select Image:</td>
    <td><input type="file" name="txtImage"/></td>
</tr>

<tr>
    <td colspan="2"><input type="checkbox" name="rdoGovtAccomodation" /> I am currently availing Govt. Accommodation</td>
    </tr>
    <tr>
    <td colspan="2"><input type="checkbox" name="rdoFreedomFighter" /> I am a Freedom Fighter</td>
</tr>


<!--<tr>
    <td colspan="2" align="center">
    <input type="submit" name="btnInsert" value="Save" style="width:100px" />
    <input type="reset" name="btnReset" value="Cancel" style="width:100px" />
    </td>
</tr>-->

</table>
</div>

<div class="main_block_title" style="margin-bottom:15px; clear:both;">Spouse Information</div>

<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Spouse Name:</td>
    <td><input type="text" name="txtSpouseName" /></td>
</tr>


<tr>
    <td>Profession:</td>
    <td><input type="text" name="txtProfession"/></td>
</tr>


<tr>
    <td>Organization:</td>
    <td><input type="text" name="txtOrganization"/></td>
    
</tr>


 <tr>
    <td>Designation:</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
    
    <tr>
    <td>Location:</td>
    <td><input type="text" name="txtLocation"/></td>
    </tr>
    
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">
<tr>
<td>Home District:</td>
    <td>
    <select name="cboDistrict">
    <?php
    $sqlDistrict	= "SELECT * FROM hrtdistrict";
    $resultDistrict	= mysql_query($sqlDistrict, $connHR);
    
    while ($rsDistrict = mysql_fetch_array($resultDistrict)) { ?>
    <option value="<?php echo $rsDistrict['DistrictID']; ?>" <?php if($rsSpouseUpd['DistrictID'] == $rsDistrict['DistrictID']) echo "selected" ?> >	<?php echo $rsDistrict['DistrictName']; ?></option>
    <?php }; ?>
    </select>
    </td>
    </tr>
    
       
<tr>
<td valign="top">Remarks:</td>
<td><textarea name="txtRemarks"/></textarea></td>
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
