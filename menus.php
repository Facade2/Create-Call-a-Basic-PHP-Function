<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
<?php  // Script 10.1 - menus.php 
/* This script defines and calls a function. */
ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!


//this function makes thee three pulldown menus for teh months day and years
function make_date_menus() {
	//arrays to store the months 
	$months = [1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

	//makes the month pupll down menu: 
	print '<select name ="month">';
	foreach ($months as $key => $value) {
		print "\n<option value=\"$key\">$value</option>";
	}
	print '</select>';


	// Makes the day pulls down menu:
	print '<select name="day">';
	for ($day = 1; $day <= 31; $day++) {
		print "\n<option value=\"$day\">$day</option>";
	}
	print '</select>';
	
	// Makes the year pull down menu:
	print '<select name="year">';
	$start_year = date('Y');
	for ($y = $start_year; $y <= ($start_year + 10); $y++) {
		print "\n<option value=\"$y\">$y</option>";
	}
	print '</select>';
}  //end othe the make_date_menus9) ducntion.

//make the form
print '<form action ="" method "post">';
make_date_menus();
print '</form>';

?>	
</body>
</html>