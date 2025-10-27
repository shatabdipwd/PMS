<?php include_once("common/connection.php");
$query="delete from hrtoffice where OfficeID='".$_GET['oid']."'";
$result=mysql_query($query) or die(mysql_error());
header('setOffice.php');
?>