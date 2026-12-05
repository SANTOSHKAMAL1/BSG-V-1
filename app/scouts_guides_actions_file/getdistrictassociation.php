<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$state_master_id = $_POST['state_master_id'];
	
	$fetchDistrictAssociationBYStateIDObj = new User();
	$fetchDistrictAssociationBYStateID = $fetchDistrictAssociationBYStateIDObj->fetchDistrictAssociationBYStateID($state_master_id);

	if(!empty($fetchDistrictAssociationBYStateID)){
		echo json_encode($fetchDistrictAssociationBYStateID);
	} else {
		echo json_encode("No Records");
	}
?>