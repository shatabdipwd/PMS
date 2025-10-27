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

<div class="main_block_title">Honours/Awards</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Award Title:</td>
    <td><input type="text" name="txtHonour" value="<?php echo $rsHonoursUpd['HonoursTitle']; ?>" /></td>
</tr>


<tr>
    <td>Awarded By:</td>
    <td><input type="text" name="txtInstitution" value="<?php echo $rsHonoursUpd['Institute']; ?>" /></td>
</tr>

</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

<tr>
    <td>Date:</td>
    <td><?php
					$strHonoursDate = $rsHonoursUpd['HonoursDate'];

					$strYear	= substr($strHonoursDate, 0, 4);
					$strMonth	= substr($strHonoursDate, 5, 2);
					$strDate	= substr($strHonoursDate, 8, 2);
					if($strHonoursDate == "") {
						$strHonoursDate = "";
					} else {
						$strHonoursDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtHonoursDate" id="txtHonoursDate" border="1" style="width:200px" value="<?php echo $strHonoursDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtHonoursDate'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    
    <tr>
    <td>Ground</td>
    <td><input type="text" name="txtGround" value="<?php echo $rsHonoursUpd['Ground']; ?>" /></td>
    </tr>
    
   <tr>
    <td colspan="2" align="right">
    <input type="reset" name="btnReset" value="Cancel" style="width:100px" />
    <input type="submit" name="btnInsert" value="Add Now" style="width:100px" />
    </td>
</tr> 
</table>
</div>

-->

<div class="mainblock" style="float:left; width:100%;">
<table class="custom_table" style="width:100%;">
<thead>
    <tr>
    <th>Sl.</th>
    <th>Title of Honour/Award</th>
    <th>Awarded By</th>
    <th>Date</th>
    <th>Ground</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
$sqlHonours		= "SELECT * FROM hrhonours WHERE EmpID='".$_SESSION['sessEmpID']."' ORDER BY HonoursID ASC";
		$resultHonours	= mysql_query($sqlHonours, $connHR);
		$count=0;
		while ($rsHonours = mysql_fetch_array($resultHonours)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsHonours['HonoursTitle']; ?></td>
    <td><?php echo $rsHonours['Institute']; ?></td>
    <td><?php echo $rsHonours['HonoursDate']; ?></td>
    <td><?php echo $rsHonours['Ground']; ?></td>
    <!--<td align="center"><a href="honoursUpdate.php?updateid=<?php echo $rsHonours['HonoursID']; ?>" title="Edit this Record">Edit</a></td>-->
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
