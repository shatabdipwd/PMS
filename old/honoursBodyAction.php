<?php	include_once("common/header.php");

	if(($_POST['txtHonoursDate'] == "") || ($_POST['txtHonoursDate'] == "--")) {
		$strHonoursDate = "0000-00-00";
	}
	else {
		$strHonoursDate	= $_POST['txtHonoursDate'];

		$strDate	= substr($strHonoursDate, 0, 2);
		$strMonth	= substr($strHonoursDate, 3, 2);
		$strYear	= substr($strHonoursDate, 6,4);
		$strHonoursDate = $strYear."-".$strMonth."-".$strDate;
	}


	$strHonour				= fFormatString($_POST['txtHonour']);
	$strInstitution			= fFormatString($_POST['txtInstitution']);
	$strGround				= fFormatString($_POST['txtGround']);



	$queryInsert = "INSERT INTO hrhonours (
						EmpID, HonoursTitle, Institute,
						HonoursDate, Ground)
					VALUES (".$_SESSION['sessEmpID'].", '".$strHonour."', '".$strInstitution."', 
							'".$strHonoursDate."', '".$strGround."')";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysql_query($queryInsert, $connHR) or die(mysql_error());


	if($InsertIntoDatabase){
		mysql_close($connHR);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: honours.php');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>