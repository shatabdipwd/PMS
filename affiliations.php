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

<div class="main_block_title">Affiliations</div>

<!--

<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Affiliation:</td>
    <td><select name="cboAffiliation">
				<?php
					$sqlAffiliation	= "SELECT * FROM hrtaffiliation ORDER BY AffiliationName";
					$resultAffiliation	= mysql_query($sqlAffiliation, $connHR);

					while ($rsAffiliation = mysql_fetch_array($resultAffiliation)) { ?>
					<option value="<?php echo $rsAffiliation['AffiliationID']; ?>" <?php if($rsAffiliation['AffiliationID'] == $rsQualificationUpd['AffiliationID']) echo "selected" ?> ><?php echo $rsAffiliation['AffiliationName']; ?></option>
				<?php }; ?>
				</select></td>
</tr>


<tr>
    <td>Institution:</td>
    <td><input type="text" name="txtInstitution"  value="<?php echo $rsQualificationUpd['Institute']; ?>" /></td>
</tr>


<tr>
    <td>Date:</td>
    <td><?php
					if($rsQualificationUpd['QualificationDate'] == ""){
						$strQualificationDate = "";
					} else {
						$strQualificationDate = $rsQualificationUpd['QualificationDate'];

						$strYear	= substr($strQualificationDate, 0,4);
						$strMonth	= substr($strQualificationDate, 5, 2);
						$strDate	= substr($strQualificationDate, 8, 2);
						$strQualificationDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtQualificationDate" id="txtQualificationDate" border="1" value="<?php echo $strQualificationDate; ?>" style="width:200px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtQualificationDate'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
       
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

    <tr>
    <td>Remark</td>
    <td><textarea name="txtRemarks"><?php echo $rsQualificationUpd['Remarks']; ?></textarea></td>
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
    <th>Affiliation</th>
    <th>Institution/ Organization</th>
    <th>Date</th>
    <th>Remark</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
$sqlQualification		= "SELECT *, hrtaffiliation.AffiliationName FROM hrqualification INNER JOIN hrtaffiliation ON hrqualification.AffiliationID=hrtaffiliation.AffiliationID WHERE EmpID='".$_SESSION['sessEmpID']."' ORDER BY hrtaffiliation.AffiliationName ASC";
		$resultQualification	= mysql_query($sqlQualification, $connHR);
		$count=0;
		while ($rsQualification = mysql_fetch_array($resultQualification)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsQualification['AffiliationName']; ?></td>
    <td><?php echo $rsQualification['Institute']; ?></td>
    <td><?php echo $rsQualification['QualificationDate']; ?></td>
    <td><?php echo $rsQualification['Remarks']; ?></td>
    <!--<td align="center"><a href="qualificationUpdate.php?updateid=<?php echo $rsQualification['QualificationID']; ?>" title="Edit this Record">Edit</a></td>-->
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
