<?php	include_once("common/header.php");

	$strOfficeID	= $_POST['cboZone'];
	$strPostID		= $_POST['cboPost'];

	if($_POST['txtDateFrom'] == "") {
		$strDateFrom = "0000-00-00";
	}
	else {
		$strDateFrom	= $_POST['txtDateFrom'];

		$strDate	= substr($strDateFrom, 0, 2);
		$strMonth	= substr($strDateFrom, 3, 2);
		$strYear	= substr($strDateFrom, 6, 4);
		$strDateFrom = $strYear."-".$strMonth."-".$strDate;
	}

	if($_POST['txtDateTo'] == "") {
		$strDateTo = "0000-00-00";
	}
	else {
		$strDateTo	= $_POST['txtDateTo'];
		$strDate	= substr($strDateTo, 0, 2);
		$strMonth	= substr($strDateTo, 3, 2);
		$strYear	= substr($strDateTo, 6,4);
		$strDateTo = $strYear."-".$strMonth."-".$strDate;
	}

	$strPayScaleID		= $_POST['cboPayScale'];
	if(fFormatString($_POST['txtLastPay']) == "") {$strLastPay = 0;} else{$strLastPay = fFormatString($_POST['txtLastPay']);}
	$strDeputation		= fFormatString($_POST['txtDeputation']);
	$strCountryID		= $_POST['cboCountry'];


	$queryUpdate = "CALL spUpdPosting (".$_SESSION['sessEmpID'].", ".$strPostID.", ".$strOfficeID.", 
								'".$strDateFrom."', '".$strDateTo."', 
								".$strPayScaleID.", ".$strLastPay.", '".$strDeputation."', 
								".$strCountryID.", ".$_SESSION['UpdateID'].")";


	//echo $queryUpdate;
	$UpdateIntoDatabase	= mysql_query($queryUpdate, $connHR) or die(mysql_error());

	//after inserting curent posting update the last post info	
	if($UpdateIntoDatabase){
		mysql_close($connHR);
		//echo "Updated into the list successfully.<br /><br />";
		header('Location: posting.php');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error in saving posting information.</font>";
	}
?>