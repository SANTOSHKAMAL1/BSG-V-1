<?php
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	
	$subject_name = $_POST['subject_name'];
	$subject_id = $_POST['subject_id'];
	$subject_title = $_POST['subject_title'];
	$group_no = $_POST['group_no'];
	$exam_name = $_POST['exam_name'];
	$date_of_passing = $_POST['date_of_passing'];
    $member_details_id = $_SESSION['member_details_id'];
    $created_date = date('Y-m-d H:i:s');
	$is_active ="yes";
	
	$updateExamStatusObj = new User();	
	$updateExamStatus = $updateExamStatusObj->updateExamStatus($member_details_id, $group_no ,$subject_id, $subject_title, $subject_name, $date_of_passing, $exam_name, $created_date, $is_active);
	
	if(!empty($updateExamStatus)){
		echo json_encode(1);
	} else {
		echo json_encode(0);
	}
?>