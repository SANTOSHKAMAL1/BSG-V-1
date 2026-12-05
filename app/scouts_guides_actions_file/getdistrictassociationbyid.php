<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$district_master_id = $_POST['district_master_id'];
	
	$fetchDistrictAssociationBYDistrictIDObj = new User();
	$fetchDistrictAssociationBYDistrictID = $fetchDistrictAssociationBYDistrictIDObj->fetchDistrictAssociationBYDistrictID($district_master_id);

	if(!empty($fetchDistrictAssociationBYDistrictID)){
		echo json_encode($fetchDistrictAssociationBYDistrictID);
	} else {
		echo json_encode("No Records");
	}
?>