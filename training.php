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

<div class="main_block_title">Training Information</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Training Title:</td>
    <td><input type="text" name="txtOrganization"/></td>
</tr>


<tr>
    <td>Institute:</td>
    <td><input type="text" name="txtOrganization"/></td>
</tr>


<tr>
    <td>Country:</td>
    <td><select name="cboCountry">
				<?php
					$sqlCountry		= "SELECT * FROM hrtcountry";
					$resultCountry	= mysql_query($sqlCountry, $connHR);

					while ($rsCountry = mysql_fetch_array($resultCountry)) { ?>
					<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsTrainingUpd['CountryID'] == $rsCountry['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
				<?php } ?>
				</select></td>
</tr>

<tr>
    <td>PPR:</td>
    <td><select name="cboTrainingTopic">
				<?php
					$sqlTrainingTopic	= "SELECT * FROM hrttrainingtopic";
					$resultTrainingTopic	= mysql_query($sqlTrainingTopic, $connHR);

					while ($rsTrainingTopic = mysql_fetch_array($resultTrainingTopic)) { ?>
					<option value="<?php echo $rsTrainingTopic['TrainingTopicID']; ?>" <?php if($rsTrainingTopic['TrainingTopicID'] == $rsTrainingUpd['TopicID']) echo "selected" ?> ><?php echo $rsTrainingTopic['TrainingTopicName']; ?></option>
				<?php }; ?>
				</select></td>
</tr>  
        
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

 <tr>
    <td>Grade:</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
<tr>
    <td>From:</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
    
    <tr>
    <td>To:</td>
    <td><input type="text" name="txtDesignation"/></td>
    </tr>
    
    <tr>
    <td>Sponsor:</td>
    <td><select name="cboSponsor">
				<?php
					$sqlTrainingSponsor	= "SELECT * FROM hrttrainingsponsor";
					$resultTrainingSponsor	= mysql_query($sqlTrainingSponsor, $connHR);

					while ($rsTrainingSponsor = mysql_fetch_array($resultTrainingSponsor)) { ?>
					<option value="<?php echo $rsTrainingSponsor['SponsorID']; ?>" <?php if($rsTrainingSponsor['SponsorID'] == $rsTrainingUpd['SponsorID']) echo "selected" ?> ><?php echo $rsTrainingSponsor['SponsorName']; ?></option>
				<?php }; ?>
				</select></td>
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
    <th>Training Title</th>
    <th>Institute</th>
    <th>Country</th>
    <th>Topic</th>
    <th>Grade</th>
    <th>Start Date</th>
    <th>End Date</th>
    <th>Sponsor</th>
   
    </tr>
    </thead>
    
    <tbody>
	<?php
			$sqlForeign	= "SELECT
				hrtraining.TrainingID,
				hrtraining.TrainingTitle,
				hrtraining.InstitutionName,
				hrtcountry.CountryName,
				hrttrainingtopic.TrainingTopicName,
				hrtraining.Grade,
				hrtraining.FromDate,
				hrtraining.ToDate,
				hrttrainingsponsor.SponsorName
			FROM
				hrtraining
				Inner Join hrttrainingsponsor ON hrtraining.SponsorID = hrttrainingsponsor.SponsorID
				Inner Join hrttrainingtopic ON hrttrainingtopic.TrainingTopicID = hrtraining.TopicID
				Inner Join hrtcountry ON hrtcountry.CountryID = hrtraining.CountryID
			WHERE
				EmpID='".$_SESSION['sessEmpID']."'
			ORDER BY
				hrtraining.FromDate DESC";
		$resultForeign	= mysql_query($sqlForeign, $connHR);
		$count=0;
		while ($rsForeign = mysql_fetch_array($resultForeign)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsForeign['TrainingTitle']; ?></td>
    <td><?php echo $rsForeign['InstitutionName']; ?></td>
    <td><?php echo $rsForeign['CountryName']; ?></td>
    <td><?php echo $rsForeign['TrainingTopicName']; ?></td>
    <td><?php echo $rsForeign['Grade']; ?></td>
    <td><?php echo $rsForeign['FromDate']; ?></td>
    <td><?php echo $rsForeign['ToDate']; ?></td>
    <td><?php echo $rsForeign['SponsorName']; ?></td>
    <!--<td><a href="trainingUpdate.php?updateid=<?php echo $rsForeign['TrainingID']; ?>" title="Edit this Record">Edit</a></td> -->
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
