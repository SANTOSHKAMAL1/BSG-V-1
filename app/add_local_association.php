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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Local Association. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Local Association added successfully.
									</div>
								<?php } elseif($_REQUEST['auth']=='d'){ ?>
									<div style="color:blue; text-align:center; font-weight:500;">Duplicate mobile number. This number is already registered. Please use a different mobile number.
									</div>
								<?php } } ?></center>
							    
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addLocalAssociation" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD LOCAL ASSOCIATION RECORD
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
								    <table class="table table-bordered" id="city">
										<tr>
											<th>District Association</th>
											<th>Local Association Name</th>
											<th>Local Association Code</th>
											<th>Charter Number</th>
										    <th>Office Number</th>
										</tr>
										<?php
										    $fetchAllDataObj = new User(); 
                                            $fetchDistrictAssociation = $fetchAllDataObj->fetchDistrictAssociation();  
										?>
										<tr>
										    <?php 
											  $role = $_SESSION['role'];
											  if($role =='district_association'){?>
											<td>
                                                <select class="select" name="district_association_master_id" id="district_association_master_id" required>
                                                    <option value="">Select District Association</option>
                                                    <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){
                                                        if($fetchDistrictAssociation['district_association_master_id']==$member_details_id){
                                                    ?>
                                                    <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                    <?php  } } ?>
                                                </select>
											</td>
											<?php } else {?>
											<td>
                                                <select class="select" name="district_association_master_id" id="district_association_master_id" required>
                                                    <option value="">Select District Association</option>
                                                    <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                    <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                    <?php  }  ?>
                                                </select>
											</td>
											<?php }?>
											<td><input type="type" class="form-control" name="local_association_name" placeholder="Enter Local Association Name" required></td>
											<td><input type="type" class="form-control" name="local_association_code" placeholder="Enter Local Association Code" required></td>
											<td><input type="type" class="form-control" name="local_association_charter_number" placeholder="Enter Charter Number" required></td>
											<td><input type="number" class="form-control" name="local_association_office_number" placeholder="Enter Office Number" required></td>
										</tr>
										<tr>
										    <th>Mobile Number</th>
										    <th>WhatsApp Number</th>
										    <th>Email ID</th>
										    <th colspan="2">Local Association Secretary</th>
										</tr>
										<tr>
										    <td><input type="number" class="form-control" name="local_association_mobile_number" placeholder="Enter Mobile Number" id="local_association_mobile_number" required></td>
										    <td><input type="number" class="form-control" name="local_association_whatups_number" id="local_association_whatups_number" placeholder="WhatsApp Number" required></td> 
										    <td><input type="type" class="form-control" name="local_association_email_id" placeholder="Enter Email ID" required></td>
										    <td colspan="2"><input type="type" class="form-control" name="local_association_secretary" placeholder="Enter Local Association Secretary" required></td>
										</tr>
										<tr>
										    <th colspan="5">Address</th>
										    
										</tr>
										<tr>
										    <td colspan="5">
										        <textarea type="type" class="form-control" name="local_association_address" placeholder="Enter Address" required></textarea>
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
    	
        const mobileInput = document.getElementById('local_association_mobile_number');
        const whatsappInput = document.getElementById('local_association_whatups_number');
        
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