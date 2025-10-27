<?php	include_once("common/header.php");

	$strYearsACRNotSubmitted = fFormatString($_POST['txtYearsACRNotSubmitted']);

	$queryUpdate = "UPDATE hracrhistory
						SET YearACRNotSubmitted	= ".$strYearsACRNotSubmitted."
					WHERE
						ACRHistoryID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysql_query($queryUpdate, $connHR) or die(mysql_error());


	if($UpdateDatabase){
		mysql_close($connHR);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: acrHistory.php?status=1');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>