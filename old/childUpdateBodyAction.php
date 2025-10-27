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


	$queryUpdate = "UPDATE hrchildren
						SET ChildName	= '".$strChildName."',
						DOB				= '".$strDateOfBirth."',
						SexID			= ".$strGenderID."
					WHERE
						ChildID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysql_query($queryUpdate, $connHR) or die(mysql_error());


	if($UpdateDatabase){
		mysql_close($connHR);
		//echo "Updated the list successfully.<br /><br />";
		header('Location: childUpdate.php?status=1');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>