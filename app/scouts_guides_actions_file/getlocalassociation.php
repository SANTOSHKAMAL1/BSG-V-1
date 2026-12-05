<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$district_association_master_id = $_POST['district_association_master_id'];
	
	$fetchAllLocalAssociationByDistrictIDObj = new User();
	$fetchAllLocalAssociationByDistrictID = $fetchAllLocalAssociationByDistrictIDObj->fetchAllLocalAssociationByDistrictID($district_association_master_id);

	if (!empty($fetchAllLocalAssociationByDistrictID)) {
        $district_name = $fetchAllLocalAssociationByDistrictID[0]['district_name'];
        $district_master_id = $fetchAllLocalAssociationByDistrictID[0]['district_master_id'];
    
        echo json_encode([
            "district_name" => $district_name,
            "district_master_id" => $district_master_id,
            "data" => $fetchAllLocalAssociationByDistrictID
            ]);
        } else {
        echo json_encode([
        "status" => "No Records"
        ]);
}
?>