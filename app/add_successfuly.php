<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$event_master_id = $_REQUEST['event_master_id'];
	$member_details_id = $_REQUEST['member_details_id'];
	$fetchEventMasterBYIDObj = new User();
    $fetchEventMasterBYID = $fetchEventMasterBYIDObj->fetchEventMasterBYID($event_master_id);
    $fetchMemberBYID = $fetchEventMasterBYIDObj->fetchMemberBYID($member_details_id);
    $fetchEventMemberAlreadyEnrolled = $fetchEventMasterBYIDObj->fetchEventMemberAlreadyEnrolled($member_details_id,$event_master_id);
                    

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
	<style>
		@media print {
            .noprint,.user_name {
                display: none !important;
            }
            #printable_area {
                zoom: 70%;
            }
        }
	</style>
</head>

<body>

    <?php include_once "scouts_guides_includes_file/main_menu.php"; ?>

	<!-- Page container -->
	<div class="page-container">

		<!-- Page content -->
		<div class="page-content">

			<!-- Main content -->
			<div class="content-wrapper"> 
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
			    </div><!--
			    <div class="noprint">
					<button type="submit" onclick="window.print()" id="noprint" class="btn btn-primary" style="margin:10px; float:right;">Print Invoice<i class="icon-arrow-right14 position-right" style="color:#fff;"></i></button>		
				</div>-->
				<p>&nbsp;</p>
			    <table class="table table-bordered">
					<tr>
					   <!-- <td><img src="assets/images/logo_dashboard.png" style="padding:5px;" /></td>-->
						<td>
							<div style="font-weight:600; font-size:20px; padding-top:5px; padding-bottom:3px;"><?php echo $fetchEventMasterBYID[0]['event_name'];?></div>
							<div style="font-weight:500; font-size:12px;"><?php echo $fetchEventMasterBYID[0]['event_venue'];?></div>
						</td>
						<td style="width: 24%;">
                            <p><strong>Enrolled Date & Time:</strong> <?php echo $fetchEventMemberAlreadyEnrolled[0]['created_date']; ?></p>
                        </td>
					</tr>
				</table>
				<table class="table table-bordered">
				    <tr>
				       <th>District Association</th>
				       <th>Local Association</th>
				       <th>Event Name</th>
				    </tr>
				    <tr>
				       <td><?php echo $fetchEventMasterBYID[0]['district_association_name']; ?></td>
				       <td><?php echo $fetchEventMasterBYID[0]['local_association_name']; ?></td>
				       <td><?php echo $fetchEventMasterBYID[0]['event_name']; ?></td>
				    </tr>
				    <tr>
				       <th>Price</th>
				       <th>Start Date</th>
				       <th>End Date</th>
				    </tr>
				    <tr>
				       <td><?php echo $fetchEventMasterBYID[0]['event_price']; ?></td>
				       <td><?php echo $fetchEventMasterBYID[0]['event_start_date']; ?></td>
				       <td><?php echo $fetchEventMasterBYID[0]['event_end_date']; ?></td>
				    </tr>
				    <tr>
				       <th colspan="3">Description</th>
				    </tr>
				    <tr>
				       <td colspan="3"><?php echo $fetchEventMasterBYID[0]['event_description']; ?></td>
				    </tr>
				    <tr>
				       <th colspan="3">Venue</th>
				    </tr>
				    <tr>
				       <td colspan="3"><?php echo $fetchEventMasterBYID[0]['event_venue']; ?></td>
				    </tr>
				</table>
			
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