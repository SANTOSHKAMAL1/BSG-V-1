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
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/formatter.min.js"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>
		<script type="text/javascript" src="assets/js/core/libraries/jasny_bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/styling/uniform.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/autosize.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/formatter.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/typeahead/typeahead.bundle.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/typeahead/handlebars.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/passy.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/maxlength.min.js"></script>

	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<script type="text/javascript" src="assets/js/pages/form_layouts.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/ripple.min.js"></script>
</head>

<body>

	<!-- Main navbar -->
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
							<div class="panel panel-flat"><br>
							<center>
								<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
										<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding State. Please contact technical support
										</div>
									<?php } elseif($_REQUEST['auth']=='s'){ ?>
										<div style="color:green; text-align:center; font-weight:500;">State added successfully
										</div>
									<?php } } ?></center>
							    <div class="panel-heading">
							       <h5 class="panel-title">upload</h5>
							    </div>
							    <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=upload" method="POST" enctype="multipart/form-data">
    								<div class="panel-body">
        									<table class="table table-bordered">
        									<tbody><tr>
        										<th>Upload</th>
        									</tr>
        									<tr>
        											<input type="file" id="upload_district_assciation" name="upload_district_assciation" accept=".xlsx" required="">
        										</td>
        									</tr>
        								</tbody></table>
        								<p>&nbsp;</p>
        								<div class="text-right">
        									<input type="submit" class="btn btn-primary legitRipple" value="upload" style="width:100%;">
        								</div>
    								</div>
    							</div>
    						</form>
                            <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=upload" method="POST" enctype="multipart/form-data">
                            	<div class="panel-body">
                            			<table class="table table-bordered">
                            			<tbody><tr>
                            				<th>Upload Local Association</th>
                            			</tr>
                            			<tr>
                            				<td>
                            					<input type="file" id="upload_district_assciation" name="upload_district_assciation" accept=".xlsx" required="">
                            				</td>
                            			</tr>
                            		</tbody></table>
                            		<p>&nbsp;</p>
                            		<div class="text-right">
                            			<input type="submit" class="btn btn-primary legitRipple" value="upload" style="width:100%;">
                            		</div>
                            	</div>
                            </div>
                            </form>
						    <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=uploadSchool" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
    									<table class="table table-bordered">
    									<tbody><tr>
    										<th>Upload school</th>
    									</tr>
    									<tr>
    										<td>
    											<input type="file" id="upload_school" name="upload_school" accept=".xlsx" required="">
    										</td>
    									</tr>
    								</tbody></table>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="submit" class="btn btn-primary legitRipple" value="upload" style="width:100%;">
    								</div>
								</div>
							</div>
						</form>
						<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=uploadUnitLeaderMaster" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
    									<table class="table table-bordered">
    									<tbody><tr>
    										<th>Upload Unit Leader Master</th>
    									</tr>
    									<tr>
    										<td>
    											<input type="file" id="upload_unit_leader_master" name="upload_unit_leader_master" accept=".xlsx" required="">
    										</td>
    									</tr>
    								</tbody></table>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="submit" class="btn btn-primary legitRipple" value="upload" style="width:100%;">
    								</div>
								</div>
							</div>
						</form>
						<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=uploadMemberDetails" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
    									<table class="table table-bordered">
    									<tbody><tr>
    										<th>Member Details</th>
    									</tr>
    									<tr>
    										<td>
    											<input type="file" id="upload_member_details" name="upload_member_details" accept=".xlsx" required="">
    										</td>
    									</tr>
    								</tbody></table>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="submit" class="btn btn-primary legitRipple" value="upload" style="width:100%;">
    								</div>
								</div>
							</div>
						</form>
						<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=uploadResultmark" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
    									<table class="table table-bordered">
    									<tbody><tr>
    										<th>Member Result</th>
    									</tr>
    									<tr>
    										<td>
    											<input type="file" id="upload_member_result" name="upload_member_result" accept=".xlsx" required="">
    										</td>
    									</tr>
    								</tbody></table>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="submit" class="btn btn-primary legitRipple" value="upload" style="width:100%;">
    								</div>
								</div>
							</div>
						</form>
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