<?php
session_start();
include_once("common/connection.php");

$date=date('Y-m-d',strtotime($_POST['dateofbirth']));
$nationalid=strtolower(trim($_POST['nationalid']));

$query="select hrpersonnel.GradationNo,hrpersonnel.EmpID, hrpersonnel.FullName, hrtdesignation.DesignationName, hrtoffice.OfficeName as currentoffice
		from hrpersonnel
		INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
		LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
		LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
		LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID 
		where DOB='".$date."' AND NationalID='".$nationalid."'";
$result=mysql_query($query) or die(mysql_error());
if(mysql_num_rows($result)==1)
{
	$row=mysql_fetch_array($result);
	$_SESSION['sessGradationNo']=$row['GradationNo'];
	$_SESSION['sessEmpID']=$row['EmpID'];
	$_SESSION['FullName']=$row['FullName'];
	$_SESSION['DesignationName']=$row['DesignationName'];
	$_SESSION['OfficeName']=$row['currentoffice'];
	header('Location:personal.php');
	}
	else {
	header('Location:index.php?msg=Date or Birth or National ID No. mismatch');
	}
?>