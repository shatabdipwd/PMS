<?php
include_once("common/connection.php");
$DOB=date('Y-m-d',strtotime($_POST['DOB']));
$query="update hrpersonnel set 
		DOB='".$DOB."',
		NationalID='".$_POST['NationalID']."'
		where EmpID='".$_POST['EmpID']."'";
$result=mysql_query($query) or die(mysql_error());
if($result)
{
	header("location:class1_all.php");
}

/*GradationNo='".$_POST['GradationNo']."',
		OrderID='".$_POST['OrderID']."',
		ce='".$_POST['ce']."', */
?>