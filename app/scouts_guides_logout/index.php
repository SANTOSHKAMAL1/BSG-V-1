<?php
	ob_start();
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$user_id = $_SESSION['user_id'];
	
	//$userLoginValidationSessionObj = new User();
	//$deleteUserTokenByID = $userLoginValidationSessionObj->deleteUserTokenByID($user_id);

	session_destroy();
	session_unset();	
	header('Location:../index.php?auth=lo');
?>