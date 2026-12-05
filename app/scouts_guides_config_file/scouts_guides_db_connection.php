<?php
	$dbhost = 'localhost';
	$dbname = 'acadeceh_scouts_guides'; 
	$dbuser = 'root'; 
	$dbpass = '';
	$conn = mysqli_connect($dbhost, $dbuser, $dbpass);
	mysqli_select_db($conn, $dbname);
?>