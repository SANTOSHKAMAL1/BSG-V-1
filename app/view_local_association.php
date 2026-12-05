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
										<div style="color:green; text-align:center; font-weight:500;">Deleted successfully.
										</div> <br />
									<?php } elseif($_REQUEST['auth']=='df'){ ?>
										<div style="color:green; text-align:center; font-weight:500;">Failed To Delete.
										</div> <br />
									<?php } } ?>
							    </center>
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												VIEW ALL LOCAL ASSOCIATION DETAILS
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div>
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
    									<?php $role = $_SESSION['role'];
    									    $fetchLocalAssociationObj = new User();
    									    if($role == 'super_admin'){
        										$fetchLocalAssociation = $fetchLocalAssociationObj->fetchLocalAssociationActive();
    									    } elseif($role == 'district_association') {
    									        $district_association_master_id = $_SESSION['member_details_id'];
        									    $fetchLocalAssociation = $fetchLocalAssociationObj->fetchLocalAssociationBYDistrictAssociationActive($district_association_master_id);
    									    }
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
