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
						    <center>
						         <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='ds'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Deleted successfully.</div> <br />
								<?php } elseif($_REQUEST['auth']=='df'){ ?>
									<div style="color:red; text-align:center; font-weight:500;">Failed To Delete.</div> <br />
								<?php } } ?>
						    </center>
							    
							<div class="panel-body">
							    <div class="well well-sm">
				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
										<div class="tooltip-inner" style="max-width: none;">
											VIEW ALL GROUP AVAILABLE
										</div>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div>
								<table class="table datatable-button-html5-basic">
									<thead>
										<tr>
										    <th>Group Name</th>
											<th>Taluka</th>
											<th>School Name</th>
											<th>WhatsApp Number</th>
											<!--<th>State Name</th>-->
											<th>District Association Name</th><!--
											<th>District Name</th>-->
											<th>Local Association Name</th>
											<th>Created Date</th>
											<th>User Name</th>
											<!--<th style="width:10%;">Action</th>-->
										</tr>
									</thead>
									<tbody>
									<?php $role = $_SESSION['role'];
									   $fetchGroupObj = new User();
									   if($role == 'super_admin'){
    									   $fetchGroup = $fetchGroupObj->fetchGroup();
									   } elseif($role == 'district_association') {
									        $district_association_master_id = $_SESSION['member_details_id'];
    									    $fetchGroup = $fetchGroupObj->fetchGroupByDistrict($district_association_master_id);
									   } elseif($role == 'local_association') {
									        $local_association_master_id = $_SESSION['member_details_id'];
    									    $fetchGroup = $fetchGroupObj->fetchGroupByLocal($local_association_master_id);
									   } 

									   if($fetchGroup != 0){
											foreach($fetchGroup as $records){
									?>
										<tr>
											<td><?php echo $records['group_name']; ?></td>
											<td><?php echo $records['taluka']; ?></td>
											<td><?php echo $records['school_name']; ?></td>
											<td><?php echo $records['whatup_no']; ?></td>
											<!--<td><?php echo $records['state_name']; ?></td>-->
											<td><?php echo $records['district_association_name']; ?></td><!--
											<td><?php echo $records['district_name']; ?></td>-->
											<td><?php echo $records['local_association_name']; ?></td>
											<td><?php echo $records['created_date']; ?></td>
											<td><?php echo $records['user_name']; ?></td>
											<!--<td><a href="scouts_guides_actions_file/scouts_guides_user_action.php?f=deletegroup&group_master_id=<?php echo $records['group_master_id']; ?>"><i class="icon-bin" style="margin-top:8px !important;"></i></a></td>-->
											
										</tr>
									   <?php } } else { echo "No Staff Records Available"; } ?>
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