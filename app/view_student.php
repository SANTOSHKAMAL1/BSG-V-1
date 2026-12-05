<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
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
						    <?php $role = $_SESSION['role'];?>
						    <?php if($role == 'school'){?>
						    <a href="approval_public_registration.php" class="btn btn-primary legitRipple"> PUBLIC REGISTRATION STUDENTS</a>
						    <?php } ?>
						    <div class="panel-body">
							    <div class="well well-sm">
				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
										<div class="tooltip-inner" style="max-width: none;">
											VIEW ALL STUDENT AVAILABLE
										</div>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div>
								<table class="table datatable-button-html5-basic">
									<thead>
										<tr>
											<th>Name</th>
											<th>Father Name</th>
											<th>Mother Name</th>
											<th>Present Advancement</th>
											<th>School Name</th>
											<th>District Association Name</th>
											<th>Local Association Name</th>
											<th>Unit Name</th>
											<th>Member Type</th>
											<th>Contact No</th>
											<th>Email ID</th>
											<th>Date of Birth</th>
										</tr>
									</thead>
									<tbody>
									<?php 
									   $fetchStudentObj = new User();
									   if($role == 'super_admin'){
    									   $fetchStudent = $fetchStudentObj->fetchStudentActive();
									   } elseif($role == 'district_association') {
									        $district_association_master_id = $_SESSION['member_details_id'];
									        $fetchStudent = $fetchStudentObj->fetchMemberDetailsCountofDistrictAssocia($district_association_master_id);
									   } elseif($role == 'local_association') {
									        $local_association_master_id = $_SESSION['member_details_id'];
    									    $fetchStudent = $fetchStudentObj->fetchStudentByLocal($local_association_master_id);
									   } elseif($role == 'school' && empty($_GET['member_type'])) {
									        $school_master_id = $_SESSION['member_details_id'];
    									    $fetchStudent = $fetchStudentObj->fetchStudentBySchoolActive($school_master_id);
									   } elseif (isset($_GET['member_type']) && !empty($_GET['member_type']) && $role == 'school') {
                                                $member_types = explode(',', $_GET['member_type']); 
                                                $school_master_id = $_SESSION['member_details_id'];
                                                $types_list = "'" . implode("','", $member_types) . "'";
                                            $fetchStudent = $fetchStudentObj->fetchStudentByMembertype($school_master_id,$types_list);
                                        } 

									   if($fetchStudent != 0){
											foreach($fetchStudent as $records){
									?>
										<tr>
											<td><?php echo $records['member_name']; ?></td>
											<td><?php echo $records['father_name']; ?></td>
											<td><?php echo $records['mother_name']; ?></td>
											<td><?php echo $records['present_advancement']; ?></td>
											<td><?php echo $records['school_name']; ?></td>
											<td><?php echo $records['district_association_name']; ?></td>
											<td><?php echo $records['local_association_name']; ?></td>
											<td><?php echo $records['unit_name']; ?></td>
											<td><?php echo $records['member_type']; ?></td>
											<td><?php echo $records['mobile_number']; ?></td>
											<td><?php echo $records['email_id']; ?></td>
											<td><?php echo $records['dob']; ?></td>
										</tr>
									   <?php } } else { echo "No Student Records Available"; } ?>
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