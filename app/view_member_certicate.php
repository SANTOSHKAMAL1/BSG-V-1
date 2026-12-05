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

	<!-- Main navbar -->
	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
	<!-- /main navbar -->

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
							<div class="panel panel-flat"><br>
							     <center>
							         <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='ds'){ ?>
										<div style="color:green; text-align:center; font-weight:500;">Deleted successfully.
										</div> <br />
									<?php } elseif($_REQUEST['auth']=='df'){ ?>
										<div style="color:green; text-align:center; font-weight:500;">Failed To Delete.
										</div>
									<?php } } ?>
							    </center>
								<div class="panel-body" style="padding-top:0px !important;">
								<div class="panel-heading" style="padding-top:0px !important;">
									<h5 class="panel-title">View Certificate Details</h5>
								</div>
							    	<table class="table datatable-button-html5-basic">
									<thead>
										<tr>
    										<th>Certificate Name</th>
    								        <th>Awarded By</th>
    								        <th>Received Date</th>
    								        <th>Received Time</th>
    								        <th>Upload Certificate</th>
										</tr>
									</thead>
									<?php
									    $fetchMemberCertificateObj = new User();
										$fetchMemberCertificate = $fetchMemberCertificateObj->fetchMemberCertificate(); ?>
									    <?php foreach($fetchMemberCertificate as $fetchMemberCertificate){?>
										<tr>
											<td><?php echo $fetchMemberCertificate['certificate_name']; ?></td>
											<td><?php echo $fetchMemberCertificate['awarded_by']; ?></td>
											<td><?php echo $fetchMemberCertificate['received_date']; ?></td>
											<td><?php echo $fetchMemberCertificate['received_time']; ?></td>
											<td><a href="upload_certificate/<?php echo $fetchMemberCertificate['upload_certificate'] ?>">View</a></td>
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
