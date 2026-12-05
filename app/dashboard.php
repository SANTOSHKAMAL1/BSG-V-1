<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$role = $_SESSION['role'];
	$member_details_id = $_SESSION['member_details_id']; 
	
	$fetchMemberDetailsObj = new User();
	if($role ='district_association'){
	    $fetchDistrictAssociationID = $fetchMemberDetailsObj->fetchDistrictAssociationID($member_details_id);
	}
	if($role ='local_association'){
	    $fetchLocalAssociationByID = $fetchMemberDetailsObj->fetchLocalAssociationByID($member_details_id);
	    
	}
	if($role ='school'){
	    $fetchSchoolMasterBYID = $fetchMemberDetailsObj->fetchSchoolMasterBYID($member_details_id);
	    
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-- Title and Meta Tags with Favicon Icon -->
	<?php include_once "scouts_guides_includes_file/title.php"; ?>
	<!-- Title and Meta Tags with Favicon Icon -->
	
    <!-- Global stylesheets -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
	<link href="assets/css/icons/icomoon/styles.css" rel="stylesheet" type="text/css">
	<link href="assets/css/bootstrap.css" rel="stylesheet" type="text/css">
	<link href="assets/css/core.css" rel="stylesheet" type="text/css">
	<link href="assets/css/components.css" rel="stylesheet" type="text/css">
	<link href="assets/css/colors.css" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<!-- Core JS files -->
	<script type="text/javascript" src="assets/js/plugins/loaders/pace.min.js"></script>
	<script type="text/javascript" src="assets/js/core/libraries/jquery.min.js"></script>
	<script type="text/javascript" src="assets/js/core/libraries/bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/loaders/blockui.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/nicescroll.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/drilldown.js"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/datatables.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/jszip/jszip.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/buttons.min.js"></script>

	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<script type="text/javascript" src="assets/js/pages/datatables_extension_buttons_html5.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/ripple.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/visualization/echarts/echarts.js"></script>
	<script type="text/javascript" src="assets/js/charts/echarts/columns_waterfalls.js"></script>
	<script type="text/javascript" src="assets/js/charts/echarts/timeline_option.js"></script>
	<!-- /theme JS files -->
</head>

<body>
	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
    <div class="page-container">
		<!-- Page content -->
		<div class="page-content">
			<!-- Main content -->
			<div class="content-wrapper">
				<!-- Main charts -->
				<div class="row">
					<?php if($role == 'super_admin'){
					   // $fetchTotalCountOnSectors = $fetchMemberDetailsObj->fetchTotalCountOnSectors();
					    $fetchDistrict = $fetchMemberDetailsObj->fetchDistrictAssociation();
					    $fetchLocalAssociation = $fetchMemberDetailsObj->fetchLocalAssociation();
					    $fetchUnitLeaders = $fetchMemberDetailsObj->fetchUnitLeaderMasterBYAdmin();
					    $fetchSchool = $fetchMemberDetailsObj->fetchSchoolCount();
					?>
					<div class="col-md-12">
					    <div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-blue-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												District Associations
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchDistrict); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_district_association.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View District Associations</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
						
						<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-success-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Local Associations
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchLocalAssociation); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_local_association.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Local Associations</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-teal-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Unit Leaders
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchUnitLeaders); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_unit_leader.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Unit Leaders</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-purple-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    											    School
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchSchool); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_school.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View School</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</div>
					<?php } elseif($role == 'district_association'){
					$district_association_id = $_SESSION['member_details_id'];
				    $fetchLocalAssociation = $fetchMemberDetailsObj->fetchLocalAssociationBYDistrictAssociation($district_association_id);
				    $fetchUnitLeaders = $fetchMemberDetailsObj->fetchUnitLeaderMasterBYDistrictAssociation($district_association_id);
				    $fetchGroup = $fetchMemberDetailsObj->fetchGroupByDistrict($district_association_id);
				    $fetchSchool = $fetchMemberDetailsObj->fetchSchoolByDistrictCount($district_association_id);
				    $fetchMember = $fetchMemberDetailsObj->fetchMemberDetailsCountofDistrictAssocia($district_association_id);
				    ?>	
					<div class="col-md-12">
						<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-blue-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Local Associations
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchLocalAssociation); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_local_association.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Local Associations</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-success-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Unit Leaders
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchUnitLeaders); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_unit_leader.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Unit Leaders</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
					    <div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    										<div class="card bg-teal-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Schools
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchSchool); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_school.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Schools</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
					    <div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-purple-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Member
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchMember); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_student.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Member</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</div>
					<?php } elseif($role == 'local_association'){
					$local_association_id = $_SESSION['member_details_id'];
				    $fetchUnitLeaders = $fetchMemberDetailsObj->fetchUnitLeaderMasterBYLocalAssociation($local_association_id);
				    $fetchSchool = $fetchMemberDetailsObj->fetchSchoolByLocalCount($local_association_id);
				    $fetchMembers = $fetchMemberDetailsObj->fetchMemberDetailsByLocal($local_association_id);
				    $fetchMembersBadgeAndAchievement = $fetchMemberDetailsObj->fetchMembersBadgeAndAchievementGrandTotal($local_association_id);
				    ?>	
				    <div class="col-md-12">
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-blue-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Unit Leaders
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchUnitLeaders); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_unit_leader.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Unit Leaders</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
					    <div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-success-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												School
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchSchool); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_school.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View School</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-teal-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Members
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo count($fetchMembers); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_student.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Members</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-purple-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    											    Badge and Achievement
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo $fetchMembersBadgeAndAchievement[0]['grand_total']; ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_badge_and_achievement.php" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Badge & Achievement</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</div>
					<?php } elseif($role == 'school'){
					$school_master_id = $_SESSION['member_details_id'];
				    $fetchTotalCountOnSectors = $fetchMemberDetailsObj->fetchTotalCountOnSectorsBySchool($school_master_id); ?>
				    <div class="col-md-12">
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-blue-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Cubs/Bulbul
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo ($fetchTotalCountOnSectors[0]['total_cub'] + $fetchTotalCountOnSectors[0]['total_bul']); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_student.php?member_type=cub,bulbul" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Cubs/Bulbul</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    					<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-success-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    											    Scouts/Guide
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo ($fetchTotalCountOnSectors[0]['total_scout'] + $fetchTotalCountOnSectors[0]['total_guides']); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_student.php?member_type=scout,guide" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Scouts/Guide</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
					    <div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-teal-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Range/Rovers
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo ($fetchTotalCountOnSectors[0]['total_ranger'] + $fetchTotalCountOnSectors[0]['total_rover']); ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_student.php?member_type=ranger,rover" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Range/Rovers</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
						<div class="col-md-3">
    						<div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-purple-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												Bunnies
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:20px;"><?php echo $fetchTotalCountOnSectors[0]['total_bunnies']; ?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
    												<a href="view_student.php?member_type=bunnies" style="margin-top:15px; background:#FFF; color:#000; padding-left:14px;" class="btn btn-labeled legitRipple">View Bunnies</a>
    											</footer>
    										</blockquote>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</div>
					<?php } ?>
				</div>
			<?php if($role == 'local_association'){ ?>	
			<br>
			<h5 class="panel-title" style="font-weight:600;">
               	VIEW ALL AVAILABLE SCHOOL 
            </h5>
				<table class="table datatable-button-html5-basic">
					<thead>
						<tr>
							<th>School Name</th>
							<th>State Name</th>
							<th>District Name</th>
							<th>District Association Name</th>
							<th>Local Association Name</th>
							<th>Taluk</th>
							<th>Created Date</th>
							<th>User Name</th>
						</tr>
					</thead>
					<tbody>
					<?php
				        $local_association_master_id = $_SESSION['member_details_id'];
					    $fetchSchool = $fetchMemberDetailsObj->fetchSchoolByLocal($local_association_master_id);
					  

					   if($fetchSchool != 0){
							foreach($fetchSchool as $records){
					?>
						<tr>
							<td><?php echo $records['school_name']; ?></td>
							<td><?php echo $records['state_name']; ?></td>
							<td><?php echo $records['district_name']; ?></td>
							<td><?php echo $records['district_association_name']; ?></td>
							<td><?php echo $records['local_association_name']; ?></td>
							<td><?php echo $records['taluk']; ?></td>
							<td><?php echo $records['created_date']; ?></td>
							<td><?php echo $records['user_name']; ?></td>
						</tr>
					   <?php } } else { echo "No School Records Available"; } ?>
					</tbody>
				</table>
			<?php } ?>
			<?php if($role == 'district_association'){ ?>
			<br>
			<h5 class="panel-title" style="font-weight:600;">
               VIEW ALL AVAILABLE LOCAL ASSOCIATION 
            </h5>
			    <table class="table datatable-button-html5-basic">
					<thead>
						<tr>
						    <th>State</th>
							<th>District</th>
							<th>District Association</th>	
							<th>Local Association</th>
							<th>Code</th>
							<th>Charter Number</th>
							<th>Office Number</th>
							<th>Mobile Number</th>
							<th>Email ID</th>
							<th>Secretary</th>
							<th>Address</th>
							<th>Created Date</th>
							<th>User Name</th>
						</tr>
					</thead>
					<?php
				        $district_association_master_id = $_SESSION['member_details_id'];
					    $fetchLocalAssociation = $fetchMemberDetailsObj->fetchLocalAssociationBYDistrictAssociationActive($district_association_master_id);
					    
					    foreach($fetchLocalAssociation as $fetchLocalAssociation){ ?>
						<tr>
						    <td><?php echo $fetchLocalAssociation['state_name']; ?></td>
							<td><?php echo $fetchLocalAssociation['district_name']; ?></td>
							<td><?php echo strtoupper($fetchLocalAssociation['district_association_name']); ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_name']; ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_code']; ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_charter_number']; ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_office_number']; ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_mobile_number']; ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_email_id']; ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_secretary']; ?></td>
							<td><?php echo $fetchLocalAssociation['local_association_address']; ?></td>
							<td><?php echo $fetchLocalAssociation['created_date']; ?></td>
							<td><?php echo $fetchLocalAssociation['user_name']; ?></td>
						</tr>
						<?php } ?>
				</table>
			<?php } ?>	
			<?php if($role == 'super_admin') { ?>
			<br>
            <h5 class="panel-title" style="font-weight:600;">
              VIEW ALL  AVAILABLE  DISTRICT ASSOCIATIONS
            </h5>
            <table class="table datatable-button-html5-basic">
                <thead>
                    <tr>
                        <th><?php echo ucwords(strtolower('District')); ?></th>
                        <th><?php echo ucwords(strtolower('District Association')); ?></th>
                        <th><?php echo ucwords(strtolower('Chief Commissioner')); ?></th>
                        <th><?php echo ucwords(strtolower('Commissioner Scout')); ?></th>
                        <th><?php echo ucwords(strtolower('Commissioner Guide')); ?></th>
                        <th><?php echo ucwords(strtolower('Treasurer')); ?></th>
                        <th><?php echo ucwords(strtolower('Secretary')); ?></th>
                        <th><?php echo ucwords(strtolower('Charter No')); ?></th>
                        <th><?php echo ucwords(strtolower('Charter No Date')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $fetchDistrictAssociation = $fetchMemberDetailsObj->fetchDistrictAssociation(); 
                    foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                        <tr>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_name'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_association_name'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_chief_commissioner_name'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_commissioner_scout_name'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_commissioner_guide_name'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_treasurer_name'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_secretary_name'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_charter_no'])); ?></td>
                            <td><?php echo ucwords(strtolower($fetchDistrictAssociation['district_charter_no_date'])); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

	    <?php } ?>	
	    <?php if($role == 'school') { ?>
	    <br>
            <h5 class="panel-title" style="font-weight:600;">
               VIEW ALL MEMBERS AVAILABLE
            </h5>
            <table class="table datatable-button-html5-basic">
                <thead>
                    <tr>
                    	<th>Member</th>
                    	<th>District Association</th>
                    	<th>Local Association</th>
                    	<th>School</th>
                    	<th>Mobile Number</th>
                    </tr>
                </thead>
            <?php
            $school_master_id = $_SESSION['member_details_id'];
            $fetchMemberDetails = $fetchMemberDetailsObj->fetchMemberBYIDSchoolBYID($school_master_id); ?>
            <?php foreach($fetchMemberDetails as $records){?>
            <tr>
            	<td><?php echo $records['member_name']; ?></td>
            	<td><?php echo $records['district_association_name']; ?></td>
            	<td><?php echo $records['local_association_name']; ?></td>
            	<td><?php echo $records['school_name']; ?></td>
            	<td><?php echo $records['mobile_number']; ?></td>
            </tr>
            <?php } ?>
            </table>
	    <?php } ?>	
    		    </div>
	        </div>
	</div>
    <?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>
<!--<script>
function toTitleCase(str) {
    return str.replace(/\w\S*/g, function(txt){
        return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
    });
}

document.addEventListener("DOMContentLoaded", function() {
    // Convert all <td> to title case
    document.querySelectorAll("td").forEach(function(td) {
        td.textContent = toTitleCase(td.textContent.trim());
    });

    // Convert all <th> to title case
    document.querySelectorAll("th").forEach(function(th) {
        th.textContent = toTitleCase(th.textContent.trim());
    });
});
</script>-->
