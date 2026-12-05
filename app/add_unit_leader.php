<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	$role = $_SESSION['role'];
	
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
								<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Unit Leader. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Unit Leader Master added successfully.
									</div>
								<?php } } ?></center>
								
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addUnitLeaderMaster" method="POST">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD UNIT LEADER MASTER RECORD
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
								    <table class="table table-bordered" id="city">
										<tr>
											<th>School Name</th>
											<th>Section</th>
											<th>Unit Name</th>
										</tr>
										<tr>
                                            <?php
                                                $fetchSchoolObj = new User();
                                                
                                                 if($role == 'local_association'){
                                                    $local_association_master_id = $_SESSION['member_details_id'];
                                                    $fetchSchool = $fetchSchoolObj->fetchSchoolByLocal($local_association_master_id);
                                                }elseif($role == 'school'){
                                                    $school_master_id = $_SESSION['member_details_id'];
                                                    $fetchSchool = $fetchSchoolObj->fetchSchoolBYID($school_master_id);
                                                }else{
                                                    $fetchSchool = $fetchSchoolObj->fetchSchool();   
                                                }
                                                   
                                            ?>
										    <td>
										        <select class="select" name="school_master_id" id="school_master_id" required>
												    <option value="">Select School Name</option>
												    <?php foreach($fetchSchool as $records){
												    ?>
												    <option value="<?php echo $records['school_master_id']; ?>"><?php echo $records['school_name']; ?></option>
												    <?php  } ?>
												</select>
											</td>
										    <td>
										        <select class="select" name="section" id="section">
										            <option value="">Select Section</option>
										            <option value="cub">cub</option>
										            <option value="bulbul">bulbul</option>
										            <option value="scout">scout</option>
										            <option value="ranger">ranger</option>
										            <option value="rover">rover</option>
										            <option value="guide">guide</option>
										        </select>    
										    </td>
										   <td><input type="text" class="form-control" name="unit_name" placeholder="Unit Name" required></td>
										</tr>
										<tr>
											<th>Unit Charter  Number</th>
											<th>Charter Date</th>
											<th>Unit Leader Name</th>
										</tr>
										
										<tr>
										    <td><input type="text" class="form-control" name="unit_charter_number" placeholder="Unit Charter Number" required></td>
										    <td><input type="date" class="form-control" name="charter_date" placeholder="Charter Date" required></td>
										    <td><input type="text" class="form-control" name="unit_leader_name" placeholder="Unit Leader Name" required></td>
										</tr>
										<tr>
											<th>Warrant Number</th>
											<th>Warrant Date</th>
											<th>Contact Number</th>
										</tr>
										<tr>
										    <td><input type="text" class="form-control" name="warrant_number" placeholder="Warrant Number" required></td>
										    <td><input type="date" class="form-control" name="warrant_date" placeholder="Warrant Date" required></td>
										    <td><input type="number" class="form-control" name="contact_number" placeholder="Contact Number" id="contact_number" maxlength="10" required></td>
										</tr>
										<tr>
											<th>Whatsup Number</th>
											<th colspan="2">Email ID</th>
										</tr>
										<tr>
										    <td><input type="number" class="form-control" name="whatsup_number" placeholder="Whatsup Number" id="whatsup_number" required></td>
										    <td colspan="2"><input type="text" class="form-control" name="email_id" placeholder="Email ID" required></td>
										</tr>
									</table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
										<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
										<input type="hidden" class="form-control state_master_id" name="state_master_id" value="11"  required>
										<input type="submit" class="btn btn-primary"  value="Submit">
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
<script>
     const mobileInput = document.getElementById('contact_number');
        const whatsappInput = document.getElementById('whatsup_number');
        
        // Flag to determine if the user is manually editing the WhatsApp number
        let isWhatsAppManuallyEdited = false;
        
        // Sync the mobile number to WhatsApp number unless manually edited
        mobileInput.addEventListener('input', function () {
            if (!isWhatsAppManuallyEdited) {
                whatsappInput.value = this.value;
            }
        });
        
        // Detect manual editing of the WhatsApp number
        whatsappInput.addEventListener('input', function () {
            isWhatsAppManuallyEdited = true;
        });
        
        // Reset the flag when WhatsApp number matches mobile number
        whatsappInput.addEventListener('blur', function () {
            if (whatsappInput.value === mobileInput.value) {
                isWhatsAppManuallyEdited = false;
            }
        });
</script>