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
										</div>
									<?php } } ?>
							    </center>
								<div class="panel-body">
    								 <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												VIEW ALL DISTRICT ASSOCIATION AVAILABLE
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div>
							    	<table class="table datatable-button-html5-basic">
									<thead>
										<tr>
											<th>District</th>
											<th>District Association</th>
											<th>Chief Commissioner</th>
											<th>Chief Commissioner Mobile</th>
											<th>Commissioner Scout</th>
											<th>Commissioner Scout mobile</th>
											<th>Commissioner Guide</th>
											<th>Commissioner Guide Mobile</th>
											<th>Treasurer</th>
											<th>Treasurer Mobile</th>
											<th>Secretary</th>
											<th>Secretary Mobile</th>
											<th>Charter No</th>
											<th>Charter No Date</th>
										</tr>
									</thead>
									<?php
									    $fetchDistrictAssociationObj = new User();
										$fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociation(); ?>
									    <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){?>
										<tr>
											<td><?php echo $fetchDistrictAssociation['district_name']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_association_name']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_chief_commissioner_name']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_chief_commissioner_mobile']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_commissioner_scout_name']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_commissioner_scout_mobile']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_commissioner_guide_name']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_commissioner_guide_mobile']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_treasurer_name']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_treasurer_mobile']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_secretary_name']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_secretary_mobile']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_charter_no']; ?></td>
											<td><?php echo $fetchDistrictAssociation['district_charter_no_date']; ?></td>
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
<script>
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
</script>

