<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$state_master_id = $_POST['state_master_id'];
	
	$fetchDistrictBYStateIDObj = new User();
	$fetchDistrictBYStateID = $fetchDistrictBYStateIDObj->fetchDistrictBYStateID($state_master_id);

	if(!empty($fetchDistrictBYStateID)){
		echo json_encode($fetchDistrictBYStateID);
	} else {
		echo json_encode("No Records");
	}
?>