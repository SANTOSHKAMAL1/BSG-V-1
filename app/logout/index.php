<?php
	ob_start();
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	
	$user_id = $_SESSION['user_id'];
	
	session_destroy();
	session_unset();	
	header('Location:../index.php?auth=lo');
?>