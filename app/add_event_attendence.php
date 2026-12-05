<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$event_master_id = $_REQUEST['event_master_id']; 
	$member_details_id = $_REQUEST['member_details_id']; 
	$user_id = $_REQUEST['user_id']; 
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
                <?php 
                    $fetchEventMasterBYIDObj = new User();
                    $fetchEventMasterBYMemberIDAndEventID = $fetchEventMasterBYIDObj->fetchEventMasterBYMemberIDAndEventID($event_master_id,$member_details_id);
                    
                    if(count($fetchEventMasterBYMemberIDAndEventID)>0){
                ?>
				<div class="row">
					<div class="col-lg-12">
						<div class="panel panel-flat">
						    <div class="panel-body">
        					    <div class="well well-sm">
        		                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
        								<div class="tooltip-inner" style="max-width: none;background-color:#1b6603c9;">
        									 Enrollment for the event was successful
        								</div>
        							</div>
        					    </div>
							</div>
					    </div>		
			        </div>
			    </div>
			    <?php } else { ?>

				<!-- Dashboard content -->
				<div class="row">
					<div class="col-lg-12">
						<!-- Basic layout-->
							<div class="panel panel-flat">
							<center>
								<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in  Event. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">event added successfully.
									</div>
								<?php } } ?></center>
							<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addEventAttendence" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <?php
									   
                            		    $fetchEventMasterBYID = $fetchEventMasterBYIDObj->fetchEventMasterBYID($event_master_id);
									?>
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												 <?php echo $fetchEventMasterBYID[0]['event_name'];?>
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
									
								    <table class="table table-bordered" id="city">
										<tr>
										    <th colspan="2">District Association</th>
										    <th colspan="2">Local Association</th>
										</tr>
										<tr>		
											<td colspan="2"><input type="text" class="form-control"  value="<?php echo $fetchEventMasterBYID[0]['district_association_name'];?>" readonly></td>		
											<td colspan="2"><input type="text" class="form-control"  value="<?php echo $fetchEventMasterBYID[0]['local_association_name'];?>" readonly></td>		
										
										</tr>
										<tr>
											<th>Event Name</th>
											<th>Start Date</th>
											<th>End Date</th>
											<th>Price</th>
										</tr>
										<tr>
										    <td><input type="text" class="form-control" value="<?php echo $fetchEventMasterBYID[0]['event_name'];?>" readonly></td>
										    <td><input type="date" class="form-control"  value="<?php echo $fetchEventMasterBYID[0]['event_start_date'];?>" readonly></td>
										    <td><input type="date" class="form-control"  value="<?php echo $fetchEventMasterBYID[0]['event_end_date'];?>" readonly></td>
										    <td><input type="text" class="form-control"  name="paid_amount" value="<?php echo $fetchEventMasterBYID[0]['event_price'];?>" readonly></td>		
										</tr>
										<tr>
										    <th colspan="2">Description</th>
										    <th colspan="2">Venue</th>
										</tr>
										<tr>
										    <td colspan="2"><textarea class="form-control" readonly><?php echo $fetchEventMasterBYID[0]['event_description'];?></textarea></td>
										    <td colspan="2"><textarea class="form-control" readonly><?php echo $fetchEventMasterBYID[0]['event_venue'];?></textarea></td>
										</tr>
									</table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
										<input type="submit" class="btn btn-primary legitRipple"  value="Enroll in this Event" style="width: 20%;">
										<input type="hidden" name="event_master_id" value="<?php echo $event_master_id?>">
										<input type="hidden" name="member_details_id" value="<?php echo $member_details_id?>">
										<input type="hidden" class="form-control"  name="paid_amount" value="<?php echo $fetchEventMasterBYID[0]['event_price'];?>">
										<input type="hidden" name="user_id" value="<?php echo $user_id?>">
									</div>
								</div>
							</form>
							</div>
						<!-- /basic layout -->
					</div>
				</div>
				<?php } ?>
			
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