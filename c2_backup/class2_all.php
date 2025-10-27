<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Class 2 Officers List </title>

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


<td valign="top" style="width:960px">

<div class="mainblock">
<div class="main_block_title">PWD Class 2 Officers List</div>

<table class="custom_table">
<thead>
    <tr>
    <th width="60">Grad No.</th>
    <th width="200">Full Name</th>
    <th width="160">Designation</th>
    <th>Posting</th>
    <th>Date of Birth</th>
    <th>National ID</th>
    <th width="20">Order</th>
    <th></th>
    </tr>
    </thead>
    <tbody>
    <?php		
	$sqlVacantSince = 	"SELECT 
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrpersonnel.DOB,
							hrpersonnel.NationalID,
							hrpersonnel.OrderID,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
						WHERE hrofficial.JobStatusID=1 AND hrofficial.ClassID=3
						ORDER BY (GradationNo+0);"; 

	//$resultVacantSince	= mysql_query("CALL spLstClass1()", $connHR);
	$resultVacantSince	= mysql_query($sqlVacantSince, $connHR) or die(mysql_error());
	$i=0;
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
        <td><?php echo date('m-d-Y',strtotime($rsVacantSince['DOB'])); ?></td>
        <td><?php echo $rsVacantSince['NationalID']; ?></td>
        <td><?php echo $rsVacantSince['OrderID']; ?></td>
        <td><a href="class2_all_update.php?id=<?php echo $rsVacantSince['EmpID']; ?>">Update</a></td>

	</tr>
<?php 	} 
		echo "<tr><td colspan='8' align='center'><b>Total ".$i." officers listed</b></td></tr>";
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
