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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Group Master. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Group Master added successfully.
									</div>
								<?php } } ?></center>
							    
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addgroup" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD GROUP RECORD
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
								    <table class="table table-bordered" id="city">
										<tr>
											<th>District Association</th>
											<th>Local Association</th>
											<!--<th>Districts Name</th>-->
											<th>Unit Name</th>
											<th>Taluka</th>
										</tr>
										<tr>
										    <td>
											    <select class="select district_association_master_id" name="district_association_master_id" id="district_association_master_id" required>
											        <option value="">Select District Association</option>
											    </select>
											</td>
										    <td>
											    <select class="select local_association_master_id" name="local_association_master_id" id="local_association_master_id"  required>
											        <option value="">Select Local Association</option>
											    </select>
											</td><!--
											<td>
											    <input type="hidden" class="form-control" name="district_master_id" id="district_master_id" required>
											    <input type="type" class="form-control" name="district_name" id="district_name" placeholder="Enter District Name" required>
										    </td>-->
											<td><input type="type" class="form-control" name="unit_name" placeholder="Enter Unit Name" required></td>
											 <td><input type="text" class="form-control" name="taluka" placeholder="Enter Taluka" required></td>
										    
										</tr>
										<tr> 
										    <th>School/College Group</th>
										    <th>Unit Type</th>
										    <th>Unit Charter No</th>
										    <th>Unit Charter Date</th>
										</tr>
										<tr>
										   <td>
    										    <select class="select school_or_college_group" name="school_or_college_group" id="school_or_college_group" required>
    										        <option value="">Select School/College Group</option>
    										        <option value="Rural Area">Rural Area</option>
    										        <option value="Urban Area">Urban Area</option>
											    </select>
										    </td>
										    <td>
										        <select class="select unit_type" name="unit_type" id="unit_type" required>
										            <option value="">Select Unit Type</option>
    										        <option value="School(sponsored) Group">School(sponsored) Group</option>
    										        <option value="Open Group">Open Group</option>
											    </select>
										    </td>
										    <td><input type="type" class="form-control" name="unit_charter_no" placeholder="Enter Unit Charter No" required></td>
										    <td><input type="date" class="form-control" name="unit_charter_date" placeholder="Enter Unit Charter Date" required></td>
										   
										</tr>
										<tr>
										    
										    <th>School/College Email</th>
										    <th>Unit Leader Name</th>
										    <th>Warrant Number</th>
										    <th>Warrant Date</th>
										    
										</tr>
										<tr>
										    <td><input type="type" class="form-control" name="school_or_college_email" placeholder="Enter School/College Email" required></td>
										    <td><input type="type" class="form-control" name="unit_leader_name" placeholder="Enter Unit Leader Name" required></td>
										    <td><input type="type" class="form-control" name="warrant_number" placeholder="Enter Warrant Number" required></td>
										    <td><input type="date" class="form-control" name="warrant_date" placeholder="Enter Warrant Date" required></td>
										        
										</tr>
										<tr>
										    <th>Pin</th>
										    <th>Contact Number</th>
										    <th>WhatsApp Number</th>
										    <th>School Name</th>
										    
										</tr>
										<tr>
										    <td><input type="type" class="form-control" name="pin" placeholder="Enter Pin" required></td>
										  
										    <td><input type="number" class="form-control" name="contact_number" id="contact_number" placeholder="Enter Contact Number" required></td>
										  
										    <td><input type="number" class="form-control" name="whatup_no" id="whatup_no" placeholder="Enter WhatsApp Number" required></td>
										    <td>
    									        <select class="select" name="school_master_id" id="school_master_id" required>
            									    <option value="">Select School Name</option>
                                                    <?php
                                                        $fetchSchoolObj = new User();
            										    $fetchSchool = $fetchSchoolObj->fetchSchool();
            											foreach($fetchSchool as $fetchSchool){ ?>
            											  <option value="<?php echo $fetchSchool['school_master_id'];?>"><?php echo $fetchSchool['school_name']; ?></option>
            										<?php } ?>
            									</select>
    									    </td>
										    
										</tr>
										<tr>
										    <th colspan="4">School/College Address</th>
										</tr>
										<tr>
										    <td colspan="4">
										        <textarea type="type" class="form-control" name="school_or_college_address" id="school_address" placeholder="Enter School Address" readonly required></textarea>
										    </td>
										</tr>
										<tr>
										    <th>Type School/Institution</th>
										    <th>Education Level</th>
										    <th colspan="2">Education System</th>
										</tr>
										<tr>
										    <td><input type="type" class="form-control" name="institution_type_name" id="institution_type_name" placeholder="Enter Type School/Institution" readonly required></td>
										    <td><input type="text" class="form-control" name="education_level_name" placeholder="Enter Education Level" id="education_level_name" readonly required></td>
										    <td colspan="2"><input type="text" class="form-control" name="education_system_name" placeholder="Enter Education System" id="education_system_name" readonly required></td>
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
        var state_master_id = 11;
    		$.ajax({
    			url: 'scouts_guides_actions_file/getdistrictassociation.php',
    			type: 'post',
    			data: {state_master_id:state_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".district_association_master_id").append("<option value=''>No District Found</option>");
    				} else {
    					for( var i = 0; i<len; i++){
    						var district_association_master_id  = response[i]['district_association_master_id'];
    						var district_association_name = response[i]['district_association_name'];
    						
    						$(".district_association_master_id").append("<option value='"+district_association_master_id+"'>"+district_association_name+"</option>");
    					}
    				}
    			}
    		});
    	$("#state_master_id").change(function(){
    		$('#district_association_master_id').empty();
    		var state_master_id = $(this).val();
    		$.ajax({
    			url: 'scouts_guides_actions_file/getdistrictassociation.php',
    			type: 'post',
    			data: {state_master_id:state_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".district_association_master_id").append("<option value=''>No District Found</option>");
    				} else {
    					for( var i = 0; i<len; i++){
    						var district_association_master_id  = response[i]['district_association_master_id'];
    						var district_association_name = response[i]['district_association_name'];
    						
    						$(".district_association_master_id").append("<option value='"+district_association_master_id+"'>"+district_association_name+"</option>");
    					}
    				}
    			}
    		});
    	});	
    	
    	$("#district_association_master_id").change(function(){
    		$('#local_association_master_id').empty();
			$('#district_name').val('');
    		$('#district_master_id').val('');
    		var district_association_master_id = $(this).val();
    		
    		$.ajax({
    			url: 'scouts_guides_actions_file/getlocalassociation.php',
    			type: 'post',
    			data: {district_association_master_id:district_association_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				var district_master_id = response[0]['district_master_id'];
    				var district_name = response[0]['district_name'];
            		$('#district_name').val(district_name);
            		$('#district_master_id').val(district_master_id);
            		
    				if(response == "No Records"){
    				    $(".local_association_master_id").append("<option value=''>No District Found</option>");
    				} else {
    					for( var i = 0; i<len; i++){
    						var local_association_master_id  = response[i]['local_association_master_id'];
    						var local_association_name = response[i]['local_association_name'];
    						
    						$(".local_association_master_id").append("<option value='"+local_association_master_id+"'>"+local_association_name+"</option>");
    					}
    				}
    			}
    		});
    	});	
    	
    	$("#school_master_id").change(function(){
    		$('#school_address').val('');
    		$('#institution_type_name').val('');
    		$('#education_level_name').val('');
    		$('#education_system_name').val('');
    		var school_master_id = $(this).val();
    		$.ajax({
    			url: 'scouts_guides_actions_file/getschoolmaster.php',
    			type: 'post',
    			data: {school_master_id:school_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    					var school_address = response[0]['school_address'];
    					var institution_type_name = response[0]['institution_type_name'];
    					var education_level_name = response[0]['education_level_name'];
    					var education_system_name = response[0]['education_system_name'];
                		
                		$('#school_address').val(school_address);
                		$('#institution_type_name').val(institution_type_name);
                		$('#education_level_name').val(education_level_name);
                		$('#education_system_name').val(education_system_name);
    			}
    		});
    	
    	});	
    	const mobileInput = document.getElementById('contact_number');
        const whatsappInput = document.getElementById('whatup_no');
        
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
    });
</script>