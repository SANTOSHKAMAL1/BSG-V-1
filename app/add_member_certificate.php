<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
    $member_details_id = $_SESSION['member_details_id'];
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
	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
	<div class="page-container">
		<!-- Page content -->
		<div class="page-content">
			<!-- Main content -->
			<div class="content-wrapper">
				<!-- Main charts -->
				<div class="row">
				    <center>
				         <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='s'){ ?>
							<div style="color:green; text-align:center; font-weight:500;">Certificate added successfully.
							</div> <br />
						<?php } elseif($_REQUEST['auth']=='f'){ ?>
							<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Certificate. Please contact technical support
							</div> <br />
						<?php } } ?>
				    </center>
				<p>&nbsp;</p>
				<form action = "scouts_guides_actions_file/scouts_guides_user_action.php?f=uploadCertificate" method="POST" enctype="multipart/form-data">
					<div class="col-lg-12">
						<!-- Basic layout-->
						<div class="panel panel-flat">
							<div class="panel-body">
				               <div class="panel-heading">
									<h5 class="panel-title">Upload Certificates Here</h5>
								</div><br>
								<table class="table table-bordered">
								    <tr>
								        <th>Certificate Name</th>
								        <th>Awarded By</th>
								        <th>Received Date</th>
								        <th>Received Time</th>
								        <th>Upload Certificate</th>
									</tr>
								    <tr>
										<td>
                                            <select class="select" name="certificate_master_id" id="certificate_master_id">
                                                <option value="">Select Certificate</option>
                                                <?php
                                                    $fetchCertificateObj = new user();
                                                    $fetchCertificate = $fetchCertificateObj->fetchCertificate();
                                                    foreach ($fetchCertificate as $records) {
                                                ?>
                                                    <option value="<?php echo $records['certificate_master_id']; ?>"><?php echo $records['certificate_name']; ?></option> 
                                                <?php } ?>
                                            </select>
                                            <input type="hidden" name="certificate_name" id="certificate_name">
                                        </td>
								        <td><input class="form-control" type="text" name="awarded_by" required></td>
								        <td><input class="form-control" type="date" name="received_date" required></td>
								        <td><input class="form-control" type="time" name="received_time" required></td>
								        <td><input class="form-control" type="file" id="upload_certificate" name="upload_certificate" required></td>
							        </tr>
								</table>
								<p>&nbsp;</p>
								<div class="text-right">
									<input type="submit" class="btn btn-primary" value="Upload Certificate">
									<input type="hidden"  name="member_details_id" value="<?php echo $member_details_id;?>">
								</div>
								
    						</form>
				           </div>
				        </div>
					</div>
					
				</div>
				<!-- /main charts -->
			</div>
			<!-- /main content -->
		</div>
		<!-- /page content -->
	</div>
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>
<script>
    $("#certificate_master_id ").change(function(){
		$('#certificate_name').val($(this).find(':selected').text());
	});
</script>