<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$role = $_POST['role'];
	$fetchDetailsObj = new User();
	$result_array = [];
	
	if($role == 'district_association'){
	    $fetchDetails = $fetchDetailsObj->fetchDistrictAssociation();
	    foreach($fetchDetails as $fetchDetails){
    	    $result_array[] = array(
                "member_details_id" => $fetchDetails['district_association_master_id'],
                "member_name" => $fetchDetails['district_association_name']
            );
    	}
	} elseif($role == 'local_association'){
	    $fetchDetails = $fetchDetailsObj->fetchLocalAssociation();
	    foreach($fetchDetails as $fetchDetails){
    	    $result_array[] = array(
                "member_details_id" => $fetchDetails['local_association_master_id'],
                "member_name" => $fetchDetails['local_association_name']
            );
    	}
	} elseif($role == 'school'){
	    $fetchDetails = $fetchDetailsObj->fetchSchool();
	    foreach($fetchDetails as $fetchDetails){
    	    $result_array[] = array(
                "member_details_id" => $fetchDetails['school_master_id'],
                "member_name" => $fetchDetails['school_name']
            );
    	}
	}
	
	if (!empty($result_array)) {
        echo json_encode($result_array);
    } else {
        echo json_encode(["status" => "error", "message" => "No Records"]);
    }
?>