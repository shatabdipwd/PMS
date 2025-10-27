<?php
	include_once("common/connection.php");

	if(isset($_REQUEST['id'])) {
		$iPID	= $_REQUEST['id'];
	} else {
		$iPID	= 0;
	}

	$spDelete = "CALL spDelPosting(".$iPID.")";
	
	$Action	= mysql_query($spDelete, $connHR) or die(mysql_error());

	if($Action){
		mysql_close($connHR);
		header('Location: posting.php');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error in deleting posting information.</font>";
	}
?>