<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$role = $_SESSION['role'];
	$member_details_id = $_SESSION['member_details_id'];
	
	$fetchTotalCountMembersDObj = new User();
	
	if($role == 'super_admin'){
    	$fetchTotalCountMembers = $fetchTotalCountMembersDObj->fetchTotalCountMembers();
	} elseif($role == 'district_association') {
    	$fetchTotalCountMembers = $fetchTotalCountMembersDObj->fetchTotalCountMembersOfDistrict($member_details_id);
	} elseif($role == 'local_association') {
    	$fetchTotalCountMembers = $fetchTotalCountMembersDObj->fetchTotalCountMembersOfLocal($member_details_id);
	} elseif($role == 'school') {
    	$fetchTotalCountMembers = $fetchTotalCountMembersDObj->fetchTotalCountMembersOfSchool($member_details_id);
	}

	if(!empty($fetchTotalCountMembers)){
		echo json_encode($fetchTotalCountMembers);
	} else {
		echo json_encode("No Records");
	}
?>