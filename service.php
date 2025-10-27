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

<div class="main_block_title">Service Information</div>
<!--

<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">
<table class="form_table">
<tr>
    <td>Examination Name:</td>
    <td><select name="cboExamination">
				<?php
					$sqlExam		= "SELECT * FROM hrtexam";
					$resultExam		= mysql_query($sqlExam, $connHR);

					while ($rsExam = mysql_fetch_array($resultExam)) { ?>
					<option value="<?php echo $rsExam['ExamID']; ?>" <?php if($rsServiceExam['ExamID'] == $rsExam['ExamID']) echo "selected" ?> ><?php echo $rsExam['ExamTitle']; ?></option>
				<?php } ?>
				</select></td>
</tr>


<tr>
    <td>Gazet Memo No.:</td>
    <td><input type="text" name="txtGazetMemoNo" value="<?php echo $rsServiceExam['GazetMemoNo']; ?>" /></td>
</tr>


<tr>
    <td>Gazet Date:</td>
    <td><input type="text" name="txtGazetDate" id="txtGazetDate" style="width:200px" value="<?php echo $strGazetDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtGazetDate'); return false;"><img src="images/calendar.png" border="0"></a></td>
</tr>

 <tr>
    <td>Exemp. Memo No.:</td>
    <td><input type="text" name="txtExempMemoNo" value="<?php echo $rsServiceExam['ExempMemoNo']; ?>" /></td>
    </tr>
  
        
</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">


<tr>
    <td>Exemp. Date:</td>
    <td><input type="text" name="txtExempDate" id="txtExempDate" style="width:200px" value="<?php echo $strExempDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtExempDate'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    <tr>
    <td>Remark</td>
    <td><textarea name="txtRemark"><?php echo $rsServiceExam['Remark']; ?></textarea></td>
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
    <th>Examination Name</th>
    <th>Gazet Memo No</th>
    <th>Gazet Date</th>
    <th>Exemp. Memo No</th>
    <th>Exemp. Date</th>
    <th>Remark</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
			$sqlExamUpd	= "SELECT
			hrserviceexam.ServiceExamID,
			hrtexam.ExamTitle,
			hrserviceexam.GazetMemoNo,
			hrserviceexam.GazetDate,
			hrserviceexam.ExempMemoNo,
			hrserviceexam.ExempDate,
			hrserviceexam.Remark
		FROM
			hrserviceexam
			Inner Join hrtexam ON hrtexam.ExamID = hrserviceexam.ExamID
		WHERE
			hrserviceexam.EmpID=".$_SESSION['sessEmpID'];
		$resultExamUpd	= mysql_query($sqlExamUpd, $connHR);
		$count=0;
		while ($rsExamUpd = mysql_fetch_array($resultExamUpd)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
    <td><?php echo $rsExamUpd['ExamTitle']; ?></td>
    <td><?php echo $rsExamUpd['GazetMemoNo']; ?></td>
    <td><?php echo $rsExamUpd['GazetDate']; ?></td>
    <td><?php echo $rsExamUpd['ExempMemoNo']; ?></td>
    <td><?php echo $rsExamUpd['ExempDate']; ?></td>
    <td><?php echo $rsExamUpd['Remark']; ?></td>
    <!--<td align="center"><a href="serviceExamUpdate.php?updateid=<?php echo $rsExamUpd['ServiceExamID']; ?>" title="Edit this Record">Edit</a></td>-->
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
