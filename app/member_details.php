<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$member_details_id = $_REQUEST['member_details_id'];
    $fetchMemberDetailsObj = new User();
    $fetchMemberBYIDForDetails = $fetchMemberDetailsObj->fetchMemberBYIDForDetails($member_details_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php include_once "scouts_guides_includes_file/title.php"; ?>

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
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/core/libraries/jasny_bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/styling/uniform.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/moment/moment.min.js"></script>

	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<!-- /theme JS files -->

</head>

<body>
    <?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
	<!-- Page container -->
	<div class="page-container">

		<!-- Page content -->
		<div class="page-content">

			<div class="content-wrapper">
			    
			    <h4 class="panel-title">Profile</h4>
                <div class="col-md-6 panel panel-flat" style="-webkit-box-shadow:none !important;box-shadow:none !important;">
                    <div class="col-md-12" style="width:100%; padding:0 20px; border:1px solid #ddd; border-radius:5px;">
                    <div class="col-md-6">
						<?php if($fetchMemberBYIDForDetails[0]['passport_photo'] != ''){ ?>
					        <img src="../document/passport_photo/<?php echo $fetchMemberBYIDForDetails[0]['passport_photo']; ?>" style="width: 100%;">
					    <?php } else { ?>
					        <img src="assets/images/profile2.png" style="width: 100%;">
    					<?php } ?>
    			    </div>
                    <div class="col-md-6"><br/>
                        <table class="table table-bordered" style="border:none;">
                            <tr style="border:none;">
                                <td style="border:none;"><b><?php echo strtoupper($fetchMemberBYIDForDetails[0]['member_name']); ?></b></td>
                            </tr>
                            <tr>
                                <td style="border:none;">DOB : <?php echo $fetchMemberBYIDForDetails[0]['dob']; ?></td>
                            </tr>
                            <tr>
                                <td style="border:none;">Contact Number : <?php echo $fetchMemberBYIDForDetails[0]['mobile_number']; ?></td>
                            </tr>
                            <tr>
                                <td style="border:none;">Email ID : <?php echo $fetchMemberBYIDForDetails[0]['email_id']; ?></td>
                            </tr>
                            <tr>
                                <td style="border:none;">class : <?php echo $fetchMemberBYIDForDetails[0]['class']; ?></td>
                            </tr>
                        </table>
    			    </div>
    			    </div>
    			</div>
    			<div class="col-md-6 panel panel-flat"><br />
                   <table class="table table-bordered" style="border:none;">
                            <tr>
                                <td style="border:none;">Member Type : <?php echo $fetchMemberBYIDForDetails[0]['member_type']; ?></td>
                            </tr>
                            <tr>
                                <td style="border:none;">Sats Number : <?php echo $fetchMemberBYIDForDetails[0]['sats_number']; ?></td>
                            </tr>
                            <tr>
                                <td style="border:none;">District Name : <?php echo $fetchMemberBYIDForDetails[0]['district_name']; ?></td>
                            </tr>
                            <tr>
                                <td style="border:none;">Blood Group : <?php echo $fetchMemberBYIDForDetails[0]['blood_group']; ?></td>
                            </tr>
                            <tr>
                                <td style="border:none;">DOJ : <?php echo $fetchMemberBYIDForDetails[0]['created_date']; ?></td>
                            </tr>
                    </table>
    			</div>
    			<div class="clearfix"></div>
                <div class="col-md-12 panel panel-flat" style="margin-right:20px;">
					<div class="panel-heading">
					    <b class="panel-title">Basic information</b><a href="" style="float:right;">View all</a>	
					</div>

					<div class="panel-body">
						<form action="#">
							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>Father Name</label>
										<input type="text" value="<?php echo $fetchMemberBYIDForDetails[0]['father_name']; ?>" class="form-control" readonly>
									</div>
									<div class="col-md-6">
										<label>Mother Name</label>
										<input type="text" value="<?php echo $fetchMemberBYIDForDetails[0]['mother_name']; ?>" class="form-control" readonly>
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="row">
									<div class="col-md-12">
										<label>Address line 1</label>
										<input type="text" value="<?php echo $fetchMemberBYIDForDetails[0]['address_communication']; ?>" class="form-control" readonly>
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="row">
									<div class="col-md-4">
										<label>City</label>
										<input type="text" value="Bangalore" class="form-control" readonly>
									</div>
									<div class="col-md-4">
										<label>State/Province</label>
										<input type="text" value="<?php echo $fetchMemberBYIDForDetails[0]['country']; ?>" class="form-control" readonly>
									</div>
									<div class="col-md-4">
										<label>ZIP code</label>
										<input type="text" value="<?php echo $fetchMemberBYIDForDetails[0]['postal_zip_code']; ?>" class="form-control" readonly>
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>Institution Name</label>
										<input type="text" readonly="readonly" value="<?php echo $fetchMemberBYIDForDetails[0]['institution_name']; ?>" class="form-control" readonly>
									</div>
									<div class="col-md-6">
										<label>Group Name</label>
										<input type="text" readonly="readonly" value="<?php echo $fetchMemberBYIDForDetails[0]['unit_name']; ?>" class="form-control" readonly>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<!-- /main content -->
		</div>
		<!-- /page content -->
	</div>
	<!-- /page container -->
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>
