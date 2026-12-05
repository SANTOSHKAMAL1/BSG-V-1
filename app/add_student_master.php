<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	$member_details_id = $_SESSION['member_details_id'];
	$fetchMemberDetailsObj = new User();
	$role = $_SESSION['role'];
	if($role == 'school'){
        $school_master_id = $_SESSION['member_details_id'];
        $fetchSchoolBYID = $fetchMemberDetailsObj->fetchSchoolBYID($school_master_id);
	}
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
<style>
    th {
    text-transform: capitalize;
    }
</style>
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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Student Master. Please contact technical support</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Student Master added successfully.</div>
								<?php } elseif($_REQUEST['auth']=='d'){ ?>
									<div style="color:blue; text-align:center; font-weight:500;">Duplicate mobile number. This number is already registered. Please use a different mobile number.
									</div>
								<?php } } ?>
						    </center>
							    
							<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addStudent" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD STUDENT
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
								    <table class="table table-bordered" id="city">
								        <tr>
								            <th>Nation Member ID</th>
								            <?php if($role == 'school'){?>
								            <th>District Association</th>
								            <th>Local Association</th>
								            <?php } else {?>
								            <th colspan="2">Local Association</th>
								            <?php } ?>
								            <th>Date of Joining</th>
								        </tr>
								        <tr>
								            <td>
								                <input type="text" name="nation_member_id" class="form-control" placeholder="Nation Member ID" required>
								            </td>
								            <?php if($role == 'school'){?>
								            <td>
								                <input type="text" name="district_association_name" value="<?php echo $fetchSchoolBYID[0]['district_association_name'];?>"  class="form-control" readonly>
								                <input type="hidden" name="district_association" value="<?php echo $fetchSchoolBYID[0]['district_association_master_id'];?>"  class="form-control">
								                <input type="hidden" name="district_master_id" value="<?php echo $fetchSchoolBYID[0]['district_master_id'];?>"  class="form-control">
								            </td>
								            <td>
								                <input type="text" name="local_association_name" value="<?php echo $fetchSchoolBYID[0]['local_association_name'];?>"  class="form-control" readonly>
								                <input type="hidden" name="local_association_master_id" value="<?php echo $fetchSchoolBYID[0]['local_association_master_id'];?>"  class="form-control">
								            </td>
								            <?php } else {?>
								            <td colspan="2">
								                <?php   
                                                    $fetchLocalAssociation = $fetchMemberDetailsObj->fetchLocalAssociation();
                        						?>
                                                <select name="local_association_master_id" id="local_association_master_id" class="select local_association_master_id" required>
                                                    <option value="" >Select Local Association</option>
                                                    <?php foreach($fetchLocalAssociation as $fetchLocalAssociation){ ?>
                                                        <option value="<?php echo $fetchLocalAssociation['local_association_master_id']; ?>"><?php echo $fetchLocalAssociation['local_association_name']; ?></option>
                                                    <?php } ?>
                                                </select>
								            </td>
								            <?php } ?>
								            <td>
								                <input type="date" name="doj" class="form-control" required>
								            </td>
								        </tr>
								        <tr>
								            
								            <th>Name</th>
								            <th>Father Name</th>
								            <th>Mother Name</th>
								            <th>Mobile Number</th>
								        </tr>
								        <tr>
								            <td>
								                <input type="text" name="member_name" class="form-control" placeholder="Name" required>
								            </td>
								            <td>
								                <input type="text" name="father_name" class="form-control"  placeholder="Father Name" required>
								            </td>
								            <td>
								                <input type="text" name="mother_name" class="form-control" placeholder="Mother Name" required>
								            </td>
								            <td>
								                <input type="number" name="mobile_number" id="mobile_number" placeholder="Mobile Number" class="form-control" required>
								            </td>
								        </tr>
								        <tr>
								            <th>What'sup Number</th>
								            <th>Email ID</th>
								            <th>Are You Attached to</th>
								            <th>Gender</th>
								        </tr>
								        <tr>
								            <td>
								                <input type="number" id="whatsup_number" name="whatsup_number" placeholder="What'sUp Number" class="form-control" required>
								            </td>
								            <td>
								                <input type="text" name="email_id" placeholder="Email ID" class="form-control">
								            </td>
								            <td>
								                <select name="group_type" id="selection" class="select" required>
                                                    <option value="">Select Group Type</option>
                                                    <option value="Your School Group">Your School Group</option>
                                                    <option value="Open Group">Open Group</option>
                                                </select>
                                            </td>
								            <td>
								                <select name="gender" id="selection" class="select" required>
                                                    <option value="">Select</option>
                                                    <option value="female">Female</option>
                                                    <option value="male">Male</option>
                                                </select>
                                            </td>
								        </tr>
								        <tr>
								            <th>Blood Group</th>
								            <th>Date Of Birth</th>
								            <th>Your Present Advancement</th>
								            <th>SATS Number</th>
								        </tr>
								        <tr>
								            <td>
								                <select name="blood_group" id="selection" class="select" required>
                                                    <option value="">Select Blood Group</option>
                                                    <option value="A+">A+</option>
                                                    <option value="A-">A-</option>
                                                    <option value="B+">B+</option>
                                                    <option value="B-">B-</option>
                                                    <option value="O+">O+</option>
                                                    <option value="O-">O-</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="AB-">AB-</option>
                                                </select>
                                            </td>
								            <td>
								                <input type="date" name="dob"  placeholder="Email ID" class="form-control">
								            </td>
								            <td>
								                <select name="present_advancement" id="selection" class="select" required>
                                                    <option value="">Select</option>
                                                    <option value="scout">scout</option>
												    <option value="guide">guide</option>
												    <option value="rover">rover</option>
												    <option value="ranger">ranger </option>
												    <option value="cub">cub</option>
												    <option value="bulbul">bulbul </option>
                                                </select>
                                            </td>
								            <td>
								                <input type="text" name="sats_number" placeholder="SATS Number by Dept. of Education" class="form-control">
                                            </td>
                                            
								        </tr>
								        <tr>
								            <th colspan="4">Your Present Residence Address for Communication  (Door number with street address)</th>
								        </tr>
								        <tr>
								            <td colspan="4">
								                <textarea rows="4" type="text" name="address_communication" placeholder="Your Present Residence Address for Communication  (Door number with street address)" class="form-control bg_input"></textarea>
								            </td>
								        </tr>
								        <tr>
								            
								            <th>Your School / College / Institution Name.</th>
								            <th>Aadhar No.</th>
								            <th>Postal / Zip Code</th>
								            <th>Country</th>
								        </tr>
								        <tr>
								            
                                            <?php if($role == 'super_admin'){?>
								            <td> 
                                                <select name="school_master_id" id="school_master_id" class="select school_master_id" required>
                                                    <option value="">Select School</option>
                                                </select>
                                                
                                                <!-- Hidden field to store the selected school_name -->
                                                <input type="hidden" name="school_name" id="school_name" value="">

                                            </td>
                                            <?php } else if($role == 'school'){?>
                                             <td>
								                <input type="text" name="school_name" value="<?php echo $fetchSchoolBYID[0]['school_name'];?>"  class="form-control" readonly>
								                <input type="hidden" name="school_master_id" value="<?php echo $fetchSchoolBYID[0]['school_master_id'];?>"  class="form-control">
								            </td>
                                            <?php } ?>
                        					<td>
                        					    <input type="number" name="aadhar_no" class="form-control" placeholder="Aadhar No" required>
                        					</td>
                        					<td>
                        					    <input type="number" name="postal_zip_code" placeholder="Postal / Zip Code"  class="form-control" required>
                        					</td>
                        					<td>
                        					    <input type="text" name="country"  value="INDIA" class="form-control" required>
                        					</td>
								        </tr>
								        <tr>
								            <th>Upload your Valid ID CARD</th>
								            <th>Upload your Passport Size Photo</th>
								            <th colspan="2">Class in which you are presently Studying</th>
								        </tr>
								        <tr>
								            <td><input type="file" name="valid_id_card" class="form-control" required></td>
								            <td><input type="file" name="passport_photo" class="form-control" required></td>
								            <td colspan="2"><input type="text" name="class" placeholder="Class in which you are presently Studying"  class="form-control" required></td>
								        </tr>
								        <tr>
								            <th>Unit Name</th>
								            <th>Unit Leader Name</th>
								            <th>Are you in Social Media</th>
								            <th>How did you receive the registration link</th>
								        </tr>
								        <tr>
								            <td><input type="text" name="unit_name" placeholder="Unit Name" class="form-control" required></td>
								            <td><input type="text" name="unit_leader_name" placeholder="Unit Leader Name" class="form-control" required></td>
								            <td>
								                <select name="social_media" id="selection" class="select">
                                                    <option value="">Select</option>
                                                    <option value="yes">Yes</option>
                                                    <option value="no">No</option>
                                                </select>
                                            </td>
                                            <td>
								                <select name="refference_by" id="selection" class="select">
                                                    <option value="">Select the reference type</option>
                                                    <option value="Whatsapp Message">Whatsapp Message</option>
                                                    <option value="Facebook">Facebook</option>
                                                    <option value="Instagram">Instagram</option>
                                                    <option value="bsgkarnataka.org website">bsgkarnataka.org website</option>
                                                    <option value="SMS from BSGKAR">SMS from BSGKAR</option>
                                                    <option value="From my Unit Leader">From my Unit Leader</option>
                                                    <option value="From My Local Association">From My Local Association</option>
                                                    <option value="From My District Association">From My District Association</option>
                                                    <option value="From State Headquarters Circular">From State Headquarters Circular</option>
                                                    <option value="Through My Institution">Through My Institution</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </td>
								        </tr>
									</table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
										<input type="hidden" class="form-control state_master_id" name="state_master_id" value="11"  required>
										<input type="hidden" class="form-control district_association_master_id" id="district_association_master_id" name="district_association_master_id"  required>
										<input type="hidden" class="form-control local_association_master_id" id="local_association_id" name="local_association_id"  required>
										<input type="hidden" class="form-control district_master_id" id="district_id" name="district_id"  required>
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
<script>
    $(document).ready(function(){
        
        
    		var state_master_id = 11;
    		$('#district_master_id').empty();
    		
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
    				    $(".district_master_id").append("<option value=''>Select District</option>");
    					for( var i = 0; i<len; i++){
    						var district_master_id = response[i]['district_master_id'];
    						var district_name = response[i]['district_name'];
    						
    						$(".district_master_id").append("<option value='"+district_master_id+"'>"+district_name+"</option>");
    					}
    				}
    			}
    		});
    	
    	
      
        
        $("#local_association_master_id").change(function () {
            var local_association_master_id = $(this).val();
            $('#district_association_master_id').val("");
            $('#local_association_id').val("");
            $('#district_id').val("");
            $.ajax({
                type: 'POST',
                url: 'scouts_guides_actions_file/getdistrictassociationbylocalID.php',
                data: { local_association_master_id: local_association_master_id },
                dataType: 'json', 
                success: function(response) {
                    if (response.length > 0) {
                        var data = response[0];
                        $("#district_association_master_id").val(data.district_association_master_id);
                        $("#local_association_id").val(data.local_association_master_id);
                        $("#district_id").val(data.district_master_id);
                    } else {
                        alert("No Records Found");
                    }
                }

            });
            
            $.ajax({
                url: 'scouts_guides_actions_file/getschoolBYLocal.php',
                type: 'post',
                data: {local_association_master_id:local_association_master_id},
                dataType: 'json',
                success:function(response){
                    $(".school_master_id").empty();
                	var len = response.length;
                	if(response == "No Records"){
                	    $(".school_master_id").append("<option value=''>No School Found</option>");
                	} else {
                	    $(".school_master_id").append("<option value=''>Select School</option>");
                		for( var i = 0; i<len; i++){
                			var school_master_id = response[i]['school_master_id'];
                			var school_name = response[i]['school_name'];
                			
                			$(".school_master_id").append("<option value='"+school_master_id+"'>"+school_name+"</option>");
                		}
                	}
                }
            });

        });


        
        // ✅ Capture school_name when user selects school
        $("#school_master_id").change(function(){
            var selectedText = $("#school_master_id option:selected").text();
            $("#school_name").val(selectedText); // hidden field stores school_name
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
        syncMobileAndWhatsApp('mobile_number', 'whatsup_number');
     
        
});
    
    
</script>
</html>
