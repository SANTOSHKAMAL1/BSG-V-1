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

	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
	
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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding District Association. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">District Association added successfully.
									</div>
								<?php } } ?></center>
							    
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addDistrictAssociation" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD DISTRICT ASSOCIATION TO MASTER
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
									
								    <table class="table table-bordered" id="city">
										<tr>
											<th>District Name</th>
											<th>District Association Name</th>
											<th>Charter Number</th>
											<th>Charter Date</th>
											<th>Chief Commissioner Name</th>
										</tr>
										<tr>
											<td>
											    <select class="select district_master_id" name="district_master_id" id="district_master_id" required>
											        <option value="">Select District</option>
											    </select>
											</td>
											<td>
												<input type="text" class="form-control" name="district_association_name" placeholder="Enter District Association Name" required>
											</td>
											<td>
												<input type="text" class="form-control" name="district_charter_no" placeholder="Enter Charter Number" required>
											</td>
											<td>
												<input type="date" class="form-control" name="district_charter_no_date" placeholder="Enter Charter Date" required>
											</td>
											<td>
												<input type="text" class="form-control" name="district_chief_commissioner_name" placeholder="Enter Chief Commissioner Name" required>
											</td>
										</tr>
										<tr>
											<th>Chief Commissioner Mobile No</th>
											<th>Chief Commissioner WhatsApp No</th>
											<th>Secretary Name</th>
											<th>Secretary Mobile No</th>
											<th>Secretary WhatsApp No</th>
										</tr>
										<tr>
											<td>
												<input type="number" class="form-control" name="district_chief_commissioner_mobile" id="district_chief_commissioner_mobile" placeholder="Enter Chief Commissioner Mobile"  required>
											</td>
											<td>
												<input type="number" class="form-control" name="district_chief_whatups_number" id="district_chief_whatups_number" placeholder="Enter Chief Commissioner WhatsApp Number"  required>
											</td>
											<td>
												<input type="text" class="form-control" name="district_secretary_name" placeholder="Enter Secretary Name"  required>
											</td>
											<td>
												<input type="number" class="form-control" name="district_secretary_mobile" id="district_secretary_mobile" placeholder="Enter Secretary Mobile"  required>
											</td>
											<td>
												<input type="number" class="form-control" name="district_secretary_whatups_number" id="district_secretary_whatups_number" placeholder="Enter Secretary WhatsApp Number"  required>
											</td>
										</tr>
										<tr>
											<th colspan="5">Chief Commissioner Address</th>
										</tr>
										<tr>
											<td colspan="5">
											    <textarea type="text" class="form-control" name="district_chief_commissioner_address" placeholder="Enter Chief Commissioner Address" required></textarea>
											</td>
										</tr>
										<tr>
											<th colspan="5">Secretary Address</th>
										</tr>
										<tr>
											<td colspan="5">
											    <textarea type="text" class="form-control" name="district_secretary_address" placeholder="Enter Secretary Address" required></textarea>
											</td>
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
    $(document).ready(function(){
       	var state_master_id = 11 ;
		$.ajax({
			url: 'scouts_guides_actions_file/getdistrict.php',
			type: 'post',
			data: {state_master_id:state_master_id},
			dataType: 'json',
			success:function(response){
				var len = response.length;
				if(response == "No Records"){
				    $(".district_master_id").append("<option value=''>No District Found</option>");
				} else {
					for( var i = 0; i<len; i++){
						var district_master_id= response[i]['district_master_id'];
						var district_name = response[i]['district_name'];
						
						$(".district_master_id").append("<option value='"+district_master_id+"'>"+district_name+"</option>");
					}
				}
			}
		});
    	$("#state_master_id").change(function(){
    		$('.district_master_id').empty();
    		var state_master_id = $(this).val();
    		$.ajax({
    			url: 'scouts_guides_actions_file/getdistrict.php',
    			type: 'post',
    			data: {state_master_id:state_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".district_master_id").append("<option value=''>No District Found</option>");
    				} else {
    					for( var i = 0; i<len; i++){
    						var district_master_id= response[i]['district_master_id'];
    						var district_name = response[i]['district_name'];
    						
    						$(".district_master_id").append("<option value='"+district_master_id+"'>"+district_name+"</option>");
    					}
    				}
    			}
    		});
    	});	
    	
    function syncMobileAndWhatsApp(mobileId, whatsappId) {
        const mobileInput = document.getElementById(mobileId);
        const whatsappInput = document.getElementById(whatsappId);
    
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
    
        // Reset the flag when WhatsApp number matches the mobile number
        whatsappInput.addEventListener('blur', function () {
            if (whatsappInput.value === mobileInput.value) {
                isWhatsAppManuallyEdited = false;
            }
        });
    }

    // Call the function for each pair of fields
    syncMobileAndWhatsApp('district_chief_commissioner_mobile', 'district_chief_whatups_number');
    syncMobileAndWhatsApp('district_secretary_mobile', 'district_secretary_whatups_number');
    
    });
</script>