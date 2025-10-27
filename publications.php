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

<div class="main_block_title" style="margin-bottom:15px; clear:both;">Publications</div>
<!--

<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Publication Type:</td>
<td>
<select name="cboPublicationType">
<?php
$sqlPublicationType		= "SELECT * FROM hrtpublicationtype";
$resultPublicationType	= mysql_query($sqlPublicationType, $connHR);

while ($rsPublicationType = mysql_fetch_array($resultPublicationType)) { ?>
<option value="<?php echo $rsPublicationType['PublicationTypeID']; ?>" <?php if($rsPublicationUpd['PublicationType'] == $rsPublicationType['PublicationTypeID']) echo "selected" ?> ><?php echo $rsPublicationType['PublicationTypeName']; ?></option>
<?php } ?>
</select>
</td>
</tr>


<tr>
    <td>Publication Title:</td>
    <td><input type="text" name="txtTitle" value="<?php echo $rsPublicationUpd['PublicationTitle']; ?>" /></td>
</tr>

</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

<tr>
    <td>Published Date:</td>
    <td>
	<?php
    $strPublicationDate = $rsPublicationUpd['PublicationDate'];
    
    $strYear	= substr($strPublicationDate, 0,4);
    $strMonth	= substr($strPublicationDate, 5, 2);
    $strDate	= substr($strPublicationDate, 8, 2);
    if($strPublicationDate == ""){
    $strPublicationDate = "";
    }else{
    $strPublicationDate = $strDate."-".$strMonth."-".$strYear;
    }
    ?>
				<input type="text" name="txtPublicationDate" id="txtPublicationDate" border="1" value="<?php echo $strPublicationDate; ?>" style="width:200px" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtPublicationDate'); return false;"><img src="images/calendar.png" border="0"></a>
                
                </td>
    </tr>
    
    
    <tr>
    <td>Document</td>
    <td><input type="file" name="txtGround" value="<?php echo $rsHonoursUpd['Ground']; ?>" /></td>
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
    <th>Publication Title</th>
    <th>Publication Type</th>
    <th>Published Date</th>
    <th>Document</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
		$sqlPublication	= "SELECT
			PublicationID,
			hrtpublicationtype.PublicationTypeName,
			hrpublication.PublicationTitle,
			hrpublication.Description,
			hrpublication.pdf,
			hrpublication.PublicationDate
		FROM
			hrtpublicationtype
			Inner Join hrpublication ON hrtpublicationtype.PublicationTypeID = hrpublication.PublicationType
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			PublicationID ASC";
		//$sqlPublication		= "SELECT * FROM hrpublication WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY PublicationID ASC";
		$resultPublication	= mysql_query($sqlPublication, $connHR);
		$count = 0;
		while ($rsPublication = mysql_fetch_array($resultPublication)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsPublication['PublicationTitle']; ?></td>
   <td><?php echo $rsPublication['PublicationTypeName']; ?></td>
   <td><?php echo $rsPublication['PublicationDate']; ?></td>
<td><?php if($rsPublication['pdf']) { ?> <a href="document/publication/<?php echo $rsPublication['pdf']; ?>" target="_blank"> Download </a><?php } ?></td>
			
			<!--<td align="center"><a href="publicationsUpdate.php?updateid=<?php echo $rsPublication['PublicationID']; ?>" title="Edit this Record">Edit</a></td>-->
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
