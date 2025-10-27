<?php
session_start();
include_once("common/connection.php");


$username=strtolower(trim($_POST['username']));
$password=$_POST['password'];

$query="select * from hradminuser
		where username='".$username."' AND password='".$password."' AND admintype=2";
$result=mysql_query($query) or die(mysql_error());
if(mysql_num_rows($result)==1)
{
	$row=mysql_fetch_array($result);
	$_SESSION['adminuserid']=$row['id'];
	$_SESSION['admintype']=$row['admintype'];
	$_SESSION['fullname']=$row['fullname'];
	$_SESSION['designation']=$row['designation'];
	header('Location:class2_all.php');
	}
	else {
	header('Location:index.php?msg=Username or Password Incorect');
	}
?>