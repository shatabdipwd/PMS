<?php	include_once("common/header.php");

	$strSpouseName		= fFormatString($_POST['txtSpouseName']);
	$strDistrictID		= $_POST['cboDistrict'];
	$strProfession		= fFormatString($_POST['txtProfession']);
	$strDesignation		= fFormatString($_POST['txtDesignation']);
	$strOrganization	= fFormatString($_POST['txtOrganization']);
	$strLocation		= fFormatString($_POST['txtLocation']);
	$strRemarks			= fFormatString($_POST['txtRemarks']);



	$queryInsert = "INSERT INTO hrspouse (
						EmpID, SpouseName, DistrictID,
						Profession, Designation, Organization, 
						Location, Remarks)
					VALUES (".$_SESSION['sessEmpID'].", '".$strSpouseName."', ".$strDistrictID.", 
								'".$strProfession."', '".$strDesignation."', '".$strOrganization."', 
								'".$strLocation."', '".$strRemarks."')";

	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysql_query($queryInsert, $connHR) or die(mysql_error());


	if($InsertIntoDatabase){
		mysql_close($connHR);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: spouse.php');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>