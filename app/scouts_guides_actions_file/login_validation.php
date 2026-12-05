<?php
	ob_start();
	
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$user_name = strtolower($_REQUEST['user_name']);
	$password = md5($_REQUEST['password']);
	
	$userLoginValidationObj = new User();
	$res = $userLoginValidationObj->userLoginValidation($user_name, $password);
	
	if(count($res)!=0){
		$_SESSION['user_id'] = $res[0]['user_id'];
		$_SESSION['user_name'] = $res[0]['user_name'];
		$_SESSION['role'] = $res[0]['role'];
		header('Location:../dashboard.php?auth=s');
		exit;
	} else {
		header('Location:../index.php?auth=f');
		exit;
	}
?>