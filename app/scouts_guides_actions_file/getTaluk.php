<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$local_association_master_id = $_POST['local_association_master_id'];
	
	$fetchLocalAssociationByIDObj = new User();
	$fetchLocalAssociationByID = $fetchLocalAssociationByIDObj->fetchLocalAssociationByID($local_association_master_id);

	if (!empty($fetchLocalAssociationByID)) {
        $local_association_name = $fetchLocalAssociationByID[0]['local_association_name'];
        echo json_encode([
            "local_association_name" => $local_association_name
        ]);
    } else {
        echo json_encode([
            "status" => "No Records"
        ]);
}
?>