<?php
    header('Content-Type: application/json');
    include_once "../scouts_guides_config_file/scouts_guides_constant.php";
    include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
    include_once "../scouts_guides_library_file/scouts_guides_user.php";
    
    $local_association_master_id = $_POST['local_association_master_id'];
    
    $fetchLocalAssociationByIDObj = new User();
    $fetchLocalAssociationByID = $fetchLocalAssociationByIDObj->fetchLocalAssociationByID($local_association_master_id);
    
    if (!empty($fetchLocalAssociationByID)) {
        echo json_encode($fetchLocalAssociationByID);
    } else {
        echo json_encode([]);
    }
?>
