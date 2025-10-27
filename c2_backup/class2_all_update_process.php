<?php
include_once("common/connection.php");
$query="update hrpersonnel set 
		GradationNo='".$_POST['GradationNo']."',
		OrderID='".$_POST['OrderID']."',
		ce='".$_POST['ce']."'
		where EmpID='".$_POST['EmpID']."'";
$result=mysql_query($query) or die(mysql_error());
if($result)
{
	header("location:class2_all.php");
}
?>