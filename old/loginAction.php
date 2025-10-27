<?php
	ob_start();
	session_start();
	session_cache_expire (30);
	include_once("common/connection.php");

	if(isset($_POST['btnSubmit'])) {
		$strLogin = "SELECT * FROM secuser WHERE UserName='".$_POST['txtUserName']."' AND UserPassword='".md5($_POST['txtPassword'])."'";

		$resultLogin = mysql_query($strLogin, $connHR);
		if(mysql_num_rows($resultLogin) != 0) {
			$_SESSION['sessUserName'] = $_POST['txtUserName'];
			$rsLogin = mysql_fetch_assoc($resultLogin);
			$_SESSION['sessUserType'] = $rsLogin['UserType'];
			mysql_close($connHR);
	
			header('Location: home.php');
		}
		else {
			header("Location: index.php?err=Invalid Login Information");
		}
	}
?>