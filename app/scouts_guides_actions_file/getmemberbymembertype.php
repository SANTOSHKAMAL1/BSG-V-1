<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$member_type = $_POST['member_type'];
	
	$fetchMemberBYMemberTypeObj = new User();
	$fetchMemberBYMemberType = $fetchMemberBYMemberTypeObj->fetchMemberBYMemberType($member_type);

	if(!empty($fetchMemberBYMemberType)){
		echo json_encode($fetchMemberBYMemberType);
	} else {
		echo json_encode("No Records");
	}
?>