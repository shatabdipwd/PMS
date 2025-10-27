<?php
	include_once("common/connection.php");

	$q	= $_GET["q"];
	$sql= "SELECT PostID, PostName FROM hrtpost WHERE OfficeID = '".$q."' ORDER BY PostName";
	$result = mysql_query($sql, $connHR);

	echo "<select name='cboPost' style='width:220px'>";

	while($row = mysql_fetch_array($result)) {
		echo "<option value=" . $row['PostID'] . ">" . $row['PostName'] . "</option>";
	}
	echo "</select>";
?>
