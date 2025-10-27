<?php include_once("common/connection.php");

	$q	= $_GET["q"];
	$sql= "SELECT OfficeID, ZoneID, CircleID, DivisionID FROM hrtoffice WHERE OfficeID = ".$q;
	$result = mysql_query($sql, $connHR);
	$row = mysql_fetch_array($result);
	//parent offie type
	$POType = "";
	//sub office type
	$SOType = "";
	//store which type to display
	$DispType = "";

	if($row['ZoneID']==0 and $row['CircleID']==0 and $row['DivisionID']==0) {
		//selection is a zone, list circles
		$sql= "SELECT * FROM hrtoffice WHERE ZoneID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Zone";
		$SOType = "Circle";
	}
	elseif($row['ZoneID']<>0) {
		//selection is a circle, list divisions
		$sql= "SELECT * FROM hrtoffice WHERE CircleID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Circle";
		$SOType = "Division";
	}
	elseif($row['CircleID'] <> 0) {
		//selection is a division, list sub-divisions
		$sql= "SELECT * FROM hrtoffice WHERE DivisionID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Division";
		$SOType = "Sub-Division";
	}
	elseif($row['DivisionID'] <> 0) {
		//selection is a sub-division, show itself for editing
		$sql= "SELECT * FROM hrtoffice WHERE OfficeID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
	}

	//listing sub offices
	$listresult = mysql_query($sql, $connHR);


	echo 	"<table border='1' style='border-collapse:collapse' bordercolor='#CC0000'><tr class='MenuCap'>
				<td align='left' style='width:260px'>Office Name</td>
				<td align='left' style='width:80px'>Type</td>
				<td style='width:50px' align='center'>Action</td>
			</tr>";

	while($listrow = mysql_fetch_array($listresult)) {
		if($listrow['OfficeID'] == $row['OfficeID']) 
			$DispType = $POType;
		else
			$DispType = $SOType;
		echo	"<tr style='color:#CC0000'>
					<td align='left'>".$listrow['OfficeName']."</td>
					<td align='left'>".$DispType."</a></td>
					<td align='center'><a href='javascript:showEditScreen(".$listrow['OfficeID'].");' class='MenuLink'>Edit</a></td>
				</tr>";
	}
	echo "<tr><td colspan='2'></td><td align='center'><a href='javascript:showAddScreen(".$q.");' class='MenuLink'>Add</a></td>
		 </tr></table>";
?>
