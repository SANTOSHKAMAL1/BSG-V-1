<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$local_association_master_id = $_POST['local_association_master_id'];
	
	$fetchSchoolMasterBYIDObj = new User();
	$fetchSchoolByLocal = $fetchSchoolMasterBYIDObj->fetchSchoolByLocal($local_association_master_id);

	if(!empty($fetchSchoolByLocal)){
		echo json_encode($fetchSchoolByLocal);
	} else {
		echo json_encode("No Records");
	}
?>