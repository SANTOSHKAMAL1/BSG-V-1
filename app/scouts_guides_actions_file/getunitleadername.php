<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$unit_leader_master_id = $_POST['unit_leader_master_id'];
	
	$fetchUnitLeaderBYSchoolIDObj = new User();
	$fetchUnitLeaderBYUnitLeaderID = $fetchUnitLeaderBYSchoolIDObj->fetchUnitLeaderBYUnitLeaderID($unit_leader_master_id);

	if(!empty($fetchUnitLeaderBYUnitLeaderID)){
		echo json_encode($fetchUnitLeaderBYUnitLeaderID);
	} else {
		echo json_encode("No Records");
	}
?>