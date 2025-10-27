<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Officers in Reserve</title>

	<?php include("third_party.php"); ?>
	<script language="javascript">
	function setfocus() {
		document.frmLogin.txtUserName.focus();
	}

	function checkEmpty() {
		if(document.frmLogin.txtUserName.value == '')
		{
			alert('Type an User Name...');
			document.frmLogin.txtUserName.focus();
			return false;
		}
		if(document.frmLogin.txtPassword.value == '')
		{
			alert('Type Password...');
			document.frmLogin.txtPassword.focus();
			return false;
		}
	}
	</script>
</head>


<body onLoad="setfocus();" style="border:1px solid #ccc;">
<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:968px; border:1px solid #ccc;">

<tr><td colspan="2"><?php include_once("common/header1.php"); ?></td></tr>

<tr>
<td valign="top" style="width:220px;"><?php include_once("common/home_left.php"); ?></td>

<td valign="top" style="width:740px">

<div class="mainblock">
<div class="main_block_title">Officers in Reserve</div>


<div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="reserve.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="reserve.php?ce=1">Civil</a></div>

<?php
	if(isset($_GET['ce']))
	{
	$ce=$_GET['ce'];	
	}
	else
	{
		$ce=1;
	}
	?>

<table class="custom_table">
<thead>
    <tr>
    <th>SL</th>
    <th>Gradation</th>
    <th>Full Name</th>
    <th>Designation</th>
    <th>Office Name</th>

    </tr>
    </thead>
    <tbody>
    <?php
		$sqlVacantSince = "Select hrpersonnel.EmpID,
hrpersonnel.GradationNo,
hrpersonnel.FullName,
hrpersonnel.OrderID,
hrtoffice.OfficeName,
hrtdesignation.DesignationName,
hrposting.FromDate
FROM hrpersonnel
Inner Join hrofficial on hrofficial.EmpID=hrpersonnel.EmpID
Inner Join hrtdesignation on hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
Inner Join hrtpost ON hrpersonnel.EmpID = hrtpost.EmpID
LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
Inner Join hrposting ON hrposting.EmpID = hrpersonnel.EmpID							
WHERE 
hrposting.ToDate = '0000-00-00' AND hrofficial.JobStatusID=8 AND hrpersonnel.ce= '".$ce."'
order by hrpersonnel.OrderID ASC";
						//OfficeID of Reserve = 172

	$resultVacantSince	= mysql_query($sqlVacantSince) or die(mysql_error());
			
	//$resultVacantSince	= mysql_query("CALL spLstReserve($ce)", $connHR);
	$i=0;
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
    <td><?php echo $i; ?>
		<td><?php if($rsVacantSince['OrderID']<=476) echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<!--<td><?php if($rsVacantSince['FromDate']!='0000-00-00') echo date('d-m-Y',strtotime($rsVacantSince['FromDate'])); ?></td>-->
        <td><?php echo $rsVacantSince['OfficeName']; ?></td>
	</tr>
<?php 	} 
		echo "<tr><td colspan='5' align='center'><b>Total ".$i." officers in Reserve</b></td></tr>";
?>
</tbody>

    </table>
    
    
</div>

</td>
</tr>
    

<tr bgcolor="#4B8F3C"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>

</table>
</body>
</html>
