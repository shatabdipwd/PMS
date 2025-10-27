<?php include_once("common/connection.php");

$query="SELECT *
FROM `hrpersonnel`
WHERE substr( GradationNo, -8, 5 ) = 'c1-28'
ORDER BY `hrpersonnel`.`GradationNo` ASC
LIMIT 0 , 30";
$result=mysql_query($query) or die(mysql_error());
while($row=mysql_fetch_array($result))
{
	$query2="update hrofficial set hrofficial.ClassID=2 where hrofficial.EmpID='".$row['EmpID']."'";
	$result2=mysql_query($query2) or die(mysql_error());
}
?>   
    
