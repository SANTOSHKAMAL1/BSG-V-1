<?php 
	ob_start();
//	ini_set('max_execution_time', 600);
    ignore_user_abort(true);
	include_once "../scouts_guides_config_file/scouts_guides_constant.php";
	include_once "../scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "../scouts_guides_library_file/scouts_guides_user.php";
	include_once "../phpqrcode/qrlib.php";
	require_once('../vendor/php-excel-reader/excel_reader2.php');
	require_once('../vendor/SpreadsheetReader.php');

	$feature=$_GET['f'];
	
	switch($feature){
		case 'userLoginValidation':userLoginValidation(); break;
		case 'changePassword':changePassword(); break;
		case 'addState':addState(); break;
		case 'addDistrictAssociation':addDistrictAssociation(); break;
		case 'addDistrict':addDistrict(); break;
		case 'addCity':addCity(); break;
		case 'addEvent':addEvent(); break;
		case 'addEventAttendence':addEventAttendence(); break;
		case 'addExistingMember':addExistingMember(); break;
		case 'addEducationType':addEducationType(); break;
		case 'addNewMember':addNewMember(); break;
		case 'addUnitLeader':addUnitLeader(); break;
		case 'addLocalAssociation':addLocalAssociation(); break;
		case 'addInternalMessage':addInternalMessage(); break;
		case 'ApproveMemberUser':ApproveMemberUser(); break;
		case 'rejectMember':rejectMember(); break;
		case 'deleteState':deleteState(); break;
		case 'deletedistrict':deletedistrict(); break;
		case 'deletegroup':deletegroup(); break;
		case 'uploadCertificate':uploadCertificate(); break;
		case 'addCertificate':addCertificate(); break;
		case 'upload':upload(); break;
		case 'addSchoolMaster':addSchoolMaster(); break;
		case 'addUnitLeaderMaster':addUnitLeaderMaster(); break;
		case 'addBadge':addBadge(); break;
		case 'addAchievement':addAchievement(); break;
		case 'addgroup':addgroup(); break;
		case 'addReplyMessage':addReplyMessage(); break;
		case 'readMessage':readMessage(); break;
		case 'addStudent':addStudent(); break;
		case 'addUser':addUser(); break;
		case 'addSubject':addSubject(); break;
		case 'updateProfile':updateProfile(); break;
		case 'addMemberBadge':addMemberBadge(); break;
		case 'addMemberAchievement':addMemberAchievement(); break;
		case 'report':report(); break;
		case 'closeTicket':closeTicket(); break;
		case 'uploadSchool':uploadSchool(); break;
		case 'uploadUnitLeaderMaster':uploadUnitLeaderMaster(); break;
		case 'uploadMemberDetails':uploadMemberDetails(); break;
		case 'addExamapproval':addExamapproval(); break;
		
		case 'updateApprovalExamByLocalAssociation':updateApprovalExamByLocalAssociation(); break;
		case 'updateApprovalExamByDistrictAssociation':updateApprovalExamByDistrictAssociation(); break;
		case 'updateApprovalExamBySuperAdmin':updateApprovalExamBySuperAdmin(); break;
		
		case 'updateApprovalBadgesByLocalAssociation':updateApprovalBadgesByLocalAssociation(); break;
		case 'updateApprovalBadgesByDistrictAssociation':updateApprovalBadgesByDistrictAssociation(); break;
		case 'updateApprovalBadgeBySuperAdmin':updateApprovalBadgeBySuperAdmin(); break;
		
		case 'updateApprovalAchievementByLocalAssociation':updateApprovalAchievementByLocalAssociation(); break;
		case 'updateApprovalAchievementByDistrictAssociation':updateApprovalAchievementByDistrictAssociation(); break;
		case 'updateApprovalAchievementBySuperAdmin':updateApprovalAchievementBySuperAdmin(); break;
		
		case 'rejectExam':rejectExam(); break;
		case 'rejectExamofDistrictAssociation':rejectExamofDistrictAssociation(); break;
		case 'rejectExamBySuperAdmin':rejectExamBySuperAdmin(); break;
		
		case 'rejectBadgeBYLA':rejectBadgeBYLA(); break;
		case 'rejectBadgeBYDA':rejectBadgeBYDA(); break;
		case 'rejectBadgeBySuperAdmin':rejectBadgeBySuperAdmin(); break;
		
		case 'rejectAchievementBYLA':rejectAchievementBYLA(); break;
		case 'rejectAchievementBYDA':rejectAchievementBYDA(); break;
		case 'rejectAchievementBySuperAdmin':rejectAchievementBySuperAdmin(); break;
		
		//schooll approval
		case 'updateApprovalSchoolByDistrictAssociation':updateApprovalSchoolByDistrictAssociation(); break;
		case 'rejectSchoolBYDistrictAssociation':rejectSchoolBYDistrictAssociation(); break;
		
		case 'updateApprovalSchoolBystate':updateApprovalSchoolBystate(); break;
		case 'rejectSchoolBYState':rejectSchoolBYState(); break;
		
		/*member approval */

		case 'UpdateapprovalMemberBYLA':UpdateapprovalMemberBYLA(); break;
		case 'rejectMemberBYLA':rejectMemberBYLA(); break;

		case 'UpdateapprovalMemberBYDA':UpdateapprovalMemberBYDA(); break;
		case 'rejectMemberBYDA':rejectMemberBYDA(); break;

		case 'UpdateapprovalMemberBYState':UpdateapprovalMemberBYState(); break;
		case 'rejectMemberBYState':rejectMemberBYState(); break;
		
		//local approval
		case 'UpdateapprovalLocalBYState':UpdateapprovalLocalBYState(); break;
		case 'rejectLocalBYState':rejectLocalBYState(); break;
		case 'uploadResultmark':uploadResultmark(); break;
		
		//schoolPublicRegistration Approval
		case 'UpdateapprovalPublicRegistration':UpdateapprovalPublicRegistration(); break;
		case 'rejectMemberRegistrationBYSchool':rejectMemberRegistrationBYSchool(); break;
		case 'addcircular':addcircular(); break;
		
		case 'addCategory':addCategory(); break;
		case 'addGallery':addGallery(); break;
		case 'census':census(); break;
		case 'addPublication':addPublication(); break;
		case 'addDesignation':addDesignation(); break;
		case 'addCommittees':addCommittees(); break;
		case 'addScrollingHeading':addScrollingHeading(); break;
		case 'deleteScrollingHeading':deleteScrollingHeading(); break;
		
	}
	
	function changePassword(){
		$password = md5($_REQUEST['password']);
		$user_id = $_REQUEST['user_id'];
		
		$changePasswordObj = new User();
		$result = $changePasswordObj->changePassword($password, $user_id);
		
		if($result != 0){
			header('Location:../change_password.php?auth=s');
			exit;
		} else {
			header('Location:../change_password.php?auth=f');
			exit;
		}	
	}
	
	function addCategory(){
	    $category_name_count = count($_REQUEST['category_name']); 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		$user_id = $_REQUEST['user_id']; 
		if($category_name_count == 0){
		    $addCategory = 0;
		} else {
		    for($i = 0; $i<$category_name_count; $i++) {
    			$category_name = $_REQUEST['category_name']; 
    			$group_type = $_REQUEST['group_type']; 
    			
    			$category_name = $category_name[$i];
    			$group_type = $group_type[$i];
    			
    			$addCategoryObj = new User();
    			$addCategory = $addCategoryObj->addCategory($category_name, $group_type, $user_id, $created_date, $status);
    		}
		}
		
		if(($addCategory != 0 ) || ($addCategory != "")){
			header('Location:../add_category.php?auth=s');
			exit;
		} else {
			header('Location:../add_category.php?auth=f');
			exit;
		}
	}
	
	function addCommittees(){
	    $name_count = count($_REQUEST['name']); 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		$category_master_id = $_REQUEST['category_master_id']; 
		$user_id = $_SESSION['user_id']; 
		$created_date = date('Y-m-d H:i:s');
		$status ="yes";
		if($name_count == 0){
		    $addCategory = 0;
		} else {
		    for($i = 0; $i<$name_count; $i++) {
    			$name = $_REQUEST['name'];
    			$district_master_id = $_REQUEST['district_master_id']; 
    			$email_id = $_REQUEST['email_id']; 
    			$mobile_no = $_REQUEST['mobile_no']; 
    			
    			$name = $name[$i];
    			$district_master_id = $district_master_id[$i];
    			$email_id = $email_id[$i];
    			$mobile_no = $mobile_no[$i];
    			
    			$addCommitteesObj = new User();
    			$addCommittees = $addCommitteesObj->addCommittees($name, $district_master_id, $email_id, $mobile_no, $created_date,  $user_id, $status);
    		}
		}
		
		if(($addCommittees != 0 ) || ($addCommittees != "")){
			header('Location:../add_member_list.php?auth=s');
			exit;
		} else {
			header('Location:../add_member_list.php?auth=f');
			exit;
		}
	}
	
	function addScrollingHeading(){
	    $name_count = count($_REQUEST['name']); 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		$user_id = $_SESSION['user_id']; 
		$created_date = date('Y-m-d H:i:s');
		$status ="yes";
		if($name_count == 0){
		    $addCategory = 0;
		} else {
		    for($i = 0; $i<$name_count; $i++) {
    			$name = $_REQUEST['name'];
    			
    			$name = $name[$i];
    			
    			$addScrollingHeadingObj = new User();
    			$addScrollingHeading = $addScrollingHeadingObj->addScrollingHeading($name, $created_date,  $user_id, $status);
    		}
		}
		
		if(($addScrollingHeading != 0 ) || ($addScrollingHeading != "")){
			header('Location:../add_scrolling_heading.php?auth=s');
			exit;
		} else {
			header('Location:../add_scrolling_heading.php?auth=f');
			exit;
		}
	}
	
    function addGallery(){

        $category_master_id = $_REQUEST['category_master_id'];
        $user_id            = $_REQUEST['user_id'];
    
        $created_date = date('Y-m-d H:i:s');
        $status       = "yes";
    
        $target_dir = '../gallery/';
    
        // Create folder if not exists
        if(!file_exists($target_dir)){
            mkdir($target_dir, 0777, true);
        }
    
        $addGallery = false;
    
        // Check files exist
        if(isset($_FILES['image_path']) && !empty($_FILES['image_path']['name'][0])){
    
            $count = count($_FILES['image_path']['name']);
    
            for($i = 0; $i < $count; $i++){
    
                // Skip upload errors
                if($_FILES['image_path']['error'][$i] != 0){
                    continue;
                }
    
                $file_tmp  = $_FILES['image_path']['tmp_name'][$i];
                $file_name = $_FILES['image_path']['name'][$i];
    
                // Extra safety
                if(empty($file_tmp) || !file_exists($file_tmp)){
                    continue;
                }
    
                $nameArr        = $_REQUEST['name'];
                $descriptionArr = $_REQUEST['description'];
    
                $name        = isset($nameArr[$i]) ? trim($nameArr[$i]) : '';
                $description = isset($descriptionArr[$i]) ? trim($descriptionArr[$i]) : '';
    
                // File extension
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
                // Allowed formats
                $allowed = array('jpg', 'jpeg', 'png', 'webp');
    
                if(!in_array($ext, $allowed)){
                    continue;
                }
    
                // Validate image
                $check = @getimagesize($file_tmp);
    
                if($check === false){
    
                    error_log("Invalid image uploaded: " . $file_name);
    
                    continue;
                }
    
                // Generate new filename
                $new_file_name = date('YmdHis') . rand(100,999) . '_' . $i . '.' . $ext;
    
                $destination = $target_dir . $new_file_name;
    
                // Create image resource safely
                $image = false;
    
                if($ext == 'jpg' || $ext == 'jpeg'){
    
                    $image = @imagecreatefromjpeg($file_tmp);
    
                }elseif($ext == 'png'){
    
                    $image = @imagecreatefrompng($file_tmp);
    
                }elseif($ext == 'webp'){
    
                    $image = @imagecreatefromwebp($file_tmp);
                }
    
                // If image creation failed
                if($image === false){
    
                    error_log("Failed to create image resource: " . $file_name);
    
                    continue;
                }
    
                // Get original size
                $width  = imagesx($image);
                $height = imagesy($image);
    
                // Resize settings
                $max_width = 800;
    
                // Resize only if larger than max width
                if($width > $max_width){
    
                    $new_width  = $max_width;
                    $new_height = floor($height * ($new_width / $width));
    
                    $tmp_img = imagecreatetruecolor($new_width, $new_height);
    
                    // Keep PNG transparency
                    if($ext == 'png'){
    
                        imagealphablending($tmp_img, false);
                        imagesavealpha($tmp_img, true);
                    }
    
                    // Keep WEBP transparency
                    if($ext == 'webp'){
    
                        imagealphablending($tmp_img, false);
                        imagesavealpha($tmp_img, true);
                    }
    
                    imagecopyresampled(
                        $tmp_img,
                        $image,
                        0,
                        0,
                        0,
                        0,
                        $new_width,
                        $new_height,
                        $width,
                        $height
                    );
    
                    imagedestroy($image);
    
                    $image = $tmp_img;
                }
    
                // Save compressed image
                $saved = false;
    
                if($ext == 'jpg' || $ext == 'jpeg'){
    
                    $saved = imagejpeg($image, $destination, 70);
    
                }elseif($ext == 'png'){
    
                    $saved = imagepng($image, $destination, 7);
    
                }elseif($ext == 'webp'){
    
                    $saved = imagewebp($image, $destination, 70);
                }
    
                // Destroy memory
                imagedestroy($image);
    
                // Skip if save failed
                if(!$saved){
    
                    error_log("Failed to save image: " . $file_name);
    
                    continue;
                }
    
                // Save image name
                $image_path = $new_file_name;
    
                // Insert DB
                $addGalleryObj = new User();
    
                $addGallery = $addGalleryObj->addGallery(
                    $category_master_id,
                    $name,
                    $description,
                    $image_path,
                    $user_id,
                    $created_date,
                    $status
                );
            }
        }
    
        // Redirect
        if($addGallery){
    
            header('Location:../add_gallery.php?auth=s');
    
        }else{
    
            header('Location:../add_gallery.php?auth=f');
        }
    
        exit;
    }
	
	function addState(){
	    $state_name_count = count($_REQUEST['state_name']); 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		$user_id = $_REQUEST['user_id']; 
		if($state_name_count == 0){
		    $addState = 0;
		} else {
		    for($i = 0; $i<$state_name_count; $i++) {
    			$state_name = $_REQUEST['state_name']; 
    			$state_code = $_REQUEST['state_code']; 
    		
    			
    			
    			$state_name = $state_name[$i]; 
    			$state_code = $state_code[$i]; 
    			
    			$addStateObj = new User();
    			$addState = $addStateObj->addState($state_name, $user_id, $state_code, $created_date, $status);
    		}
		}
		
		if(($addState != 0 ) || ($addState != "")){
			header('Location:../add_state.php?auth=s');
			exit;
		} else {
			header('Location:../add_state.php?auth=f');
			exit;
		}
	}
	
	function addDistrictAssociation(){
	    $district_master_id= $_REQUEST['district_master_id']; 
	    $district_association_name = $_REQUEST['district_association_name']; 
	    $state_master_id = $_REQUEST['state_master_id']; 
	    $district_charter_no = $_REQUEST['district_charter_no']; 
	    $district_charter_no_date = $_REQUEST['district_charter_no_date']; 
	    $district_chief_commissioner_name = $_REQUEST['district_chief_commissioner_name']; 
	    $district_chief_commissioner_mobile = $_REQUEST['district_chief_commissioner_mobile']; 
	    $district_secretary_name = $_REQUEST['district_secretary_name']; 
	    $district_secretary_mobile = $_REQUEST['district_secretary_mobile']; 
	    $district_chief_commissioner_address = $_REQUEST['district_chief_commissioner_address']; 
	    $district_secretary_address = $_REQUEST['district_secretary_address']; 
	    $district_chief_whatups_number = $_REQUEST['district_chief_whatups_number']; 
	    $district_secretary_whatups_number = $_REQUEST['district_secretary_whatups_number']; 
	    $user_id = $_REQUEST['user_id']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addDistrictAssociationObj = new User();
		$addDistrictAssociation = $addDistrictAssociationObj->addDistrictAssociation($district_secretary_whatups_number, $district_chief_whatups_number, $district_master_id, $user_id, $district_association_name, $state_master_id, $district_charter_no, $district_charter_no_date, $district_chief_commissioner_name, $district_chief_commissioner_mobile, $district_secretary_name, $district_secretary_mobile, $district_chief_commissioner_address, $district_secretary_address, $created_date, $status);
		
		if(($addDistrictAssociation != 0 ) || ($addDistrictAssociation != "")){
			header('Location:../add_district_association_master.php?auth=s');
			exit;
		} else {
			header('Location:../add_district_association_master.php?auth=f');
			exit;
		}
	}
	
	function addDistrict(){
	    $state_master_id_count = count($_REQUEST['state_master_id']); 
	    $created_date = date('Y-m-d H:i:s');
	    $user_id = $_REQUEST['user_id'];
		$status ="yes";
		if($state_master_id_count == 0){
		    $addDistrict = 0;
		} else {
		    for($i = 0; $i<$state_master_id_count; $i++) {
    			$state_master_id = $_REQUEST['state_master_id']; 
    			$district_name = $_REQUEST['district_name']; 
    			$district_code = $_REQUEST['district_code']; 
    			
    			$state_master_id = $state_master_id[$i]; 
    			$district_name = $district_name[$i]; 
    			$district_code = $district_code[$i]; 
    			
    			$addDistrictObj = new User();
    			$addDistrict = $addDistrictObj->addDistrict($state_master_id, $user_id, $district_name, $district_code, $created_date, $status);
    		}
		}
		
		if(($addDistrict != 0 ) || ($addDistrict != "")){
			header('Location:../add_district.php?auth=s');
			exit;
		} else {
			header('Location:../add_district.php?auth=f');
			exit;
		}
	}
	
	function addCity(){
	    $state_master_id = $_REQUEST['state_master_id']; 
	    $district_master_id = $_REQUEST['district_master_id']; 
	    $city_name = $_REQUEST['city_name']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addCityObj = new User();
		$addCity = $addCityObj->addCity($state_master_id, $district_master_id, $city_name, $created_date, $status);
		
		if(($addCity != 0 ) || ($addCity != "")){
			header('Location:../add_city.php?auth=s');
			exit;
		} else {
			header('Location:../add_city.php?auth=f');
			exit;
		}
	}
	
	function addEvent(){
	    $role = $_SESSION['role'];
	    $addEventObj = new User();
	    
	    $event_name = $_REQUEST['event_name']; 
	    $event_description = $_REQUEST['event_description']; 
	    $event_start_date = $_REQUEST['event_start_date']; 
	    $event_end_date = $_REQUEST['event_end_date']; 
	    $state_master_id = $_REQUEST['state_master_id'];
	    if($role = 'local_association'){
	        $local_association_master_id = $_REQUEST['local_association_master_id'];
    	    $fetchLocalAssociationByID = $addEventObj->fetchLocalAssociationByID($local_association_master_id);   
    	    $district_association_master_id  = $fetchLocalAssociationByID[0]['district_association_master_id'];   
	    }else{
	        $district_association_master_id = $_REQUEST['district_association_master_id'];
    	    $local_association_master_id = $_REQUEST['local_association_master_id'];
	    }
	    $event_price = $_REQUEST['event_price'];
        $event_venue = $_REQUEST['event_venue'];
        
        // Replace with your actual Google Maps Geocoding API key
        $apiKey = 'AIzaSyDDpXwnCGLgnqps6vqJ3yznsj_77jeEm74';
        $address = urlencode($event_venue);
        
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=$address&key=$apiKey";
        
        $response = file_get_contents($url);
        
        $response = json_decode($response, true);
        
        if ($response['status'] == 'OK') {
            $latitude = $response['results'][0]['geometry']['location']['lat'];
            $longitude = $response['results'][0]['geometry']['location']['lng'];
        }  
       
	    $user_id = $_REQUEST['user_id'];
	    
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
	    
		
		
		$addEvent = $addEventObj->addEvent($district_association_master_id, $local_association_master_id, $event_price, $event_name, $event_description, $event_start_date, $event_end_date, $state_master_id, $event_venue, $user_id, $latitude, $longitude, $created_date, $status);
		if(($addEvent != 0 ) || ($addEvent != "")){
			header('Location:../add_event.php?auth=s');
			exit;
		} else {
			header('Location:../add_event.php?auth=f');
			exit;
		}
	}
	
	function addEventAttendence(){
	    $event_master_id = $_REQUEST['event_master_id']; 
	    $member_details_id = $_REQUEST['member_details_id']; 
	    $paid_amount = $_REQUEST['paid_amount']; 
	    $user_id = $_REQUEST['user_id'];
	    
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
	    
		$addEventAttendenceObj = new User();
		
		$addEventAttendence = $addEventAttendenceObj->addEventAttendence($paid_amount, $event_master_id, $member_details_id, $user_id, $created_date, $status);
		if(($addEventAttendence != 0 ) || ($addEventAttendence != "")){
			header("Location:../add_successfuly.php?auth=s&event_master_id=$event_master_id&member_details_id=$member_details_id");
			exit;
		} else {
			header("Location:../add_event_attendence.php?auth=f&event_master_id=$event_master_id");
			exit;
		}
	}
	
	function addSchoolMaster(){
	    $role = $_SESSION['role']; 
	    $school_name = $_REQUEST['school_name']; 
	    $school_principal = $_REQUEST['school_principal']; 
	    $contact_number = $_REQUEST['contact_number']; 
	    $email_id = $_REQUEST['email_id']; 
	    $institution_type = $_REQUEST['institution_type']; 
	    $education_system = $_REQUEST['education_system']; 
	    $education_level = $_REQUEST['education_level']; 
	    $school_address = $_REQUEST['school_address']; 
	    $state_master_id = $_REQUEST['state_master_id']; 
	    $district_master_id = $_REQUEST['district_master_id']; 
	    $whatsup_number = $_REQUEST['whatsup_number']; 
	    $user_id = $_REQUEST['user_id']; 
	    $district_association_master_id = $_REQUEST['district_association_master_id']; 
        $local_association_master_id = $_REQUEST['local_association_master_id']; 
        $taluk = $_REQUEST['taluk']; 
        $area_school_or_college = $_REQUEST['area_school_or_college']; 
        $pin = $_REQUEST['pin']; 
        $unit_type = $_REQUEST['unit_type']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addSchoolMasterObj = new User();
        $fetchSchoolBYContactNumber = $addSchoolMasterObj->fetchSchoolBYContactNumber($contact_number);
        if(count($fetchSchoolBYContactNumber) > 0){
          header('Location:../add_school.php?auth=d');
			exit;  
        }
        if($role == 'super_admin'){
          $fetchUserByDistrictAssociationID = $addSchoolMasterObj->fetchUserByDistrictAssociationID($district_association_master_id);
          $da_user_id = $fetchUserByDistrictAssociationID[0]['user_id'];
          $state_user_id = 1;
          $state_approval = $da_approval = 'Approved';
          $da_approval_timestamp = $state_approval_timestamp =  date('Y-m-d H:i:s');
          $addSchoolMaster = $addSchoolMasterObj->addSchoolMasterBYAdmin($da_user_id, $state_user_id, $state_approval, $da_approval, $da_approval_timestamp, $state_approval_timestamp, $taluk, $area_school_or_college, $pin, $unit_type, $whatsup_number, $state_master_id, $district_master_id, $school_name, $user_id, $school_principal, $contact_number, $email_id, $institution_type, $education_system, $education_level, $school_address, $district_association_master_id, $local_association_master_id, $created_date, $status);
        }else{
           $addSchoolMaster = $addSchoolMasterObj->addSchoolMaster($taluk, $area_school_or_college, $pin, $unit_type, $whatsup_number, $state_master_id, $district_master_id, $school_name, $user_id, $school_principal, $contact_number, $email_id, $institution_type, $education_system, $education_level, $school_address, $district_association_master_id, $local_association_master_id, $created_date, $status);    
        }
		
		$school_master_id = $addSchoolMaster;
		if(($addSchoolMaster != 0 ) || ($addSchoolMaster != "")){
		  $password = md5(123456);
		  $school_role = 'school';
		  if($role == 'super_admin'){
		    $school_status ="yes";  
		  }else{
		    $school_status ="no";    
		  }
		  
		  $addUserSchool = $addSchoolMasterObj->addUserSchool($school_master_id, $school_role,$school_name, $password, $contact_number, $email_id, $created_date, $school_status);  
			header('Location:../add_school.php?auth=s');
			exit;
		} else {
			header('Location:../add_school.php?auth=f');
			exit;
		}
	}
	
	function updateApprovalExamByLocalAssociation(){
	    $member_exam_approval_id  = $_REQUEST['member_exam_approval_id'];
	    $la_approval_timestamp  = date('Y-m-d H:i:s');
	    $la_user_id  = $_SESSION['user_id'];
	    $la_approval  = 'Approved';
		
		$updateApprovalExamByLocalAssociationObj = new User();	
		$updateApprovalExamByLocalAssociation = $updateApprovalExamByLocalAssociationObj->updateApprovalExamByLocalAssociation($la_approval_timestamp,  $member_exam_approval_id, $la_user_id, $la_approval);
		
		if(($updateApprovalExamByLocalAssociation != 0) || ($updateApprovalExamByLocalAssociation != "")){
			header('Location: ../approval_member_exam.php?auth=ss');
			exit;
		} else {
			header('Location:../approval_member_exam.php?auth=sf');
			exit;
		}
	}
	
	function updateApprovalExamBySuperAdmin(){
	    $member_exam_approval_id  = $_REQUEST['member_exam_approval_id'];
	    $member_achievement_id  = $_REQUEST['member_achievement_id'];
	    $state_approval_timestamp  = date('Y-m-d H:i:s');
	    $state_user_id  = $_SESSION['user_id'];
	    $state_approval  = 'Approved';
		
		$updateApprovalExamBySuperAdminObj = new User();	
		$updateApprovalExamBySuperAdmin = $updateApprovalExamBySuperAdminObj->updateApprovalExamBySuperAdmin($member_exam_approval_id, $state_user_id, $state_approval, $state_approval_timestamp);
		
		if(($updateApprovalExamBySuperAdmin != 0) || ($updateApprovalExamBySuperAdmin != "")){
		     $updateMemberAchievementActive = $updateApprovalExamBySuperAdminObj->updateMemberAchievementActive($member_achievement_id);
			header('Location: ../approval_member_exam.php?auth=ss');
			exit;
		} else {
			header('Location:../approval_member_exam.php?auth=sf');
			exit;
		}
	}
	
	function updateApprovalBadgesByLocalAssociation(){
	    $la_approval = 'Approved';
	    $la_user_id = $_SESSION['user_id'];
	    $la_approval_timestamp = date('Y-m-d H:i:s');
	    $member_badge_id  = $_REQUEST['member_badge_id'];
		
		$updateApprovalBadgesByLocalAssociationObj = new User();	
		$updateApprovalBadgesByLocalAssociation = $updateApprovalBadgesByLocalAssociationObj->updateApprovalBadgesByLocalAssociation($la_approval, $la_user_id, $la_approval_timestamp, $member_badge_id);
		
		if(($updateApprovalBadgesByLocalAssociation != 0) || ($updateApprovalBadgesByLocalAssociation != "")){
			header('Location: ../approval_member_badges.php?auth=sbs');
			exit;
		} else {
			header('Location:../approval_member_badges.php?auth=sbf');
			exit;
		}
	}
	
	function updateApprovalBadgesByDistrictAssociation(){
	    $da_approval = 'Approved';
	    $da_user_id  = $_SESSION['user_id'];
	    $member_badge_id  = $_REQUEST['member_badge_id'];
	    $da_approval_timestamp = date('Y-m-d H:i:s');
	    
		$updateApprovalBadgesByDistrictAssociationObj = new User();	
		$updateApprovalBadgesByDistrictAssociation = $updateApprovalBadgesByDistrictAssociationObj->updateApprovalBadgesByDistrictAssociation($da_approval,  $da_user_id, $da_approval_timestamp, $member_badge_id);
		
		if(($updateApprovalBadgesByDistrictAssociation != 0) || ($updateApprovalBadgesByDistrictAssociation != "")){
			header('Location: ../approval_member_badges.php?auth=sbs');
			exit;
		} else {
			header('Location:../approval_member_badges.php?auth=sbf');
			exit;
		}
	}
	
	function updateApprovalAchievementByDistrictAssociation(){
	    $da_approval = 'Approved';
	    $member_achievement_id  = $_REQUEST['member_achievement_id'];
	    $da_user_id  = $_SESSION['user_id'];
	    $da_approval_timestamp = date('Y-m-d H:i:s');
	    
		$updateApprovalAchievementByDistrictAssociationObj = new User();	
		$updateApprovalAchievementByDistrictAssociation = $updateApprovalAchievementByDistrictAssociationObj->updateApprovalAchievementByDistrictAssociation($da_approval,  $member_achievement_id, $da_user_id, $da_approval_timestamp);
		
		if(($updateApprovalAchievementByDistrictAssociation != 0) || ($updateApprovalAchievementByDistrictAssociation != "")){
			header('Location: ../dashboard.php?auth=das');
			exit;
		} else {
			header('Location:../dashboard.php?auth=daf');
			exit;
		}
	}
	
	function updateApprovalAchievementByLocalAssociation(){
	    $la_approval   = 'Approved';
	    $member_achievement_id   = $_REQUEST['member_achievement_id'];
	    $la_user_id   = $_SESSION['user_id'];
	    $la_approval_timestamp = date('Y-m-d H:i:s');
		
		$updateApprovalAchievementByLocalAssociationObj = new User();	
		$updateApprovalAchievementByLocalAssociation = $updateApprovalAchievementByLocalAssociationObj->updateApprovalAchievementByLocalAssociation($la_approval, $member_achievement_id,  $la_user_id, $la_approval_timestamp);
		
		if(($updateApprovalAchievementByLocalAssociation != 0) || ($updateApprovalAchievementByLocalAssociation != "")){
			header('Location: ../dashboard.php?auth=las');
			exit;
		} else {
			header('Location:../dashboard.php?auth=laf');
			exit;
		}
	}
	
	function rejectAchievementBYDA(){
	    $member_achievement_id = $_REQUEST['member_achievement_id'];
	     $da_reject_reason = $_REQUEST['da_reject_reason'];
	    $da_user_id = $_SESSION['user_id'];
		
		$rejectAchievementBYDAObj = new User();
		$rejectAchievementBYDA = $rejectAchievementBYDAObj->rejectAchievementBYDA($da_reject_reason, $member_achievement_id, $da_user_id);
		
		if(($rejectAchievementBYDA != 0) || ($rejectAchievementBYDA != "")){
			header('Location: ../dashboard.php?auth=rsad');
			exit;
		} else {
			header('Location: ../dashboard.php?auth=rfad');
			exit;
		}
	}
	function updateApprovalBadgeBySuperAdmin(){
	    $member_badge_id  = $_REQUEST['member_badge_id'];
	    $state_user_id  = $_SESSION['user_id'];
	    $state_approval  = 'Approved';
	    $state_approval_timestamp = date('Y-m-d H:i:s');
		
		$updateApprovalBadgeBySuperAdminObj = new User();	
		$updateApprovalBadgeBySuperAdmin = $updateApprovalBadgeBySuperAdminObj->updateApprovalBadgeBySuperAdmin($member_badge_id, $state_user_id, $state_approval, $state_approval_timestamp);
		
		if(($updateApprovalBadgeBySuperAdmin != 0) || ($updateApprovalBadgeBySuperAdmin != "")){
		    $updateMemberBadgeActive = $updateApprovalBadgeBySuperAdminObj->updateMemberBadgeActive($member_badge_id);
			header('Location: ../approval_member_badges.php?auth=sbs');
			exit;
		} else {
			header('Location:../approval_member_badges.php?auth=sbf');
			exit;
		}
	}
	
	function updateApprovalAchievementBySuperAdmin(){
	    $member_achievement_id  = $_REQUEST['member_achievement_id'];
	    $state_user_id  = $_SESSION['user_id'];
	    $state_approval_timestamp = date('Y-m-d H:i:s');
	    $state_approval  = 'Approved';
		
		$updateApprovalAchievementBySuperAdminObj = new User();	
		$updateApprovalAchievementBySuperAdmin = $updateApprovalAchievementBySuperAdminObj->updateApprovalAchievementBySuperAdmin($member_achievement_id, $state_user_id, $state_approval_timestamp, $state_approval);
		
		if(($updateApprovalAchievementBySuperAdmin != 0) || ($updateApprovalAchievementBySuperAdmin != "")){
		    $updateMemberAchievementActive = $updateApprovalAchievementBySuperAdminObj->updateMemberAchievementActive($member_achievement_id);
			header('Location: ../dashboard.php?auth=sas');
			exit;
		} else {
			header('Location:../dashboard.php?auth=saf');
			exit;
		}
	}
	
	function updateApprovalSchoolByDistrictAssociation(){
	    $school_master_id  = $_REQUEST['school_master_id'];
        $da_user_id = $_SESSION['user_id'];
	    $da_approval = 'Approved';
	    $da_approval_timestamp = date('Y-m-d H:i:s');
		
		$updateApprovalSchoolByDistrictAssociationObj = new User();	
		$updateApprovalSchoolByDistrictAssociation = $updateApprovalSchoolByDistrictAssociationObj->updateApprovalSchoolByDistrictAssociation($school_master_id, $da_user_id, $da_approval, $da_approval_timestamp);
		
		if(($updateApprovalSchoolByDistrictAssociation != 0) || ($updateApprovalSchoolByDistrictAssociation != "")){
			header('Location: ../approval_school.php?auth=as');
			exit;
		} else {
			header('Location:../approval_school.php?auth=af');
			exit;
		}
	}
	
	function updateApprovalSchoolBystate(){
	    $school_master_id  = $_REQUEST['school_master_id'];
        $state_user_id = $_SESSION['user_id'];
	    $state_approval = 'Approved';
	    $state_approval_timestamp = date('Y-m-d H:i:s');
		
		$updateApprovalSchoolBystateObj = new User();	
		$updateApprovalSchoolBystate = $updateApprovalSchoolBystateObj->updateApprovalSchoolBystate($school_master_id, $state_user_id, $state_approval, $state_approval_timestamp);
		
		if(($updateApprovalSchoolBystate != 0) || ($updateApprovalSchoolBystate != "")){
		   $updateSchoolUser = $updateApprovalSchoolBystateObj-> updateSchoolUser($school_master_id);
			header('Location: ../approval_school.php?auth=as');
			exit;
		} else {
			header('Location:../approval_school.php?auth=af');
			exit;
		}
	}
	
	function UpdateapprovalMemberBYLA(){
	    $member_details_id   = $_REQUEST['member_details_id'];
        $la_user_id = $_SESSION['user_id'];
	    $la_approval = 'Approved';
	    $la_approval_timestamp = date('Y-m-d H:i:s');
		
		$UpdateapprovalMemberBYLAObj = new User();	
		$UpdateapprovalMemberBYLA = $UpdateapprovalMemberBYLAObj->UpdateapprovalMemberBYLA($member_details_id, $la_user_id, $la_approval, $la_approval_timestamp);
		
		if(($UpdateapprovalMemberBYLA != 0) || ($UpdateapprovalMemberBYLA != "")){
			header('Location: ../approval_member.php?auth=s');
			exit;
		} else {
			header('Location:../approval_member.php?auth=f');
			exit;
		}
	}
	
	function UpdateapprovalMemberBYDA(){
	    $member_details_id   = $_REQUEST['member_details_id'];
        $da_user_id = $_SESSION['user_id'];
	    $da_approval = 'Approved';
	    $da_approval_timestamp = date('Y-m-d H:i:s');
		
		$UpdateapprovalMemberBYDAObj = new User();	
		$UpdateapprovalMemberBYDA = $UpdateapprovalMemberBYDAObj->UpdateapprovalMemberBYDA($member_details_id, $da_user_id, $da_approval, $da_approval_timestamp);
		
		if(($UpdateapprovalMemberBYDA != 0) || ($UpdateapprovalMemberBYDA != "")){
			header('Location: ../approval_member.php?auth=s');
			exit;
		} else {
			header('Location:../approval_member.php?auth=f');
			exit;
		}
	}
	
	function UpdateapprovalMemberBYState(){
	    $member_details_id   = $_REQUEST['member_details_id'];
        $state_user_id = $_SESSION['user_id'];
	    $state_approval = 'Approved';
	    $state_approval_timestamp = date('Y-m-d H:i:s');
		
		$UpdateapprovalMemberBYStateObj = new User();	
		$UpdateapprovalMemberBYState = $UpdateapprovalMemberBYStateObj->UpdateapprovalMemberBYState($member_details_id, $state_user_id, $state_approval, $state_approval_timestamp);
		
		if(($UpdateapprovalMemberBYState != 0) || ($UpdateapprovalMemberBYState != "")){
		    $status = 'yes';
		    $updateMemberStatus = $UpdateapprovalMemberBYStateObj->updateMemberStatus($member_details_id,$status);
		    $updateUserStatus = $UpdateapprovalMemberBYStateObj->updateUserStatus($member_details_id,$status);
			header('Location: ../approval_member.php?auth=s');
			exit;
		 } else {
			header('Location:../approval_member.php?auth=f');
			exit;
		}
	}
	
	function UpdateapprovalLocalBYState(){
	    $local_association_master_id   = $_REQUEST['local_association_master_id'];
        $state_user_id = $_SESSION['user_id'];
	    $state_approval = 'Approved';
	    $state_approval_timestamp = date('Y-m-d H:i:s');
		
		$UpdateapprovalLocalBYStateObj = new User();	
		$UpdateapprovalLocalBYState = $UpdateapprovalLocalBYStateObj->UpdateapprovalLocalBYState($local_association_master_id, $state_user_id, $state_approval, $state_approval_timestamp);
		
		if(($UpdateapprovalLocalBYState != 0) || ($UpdateapprovalLocalBYState != "")){
		    $status = 'yes';
		    $updateLocalStatus = $UpdateapprovalLocalBYStateObj->updateLocalStatus($local_association_master_id,$status);
		    $updateUserStatusOfLocal = $UpdateapprovalLocalBYStateObj->updateUserStatusOfLocal($local_association_master_id,$status);
			header('Location: ../approval_local_association.php?auth=s');
			exit;
		 } else {
			header('Location:../approval_local_association.php?auth=f');
			exit;
		}
	}
		
	function UpdateapprovalPublicRegistration(){
	    $member_registration_details_id = $_REQUEST['member_registration_details_id'];
        $school_user_id = $_SESSION['user_id'];
	    $school_approval = 'Approved';
	    $school_approval_timestamp = date('Y-m-d H:i:s');
		
		$UpdateapprovalLocalBYStateObj = new User();	
		$UpdateapprovalPublicRegistration = $UpdateapprovalLocalBYStateObj->UpdateapprovalPublicRegistration($member_registration_details_id, $school_user_id, $school_approval, $school_approval_timestamp);
		
		if(($UpdateapprovalPublicRegistration != 0) || ($UpdateapprovalPublicRegistration != "")){
		    $fetchMemberResgistration = $UpdateapprovalLocalBYStateObj->fetchMemberResgistration($member_registration_details_id);
		    $nation_member_id = $fetchMemberResgistration[0]['nation_member_id']; 
    	    $district_association = $fetchMemberResgistration[0]['district_association']; 
    	    $local_association_master_id = $fetchMemberResgistration[0]['local_association_master_id'];
    	    $doj = $fetchMemberResgistration[0]['doj'];
    	    $member_name = $fetchMemberResgistration[0]['member_name'];
    	    $father_name = $fetchMemberResgistration[0]['father_name'];
    	    $mother_name = $fetchMemberResgistration[0]['mother_name'];
    	    $mobile_number = $fetchMemberResgistration[0]['mobile_number'];
    	    $whatsup_number = $fetchMemberResgistration[0]['whatsup_number'];
    	    $email_id = $fetchMemberResgistration[0]['email_id'];
    	    $group_type = $fetchMemberResgistration[0]['group_type'];
    	    $gender = $fetchMemberResgistration[0]['gender'];
    	    $dob = $fetchMemberResgistration[0]['dob'];
    	    $present_advancement = $fetchMemberResgistration[0]['present_advancement'];
    	    $member_type = $fetchMemberResgistration[0]['present_advancement'];
    	    $sats_number = $fetchMemberResgistration[0]['sats_number'];
    	    $state_master_id = $fetchMemberResgistration[0]['state_master_id'];
    	    $district_master_id = $fetchMemberResgistration[0]['district_master_id'];
    	    $address_communication = $fetchMemberResgistration[0]['address_communication'];
    	    $postal_zip_code = $fetchMemberResgistration[0]['postal_zip_code'];
    	    $school_master_id = $fetchMemberResgistration[0]['school_master_id'];
    	    $school_name = $fetchMemberResgistration[0]['school_name'];
    	    $member_info = 'existing';
    	    $country = $fetchMemberResgistration[0]['country'];
    	    $aadhar_no = $fetchMemberResgistration[0]['aadhar_no'];
    	    $last_three = substr($aadhar_no, -3);
	        $state_member_id = 'BSGKA2025'.$last_three;
	        $class = $fetchMemberResgistration[0]['class'];
    	    $social_media = $fetchMemberResgistration[0]['social_media'];
    	    $unit_name = $fetchMemberResgistration[0]['unit_name'];
    	    $unit_leader_name = $fetchMemberResgistration[0]['unit_leader_name'];
    	    $refference_by = $fetchMemberResgistration[0]['refference_by'];
    	    $blood_group = $fetchMemberResgistration[0]['blood_group'];
    	    $valid_id_card = $fetchMemberResgistration[0]['valid_id_card'];
    	    $passport_photo = $fetchMemberResgistration[0]['passport_photo'];
    	    $user_id = $fetchMemberResgistration[0]['user_id'];
    	    $created_date = date('Y-m-d H:i:s');
    	    $status ='no';
    	    
    	    $addMemberdetails = $UpdateapprovalLocalBYStateObj->addMemberdetails($member_registration_details_id, $aadhar_no, $nation_member_id, $state_member_id, $school_master_id, $school_name, $whatsup_number, $blood_group, $passport_photo ,$member_info , $mobile_number , $gender, $district_association, $local_association_master_id, $doj, $member_name, $father_name, $mother_name, $email_id, $group_type, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $unit_name, $unit_leader_name, $refference_by, $member_type, $created_date, $user_id, $status);
    	    $member_details_id = $addMemberdetails;
    	    if($addMemberdetails != 0 && $addMemberdetails !=''){
    	     $updateUser = $UpdateapprovalLocalBYStateObj->updateMemberIDUser($member_details_id,$user_id); 
			header('Location: ../approval_public_registration.php?auth=s');
			exit;
		 } }else {
			header('Location:../approval_public_registration.php?auth=f');
			exit;
		}
	}
	
	function rejectExam(){
	    $la_reject_reason = $_REQUEST['la_reject_reason'];
	    $member_exam_approval_id = $_REQUEST['member_exam_approval_id'];
	    $la_user_id = $_SESSION['user_id'];
	    $la_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectExamObj = new User();
		$rejectExam = $rejectExamObj->rejectExam($la_approval_timestamp, $la_reject_reason, $member_exam_approval_id, $la_user_id);
		
		if(($rejectExam != 0) || ($rejectExam != "")){
			header('Location: ../approval_member_exam.php?auth=rss');
			exit;
		} else {
			header('Location: ../approval_member_exam.php?auth=rfs');
			exit;
		}
	}
	
	function rejectSchoolBYDistrictAssociation(){
	    $school_master_id = $_REQUEST['school_master_id'];
	    $da_user_id = $_SESSION['user_id'];
	    $da_reject_reason = $_REQUEST['da_reject_reason'];
	    $da_approval = 'Not Approved';
	    $da_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectSchoolBYDistrictAssociationObj = new User();
		$rejectSchoolBYDistrictAssociation = $rejectSchoolBYDistrictAssociationObj->rejectSchoolBYDistrictAssociation($da_approval_timestamp, $da_user_id, $school_master_id, $da_reject_reason, $da_approval);
		
		if(($rejectSchoolBYDistrictAssociation != 0) || ($rejectSchoolBYDistrictAssociation != "")){
			header('Location: ../approval_school.php?auth=s');
			exit;
		} else {
			header('Location: ../approval_school.php?auth=f');
			exit;
		}
	}
	
	function rejectSchoolBYState(){
	    $school_master_id = $_REQUEST['school_master_id'];
	    $state_reject_reason = $_REQUEST['state_reject_reason'];
	    $state_user_id = $_SESSION['user_id'];
	    $state_approval = 'Not Approved';
	    $state_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectSchoolBYStateObj = new User();
		$rejectSchoolBYState = $rejectSchoolBYStateObj->rejectSchoolBYState($state_approval_timestamp, $state_user_id, $school_master_id, $state_reject_reason, $state_approval);
		
		if(($rejectSchoolBYState != 0) || ($rejectSchoolBYState != "")){
			header('Location: ../approval_school.php?auth=s');
			exit;
		} else {
			header('Location: ../approval_school.php?auth=f');
			exit;
		}
	}
	
	function rejectMemberBYLA(){
	    $member_details_id = $_REQUEST['member_details_id'];
	    $la_reject_reason = $_REQUEST['la_reject_reason'];
	    $la_user_id = $_SESSION['user_id'];
	    $la_approval = 'Not Approved';
	    $la_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectMemberBYLAObj = new User();
		$rejectMemberBYLA = $rejectMemberBYLAObj->rejectMemberBYLA($member_details_id, $la_reject_reason, $la_approval, $la_user_id, $la_approval_timestamp);
		
		if(($rejectMemberBYLA != 0) || ($rejectMemberBYLA != "")){
			header('Location: ../approval_member.php?auth=rs');
			exit;
		} else {
			header('Location: ../approval_member.php?auth=rf');
			exit;
		}
	}
	
	function rejectMemberBYDA(){
	    $member_details_id = $_REQUEST['member_details_id'];
	    $da_reject_reason = $_REQUEST['da_reject_reason'];
	    $da_user_id = $_SESSION['user_id'];
	    $da_approval = 'Not Approved';
	    $da_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectMemberBYDAObj = new User();
		$rejectMemberBYDA = $rejectMemberBYDAObj->rejectMemberBYDA($member_details_id, $da_reject_reason, $da_approval, $da_user_id, $da_approval_timestamp);
		
		if(($rejectMemberBYDA != 0) || ($rejectMemberBYDA != "")){
			header('Location: ../approval_member.php?auth=rs');
			exit;
		} else {
			header('Location: ../approval_member.php?auth=rf');
			exit;
		}
	}
	
	function rejectMemberBYState(){
	    $member_details_id = $_REQUEST['member_details_id'];
	    $state_reject_reason = $_REQUEST['state_reject_reason'];
	    $state_user_id = $_SESSION['user_id'];
	    $state_approval = 'Not Approved';
	    $state_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectMemberBYStateObj = new User();
		$rejectMemberBYState = $rejectMemberBYStateObj->rejectMemberBYState($member_details_id, $state_reject_reason, $state_user_id, $state_approval, $state_approval_timestamp);
		
		if(($rejectMemberBYState != 0) || ($rejectMemberBYState != "")){
			header('Location: ../approval_member.php?auth=rs');
			exit;
		} else {
			header('Location: ../approval_member.php?auth=rf');
			exit;
		}
	}
	
	function rejectLocalBYState(){
	    $local_association_master_id = $_REQUEST['local_association_master_id'];
	    $state_reject_reason = $_REQUEST['state_reject_reason'];
	    $state_user_id = $_SESSION['user_id'];
	    $state_approval = 'Not Approved';
	    $state_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectLocalBYStateObj = new User();
		$rejectLocalBYState = $rejectLocalBYStateObj->rejectLocalBYState($state_approval_timestamp, $local_association_master_id, $state_reject_reason, $state_user_id, $state_approval);
		
		if(($rejectLocalBYState != 0) || ($rejectLocalBYState != "")){
			header('Location: ../approval_local_association.php?auth=rs');
			exit;
		} else {
			header('Location: ../approval_local_association.php?auth=rf');
			exit;
		}
	}
	
	function rejectMemberRegistrationBYSchool(){
	    $member_registration_details_id = $_REQUEST['member_registration_details_id'];
	    $school_reject_reason = $_REQUEST['school_reject_reason'];
	    $school_user_id = $_SESSION['user_id'];
	    $school_approval = 'Not Approved';
	    $school_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectMemberRegistrationBYSchoolObj = new User();
		$rejectMemberRegistrationBYSchool = $rejectMemberRegistrationBYSchoolObj->rejectMemberRegistrationBYSchool($school_approval_timestamp, $member_registration_details_id, $school_reject_reason, $school_user_id, $school_approval);
		
		if(($rejectMemberRegistrationBYSchool != 0) || ($rejectMemberRegistrationBYSchool != "")){
			header('Location: ../approval_public_registration.php?auth=rs');
			exit;
		} else {
			header('Location: ../approval_public_registration.php?auth=rf');
			exit;
		}
	}
	
	function rejectBadgeBYLA(){
	    $la_reject_reason = $_REQUEST['la_reject_reason'];
	    $member_badge_id = $_REQUEST['member_badge_id'];
	    $la_user_id = $_SESSION['user_id'];
	    $la_approval_timestamp = date('Y-m-d H:i:s');
		
		$rejectBadgeBYLAObj = new User();
		$rejectBadgeBYLA = $rejectBadgeBYLAObj->rejectBadgeBYLA($la_approval_timestamp, $la_reject_reason, $member_badge_id, $la_user_id);
		
		if(($rejectBadgeBYLA != 0) || ($rejectBadgeBYLA != "")){
			header('Location: ../approval_member_badges.php?auth=rbs');
			exit;
		} else {
			header('Location: ../approval_member_badges.php?auth=rbf');
			exit;
		}
	}
	
	function rejectBadgeBYDA(){
	    $member_badge_id = $_REQUEST['member_badge_id'];
	    $da_user_id = $_SESSION['user_id'];
	    $da_reject_reason = $_REQUEST['da_reject_reason'];
	    $da_approval_timestamp = date('Y-m-d H:i:s');
		
		$rejectBadgeBYDAObj = new User();
		$rejectBadgeBYDA = $rejectBadgeBYDAObj->rejectBadgeBYDA($da_approval_timestamp, $da_user_id, $da_reject_reason, $member_badge_id);
		
		if(($rejectBadgeBYDA != 0) || ($rejectBadgeBYDA != "")){
			header('Location: ../approval_member_badges.php?auth=rsb');
			exit;
		} else {
			header('Location: ../approval_member_badges.php?auth=rfb');
			exit;
		}
	}
	
	function rejectBadgeBySuperAdmin(){
	    $member_badge_id = $_REQUEST['member_badge_id'];
	    $state_reject_reason = $_REQUEST['state_reject_reason'];
	    $state_user_id = $_SESSION['user_id'];
	    $state_approval_timestamp = date('Y-m-d H:i:s');
		
		$rejectBadgeBySuperAdminObj = new User();
		$rejectBadgeBySuperAdmin = $rejectBadgeBySuperAdminObj->rejectBadgeBySuperAdmin($state_approval_timestamp, $member_badge_id, $state_reject_reason, $state_user_id);
		
		if(($rejectBadgeBySuperAdmin != 0) || ($rejectBadgeBySuperAdmin != "")){
			header('Location: ../approval_member_badges.php?auth=rsb');
			exit;
		} else {
			header('Location: ../approval_member_badges.php?auth=rfb');
			exit;
		}
	}
	
	function rejectAchievementBYLA(){
	    $la_reject_reason = $_REQUEST['la_reject_reason'];
	    $member_achievement_id = $_REQUEST['member_achievement_id'];
	    $la_user_id = $_SESSION['user_id'];
		
		$rejectBadgeBYLAObj = new User();
		$rejectAchievementBYLA = $rejectBadgeBYLAObj->rejectAchievementBYLA($member_achievement_id, $la_user_id, $la_reject_reason);
		
		if(($rejectAchievementBYLA != 0) || ($rejectAchievementBYLA != "")){
			header('Location: ../dashboard.php?auth=ras');
			exit;
		} else {
			header('Location: ../dashboard.php?auth=raf');
			exit;
		}
	}
	
	function rejectAchievementBySuperAdmin(){
	    $member_achievement_id = $_REQUEST['member_achievement_id'];
	    $state_reject_reason = $_REQUEST['state_reject_reason'];
	    $state_user_id = $_SESSION['user_id'];
		
		$rejectAchievementBySuperAdminObj = new User();
		$rejectAchievementBySuperAdmin = $rejectAchievementBySuperAdminObj->rejectAchievementBySuperAdmin($member_achievement_id, $state_reject_reason, $state_user_id);
		
		if(($rejectAchievementBySuperAdmin != 0) || ($rejectAchievementBySuperAdmin != "")){
			header('Location: ../dashboard.php?auth=rsa');
			exit;
		} else {
			header('Location: ../dashboard.php?auth=rfa');
			exit;
		}
	}
	
	function updateApprovalExamByDistrictAssociation(){
	    $member_exam_approval_id  = $_REQUEST['member_exam_approval_id'];
	    $da_user_id  = $_SESSION['user_id'];
	    $da_approval  = 'Approved';
	    $da_approval_timestamp = date('Y-m-d H:i:s');
		
		$updateApprovalExamByDistrictAssociationObj = new User();	
		$updateApprovalExamByDistrictAssociation = $updateApprovalExamByDistrictAssociationObj->updateApprovalExamByDistrictAssociation($da_user_id,  $member_exam_approval_id, $da_approval, $da_approval_timestamp);
		
		if(($updateApprovalExamByDistrictAssociation != 0) || ($updateApprovalExamByDistrictAssociation != "")){
			header('Location: ../approval_member_exam.php?auth=ss');
			exit;
		} else {
			header('Location:../approval_member_exam.php?auth=sf');
			exit;
		}
	}
	
	function rejectExamofDistrictAssociation(){
	    $member_exam_approval_id = $_REQUEST['member_exam_approval_id'];
	    $da_reject_reason = $_REQUEST['da_reject_reason'];
	    $da_user_id = $_SESSION['user_id'];
	    $da_approval_timestamp = date('Y-m-d H:i:s');
		
		$rejectExamofDistrictAssociationObj = new User();
		$rejectExamofDistrictAssociation = $rejectExamofDistrictAssociationObj->rejectExamofDistrictAssociation($da_approval_timestamp, $da_user_id, $member_exam_approval_id, $da_reject_reason);
		
		if(($rejectExamofDistrictAssociation != 0) || ($rejectExamofDistrictAssociation != "")){
			header('Location: ../approval_member_exam.php?auth=rss');
			exit;
		} else {
			header('Location: ../approval_member_exam.php?auth=rfs');
			exit;
		}
	}
	
	function rejectExamBySuperAdmin(){
	    $member_exam_approval_id = $_REQUEST['member_exam_approval_id'];
	    $state_reject_reason = $_REQUEST['state_reject_reason'];
	    $state_user_id = $_SESSION['user_id'];
	    $state_approval_timestamp = date('Y-m-d H:i:s');
	    
		$rejectExamBySuperAdminObj = new User();
		$rejectExamBySuperAdmin = $rejectExamBySuperAdminObj->rejectExamBySuperAdmin($state_approval_timestamp, $member_exam_approval_id, $state_reject_reason, $state_user_id);
		
		if(($rejectExamBySuperAdmin != 0) || ($rejectExamBySuperAdmin != "")){
			header('Location: ../approval_member_exam.php?auth=rss');
			exit;
		} else {
			header('Location: ../approval_member_exam.php?auth=rsf');
			exit;
		}
	}
	
	function addUnitLeaderMaster(){
	    $school_master_id = $_REQUEST['school_master_id']; 
	    $section = $_REQUEST['section']; 
	    $unit_name = $_REQUEST['unit_name']; 
	    $unit_charter_number = $_REQUEST['unit_charter_number']; 
	    $charter_date = $_REQUEST['charter_date']; 
	    $unit_leader_name = $_REQUEST['unit_leader_name']; 
	    $warrant_number = $_REQUEST['warrant_number']; 
	    $warrant_date = $_REQUEST['warrant_date']; 
	    $contact_number = $_REQUEST['contact_number']; 
	    $whatsup_number = $_REQUEST['whatsup_number']; 
	    $email_id = $_REQUEST['email_id']; 
	    $user_id = $_REQUEST['user_id']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addUnitLeaderMasterObj = new User();
    	$fetchSchoolMasterBYID = $addUnitLeaderMasterObj->fetchSchoolMasterBYID($school_master_id);
    	$district_master_id = $fetchSchoolMasterBYID[0]['district_master_id'];
    	$district_association_master_id = $fetchSchoolMasterBYID[0]['district_association_master_id'];
    	$local_association_master_id = $fetchSchoolMasterBYID[0]['local_association_master_id'];
    
		$addUnitLeaderMaster = $addUnitLeaderMasterObj->addUnitLeaderMaster($district_master_id, $district_association_master_id,$local_association_master_id,$whatsup_number, $email_id, $school_master_id, $section, $unit_name, $unit_charter_number, $charter_date, $unit_leader_name, $warrant_number, $warrant_date, $contact_number, $user_id, $created_date, $status);
		
		if(($addUnitLeaderMaster != 0 ) || ($addUnitLeaderMaster != "")){
			header('Location:../add_unit_leader.php?auth=s');
			exit;
		} else {
			header('Location:../add_unit_leader.php?auth=f');
			exit;
		}
	}
	
	function addExamapproval(){
	    $exam_name = $_REQUEST['exam_name'];
	    $member_type = $_REQUEST['member_type'];
	    $member_details_id = $_REQUEST['member_details_id'];
	    $achievement_master_id = $_REQUEST['achievement_master_id'];
	    $achievement_active = 'not_active';
	    $user_id = $_SESSION['user_id'];
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
		$addExamapprovalObj = new User();
		$addExamapproval = $addExamapprovalObj->addExamapproval($member_details_id, $exam_name, $user_id, $created_date, $status);
	
		$member_exam_approval_id = $addExamapproval;
		
		if(($addExamapproval != 0) || ($addExamapproval != "")){
		    $addMemberAchievement = $addExamapprovalObj->addMemberAchievement($achievement_active, $member_details_id, $achievement_master_id, $user_id, $created_date, $status);
    		$member_achievement_id = $addMemberAchievement;
    		
    		$updateMemberAchievementBYExamID = $addExamapprovalObj->updateMemberAchievementBYExamID($member_details_id, $member_achievement_id);
		    
			header("Location: ../edit_exam_status.php?exam_name=$exam_name&member_type=$member_type&auth=s");
			exit;
		} else {
			header("Location: ../edit_exam_status.php?exam_name=$exam_name&member_type=$member_type&auth=f");
			exit;
		}
	}
	
	
	function addBadge(){
	    $badge_name = $_REQUEST['badge_name']; 
	    $badge_description = $_REQUEST['badge_description']; 
	    $badge_sector = $_REQUEST['badge_sector']; 
	    if($_FILES['badge_image_path']['name']) {
				$addfiles = explode(".",basename($_FILES['badge_image_path']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../assets/images/badges/scout/'.$newaddfiles;
				$file_name = $_FILES["badge_image_path"]["name"];
				$extension = end((explode(".", $file_name)));
				$badge_image_path = $newaddfiles;
				move_uploaded_file($_FILES['badge_image_path']['tmp_name'], $afterCompress);
		}
	    $user_id = $_REQUEST['user_id']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addBadgeObj = new User();
		$addBadge = $addBadgeObj->addBadge($badge_name, $badge_description, $badge_sector, $badge_image_path, $user_id, $created_date, $status);
		
		if(($addBadge != 0 ) || ($addBadge != "")){
			header('Location:../add_badge.php?auth=s');
			exit;
		} else {
			header('Location:../add_badge.php?auth=f');
			exit;
		}
	}
	
	function addAchievement(){
	    $achievement_name = $_REQUEST['achievement_name']; 
	    $achievement_description = $_REQUEST['achievement_description']; 
	    $achievement_sector = $_REQUEST['achievement_sector']; 
	    $achievement_tenure = $_REQUEST['achievement_tenure']; 
	    if($_FILES['achievement_image_path']['name']) {
				$addfiles = explode(".",basename($_FILES['achievement_image_path']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../assets/images/achievement/'.$newaddfiles;
				$file_name = $_FILES["achievement_image_path"]["name"];
				$extension = end((explode(".", $file_name)));
				$achievement_image_path = $newaddfiles;
				move_uploaded_file($_FILES['achievement_image_path']['tmp_name'], $afterCompress);
		}
	    $user_id = $_REQUEST['user_id']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addAchievementObj = new User();
		$addAchievement = $addAchievementObj->addAchievement($achievement_name, $achievement_description, $achievement_image_path, $achievement_tenure, $achievement_sector, $user_id, $created_date, $status);
		
		if(($addAchievement != 0 ) || ($addAchievement != "")){
			header('Location:../add_achievement.php?auth=s');
			exit;
		} else {
			header('Location:../add_achievement.php?auth=f');
			exit;
		}
	}
	
	function addgroup(){
	    $state_master_id = $_REQUEST['state_master_id']; 
	    $district_association_master_id = $_REQUEST['district_association_master_id']; 
	    $local_association_master_id = $_REQUEST['local_association_master_id'];
	    $district_master_id = $_REQUEST['district_master_id'];  
	    $taluka = $_REQUEST['taluka'];  
	    $area_of_group = $_REQUEST['area_of_group'];  
	    $group_type = $_REQUEST['group_type'];  
	    $group_name = $_REQUEST['group_name'];  
	    $group_charter_no = $_REQUEST['group_charter_no'];  
	    $group_charter_date = $_REQUEST['group_charter_date'];  
	    $group_email = $_REQUEST['group_email'];  
	    $group_address = $_REQUEST['group_address'];  
	    $pin = $_REQUEST['pin'];  
	    $contact_number = $_REQUEST['contact_number'];  
	    $whatup_no = $_REQUEST['whatup_no'];  
	    $school_master_id = $_REQUEST['school_master_id'];  
	    $institution_type_name = $_REQUEST['institution_type_name'];  
	    $school_address = $_REQUEST['school_address'];  
	    $education_level_name = $_REQUEST['education_level_name'];  
	    $education_system_name = $_REQUEST['education_system_name'];  
	    $user_id = $_REQUEST['user_id']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addgroupObj = new User();
		$addgroup = $addgroupObj->addgroup($state_master_id, $district_association_master_id, $district_master_id, $local_association_master_id, $taluka, $area_of_group, $group_type, $group_name, $group_charter_no, $group_charter_date, $group_email, $group_address, $pin, $contact_number, $whatup_no, $school_master_id, $institution_type_name, $school_address, $education_level_name, $education_system_name, $user_id, $created_date, $status);
		
		if(($addgroup != 0 ) || ($addgroup != "")){
			header('Location:../add_group.php?auth=s');
			exit;
		} else {
			header('Location:../add_group.php?auth=f');
			exit;
		}
	}
	
	function addEducationType(){
	    $education_type = $_REQUEST['education_type']; 
	    $name = $_REQUEST['name']; 
	    $description = $_REQUEST['description']; 
	    $user_id = $_SESSION['user_id']; 
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
    	$addEducationTypeObj = new User();
		$addEducationType = $addEducationTypeObj->addEducationType($education_type, $name, $description, $user_id, $created_date, $status);
		
		if(($addEducationType != 0 ) || ($addEducationType != "")){
			header('Location:../add_education_type_master.php?auth=s');
			exit;
		} else {
			header('Location:../add_education_type_master.php?auth=f');
			exit;
		}
	}
	
	function uploadCertificate(){
	    
	    $certificate_master_id = $_REQUEST['certificate_master_id'];
	    $certificate_name = $_REQUEST['certificate_name'];
	    $awarded_by = $_REQUEST['awarded_by'];
	    $received_date = $_REQUEST['received_date'];
	    $received_time = $_REQUEST['received_time'];
	    $member_details_id = $_REQUEST['member_details_id'];
	    
	     if($_FILES['upload_certificate']['name']) {
				$addfiles = explode(".",basename($_FILES['upload_certificate']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../upload_certificate/'.$newaddfiles;
				$file_name = $_FILES["upload_certificate"]["name"];
				$extension = end((explode(".", $file_name)));
				$upload_certificate = $newaddfiles;
				move_uploaded_file($_FILES['upload_certificate']['tmp_name'], $afterCompress);
		}
		
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
			$adduploadCertificateObj = new User();	
			$adduploadCertificate = $adduploadCertificateObj->adduploadCertificate($certificate_master_id, $member_details_id, $certificate_name, $awarded_by, $received_date, $received_time, $upload_certificate, $created_date, $status);
		if(($adduploadCertificate != 0 ) || ($adduploadCertificate != "")){
			header('Location:../add_member_certificate.php?auth=s');
			exit;
		} else {
			header('Location:../add_member_certificate.php?auth=f');
			exit;
		}
	}
	
	function addCertificate(){
	    $certificate_name = $_REQUEST['certificate_name'];
	    $certificate_badges = $_REQUEST['certificate_badges'];
	    $user_id = $_SESSION['user_id'];
	    
	     if($_FILES['document_file']['name']) {
				$addfiles = explode(".",basename($_FILES['document_file']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../document_file/'.$newaddfiles;
				$file_name = $_FILES["document_file"]["name"];
				$extension = end((explode(".", $file_name)));
				$document_file = $newaddfiles;
				move_uploaded_file($_FILES['document_file']['tmp_name'], $afterCompress);
		}
		
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
		$addCertificateObj = new User();	
		$addCertificate = $addCertificateObj->addCertificate($certificate_name, $user_id, $certificate_badges, $document_file, $created_date, $status);
		if(($addCertificate != 0 ) || ($addCertificate != "")){
			header('Location:../add_certificate.php?auth=s');
			exit;
		} else {
			header('Location:../add_certificate.php?auth=f');
			exit;
		}
	}
	
	function addLocalAssociation(){
	    $role = $_SESSION['role'];
	    $state_master_id = $_REQUEST['state_master_id']; 
	    $district_association_master_id = $_REQUEST['district_association_master_id']; 
	    $local_association_name = $_REQUEST['local_association_name'];
	    $local_association_code = $_REQUEST['local_association_code'];
	    $local_association_charter_number = $_REQUEST['local_association_charter_number'];
	    $local_association_office_number = $_REQUEST['local_association_office_number'];
	    $local_association_mobile_number = $_REQUEST['local_association_mobile_number'];
	    $local_association_email_id = $_REQUEST['local_association_email_id'];
	    $local_association_secretary = $_REQUEST['local_association_secretary'];
	    $local_association_address = $_REQUEST['local_association_address'];
	    $local_association_whatups_number = $_REQUEST['local_association_whatups_number'];
	    $user_id = $_REQUEST['user_id'];
	    $created_date = date('Y-m-d H:i:s');
	    if($role == 'super_admin'){
	     $status ="yes";   
	    }else{
	     $status ="no";   
	    }
		
			$addLocalAssociationObj = new User();
			$fetchLocalAssociationIDByMobileNumber = $addLocalAssociationObj->fetchLocalAssociationIDByMobileNumber($local_association_mobile_number);
			if(count($fetchLocalAssociationIDByMobileNumber)>0){
			  header('Location:../add_local_association.php?auth=d');
			   exit;  
			}
			$fetchDistrictAssociationID = $addLocalAssociationObj->fetchDistrictAssociationID($district_association_master_id);
			$district_master_id = $fetchDistrictAssociationID[0]['district_master_id'];
			if($role == 'super_admin'){
			    $state_approval = 'Approved';
			    $state_user_id = 1;
			    $state_approval_timestamp = date('Y-m-d H:i:s');
			    $addLocalAssociation = $addLocalAssociationObj->addLocalAssociationBYSuperAdmin($state_approval, $state_user_id, $state_approval_timestamp, $local_association_whatups_number, $state_master_id, $user_id, $district_master_id, $district_association_master_id, $local_association_name, $local_association_code, $local_association_charter_number, $local_association_office_number, $local_association_mobile_number, $local_association_email_id, $local_association_secretary, $local_association_address, $created_date, $status);   
			}else{
			   $addLocalAssociation = $addLocalAssociationObj->addLocalAssociation($local_association_whatups_number, $state_master_id, $user_id, $district_master_id, $district_association_master_id, $local_association_name, $local_association_code, $local_association_charter_number, $local_association_office_number, $local_association_mobile_number, $local_association_email_id, $local_association_secretary, $local_association_address, $created_date, $status); 
			}
			    
			$member_details_id = $addLocalAssociation;
		if(($addLocalAssociation != 0 ) || ($addLocalAssociation != "")){
		    $local_role = 'local_association';
		    $password = md5(123456);
		    if($role == 'super_admin'){
		        $status_local ='yes'; 
		    }else{
		       $status_local ='no';  
		    }
		   
		    $addLocalMemberUser = $addLocalAssociationObj->addLocalMemberUser($member_details_id, $local_role, $local_association_name, $password, $local_association_mobile_number, $local_association_email_id, $created_date, $status_local);
			header('Location:../add_local_association.php?auth=s');
			exit;
		} else {
			header('Location:../add_local_association.php?auth=f');
			exit;
		}
	}
	
	function ApproveMemberUser(){
	    $member_details_id = $_REQUEST['member_details_id'];
	    $fetchMemberBYIDObj = new User();
	    $fetchMemberBYIDForApproval = $fetchMemberBYIDObj->fetchMemberBYIDForApproval($member_details_id);
	    $user_name = $fetchMemberBYIDForApproval[0]['member_name'];
	    $mobile_no = $fetchMemberBYIDForApproval[0]['mobile_number'];
	    $email_id = $fetchMemberBYIDForApproval[0]['email_id'];
	    $password = md5(123456);
	    $role = 'member';
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
			$addUserObj = new User();	
			$addUser = $addUserObj->addUser($member_details_id, $role, $user_name, $password, $mobile_no, $email_id, $created_date, $status);
		if(($addUser != 0 ) || ($addUser != "")){
		    $updateMemberStatus = $addUserObj->updateMemberStatus($member_details_id,$status);
			header('Location:../dashboard.php?auth=ms');
			exit;
		} else {
			header('Location:../dashboard.php?auth=mf');
			exit;
		}
	}
	
	function addExistingMember(){
	    $nation_member_id = $_REQUEST['nation_member_id']; 
	    $district_association = $_REQUEST['district_association']; 
	    $local_association_master_id = $_REQUEST['local_association_master_id'];
	    $doj = $_REQUEST['doj'];
	    $member_name = $_REQUEST['member_name'];
	    $father_name = $_REQUEST['father_name'];
	    $mother_name = $_REQUEST['mother_name'];
	    $mobile_number = $_REQUEST['mobile_number'];
	    $whatsup_number = $_REQUEST['whatsup_number'];
	    $email_id = $_REQUEST['email_id'];
	    $group_type = $_REQUEST['group_type'];
	    $gender = $_REQUEST['gender'];
	    $dob = $_REQUEST['dob'];
	    $present_advancement = $_REQUEST['present_advancement'];
	    $member_type = $_REQUEST['present_advancement'];
	    $sats_number = $_REQUEST['sats_number'];
	    $state_master_id = $_REQUEST['state_master_id'];
	    $district_master_id = $_REQUEST['district_master_id'];
	    $address_communication = $_REQUEST['address_communication'];
	    $postal_zip_code = $_REQUEST['postal_zip_code'];
	    $school_master_id = $_REQUEST['school_master_id'];
	    $school_name = $_REQUEST['school_name'];
	    $member_info = 'existing';
	    $country = $_REQUEST['country'];
	    $user_id = $_SESSION['user_id'];
	    $aadhar_no = $_REQUEST['aadhar_no'];
	    $last_three = substr($aadhar_no, -3);
	    
	    $state_member_id = 'BSGKA2025'.$last_three;
	    
	    if($_FILES['valid_id_card']['name']) {
				$addfiles = explode(".",basename($_FILES['valid_id_card']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/idcard/'.$newaddfiles;
				$file_name = $_FILES["valid_id_card"]["name"];
				$extension = end((explode(".", $file_name)));
				$valid_id_card = $newaddfiles;
				move_uploaded_file($_FILES['valid_id_card']['tmp_name'], $afterCompress);
		}
	    if($_FILES['passport_photo']['name']) {
				$addfiles = explode(".",basename($_FILES['passport_photo']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/passport_photo/'.$newaddfiles;
				$file_name = $_FILES["passport_photo"]["name"];
				$extension = end((explode(".", $file_name)));
				$passport_photo = $newaddfiles;
				move_uploaded_file($_FILES['passport_photo']['tmp_name'], $afterCompress);
		}
	    
	    
	    $class = $_REQUEST['class'];
	    $social_media = $_REQUEST['social_media'];
	    $unit_name = $_REQUEST['unit_name'];
	    $unit_leader_name = $_REQUEST['unit_leader_name'];
	    $refference_by = $_REQUEST['refference_by'];
	    $blood_group = $_REQUEST['blood_group'];
	    $school_approval = 'Not Approved';
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
			$addExistingMemberObj = new User();	
			$fetchStudentBYContactNumber = $addExistingMemberObj->fetchMemberRegisterationBYContactNumber($mobile_number);
			if(count($fetchStudentBYContactNumber) > 0){
			   header('Location:../../register.php?auth=d');
			   exit; 
			}
			$addExistingMember = $addExistingMemberObj->addExistingMember($aadhar_no, $nation_member_id, $state_member_id, $school_master_id, $school_name, $whatsup_number, $blood_group, $school_approval, $passport_photo ,$member_info , $mobile_number , $gender, $district_association, $local_association_master_id, $doj, $member_name, $father_name, $mother_name, $email_id, $group_type, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $unit_name, $unit_leader_name, $refference_by, $member_type, $created_date, $user_id, $status);
		if(($addExistingMember != 0 ) || ($addExistingMember != "")){
		    $member_registration_details_id = $addExistingMember;
		    $fetchMemberBYIDForApproval = $addExistingMemberObj->fetchMemberRegistrationBYIDForApproval($member_registration_details_id);
		    
    	    $user_name = $fetchMemberBYIDForApproval[0]['member_name'];
    	    $mobile_no = $fetchMemberBYIDForApproval[0]['mobile_number'];
    	    $email_id = $fetchMemberBYIDForApproval[0]['email_id'];
    	    $password = md5(123456);
    	    $role = 'member';
    	    $status_member ="no";
		    $addUser = $addExistingMemberObj->addMemberResgistrationUser($role, $user_name, $password, $mobile_no, $email_id, $created_date, $status_member);
		    $user_id = $addUser;
		    if(($addUser != 0 ) || ($addUser != "")){
		       $updateUser = $addExistingMemberObj->updateMemberRestrationUser($member_registration_details_id,$user_id); 
		    } 
			header("Location:../../register_success.php?auth=s&member_registration_details_id=$member_registration_details_id");
			exit;
		} else {
			header('Location:../../register.php?auth=f');
			exit;
		}
	}
	
	function addStudent(){
        $role = $_SESSION['role'];
	    
	    if($role == 'school'){
	        $district_association = $_REQUEST['district_association']; 
    	    $local_association_master_id = $_REQUEST['local_association_master_id'];
    	    $district_master_id = $_REQUEST['district_master_id'];
	    }else{
            $district_association = $_REQUEST['district_association_master_id']; 
            $local_association_master_id = $_REQUEST['local_association_id'];
            $district_master_id = $_REQUEST['district_id']; 
	    }
	    $nation_member_id = $_REQUEST['nation_member_id']; 
	    $doj = $_REQUEST['doj'];
	    $member_name = $_REQUEST['member_name'];
	    $father_name = $_REQUEST['father_name'];
	    $mother_name = $_REQUEST['mother_name'];
	    $mobile_number = $_REQUEST['mobile_number'];
	    $whatsup_number = $_REQUEST['whatsup_number'];
	    $email_id = $_REQUEST['email_id'];
	    $group_type = $_REQUEST['group_type'];
	    $gender = $_REQUEST['gender'];
	    $dob = $_REQUEST['dob'];
	    $present_advancement = $_REQUEST['present_advancement'];
	    $member_type = $_REQUEST['present_advancement'];
	    $sats_number = $_REQUEST['sats_number'];
	    $school_master_id = $_REQUEST['school_master_id'];
	    $school_name = $_REQUEST['school_name'];
	    $address_communication = $_REQUEST['address_communication'];
	    $state_master_id = $_REQUEST['state_master_id'];
	    $postal_zip_code = $_REQUEST['postal_zip_code'];
	    $member_info = 'existing';
	    $country = $_REQUEST['country'];
	    $user_id = $_SESSION['user_id'];
	    
	    $aadhar_no = $_REQUEST['aadhar_no'];
	    $last_three = substr($aadhar_no, -3);
	    
	    $state_member_id = 'BSGKA2025'.$last_three;
	    
	    if($_FILES['valid_id_card']['name']) {
				$addfiles = explode(".",basename($_FILES['valid_id_card']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/idcard/'.$newaddfiles;
				$file_name = $_FILES["valid_id_card"]["name"];
				$extension = end((explode(".", $file_name)));
				$valid_id_card = $newaddfiles;
				move_uploaded_file($_FILES['valid_id_card']['tmp_name'], $afterCompress);
		}
	    if($_FILES['passport_photo']['name']) {
				$addfiles = explode(".",basename($_FILES['passport_photo']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/passport_photo/'.$newaddfiles;
				$file_name = $_FILES["passport_photo"]["name"];
				$extension = end((explode(".", $file_name)));
				$passport_photo = $newaddfiles;
				move_uploaded_file($_FILES['passport_photo']['tmp_name'], $afterCompress);
		}
	    
	    
	    $class = $_REQUEST['class'];
	    $social_media = $_REQUEST['social_media'];
	    $unit_name = $_REQUEST['unit_name'];
	    $unit_leader_name = $_REQUEST['unit_leader_name'];
	    $refference_by = $_REQUEST['refference_by'];
	    $blood_group = $_REQUEST['blood_group'];
	    $member_status = 'active';
	    $created_date = date('Y-m-d H:i:s');
	    
	    if($role == 'super_admin'){
	      $status ="yes";  
	    }else{
	       $status ="no";   
	    }
		
			$addExistingMemberObj = new User();	
			$fetchStudentBYContactNumber = $addExistingMemberObj->fetchStudentBYContactNumber($mobile_number);
			if(count($fetchStudentBYContactNumber) > 0){
			   header('Location:../add_student_master.php?auth=d');
			   exit; 
			}
			if($role == 'super_admin'){
			    $fetchUserBYLocalAssociationBYID = $addExistingMemberObj->fetchUserBYLocalAssociationBYID($local_association_master_id);
			    $la_user_id = $fetchUserBYLocalAssociationBYID[0]['user_id'];
			    $fetchUserByDistrictAssociationID = $addExistingMemberObj->fetchUserByDistrictAssociationID($district_association);
			    $da_user_id = $fetchUserByDistrictAssociationID[0]['user_id'];
			    $state_user_id = 1;
			    $la_approval = $da_approval = $state_approval = 'Approved';
			    $la_approval_timestamp = $da_approval_timestamp = $state_approval_timestamp = date('Y-m-d H:i:s');
			    $addMemberdetails = $addExistingMemberObj->addMemberdetailsBYSuperAdmin($la_user_id, $da_user_id, $state_user_id, $la_approval, $da_approval, $state_approval, $la_approval_timestamp, $da_approval_timestamp, $state_approval_timestamp, $member_registration_details_id, $aadhar_no, $nation_member_id, $state_member_id, $school_master_id, $school_name, $whatsup_number, $blood_group, $passport_photo ,$member_info , $mobile_number , $gender, $district_association, $local_association_master_id, $doj, $member_name, $father_name, $mother_name, $email_id, $group_type, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $unit_name, $unit_leader_name, $refference_by, $member_type, $created_date, $user_id, $status);    
			}else{
			    $addMemberdetails = $addExistingMemberObj->addMemberdetails($member_registration_details_id, $aadhar_no, $nation_member_id, $state_member_id, $school_master_id, $school_name, $whatsup_number, $blood_group, $passport_photo ,$member_info , $mobile_number , $gender, $district_association, $local_association_master_id, $doj, $member_name, $father_name, $mother_name, $email_id, $group_type, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $unit_name, $unit_leader_name, $refference_by, $member_type, $created_date, $user_id, $status);   
			}
			    
		if(($addMemberdetails != 0 ) || ($addMemberdetails != "")){
		    $member_details_id = $addMemberdetails;
		    if($role == 'super_admin'){
		        $fetchMemberBYIDForApproval = $addExistingMemberObj->fetchMemberBYIDApprovalSuperAdmin($member_details_id);
		    }else{
		        $fetchMemberBYIDForApproval = $addExistingMemberObj->fetchMemberBYIDForApproval($member_details_id);
		    }
		    
		    
    	    $user_name = $fetchMemberBYIDForApproval[0]['member_name'];
    	    $mobile_no = $fetchMemberBYIDForApproval[0]['mobile_number'];
    	    $email_id = $fetchMemberBYIDForApproval[0]['email_id'];
    	    $password = md5(123456);
    	    $student_role = 'member';
    	    $created_date = date('Y-m-d H:i:s');
		    $addUser = $addExistingMemberObj->addUser($member_details_id, $student_role, $user_name, $password, $mobile_no, $email_id, $created_date, $status);
		
			header("Location:../add_student_master.php?auth=s");
			exit;
		} else {
			header('Location:../add_student_master.php?auth=f');
			exit;
		}	    
	    
	}
	
	function addNewMember(){
	    $district_association = $_REQUEST['district_association']; 
	    $mobile_number = $_REQUEST['mobile_number'];
	    $member_name = $_REQUEST['member_name'];
	    $father_name = $_REQUEST['father_name'];
	    $mother_name = $_REQUEST['mother_name'];
	    $email_id = $_REQUEST['email_id'];
	    $member_type = $_REQUEST['present_advancement'];
	    $gender = $_REQUEST['gender'];
	    $dob = $_REQUEST['dob'];
	    $present_advancement = $_REQUEST['present_advancement'];
	    $sats_number = $_REQUEST['sats_number'];
	    $school_master_id = $_REQUEST['school_master_id'];
	    $school_name = $_REQUEST['school_name'];
	    $address_communication = $_REQUEST['address_communication'];
	    $state_master_id = $_REQUEST['state_master_id'];
	    $district_master_id = $_REQUEST['district_master_id'];
	    $postal_zip_code = $_REQUEST['postal_zip_code'];
	    $country = $_REQUEST['country'];
	    $blood_group = $_REQUEST['blood_group'];
	    $whatsup_number = $_REQUEST['whatsup_number'];
	    
	    if($_FILES['valid_id_card']['name']) {
				$addfiles = explode(".",basename($_FILES['valid_id_card']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/idcard/'.$newaddfiles;
				$file_name = $_FILES["valid_id_card"]["name"];
				$extension = end((explode(".", $file_name)));
				$valid_id_card = $newaddfiles;
				move_uploaded_file($_FILES['valid_id_card']['tmp_name'], $afterCompress);
		}
		
		if($_FILES['passport_photo']['name']) {
				$addfiles = explode(".",basename($_FILES['passport_photo']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/passport_photo/'.$newaddfiles;
				$file_name = $_FILES["passport_photo"]["name"];
				$extension = end((explode(".", $file_name)));
				$passport_photo = $newaddfiles;
				move_uploaded_file($_FILES['passport_photo']['tmp_name'], $afterCompress);
		}
	    
	    
	    $class = $_REQUEST['class'];
	    $social_media = $_REQUEST['social_media'];
	    $member_status = 'active';
	    $member_info = 'new';
	    $created_date = date('Y-m-d H:i:s');
		$status ="no";
			$addNewMemberObj = new User();	
			$fetchStudentBYContactNumber = $addNewMemberObj->fetchStudentBYContactNumber($mobile_number);
			if(count($fetchStudentBYContactNumber) > 0){
			   header('Location:../../register.php?auth=d');
			   exit; 
			}
			$addNewMember = $addNewMemberObj->addNewMember($school_master_id,$school_name,$whatsup_number,$blood_group,$member_status,$passport_photo, $member_info, $mobile_number , $gender, $district_association,$member_name, $father_name, $mother_name, $email_id, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $member_type, $created_date, $user_id, $status);
		if(($addNewMember != 0 ) || ($addNewMember != "")){
			$member_details_id = $addNewMember;
		    $fetchMemberBYIDForApproval = $addNewMemberObj->fetchMemberBYIDForApproval($member_details_id);
		    
    	    $user_name = $fetchMemberBYIDForApproval[0]['member_name'];
    	    $mobile_no = $fetchMemberBYIDForApproval[0]['mobile_number'];
    	    $email_id = $fetchMemberBYIDForApproval[0]['email_id'];
    	    $password = md5(123456);
    	    $role = 'member';
    		
		    $addUser = $addNewMemberObj->addUser($member_details_id, $role, $user_name, $password, $mobile_no, $email_id, $created_date, $status);
		    $user_id = $addUser;
		    if(($addUser != 0 ) || ($addUser != "")){
		       $updateUser = $addNewMemberObj->updateUser($member_details_id,$user_id); 
		    }
			header("Location:../../register_success.php?auth=s&member_details_id=$member_details_id");
			exit;
		} else {
			header('Location:../../register.php?auth=f');
			exit;
		}
	}
	
	function addUnitLeader(){
	    $district_association = $_REQUEST['district_association'];
	    $local_association_master = $_REQUEST['local_association_master_id'];
	    $institution_name = str_replace("'","", $_REQUEST['institution_name']);
	    $institution = $_REQUEST['institution'];
	    $title_unit_leader_name = $_REQUEST['title_unit_leader_name'];
	    $unit_leader_name = str_replace("'","", $_REQUEST['unit_leader_name']);
	    $title_father_or_husband_name = $_REQUEST['title_father_or_husband_name'];
	    $father_or_husband_name = $_REQUEST['father_or_husband_name'];
	    $dob = $_REQUEST['dob'];
	    $phone = $_REQUEST['phone'];
	    $email_id = $_REQUEST['email_id'];
	    $gender = $_REQUEST['gender'];
	    $unit_name = str_replace("'","", $_REQUEST['unit_name']);
	    $unit_section = $_REQUEST['unit_section'];
	    $unit_members_strength_member = $_REQUEST['unit_members_strength_member'];
	    $warrant_issued = $_REQUEST['warrant_issued'];
	    $warrant_number = $_REQUEST['warrant_number'];
	    $warrant_date = $_REQUEST['warrant_date'];
	    $unit_charter_number = $_REQUEST['unit_charter_number'];
	    $charter_date = $_REQUEST['charter_date'];
	    $training_course_details = $_REQUEST['training_course_details'];
	    $training_undergone = $_REQUEST['training_undergone'];
	    $basic_training_certificate_number = $_REQUEST['basic_training_certificate_number'];
	    $basic_training_certificate_date = $_REQUEST['basic_training_certificate_date'];
	    $beginners_course_section = $_REQUEST['beginners_course_section'];
	    $beginners_course_certificate_no = $_REQUEST['beginners_course_certificate_no'];
	    $beginners_course_certificate_date = $_REQUEST['beginners_course_certificate_date'];
	    $basic_course_section = $_REQUEST['basic_course_section'];
	    $basic_course_certificate_no = $_REQUEST['basic_course_certificate_no'];
	    $basic_course_certificate_date = $_REQUEST['basic_course_certificate_date'];
	    $advanced_course_section = $_REQUEST['advanced_course_section'];
	    $advanced_course_certificate_no = $_REQUEST['advanced_course_certificate_no'];
	    $advanced_course_certificate_date = $_REQUEST['advanced_course_certificate_date'];
	    $hwd_section = $_REQUEST['hwd_section'];
	    $hwd_certificate_no = $_REQUEST['hwd_certificate_no'];
	    $hwd_certificate_date = $_REQUEST['hwd_certificate_date'];
	    $pre_alt_section = $_REQUEST['pre_alt_section'];
	    $pre_alt_certificate_no = $_REQUEST['pre_alt_certificate_no'];
	    $pre_alt_certificate_date = $_REQUEST['pre_alt_certificate_date'];
	    $asst_leader_trainer_section = $_REQUEST['asst_leader_trainer_section'];
	    $asst_leader_trainer_certificate_no = $_REQUEST['asst_leader_trainer_certificate_no'];
	    $asst_leader_trainer_certificate_date = $_REQUEST['asst_leader_trainer_certificate_date'];
	    $leader_trainer_section = $_REQUEST['leader_trainer_section'];
	    $leader_trainer_certificate_no = $_REQUEST['leader_trainer_certificate_no'];
	    $leader_trainer_certificate_date = $_REQUEST['leader_trainer_certificate_date'];
	    
	    if($_FILES['passport_photo']['name']) {
				$addfiles = explode(".",basename($_FILES['passport_photo']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/passport_photo/'.$newaddfiles;
				$file_name = $_FILES["passport_photo"]["name"];
				$extension = end((explode(".", $file_name)));
				$passport_photo = $newaddfiles;
				move_uploaded_file($_FILES['passport_photo']['tmp_name'], $afterCompress);
		}
	    if($_FILES['basic_training_certificate']['name']) {
				$addfiles = explode(".",basename($_FILES['basic_training_certificate']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/basic_training_certificate/'.$newaddfiles;
				$file_name = $_FILES["basic_training_certificate"]["name"];
				$extension = end((explode(".", $file_name)));
				$basic_training_certificate = $newaddfiles;
				move_uploaded_file($_FILES['basic_training_certificate']['tmp_name'], $afterCompress);
		}
	    if($_FILES['advanced_training_certificate']['name']) {
				$addfiles = explode(".",basename($_FILES['advanced_training_certificate']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/advanced_training_certificate/'.$newaddfiles;
				$file_name = $_FILES["advanced_training_certificate"]["name"];
				$extension = end((explode(".", $file_name)));
				$advanced_training_certificate = $newaddfiles;
				move_uploaded_file($_FILES['advanced_training_certificate']['tmp_name'], $afterCompress);
		}
		if($_FILES['HWD_training_certificate']['name']) {
				$addfiles = explode(".",basename($_FILES['HWD_training_certificate']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/hwd_training_certificate/'.$newaddfiles;
				$file_name = $_FILES["HWD_training_certificate"]["name"];
				$extension = end((explode(".", $file_name)));
				$HWD_training_certificate = $newaddfiles;
				move_uploaded_file($_FILES['HWD_training_certificate']['tmp_name'], $afterCompress);
		}
	    if($_FILES['warrant']['name']) {
				$addfiles = explode(".",basename($_FILES['warrant']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/warrant/'.$newaddfiles;
				$file_name = $_FILES["warrant"]["name"];
				$extension = end((explode(".", $file_name)));
				$warrant = $newaddfiles;
				move_uploaded_file($_FILES['warrant']['tmp_name'], $afterCompress);
		}
		if($_FILES['charter']['name']) {
				$addfiles = explode(".",basename($_FILES['charter']['name']));
				$newaddfiles = date('Ymdhis').rand(0,999).".".$addfiles[1];
				$afterCompress = '../../document/charter/'.$newaddfiles;
				$file_name = $_FILES["charter"]["name"];
				$extension = end((explode(".", $file_name)));
				$charter = $newaddfiles;
				move_uploaded_file($_FILES['charter']['tmp_name'], $afterCompress);
		}
	    $bank_account_name = $_REQUEST['bank_account_name'];
	    $bank_account_number = $_REQUEST['bank_account_number'];
	    $ifs_code = $_REQUEST['ifs_code'];
	    $branch_address = str_replace("'","", $_REQUEST['branch_address']);
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
			$addUnitLeaderObj = new User();	
			$addUnitLeader = $addUnitLeaderObj->addUnitLeader($dob, $district_association ,$local_association_master, $institution_name, $institution, $title_unit_leader_name, $unit_leader_name, $title_father_or_husband_name, $father_or_husband_name, $phone, $email_id, $gender, $unit_name, $unit_section, $unit_members_strength_member, $warrant_issued, $warrant_number, $warrant_date, $unit_charter_number, $charter_date, $training_course_details, $training_undergone, $basic_training_certificate_number, $basic_training_certificate_date, $beginners_course_section, $beginners_course_certificate_no, $beginners_course_certificate_date, $basic_course_section, $basic_course_certificate_no, $basic_course_certificate_date, $advanced_course_section, $advanced_course_certificate_no, $advanced_course_certificate_date, $hwd_section, $hwd_certificate_no, $hwd_certificate_date, $pre_alt_section, $pre_alt_certificate_no, $pre_alt_certificate_date, $asst_leader_trainer_section, $asst_leader_trainer_certificate_no, $asst_leader_trainer_certificate_date, $leader_trainer_section, $leader_trainer_certificate_no, $leader_trainer_certificate_date, $passport_photo, $basic_training_certificate, $advanced_training_certificate, $HWD_training_certificate, $warrant, $charter, $bank_account_name, $bank_account_number, $ifs_code, $branch_address, $created_date, $status);
		if(($addUnitLeader != 0 ) || ($addUnitLeader != "")){
			$unit_leader_details_id = $addUnitLeader;
			header("Location:../../register_success.php?auth=s&$unit_leader_details_id=$member_details_id");
			exit;
		} else {
			header('Location:../../register.php?auth=f');
			exit;
		}
	}
	
    function addInternalMessage(){
		$to_user_id = $_REQUEST['to_user_id'];
		$subject = $_REQUEST['subject'];
		$message = $_REQUEST['message'];
		$from_user_id = $_SESSION['user_id'];
		$raw_id = date('Y-m-d H:i:s');
		$chat_unique_id = str_shuffle($raw_id);
		$chat_unique_id = preg_replace("/[^0-9]/", "", $chat_unique_id);
		$created_date = date('Y-m-d H:i:s');
		$read_status ="no"; 
		$status ="yes";
		$addInternalMessageObj = new User();
		
		$addInternalMessage = $addInternalMessageObj->addInternalMessage($from_user_id, $to_user_id, $subject, $message, $chat_unique_id, $created_date, $read_status, $status);
		    
		$count = count($_FILES['attachment_file']['name']);
		for($j=0;$j<$count;$j++){
		    if($_FILES['attachment_file']['name'][$i] != ''){
    			$addfiles = basename($_FILES['attachment_file']['name'][$j]);
    			$newaddfiles = $addfiles;
    			$afterCompress = '../attachment_file/'.$newaddfiles;
    			$file_name = $_FILES["attachment_file"]["name"][$j];
    			$extension = end((explode(".", $file_name)));
    			$attachment_file = $newaddfiles;
    			move_uploaded_file($_FILES['attachment_file']['tmp_name'][$j], $afterCompress);
    			$addMessageDocument = $addInternalMessageObj->addMessageDocument($addInternalMessage ,$chat_unique_id, $attachment_file);
		    }
		}
		
		if(($addInternalMessage !=0 ) || ($addInternalMessage != "")){
			header('Location:../add_mail.php?auth=s');
			exit;
		} else {
			header('Location:../add_mail.php?auth=f');
			exit;
		}
	}
	
	function readMessage(){
		$internal_messages_id = $_REQUEST['internal_messages_id'];
		$user_id = $_SESSION['user_id'];
		$created_date = date('Y-m-d H:i:s');
		$is_active = "yes";
		
		$readMessageObj = new User();
		$fetchMessage = $readMessageObj->fetchInternalMessageById($internal_messages_id);
		
		if($fetchMessage[0]['to_user_id'] == $user_id){
		    $readMessage = $readMessageObj->readMessage($internal_messages_id);
		    header("Location:../add_read_mail.php?internal_messages_id=$internal_messages_id");
			exit; 
		} elseif($fetchMessage[0]['to_user_id'] != $user_id){
		    header("Location:../add_read_mail.php?internal_messages_id=$internal_messages_id");
			exit;
		} else {
		    $readMessage = $readMessageObj->readMessage($internal_messages_id);
		    header("Location:../add_read_mail.php?internal_messages_id=$internal_messages_id");
			exit;
		}
	
	}
	
	function deleteState(){
		$state_master_id = $_REQUEST['state_master_id'];
		$status = "no"; 
		
		$deleteStateObj = new User();
		$deleteState = $deleteStateObj->deleteState($state_master_id, $status);
			
		if(($deleteState != 0) || ($deleteState != "")){
			header('Location:../view_state.php?auth=ds');
			exit;
		} else {
			header('Location:../view_state.php?auth=df');
			exit;
		}
	}
	
	function rejectMember(){
		$member_details_id = $_REQUEST['member_details_id'];
		$member_reject_reason = $_REQUEST['remarks'];
		$member_status = 'reject';
		
		$rejectMemberObj = new User();
		$rejectMember = $rejectMemberObj->rejectMember($member_details_id, $member_reject_reason, $member_status);
			
		if(($rejectMember != 0) || ($rejectMember != "")){
		    
			header('Location:../approval_member.php?auth=rs');
			exit;
		} else {
			header('Location:../approval_member.php?auth=rf');
			exit;
		}
	}
	
	function deleteSchool(){
		$school_master_id = $_REQUEST['school_master_id'];
		$status = "no"; 
		
		$deleteSchoolObj = new User();
		$deleteSchool = $deleteSchoolObj->deleteSchool($school_master_id, $status);
			
		if(($deleteSchool != 0) || ($deleteSchool != "")){
			header('Location:../view_school.php?auth=ds');
			exit;
		} else {
			header('Location:../view_school.php?auth=df');
			exit;
		}
	}
	
	function deletegroup(){
		$group_master_id = $_REQUEST['group_master_id'];
		$status = "no"; 
		
		$deletegroupObj = new User();
		$deletegroup = $deletegroupObj->deletegroup($group_master_id, $status);
			
		if(($deletegroup != 0) || ($deletegroup != "")){
			header('Location:../view_group.php?auth=ds');
			exit;
		} else {
			header('Location:../view_group.php?auth=df');
			exit;
		}
	}
	
	function deletedistrict(){
    	$district_association_master_id = $_REQUEST['district_association_master_id'];
    	$status = "no"; 
    	
    	$deletedistrictObj = new User();
    	$deletedistrict = $deletedistrictObj->deletedistrict($district_association_master_id, $status);
    		
    	if(($deletedistrict != 0) || ($deletedistrict != "")){
    		header('Location:../view_district.php?auth=ds');
    		exit;
    	} else {
    		header('Location:../view_district.php?auth=df');
    		exit;
    	}
	}
	
	function addReplyMessage(){
		$to_user_id = $_REQUEST['to_user_id'];
		$subject = $_REQUEST['subject'];
		$message = $_REQUEST['message'];
		$chat_unique_id = $_REQUEST['chat_unique_id'];
		$from_user_id = $_SESSION['user_id'];
		$created_date = date('Y-m-d H:i:s');
		$read_status ="no"; 
		$status ="yes"; 
		
		$addInternalMessageObj = new User();
		$addInternalMessage = $addInternalMessageObj->addInternalMessage($from_user_id ,$to_user_id, $subject, $message, $chat_unique_id, $created_date, $read_status, $status);
		
		$count = count($_FILES['attachment_file']['name']);
		for($i=0;$i<$count;$i++){
		    if($_FILES['attachment_file']['name'][$i] != ''){
    			$addfiles = basename($_FILES['attachment_file']['name'][$i]);
    			$newaddfiles = $addfiles;
    			$afterCompress = '../attachment_file/'.$newaddfiles;
    			$file_name = $_FILES["attachment_file"]["name"][$i];
    			$extension = end((explode(".", $file_name)));
    			$attachment_file = $newaddfiles;
    			move_uploaded_file($_FILES['attachment_file']['tmp_name'][$i], $afterCompress);
    			$addMessageDocument = $addInternalMessageObj->addMessageDocument($addInternalMessage ,$chat_unique_id, $attachment_file);
		    }
		}
		
		if(($addInternalMessage !=0 ) || ($addInternalMessage != "")){
			header("Location:../add_read_mail.php?internal_messages_id=$addInternalMessage&auth=s");
			exit;
		} else {
			header("Location:../add_read_mail.php?internal_messages_id=$addInternalMessage&auth=f");
			exit;
		}
	}
	
	function userLoginValidation(){
		$mobile_no = $_REQUEST['mobile_no'];
		$password = md5($_REQUEST['password']);
		
		$userLoginValidationObj = new User();
		$res = $userLoginValidationObj->userLoginValidation($mobile_no, $password);
		
		if(count($res) != 0){
			$_SESSION['user_id'] = $res[0]['user_id'];
			$_SESSION['user_name'] = $res[0]['user_name'];
			$_SESSION['member_details_id'] = $res[0]['member_details_id'];
			$_SESSION['role'] = $res[0]['role'];
			if($res[0]['role'] == 'super_admin' || $res[0]['role'] == 'district_association' || $res[0]['role'] == 'local_association'|| $res[0]['role'] == 'school'){
    			header('Location:../dashboard.php?auth=s');
    			exit;
			} elseif($res[0]['role'] == 'member') {
		    	header('Location:../member_dashboard.php?auth=s');
    			exit;
			}
		} else {
			header('Location:../index.php?auth=f');
			exit;
		}		
	}
		
	/*function addStudent(){
	    $mobile_number = $_REQUEST['mobile_number'];
	    $member_name = $_REQUEST['member_name'];
	    $father_name = $_REQUEST['father_name'];
	    $mother_name = $_REQUEST['mother_name'];
	    $email_id = $_REQUEST['email_id'];
	    $dob = $_REQUEST['dob'];
	    $gender = $_REQUEST['gender'];
	    $present_advancement = $_REQUEST['present_advancement'];
	    $member_type = $present_advancement;
	    $address_communication = $_REQUEST['address_communication'];
	    $school_master_id = $_REQUEST['school_master_id'];
	    $user_id = $_SESSION['user_id'];
	    $created_date = date('Y-m-d H:i:s');
		$status ="no";
		
		$addStudentObj = new User();
		$fetchSchoolMasterBYID = $addStudentObj->fetchSchoolMasterBYID($school_master_id);
		$district_master_id = $fetchSchoolMasterBYID[0]['district_master_id'];
		$district_association = $fetchSchoolMasterBYID[0]['district_association_master_id'];
		$local_association_master_id = $fetchSchoolMasterBYID[0]['local_association_master_id'];
		$state_master_id = 11;
		$addStudent = $addStudentObj->addStudent($state_master_id, $district_master_id, $district_association, $local_association_master_id, $mobile_number, $member_name, $father_name, $mother_name, $email_id, $dob, $gender, $present_advancement, $member_type, $address_communication, $school_master_id, $created_date, $user_id, $status);
        
        if(($addStudent != 0) || ($addStudent != "")){
            header('Location:../add_student_master.php?auth=s');
            exit;
        } else {
            header('Location:../add_student_master.php?auth=f');
            exit;
        }
	}*/
	
	function addUser(){
		$user_name = strtolower($_REQUEST['user_name']);
		$password = md5($_REQUEST['password']);
		$role = $_REQUEST['role'];
		$mobile_no = $_REQUEST['mobile_no'];
		$email_id = $_REQUEST['email_id'];
		$member_details_id = $_REQUEST['member_details_id'];
		$created_date = date('Y-m-d H:i:s');
		$status = "yes";
		
		$addUserObj = new User();
		$addUser = $addUserObj->addUser($member_details_id, $role, $user_name, $password, $mobile_no, $email_id, $created_date, $status);
		
		if(($addUser !=0 ) || ($addUser != "")){
			header("Location:../add_user.php?auth=s");
			exit;
		} else {
			header("Location:../add_user.php?auth=f");
			exit;
		}	
	}
	
	function addSubject(){
		$exam_name = $_REQUEST['exam_name'];
		$achievement_master_id = $_REQUEST['achievement_master_id'];
		$member_type = $_REQUEST['member_type'];
		$user_id = $_SESSION['user_id'];
		$created_date = date('Y-m-d H:i:s');
		$is_active = "yes";
		
		$addSubjectObj = new User();
		$count_group_no = count($_REQUEST['group_no']);
		for($i=0;$i<$count_group_no;$i++){
		    $group_no = $_REQUEST['group_no'];
		    $subject_title = $_REQUEST['subject_title'];
		    $subject_name = $_REQUEST['subject_name'];
		    $subject_type = $_REQUEST['subject_type'];
		    
		    $group_no = $group_no[$i];
		    $subject_title = $subject_title[$i];
		    $subject_name = $subject_name[$i];
		    $subject_type = $subject_type[$i];
		    
		    $addSubject = $addSubjectObj->addSubject($achievement_master_id, $exam_name, $member_type, $group_no, $subject_title, $subject_name, $subject_type, $user_id, $created_date, $is_active);
		}
		
		if(($addSubject != 0) || ($addSubject != "")){
			header('Location:../add_subject.php?auth=s');
			exit;
		} else {
			header('Location:../add_subject.php?auth=f');
			exit;
		}
	}
	
	function updateProfile(){
	    $member_name = $_REQUEST['member_name'];
	    $father_name = $_REQUEST['father_name'];
	    $mother_name = $_REQUEST['mother_name'];
	    $mobile_number = $_REQUEST['mobile_number'];
	    $email_id = $_REQUEST['email_id'];
	    $aadhar_no = $_REQUEST['aadhar_no'];
	    $uid_no = $_REQUEST['uid_no'];
	    $dob = $_REQUEST['dob'];
	    $doj = $_REQUEST['doj'];
	    $date_of_investiture = $_REQUEST['date_of_investiture'];
	    $date_of_leaving = $_REQUEST['date_of_leaving'];
	    $unit_pin = $_REQUEST['unit_pin'];
	    $address_communication = $_REQUEST['address_communication'];
	    $unit_address = $_REQUEST['unit_address'];
	   // $signature_member = $_REQUEST['signature_member'];
	   // $signature_cm = $_REQUEST['signature_cm'];
	   // $signature_fl = $_REQUEST['signature_fl'];
	    $troop_or_company = $_REQUEST['troop_or_company'];
	    $crew_or_team = $_REQUEST['crew_or_team'];
	    $user_id = $_REQUEST['user_id'];
	    $member_details_id = $_REQUEST['member_details_id'];
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
		$updateProfileObj = new User();	
		$fetchMember = $updateProfileObj->fetchMemberDetailsBYID($member_details_id);
		
		$target_dir = '../signature/';
	    $signature_member = $_FILES['signature_member']['tmp_name'];
		if($signature_member != ''){
    		$name = basename($_FILES["signature_member"]["name"]);
    		$newaddfiles = date('Ymdhis').rand(0,999).$name;
    	    if (move_uploaded_file($signature_member, $target_dir . "/" . $newaddfiles)) {
    			$signature_member = $newaddfiles;
    		}
		} else {
		    $signature_member = $fetchMember[0]['signature_member'];
		}
		
	    $signature_cm = $_FILES['signature_cm']['tmp_name'];
	    if($signature_cm != ''){
    		$name = basename($_FILES["signature_cm"]["name"]);
    		$newaddfiles = date('Ymdhis').rand(0,999).$name;
    	    if (move_uploaded_file($signature_cm, $target_dir . "/" . $newaddfiles)) {
    			$signature_cm = $newaddfiles;
    		}
	    } else {
		    $signature_cm = $fetchMember[0]['signature_cm'];
		}
		
	    $signature_fl = $_FILES['signature_fl']['tmp_name'];
	    if($signature_fl != ''){
    		$name = basename($_FILES["signature_fl"]["name"]);
    		$newaddfiles = date('Ymdhis').rand(0,999).$name;
    	    if (move_uploaded_file($signature_fl, $target_dir . "/" . $newaddfiles)) {
    			$signature_fl = $newaddfiles;
    		}
	    } else {
		    $signature_fl = $fetchMember[0]['signature_fl'];
		}
		
		$updateProfile = $updateProfileObj->updateProfile($member_name, $father_name ,$mother_name, $mobile_number, $email_id, $uid_no, $dob, $doj, $date_of_investiture, $date_of_leaving, $unit_pin, $address_communication, $unit_address, $signature_member, $signature_cm, $signature_fl, $troop_or_company, $crew_or_team, $user_id, $member_details_id, $aadhar_no, $created_date, $status);
		
		if(($updateProfile != 0) || ($updateProfile != "")){
			header("Location: ../edit_member.php?auth=s&member_details_id=$member_details_id");
			exit;
		} else {
			header('Location:../edit_member.php?auth=f');
			exit;
		}
	}
	
	function addMemberBadge(){
	    $member_details_id = $_SESSION['member_details_id'];
	    $badge_master_id = $_REQUEST['badge_master_id'];
	    $user_id = $_REQUEST['user_id'];
	    $badge_active = 'not_active';
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
		$addMemberBadgeObj = new User();
		$addMemberBadge = $addMemberBadgeObj->addMemberBadge($badge_active, $member_details_id, $badge_master_id, $user_id, $created_date, $status);
		
		if(($addMemberBadge != 0) || ($addMemberBadge != "")){
			header("Location: ../add_badge_member.php?auth=s");
			exit;
		} else {
			header('Location:../add_badge_member.php?auth=f');
			exit;
		}
	}
	
	function addMemberAchievement(){
	    $member_details_id = $_SESSION['member_details_id'];
	    $achievement_master_id = $_REQUEST['achievement_master_id'];
	    $user_id = $_REQUEST['user_id'];
	    $achievement_active = 'not_active';
	    $created_date = date('Y-m-d H:i:s');
		$status ="yes";
		
		$addMemberAchievementObj = new User();
		$addMemberAchievement = $addMemberAchievementObj->addMemberAchievement($achievement_active, $member_details_id, $achievement_master_id, $user_id, $created_date, $status);
		
		if(($addMemberAchievement != 0) || ($addMemberAchievement != "")){
			header("Location: ../add_achievement_member.php?auth=s");
			exit;
		} else {
			header('Location:../add_achievement_member.php?auth=f');
			exit;
		}
	}
	
	function report(){
		$district_association = $_REQUEST['district_association'];
		$local_association_master_id = $_REQUEST['local_association_master_id'];
		$school_master_id = $_REQUEST['school_master_id'];
		$member_type = $_REQUEST['member_type'];
		$member_details_id = $_REQUEST['member_details_id'];
		$state_member_id = $_REQUEST['state_member_id'];
		
		if(($district_association != "") || ($member_type != "") || ($school_master_id != "") || ($local_association_master_id != "") || ($member_details_id != "") || ($state_member_id != "")){
			header("Location:../print_report.php?auth=s&local_association_master_id=$local_association_master_id&district_association=$district_association&school_master_id=$school_master_id&member_type=$member_type&member_details_id=$member_details_id&state_member_id=$state_member_id");
			exit;
		} else {
			header('Location:../report.php?auth=f');
			exit;
		}
	}
	
	function closeTicket(){
		$user_id = $_SESSION['user_id'];
		$chat_unique_id = $_REQUEST['chat_unique_id'];
		$internal_messages_id = $_REQUEST['internal_messages_id'];
		$chat_status = 'deactive';
		$created_date = date('Y-m-d H:i:s');
		$is_active = "yes";
		
		$closeTicketObj = new User();
	    $closeTicket = $closeTicketObj->closeTicket($chat_unique_id, $chat_status);
		
		if($closeTicket){
			header("Location:../add_read_mail.php?internal_messages_id=$internal_messages_id&auth=closeTicketS");
			exit;
		} else {
			header("Location:../add_read_mail.php?internal_messages_id=$internal_messages_id&auth=closeTicketF");
			exit;
		}
	}
	
	function uploadSchool(){
		$user_id = $_SESSION['user_id'];
		$uploadObj = new User();
		
		$uploadedFile = $_FILES['upload_school']['tmp_name'];
		$addFile= explode(".",basename($_FILES['upload_school']['name']));
		$myFile = date('Ymdhis').rand(0,999).".".$addFile[1];  
		$destination = '../upload_school/'.$myFile; 
	
		if(file_exists($uploadedFile)) {
		    
			if(move_uploaded_file($uploadedFile, $destination)){
				
				if (isset($_POST)) {
				    	
				  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']; 
				  
				  if(in_array($_FILES["upload_school"]["type"],$allowedFileType)){
				      
						$Reader = new SpreadsheetReader($destination);
						$count = 0; 
						
						foreach($Reader as $Row){
							$state_master_id = $Row[0]; 
							$district_association_master_id = $Row[1]; 
							$local_association_master_id = $Row[2]; 
							$taluk = $Row[3]; 
							$school_name = $Row[4]; 
							$area_school_or_college = $Row[5]; 
							$unit_type = $Row[6]; 
							$email_id = $Row[7]; 
							$school_address = $Row[8]; 
							$pin = $Row[9]; 
							$contact_number = $Row[10]; 
							$whatsup_number = $Row[11]; 
							$institution_type = $Row[12]; 
							$education_level = $Row[13]; 
							$education_system = $Row[14]; 
						    $created_date = date('Y-m-d H:i:s'); 
							$status ='yes';
						
							if($count > 0){
							    $result = $uploadObj->insertSchool($state_master_id, $district_association_master_id, $local_association_master_id, $taluk, $school_name, $area_school_or_college, $unit_type, $email_id, $school_address, $pin, $contact_number, $whatsup_number, $institution_type, $education_level, $education_system, $created_date, $status);
							   
							}
							$count++;
						}
						if(($result != "")){
							header("Location:../upload_district_association.php?auth=s");
							exit;
						} else {
							header("Location:../upload_district_association.php?auth=f");
							exit;
						}
					} else {
						$type = "error";
						$message = "Invalid File Type. Upload Excel File.";
					}
				} else {
					echo "move uploaded file failed";
					exit();
				}
			} else {
				echo "move uploaded file failed";
				exit();
			}
		} else {
			echo "No File Exists";
		}
	}
	
	function uploadUnitLeaderMaster(){
	    
		$user_id = $_SESSION['user_id'];
		$uploadObj = new User();
		
		$uploadedFile = $_FILES['upload_unit_leader_master']['tmp_name'];
		
		$addFile= explode(".",basename($_FILES['upload_unit_leader_master']['name']));
	
		$myFile = date('Ymdhis').rand(0,999).".".$addFile[1];  
		
		$destination = '../upload_unit_leader_master/'.$myFile; 
		
		if(file_exists($uploadedFile)) {
		    
		    
			if(move_uploaded_file($uploadedFile, $destination)){
				
				if (isset($_POST)) {
				    	
				  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']; 
				  
				  if(in_array($_FILES["upload_unit_leader_master"]["type"],$allowedFileType)){
				      
						$Reader = new SpreadsheetReader($destination);
					
						$count = 0; 
						
						foreach($Reader as $Row){
							$school_master_id = $Row[0]; 
							$section = $Row[1]; 
							$unit_name = $Row[2]; 
							$unit_charter_number = $Row[3]; 
							$charter_date = $Row[4]; 
							$unit_leader_name = $Row[5]; 
							$warrant_number = $Row[6]; 
							$warrant_date = $Row[7]; 
							$contact_number = $Row[8]; 
						    $created_date = date('Y-m-d H:i:s'); 
							$status ='yes';
						
							if($count > 0){
							    $result = $uploadObj->insertUnitleaderMaster($school_master_id, $section, $unit_name, $unit_charter_number, $charter_date, $unit_leader_name, $warrant_number, $warrant_date, $contact_number, $created_date, $status);
							   
							}
							$count++;
						}
						if(($result != "")){
							header("Location:../upload.php?auth=s");
							exit;
						} else {
							header("Location:../upload.php?auth=f");
							exit;
						}
					} else {
						$type = "error";
						$message = "Invalid File Type. Upload Excel File.";
					}
				} else {
					echo "move uploaded file failed";
					exit();
				}
			} else {
				echo "move uploaded file failed";
				exit();
			}
		} else {
			echo "No File Exists";
		}
	}
	
	function uploadMemberDetails(){
	    
		$user_id = $_SESSION['user_id'];
		$uploadObj = new User();
		
		$uploadedFile = $_FILES['upload_member_details']['tmp_name'];
		
		$addFile= explode(".",basename($_FILES['upload_member_details']['name']));
	
		$myFile = date('Ymdhis').rand(0,999).".".$addFile[1];  
	
		$destination = '../upload_member_details/'.$myFile; 
			
		if(file_exists($uploadedFile)) {
		    
		    
			if(move_uploaded_file($uploadedFile, $destination)){
			
				if (isset($_POST)) {
				    	
				  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']; 
				  
				  if(in_array($_FILES["upload_member_details"]["type"],$allowedFileType)){
				      	
						$Reader = new SpreadsheetReader($destination);
					
						$count = 0; 
						
						foreach($Reader as $Row){
						   
							$nation_member_id = $Row[1];
							$state_member_id = $Row[1]; 
							$member_name = $Row[2]; 
							$father_name = $Row[3]; 
							$mother_name = $Row[4]; 
							$dob = $Row[5]; 
							$blood_group = $Row[6]; 
							$email_id = $Row[7]; 
							$mobile_number = $Row[8]; 
							$whatsup_number = $Row[9]; 
							$gender = $Row[10]; 
							$school_name = $Row[12]; 
							$postal_zip_code = $Row[13]; 
							$doj = $Row[14]; 
							$sats_number = $Row[15]; 
							$date_of_investiture = $Row[17]; 
							$present_advancement = $Row[19]; 
							$unit_name = $Row[22]; 
							$unit_address = $Row[23]; 
							$unit_pin = $Row[24]; 
							$unit_leader_name = $Row[25]; 
							$aadhar_no = $Row[26]; 
						    $created_date = date('Y-m-d H:i:s'); 
							$status ='yes';
							
							if($count > 0){
							    $result = $uploadObj->insertMemberDetails($nation_member_id, $state_member_id, $member_name, $father_name, $mother_name, $dob, $blood_group, $email_id, $mobile_number, $whatsup_number, $gender, $school_name, $postal_zip_code, $doj, $sats_number, $date_of_investiture, $present_advancement, $unit_name, $unit_address, $unit_pin, $unit_leader_name, $aadhar_no, $created_date, $status);
							   
							}
							$count++;
						}
						if(($result != "")){
							header("Location:../upload.php?auth=s");
							exit;
						} else {
							header("Location:../upload.php?auth=f");
							exit;
						}
					} else {
						$type = "error";
						$message = "Invalid File Type. Upload Excel File.";
					}
				} else {
					echo "move uploaded file failed";
					exit();
				}
			} else {
				echo "move uploaded file failed";
				exit();
			}
		} else {
			echo "No File Exists";
		}
	}
	
	function uploadResultmark(){
	    
		$user_id = $_SESSION['user_id'];
		$uploadObj = new User();
		
		$uploadedFile = $_FILES['upload_member_result']['tmp_name'];
		
		$addFile= explode(".",basename($_FILES['upload_member_result']['name']));
	
		$myFile = date('Ymdhis').rand(0,999).".".$addFile[1];  
	
		$destination = '../upload_member_result/'.$myFile; 
			
		if(file_exists($uploadedFile)) {
		    
		    
			if(move_uploaded_file($uploadedFile, $destination)){
			
				if (isset($_POST)) {
				    	
				  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']; 
				  
				  if(in_array($_FILES["upload_member_result"]["type"],$allowedFileType)){
				      	
						$Reader = new SpreadsheetReader($destination);
					
						$count = 0; 
						
						foreach($Reader as $Row){
						   
							$ID = $Row[0];
							$unique_id = $Row[1];
							$district = $Row[2];
							$bsg_uid = $Row[3];
							$applicant_name = str_replace("'", "", $Row[4]);
							$father_name = str_replace("'", "", $Row[5]);
							$mother_name = str_replace("'", "", $Row[6]);
							$section = $Row[7];
						    $college_name = str_replace("'", "", $Row[8]);
							$dob = $Row[9];
							$remarks = $Row[10];
						    $created_date = date('Y-m-d H:i:s'); 
							$is_active ='yes';
							
							if($count > 0){
							    $result = $uploadObj->insertMemberResults($ID, $unique_id, $district, $bsg_uid, $applicant_name, $father_name, $mother_name, $section, $college_name, $dob, $remarks,$created_date, $is_active);
							   
							}
							$count++;
						}
						if(($result != "")){
							header("Location:../upload.php?auth=s");
							exit;
						} else {
							header("Location:../upload.php?auth=f");
							exit;
						}
					} else {
						$type = "error";
						$message = "Invalid File Type. Upload Excel File.";
					}
				} else {
					echo "move uploaded file failed";
					exit();
				}
			} else {
				echo "move uploaded file failed";
				exit();
			}
		} else {
			echo "No File Exists";
		}
	}
	
	function addcircular(){
        $year = $_REQUEST['year']; 
        $circular_name = $_REQUEST['circular_name']; 
        $published_on = $_REQUEST['published_on']; 
        $user_id = $_REQUEST['user_id']; 
        $description = $_REQUEST['description']; 
        $name = $_REQUEST['name']; 
        $created_date = date('Y-m-d H:i:s');
        $status = "yes";
    
        // default file value
        $circular = "";
    
        // FILE UPLOAD CHECK
        if(isset($_FILES['circular']) && $_FILES['circular']['name'] != "") {
    
            $file_name = $_FILES['circular']['name'];
            $tmp_name = $_FILES['circular']['tmp_name'];
    
            // get extension safely
            $extension = pathinfo($file_name, PATHINFO_EXTENSION);
    
            // create unique file name
            $new_file_name = date('YmdHis') . rand(100,999) . "." . $extension;
    
            $upload_path = "../circular/" . $new_file_name;
    
            if(move_uploaded_file($tmp_name, $upload_path)) {
                $circular = $new_file_name;
            }
        }
    
        // OBJECT CALL
        $addcircularObj = new User();
        $addcircular = $addcircularObj->addcircular($year, $description, $name,$circular_name,$published_on,$circular,$user_id,$created_date,$status);
    
        // RESULT CHECK (better condition)
        if($addcircular) {
            header('Location:../add_circular.php?auth=s');
            exit;
        } else {
            header('Location:../add_circular.php?auth=f');
            exit;
        }
    }
	
	function uploadLocalAssociation(){
	    
		$user_id = $_SESSION['user_id'];
		$uploadObj = new User();
		
		$uploadedFile = $_FILES['upload_member_details']['tmp_name'];
		
		$addFile= explode(".",basename($_FILES['upload_member_details']['name']));
	
		$myFile = date('Ymdhis').rand(0,999).".".$addFile[1];  
	
		$destination = '../upload_member_details/'.$myFile; 
			
		if(file_exists($uploadedFile)) {
		    
		    
			if(move_uploaded_file($uploadedFile, $destination)){
			
				if (isset($_POST)) {
				    	
				  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']; 
				  
				  if(in_array($_FILES["upload_member_details"]["type"],$allowedFileType)){
				      	
						$Reader = new SpreadsheetReader($destination);
					
						$count = 0; 
						
						foreach($Reader as $Row){
						   
							$nation_member_id = $Row[1];
							$state_member_id = $Row[1]; 
							$member_name = $Row[2]; 
							$father_name = $Row[3]; 
							$mother_name = $Row[4]; 
							$dob = $Row[5]; 
							$blood_group = $Row[6]; 
							$email_id = $Row[7]; 
							$mobile_number = $Row[8]; 
							$whatsup_number = $Row[9]; 
							$gender = $Row[10]; 
							$school_name = $Row[12]; 
							$postal_zip_code = $Row[13]; 
							$doj = $Row[14]; 
							$sats_number = $Row[15]; 
							$date_of_investiture = $Row[17]; 
							$present_advancement = $Row[19]; 
							$unit_name = $Row[22]; 
							$unit_address = $Row[23]; 
							$unit_pin = $Row[24]; 
							$unit_leader_name = $Row[25]; 
							$aadhar_no = $Row[26]; 
						    $created_date = date('Y-m-d H:i:s'); 
							$status ='yes';
							
							if($count > 0){
							    $result = $uploadObj->insertMemberDetails($nation_member_id, $state_member_id, $member_name, $father_name, $mother_name, $dob, $blood_group, $email_id, $mobile_number, $whatsup_number, $gender, $school_name, $postal_zip_code, $doj, $sats_number, $date_of_investiture, $present_advancement, $unit_name, $unit_address, $unit_pin, $unit_leader_name, $aadhar_no, $created_date, $status);
							   
							}
							$count++;
						}
						if(($result != "")){
							header("Location:../upload.php?auth=s");
							exit;
						} else {
							header("Location:../upload.php?auth=f");
							exit;
						}
					} else {
						$type = "error";
						$message = "Invalid File Type. Upload Excel File.";
					}
				} else {
					echo "move uploaded file failed";
					exit();
				}
			} else {
				echo "move uploaded file failed";
				exit();
			}
		} else {
			echo "No File Exists";
		}
	}
	
	function addDesignation(){
	    $designation_name = $_REQUEST['designation_name']; 
	    $created_date = date('Y-m-d H:i:s');
		$is_active ="yes";
		$user_id = $_REQUEST['user_id']; 
    			
		$addDesignationObj = new User();
		$addDesignation = $addDesignationObj->addDesignation($designation_name, $user_id, $created_date, $is_active);
		
		if(($addDesignation != 0 ) || ($addDesignation != "")){
			header('Location:../add_designation.php?auth=s');
			exit;
		} else {
			header('Location:../add_designation.php?auth=f');
			exit;
		}
	}
	
	function deleteScrollingHeading(){
		$scrolling_heading_id = $_REQUEST['scrolling_heading_id'];
		$status ="no"; 
		$user_id = $_SESSION['user_id'];
        $created_date = date('Y-m-d H:i:s');
        
		$deleteScrollingHeadingObj = new User();
		$deleteScrollingHeading = $deleteScrollingHeadingObj->deleteScrollingHeading($scrolling_heading_id,$status);
				
		if(($deleteScrollingHeading != 0) || ($deleteScrollingHeading != "")){
		    header('Location:../view_scrolling_heading.php?auth=s');
			exit;
		} else {
			header('Location:../view_scrolling_heading.php?auth=f');
			exit;
		}
	}
	
	function census(){
		$user_id = $_SESSION['user_id'];
		$uploadObj = new User();
		
		$uploadedFile = $_FILES['document_path']['tmp_name'];
		$addFile= explode(".",basename($_FILES['document_path']['name']));
		$myFile = date('Ymdhis').rand(0,999).".".$addFile[1];  
		$destination = '../document_path/'.$myFile; 
	
		if(file_exists($uploadedFile)) {
		    
			if(move_uploaded_file($uploadedFile, $destination)){
				
				if (isset($_POST)) {
				    	
				  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']; 
				  
				  if(in_array($_FILES["document_path"]["type"],$allowedFileType)){
				      
						$Reader = new SpreadsheetReader($destination);
						$count = 0; 
						
						foreach($Reader as $Row){
							$district_name = $Row[0]; 
							$bunnies = $Row[1]; 
							$cubs = $Row[2]; 
							$scouts = $Row[3]; 
							$rovers = $Row[4]; 
							$bunny_leaders = $Row[5]; 
							$cms = $Row[6]; 
							$sms = $Row[7]; 
							$rlss = $Row[8]; 
							$target_pervious = $Row[9]; 
							$actual_census_pervious = $Row[10]; 
							$target = $Row[11]; 
							$actual_census = $Row[12]; 
							$balance_census = $Row[13]; 
							$percentage = $Row[14]; 
							$amount = $Row[15]; 
							$year = $_REQUEST['year'];
							$wings_census = $_REQUEST['wings_census'];
						    $created_date = date('Y-m-d H:i:s'); 
							$is_active ='yes';
						
							if($count > 0){
							    $result = $uploadObj->insertcensus($user_id,$myFile,$wings_census, $district_name, $bunnies, $cubs, $scouts, $rovers, $bunny_leaders, $cms, $sms, $rlss, $target_pervious, $actual_census_pervious, $target, $actual_census, $balance_census, $percentage, $amount, $year, $created_date, $is_active);
							   
							}
							$count++;
						}
						if(($result != "")){
							header("Location:../add_census.php?auth=s");
							exit;
						} else {
							header("Location:../add_census.php?auth=f");
							exit;
						}
					} else {
						$type = "error";
						$message = "Invalid File Type. Upload Excel File.";
					}
				} else {
					echo "move uploaded file failed";
					exit();
				}
			} else {
				echo "move uploaded file failed";
				exit();
			}
		} else {
			echo "No File Exists";
		}
	}
	
   function addPublication(){
        $user_id      = $_REQUEST['user_id'];
        $created_date = date('Y-m-d H:i:s');
        $status       = "yes";
    
        $image_dir    = '../publications/';
        $document_dir = '../publications/';
    
        $addPublication = false;
    
        // Create folder if not exists
        if(!file_exists($image_dir)){
            mkdir($image_dir, 0777, true);
        }
    
        // Check image files exist
        if(isset($_FILES['image_path']) && !empty($_FILES['image_path']['name'][0])){
    
            $count = count($_FILES['image_path']['name']);
    
            for($i = 0; $i < $count; $i++){
    
                // Skip image errors
                if($_FILES['image_path']['error'][$i] != 0){
                    continue;
                }
    
                // Image file
                $image_tmp  = $_FILES['image_path']['tmp_name'][$i];
                $image_name = $_FILES['image_path']['name'][$i];
    
                // PDF document file
                $document_tmp  = $_FILES['document_path']['tmp_name'][$i] ?? '';
                $document_name = $_FILES['document_path']['name'][$i] ?? '';
    
                // Form data
                $year        = $_REQUEST['year'][$i] ?? '';
                $description = $_REQUEST['description'][$i] ?? '';
                $date      = $_REQUEST['date'][$i];
                /*
                |--------------------------------------------------------------------------
                | IMAGE UPLOAD
                |--------------------------------------------------------------------------
                */
    
                $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    
                // Allowed image formats
                $allowed_images = array('jpg', 'jpeg', 'png', 'webp');
    
                if(!in_array($image_ext, $allowed_images)){
                    continue;
                }
    
                // New image name
                $new_image_name =
                    date('YmdHis') .
                    rand(100,999) .
                    '_img_' .
                    $i .
                    '.' .
                    $image_ext;
    
                $image_destination = $image_dir . $new_image_name;
    
                // Direct upload without resize/compression
                if(move_uploaded_file($image_tmp, $image_destination)){
    
                    $image_path = $new_image_name;
    
                }else{
    
                    continue;
                }
    
                /*
                |--------------------------------------------------------------------------
                | DOCUMENT UPLOAD
                |--------------------------------------------------------------------------
                */
    
                $document_path = '';
    
                if(
                    isset($_FILES['document_path']['name'][$i]) &&
                    $_FILES['document_path']['error'][$i] == 0
                ){
    
                    $document_ext = strtolower(
                        pathinfo($document_name, PATHINFO_EXTENSION)
                    );
    
                    // Allow only PDF
                    if($document_ext == 'pdf'){
    
                        $new_document_name =
                            date('YmdHis') .
                            rand(100,999) .
                            '_doc_' .
                            $i .
                            '.pdf';
    
                        $document_destination =
                            $document_dir . $new_document_name;
    
                        if(
                            move_uploaded_file(
                                $document_tmp,
                                $document_destination
                            )
                        ){
    
                            $document_path = $new_document_name;
                        }
                    }
                }
    
                /*
                |--------------------------------------------------------------------------
                | INSERT DB
                |--------------------------------------------------------------------------
                */
    
                $addPublicationObj = new User();
    
                $addPublication = $addPublicationObj->addPublication(
                    $date,
                    $year,
                    $document_path,
                    $description,
                    $image_path,
                    $user_id,
                    $created_date,
                    $status
                );
            }
        }
    
        // Redirect
        if($addPublication){
    
            header('Location:../add_publication.php?auth=s');
    
        }else{
    
            header('Location:../add_publication.php?auth=f');
        }
    
        exit;
    }
	
?>