 <!-- jquery calendar file -->
<link href="calendar/calendar.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="calendar/calendar_date_picker.js"></script>
<script type="text/javascript">
	var cdp1 = new CalendarDatePicker();
	var props = {
		debug :			true,
		/*maxDate: new Date,
		excludeDays :		[6,0,1],
		excludeDates :		['20081225','20081226','20091225','20091226'], */
		minimumFutureDate :	5,
		formatDate :		'%d-%m-%y'
	};
</script>    
<!-- end jquery calendar file-->
<table id="calendarTable">
	<tbody id="calendarTableHead">
		<tr>
			<td colspan="4" align="left">
				<select id="selectMonth">
					<option value="0">January</option>
					<option value="1">February</option>
					<option value="2">March</option>
					<option value="3">April</option>
					<option value="4">May</option>
					<option value="5">June</option>
					<option value="6">July</option>
					<option value="7">August</option>
					<option value="8">September</option>
					<option value="9">October</option>
					<option value="10">November</option>
					<option value="11">December</option>
				</select>
			</td>
			<td colspan="2" align="center"><select id="selectYear"></select></td>
			<td align="right"><a href="#" id="closeCalendarLink">X</a></td>
		</tr>
	</tbody>
	<tbody id="calendarTableDays">
		<tr id="calenderDaysIndex">
			<td>Mo</td><td>Tu</td><td>We</td><td>Thu</td><td>Fr</td><td>Sa</td><td>Su</td>
		</tr>
	</tbody>
	<tbody id="calendar"></tbody>
</table>
