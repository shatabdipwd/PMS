<?php	include_once("common/header.php");


	if(($_POST['txtDateMemo'] == "") || ($_POST['txtDateMemo'] == "--")) {
		$strDateMemo = "0000-00-00";
	}
	else {
		$strDateMemo	= $_POST['txtDateMemo'];

		$strDate	= substr($strDateMemo, 0, 2);
		$strMonth	= substr($strDateMemo, 3, 2);
		$strYear	= substr($strDateMemo, 6, 4);
		$strDateMemo = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtDateOfJoining'] == "") || ($_POST['txtDateOfJoining'] == "--")) {
		$strDateOfJoining = "0000-00-00";
	}
	else {
		$strDateOfJoining	= $_POST['txtDateOfJoining'];

		$strDate	= substr($strDateOfJoining, 0, 2);
		$strMonth	= substr($strDateOfJoining, 3, 2);
		$strYear	= substr($strDateOfJoining, 6,4);
		$strDateOfJoining = $strYear."-".$strMonth."-".$strDate;
	}

	$strDesignationID		= fFormatString($_POST['cboDesignation']);
	$strNatureOfPromotionID	= fFormatString($_POST['cboNatureOfPromotion']);
	$strMemoNo				= fFormatString($_POST['txtMemoNo']);
	$strPayScaleID			= fFormatString($_POST['cboPayScale']);


	$queryUpdate = "UPDATE hrpromotion
						SET DesignationID	= ".$strDesignationID.",
						NatureOfPromotionID	= ".$strNatureOfPromotionID.",
						MemoNo				= '".$strMemoNo."',
						MemoDate			= '".$strDateMemo."',
						JoinDate			= '".$strDateOfJoining."',
						PayScaleID			= ".$strPayScaleID."
					WHERE
						PromotionID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysql_query($queryUpdate, $connHR) or die(mysql_error());


	if($UpdateDatabase){
		mysql_close($connHR);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: promotionUpdate.php?status=1');
	} else {
		echo mysql_error();
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>