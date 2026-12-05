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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding School Master. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">School Master added successfully.
									</div>
								<?php } elseif($_REQUEST['auth']=='d'){ ?>
									<div style="color:blue; text-align:center; font-weight:500;">Duplicate mobile number. This number is already registered. Please use a different mobile number.
									</div>
								<?php } } ?></center>
								
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addSchoolMaster" method="POST">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD SCHOOL MASTER RECORD
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
								    <table class="table table-bordered" id="city">
										<tr>
											<th>School Name</th>
											<th>Area of School/College</th>
											<th>Unit Type</th>
										</tr>
										<tr>
										    <td><input type="text" class="form-control" name="school_name" placeholder="School Name" required></td>
										    <td>
										        <select class="select" name="area_school_or_college" id="area_school_or_college">
										            <option value="">Select Area of School/College</option>
										            <option value="Urban">Urban</option>
										            <option value="Rural">Rural</option>
										        </select>    
										    </td>
										    <td>
										        <select class="select" name="unit_type" id="unit_type">
										            <option value="">Select Unit Type</option>
										            <option value="School Group">School/College Group</option>
										            <option value="Open Group">Open Group</option>
										        </select>
										        
										    </td>
										</tr>
										<tr>
											<th>Principal</th>
											<th>Contact Number</th>
											<th>WhatsApp Number</th>
										</tr>
										<tr>
										    <td><input type="text" class="form-control" name="school_principal" placeholder="Principal" required></td>
										    <td><input type="number" class="form-control" name="contact_number" placeholder="Contact Number" id="contact_number" required></td>
										    <td><input type="number" class="form-control" name="whatsup_number" placeholder="WhatsApp Number" id="whatsup_number" required></td>
										</tr>
										<tr>
											<th>Email ID</th>
											<th>Pin</th>
											<th>Institution Type</th>
										</tr>
										<?php
										    $fetchAllDataObj = new User();
                                            $fetchAllEducationalTypes = $fetchAllDataObj->fetchAllEducationalTypes();  
                                            $fetchDistrictAssociation = $fetchAllDataObj->fetchDistrictAssociation(); 
                                            $role == $_SESSION['role'];
                                            if($role == 'local_association'){
                                              $local_association_master_id = $_SESSION['member_details_id'];
                                              $fetchSchoolByLocal = $fetchAllDataObj->fetchSchoolByLocalCount($local_association_master_id);   
                                            }
                                              
										?>
										<tr>
										    <td><input type="text" class="form-control" name="email_id" placeholder="Email ID" required></td>
										    <td><input type="number" class="form-control" name="pin" placeholder="PIN" required></td>
										    <td>
												<select class="select" name="institution_type" id="institution_type" required>
												    <option value="">Select Institution Type</option>
												    <?php foreach($fetchAllEducationalTypes as $instituionalRecords){
												        if($instituionalRecords['education_type'] == 'Institution Type'){
												    ?>
												    <option value="<?php echo $instituionalRecords['educational_type_id']; ?>"><?php echo $instituionalRecords['educational_type_name']; ?></option>
												    <?php } } ?>
												</select>
										    </td>
										</tr>
										<tr>
											<th>Education System</th>
											<th>Educational Level</th>
											<th>District</th>
										</tr>
										<tr>
										    <td>
												<select class="select" name="education_system" id="education_system" required>
												    <option value="">Select Education Type</option>
												    <?php foreach($fetchAllEducationalTypes as $educationTypeRecords){
												        if($educationTypeRecords['education_type'] == 'Education System'){
												    ?>
												    <option value="<?php echo $educationTypeRecords['educational_type_id']; ?>"><?php echo $educationTypeRecords['educational_type_name']; ?></option>
												    <?php } } ?>
												</select>
										    </td>
										    <td>
												<select class="select" name="education_level" id="education_level" required>
												    <option value="">Select Education Level</option>
												    <?php foreach($fetchAllEducationalTypes as $educationLevelRecords){
												        if($educationLevelRecords['education_type'] == 'Educational Level'){
												    ?>
												    <option value="<?php echo $educationLevelRecords['educational_type_id']; ?>"><?php echo $educationLevelRecords['educational_type_name']; ?></option>
												    <?php } } ?>
												</select>
										    </td>
										    <?php  if($role == 'local_association') { ?>
											<td>
											    <input type="text" id="district_name" name="district_name" placeholder="District Name" value="<?php echo $fetchSchoolByLocal[0]['district_name']; ?>" class="form-control" readonly>
                                                <input type="hidden" id="district_master_id" name="district_master_id" value="<?php echo $fetchSchoolByLocal[0]['district_master_id']; ?>">
											</td>
											<?php } else {?>
											<td>
											    <input type="text" id="district_name" name="district_name" placeholder="District Name" class="form-control">
                                                <input type="hidden" id="district_master_id" name="district_master_id">
											</td>
											<?php }?>
										</tr>
										<tr> 
											<th>District Association</th>
										    <th>Local Association</th>
										    <th>Taluk</th>
										</tr>
										<tr> 
										<?php  if($role == 'local_association') { ?>
											<td>
											    <input type="text" class="form-control" name="district_association_name" value="<?php echo $fetchSchoolByLocal[0]['district_association_name']; ?>" readonly>
											    <input type="hidden" class="form-control" name="district_association_master_id" value="<?php echo $fetchSchoolByLocal[0]['district_association_master_id']; ?>">
											 </td>
											<td>
											    <input type="text" class="form-control" name="local_association_name"  value="<?php echo $fetchSchoolByLocal[0]['local_association_name']; ?>" readonly>
											    <input type="hidden" class="form-control" name="local_association_master_id" value="<?php echo $fetchSchoolByLocal[0]['local_association_master_id']; ?>">
											</td>
											<td><input type="text" class="form-control taluk" name="taluk" placeholder="Taluk" id="taluk" value="<?php echo $fetchSchoolByLocal[0]['local_association_name']; ?>" readonly></td>
										<?php } else {?>
                                            <td>
                                                <select class="select" name="district_association_master_id" id="district_association_master_id" required>
                                                    <option value="">Select District Association</option>
                                                    <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){
                                                    ?>
                                                    <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                    <?php  } ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="select local_association_master_id" name="local_association_master_id" id="local_association_master_id" required>
                                                    <option value="">Select Local Association</option>
                                                </select>
                                            </td>	    
                                            <td><input type="text" class="form-control taluk" name="taluk" placeholder="Taluk" id="taluk" required></td>
										<?php }?>
										</tr>
										<tr>
											<th colspan="3">Address</th>
										</tr>
										<tr>
											<td colspan="3">
												<textarea class="form-control" name="school_address" placeholder="Address"></textarea>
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
       /* var state_master_id = 11;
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
		});*/
		
		/*$("#district_master_id").change(function(){
    		$('.district_association_master_id').empty();
    		var district_master_id = $(this).val();
    		$.ajax({
    			url: 'scouts_guides_actions_file/getdistrictassociationbyid.php',
    			type: 'post',
    			data: {district_master_id:district_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".district_association_master_id").append("<option value=''>No District Association Found</option>");
    				} else {
    				    	$(".district_association_master_id").append("<option value=''>Select District Association</option>");
    					for( var i = 0; i<len; i++){
    						var district_association_master_id = response[i]['district_association_master_id'];
    						var district_association_name = response[i]['district_association_name'];
    						
    						$(".district_association_master_id").append("<option value='"+district_association_master_id +"'>"+district_association_name+"</option>");
    					}
    				}
    			}
    		});
    	});	*/
    	
		$("#district_association_master_id").change(function(){
            $('.local_association_master_id').empty();
            var district_association_master_id = $(this).val();
        
            $.ajax({
                url: 'scouts_guides_actions_file/getlocalassociation.php',
                type: 'post',
                data: { district_association_master_id: district_association_master_id },
                dataType: 'json',
                success:function(response){
                    if(response.status === "No Records"){
                        $(".local_association_master_id").append("<option value=''>No Local Association Found</option>");
                    } else {
                        var district_name = response.district_name;
                        var district_master_id = response.district_master_id;
                          $("#district_name").val(district_name);
                          $("#district_master_id").val(district_master_id);
        
                        var localAssociations = response.data;
                        $(".local_association_master_id").append("<option value=''>Select Local Association</option>");
                        for(var i = 0; i < localAssociations.length; i++){
                            var local_association_master_id = localAssociations[i]['local_association_master_id'];
                            var local_association_name = localAssociations[i]['local_association_name'];
                            $(".local_association_master_id").append("<option value='"+local_association_master_id +"'>"+local_association_name+"</option>");
                        }
                    }
                }
            });
        });
        
        $("#local_association_master_id").change(function(){
            $('.taluk').empty();
            var local_association_master_id = $(this).val();
        
            $.ajax({
                url: 'scouts_guides_actions_file/getTaluk.php',
                type: 'post',
                data: { local_association_master_id: local_association_master_id },
                dataType: 'json',
                success:function(response){
                    if(response.status != "No Records"){
                        var local_association_name = response.local_association_name;
                          $("#taluk").val(local_association_name);
                        
                    }
                }
            });
        });
	
    	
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
    });
</script>