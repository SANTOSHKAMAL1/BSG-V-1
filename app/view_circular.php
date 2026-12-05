<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$fetchCircularObj = new User();
	$year = $_REQUEST['year'];
	if(!empty($year) && $year != 0){
	  $fetchCircular = $fetchCircularObj->fetchCircularBYYear($year);   
	}elseif($year == 0){
	  $fetchCircular = $fetchCircularObj->fetchCircular();   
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
	<!-- /Core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/pages/datatables_extension_buttons_html5.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/ripple.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/datatables.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/jszip/jszip.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/buttons.min.js"></script>
	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<!-- Theme JS files -->
	
	<script type="text/javascript" src="assets/js/core/libraries/jasny_bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/styling/uniform.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/autosize.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/typeahead/typeahead.bundle.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/typeahead/handlebars.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/passy.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/maxlength.min.js"></script>
	<script type="text/javascript" src="assets/js/pages/form_layouts.js"></script>
	<!-- /theme JS files -->
</head>

<body>

	<!-- Main navbar -->
	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
	<!-- /main navbar -->

	<!-- Page container -->
	<div class="page-container">

		<!-- Page content -->
		<div class="page-content">

			<!-- Main content -->
			<div class="content-wrapper">

				<!-- Dashboard content -->
				<div class="row">
				    <div class="col-lg-6">
				    <form action="view_circular.php" method="get">
                        <div class="panel panel-flat">
                            <div class="panel-body">
                                <table class="table table-bordered">
                                    <tbody><tr>
                                        <td>
                                            <select class="select" name="year" required="">
                                                <option value="0">Select All</option>
                                                <?php for($year = 2024; $year <= 2029; $year++) { ?>
                                                    <option value="<?php echo $year; ?>">
                                                        <?php echo $year; ?>
                                                    </option>
                                                <?php } ?>
                                            
                                            </select>
                                        </td>
                                        <td><input type="submit" class="btn btn-primary legitRipple" id="submit" value="Submit" style="width:100%;"></td>
                                    </tr>
                                </tbody></table>
                            </div>
                        </div>
                    </form>
                </div>
					<div class="col-lg-12">
						<!-- Basic layout-->
							<div class="panel panel-flat"><br>
							     <center>
							         <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='ds'){ ?>
										<div style="color:green; text-align:center; font-weight:500;">Deleted successfully.
										</div> <br />
									<?php } elseif($_REQUEST['auth']=='df'){ ?>
										<div style="color:green; text-align:center; font-weight:500;">Failed To Delete.
										</div>
									<?php } } ?>
							    </center>
								<div class="panel-body" style="padding-top:0px !important;">
								<div class="panel-heading" style="padding-top:0px !important;">
									<h5 class="panel-title">View Circular Details</h5>
								</div>
							    	<table class="table datatable-button-html5-basic">
									<thead>
										<tr>
    										<th>Name</th>
    								        <th>Description</th>
    								        <th>Circular Name</th>
    								        <th>Published On</th>
    								        <th>Year</th>
    								        <th>Created By</th>
    								        <th>Created On</th>
    								        <th>View Document</th>
										</tr>
									</thead>
									<?php foreach($fetchCircular as $records){?>
										<tr>
											<td><?php echo $records['name']; ?></td>
											<td><?php echo $records['description']; ?></td>
											<td><?php echo $records['circular_name']; ?></td>
											<td><?php echo $records['published_on']; ?></td>
											<td><?php echo $records['year']; ?></td>
											<td><?php echo $records['user_name']; ?></td>
											<td><?php echo $records['created_date']; ?></td>
											<td><a href="circular/<?php echo $records['circular'] ?>" target="_blank">View</a></td>
										</tr>
										<?php } ?>
								</table>
							</div>
							</div>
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
