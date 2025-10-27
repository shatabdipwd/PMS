<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>
	<?php include("third_party.php"); ?>
</head>


<body onLoad="setfocus();" style="border:1px solid #ccc;">
<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:968px; border:1px solid #ccc;">

<tr><td colspan="2"><?php include_once("common/header1.php"); ?></td></tr>

<tr>
<td valign="top" style="width:220px;"><?php include_once("common/inner_left.php"); ?></td>

<td valign="top" style="width:740px">
<!-- main content body start -->

<div class="maincontent" >

<div class="main_block_title">Children Information</div>

<!--
<table class="form_table">
<tr>
    <td>Children Name:</td>
    <td><input type="text" name="txtSpouseName" /></td>
</tr>


<tr>
    <td>Date of Birth:</td>
    <td><input type="text" name="txtProfession"/></td>
</tr>

<tr>
    <td>Gender:</td>
    <td><input type="text" name="txtOrganization"/></td>
    
</tr>
    <tr>
    <td colspan="2" align="right">
    <input type="reset" name="btnReset" value="Cancel" style="width:100px" />
    <input type="submit" name="btnInsert" value="Add Now" style="width:100px" />
    </td>
</tr>
    
</table> -->

<div class="mainblock">
<table class="custom_table" style="width:100%;">
<thead>
    <tr>
    <th>Sl.</th>
    <th>Children Name</th>
    <th>Date of Birth</th>
    <th>Gender</th>
    <!-- <th>Action</th> -->
    </tr>
    </thead>
    
    <tbody>
	<?php
		$sqlChild = "SELECT
			hrchildren.ChildID,
			hrchildren.ChildName, hrchildren.DOB,
			hrchildren.SexID, hrtsex.SexName AS SexName
		FROM
			hrtsex
			Inner Join hrchildren ON hrchildren.SexID = hrtsex.SexID
		WHERE
			hrchildren.EmpID='".$_SESSION['sessEmpID']."'
		ORDER BY
			hrchildren.ChildID DESC";

		$resultChild	= mysql_query($sqlChild, $connHR);
		$count=0;
		while ($rsChild = mysql_fetch_array($resultChild)) {
			$count=$count+1;
			?>
    <tr>
    <td><?php echo $count;?></td>
    <td><?php echo $rsChild['ChildName'];?></td>
    <td><?php echo $rsChild['DOB'];?></td>
    <td><?php echo $rsChild['SexName'];?></td>
    <!-- <td>Edit</td> -->
    </tr>
    <?php } ?>
    
    </tbody>
 </table>
 </div>


</div>

<!-- Manin content body end -->
</td>
</tr>
    


<tr bgcolor="#4B8F3C"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>

</table>
</body>
</html>
