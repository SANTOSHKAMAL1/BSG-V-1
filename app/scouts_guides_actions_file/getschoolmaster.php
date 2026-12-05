<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$school_master_id = $_POST['school_master_id'];
	
	$fetchSchoolMasterBYIDObj = new User();
	$fetchSchoolMasterBYID = $fetchSchoolMasterBYIDObj->fetchSchoolMasterBYID($school_master_id);

	if(!empty($fetchSchoolMasterBYID)){
		echo json_encode($fetchSchoolMasterBYID);
	} else {
		echo json_encode("No Records");
	}
?>