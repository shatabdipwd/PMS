<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>
	<?php include("third_party.php");?>
</head>


<body onLoad="setfocus();" style="border:1px solid #ccc;">
<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:968px; border:1px solid #ccc;">

<tr><td colspan="2"><?php include_once("common/header1.php"); ?></td></tr>

<tr>
<td valign="top" style="width:220px;"><?php include_once("common/inner_left.php"); ?></td>

<td valign="top" style="width:740px">
<!-- main content body start -->

<div class="maincontent" >

<?php 
$sqlPersonnelUpd	= "SELECT * FROM hrpersonnel WHERE EmpID=".$_SESSION['sessEmpID'];
$resultPersonnelUpd	= mysql_query($sqlPersonnelUpd, $connHR);
$rsPersonnelUpd		= mysql_fetch_array($resultPersonnelUpd); 
?>

<div class="main_block_title" style="margin-bottom:15px;">Basic Information</div>

<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="custom_table" style="width:100%;">
<tr>
    <td width="150">Gradation No.:</td>
    <td><?php echo $rsPersonnelUpd['GradationNo']; ?></td>
</tr>

<tr>
    <td>Full Name:</td>
    <td><?php echo $rsPersonnelUpd['FullName']; ?></td>
</tr>

<tr>
    <td>Father's Name:</td>
    <td><?php echo $rsPersonnelUpd['FatherName']; ?></td>
</tr>

<tr>
    <td>Mother's Name:</td>
    <td><?php echo $rsPersonnelUpd['MotherName']; ?></td>
</tr>

<tr>
    <td>National ID No.:</td>
    <td><?php echo $rsPersonnelUpd['NationalID']; ?></td>
</tr>

<tr>
    <td>Date of Birth:</td>
    <?php
					if($rsPersonnelUpd['DOB'] != "") {
						$strDateOfBirth = $rsPersonnelUpd['DOB'];

						$strYear	= substr($strDateOfBirth, 0,4);
						$strMonth	= substr($strDateOfBirth, 5, 2);
						$strDate	= substr($strDateOfBirth, 8, 2);
						$strDateOfBirth = $strDate."-".$strMonth."-".$strYear;
					} else {
						$strDateOfBirth = "";
					}
				?>
    <td><?php echo $strDateOfBirth; ?></td>


<tr>
    <td>Phone (Res.):</td>
    <td><?php echo $rsPersonnelUpd['PhoneRes']; ?></td>
</tr>

<tr>
    <td>Phone (Mobile):</td>
    <td><?php echo $rsPersonnelUpd['PhoneMobile']; ?></td>
</tr>


<tr>
    <td>Present Address:</td>
    <td><?php echo $rsPersonnelUpd['AddressPresent']; ?></td>
</tr>

<tr>
    <td>Permanent Address:</td>
    <td><?php echo $rsPersonnelUpd['AddressPermanent']; ?></td>
</tr>



</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">

<table class="form_table">
<tr>
    <td>Home District:</td>
    <td>
 
				<?php
					$sqlDistrict	= "SELECT * FROM hrtdistrict where DistrictID='".$rsPersonnelUpd['DistrictID']."'";
					$resultDistrict	= mysql_query($sqlDistrict, $connHR);
					$rsDistrict = mysql_fetch_array($resultDistrict); 
					echo $rsDistrict['DistrictName'];
					?>
    </td>
</tr>

<tr>
    <td>Gender:</td>
    <td>
				<?php
					$sqlSex		= "SELECT * FROM hrtsex where SexID='".$rsPersonnelUpd['SexID']."'";
					$resultSex	= mysql_query($sqlSex, $connHR);
					$rsSex = mysql_fetch_array($resultSex);
					echo $rsSex['SexName']; ?>
                    
    </td>
</tr>

<tr>
    <td>Religion:</td>
    <td>
	<?php
    $sqlReligion	= "SELECT * FROM hrtreligion where ReligionID='".$rsPersonnelUpd['ReligionID']."'";
    $resultReligion	= mysql_query($sqlReligion, $connHR);
    $rsReligion = mysql_fetch_array($resultReligion);
    echo $rsReligion['ReligionName']; 
    ?>
    </td>
</tr>

<tr>
    <td>Marital Status:</td>
    <td>
				<?php
					$sqlMaritalStatus	= "SELECT * FROM hrtmaritalstatus where MaritalStatusID='".$rsPersonnelUpd['MaritalStatusID']."'";
					$resultMaritalStatus	= mysql_query($sqlMaritalStatus, $connHR);
					$rsMaritalStatus = mysql_fetch_array($resultMaritalStatus);
					echo $rsMaritalStatus['MaritalStatusName']; ?>
    </td>
</tr>

<tr>
    <td>Blood Group:</td>
    <td>

				<?php
					$sqlBloodGroup	= "SELECT * FROM hrtbloodgroup where BloodGroupID='".$rsPersonnelUpd['BloodGroupID']."'";
					$resultBloodGroup	= mysql_query($sqlBloodGroup, $connHR);
					$rsBloodGroup = mysql_fetch_array($resultBloodGroup);
					echo $rsBloodGroup['BloodGroupName']; ?>
    </td>
</tr>



<tr>
    <td>Email (personal):</td>
    <td><?php echo $rsPersonnelUpd['Email']; ?></td>
</tr>

<tr>
    <td>Email (Official):</td>
    <td><?php echo $rsPersonnelUpd['OffEmail']; ?></td>
</tr>

<tr>
    <td>TIN No.:</td>
    <td><?php echo $rsPersonnelUpd['TaxID']; ?></td>
</tr>


<tr>
    <td colspan="2"><input type="checkbox" name="rdoGovtAccomodation" <?php if ($rsPersonnelUpd['GovtAccomodation'] == 0) { echo 'checked="checked"';} ?>/> I am currently availing Govt. Accommodation</td>
    </tr>
    <tr>
    <td colspan="2"><input type="checkbox" name="rdoFreedomFighter"  <?php if ($rsPersonnelUpd['FreedomFighter'] == 1) { echo 'checked="checked"';} ?>/> I am a Freedom Fighter</td>
</tr>


<tr>
    <td colspan="2" align="center">
    <input type="submit" name="btnInsert" value="Next Information" style="width:130px" />
    </td>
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
