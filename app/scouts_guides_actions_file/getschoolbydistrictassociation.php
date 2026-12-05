<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$district_association_master_id = $_POST['district_association_master_id'];
	
	$fetchSchoolMasterBYIDObj = new User();
	$fetchSchoolByDistrict = $fetchSchoolMasterBYIDObj->fetchSchoolByDistrictASsociation($district_association_master_id);

	if(!empty($fetchSchoolByDistrict)){
		echo json_encode($fetchSchoolByDistrict);
	} else {
		echo json_encode("No Records");
	}
?>