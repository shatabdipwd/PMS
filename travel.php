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

<div class="main_block_title">Foreign Travel Information</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Country Name:</td>
    <td><select name="cboCountry">
				<?php
					$sqlCountry		= "SELECT * FROM hrtcountry";
					$resultCountry	= mysql_query($sqlCountry, $connHR);
	
					while ($rsCountry = mysql_fetch_array($resultCountry)) { ?>
					<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsForeignUpd['CountryID'] == $rsCountry['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
				<?php } ?>
				</select></td>
</tr>


<tr>
    <td>Purpose:</td>
    <td><input type="text" name="txtOrganization"/></td>
</tr>


<tr>
    <td>From:</td>
    <td><input type="text" name="txtOrganization"/></td>
    
</tr>

    
        
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

 <tr>
    <td>To:</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
<tr>
<td>Remark:</td>
    <td>
    <textarea name="Remark"></textarea>
    </td>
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
    <th>Country Name</th>
    <th>Purpose</th>
    <th>Start Date</th>
    <th>End Date</th>
    <th>Remarks</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
			$sqlForeign	= "SELECT
			ForeignTravellID,
			hrtcountry.CountryName,
			hrforeigntravell.Purpose,
			hrforeigntravell.FromDate,
			hrforeigntravell.ToDate,
			hrforeigntravell.Remarks
		FROM
			hrtcountry
			Inner Join hrforeigntravell ON hrforeigntravell.CountryID = hrtcountry.CountryID
		WHERE
			EmpID='".$_SESSION['sessEmpID']."'
		ORDER BY
			ForeignTravellID ASC";

		$resultForeign	= mysql_query($sqlForeign, $connHR);
		$count=0;
		while ($rsForeign = mysql_fetch_array($resultForeign)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsForeign['CountryName']; ?></td>
    <td><?php echo $rsForeign['Purpose']; ?></td>
    <td><?php echo $rsForeign['FromDate']; ?></td>
    <td><?php echo $rsForeign['ToDate']; ?></td>
    <td><?php echo $rsForeign['Remarks']; ?></td>
    <!--<td align="center" style="width:80px"><a href="foreignTravelUpdate.php?updateid=<?php echo $rsForeign['ForeignTravellID']; ?>" title="Edit this Record">Edit</a></td>-->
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
