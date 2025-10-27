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

<div class="main_block_title">Language Skill</div>

<!--
<table class="form_table">
<tr>
    <td>Select Language:</td>
    <td><select name="cboLanguage">
				<?php
					$sqlLanguageList	= "SELECT * FROM hrtlanguage";
					$resultLanguageList	= mysql_query($sqlLanguageList, $connHR);

					while ($rsLanguageList = mysql_fetch_array($resultLanguageList)) { ?>
					<option value="<?php echo $rsLanguageList['LanguageID']; ?>" <?php if($rsLanguageUpd['LanguageID'] == $rsLanguageList['LanguageID']) echo "selected" ?> ><?php echo $rsLanguageList['LanguageName']; ?></option>
				<?php } ?>
				</select></td>
</tr>


<tr>
    <td>Expert:</td>
    <td><input type="checkbox" name="chkRead" <?php if($rsLanguageUpd['LRead'] == 1) echo "checked" ?> /> Read &nbsp;&nbsp;&nbsp; 
    	<input type="checkbox" name="chkWrite" <?php if($rsLanguageUpd['LWrite'] == 1) echo "checked" ?> />Write &nbsp;&nbsp;&nbsp;
        <input type="checkbox" name="chkSpeak" <?php if($rsLanguageUpd['LSpeak'] == 1) echo "checked" ?> />Speak</td>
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
    <th>Language Name</th>
    <th>Read</th>
    <th>Write</th>
    <th>Speak</th>
    <!--<th>Action</th> -->
    </tr>
    </thead>
    
    <tbody>
	<?php
		$sqlLanguage = "SELECT
				hrlanguage.EmpLanguageID AS EmpLanguageID,
				hrtlanguage.LanguageName,
				hrlanguage.LRead,
				hrlanguage.LWrite,
				hrlanguage.LSpeak
			FROM
				hrtlanguage
				Inner Join hrlanguage ON hrlanguage.LanguageID = hrtlanguage.LanguageID
			WHERE
				EmpID='".$_SESSION['sessEmpID']."'
			ORDER BY
				EmpLanguageID ASC";
		$resultLanguage	= mysql_query($sqlLanguage, $connHR);
		$count=0;
		while ($rsLanguage = mysql_fetch_array($resultLanguage)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count;?></td>
    <td><?php echo $rsLanguage['LanguageName']; ?></td>
    <td><?php if($rsLanguage['LRead'] == 1) {echo "Yes";} else {echo "No";} ?></td>
    <td><?php if($rsLanguage['LWrite'] == 1) {echo "Yes";} else {echo "No";} ?></td>
    <td><?php if($rsLanguage['LSpeak'] == 1) {echo "Yes";} else {echo "No";} ?></td>
    <!--<td>Edit</td>-->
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
