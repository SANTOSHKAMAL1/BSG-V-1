<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$school_master_id = $_POST['school_master_id'];
	
	$fetchSchoolMasterBYIDObj = new User();
	$fetchMemberTypeBYIDSchoolBYID = $fetchSchoolMasterBYIDObj->fetchMemberTypeBYIDSchoolBYID($school_master_id);

	if(!empty($fetchMemberTypeBYIDSchoolBYID)){
		echo json_encode($fetchMemberTypeBYIDSchoolBYID);
	} else {
		echo json_encode("No Records");
	}
?>