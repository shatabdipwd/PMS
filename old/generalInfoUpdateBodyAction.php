<?php	include_once("common/header.php");

	if(($_POST['txtDateOfBirth'] == "") || ($_POST['txtDateOfBirth'] == "--")) {
		$strDateOfBirth = "0000-00-00";
	}
	else {
		$strDateOfBirth	= $_POST['txtDateOfBirth'];

		$strDate	= substr($strDateOfBirth, 0, 2);
		$strMonth	= substr($strDateOfBirth, 3, 2);
		$strYear	= substr($strDateOfBirth, 6,4);
		$strDateOfBirth = $strYear."-".$strMonth."-".$strDate;
	}

	$strGradationNo		= fFormatString($_POST['txtGradationNo']);
	$strFullName		= fFormatString($_POST['txtFullName']);
	$strFatherName		= fFormatString($_POST['txtFatherName']);
	$strMotherName		= fFormatString($_POST['txtMotherName']);
	$strNationalID		= fFormatString($_POST['txtNationalID']);

	$strDistrictID		= $_POST['cboDistrict'];
	$strGenderID		= $_POST['cboGender'];
	$strReligionID		= $_POST['cboReligion'];
	$strMaritalStatusID	= $_POST['cboMaritalStatus'];
	$strBloodGroupID	= $_POST['cboBloodGroup'];
	$strPhoneResidence	= fFormatString($_POST['txtPhoneResidence']);
	$strPhoneMobile		= fFormatString($_POST['txtPhoneMobile']);
	$strImage			= $_FILES['txtImage']['name'];
	$strEmail			= fFormatString($_POST['txtEmail']);
	$strTaxID			= fFormatString($_POST['txtTaxID']);
	if($_POST['rdoGovtAccomodation'] == "on") { $strGovtAccomodation = 1; } else { $strGovtAccomodation = 0; }
	if($_POST['rdoFreedomFighter'] == "on") { $strFreedomFighter = 1; } else { $strFreedomFighter = 0; }


	$strPresentAddress	= fFormatString($_POST['txtPresentAddress']);
	$strPresentThana	= fFormatString($_POST['txtPresentThana']);
	$strPresentDistrictID = $_POST['cboPresentDistrict'];

	$strPermanentAddress= fFormatString($_POST['txtPermanentAddress']);
	$strPermanentPO		= fFormatString($_POST['txtPermanentPO']);
	$strPermanentThana	= fFormatString($_POST['txtPermanentThana']);
	$strPermanentDistrictID	= $_POST['cboPermanentDistrict'];


	if($strImage != "") {
		$queryUpdate = "UPDATE hrpersonnel SET
							GradationNo		= '".$strGradationNo."',
							FullName		= '".$strFullName."',
							FatherName		= '".$strFatherName."',
							MotherName		= '".$strMotherName."',
							NationalID		= '".$strNationalID."',
							DOB				= '".$strDateOfBirth."',
							DistrictID		= ".$strDistrictID.",
							SexID			= ".$strGenderID.",
							ReligionID		= ".$strReligionID.",
							MaritalStatusID	= ".$strMaritalStatusID.",
							BloodGroupID	= ".$strBloodGroupID.",
							PhoneRes		= '".$strPhoneResidence."',
							PhoneMobile		= '".$strPhoneMobile."',
							ImagePath		= '".$strImage."',
	
							AddressPresent	= '".$strPresentAddress."',
							PreThana		= '".$strPresentThana."',
							PreDistrictID	= ".$strPresentDistrictID.",
	
							AddressPermanent= '".$strPermanentAddress."',
							PerPO			= '".$strPermanentPO."',
							PerThana		= '".$strPermanentThana."',
							PerDistrictID	= ".$strPermanentDistrictID.",
	
							Email			= '".$strEmail."',
							TaxID			= '".$strTaxID."',
							GovtAccomodation= ".$strGovtAccomodation.",
							FreedomFighter	= ".$strFreedomFighter."
						WHERE
							EmpID=".$_SESSION['UpdateID'];
	} else {
		$queryUpdate = "UPDATE hrpersonnel SET
							GradationNo		= '".$strGradationNo."',
							FullName		= '".$strFullName."',
							FatherName		= '".$strFatherName."',
							MotherName		= '".$strMotherName."',
							NationalID		= '".$strNationalID."',
							DOB				= '".$strDateOfBirth."',
							DistrictID		= ".$strDistrictID.",
							SexID			= ".$strGenderID.",
							ReligionID		= ".$strReligionID.",
							MaritalStatusID	= ".$strMaritalStatusID.",
							BloodGroupID	= ".$strBloodGroupID.",
							PhoneRes		= '".$strPhoneResidence."',
							PhoneMobile		= '".$strPhoneMobile."',
	
							AddressPresent	= '".$strPresentAddress."',
							PreThana		= '".$strPresentThana."',
							PreDistrictID	= ".$strPresentDistrictID.",
	
							AddressPermanent= '".$strPermanentAddress."',
							PerPO			= '".$strPermanentPO."',
							PerThana		= '".$strPermanentThana."',
							PerDistrictID	= ".$strPermanentDistrictID.",
	
							Email			= '".$strEmail."',
							TaxID			= '".$strTaxID."',
							GovtAccomodation= ".$strGovtAccomodation.",
							FreedomFighter	= ".$strFreedomFighter."
						WHERE
							EmpID=".$_SESSION['UpdateID'];
	}


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysql_query($queryUpdate, $connHR) or die(mysql_error());


	if($UpdateDatabase){
		if($strImage != "") {
			if (move_uploaded_file($_FILES['txtImage']['tmp_name'], $Upload.$_FILES['txtImage']['name'])) {
				print "<b><font color=blue>File was successfully uploaded.</font></b><br />";
				//--------------------------------------------------------------
				// Renaming the uploaded file
				$strExtension = pathinfo($Upload.$strImage);
				$strNewName = $_SESSION['UpdateID'].".".$strExtension['extension'];

				$dir = opendir($Upload);
				while ($f = readdir($dir)) {
					if ($f==$strImage) {
						rename($Upload.$f, $Upload.$strNewName);
					}
				}

				//Update the new uploaded file name information into the database
				$queryUpdate = "UPDATE hrpersonnel SET ImagePath='".$strNewName."' WHERE EmpID=".$_SESSION['UpdateID'];
				mysql_query($queryUpdate, $connHR) or die(mysql_error());
				//echo $queryUpdate."<br />";

				closedir($dir);
				//--------------------------------------------------------------
			} else {
				echo mysql_error($connHR);
				print "<br /><b><font color=red>Unable to upload the file!  Here's some debugging info:</font></b>\n";
				print_r($_FILES);
			}
		}


		mysql_close($connHR);
		//echo "Updated the list successfully.<br /><br />";
		header('Location: generalInfoUpdate.php?updateid='.$_SESSION['UpdateID'].'&status=1');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>