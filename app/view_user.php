<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
    $fetchUserObj = new User();
    $fetchUser = $fetchUserObj->fetchAllUser();
    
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
											VIEW ALL USERS
										</div>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div>
								<table class="table datatable-button-html5-basic">
									<thead>
                                        <tr>
                                            <th>UserName</th>
                                            <th>Role</th>
                                            <th>Name</th>
                                            <th>Mobile Number</th>
                                            <th>Email</th>
                                        </tr>
									</thead>
									<tbody>
                                        <?php foreach($fetchUser as $fetchUser){
                                            if($fetchUser['role'] == 'super_admin'){
                                                $role = 'SUPER ADMIN';
                                            } elseif($fetchUser['role'] == 'member'){
                                                $role = 'MEMBER';
                                                $fetchDetails = $fetchUserObj->fetchMemberDetailsBYID($fetchUser['member_details_id']);
                                                $role_name = $fetchDetails[0]['member_name'];
                                            } elseif($fetchUser['role'] == 'district_association'){
                                                $role = 'DISTRICT ASSOCIATION';
                                                $fetchDetails = $fetchUserObj->fetchDistrictAssociationID($fetchUser['member_details_id']);
                                                $role_name = $fetchDetails[0]['district_association_name'];
                                            } elseif($fetchUser['role'] == 'local_association'){
                                                $role = 'LOCAL ASSOCIATION';
                                                $fetchDetails = $fetchUserObj->fetchLocalAssociationByID($fetchUser['member_details_id']);
                                                $role_name = $fetchDetails[0]['local_association_name'];
                                            } elseif($fetchUser['role'] == 'school'){
                                                $role = 'SCHOOL';
                                                $fetchDetails = $fetchUserObj->fetchSchoolMasterBYID($fetchUser['member_details_id']);
                                                $role_name = $fetchDetails[0]['school_name'];
                                            }
                                        ?>
                                        <tr>
                                            <td><?php echo $fetchUser['user_name']; ?></td>
                                            <td><?php echo $role; ?></td>
                                            <td><?php echo $role_name; ?></td>
                                            <td><?php echo $fetchUser['mobile_no']; ?></td>
                                            <td><?php echo $fetchUser['email_id']; ?></td>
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
