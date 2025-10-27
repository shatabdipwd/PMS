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

	$strChildName		= fFormatString($_POST['txtChildName']);
	$strGenderID		= $_POST['cboGender'];

	$queryInsert = "INSERT INTO hrchildren (EmpID, ChildName, DOB, SexID)
					VALUES (".$_SESSION['sessEmpID'].", '".$strChildName."', '".$strDateOfBirth."', ".$strGenderID.")";

	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysql_query($queryInsert, $connHR) or die(mysql_error());


	if($InsertIntoDatabase){
		mysql_close($connHR);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: child.php');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>