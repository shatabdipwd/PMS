<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Officers in Deputation</title>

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
<div class="main_block_title">Officers in Deputation</div>

<div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="deputation.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="deputation.php?ce=1">Civil</a></div>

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
    <th width="60">Grad No.</th>
    <th width="220">Full Name</th>
    <th width="180">Designation</th>
    <th>Office Name</th>
    <!--<th>Joining</th> -->
    </tr>
    </thead>
    <tbody>
    <?php		
	//$resultVacantSince	= mysql_query("CALL spLstDepu($ce)", $connHR);
		$sqlVacantSince = 	"SELECT 
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrpersonnel.OrderID,
							hrtdesignation.DesignationName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							hrofficial.JobStatusRemarks,
							db_hr.hrofficial.JobStatusID,
							db_hr.hrjobstatus.JobStatus
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
							LEFT JOIN db_hr.hrjobstatus ON db_hr.hrjobstatus.ID = db_hr.hrofficial.JobStatusID
						WHERE hrofficial.JobStatusID=6
						AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6)
						AND ce='".$ce."'
						AND hrpersonnel.OrderID!=0 
						ORDER BY hrpersonnel.OrderID ASC";
						$resultVacantSince	= mysql_query($sqlVacantSince, $connHR);
	
	$i=0;
	while ($rsVacantSince = mysql_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php if($rsVacantSince['OrderID']<=476) echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
        <!--<td><?php echo date('d-m-y',strtotime($rsVacantSince['FromDate'])); ?></td> -->
	</tr>
<?php 	} 
		echo "<tr><td colspan='5' align='center'><b>Total ".$i." officers listed</b></td></tr>";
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
