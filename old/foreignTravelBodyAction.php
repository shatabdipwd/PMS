<?php	include_once("common/header.php");

	if(($_POST['txtDateFrom'] == "") || ($_POST['txtDateFrom'] == "--")) {
		$strDateFrom = "0000-00-00";
	}
	else {
		$strDateFrom	= $_POST['txtDateFrom'];

		$strDate	= substr($strDateFrom, 0, 2);
		$strMonth	= substr($strDateFrom, 3, 2);
		$strYear	= substr($strDateFrom, 6,4);
		$strDateFrom = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtDateTo'] == "") || ($_POST['txtDateTo'] == "--")) {
		$strDateTo = "0000-00-00";
	}
	else {
		$strDateTo	= $_POST['txtDateTo'];

		$strDate	= substr($strDateTo, 0, 2);
		$strMonth	= substr($strDateTo, 3, 2);
		$strYear	= substr($strDateTo, 6,4);
		$strDateTo	= $strYear."-".$strMonth."-".$strDate;
	}


	$strCountryID	= $_POST['cboCountry'];
	$strPurpose		= fFormatString($_POST['txtPurpose']);
	$strRemarks		= fFormatString($_POST['txtRemarks']);



	$queryInsert = "INSERT INTO hrforeigntravell (
						EmpID, CountryID, Purpose, 
						FromDate, ToDate, Remarks)
					VALUES (".$_SESSION['sessEmpID'].", ".$strCountryID.", '".$strPurpose."',
						 '".$strDateFrom."', '".$strDateTo."', '".$strRemarks."')";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysql_query($queryInsert, $connHR) or die(mysql_error());


	if($InsertIntoDatabase){
		mysql_close($connHR);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: foreignTravel.php');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>