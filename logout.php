<?php 
session_start(); 
if($_SESSION['sessGradationNo']=='')
{
	echo "<script>location.replace('index.php');</script>";
	exit();
}
session_unset('sessGradationNo');
session_unset('sessEmpID');
session_unset('FullName');
session_unset('DesignationName');
session_unset('OfficeName');
session_destroy();
header('Location:index.php');
?>
