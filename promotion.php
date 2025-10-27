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

<div class="main_block_title">Promotion Particulars</div>

<!--
<div class="maincontent_left" style="float:left; width:50%; margin-left:10px;">

<?php
//$sqlPromotionUpd	= "SELECT * FROM hrpromotion WHERE PromotionID=".$_SESSION['sessEmpID'];
	//$resultPromotionUpd	= mysql_query($sqlPromotionUpd, $connHR);
	//$rsPromotionUpd = mysql_fetch_array($resultPromotionUpd);
?>
<table class="form_table">
<tr>
<td>Designation:</td>
<td><select name="cboDesignation" style="width:200px">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation";
					$resultDesignation	= mysql_query($sqlDesignation, $connHR);

					while ($rsDesignation = mysql_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($rsPromotionUpd['DesignationID'] == $rsDesignation['DesignationID']) echo "selected" ?> ><?php echo $rsDesignation['DesignationName']; ?></option>
				<?php } ?>
				</select></td>
</tr>

<tr>
    <td>Nature of Promotion:</td>
    <td><select name="cboNatureOfPromotion" style="width:200px">
					<option value="1" <?php if($rsPromotionUpd['NatureOfPromotionID'] == 1) echo "selected" ?> >Current Charge</option>
					<option value="2" <?php if($rsPromotionUpd['NatureOfPromotionID'] == 2) echo "selected" ?> >Regular</option>
				</select></td>
</tr>

<tr>
    <td>Memo No.:</td>
    <td><input type="text" name="txtMemoNo" value="<?php echo $rsPromotionUpd['MemoNo']; ?>" /></td>
</tr>

</table>
</div>

<div class="maincontent_right" style="float:right; width:48%;">
<table class="form_table">

    <tr>
    <td>Memo Date:</td>
    <td><?php
					$strMemoDate = $rsPromotionUpd['MemoDate'];

					$strYear	= substr($strMemoDate, 0,4);
					$strMonth	= substr($strMemoDate, 5, 2);
					$strDate	= substr($strMemoDate, 8, 2);
					if($strMemoDate == "") {
						$strMemoDate = "";
					} else {
						$strMemoDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateMemo" id="txtDateMemo" border="1" style="width:200px" value="<?php echo $strMemoDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateMemo'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    <tr>
    <td>Date of Joining:</td>
    <td><?php
					$strJoinDate = $rsPromotionUpd['JoinDate'];

					$strYear	= substr($strJoinDate, 0,4);
					$strMonth	= substr($strJoinDate, 5, 2);
					$strDate	= substr($strJoinDate, 8, 2);
					if($strJoinDate == "") {
						$strJoinDate = "";
					} else {
						$strJoinDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateOfJoining" id="txtDateOfJoining" border="1" style="width:200px" value="<?php echo $strJoinDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateOfJoining'); return false;"><img src="images/calendar.png" border="0"></a></td>
    </tr>
    
    
     <tr>
    <td>Pay Scale:</td>
    <td><select name="cboPayScale">
				<?php
					$sqlPayScale		= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
					$resultPayScale		= mysql_query($sqlPayScale, $connHR);

					while ($rsPayScale = mysql_fetch_array($resultPayScale)) { ?>
					<option value="<?php echo $rsPayScale['PayScaleID']; ?>" <?php if($rsPromotionUpd['PayScaleID'] == $rsPayScale['PayScaleID']) echo "selected" ?> ><?php echo $rsPayScale['PayScaleName']; ?></option>
				<?php } ?>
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
    <th>Designation</th>
    <th>Nature of Promotion</th>
    <th>Memo No.</th>
    <th>Memo Date</th>
    <th>Date of Joining</th>
    <th>Pay Scale</th>
    </tr>
    </thead>
    
    <tbody>
	<?php
		$sqlPromotion	= "SELECT
			PromotionID,
			hrtdesignation.DesignationName,
			hrpromotion.NatureOfPromotionID,
			hrpromotion.MemoNo,
			hrpromotion.MemoDate,
			hrpromotion.JoinDate,
			hrtpayscale.PayScaleName
		FROM
			hrpromotion
			Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrpromotion.DesignationID
			Inner Join hrtpayscale ON hrtpayscale.PayScaleID = hrpromotion.PayScaleID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			PromotionID ASC";
		$resultPromotion	= mysql_query($sqlPromotion, $connHR);
		$count = 0;
		while ($rsPromotion = mysql_fetch_array($resultPromotion)) {
		$count=$count+1;
			?>
    <tr>
    <td><?php echo $count; ?></td>
<td><?php echo $rsPromotion['DesignationName']; ?></td>
			<td style="width:139px">
				<?php
					if($rsPromotion['NatureOfPromotionID'] == 1) {
						echo "Current Charge";
					} else {
						echo "Regular";
					}
				?>
			</td>
			<td><?php echo $rsPromotion['MemoNo']; ?></td>
			<td><?php echo $rsPromotion['MemoDate']; ?></td>
			<td><?php echo $rsPromotion['JoinDate']; ?></td>
			<td><?php echo $rsPromotion['PayScaleName']; ?></td>
			<!--<td align="center"><a href="promotionUpdate.php?updateid=<?php echo $rsPromotion['PromotionID']; ?>" title="Edit this Record">Edit</a></td> -->   </tr>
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
