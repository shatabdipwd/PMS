<?php 
session_start(); 
if($_SESSION['adminuserid']=='')
{
	echo "<script>location.replace('index.php');</script>";
	exit();
}
session_unset('adminuserid');
session_unset('admintype');
session_unset('fullname');
session_unset('designation');
session_destroy();
header('Location:index.php');
?>
