<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
     $district_association_id = $_REQUEST['district_association'];
	 $member_type = $_REQUEST['member_type'];
	 $local_association_master_id = $_REQUEST['local_association_master_id'];
	 $school_master_id = $_REQUEST['school_master_id'];
	 $member_details_id = $_REQUEST['member_details_id'];
	 $state_member_id = $_REQUEST['state_member_id'];
	
   /* $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsForPrintReport();  */
    
    $fetchReportObj = new User();
    
   // If nothing is selected (no district, no local, no school)
   if ((empty($district_association_id) || $district_association_id === "all") 
    && (empty($local_association_master_id) || $local_association_master_id === "all") 
    && (empty($school_master_id) || $school_master_id === "all") 
    && (empty($state_member_id) || $state_member_id === "all")) {
    
    if ($member_type == "all") {
        $fetchMemberDetails = $fetchReportObj->fetchMemberDetails();     
    } else {
        $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsForDABYMemberType($member_type); 
    }
}

    
    // District association filter
    else if (!empty($district_association_id)) {
        if ($member_type == "all") {
            $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsBYDistrictAssociationBYID($district_association_id); 
        } else {
            $fetchMemberDetails = $fetchReportObj->fetchMDBYDistrictAssociationAndMemberType($district_association_id, $member_type); 
        }
    }
    // Local association filter
    else if (!empty($local_association_master_id)) {
        if ($member_type == "all") {
            $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsByLocal($local_association_master_id);
        } else {
            $fetchMemberDetails = $fetchReportObj->fetchMDBYLocalAssociationAndMemberType($local_association_master_id, $member_type); 
        } 
    }
    // School filter
    else if (!empty($school_master_id)) {
        if ($member_type == "all") {
            $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsBySchool($school_master_id);
        } else {
            $fetchMemberDetails = $fetchReportObj->fetchMDBYSchoolAndMemberType($school_master_id, $member_type); 
        } 
    }
    // State member filter
    else if (!empty($state_member_id)) {
        $role = $_SESSION['role'];
        if($role == 'super_admin'){ 
            $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsBYStateMemberID($state_member_id);  
        }else if($role == 'district_association'){
            $district_association = $_SESSION['member_details_id'];
            $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsBYStateMemberIDWithDA($state_member_id,$district_association); 
        }else if($role == 'local_association'){
            $local_association_master_id = $_SESSION['member_details_id'];
            $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsBYStateMemberIDWithLA($state_member_id,$local_association_master_id); 
        }else if($role == 'school'){
           $school_master_id = $_SESSION['member_details_id'];
           $fetchMemberDetails = $fetchReportObj->fetchMemberDetailsBYStateMemberIDWithSchool($state_member_id,$school_master_id);  
        }
        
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
	<!-- /theme JS files -->
</head>

<body>

    <?php include_once "scouts_guides_includes_file/main_menu.php"; ?>

	<!-- Page container -->
	<div class="page-container">
		<!-- Page content -->
		<div class="page-content">
			<!-- Main content -->
			<div class="content-wrapper">
				<!-- Dashboard content -->
				<div class="row">
					<div class="col-lg-12">
						<!-- Basic layout-->
						<div class="panel panel-flat">
							<div class="panel-body">
								<div class="well well-sm">
				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
										<div class="tooltip-inner" style="max-width: none;">
										    The Bharat Scouts and Guides, Karnataka Members Report
										</div>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div>
						    	<table class="table datatable-button-html5-basic">
    								<thead>
    									<tr>
    										<th>Member</th>
    										<th>State Member ID</th>
    										<th>Member Type</th>
    										<th>Doj</th>
    										<th>District Association</th>
    										<th>Local Association</th>
    										<th>School</th>
    										<th>Created Date</th>
    									</tr>
    								</thead>
    								<tbody>
        							    <?php 
        							  
        							    if(count($fetchMemberDetails)>0){
        							    foreach($fetchMemberDetails as $fetchMemberDetails){
        							        $school_master_id  = $fetchMemberDetails['school_master_id'];
        							         $fetchSchoolBYID = $fetchReportObj->fetchSchoolBYID($school_master_id);
        							    ?>
        								<tr>
        									<td><a href="print_member_details.php?member_details_id=<?php echo $fetchMemberDetails['member_details_id']; ?>"><?php echo $fetchMemberDetails['member_name']; ?></a></td>
        									<td><?php echo $fetchMemberDetails['state_member_id']; ?></td>
        									<td><?php echo $fetchMemberDetails['member_type']; ?></td>
        									<td><?php echo $fetchMemberDetails['doj']; ?></td>
        									<td><?php echo $fetchMemberDetails['district_association_name']; ?></td>
        									<td><?php echo $fetchMemberDetails['local_association_name']; ?></td>
        									<td><?php echo $fetchSchoolBYID[0]['school_name']; ?></td>
        									<td><?php echo $fetchMemberDetails['created_date']; ?></td>
        								</tr>
        								<?php }} else{ ?>
        								<tr>
                                            <td colspan="8" style="text-align:center;">No Member Available</td>
                                        </tr>
        								<?php } ?>
    								</tbody>
    							</table>
						    </div>
					    </div>
						<!-- /basic layout -->
					</div>
				</div>
				<!-- /dashboard content -->
			</div>
			<!-- /main content -->
		</div>
		<!-- /page content -->
	</div>
	<!-- /page container -->
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>