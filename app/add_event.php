<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$fetchEventObj = new User();
	$member_details_id = $_SESSION['member_details_id'];
	$fetchLocalAssociationByID = $fetchEventObj->fetchLocalAssociationByID($member_details_id);
	$local_association_name = $fetchLocalAssociationByID[0]['local_association_name'];
	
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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Event. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Event added successfully.
									</div>
								<?php } } ?></center>
								
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addEvent" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD EVENTS DETAILS
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
								    <table class="table table-bordered" id="city">
										<tr>
                                            <?php
                                                $role = $_SESSION['role'];
                                                    if($role == 'admin'){?>
                                                        <th colspan="2">District Association</th>
                                                        <th colspan="2">Local Association</th>
                                            <?php } else if($role == 'local_association'){?>
                                                        <th colspan="4">Local Association</th>
                                            <?php } else if($role == 'district_association'){?>
                                                        <th colspan="2">District Association</th>
                                                        <th colspan="2">Local Association</th>
                                            <?php } ?>
										</tr>
										<tr>
										   <?php if($role == 'super_admin'){?>
											<td colspan="2">
											    <?php $fetchDistrictAssociation = $fetchEventObj->fetchDistrictAssociation();?>
											    <select name="district_association_master_id" id="district_association_master_id" class="select district_association_master_id" required>
                                                    <option value="" >Select District Association</option>
                                                    <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                        <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                    <?php } ?>
                                                </select>
											</td>
										    <td colspan="2">
											    <select class="select local_association_master_id" name="local_association_master_id" id="local_association_master_id" required>
											        <option value="">Select Local Association</option>
											    </select>
											</td>
										<?php } else if ($role == 'local_association'){ ?>
                                            <td colspan="4">
                                                <input type="text" class="form-control" name="local_association_name" value="<?php echo $local_association_name; ?>" readonly />
                                                <input type="hidden" class="form-control" name="local_association_master_id" value="<?php echo $member_details_id; ?>" />
                                            </td>
                                        <?php }  else if ($role == 'district_association'){ ?>
                                            <td colspan="2">
											    <?php $fetchDistrictAssociation = $fetchEventObj->fetchDistrictAssociation();?>
											    <select name="district_association_master_id" id="district_association_master_id" class="select district_association_master_id" required>
                                                    <option value="" >Select District Association</option>
                                                    <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){
                                                        if($fetchDistrictAssociation['district_association_master_id'] == $member_details_id){
                                                    ?>
                                                        <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                    <?php }} ?>
                                                </select>
											</td>
										    <td colspan="2">
											    <select class="select local_association_master_id" name="local_association_master_id" id="local_association_master_id" required>
											        <option value="">Select Local Association</option>
											    </select>
											</td>
                                        <?php } ?>
										</tr>
										<tr>
											<th>Event Name</th>
											<th>Start Date</th>
											<th>End Date</th>
											<th>Price</th>
										</tr>
										<tr>
										    <td><input type="text" class="form-control" name="event_name" placeholder="Event Name" required></td>
										    <td><input type="date" class="form-control" id="event_start_date" name="event_start_date" placeholder="Event Start Date" required min="<?php echo date('Y-m-d'); ?>"></td>
										    <td><input type="date" class="form-control" id="event_end_date" name="event_end_date"  placeholder="Event End Date"required></td>
										    <td><input type="number" class="form-control" name="event_price" placeholder="Event Price" required></td>		
										</tr>
										<tr>
										    <th colspan="2">Description</th>
										    <th colspan="2">Venue</th>
										</tr>
										<tr>
										    <td colspan="2"><textarea class="form-control" name="event_description" placeholder="Event Description"></textarea></td>
										    <td colspan="2"><textarea class="form-control" name="event_venue" placeholder="Event Venue" required></textarea></td>
										</tr>
									</table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
										<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
										<input type="hidden" class="form-control" name="state_master_id" value="11" required>
										<input type="submit" class="btn btn-primary"  value="Submit" style="width:100%;">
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
        $("#local_association_master_id").prop("disabled", true);
        var state_master_id = 11;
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
		    $("#local_association_master_id").prop("disabled", false);
    		$('.local_association_master_id').empty();
    		var district_association_master_id = $(this).val();
    		$.ajax({
    			url: 'scouts_guides_actions_file/getlocalassociation.php',
    			type: 'post',
    			data: {district_association_master_id:district_association_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".local_association_master_id").append("<option value=''>No Local Association Found</option>");
    				} else {
    				    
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
    	
    });
    
document.getElementById('event_start_date').addEventListener('change', function() {
    let startDate = this.value;
    document.getElementById('event_end_date').setAttribute('min', startDate);
});
</script>