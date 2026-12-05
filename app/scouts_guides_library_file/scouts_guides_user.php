<?php
	class DBconnection {
        function construct() {
            $dbhost = 'localhost';
			$dbname = 'acadeceh_scouts_guides'; 
        	$dbuser = 'root'; 
        	$dbpass = '';

            // Create connection
            global $conn;
            $conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
            return $conn;
        }
    }

	class User extends DBconnection{
		
		function changePassword($password, $user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE users
			SET password = '$password'
			WHERE `user_id` = '$user_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function addState($state_name, $user_id, $state_code, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `state_master`(state_name, user_id, state_code, created_date, status) VALUES ('$state_name', '$user_id', '$state_code', '$created_date', '$status')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addCategory($category_name, $group_type, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `category_master`(category_name, group_type, user_id, created_date, status) VALUES ('$category_name', '$group_type', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addDesignation($designation_name, $user_id, $created_date, $is_active){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `designation_master`(designation_name, user_id, created_date, is_active) VALUES ('$designation_name', '$user_id', '$created_date', '$is_active')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addGallery($category_master_id, $name, $description, $image_path, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `gallery`(category_master_id, name, description, image_path, user_id, created_date, status) VALUES ('$category_master_id', '$name', '$description', '$image_path', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addCommittees($name, $district_master_id, $email_id, $mobile_no, $created_date, $user_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `committees`(name, district_master_id, email_id, mobile_no, created_date, user_id, status) VALUES ('$name', '$district_master_id', '$email_id', '$mobile_no', '$created_date', '$user_id', '$status')";
			$result = $conn->query($sql);
			$committees_id   = $conn->insert_id;
			if($result){
				$list = $committees_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchGallery(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT gallery.*,users.user_name,category_master.category_name FROM `gallery` INNER JOIN users ON users.user_id=gallery.user_id INNER JOIN category_master ON category_master.category_master_id=gallery.category_master_id WHERE gallery.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchCommittee(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT committees.*,users.user_name FROM `committees` INNER JOIN users ON users.user_id=committees.user_id WHERE committees.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchDesignation(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `designation_master` WHERE is_active='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchCategory(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `category_master` WHERE status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchCensus(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT DISTINCT 
                    c.document_path,
                    c.wings_census,
                    c.created_date,
                    c.year,
                    u.user_name
                FROM census c
                INNER JOIN users u 
                    ON c.user_id = u.user_id";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchCensusYear(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT DISTINCT year FROM `census`";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchCensusByCurrentYear($currentYear){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `census` WHERE year='$currentYear'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function addSchoolMaster($taluk, $area_school_or_college, $pin, $unit_type, $whatsup_number, $state_master_id, $district_master_id, $school_name, $user_id, $school_principal, $contact_number, $email_id, $institution_type, $education_system, $education_level, $school_address, $district_association_master_id, $local_association_master_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `school_master`(taluk, area_school_or_college, pin, unit_type, whatsup_number, state_master_id, district_master_id, school_name, user_id, school_principal, contact_number, email_id, institution_type, education_system, education_level, school_address, district_association_master_id, local_association_master_id, created_date, status) VALUES ('$taluk', '$area_school_or_college', '$pin', '$unit_type', '$whatsup_number', '$state_master_id', '$district_master_id', '$school_name', '$user_id', '$school_principal', '$contact_number', '$email_id', '$institution_type', '$education_system', '$education_level', '$school_address', '$district_association_master_id', '$local_association_master_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$school_master_id   = $conn->insert_id;
			if($result){
				$list = $school_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addSchoolMasterBYAdmin($da_user_id, $state_user_id, $state_approval, $da_approval, $da_approval_timestamp, $state_approval_timestamp, $taluk, $area_school_or_college, $pin, $unit_type, $whatsup_number, $state_master_id, $district_master_id, $school_name, $user_id, $school_principal, $contact_number, $email_id, $institution_type, $education_system, $education_level, $school_address, $district_association_master_id, $local_association_master_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `school_master`(da_user_id, state_user_id, state_approval, da_approval, da_approval_timestamp, state_approval_timestamp, taluk, area_school_or_college, pin, unit_type, whatsup_number, state_master_id, district_master_id, school_name, user_id, school_principal, contact_number, email_id, institution_type, education_system, education_level, school_address, district_association_master_id, local_association_master_id, created_date, status) VALUES ('$da_user_id', '$state_user_id', '$state_approval', '$da_approval', '$da_approval_timestamp', '$state_approval_timestamp', '$taluk', '$area_school_or_college', '$pin', '$unit_type', '$whatsup_number', '$state_master_id', '$district_master_id', '$school_name', '$user_id', '$school_principal', '$contact_number', '$email_id', '$institution_type', '$education_system', '$education_level', '$school_address', '$district_association_master_id', '$local_association_master_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$school_master_id   = $conn->insert_id;
			if($result){
				$list = $school_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addUnitLeaderMaster($district_master_id, $district_association_master_id,$local_association_master_id,$whatsup_number, $email_id, $school_master_id, $section, $unit_name, $unit_charter_number, $charter_date, $unit_leader_name, $warrant_number, $warrant_date, $contact_number, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `unit_leader_master`(district_master_id, district_association_master_id, local_association_master_id, whatsup_number, email_id, school_master_id, section, unit_name, unit_charter_number, charter_date, unit_leader_name, warrant_number, warrant_date, contact_number, user_id, created_date, status) VALUES ('$district_master_id', '$district_association_master_id', '$local_association_master_id','$whatsup_number', '$email_id', '$school_master_id', '$section', '$unit_name', '$unit_charter_number', '$charter_date', '$unit_leader_name', '$warrant_number', '$warrant_date', '$contact_number', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$unit_leader_master_id = $conn->insert_id;
			if($result){
				$list = $unit_leader_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function insertSchool($state_master_id, $district_association_master_id, $local_association_master_id, $taluk, $school_name, $area_school_or_college, $unit_type, $email_id, $school_address, $pin, $contact_number, $whatsup_number, $institution_type, $education_level, $education_system, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `school_master`(state_master_id, district_association_master_id, local_association_master_id, taluk, school_name, area_school_or_college, unit_type, email_id, school_address, pin, contact_number, whatsup_number, institution_type, education_level, education_system, created_date, status) VALUES ('$state_master_id', '$district_association_master_id', '$local_association_master_id', '$taluk', '$school_name', '$area_school_or_college', '$unit_type', '$email_id', '$school_address', '$pin', '$contact_number', '$whatsup_number', '$institution_type', '$education_level', '$education_system', '$created_date', '$status')";
			$result = $conn->query($sql);
			$school_master_id   = $conn->insert_id;
			if($result){
				$list = $school_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function insertUnitleaderMaster($school_master_id, $section, $unit_name, $unit_charter_number, $charter_date, $unit_leader_name, $warrant_number, $warrant_date, $contact_number, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `unit_leader_master`(school_master_id, section, unit_name, unit_charter_number, charter_date, unit_leader_name, warrant_number, warrant_date, contact_number, created_date, status) VALUES ($school_master_id, $section, $unit_name, $unit_charter_number, $charter_date, $unit_leader_name, $warrant_number, $warrant_date, $contact_number, $created_date, $status)";
			$result = $conn->query($sql);
			$school_master_id   = $conn->insert_id;
			if($result){
				$list = $school_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function insertMemberDetails($nation_member_id, $state_member_id, $member_name, $father_name, $mother_name, $dob, $blood_group, $email_id, $mobile_number, $whatsup_number, $gender, $school_name, $postal_zip_code, $doj, $sats_number, $date_of_investiture, $present_advancement, $unit_name, $unit_address, $unit_pin, $unit_leader_name, $aadhar_no, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_details`(nation_member_id, state_member_id, member_name, father_name, mother_name, dob, blood_group, email_id, mobile_number, whatsup_number, gender, school_name, postal_zip_code, doj, sats_number, date_of_investiture, present_advancement, unit_name, unit_address, unit_pin, unit_leader_name, aadhar_no, created_date, status) VALUES ('$nation_member_id', '$state_member_id', '$member_name', '$father_name', '$mother_name', '$dob', '$blood_group','$email_id', '$mobile_number', '$whatsup_number', '$gender', '$school_name', '$postal_zip_code', '$doj', '$sats_number', '$date_of_investiture', '$present_advancement', '$unit_name', '$unit_address', '$unit_pin', '$unit_leader_name', '$aadhar_no', '$created_date', '$status')";
			$result = $conn->query($sql);
			$school_master_id   = $conn->insert_id;
			if($result){
				$list = $school_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function insertMemberResults($ID, $unique_id, $district, $bsg_uid, $applicant_name, $father_name, $mother_name, $section, $college_name, $dob, $remarks,$created_date, $is_active){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `result_master`(ID, unique_id, district, bsg_uid, applicant_name, father_name, mother_name, section, college_name, dob, remarks, created_date, is_active) VALUES ('$ID', '$unique_id', '$district', '$bsg_uid', '$applicant_name', '$father_name', '$mother_name', '$section', '$college_name', '$dob', '$remarks','$created_date', '$is_active')";
			$result = $conn->query($sql);
			$school_master_id   = $conn->insert_id;
			if($result){
				$list = $school_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addBadge($badge_name, $badge_description, $badge_sector, $badge_image_path, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `badge_master`(badge_name, badge_description, badge_sector, badge_image_path, user_id, created_date, status) VALUES ('$badge_name', '$badge_description', '$badge_sector', '$badge_image_path', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$badge_master_id   = $conn->insert_id;
			if($result){
				$list = $badge_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addAchievement($achievement_name, $achievement_description, $achievement_image_path, $achievement_tenure, $achievement_sector, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `achievement_master`(achievement_name, achievement_description, achievement_image_path, achievement_tenure, achievement_sector, user_id, created_date, status) VALUES ('$achievement_name', '$achievement_description', '$achievement_image_path', '$achievement_tenure', '$achievement_sector', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$achievement_master_id   = $conn->insert_id;
			if($result){
				$list = $achievement_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addgroup($state_master_id, $district_association_master_id, $district_master_id, $local_association_master_id, $taluka, $area_of_group, $group_type, $group_name, $group_charter_no, $group_charter_date, $group_email, $group_address, $pin, $contact_number, $whatup_no, $school_master_id, $institution_type_name, $school_address, $education_level_name, $education_system_name, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `group_master`(state_master_id, district_association_master_id, district_master_id, local_association_master_id, taluka, area_of_group, group_type, group_name, group_charter_no, group_charter_date, group_email, group_address, pin, contact_number, whatup_no, school_master_id, institution_type_name, school_address, education_level_name, education_system_name, user_id, created_date, status) VALUES ('$state_master_id', '$district_association_master_id', '$district_master_id', '$local_association_master_id', '$taluka', '$area_of_group', '$group_type', '$group_name', '$group_charter_no', '$group_charter_date', '$group_email', '$group_address', '$pin', '$contact_number', '$whatup_no', '$school_master_id', '$institution_type_name', '$school_address', '$education_level_name', '$education_system_name', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$group_master_id   = $conn->insert_id;
			if($result){
				$list = $group_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		
		function addEducationType($education_type, $name, $description, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
	        
            $sql = "INSERT INTO `educational_type`(educational_type_name, educational_type_desc, education_type, user_id, created_date, status) VALUES ('$name', '$description', '$education_type', '$user_id', '$created_date', '$status')";
			
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addCity($state_master_id, $district_master_id, $city_name, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `city_master`(state_master_id, district_master_id, city_name, created_date, status) VALUES ('$state_master_id', '$district_master_id', '$city_name', '$created_date', '$status')";
			$result = $conn->query($sql);
			$city_master_id    = $conn->insert_id;
			if($result){
				$list = $city_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addEvent($district_association_master_id, $local_association_master_id, $event_price, $event_name, $event_description, $event_start_date, $event_end_date, $state_master_id, $event_venue, $user_id, $latitude, $longitude, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `event_master`(district_association_master_id, local_association_master_id, event_price, event_name, event_description, event_start_date, event_end_date, state_master_id, event_venue, user_id, latitude, longitude,created_date, status) VALUES ('$district_association_master_id', '$local_association_master_id', '$event_price', '$event_name', '$event_description', '$event_start_date', '$event_end_date', '$state_master_id', '$event_venue', '$user_id', '$latitude', '$longitude', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$event_id   = $conn->insert_id;
			if($result){
				$list = $event_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function adduploadCertificate($certificate_master_id, $member_details_id, $certificate_name, $awarded_by, $received_date, $received_time, $upload_certificate, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_certificate`(certificate_master_id, member_details_id, certificate_name, awarded_by, received_date, received_time, upload_certificate, created_date, status) VALUES ('$certificate_master_id', '$member_details_id', '$certificate_name', '$awarded_by', '$received_date', '$received_time', '$upload_certificate', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$certificate_id   = $conn->insert_id;
			if($result){
				$list = $certificate_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addCertificate($certificate_name, $user_id, $certificate_badges, $document_file, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `certificate_master`(certificate_name, created_user, certificate_badges, document_file, created_date, status) VALUES ('$certificate_name', '$user_id', '$certificate_badges', '$document_file', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$certificate_master_id = $conn->insert_id;
			if($result){
				$list = $certificate_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addDistrictAssociation($district_secretary_whatups_number, $district_chief_whatups_number,$district_master_id, $user_id, $district_association_name, $state_master_id, $district_charter_no, $district_charter_no_date, $district_chief_commissioner_name, $district_chief_commissioner_mobile, $district_secretary_name, $district_secretary_mobile, $district_chief_commissioner_address, $district_secretary_address, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `district_association_master`(district_secretary_whatups_number,district_chief_whatups_number, district_master_id, user_id, district_association_name, state_master_id, district_charter_no, district_charter_no_date, district_chief_commissioner_name, district_chief_commissioner_mobile, district_secretary_name, district_secretary_mobile, district_chief_commissioner_address, district_secretary_address, created_date, status) VALUES ('$district_secretary_whatups_number', '$district_chief_whatups_number','$district_master_id', '$user_id', '$district_association_name', '$state_master_id', '$district_charter_no','$district_charter_no_date', '$district_chief_commissioner_name', '$district_chief_commissioner_mobile', '$district_secretary_name', '$district_secretary_mobile', '$district_chief_commissioner_address', '$district_secretary_address', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$district_association_master_id   = $conn->insert_id;
			if($result){
				$list = $district_association_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addDistrict($state_master_id, $user_id, $district_name, $district_code, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `district_master`(state_master_id, user_id, district_name, district_code, created_date, status) VALUES ('$state_master_id', '$user_id', '$district_name', '$district_code', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$district_master_id   = $conn->insert_id;
			if($result){
				$list = $district_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addLocalAssociation($local_association_whatups_number, $state_master_id, $user_id, $district_master_id, $district_association_master_id, $local_association_name, $local_association_code, $local_association_charter_number, $local_association_office_number, $local_association_mobile_number, $local_association_email_id, $local_association_secretary, $local_association_address, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `local_association_master`(local_association_whatups_number, state_master_id, user_id, district_master_id, district_association_master_id, local_association_name, local_association_code, local_association_charter_number, local_association_office_number, local_association_mobile_number, local_association_email_id, local_association_secretary, local_association_address, created_date, status) VALUES ('$local_association_whatups_number', '$state_master_id', '$user_id', '$district_master_id',  '$district_association_master_id', '$local_association_name', '$local_association_code', '$local_association_charter_number', '$local_association_office_number', '$local_association_mobile_number', '$local_association_email_id', '$local_association_secretary', '$local_association_address', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$district_master_id   = $conn->insert_id;
			if($result){
				$list = $district_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addLocalAssociationBYSuperAdmin($state_approval, $state_user_id, $state_approval_timestamp, $local_association_whatups_number, $state_master_id, $user_id, $district_master_id, $district_association_master_id, $local_association_name, $local_association_code, $local_association_charter_number, $local_association_office_number, $local_association_mobile_number, $local_association_email_id, $local_association_secretary, $local_association_address, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `local_association_master`(state_approval, state_user_id, state_approval_timestamp, local_association_whatups_number, state_master_id, user_id, district_master_id, district_association_master_id, local_association_name, local_association_code, local_association_charter_number, local_association_office_number, local_association_mobile_number, local_association_email_id, local_association_secretary, local_association_address, created_date, status) VALUES ('$state_approval', '$state_user_id', '$state_approval_timestamp', '$local_association_whatups_number', '$state_master_id', '$user_id', '$district_master_id', '$district_association_master_id', '$local_association_name', '$local_association_code', '$local_association_charter_number', '$local_association_office_number', '$local_association_mobile_number', '$local_association_email_id', '$local_association_secretary', '$local_association_address', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$district_master_id   = $conn->insert_id;
			if($result){
				$list = $district_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addcircular($year, $description, $name ,$circular_name, $published_on, $circular, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `circular`(year, description, name, circular_name, published_on, circular, user_id, created_date, status) VALUES ('$year', '$description', '$name','$circular_name', '$published_on', '$circular', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$achievement_master_id   = $conn->insert_id;
			if($result){
				$list = $achievement_master_id ;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addExistingMember($aadhar_no, $nation_member_id, $state_member_id, $school_master_id, $school_name, $whatsup_number, $blood_group, $school_approval, $passport_photo ,$member_info , $mobile_number , $gender, $district_association, $local_association_master_id, $doj, $member_name, $father_name, $mother_name, $email_id, $group_type, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $unit_name, $unit_leader_name, $refference_by, $member_type, $created_date, $user_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_registration_details`(aadhar_no, nation_member_id,state_member_id, school_master_id, school_name, whatsup_number, blood_group, school_approval, passport_photo, member_info, mobile_number, gender, district_association, local_association_master_id, doj, member_name, father_name, mother_name, email_id, group_type, dob, present_advancement, sats_number, address_communication, state_master_id, district_master_id, postal_zip_code, country, valid_id_card, class, social_media, unit_name, unit_leader_name, refference_by, member_type, created_date, user_id,status) VALUES ('$aadhar_no', '$nation_member_id', '$state_member_id', '$school_master_id', '$school_name', '$whatsup_number', '$blood_group', '$school_approval', '$passport_photo', '$member_info', '$mobile_number','$gender','$district_association', '$local_association_master_id', '$doj', '$member_name', '$father_name', '$mother_name', '$email_id', '$group_type', '$dob', '$present_advancement', '$sats_number', '$address_communication', '$state_master_id', '$district_master_id', '$postal_zip_code', '$country', '$valid_id_card', '$class', '$social_media', '$unit_name', '$unit_leader_name', '$refference_by', '$member_type','$created_date', '$user_id','$status')"; 
			$result = $conn->query($sql);
			$member_details_id = $conn->insert_id;
			if($result){
				$list = $member_details_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addMemberdetails($member_registration_details_id, $aadhar_no, $nation_member_id, $state_member_id, $school_master_id, $school_name, $whatsup_number, $blood_group, $passport_photo ,$member_info , $mobile_number , $gender, $district_association, $local_association_master_id, $doj, $member_name, $father_name, $mother_name, $email_id, $group_type, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $unit_name, $unit_leader_name, $refference_by, $member_type, $created_date, $user_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_details`(member_registration_details_id, aadhar_no, nation_member_id,state_member_id, school_master_id, school_name, whatsup_number, blood_group, passport_photo, member_info, mobile_number, gender, district_association, local_association_master_id, doj, member_name, father_name, mother_name, email_id, group_type, dob, present_advancement, sats_number, address_communication, state_master_id, district_master_id, postal_zip_code, country, valid_id_card, class, social_media, unit_name, unit_leader_name, refference_by, member_type, created_date, user_id,status) VALUES ('$member_registration_details_id', '$aadhar_no', '$nation_member_id', '$state_member_id', '$school_master_id', '$school_name', '$whatsup_number', '$blood_group', '$passport_photo', '$member_info', '$mobile_number','$gender','$district_association', '$local_association_master_id', '$doj', '$member_name', '$father_name', '$mother_name', '$email_id', '$group_type', '$dob', '$present_advancement', '$sats_number', '$address_communication', '$state_master_id', '$district_master_id', '$postal_zip_code', '$country', '$valid_id_card', '$class', '$social_media', '$unit_name', '$unit_leader_name', '$refference_by', '$member_type','$created_date', '$user_id','$status')"; 
			$result = $conn->query($sql);
			$member_details_id = $conn->insert_id;
			if($result){
				$list = $member_details_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addMemberdetailsBYSuperAdmin($la_user_id, $da_user_id, $state_user_id, $la_approval, $da_approval, $state_approval, $la_approval_timestamp, $da_approval_timestamp, $state_approval_timestamp, $member_registration_details_id, $aadhar_no, $nation_member_id, $state_member_id, $school_master_id, $school_name, $whatsup_number, $blood_group, $passport_photo ,$member_info , $mobile_number , $gender, $district_association, $local_association_master_id, $doj, $member_name, $father_name, $mother_name, $email_id, $group_type, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $unit_name, $unit_leader_name, $refference_by, $member_type, $created_date, $user_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_details`(la_user_id, da_user_id, state_user_id, la_approval, da_approval, state_approval, la_approval_timestamp, da_approval_timestamp, state_approval_timestamp, member_registration_details_id, aadhar_no, nation_member_id, state_member_id, school_master_id, school_name, whatsup_number, blood_group, passport_photo ,member_info , mobile_number , gender, district_association, local_association_master_id, doj, member_name, father_name, mother_name, email_id, group_type, dob, present_advancement, sats_number, address_communication, state_master_id, district_master_id, postal_zip_code, country, valid_id_card, class, social_media, unit_name, unit_leader_name, refference_by, member_type, created_date, user_id, status) VALUES ('$la_user_id', '$da_user_id', '$state_user_id', '$la_approval', '$da_approval', '$state_approval', '$la_approval_timestamp', '$da_approval_timestamp', '$state_approval_timestamp', '$member_registration_details_id', '$aadhar_no', '$nation_member_id', '$state_member_id', '$school_master_id', '$school_name', '$whatsup_number', '$blood_group', '$passport_photo' ,'$member_info' , '$mobile_number' , '$gender', '$district_association', '$local_association_master_id', '$doj', '$member_name', '$father_name', '$mother_name', '$email_id', '$group_type', '$dob', '$present_advancement', '$sats_number', '$address_communication', '$state_master_id', '$district_master_id', '$postal_zip_code', '$country', '$valid_id_card', '$class', '$social_media', '$unit_name', '$unit_leader_name', '$refference_by', '$member_type', '$created_date', '$user_id', '$status')"; 
			$result = $conn->query($sql);
			$member_details_id = $conn->insert_id;
			if($result){
				$list = $member_details_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addNewMember($school_master_id,$school_name,$whatsup_number,$blood_group,$member_status,$passport_photo ,$member_info , $mobile_number , $gender, $district_association,$member_name, $father_name, $mother_name, $email_id, $dob, $present_advancement, $sats_number, $address_communication, $state_master_id, $district_master_id, $postal_zip_code, $country, $valid_id_card, $class, $social_media, $member_type, $created_date, $user_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_details`(school_master_id,school_name,whatsup_number,blood_group,member_status,passport_photo, member_info, mobile_number, gender, district_association, member_name, father_name, mother_name, email_id, dob, present_advancement, sats_number, address_communication, state_master_id, district_master_id, postal_zip_code, country, valid_id_card, class, social_media, member_type, created_date, user_id, status) VALUES ('$school_master_id','$school_name','$whatsup_number','$blood_group','$member_status','$passport_photo' ,'$member_info' ,'$mobile_number' , '$gender', '$district_association','$member_name', '$father_name', '$mother_name', '$email_id', '$dob', '$present_advancement', '$sats_number', '$address_communication', '$state_master_id', '$district_master_id', '$postal_zip_code', '$country', '$valid_id_card', '$class', '$social_media', '$member_type', '$created_date', '$user_id', '$status')"; 
			$result = $conn->query($sql);
			$member_details_id   = $conn->insert_id;
			if($result){
				$list = $member_details_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addUnitLeader($dob, $district_association,  $local_association_master, $institution_name, $institution, $title_unit_leader_name, $unit_leader_name, $title_father_or_husband_name, $father_or_husband_name, $phone, $email_id, $gender, $unit_name, $unit_section, $unit_members_strength_member, $warrant_issued, $warrant_number, $warrant_date, $unit_charter_number, $charter_date, $training_course_details, $training_undergone, $basic_training_certificate_number, $basic_training_certificate_date, $beginners_course_section, $beginners_course_certificate_no, $beginners_course_certificate_date, $basic_course_section, $basic_course_certificate_no, $basic_course_certificate_date, $advanced_course_section, $advanced_course_certificate_no, $advanced_course_certificate_date, $hwd_section, $hwd_certificate_no, $hwd_certificate_date, $pre_alt_section, $pre_alt_certificate_no, $pre_alt_certificate_date, $asst_leader_trainer_section, $asst_leader_trainer_certificate_no, $asst_leader_trainer_certificate_date, $leader_trainer_section, $leader_trainer_certificate_no, $leader_trainer_certificate_date, $passport_photo, $basic_training_certificate, $advanced_training_certificate, $HWD_training_certificate, $warrant, $charter, $bank_account_name, $bank_account_number, $ifs_code, $branch_address, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `unit_leader_details`(dob, district_association , local_association_master_id, institution_name, institution, title_unit_leader_name, unit_leader_name, title_father_or_husband_name, father_or_husband_name, phone, email_id, gender, unit_name, unit_section, unit_members_strength_member, warrant_issued, warrant_number, warrant_date, unit_charter_number, charter_date, training_course_details, training_undergone, basic_training_certificate_number, basic_training_certificate_date, beginners_course_section, beginners_course_certificate_no, beginners_course_certificate_date, basic_course_section, basic_course_certificate_no, basic_course_certificate_date, advanced_course_section, advanced_course_certificate_no, advanced_course_certificate_date, hwd_section, hwd_certificate_no, hwd_certificate_date, pre_alt_section, pre_alt_certificate_no, pre_alt_certificate_date, asst_leader_trainer_section, asst_leader_trainer_certificate_no, asst_leader_trainer_certificate_date, leader_trainer_section, leader_trainer_certificate_no, leader_trainer_certificate_date, passport_photo, basic_training_certificate, advanced_training_certificate, HWD_training_certificate, warrant, charter, bank_account_name, bank_account_number, ifs_code, branch_address, created_date, status) VALUES ('$dob','$district_association','$local_association_master', '$institution_name', '$institution', '$title_unit_leader_name', '$unit_leader_name', '$title_father_or_husband_name', '$father_or_husband_name', '$phone', '$email_id', '$gender', '$unit_name', '$unit_section', '$unit_members_strength_member', '$warrant_issued', '$warrant_number', '$warrant_date', '$unit_charter_number', '$charter_date', '$training_course_details', '$training_undergone', '$basic_training_certificate_number', '$basic_training_certificate_date', '$beginners_course_section', '$beginners_course_certificate_no', '$beginners_course_certificate_date', '$basic_course_section', '$basic_course_certificate_no', '$basic_course_certificate_date', '$advanced_course_section', '$advanced_course_certificate_no', '$advanced_course_certificate_date', '$hwd_section', '$hwd_certificate_no', '$hwd_certificate_date', '$pre_alt_section', '$pre_alt_certificate_no', '$pre_alt_certificate_date', '$asst_leader_trainer_section', '$asst_leader_trainer_certificate_no', '$asst_leader_trainer_certificate_date', '$leader_trainer_section', '$leader_trainer_certificate_no', '$leader_trainer_certificate_date', '$passport_photo', '$basic_training_certificate', '$advanced_training_certificate', '$HWD_training_certificate', '$warrant', '$charter', '$bank_account_name', '$bank_account_number', '$ifs_code', '$branch_address', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$unit_leader_details_id   = $conn->insert_id;
			if($result){
				$list = $unit_leader_details_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addUser($member_details_id, $student_role, $user_name, $password, $mobile_no, $email_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `users`(member_details_id, role , user_name, password, mobile_no, email_id, created_date, status) VALUES ('$member_details_id','$student_role', '$user_name', '$password', '$mobile_no', '$email_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$user_id   = $conn->insert_id;
			if($result){
				$list = $user_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addMemberResgistrationUser($role, $user_name, $password, $mobile_no, $email_id, $created_date, $status_member){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `users`(role , user_name, password, mobile_no, email_id, created_date, status) VALUES ('$role', '$user_name', '$password', '$mobile_no', '$email_id', '$created_date', '$status_member')";
			$result = $conn->query($sql);
			$user_id   = $conn->insert_id;
			if($result){
				$list = $user_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addLocalMemberUser($member_details_id, $local_role, $local_association_name, $password, $local_association_mobile_number, $local_association_email_id, $created_date, $status_local){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `users`(member_details_id, role , user_name, password, mobile_no, email_id, created_date, status) VALUES ('$member_details_id', '$local_role', '$local_association_name', '$password', '$local_association_mobile_number', '$local_association_email_id', '$created_date', '$status_local')";
			$result = $conn->query($sql);
			$user_id   = $conn->insert_id;
			if($result){
				$list = $user_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addUserSchool($school_master_id, $school_role,$school_name, $password, $contact_number, $email_id, $created_date, $school_status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `users`(member_details_id, role , user_name, password, mobile_no, email_id, created_date, status) VALUES ('$school_master_id', '$school_role','$school_name', '$password', '$contact_number', '$email_id', '$created_date', '$school_status')";
			$result = $conn->query($sql);
			$user_id   = $conn->insert_id;
			if($result){
				$list = $user_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addInternalMessage($from_user_id, $to_user_id, $subject, $message, $chat_unique_id, $created_date, $read_status, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `internal_messages` (from_user_id, to_user_id, subject, message, chat_unique_id, created_date, read_status, status) VALUES ('$from_user_id', '$to_user_id', '$subject', '$message', '$chat_unique_id', '$created_date', '$read_status', '$status')";
			$result = $conn->query($sql);
			$inserted_id = $conn->insert_id;
			if($result){
				$list = $inserted_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchInternalMessage(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM internal_messages WHERE chat_status = 'active' ORDER BY created_date ASC;";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchResultMasterBYUniqueID($unique_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `result_master` WHERE is_active='yes' AND unique_id ='$unique_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchAllInternalmessage(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT internal_messages.*,member_details.member_details_id as from_member,local_association_master.local_association_master_id as to_local_association  FROM `internal_messages` INNER JOIN member_details ON member_details.member_details_id=internal_messages.from_user_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=internal_messages.to_user_id WHERE internal_messages.chat_status='active'";
			$result=$conn->query($sql);
			if($result){
					while($row = mysqli_fetch_assoc($result)){
						array_push($list, $row);
					}
				} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchTotalCountMembers(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_type, COUNT(*) AS member_count FROM member_details WHERE status = 'yes' GROUP BY member_type";
			$result=$conn->query($sql);
			if($result){
					while($row = mysqli_fetch_assoc($result)){
						array_push($list, $row);
					}
				} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberDetailsBYID($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_details` WHERE status='yes' AND member_details_id='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsBYStateMemberID($state_member_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.state_member_id='$state_member_id' AND member_details.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberDetailsBYStateMemberIDWithDA($state_member_id,$district_association){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.state_member_id='$state_member_id' AND member_details.district_association='$district_association' AND member_details.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberDetailsBYStateMemberIDWithLA($state_member_id,$local_association_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.state_member_id='$state_member_id' AND member_details.local_association_master_id='$local_association_master_id' AND member_details.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberDetailsBYStateMemberIDWithSchool($state_member_id,$school_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.state_member_id='$state_member_id' AND member_details.school_master_id='$school_master_id' AND member_details.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchInternalMessageById($internal_messages_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `internal_messages` WHERE internal_messages_id = '$internal_messages_id' AND status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchUniqueChatByUniqueId($chat_unique_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `internal_messages` WHERE chat_unique_id = '$chat_unique_id' AND status='yes' Group BY created_date ASC";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMsgOfUserByUserId($user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `internal_messages` WHERE to_user_id = '$user_id' OR from_user_id = '$user_id' AND status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMsgOfUser($member_details_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `internal_messages` WHERE to_user_id = '$member_details_id' OR from_user_id = '$member_details_id' AND status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchAllMembersByType($member_type){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_details.*, district_association_master.district_association_name, local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association INNER JOIN  local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id WHERE member_details.member_type = '$member_type' AND member_details.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchUser(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `users` WHERE status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchUserBYID($user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `users` WHERE user_id='$user_id' AND status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function readMessage($internal_messages_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE internal_messages SET read_status = 'yes' WHERE internal_messages_id = '$internal_messages_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function addMessageDocument($addInternalMessage ,$chat_unique_id, $attachment_file){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `internal_message_documents` (internal_messages_id, chat_unique_id, attachment_file) VALUES ('$addInternalMessage', '$chat_unique_id', '$attachment_file')";
			$result = $conn->query($sql);
			$inserted_id = $conn->insert_id;
			if($result){
				$list = $inserted_id;
				} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchDistrictAssociationBYRegionID($regionId){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT district_association_master.*, users.user_name, district_master.district_name FROM `district_association_master` INNER JOIN users ON district_association_master.user_id=users.user_id INNER JOIN district_master ON district_master.district_master_id= district_association_master.district_master_id WHERE district_association_master.status='yes' AND district_association_master.district_association_name='$regionId'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchDistrictAssociation(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT district_association_master.*, users.user_name, district_master.district_name FROM `district_association_master` INNER JOIN users ON district_association_master.user_id=users.user_id INNER JOIN district_master ON district_master.district_master_id= district_association_master.district_master_id WHERE district_association_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchLocalAssociationBYDistrict($district_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT local_association_master.*,district_master.district_name FROM `local_association_master` INNER JOIN district_master ON district_master.district_master_id=local_association_master.district_master_id WHERE local_association_master.district_master_id='$district_master_id'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchCity(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT city_master.*,district_master.district_name,state_master.state_name FROM `city_master` INNER JOIN district_master ON district_master.district_master_id=city_master.district_master_id INNER JOIN state_master ON state_master.state_master_id=city_master.state_master_id WHERE city_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchMemberCertificate(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_certificate` WHERE status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchMemberCertificateBYID($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_certificate` WHERE status='yes' AND member_details_id='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchCertificate(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `certificate_master` WHERE status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchSearchInstitution($name){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT institution_name FROM unit_leader_details WHERE institution_name LIKE '%$name%' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchAllEducationalTypes(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT educational_type.*, users.user_name FROM educational_type INNER JOIN users ON users.user_id = educational_type.user_id WHERE educational_type.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchUnitLeaders(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_details.*, local_association_master.local_association_name, district_association_master.district_association_name FROM `unit_leader_details` INNER JOIN local_association_master ON local_association_master.local_association_master_id = unit_leader_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = unit_leader_details.district_association WHERE unit_leader_details.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchUnitLeaderMaster(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_master.*,school_master.school_name,district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `unit_leader_master` INNER JOIN school_master ON unit_leader_master.school_master_id=school_master.school_master_id INNER JOIN district_master ON district_master.district_master_id=unit_leader_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=unit_leader_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=unit_leader_master.local_association_master_id WHERE local_association_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchUnitLeaderMasterBYDistrictAssociation($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_master.*,school_master.school_name,district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `unit_leader_master` INNER JOIN school_master ON unit_leader_master.school_master_id=school_master.school_master_id INNER JOIN district_master ON district_master.district_master_id=unit_leader_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=unit_leader_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=unit_leader_master.local_association_master_id WHERE local_association_master.status='yes' AND unit_leader_master.district_association_master_id='$district_association_master_id'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchUnitLeaderMasterBYAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_master.*,school_master.school_name,district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `unit_leader_master` INNER JOIN school_master ON unit_leader_master.school_master_id=school_master.school_master_id INNER JOIN district_master ON district_master.district_master_id=unit_leader_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=unit_leader_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=unit_leader_master.local_association_master_id WHERE local_association_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchUnitLeaderMasterBYLocalAssociation($local_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_master.*,school_master.school_name,district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `unit_leader_master` INNER JOIN school_master ON unit_leader_master.school_master_id=school_master.school_master_id INNER JOIN district_master ON district_master.district_master_id=unit_leader_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=unit_leader_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=unit_leader_master.local_association_master_id WHERE local_association_master.status='yes' AND unit_leader_master.local_association_master_id='$local_association_id'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchDistrictAssociationByRegionName($regionId){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM district_association_master WHERE district_name='$regionId' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchLocalAssociation(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT 
                    local_association_master.*,
                    state_master.state_name,
                    district_master.district_name,
                    users.user_name,
                    district_association_master.district_association_name
                FROM local_association_master
                INNER JOIN state_master 
                    ON local_association_master.state_master_id = state_master.state_master_id
                INNER JOIN district_master 
                    ON district_master.district_master_id = local_association_master.district_master_id
                INNER JOIN users 
                    ON local_association_master.user_id = users.user_id
                INNER JOIN district_association_master 
                    ON local_association_master.district_association_master_id = district_association_master.district_association_master_id
                WHERE local_association_master.status = 'yes'
                ORDER BY district_master.district_name ASC";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchLocalAssociationActive(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT 
                local_association_master.*,
                state_master.state_name,
                district_master.district_name,
                users.user_name,
                district_association_master.district_association_name
            FROM local_association_master
            INNER JOIN state_master 
                ON local_association_master.state_master_id = state_master.state_master_id
            INNER JOIN district_master 
                ON district_master.district_master_id = local_association_master.district_master_id
            INNER JOIN users 
                ON local_association_master.user_id = users.user_id
            INNER JOIN district_association_master 
                ON local_association_master.district_association_master_id = district_association_master.district_association_master_id
            ORDER BY district_master.district_name ASC";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchState(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT state_master.*, users.user_name FROM `state_master` INNER JOIN users ON users.user_id=state_master.user_id where state_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchDistrictAssociationBYStateID($state_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT district_association_master.*, district_master.district_name as state_district FROM `district_association_master` INNER JOIN district_master ON district_master.district_master_id = district_association_master.district_master_id WHERE district_association_master.status='yes' AND district_association_master.state_master_id = '$state_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchDistrictAssociationBYDistrictID($district_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT district_association_master.*,district_master.district_name FROM `district_association_master` INNER JOIN district_master ON district_association_master.district_master_id=district_master.district_master_id WHERE district_association_master.status='yes' AND district_association_master. district_master_id='$district_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchDistrictAssociationID($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `district_association_master` WHERE district_association_master_id='$district_association_master_id' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchUnitLeaderBYSchoolID($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `unit_leader_master` WHERE school_master_id='$school_master_id' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchUnitLeaderBYUnitLeaderID($unit_leader_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `unit_leader_master` WHERE unit_leader_master_id='$unit_leader_master_id' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
	
		function fetchDistrictBYStateID($state_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `district_master` where status='yes' and state_master_id='$state_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchDistrictByID($district_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `district_master` where district_master_id = '$district_master_id' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchDistrict(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT district_master.*, state_master.state_name, users.user_name FROM `district_master` INNER JOIN state_master ON state_master.state_master_id=district_master.state_master_id INNER JOIN users ON district_master.user_id=users.user_id WHERE district_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchAllLocalAssociationByDistrictID($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT local_association_master.*, district_master.district_name FROM `local_association_master` INNER JOIN district_master ON district_master.district_master_id= local_association_master.district_master_id WHERE local_association_master.status='yes' AND local_association_master.district_association_master_id = '$district_association_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchEventMaster(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `event_master` WHERE STATUS='yes' ORDER BY `event_master_id` DESC";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchEventFinished($date){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `event_master` WHERE status='yes' AND event_end_date<'$date' ORDER BY `event_master_id` DESC";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchEventEnrollNow($date){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `event_master` WHERE status='yes' AND event_end_date>='$date' ORDER BY `event_master_id` DESC";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchEventMemberAlreadyEnrolled($member_details_id,$event_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `event_attendence` WHERE member_details_id='$member_details_id' AND event_master_id = '$event_master_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		
		function fetchEventAlreadyEnrolled($member_details_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * 
                    FROM `event_attendence`
                    WHERE `event_master_id` IN (
                        SELECT `event_master_id` 
                        FROM `event_master`
                        WHERE `status` = 'yes'
                    ) AND member_details_id='$member_details_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchEventMasterBYMemberIDAndEventID($event_master_id,$member_details_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `event_attendence` where status='yes' AND event_master_id='$event_master_id' AND member_details_id='$member_details_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchEventMasterBYID($event_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "SELECT event_master.*,local_association_master.local_association_name,district_association_master.district_association_name FROM `event_master` INNER JOIN local_association_master ON local_association_master.local_association_master_id=event_master.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=event_master.district_association_master_id WHERE event_master.event_master_id='$event_master_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function addEventAttendence($paid_amount, $event_master_id, $member_details_id, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `event_attendence`(paid_amount, event_master_id, member_details_id, user_id, created_date, status) VALUES ('$paid_amount', '$event_master_id', '$member_details_id', '$user_id', '$created_date', '$status')"; 
			$result = $conn->query($sql);
			$event_attendence_id   = $conn->insert_id;
			if($result){
				$list = $event_attendence_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addScrollingHeading($name, $created_date,  $user_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `scrolling_heading`(name, created_date,  user_id, status) VALUES ('$name', '$created_date',  '$user_id', '$status')"; 
			$result = $conn->query($sql);
			$event_attendence_id   = $conn->insert_id;
			if($result){
				$list = $event_attendence_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchLocalAssociationByID($local_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `local_association_master` where local_association_master_id = '$local_association_master_id' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function deleteScrollingHeading($scrolling_heading_id,$status){
			$user_id = $_SESSION['user_id'];
		    $created_date = date('Y-m-d H:i:s');
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE scrolling_heading SET status = '$status', user_id = '$user_id', created_date = '$created_date' WHERE scrolling_heading_id = '$scrolling_heading_id'"; 
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchScrollingHeading(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT scrolling_heading.*,users.user_name FROM `scrolling_heading` INNER JOIN users ON users.user_id=scrolling_heading.user_id WHERE scrolling_heading.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetails(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_association_master.district_association_name, local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id WHERE member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsBYApproval(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name FROM `member_details` INNER JOIN district_master ON member_details.district_association=district_master.district_master_id  WHERE member_details.status='no' AND member_status='active'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsBYRejected(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_association_master.district_association_name, local_association_master.local_association_name, school_master.school_name FROM member_details INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN school_master ON school_master.school_master_id = member_details.school_master_id WHERE member_details.status='no' AND member_status='reject'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchTotalBullsandCubs(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT COUNT(member_details_id) as total_bul, (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'cubs') as total_cub FROM `member_details` WHERE member_type = 'bulls'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchTotalCountOnSectors(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT COUNT(member_details_id) as total_bul, (SELECT COUNT(member_details_id) FROM `member_details` WHERE status = 'yes') as total_members, (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'cub' AND status = 'yes') as total_cub, (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'scout' AND status = 'yes') as total_scout, (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'ranger' AND status = 'yes') as total_ranger, (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'rover' AND status = 'yes') as total_rover, (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'guide' AND status = 'yes') as total_guides, (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'bunnies' AND status = 'yes') as total_bunnies FROM `member_details` WHERE member_type = 'bulbul' AND status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYID($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name,state_master.state_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_details` INNER JOIN district_master ON district_master.district_master_id = member_details.district_master_id INNER JOIN state_master ON state_master.state_master_id = member_details.state_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.member_details_id='$member_details_id' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYIDForMemberDashboard($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name,state_master.state_name,district_association_master.district_association_name FROM `member_details` INNER JOIN district_master ON district_master.district_master_id = member_details.district_master_id INNER JOIN state_master ON state_master.state_master_id = member_details.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.member_details_id='$member_details_id' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYIDForDetails($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name,state_master.state_name,district_association_master.district_association_name FROM `member_details` INNER JOIN district_master ON district_master.district_master_id = member_details.district_master_id INNER JOIN state_master ON state_master.state_master_id = member_details.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.member_details_id='$member_details_id' AND member_details.status='no'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYIDForApproval($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name FROM `member_details` INNER JOIN district_master ON district_master.district_master_id = member_details.district_master_id  WHERE member_details.member_details_id='$member_details_id' AND member_details.status='no'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYIDApprovalSuperAdmin($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name FROM `member_details` INNER JOIN district_master ON district_master.district_master_id = member_details.district_master_id  WHERE member_details.member_details_id='$member_details_id' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberRegistrationBYIDForApproval($member_registration_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_registration_details.*, district_master.district_name FROM `member_registration_details` INNER JOIN district_master ON district_master.district_master_id = member_registration_details.district_master_id  WHERE member_registration_details.member_registration_details_id='$member_registration_details_id' AND member_registration_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchEvent(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT event_master.*,district_association_master.district_association_name,local_association_master.local_association_name,users.user_name FROM `event_master` INNER JOIN users ON users.user_id=event_master.user_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=event_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=event_master.local_association_master_id WHERE event_master.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchBadgesBYMemberType($member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `badge_master` WHERE badge_sector= '$member_type' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchBadgesByMemberTypeRemaining($member_type, $member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `badge_master` WHERE badge_sector= '$member_type' AND status='yes' AND badge_master_id NOT IN (SELECT badge_master_id FROM member_badges WHERE member_details_id = '$member_details_id' AND badge_active = 'active')";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchAchievementsByMemberTypeRemaining($member_type, $member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `achievement_master` WHERE achievement_sector= '$member_type' AND status='yes' AND achievement_master_id NOT IN (SELECT achievement_master_id FROM member_achievement WHERE member_details_id = '$member_details_id' AND achievement_active = 'active')";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchAchievementBYMemberType($member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `achievement_master` WHERE achievement_sector='$member_type' AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchTotalScoutsandGuides(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT COUNT(member_details_id) as total FROM `member_details` WHERE member_type IN ('scouts', 'guides') AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchTotalRangerAndRover(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT COUNT(member_details_id) as total FROM `member_details` WHERE member_type IN ('rangers', 'rovers') AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchTotalUnitLeader(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT COUNT(member_details_id) as total FROM `member_details` WHERE member_type='unit_leader'AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchool(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=school_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolCount(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=school_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.state_approval='Approved' AND school_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolBYContactNumber($contact_number){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `school_master` WHERE contact_number='$contact_number'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchStudentBYContactNumber($mobile_number){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_details` WHERE mobile_number='$mobile_number'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberRegisterationBYContactNumber($mobile_number){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_registration_details` WHERE mobile_number='$mobile_number'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchLocalAssociationIDByMobileNumber($local_association_mobile_number){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `local_association_master` WHERE local_association_mobile_number='$local_association_mobile_number'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		function fetchSchoolBYID($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=school_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.status='yes' AND school_master.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchBadge(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT badge_master.*,users.user_name FROM `badge_master` INNER JOIN users ON users.user_id=badge_master.user_id WHERE badge_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchAchievement(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT achievement_master.*,users.user_name FROM `achievement_master` INNER JOIN users ON users.user_id=achievement_master.user_id WHERE achievement_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamApprovalBYSuperAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_exam_approval` INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_exam_approval.la_approval='Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.state_approval='Not Approved' AND member_exam_approval.state_reject_reason='' AND member_exam_approval.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamApprovedBYSuperAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_exam_approval` INNER JOIN users u1 ON u1.user_id= member_exam_approval.user_id INNER JOIN users u2 ON u2.user_id=member_exam_approval.state_user_id INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_exam_approval.la_approval='Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.state_approval='Approved' AND member_exam_approval.state_reject_reason='' AND member_exam_approval.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamRejectedBYSuperAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_exam_approval` INNER JOIN users u1 ON u1.user_id= member_exam_approval.user_id INNER JOIN users u2 ON u2.user_id=member_exam_approval.state_user_id INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_exam_approval.la_approval='Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.state_approval='Not Approved' AND member_exam_approval.state_reject_reason !='' AND member_exam_approval.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesApprovalBYSuperAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_badges.*,badge_master.badge_name,member_details.member_name, local_association_master.local_association_name, district_association_master.district_association_name FROM `member_badges` INNER JOIN badge_master ON badge_master.badge_master_id=member_badges.badge_master_id  INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id WHERE member_badges.la_approval='Approved' AND member_badges.da_approval='Approved' AND member_badges.state_approval='Not Approved' AND member_badges.la_reject_reason='' AND member_badges.da_reject_reason='' AND member_badges.state_reject_reason=''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesApprovedBYSuperAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_badges.*,member_details.member_name, local_association_master.local_association_name, district_association_master.district_association_name, badge_master.badge_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_badges` INNER JOIN users u1 ON u1.user_id=member_badges.user_id INNER JOIN users u2 ON u2.user_id=member_badges.state_user_id INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN badge_master ON badge_master.badge_master_id=member_badges.badge_master_id WHERE member_badges.la_approval='Approved' AND member_badges.da_approval='Approved' AND member_badges.state_approval='Approved' AND member_badges.la_reject_reason='' AND member_badges.da_reject_reason='' AND member_badges.state_reject_reason=''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesRejectedBYSuperAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_badges.*,member_details.member_name, local_association_master.local_association_name, district_association_master.district_association_name, badge_master.badge_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_badges` INNER JOIN users u1 ON u1.user_id=member_badges.user_id INNER JOIN users u2 ON u2.user_id=member_badges.state_user_id INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN badge_master ON badge_master.badge_master_id=member_badges.badge_master_id WHERE member_badges.la_approval='Approved' AND member_badges.da_approval='Approved' AND member_badges.state_approval='Not Approved' AND member_badges.la_reject_reason='' AND member_badges.da_reject_reason='' AND member_badges.state_reject_reason !=''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberAchievementApprovalBYSuperAdmin(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_achievement.*, member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,achievement_master.achievement_name FROM `member_achievement` INNER JOIN member_details ON member_details.member_details_id=member_achievement.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN achievement_master ON achievement_master.achievement_master_id=member_achievement.achievement_master_id WHERE member_achievement.la_approval='Approved' AND member_achievement.da_approval='Approved' AND member_achievement.state_approval='Not Approved' AND member_achievement.la_reject_reason='' AND member_achievement.da_reject_reason='' AND member_achievement.state_reject_reason='' AND member_achievement.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamApproval($member_details_id, $exam_name){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `member_exam_approval` WHERE  exam_name='$exam_name' AND member_details_id='$member_details_id' AND status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchExamResult($member_details_id, $exam_name){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `exam_result` WHERE exam_name='$exam_name' AND member_details_id='$member_details_id' AND is_active='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberExamApprovalBYDistrictAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_exam_approval` INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.district_association='$member_details_id' AND member_exam_approval.la_approval='Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Not Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.status='yes' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamApprovedBYDistrictAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS user_name,u2.user_name AS user  FROM `member_exam_approval` INNER JOIN users u1 ON u1.user_id=member_exam_approval.user_id INNER JOIN users u2 ON u2.user_id=member_exam_approval.da_user_id INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.district_association='$member_details_id' AND member_exam_approval.la_approval='Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.status='yes' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamRejectedBYDistrictAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS user_name,u2.user_name AS user  FROM `member_exam_approval` INNER JOIN users u1 ON u1.user_id=member_exam_approval.user_id INNER JOIN users u2 ON u2.user_id=member_exam_approval.da_user_id INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.district_association='$member_details_id' AND member_exam_approval.la_approval='Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Not Approved' AND member_exam_approval.da_reject_reason !='' AND member_exam_approval.status='yes' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesApprovalBYDistrictAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_badges.*,member_details.member_name, local_association_master.local_association_name, district_association_master.district_association_name, badge_master.badge_name FROM `member_badges` INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN badge_master ON badge_master.badge_master_id=member_badges.badge_master_id WHERE member_details.district_association='$member_details_id' AND member_badges.la_approval='Approved' AND member_badges.la_reject_reason ='' AND member_badges.da_reject_reason ='' AND member_badges.da_approval='Not Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesApprovedBYDistrictAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_badges.*,member_details.member_name, local_association_master.local_association_name, district_association_master.district_association_name, badge_master.badge_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_badges` INNER JOIN users u1 ON u1.user_id=member_badges.user_id INNER JOIN users u2 ON u2.user_id=member_badges.da_user_id INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN badge_master ON badge_master.badge_master_id=member_badges.badge_master_id WHERE member_details.district_association='$member_details_id' AND member_badges.la_approval='Approved' AND member_badges.la_reject_reason ='' AND member_badges.da_reject_reason ='' AND member_badges.da_approval='Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesRejetedBYDistrictAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_badges.*,member_details.member_name, local_association_master.local_association_name, district_association_master.district_association_name, badge_master.badge_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_badges` INNER JOIN users u1 ON u1.user_id=member_badges.user_id INNER JOIN users u2 ON u2.user_id=member_badges.da_user_id INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN badge_master ON badge_master.badge_master_id=member_badges.badge_master_id WHERE member_details.district_association='$member_details_id' AND member_badges.la_approval='Approved' AND member_badges.la_reject_reason ='' AND member_badges.da_reject_reason !='' AND member_badges.da_approval='Not Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function updateApprovalBadgesByDistrictAssociation($da_approval,  $da_user_id, $da_approval_timestamp, $member_badge_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_badges` SET 
			`da_approval` = '$da_approval',
			`da_user_id` = '$da_user_id',
			`da_approval_timestamp` = '$da_approval_timestamp'
			WHERE `member_badge_id` = '$member_badge_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchMemberAchievementhApprovalBYDistrictAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_achievement.*, member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,achievement_master.achievement_name FROM `member_achievement` INNER JOIN member_details ON member_details.member_details_id=member_achievement.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN achievement_master ON achievement_master.achievement_master_id=member_achievement.achievement_master_id WHERE member_details.district_association='$member_details_id' AND member_achievement.la_approval='Approved' AND member_achievement.la_reject_reason='' AND member_achievement.da_approval='Not Approved' AND member_achievement.da_reject_reason=''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchGroup(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT group_master.*,district_association_master.district_association_name,district_master.district_name,state_master.state_name,school_master.school_name,users.user_name,local_association_master.local_association_name FROM `group_master` INNER JOIN district_association_master ON district_association_master.district_association_master_id=group_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=group_master.district_master_id INNER JOIN state_master ON state_master.state_master_id=group_master.state_master_id INNER JOIN school_master ON school_master.school_master_id=group_master.school_master_id INNER JOIN users ON users.user_id=group_master.user_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=group_master.local_association_master_id WHERE group_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolMasterBYID($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT 
                        school_master.*, 
                        users.user_name, 
                        state_master.state_name, 
                        et_it.educational_type_name AS institution_type_name, 
                        et_el.educational_type_name AS education_level_name, 
                        et_es.educational_type_name AS education_system_name, 
                        district_master.district_name 
                    FROM 
                        school_master 
                    INNER JOIN users 
                        ON users.user_id = school_master.user_id 
                    INNER JOIN state_master 
                        ON state_master.state_master_id = school_master.state_master_id 
                    INNER JOIN district_master 
                        ON district_master.district_master_id = school_master.district_master_id 
                    INNER JOIN educational_type AS et_it 
                        ON et_it.educational_type_id = school_master.institution_type 
                    INNER JOIN educational_type AS et_el 
                        ON et_el.educational_type_id = school_master.education_level 
                    INNER JOIN educational_type AS et_es 
                        ON et_es.educational_type_id = school_master.education_system 
                    WHERE 
                        school_master.status = 'yes' 
                        AND school_master.school_master_id = '$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function deleteState($state_master_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `state_master` SET status = '$status' WHERE state_master_id = '$state_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function rejectMember($member_details_id, $member_reject_reason, $member_status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `member_details` SET member_status = '$member_status',member_reject_reason = '$member_reject_reason' WHERE member_details_id = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function updateMemberStatus($member_details_id,$status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `member_details` SET status = '$status' WHERE member_details_id = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function updateLocalStatus($local_association_master_id,$status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `local_association_master` SET status = '$status' WHERE local_association_master_id = '$local_association_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function updateUserStatus($member_details_id,$status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `users` SET status='$status' WHERE role='member' AND member_details_id='$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function updateUserStatusOfLocal($local_association_master_id,$status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql="UPDATE `users` SET status='$status' WHERE role='local_association' AND member_details_id ='$local_association_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function deletegroup($group_master_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `group_master` SET status = '$status' WHERE group_master_id = '$group_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function deleteSchool($school_master_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `school_master` SET status = '$status' WHERE school_master_id = '$school_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function deletedistrict($district_association_master_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `district_association_master` SET status = '$status' WHERE district_association_master_id = '$district_association_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function userLoginValidation($mobile_no, $password){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="SELECT * FROM `users` WHERE  `mobile_no` = '$mobile_no' AND `password` = '$password' AND status='yes'";
			$result=$conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchChatByUniqueId($chat_unique_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `internal_messages` WHERE chat_unique_id = '$chat_unique_id' AND status='yes' ORDER BY created_date ASC";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMsgDocumentByChatId($internal_messages_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `internal_message_documents` WHERE internal_messages_id = '$internal_messages_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function readMessageByChatId($chat_unique_id, $to_user_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "UPDATE internal_messages SET read_status = 'yes' WHERE chat_unique_id = '$chat_unique_id' AND to_user_id = '$to_user_id'";
    		$result = $conn->query($sql);
    		$mysqli_affected_rows = $conn->affected_rows;
    		if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
    			$list = 1;
    		} else {
    			$list = 0;
    		}
    		return $list;
    	}
		//2025-03-10
		function fetchSubjectOfMemberType($member_type){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT DISTINCT exam_name FROM `subject` WHERE member_type = '$member_type'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchLocalAssociationBYDistrictAssociation($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT local_association_master.*,district_association_master.district_association_name,district_master.district_name,state_master.state_name,users.user_name FROM `local_association_master` INNER JOIN district_association_master ON district_association_master.district_association_master_id = local_association_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=local_association_master.district_master_id INNER JOIN state_master ON state_master.state_master_id=local_association_master.state_master_id INNER JOIN users ON users.user_id=local_association_master.user_id WHERE local_association_master.district_association_master_id= '$district_association_master_id' AND local_association_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchLocalAssociationBYDistrictAssociationActive($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT local_association_master.*,district_association_master.district_association_name,district_master.district_name,state_master.state_name,users.user_name FROM `local_association_master` INNER JOIN district_association_master ON district_association_master.district_association_master_id = local_association_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=local_association_master.district_master_id INNER JOIN state_master ON state_master.state_master_id=local_association_master.state_master_id INNER JOIN users ON users.user_id=local_association_master.user_id WHERE local_association_master.district_association_master_id= '$district_association_master_id'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchUnitLeadersByDistrict($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_details.*, local_association_master.local_association_name, district_association_master.district_association_name FROM `unit_leader_details` INNER JOIN local_association_master ON local_association_master.local_association_master_id = unit_leader_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = unit_leader_details.district_association WHERE unit_leader_details.district_association = '$district_association_id' AND unit_leader_details.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchUnitsByDistrict($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_master.*, local_association_master.local_association_name, district_association_master.district_association_name FROM `unit_leader_master` INNER JOIN local_association_master ON local_association_master.local_association_master_id = unit_leader_master.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = unit_leader_master.district_association_master_id WHERE unit_leader_master.district_association_master_id = '$district_association_id' AND unit_leader_master.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchGroupByDistrict($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT group_master.*,district_association_master.district_association_name,district_master.district_name,state_master.state_name,school_master.school_name,users.user_name,local_association_master.local_association_name FROM `group_master` INNER JOIN district_association_master ON district_association_master.district_association_master_id=group_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=group_master.district_master_id INNER JOIN state_master ON state_master.state_master_id=group_master.state_master_id INNER JOIN school_master ON school_master.school_master_id=group_master.school_master_id INNER JOIN users ON users.user_id=group_master.user_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=group_master.local_association_master_id WHERE group_master.district_association_master_id = '$district_association_id' AND group_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolByDistrict($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_association_master.district_association_name,district_master.district_name,local_association_master.local_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.district_association_master_id = '$district_association_id' AND school_master.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function updateUser($member_details_id,$user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `member_details` SET user_id = '$user_id' WHERE member_details_id = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function updateMemberIDUser($member_details_id,$user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `users` SET member_details_id = '$member_details_id' WHERE user_id = '$user_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function updateMemberRestrationUser($member_registration_details_id,$user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql="UPDATE `member_registration_details` SET user_id = '$user_id' WHERE member_registration_details_id = '$member_registration_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchSchoolCreatedBYLocal($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_association_master.district_association_name,district_master.district_name,local_association_master.local_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.district_association_master_id = '$district_association_id' AND school_master.status = 'yes' AND school_master.da_approval='Not Approved' AND school_master.da_reject_reason = '' ";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolApprovedByDistrictAssociation($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*,state_master.state_name, district_association_master.district_association_name, district_master.district_name, local_association_master.local_association_name,u1.user_name AS user_name,u2.user_name AS user FROM school_master INNER JOIN users u1 ON u1.user_id=school_master.user_id  INNER JOIN users u2 ON u2.user_id=school_master.da_user_id INNER JOIN state_master ON state_master.state_master_id = school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id = school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id WHERE school_master.district_association_master_id = '$district_association_master_id' AND school_master.status = 'yes' AND school_master.da_approval = 'Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolApprovedBYState(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, u1.user_name AS user_name, u2.user_name AS user, state_master.state_name, district_association_master.district_association_name, district_master.district_name, local_association_master.local_association_name FROM school_master INNER JOIN users u1 ON u1.user_id = school_master.user_id INNER JOIN users u2 ON u2.user_id = school_master.state_user_id INNER JOIN state_master ON state_master.state_master_id = school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id = school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id WHERE school_master.status = 'yes' AND school_master.state_approval = 'Approved' AND school_master.state_reject_reason = ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolRejectedByState(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*,u1.user_name AS user_name,u2.user_name AS user, state_master.state_name, district_association_master.district_association_name,district_master.district_name,local_association_master.local_association_name FROM `school_master` INNER JOIN users u1 ON u1.user_id=school_master.user_id INNER JOIN users u2 ON u2.user_id=school_master.state_user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.status = 'yes' AND school_master.state_approval = 'Not Approved' AND school_master.state_reject_reason != ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolApprovedByAllDistrictAssociation(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*,users.user_name,state_master.state_name, district_association_master.district_association_name, district_master.district_name, local_association_master.local_association_name FROM school_master INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id = school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id = school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id WHERE school_master.status = 'yes' AND school_master.da_approval = 'Approved' AND school_master.state_approval = 'Not Approved' AND school_master.state_reject_reason = ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolRejectedByDistrictAssociation($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*,state_master.state_name, district_association_master.district_association_name,district_master.district_name,local_association_master.local_association_name,u1.user_name AS user_name,u2.user_name AS user FROM `school_master` INNER JOIN users u1 ON u1.user_id=school_master.user_id INNER JOIN users u2 ON u2.user_id=school_master.da_user_id INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.district_association_master_id = '$district_association_id' AND school_master.status = 'yes' AND school_master.da_approval='Not Approved' AND school_master.da_reject_reason != ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchUnitLeadersByLocal($local_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT unit_leader_details.*, local_association_master.local_association_name, district_association_master.district_association_name FROM `unit_leader_details` INNER JOIN local_association_master ON local_association_master.local_association_master_id = unit_leader_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = unit_leader_details.district_association WHERE unit_leader_details.local_association_master_id = '$local_association_id' AND unit_leader_details.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
    			while($row = mysqli_fetch_assoc($result)){
    				array_push($list, $row);
    			}
    		} else {
    			$list = 0;
    		}
    		return $list;	
		}
		
		function fetchGroupByLocal($local_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT group_master.*,district_association_master.district_association_name,district_master.district_name,state_master.state_name,school_master.school_name,users.user_name,local_association_master.local_association_name FROM `group_master` INNER JOIN district_association_master ON district_association_master.district_association_master_id=group_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=group_master.district_master_id INNER JOIN state_master ON state_master.state_master_id=group_master.state_master_id INNER JOIN school_master ON school_master.school_master_id=group_master.school_master_id INNER JOIN users ON users.user_id=group_master.user_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=group_master.local_association_master_id WHERE group_master.local_association_master_id = '$local_association_id' AND group_master.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolByLocal($local_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_master.district_name, local_association_master.local_association_name,district_association_master.district_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=school_master.district_association_master_id WHERE school_master.local_association_master_id = '$local_association_master_id' AND school_master.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolByDistrictASsociation($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_master.district_name, local_association_master.local_association_name,district_association_master.district_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=school_master.district_association_master_id WHERE school_master.district_association_master_id = '$district_association_master_id' AND school_master.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsByLocal($local_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name, district_association_master.district_association_name, local_association_master.local_association_name FROM `member_details` INNER JOIN district_master ON member_details.district_association=district_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.local_association_master_id  = '$local_association_id' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchTotalCountOnSectorsBySchool($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT COUNT(member_details_id) as total_members, 
                (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'bulbul' AND school_master_id = '$school_master_id' AND status = 'yes') as total_bul,
                (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'cub' AND school_master_id = '$school_master_id' AND status = 'yes') as total_cub, 
                (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'scout' AND school_master_id = '$school_master_id' AND status = 'yes') as total_scout, 
                (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'guide' AND school_master_id = '$school_master_id' AND status = 'yes') as total_guides,
                (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'ranger' AND school_master_id = '$school_master_id' AND status = 'yes') as total_ranger, 
                (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'rover' AND school_master_id = '$school_master_id' AND status = 'yes') as total_rover,  
                (SELECT COUNT(member_details_id) FROM `member_details` WHERE member_type = 'bunnies' AND school_master_id = '$school_master_id' AND status = 'yes') as total_bunnies
                FROM `member_details` WHERE school_master_id = '$school_master_id' AND status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchTotalCountMembersOfDistrict($district_association_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_type, COUNT(*) AS member_count FROM member_details WHERE status = 'yes' AND district_association = '$district_association_id' GROUP BY member_type";
			$result=$conn->query($sql);
			if($result){
					while($row = mysqli_fetch_assoc($result)){
						array_push($list, $row);
					}
				} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchTotalCountMembersOfLocal($local_association_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_type, COUNT(*) AS member_count FROM member_details WHERE status = 'yes' AND local_association_master_id = '$local_association_id' GROUP BY member_type";
			$result=$conn->query($sql);
			if($result){
					while($row = mysqli_fetch_assoc($result)){
						array_push($list, $row);
					}
				} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchTotalCountMembersOfSchool($school_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_type, COUNT(*) AS member_count FROM member_details WHERE status = 'yes' AND school_master_id  = '$school_master_id' GROUP BY member_type";
			$result=$conn->query($sql);
			if($result){
					while($row = mysqli_fetch_assoc($result)){
						array_push($list, $row);
					}
				} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchStudent(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchStudentActive(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.member_status='active'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchStudentBySchool($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.status='yes' AND member_details.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberResgistration($member_registration_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_registration_details` WHERE member_registration_details_id='$member_registration_details_id' AND school_approval='Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchStudentBySchoolActive($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.member_status='active' AND member_details.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchStudentByMemberRegistration($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_registration_details.*,school_master.school_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_registration_details` INNER JOIN school_master ON school_master.school_master_id=member_registration_details.school_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_registration_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_registration_details.local_association_master_id WHERE member_registration_details.status='yes' AND member_registration_details.school_approval='Not Approved' AND member_registration_details.school_reject_reason='' AND member_registration_details.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchStudentByMembertype($school_master_id,$types_list){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, 
                   school_master.school_name,
                   district_association_master.district_association_name,
                   local_association_master.local_association_name
                   FROM member_details
            INNER JOIN school_master 
                ON school_master.school_master_id = member_details.school_master_id
            INNER JOIN district_association_master 
                ON district_association_master.district_association_master_id = member_details.district_association
            INNER JOIN local_association_master 
                ON local_association_master.local_association_master_id = member_details.local_association_master_id
            WHERE member_details.status='yes' 
              AND member_details.school_master_id = '$school_master_id'
              AND member_details.member_type IN ($types_list)";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchStudentByLocal($local_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.status='yes' AND member_details.local_association_master_id='$local_association_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamApprovalBYLocalAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_exam_approval` INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.local_association_master_id='$member_details_id' AND member_exam_approval.la_approval='Not Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Not Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.state_approval='Not Approved' AND member_exam_approval.state_reject_reason='' AND member_exam_approval.status='yes' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamApprovedBYLocalAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_exam_approval` INNER JOIN users u1 ON u1.user_id=member_exam_approval.user_id INNER JOIN users u2 ON u2.user_id=member_exam_approval.la_user_id INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.local_association_master_id='$member_details_id' AND member_exam_approval.la_approval='Approved' AND member_exam_approval.la_reject_reason='' AND member_exam_approval.da_approval='Not Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.state_approval='Not Approved' AND member_exam_approval.state_reject_reason='' AND member_exam_approval.status='yes' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberExamRejectedBYLocalAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_exam_approval.*,member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS user_name,u2.user_name AS user FROM `member_exam_approval` INNER JOIN users u1 ON u1.user_id=member_exam_approval.user_id INNER JOIN users u2 ON u2.user_id=member_exam_approval.la_user_id INNER JOIN member_details ON member_details.member_details_id=member_exam_approval.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.local_association_master_id='37' AND member_exam_approval.la_approval='Not Approved'  AND member_exam_approval.la_reject_reason !='' AND member_exam_approval.da_approval='Not Approved' AND member_exam_approval.da_reject_reason='' AND member_exam_approval.state_approval='Not Approved' AND member_exam_approval.state_reject_reason='' AND member_exam_approval.status='yes' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function updateApprovalExamByLocalAssociation($la_approval_timestamp,  $member_exam_approval_id, $la_user_id, $la_approval){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_exam_approval` SET 
			`la_approval_timestamp` = '$la_approval_timestamp',
			`la_user_id` = '$la_user_id',
			`la_approval` = '$la_approval'
			WHERE `member_exam_approval_id` = '$member_exam_approval_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectExam($la_approval_timestamp, $la_reject_reason, $member_exam_approval_id, $la_user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_exam_approval` SET 
			`la_reject_reason` = '$la_reject_reason',
			`la_approval_timestamp` = '$la_approval_timestamp',
			`la_user_id` = '$la_user_id'
			WHERE `member_exam_approval_id` = '$member_exam_approval_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectSchoolBYDistrictAssociation($da_approval_timestamp, $da_user_id, $school_master_id, $da_reject_reason, $da_approval){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `school_master` SET 
			`da_reject_reason` = '$da_reject_reason',
			`da_approval_timestamp` = '$da_approval_timestamp',
			`da_user_id` = '$da_user_id',
			`da_approval` = '$da_approval'
			WHERE `school_master_id` = '$school_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		function rejectSchoolBYState($state_approval_timestamp, $state_user_id, $school_master_id, $state_reject_reason, $state_approval){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `school_master` SET 
			`state_reject_reason` = '$state_reject_reason',
			`state_approval_timestamp` = '$state_approval_timestamp',
			`state_user_id` = '$state_user_id',
			`state_approval` = '$state_approval'
			WHERE `school_master_id` = '$school_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalSchoolByDistrictAssociation($school_master_id, $da_user_id, $da_approval, $da_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `school_master` SET 
			`da_user_id` = '$da_user_id',
			`da_approval` = '$da_approval',
			`da_approval_timestamp` = '$da_approval_timestamp'
			WHERE `school_master_id` = '$school_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalSchoolBystate($school_master_id, $state_user_id, $state_approval, $state_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `school_master` SET 
			`state_user_id` = '$state_user_id',
			`state_approval` = '$state_approval',
			`state_approval_timestamp` = '$state_approval_timestamp'
			WHERE `school_master_id` = '$school_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateSchoolUser($school_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `users` SET status='yes' WHERE member_details_id='$school_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalExamByDistrictAssociation($da_user_id,  $member_exam_approval_id, $da_approval, $da_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_exam_approval` SET 
			`da_user_id` = '$da_user_id',
			`da_approval` = '$da_approval',
			`da_approval_timestamp` = '$da_approval_timestamp'
			WHERE `member_exam_approval_id` = '$member_exam_approval_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesApprovalBYLocalAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_badges.*,member_details.member_name, local_association_master.local_association_name, district_association_master.district_association_name, badge_master.badge_name FROM `member_badges` INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN badge_master ON badge_master.badge_master_id=member_badges.badge_master_id WHERE member_badges.la_approval='Not Approved' AND member_badges.da_approval='Not Approved' AND member_badges.state_approval='Not Approved' AND member_badges.la_reject_reason='' AND member_badges.da_reject_reason='' AND member_badges.state_reject_reason ='' AND member_details.status='yes' AND member_details.local_association_master_id='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesApprovedBYLocalAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT 
                member_badges.*,
                member_details.member_name,
                local_association_master.local_association_name,
                district_association_master.district_association_name,
                badge_master.badge_name,
                u1.user_name AS user_name,
                u2.user_name AS user
            FROM member_badges
            INNER JOIN users u1 
                ON u1.user_id = member_badges.user_id
            INNER JOIN users u2 
                ON u2.user_id = member_badges.la_user_id
            INNER JOIN member_details 
                ON member_details.member_details_id = member_badges.member_details_id
            INNER JOIN local_association_master 
                ON local_association_master.local_association_master_id = member_details.local_association_master_id
            INNER JOIN district_association_master 
                ON member_details.district_association = district_association_master.district_association_master_id
            INNER JOIN badge_master 
                ON badge_master.badge_master_id = member_badges.badge_master_id
            WHERE member_badges.la_approval = 'Approved'
              AND member_badges.da_approval = 'Not Approved'
              AND member_badges.state_approval = 'Not Approved'
              AND member_badges.la_reject_reason = ''
              AND member_badges.da_reject_reason = ''
              AND member_badges.state_reject_reason = ''
              AND member_details.status = 'yes'
              AND member_details.local_association_master_id = '$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesRejectedBYLocalAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT 
                member_badges.*,
                member_details.member_name,
                local_association_master.local_association_name,
                district_association_master.district_association_name,
                badge_master.badge_name,
                u1.user_name AS user_name,
                u2.user_name AS user
            FROM member_badges
            INNER JOIN users u1 
                ON u1.user_id = member_badges.user_id
            INNER JOIN users u2 
                ON u2.user_id = member_badges.la_user_id
            INNER JOIN member_details 
                ON member_details.member_details_id = member_badges.member_details_id
            INNER JOIN local_association_master 
                ON local_association_master.local_association_master_id = member_details.local_association_master_id
            INNER JOIN district_association_master 
                ON member_details.district_association = district_association_master.district_association_master_id
            INNER JOIN badge_master 
                ON badge_master.badge_master_id = member_badges.badge_master_id
            WHERE member_badges.la_approval = 'Not Approved'
              AND member_badges.da_approval = 'Not Approved'
              AND member_badges.state_approval = 'Not Approved'
              AND member_badges.la_reject_reason != ''
              AND member_badges.da_reject_reason = ''
              AND member_badges.state_reject_reason = ''
              AND member_details.status = 'yes'
              AND member_details.local_association_master_id = '$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function addStudent($state_master_id, $district_master_id, $district_association, $local_association_master_id, $mobile_number, $member_name, $father_name, $mother_name, $email_id, $dob, $gender, $present_advancement, $member_type, $address_communication, $school_master_id, $created_date, $user_id, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "INSERT INTO `member_details`(state_master_id  ,district_master_id, district_association, local_association_master_id, mobile_number, member_name, father_name, mother_name, email_id, dob, gender, present_advancement, member_type, address_communication, school_master_id, created_date, user_id, status) VALUES ('$state_master_id', '$district_master_id', '$district_association', '$local_association_master_id', '$mobile_number', '$member_name', '$father_name', '$mother_name', '$email_id', '$dob', '$gender', '$present_advancement', '$member_type', '$address_communication', '$school_master_id', '$created_date', '$user_id', '$status')"; 
			$result = $conn->query($sql);
			$member_details_id   = $conn->insert_id;
			if($result){
				$list = $member_details_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function addExamapproval($member_details_id, $exam_name, $user_id, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_exam_approval`(member_details_id, exam_name, user_id, created_date, status) VALUES ('$member_details_id', '$exam_name', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchAllUser(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `users` WHERE status = 'yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function addSubject($achievement_master_id, $exam_name, $member_type, $group_no, $subject_title, $subject_name, $subject_type, $user_id, $created_date, $is_active){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `subject`(achievement_master_id, exam_name, member_type, group_no, subject_title, subject_name, subject_type, user_id, created_date, is_active) VALUES ('$achievement_master_id', '$exam_name', '$member_type', '$group_no', '$subject_title', '$subject_name', '$subject_type', '$user_id', '$created_date', '$is_active')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchSubjectOfMemberExamType($member_type, $exam_name){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `subject` WHERE member_type = '$member_type' AND exam_name = '$exam_name'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchLocalAssociationForApproval(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT local_association_master.*,district_association_master.district_association_name FROM `local_association_master` INNER JOIN district_association_master ON district_association_master.district_association_master_id = local_association_master.district_association_master_id WHERE local_association_master.status = 'no' AND local_association_master.reject_reason = ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolDetailsForApprovalOfDistrict($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*,local_association_master.local_association_name FROM `school_master` INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id WHERE school_master.district_association_master_id = '$district_association_master_id' AND school_master.status = 'no' AND school_master.reject_reason = ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsForApprovalOfDistrict($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_association_master.district_association_name, local_association_master.local_association_name, school_master.school_name FROM `member_details` INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN school_master ON school_master.school_master_id = member_details.school_master_id WHERE member_details.status='no' AND member_status='active' AND member_details.district_association = '$district_association_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsCountofDistrictAssocia($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_association_master.district_association_name, local_association_master.local_association_name, school_master.school_name FROM `member_details` INNER JOIN district_association_master ON member_details.district_association=district_association_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN school_master ON school_master.school_master_id = member_details.school_master_id WHERE member_details.status='yes' AND member_status='active' AND member_details.district_association = '$district_association_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchRejectedLocalAssociationDetails(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT local_association_master.*,district_association_master.district_association_name FROM `local_association_master` INNER JOIN district_association_master ON district_association_master.district_association_master_id = local_association_master.district_association_master_id WHERE local_association_master.status = 'no' AND local_association_master.reject_reason != ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchRejectedSchoolDetails(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, local_association_master.local_association_name FROM `school_master` INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id WHERE school_master.status = 'no' AND school_master.reject_reason != ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberTypeBYIDSchoolBYID($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT DISTINCT member_type FROM `member_details`WHERE school_master_id=$school_master_id AND status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYMemberType($member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN local_association_master ON member_details.local_association_master_id=local_association_master.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.member_type='$member_type' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function updateExamStatus($member_details_id, $group_no ,$subject_id, $subject_title, $subject_name, $date_of_passing, $exam_name, $created_date, $is_active){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `exam_result`(member_details_id, group_no ,subject_id, subject_title, subject_name, date_of_passing, exam_name, created_date, is_active) VALUES ('$member_details_id', '$group_no' ,'$subject_id', '$subject_title', '$subject_name', '$date_of_passing', '$exam_name', '$created_date', '$is_active')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchResultOfMember($member_details_id, $subject_id, $exam_name){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT exam_result.*, subject.exam_name FROM `exam_result` INNER JOIN subject ON subject.subject_id = exam_result.subject_id WHERE exam_result.member_details_id = '$member_details_id' AND subject.exam_name = '$exam_name' AND exam_result.subject_id = '$subject_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function updateProfile($member_name, $father_name ,$mother_name, $mobile_number, $email_id, $uid_no, $dob, $doj, $date_of_investiture, $date_of_leaving, $unit_pin, $address_communication, $unit_address, $signature_member, $signature_cm, $signature_fl, $troop_or_company, $crew_or_team, $user_id, $member_details_id, $aadhar_no, $created_date, $status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE member_details SET 
			member_name = '$member_name', 
			father_name = '$father_name', 
			mother_name = '$mother_name', 
			mobile_number = '$mobile_number', 
			email_id = '$email_id', 
			uid_no = '$uid_no', 
			dob = '$dob', 
			doj = '$doj', 
			date_of_investiture = '$date_of_investiture', 
			date_of_leaving = '$date_of_leaving', 
			unit_pin = '$unit_pin', 
			address_communication = '$address_communication', 
			unit_address = '$unit_address', 
			signature_member = '$signature_member', 
			signature_cm = '$signature_cm', 
			signature_fl = '$signature_fl', 
			troop_or_company = '$troop_or_company', 
			crew_or_team = '$crew_or_team', 
			user_id = '$user_id', 
			aadhar_no = '$aadhar_no', 
			created_date = '$created_date', 
			status = '$status'
			WHERE member_details_id = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function addMemberBadge($badge_active, $member_details_id, $badge_master_id, $user_id, $created_date, $status){
		    $connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_badges` (badge_active, member_details_id, badge_master_id, user_id, created_date, status) VALUES ('$badge_active', '$member_details_id', '$badge_master_id', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function addMemberAchievement($achievement_active, $member_details_id, $achievement_master_id, $user_id, $created_date, $status){
		    $connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "INSERT INTO `member_achievement`(achievement_active, member_details_id, achievement_master_id, user_id, created_date, status) VALUES ('$achievement_active', '$member_details_id', '$achievement_master_id', '$user_id', '$created_date', '$status')";
			$result = $conn->query($sql);
			$state_master_id   = $conn->insert_id;
			if($result){
				$list = $state_master_id;
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberBadge($member_details_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_badges.*, badge_master.badge_name, badge_master.badge_sector, badge_master.badge_image_path, member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_badges` INNER JOIN badge_master ON badge_master.badge_master_id = member_badges.badge_master_id INNER JOIN member_details ON member_details.member_details_id=member_badges.member_details_id INNER JOIN local_association_master ON member_details.local_association_master_id=local_association_master.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_badges.status = 'yes' AND member_badges.member_details_id = '$member_details_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		
		function fetchMemberAchievement($member_details_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_achievement.*, achievement_master.achievement_name, achievement_master.achievement_sector, achievement_master.achievement_image_path, member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_achievement` INNER JOIN achievement_master ON achievement_master.achievement_master_id = member_achievement.achievement_master_id INNER JOIN member_details ON member_details.member_details_id=member_achievement.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_achievement.status = 'yes' AND member_achievement.member_details_id = '$member_details_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberDetailsBYDistrictAssociationBYID($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.district_association='$district_association_id' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberAchievementApprovalBYLocalAssociation($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_achievement.*, member_details.member_name,local_association_master.local_association_name,district_association_master.district_association_name,achievement_master.achievement_name FROM `member_achievement` INNER JOIN member_details ON member_details.member_details_id=member_achievement.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN achievement_master ON achievement_master.achievement_master_id=member_achievement.achievement_master_id WHERE  member_details.local_association_master_id='$member_details_id' AND member_achievement.la_approval='Not Approved' AND member_achievement.da_approval='Not Approved' AND member_achievement.state_approval='Not Approved' AND member_achievement.la_reject_reason='' AND member_achievement.da_reject_reason='' AND member_achievement.state_reject_reason='' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function updateApprovalAchievementByLocalAssociation($la_approval, $member_achievement_id,  $la_user_id, $la_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "UPDATE `member_achievement` SET 
			`la_user_id` = '$la_user_id',
			`la_approval` = '$la_approval',
			`la_approval_timestamp` = '$la_approval_timestamp'
			WHERE `member_achievement_id` = '$member_achievement_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateMemberAchievementActive($member_achievement_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "UPDATE `member_achievement` SET achievement_active='active' WHERE member_achievement_id='$member_achievement_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYLocalAndDistrictAssociation($local_association_master_id,$district_association){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT member_details.*, district_association_master.district_association_name, local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association INNER JOIN  local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id WHERE member_details.local_association_master_id='$local_association_master_id' AND district_association='$district_association' AND member_details.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchMemberBYMemberTypeANDMemberDetailsBYID($member_type,$member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,local_association_master.local_association_name, district_association_master.district_association_name FROM member_details INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association WHERE member_details.member_type = '$member_type' AND member_details.member_details_id = '$member_details_id' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYDAAndLAAndSchoolBYID($district_association_id,$local_association_master_id,$school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, local_association_master.local_association_name, district_association_master.district_association_name,school_master.school_name FROM member_details INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id WHERE member_details.status='yes' AND member_details.district_association='$district_association_id' AND member_details.local_association_master_id='$local_association_master_id' AND member_details.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYLAAndSchoolAndMemberDetailsID($local_association_master_id,$school_master_id,$member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, local_association_master.local_association_name, district_association_master.district_association_name,school_master.school_name FROM member_details INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id WHERE member_details.status='yes' AND member_details.member_details_id='$member_details_id' AND member_details.local_association_master_id='$local_association_master_id' AND member_details.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYDALASchoolAndMemberType($district_association_id,$local_association_master_id,$school_master_id,$member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, local_association_master.local_association_name, district_association_master.district_association_name,school_master.school_name FROM member_details INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id WHERE member_details.status='yes' AND member_details.district_association='$district_association_id' AND member_details.local_association_master_id='$local_association_master_id' AND member_details.school_master_id='$school_master_id' AND member_details.member_type='$member_type'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}	
		
		function fetchMemberBYMemberDetailsIDLASchoolAndMemberType($member_details_id,$local_association_master_id,$school_master_id,$member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, local_association_master.local_association_name, district_association_master.district_association_name,school_master.school_name FROM member_details INNER JOIN local_association_master ON local_association_master.local_association_master_id = member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = member_details.district_association INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id WHERE member_details.status='yes' AND member_details.member_details_id='$member_details_id' AND member_details.local_association_master_id='$local_association_master_id' AND member_details.school_master_id='$school_master_id' AND member_details.member_type='$member_type'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchLocalAssociationByRoleID($member_details_id, $role){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT users.*, local_association_master.local_association_name FROM `users` INNER JOIN local_association_master ON local_association_master.local_association_master_id = users.member_details_id WHERE users.member_details_id = '$member_details_id' AND users.role = '$role' AND users.status = 'yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBYIDSchoolBYID($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_details`INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id WHERE member_details.status='yes' AND member_details.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchUserBySchoolmasterID($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT users.*,school_master.school_name FROM `users` INNER JOIN school_master ON school_master.school_master_id=users.member_details_id WHERE users.member_details_id='$school_master_id' AND role='school'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchUserByDistrictAssociationID($district_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT users.*,district_association_master.district_association_name FROM `users` INNER JOIN district_association_master ON district_association_master.district_association_master_id=users.member_details_id WHERE users.member_details_id='$district_association_master_id' AND users.role='district_association'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolBYLocalAssociationBYID($local_association_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT * FROM `school_master` WHERE local_association_master_id='$local_association_master_id'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchuserBYMemberdetailsID($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT users.*,member_details.member_name FROM `users` INNER JOIN member_details ON member_details.member_details_id=users.member_details_id WHERE users.member_details_id='$member_details_id' AND users.role='member' AND users.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchUserSchoolDetailsBYLAByID($school_master_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT users.*,school_master.school_name FROM `users` INNER JOIN school_master ON school_master.school_master_id=users.member_details_id WHERE users.member_details_id='$school_master_id' AND role='school' AND users.status='yes'";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
		
		function fetchUserBYLocalAssociationBYID($local_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT users.*, local_association_master.local_association_name FROM `users` INNER JOIN local_association_master ON local_association_master.local_association_master_id=users.member_details_id WHERE users.role='local_association' AND users.member_details_id='$local_association_master_id' AND users.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function closeTicket($chat_unique_id, $chat_status){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `internal_messages` SET 
			`chat_status` = '$chat_status'
			WHERE `chat_unique_id` = '$chat_unique_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsForPrintReport(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.member_details_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadgesActive($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_badges` WHERE state_approval='Approved' AND badge_active='active' AND status='yes' AND member_details_id='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberBadges($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_badges` WHERE status='yes' AND member_details_id='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberAchievementActive($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT * FROM `member_achievement` WHERE state_approval='Approved' AND achievement_active='active' AND status='yes' AND member_details_id='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function rejectExamofDistrictAssociation($da_approval_timestamp, $da_user_id, $member_exam_approval_id, $da_reject_reason){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_exam_approval` SET 
			`da_user_id` = '$da_user_id',
			`da_approval_timestamp` = '$da_approval_timestamp',
			`da_reject_reason` = '$da_reject_reason'
			WHERE `member_exam_approval_id` = '$member_exam_approval_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalExamBySuperAdmin($member_exam_approval_id, $state_user_id, $state_approval, $state_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_exam_approval` SET 
			`state_user_id` = '$state_user_id',
			`state_approval` = '$state_approval',
			`state_approval_timestamp` = '$state_approval_timestamp'
			WHERE `member_exam_approval_id` = '$member_exam_approval_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectExamBySuperAdmin($state_approval_timestamp, $member_exam_approval_id, $state_reject_reason, $state_user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_exam_approval` SET 
			`state_reject_reason` = '$state_reject_reason',
			`state_approval_timestamp` = '$state_approval_timestamp',
			`state_user_id` = '$state_user_id'
			WHERE `member_exam_approval_id` = '$member_exam_approval_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectBadgeBYLA($la_approval_timestamp, $la_reject_reason, $member_badge_id, $la_user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_badges` SET 
			`la_reject_reason` = '$la_reject_reason',
			`la_approval_timestamp` = '$la_approval_timestamp',
			`la_user_id` = '$la_user_id'
			WHERE `member_badge_id` = '$member_badge_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalBadgesByLocalAssociation($la_approval, $la_user_id, $la_approval_timestamp, $member_badge_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_badges` SET 
			`la_approval` = '$la_approval',
			`la_user_id` = '$la_user_id',
			`la_approval_timestamp` = '$la_approval_timestamp'
			WHERE `member_badge_id` = '$member_badge_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalBadgeBySuperAdmin($member_badge_id, $state_user_id, $state_approval, $state_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_badges` SET 
			`state_user_id` = '$state_user_id',
			`state_approval` = '$state_approval',
			`state_approval_timestamp` = '$state_approval_timestamp'
			WHERE `member_badge_id` = '$member_badge_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateMemberBadgeActive($member_badge_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_badges` SET badge_active='active' WHERE member_badge_id='$member_badge_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectBadgeBYDA($da_approval_timestamp, $da_user_id, $da_reject_reason, $member_badge_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_badges` SET 
			`da_reject_reason` = '$da_reject_reason',
			`da_approval_timestamp` = '$da_approval_timestamp',
			`da_user_id` = '$da_user_id'
			WHERE `member_badge_id` = '$member_badge_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectBadgeBySuperAdmin($state_approval_timestamp, $member_badge_id, $state_reject_reason, $state_user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_badges` SET 
			`state_reject_reason` = '$state_reject_reason',
			`state_approval_timestamp` = '$state_approval_timestamp',
			`state_user_id` = '$state_user_id'
			WHERE `member_badge_id` = '$member_badge_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalAchievementByDistrictAssociation($da_approval,  $member_achievement_id, $da_user_id, $da_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_achievement` SET 
			`da_approval` = '$da_approval',
			`da_user_id` = '$da_user_id',
			`da_approval_timestamp` = '$da_approval_timestamp'
			WHERE `member_achievement_id` = '$member_achievement_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		function rejectAchievementBYLA($member_achievement_id, $la_user_id, $la_reject_reason){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_achievement` SET 
			`la_user_id` = '$la_user_id',
			`la_reject_reason` = '$la_reject_reason'
			WHERE `member_achievement_id` = '$member_achievement_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectAchievementBYDA($da_reject_reason, $member_achievement_id, $da_user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_achievement` SET 
			`da_reject_reason` = '$da_reject_reason',
			`da_user_id` = '$da_user_id'
			WHERE `member_achievement_id` = '$member_achievement_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateApprovalAchievementBySuperAdmin($member_achievement_id, $state_user_id, $state_approval_timestamp, $state_approval){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_achievement` SET 
			`state_user_id` = '$state_user_id',
			`state_approval_timestamp` = '$state_approval_timestamp',
			`state_approval` = '$state_approval'
			WHERE `member_achievement_id` = '$member_achievement_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectAchievementBySuperAdmin($member_achievement_id, $state_reject_reason, $state_user_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_achievement` SET 
			`state_reject_reason` = '$state_reject_reason',
			`state_user_id` = '$state_user_id'
			WHERE `member_achievement_id` = '$member_achievement_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsForLAApproval($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.la_approval='Not Approved' AND member_details.local_association_master_id='$member_details_id' AND member_details.la_reject_reason =''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsForDAApproval($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.la_approval='Approved' AND member_details.district_association='$member_details_id' AND member_details.da_reject_reason ='' AND member_details.da_approval='Not Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsForStateApproval(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,school_master.school_name,local_association_master.local_association_name,district_association_master.district_association_name FROM `member_details` INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association WHERE member_details.status='no' AND member_details.la_approval='Approved' AND member_details.la_reject_reason ='' AND member_details.state_approval='Not Approved' AND member_details.state_reject_reason = '' AND member_details.da_approval='Approved' AND member_details.da_reject_reason=''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsApprovedByLA($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT 
                    member_details.*,
                    school_master.school_name,
                    local_association_master.local_association_name,
                    district_association_master.district_association_name,
                    u1.user_name AS created_by, 
                    u2.user_name AS la_user
                FROM member_details
                INNER JOIN users u1 ON u1.user_id = member_details.user_id
                INNER JOIN users u2 ON u2.user_id = member_details.la_user_id
                INNER JOIN school_master 
                    ON school_master.school_master_id = member_details.school_master_id
                INNER JOIN local_association_master 
                    ON local_association_master.local_association_master_id = member_details.local_association_master_id
                INNER JOIN district_association_master 
                    ON district_association_master.district_association_master_id = member_details.district_association
                WHERE member_details.la_approval = 'Approved' 
                  AND member_details.local_association_master_id = '$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsApprovedByDA($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT 
                    member_details.*,
                    school_master.school_name,
                    local_association_master.local_association_name,
                    district_association_master.district_association_name,
                    u1.user_name AS created_by, 
                    u2.user_name AS da_user
                FROM member_details
                INNER JOIN users u1 ON u1.user_id = member_details.user_id
                INNER JOIN users u2 ON u2.user_id = member_details.da_user_id
                INNER JOIN school_master 
                    ON school_master.school_master_id = member_details.school_master_id
                INNER JOIN local_association_master 
                    ON local_association_master.local_association_master_id = member_details.local_association_master_id
                INNER JOIN district_association_master 
                    ON district_association_master.district_association_master_id = member_details.district_association
                WHERE member_details.da_approval = 'Approved' 
                  AND member_details.district_association = '$member_details_id' AND member_details.da_reject_reason =''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsApprovedByState(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT 
                    member_details.*,
                    school_master.school_name,
                    local_association_master.local_association_name,
                    district_association_master.district_association_name,
                    u1.user_name AS created_by, 
                    u2.user_name AS state_user
                FROM member_details
                INNER JOIN users u1 ON u1.user_id = member_details.user_id
                INNER JOIN users u2 ON u2.user_id = member_details.state_user_id
                INNER JOIN school_master 
                    ON school_master.school_master_id = member_details.school_master_id
                INNER JOIN local_association_master 
                    ON local_association_master.local_association_master_id = member_details.local_association_master_id
                INNER JOIN district_association_master 
                    ON district_association_master.district_association_master_id = member_details.district_association
                WHERE member_details.status = 'yes' 
                  AND member_details.da_approval = 'Approved' AND member_details.da_reject_reason ='' AND member_details.la_approval='Approved' AND member_details.la_reject_reason='' AND member_details.state_approval='Approved' AND member_details.state_reject_reason =''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsRejectedByState(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT 
                    member_details.*,
                    school_master.school_name,
                    local_association_master.local_association_name,
                    district_association_master.district_association_name,
                    u1.user_name AS created_by, 
                    u2.user_name AS state_user
                FROM member_details
                INNER JOIN users u1 ON u1.user_id = member_details.user_id
                INNER JOIN users u2 ON u2.user_id = member_details.state_user_id
                INNER JOIN school_master 
                    ON school_master.school_master_id = member_details.school_master_id
                INNER JOIN local_association_master 
                    ON local_association_master.local_association_master_id = member_details.local_association_master_id
                INNER JOIN district_association_master 
                    ON district_association_master.district_association_master_id = member_details.district_association
                WHERE member_details.status = 'no' 
                  AND member_details.da_approval = 'Approved' AND member_details.da_reject_reason ='' AND member_details.la_approval='Approved' AND member_details.la_reject_reason='' AND member_details.state_approval='Not Approved' AND member_details.state_reject_reason !=''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsRejectedByLA($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT member_details.*,school_master.school_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS created_by, u2.user_name AS la_user FROM `member_details` INNER JOIN users u1 ON u1.user_id = member_details.user_id INNER JOIN users u2 ON u2.user_id = member_details.la_user_id INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN users ON users.user_id=member_details.user_id WHERE member_details.status='no' AND member_details.la_approval='Not Approved' AND member_details.la_reject_reason !='' AND member_details.local_association_master_id='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMembersBadgeAndAchievementGrandTotal($local_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT 
                la.local_association_name,
                COUNT(DISTINCT mb.member_badge_id) AS total_badges,
                COUNT(DISTINCT ma.member_achievement_id) AS total_achievements,
                (COUNT(DISTINCT mb.member_badge_id) + COUNT(DISTINCT ma.member_achievement_id)) AS grand_total
            FROM member_details md
            LEFT JOIN local_association_master la 
                ON la.local_association_master_id = md.local_association_master_id
            LEFT JOIN member_badges mb 
                ON mb.member_details_id = md.member_details_id 
               AND mb.badge_active = 'active'
            LEFT JOIN member_achievement ma 
                ON ma.member_details_id = md.member_details_id 
               AND ma.achievement_active = 'active'
            WHERE la.local_association_master_id = '$local_association_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMembersBadgeAndAchievement($local_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT 
                    md.member_name,
                    la.local_association_name,
                    COUNT(DISTINCT mb.member_badge_id) AS badge_count,
                    COUNT(DISTINCT ma.member_achievement_id) AS achievement_count
                FROM member_details md
                LEFT JOIN local_association_master la 
                    ON la.local_association_master_id = md.local_association_master_id
                LEFT JOIN member_badges mb 
                    ON mb.member_details_id = md.member_details_id 
                   AND mb.badge_active = 'active'
                LEFT JOIN member_achievement ma 
                    ON ma.member_details_id = md.member_details_id 
                   AND ma.achievement_active = 'active'
                WHERE la.local_association_master_id = '$local_association_id'
                GROUP BY md.member_details_id";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsRejectedByDA($member_details_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	    $sql = "SELECT member_details.*,school_master.school_name,local_association_master.local_association_name,district_association_master.district_association_name,u1.user_name AS created_by, u2.user_name AS da_user FROM `member_details`  INNER JOIN users u1 ON u1.user_id = member_details.user_id INNER JOIN users u2 ON u2.user_id = member_details.da_user_id INNER JOIN school_master ON school_master.school_master_id=member_details.school_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN users ON users.user_id=member_details.user_id WHERE member_details.da_approval='Not Approved' AND member_details.da_reject_reason !='' AND member_details.district_association='$member_details_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchLocalAssociationForStateApproval(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	   $sql = "SELECT local_association_master.*,state_master.state_name,district_master.district_name,district_association_master.district_association_name,users.user_name FROM `local_association_master` INNER JOIN state_master ON state_master.state_master_id=local_association_master.state_master_id INNER JOIN district_master ON district_master.district_master_id=local_association_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=local_association_master.district_association_master_id INNER JOIN users ON users.user_id=local_association_master.user_id WHERE local_association_master.status='no' AND local_association_master.state_approval='Not Approved' AND local_association_master.state_reject_reason = ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchLocalAssociationApprovedByState(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	   $sql = "SELECT 
                    local_association_master.*,
                    state_master.state_name,
                    district_master.district_name,
                    district_association_master.district_association_name,
                    u1.user_name AS created_by,
                    u2.user_name AS state_user
                FROM local_association_master
                INNER JOIN state_master 
                    ON state_master.state_master_id = local_association_master.state_master_id
                INNER JOIN district_master 
                    ON district_master.district_master_id = local_association_master.district_master_id
                INNER JOIN district_association_master 
                    ON district_association_master.district_association_master_id = local_association_master.district_association_master_id
                INNER JOIN users u1 
                    ON u1.user_id = local_association_master.user_id
                INNER JOIN users u2 
                    ON u2.user_id = local_association_master.state_user_id
                WHERE local_association_master.status = 'yes' 
                  AND local_association_master.state_approval = 'Approved' 
                  AND local_association_master.state_reject_reason = ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchLocalAssociationRejectedByState(){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    	   $sql = "SELECT 
                    local_association_master.*,
                    state_master.state_name,
                    district_master.district_name,
                    district_association_master.district_association_name,
                    u1.user_name AS created_by,
                    u2.user_name AS state_user
                FROM local_association_master
                INNER JOIN state_master 
                    ON state_master.state_master_id = local_association_master.state_master_id
                INNER JOIN district_master 
                    ON district_master.district_master_id = local_association_master.district_master_id
                INNER JOIN district_association_master 
                    ON district_association_master.district_association_master_id = local_association_master.district_association_master_id
                INNER JOIN users u1 
                    ON u1.user_id = local_association_master.user_id
                INNER JOIN users u2 
                    ON u2.user_id = local_association_master.state_user_id
                WHERE local_association_master.status = 'no' 
                  AND local_association_master.state_approval = 'Not Approved' 
                  AND local_association_master.state_reject_reason != ''";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function UpdateapprovalMemberBYLA($member_details_id, $la_user_id, $la_approval, $la_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_details` SET 
			`la_user_id` = '$la_user_id',
			`la_approval` = '$la_approval',
			`la_approval_timestamp` = '$la_approval_timestamp'
			WHERE `member_details_id` = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function UpdateapprovalMemberBYDA($member_details_id, $da_user_id, $da_approval, $da_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_details` SET 
			`da_user_id` = '$da_user_id',
			`da_approval` = '$da_approval',
			`da_approval_timestamp` = '$da_approval_timestamp'
			WHERE `member_details_id` = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function UpdateapprovalMemberBYState($member_details_id, $state_user_id, $state_approval, $state_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_details` SET 
			`state_user_id` = '$state_user_id',
			`state_approval` = '$state_approval',
			`state_approval_timestamp` = '$state_approval_timestamp'
			WHERE `member_details_id` = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function updateMemberAchievementBYExamID($member_details_id, $member_achievement_id){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_exam_approval` SET 
			`member_achievement_id` = '$member_achievement_id'
			WHERE `member_details_id` = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function UpdateapprovalLocalBYState($local_association_master_id, $state_user_id, $state_approval, $state_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `local_association_master` SET 
			`state_user_id` = '$state_user_id',
			`state_approval` = '$state_approval',
			`state_approval_timestamp` = '$state_approval_timestamp'
			WHERE local_association_master_id='$local_association_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function UpdateapprovalPublicRegistration($member_registration_details_id, $school_user_id, $school_approval, $school_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_registration_details` SET 
			`school_user_id` = '$school_user_id',
			`school_approval` = '$school_approval',
			`school_approval_timestamp` = '$school_approval_timestamp'
			WHERE member_registration_details_id='$member_registration_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectMemberBYLA($member_details_id, $la_reject_reason, $la_approval, $la_user_id, $la_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "UPDATE `member_details` SET
			`la_approval` = '$la_approval',
			`la_user_id` = '$la_user_id',
			`la_approval_timestamp` = '$la_approval_timestamp',
			`la_reject_reason` = '$la_reject_reason'
			WHERE `member_details_id` = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectMemberBYDA($member_details_id, $da_reject_reason, $da_approval, $da_user_id, $da_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "UPDATE `member_details` SET
			`da_approval` = '$da_approval',
			`da_user_id` = '$da_user_id',
			`da_approval_timestamp` = '$da_approval_timestamp',
			`da_reject_reason` = '$da_reject_reason'
			WHERE `member_details_id` = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectMemberBYState($member_details_id, $state_reject_reason, $state_user_id, $state_approval, $state_approval_timestamp){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "UPDATE `member_details` SET
			`state_approval` = '$state_approval',
			`state_user_id` = '$state_user_id',
			`state_approval_timestamp` = '$state_approval_timestamp',
			`state_reject_reason` = '$state_reject_reason'
			WHERE `member_details_id` = '$member_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectLocalBYState($state_approval_timestamp, $local_association_master_id, $state_reject_reason, $state_user_id, $state_approval){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "UPDATE `local_association_master` SET
			`state_approval` = '$state_approval',
			`state_approval_timestamp` = '$state_approval_timestamp',
			`state_user_id` = '$state_user_id',
			`state_reject_reason` = '$state_reject_reason'
			WHERE `local_association_master_id` = '$local_association_master_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function rejectMemberRegistrationBYSchool($school_approval_timestamp, $member_registration_details_id, $school_reject_reason, $school_user_id, $school_approval){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			 $sql = "UPDATE `member_registration_details` SET
			`school_approval` = '$school_approval',
			`school_approval_timestamp` = '$school_approval_timestamp',
			`school_user_id` = '$school_user_id',
			`school_reject_reason` = '$school_reject_reason'
			WHERE `member_registration_details_id` = '$member_registration_details_id'";
			$result = $conn->query($sql);
			$mysqli_affected_rows = $conn->affected_rows;
			if($mysqli_affected_rows != 0 && $mysqli_affected_rows != ''){
				$list = 1;
			} else {
				$list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsForDABYMemberType($member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name, district_association_master.district_association_name, local_association_master.local_association_name FROM `member_details` INNER JOIN district_master ON member_details.district_association=district_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.status='yes' AND member_details.member_type='$member_type'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMDBYDistrictAssociationAndMemberType($district_association_id,$member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.district_association='$district_association_id' AND member_details.member_type='$member_type' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMDBYLocalAssociationAndMemberType($local_association_master_id,$member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.local_association_master_id='$local_association_master_id' AND member_details.member_type='$member_type' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMemberDetailsBySchool($school_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*, district_master.district_name, district_association_master.district_association_name, local_association_master.local_association_name FROM `member_details` INNER JOIN district_master ON member_details.district_association=district_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.status='yes' AND member_details.school_master_id='$school_master_id'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchMDBYSchoolAndMemberType($school_master_id,$member_type){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT member_details.*,district_association_master.district_association_name,local_association_master.local_association_name FROM `member_details` INNER JOIN district_association_master ON district_association_master.district_association_master_id=member_details.district_association INNER JOIN local_association_master ON local_association_master.local_association_master_id=member_details.local_association_master_id WHERE member_details.school_master_id='$school_master_id' AND member_details.member_type='$member_type' AND member_details.status='yes'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolByDistrictCount($district_association_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_association_master.district_association_name,district_master.district_name,local_association_master.local_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id = school_master.district_association_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=school_master.local_association_master_id WHERE school_master.district_association_master_id = '$district_association_id' AND school_master.status = 'yes' AND school_master.state_approval='Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchSchoolByLocalCount($local_association_master_id){
    		$connect = new DBconnection();
            $conn = $connect->construct();
            $list = array();
    		$sql = "SELECT school_master.*, users.user_name, state_master.state_name, district_master.district_name, local_association_master.local_association_name,district_association_master.district_association_name FROM `school_master` INNER JOIN users ON users.user_id=school_master.user_id INNER JOIN state_master ON state_master.state_master_id=school_master.state_master_id INNER JOIN district_master ON district_master.district_master_id=school_master.district_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id = school_master.local_association_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=school_master.district_association_master_id WHERE school_master.local_association_master_id = '$local_association_master_id' AND school_master.status = 'yes' AND school_master.state_approval='Approved'";
    		$result=$conn->query($sql);
    		if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
			    $list = 0;
			}
			return $list;	
		}
		
		function fetchUnitLeaderMasterBYSchool($school_master_id){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "SELECT unit_leader_master.*,school_master.school_name,district_master.district_name,district_association_master.district_association_name,local_association_master.local_association_name FROM `unit_leader_master` INNER JOIN school_master ON unit_leader_master.school_master_id=school_master.school_master_id INNER JOIN district_master ON district_master.district_master_id=unit_leader_master.district_master_id INNER JOIN district_association_master ON district_association_master.district_association_master_id=unit_leader_master.district_association_master_id INNER JOIN local_association_master ON local_association_master.local_association_master_id=unit_leader_master.local_association_master_id WHERE local_association_master.status='yes' AND unit_leader_master.school_master_id='$school_master_id'";
		$result=$conn->query($sql);
		if($result){
			while($row = mysqli_fetch_assoc($result)){
				array_push($list, $row);
			}
		} else {
			$list = 0;
		}
		return $list;	
	}
	
	function fetchCircularBYYear($year){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "SELECT * FROM `circular` WHERE status = 'yes' AND year = '$year' ORDER BY circular_id DESC";
		$result = $conn->query($sql);
		if($result){
			while($row = mysqli_fetch_assoc($result)){
				array_push($list, $row);
			}
		} else {
			$list = 0;
		}
		return $list;
	}
	
	function fetchGalleryBYCategory(){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "SELECT DISTINCT g.category_master_id,c.category_name FROM gallery AS g INNER JOIN category_master AS c ON c.category_master_id = g.category_master_id";
		$result = $conn->query($sql);
		if($result){
			while($row = mysqli_fetch_assoc($result)){
				array_push($list, $row);
			}
		} else {
			$list = 0;
		}
		return $list;
	}
	
	function fetchGalleryBYCategoryID($category_master_id){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "SELECT gallery.*, category_master.category_name
FROM gallery
INNER JOIN category_master
    ON category_master.category_master_id = gallery.category_master_id
WHERE gallery.category_master_id = '$category_master_id'
  AND gallery.status = 'yes'
ORDER BY gallery.gallery_id DESC";
		$result = $conn->query($sql);
		if($result){
			while($row = mysqli_fetch_assoc($result)){
				array_push($list, $row);
			}
		} else {
			$list = 0;
		}
		return $list;
	}
	
	function fetchCircular(){
			$connect = new DBconnection();
	        $conn = $connect->construct();
	        $list = array();
			$sql = "SELECT circular.*, users.user_name FROM circular INNER JOIN users ON users.user_id = circular.user_id WHERE circular.status = 'yes' ORDER BY circular.circular_id DESC";
			$result = $conn->query($sql);
			if($result){
				while($row = mysqli_fetch_assoc($result)){
					array_push($list, $row);
				}
			} else {
				$list = 0;
			}
			return $list;
		}
	
	function addPublication($date,$year,$document_path,$description,$image_path,$user_id,$created_date,$status){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "INSERT INTO `publications`(date,year,document_path,description,image_path,user_id,created_date,status) VALUES ('$date','$year','$document_path','$description','$image_path','$user_id','$created_date','$status')";
		$result = $conn->query($sql);
		$state_master_id   = $conn->insert_id;
		if($result){
			$list = $state_master_id;
		} else {
			$list = 0;
		}
		return $list;	
	}
	
	function fetchPublications(){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "SELECT publications.*,users.user_name FROM `publications` INNER JOIN users ON users.user_id=publications.user_id WHERE publications.status='yes'";
		$result = $conn->query($sql);
		if($result){
			while($row = mysqli_fetch_assoc($result)){
				array_push($list, $row);
			}
		} else {
			$list = 0;
		}
		return $list;
	}
	
	function fetchPublicationsDistinct(){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "SELECT DISTINCT year FROM `publications` WHERE status='yes'";
		$result = $conn->query($sql);
		if($result){
			while($row = mysqli_fetch_assoc($result)){
				array_push($list, $row);
			}
		} else {
			$list = 0;
		}
		return $list;
	}
	
	
	function fetchPublicationsByYear($current){
		$connect = new DBconnection();
        $conn = $connect->construct();
        $list = array();
		$sql = "SELECT * FROM `publications` WHERE year='$current' AND status='yes'";
		$result = $conn->query($sql);
		if($result){
			while($row = mysqli_fetch_assoc($result)){
				array_push($list, $row);
			}
		} else {
			$list = 0;
		}
		return $list;
	}
		
		
	}
?>