<?php
include_once("common/connection.php");
$DOB=date('Y-m-d',strtotime($_POST['DOB']));
$query="update hrpersonnel set 
		OrderID='".$_POST['OrderID']."',
		DOB='".$DOB."',
		NationalID='".$_POST['NationalID']."',
		ce='".$_POST['ce']."'
		where EmpID='".$_POST['EmpID']."'";
$result=mysql_query($query) or die(mysql_error());
if($result)
{
	header("location:class2_all.php");
}
?>