<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$member_details_id = $_REQUEST['member_details_id'];
    $fetchMemberDetailsObj = new User();
    $fetchMemberBYIDForMemberDashboard = $fetchMemberDetailsObj->fetchMemberBYIDForMemberDashboard($member_details_id);
    $member_type = $fetchMemberBYIDForMemberDashboard[0]['member_type'];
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
			<!-- Main content -->
			<div class="content-wrapper">
				<!-- Dashboard content -->
				<div class="row">
					<div class="col-lg-12">
						<!-- Basic layout-->
						<div class="panel panel-flat">
						    <center>
							<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
								<div style="color:red; text-align:center; font-weight:500;">Oops! There was an error updating the member. Please contact technical support.</div>
							<?php } elseif($_REQUEST['auth']=='s'){ ?>
								<div style="color:green; text-align:center; font-weight:500;">Member updated successfully.</div>
							<?php } } ?>
							</center>
							<div class="panel-body">
							    <div class="well well-sm">
				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
										<div class="tooltip-inner" style="max-width: none;">
											EDIT MEMBER 
										</div>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div><br>
								<?php if($member_type =='cub') { ?>
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateProfile" method="POST" enctype="multipart/form-data">
    							    <table class="table table-bordered">
    									<tr>
    										<th>Member Name</th>
    										<th>Father's Name</th>
    										<th>Mother's Name</th>
    										<th>Contact No</th>
    										<th>E-mail ID</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="text" class="form-control" name="member_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['member_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="father_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['father_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="mother_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mother_name']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="mobile_number" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mobile_number']; ?>">
    										</td>	
    										<td>
    											<input type="email" class="form-control" name="email_id" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['email_id']; ?>">
    										</td>
    									</tr>	
    									<tr>
    										<th>BSG UID No</th>
    										<th>Date of Birth</th>
    										<th>Date of Joining the Pack</th>
    										<th>Aadhar No</th>
    										<th>PIN</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="text" class="form-control" name="uid_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['uid_no']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="dob" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['dob']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="doj" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['doj']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="aadhar_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['aadhar_no']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="unit_pin" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_pin']; ?>">
    										</td>
    									</tr>
    									<tr>
    										<th colspan="5">Address</th>
    									</tr>
    									<tr>
    										<td colspan="5">
    										    <textarea class="form-control" name="address_communication" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['address_communication']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="5">Unit Address</th>
    									</tr>
    									<tr>
    										<td colspan="5">
    										    <textarea class="form-control" name="unit_address" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_address']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="2">Signature of Cub</th>
    										<th colspan="3">Signature of CM</th>
    									</tr>
    									<tr>
    										<td>
    										    <input type="file" class="form-control" name="signature_member" accept="image/*">
    										</td>
    										<td>
    										    <?php if($fetchMemberBYIDForMemberDashboard[0]['signature_member'] != ''){ ?>
    										    <a href="signature/<?php echo $fetchMemberBYIDForMemberDashboard[0]['signature_member']; ?>" target="_blank">View</a>
    										    <?php } ?>
    										</td>
    										<td colspan="2">
    										    <input type="file" class="form-control" name="signature_cm" accept="image/*">
    										</td>
    										<td>
    										    <?php if($fetchMemberBYIDForMemberDashboard[0]['signature_cm'] != ''){ ?>
    										    <a href="signature/<?php echo $fetchMemberBYIDForMemberDashboard[0]['signature_cm']; ?>" target="_blank">View</a>
    										    <?php } ?>
    										</td>
    									</tr>
    								</table>
    								<div class="clearfix"></div>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
    									<input type="hidden" class="form-control" name="member_details_id" value="<?php echo $member_details_id; ?>" required>
    									<input type="submit" class="btn btn-primary"  value="Submit" style="width:100%;">
    								</div>
								</form>
								<?php } elseif($member_type =='bulbul') { ?>
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateProfile" method="POST" enctype="multipart/form-data">
    							    <table class="table table-bordered">
    									<tr>
    										<th>Member Name</th>
    										<th>Father's Name</th>
    										<th>Mother's Name</th>
    										<th>Contact No</th>
    										<th>E-mail ID</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="text" class="form-control" name="member_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['member_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="father_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['father_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="mother_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mother_name']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="mobile_number" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mobile_number']; ?>">
    										</td>	
    										<td>
    											<input type="email" class="form-control" name="email_id" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['email_id']; ?>">
    										</td>
    									</tr>	
    									<tr>
    										<th>BSG UID No</th>
    										<th>Date of Birth</th>
    										<th>Date of Joining the Flock</th>
    										<th>Aadhar No</th>
    										<th>PIN</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="text" class="form-control" name="uid_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['uid_no']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="dob" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['dob']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="doj" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['doj']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="aadhar_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['aadhar_no']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="unit_pin" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_pin']; ?>">
    										</td>
    									</tr>
    									<tr>
    										<th colspan="5">Address</th>
    									</tr>
    									<tr>
    										<td colspan="5">
    										    <textarea class="form-control" name="address_communication" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['address_communication']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="5">Unit Address</th>
    									</tr>
    									<tr>
    										<td colspan="5">
    										    <textarea class="form-control" name="unit_address" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_address']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="2">Signature of Bulbul</th>
    										<th colspan="3">Signature of F.L</th>
    									</tr>
    									<tr>
    										<td>
    										    <input type="file" class="form-control" name="signature_member" accept="image/*">
    										</td>
    										<td>
    										    <?php if($fetchMemberBYIDForMemberDashboard[0]['signature_member'] != ''){ ?>
    										    <a href="signature/<?php echo $fetchMemberBYIDForMemberDashboard[0]['signature_member']; ?>" target="_blank">View</a>
    										    <?php } ?>
    										</td>
    										<td colspan="2">
    										    <input type="file" class="form-control" name="signature_fl" accept="image/*">
    										</td>
    										<td>
    										    <?php if($fetchMemberBYIDForMemberDashboard[0]['signature_fl'] != ''){ ?>
    										    <a href="signature/<?php echo $fetchMemberBYIDForMemberDashboard[0]['signature_fl']; ?>" target="_blank">View</a>
    										    <?php } ?>
    										</td>
    									</tr>
    								</table>
    								<div class="clearfix"></div>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
    									<input type="hidden" class="form-control" name="member_details_id" value="<?php echo $member_details_id; ?>" required>
    									<input type="submit" class="btn btn-primary"  value="Submit" style="width:100%;">
    								</div>
								</form>
								<?php } elseif($member_type == 'scout' || $member_type == 'guide') { ?>
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateProfile" method="POST" enctype="multipart/form-data">
    							    <table class="table table-bordered">
    									<tr>
    										<th>Member Name</th>
    										<th>Father's Name</th>
    										<th>Mother's Name</th>
    										<th>Contact No</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="text" class="form-control" name="member_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['member_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="father_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['father_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="mother_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mother_name']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="mobile_number" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mobile_number']; ?>">
    										</td>
    									</tr>	
    									<tr>
    										<th>E-mail ID</th>
    										<th>BSG UID No</th>
    										<th>Date of Birth</th>
    										<th>Aadhar No</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="email" class="form-control" name="email_id" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['email_id']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="uid_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['uid_no']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="dob" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['dob']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="aadhar_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['aadhar_no']; ?>">
    										</td>	
    									</tr>
    									<tr>
    									    
    										<th>PIN</th>
    										<th>Date of Joining the Unit</th>
    										<th>Date of Investiture</th>
    										<th>Date of Leaving the Unit</th>
    									</tr>
    									<tr> 
    										<td>
    											<input type="number" class="form-control" name="unit_pin" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_pin']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="doj" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['doj']; ?>">
    										</td>  	
    										<td>
    											<input type="date" class="form-control" name="date_of_investiture" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['date_of_investiture']; ?>">
    										</td>  	
    										<td>
    											<input type="date" class="form-control" name="date_of_leaving" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['date_of_leaving']; ?>">
    										</td> 
    									</tr>
    									<tr>
    										<th colspan="4">Address</th>
    									</tr>
    									<tr>
    										<td colspan="4">
    										    <textarea class="form-control" name="address_communication" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['address_communication']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="4">Unit Address</th>
    									</tr>
    									<tr>
    										<td colspan="4">
    										    <textarea class="form-control" name="unit_address" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_address']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="2">Name of the Troop/Company</th>
    										<th colspan="2">Signature of Scout/Guide</th>
    									</tr>
    									<tr>
    										<td colspan="2">
    										    <input type="text" class="form-control" name="troop_or_company">
    										</td>
    										<td>
    										    <input type="file" class="form-control" name="signature_member" accept="image/*">
    										</td>
    										<td>
    										    <?php if($fetchMemberBYIDForMemberDashboard[0]['signature_member'] != ''){ ?>
    										    <a href="signature/<?php echo $fetchMemberBYIDForMemberDashboard[0]['signature_member']; ?>" target="_blank">View</a>
    										    <?php } ?>
    										</td>
    									</tr>
    								</table>
    								<div class="clearfix"></div>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
    									<input type="hidden" class="form-control" name="member_details_id" value="<?php echo $member_details_id; ?>" required>
    									<input type="submit" class="btn btn-primary"  value="Submit" style="width:100%;">
    								</div>
								</form>
								<?php } elseif($member_type == 'ranger' || $member_type == 'rover') { ?>
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateProfile" method="POST" enctype="multipart/form-data">
    							    <table class="table table-bordered">
    									<tr>
    										<th>Member Name</th>
    										<th>Father's Name</th>
    										<th>Mother's Name</th>
    										<th>Contact No</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="text" class="form-control" name="member_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['member_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="father_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['father_name']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="mother_name" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mother_name']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="mobile_number" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['mobile_number']; ?>">
    										</td>
    									</tr>	
    									<tr>
    										<th>E-mail ID</th>
    										<th>BSG UID No</th>
    										<th>Date of Birth</th>
    										<th>Aadhar No</th>
    									</tr>
    									<tr>	
    										<td>
    											<input type="email" class="form-control" name="email_id" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['email_id']; ?>">
    										</td>	
    										<td>
    											<input type="text" class="form-control" name="uid_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['uid_no']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="dob" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['dob']; ?>">
    										</td>	
    										<td>
    											<input type="number" class="form-control" name="aadhar_no" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['aadhar_no']; ?>">
    										</td>	
    									</tr>
    									<tr>
    									    
    										<th>PIN</th>
    										<th>Date of Joining</th>
    										<th>Date of Investiture</th>
    										<th>Date of Leaving the Unit</th>
    									</tr>
    									<tr> 
    										<td>
    											<input type="number" class="form-control" name="unit_pin" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_pin']; ?>">
    										</td>	
    										<td>
    											<input type="date" class="form-control" name="doj" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['doj']; ?>">
    										</td>  	
    										<td>
    											<input type="date" class="form-control" name="date_of_investiture" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['date_of_investiture']; ?>">
    										</td>  	
    										<td>
    											<input type="date" class="form-control" name="date_of_leaving" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['date_of_leaving']; ?>">
    										</td> 
    									</tr>
    									<tr>
    										<th colspan="4">Address</th>
    									</tr>
    									<tr>
    										<td colspan="4">
    										    <textarea class="form-control" name="address_communication" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['address_communication']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="4">Unit Address</th>
    									</tr>
    									<tr>
    										<td colspan="4">
    										    <textarea class="form-control" name="unit_address" required><?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_address']; ?></textarea>
    										</td>
    									</tr>
    									<tr>
    										<th colspan="2">Name of the Crew/Team</th>
    										<th colspan="2">Signature of Rover/Ranger</th>
    									</tr>
    									<tr>
    										<td colspan="2">
    										    <input type="text" class="form-control" name="crew_or_team" value="<?php echo $fetchMemberBYIDForMemberDashboard[0]['crew_or_team']; ?>">
    										</td>
    										<td>
    										    <input type="file" class="form-control" name="signature_member" accept="image/*">
    										</td>
    										<td>
    										    <?php if($fetchMemberBYIDForMemberDashboard[0]['signature_member'] != ''){ ?>
    										    <a href="signature/<?php echo $fetchMemberBYIDForMemberDashboard[0]['signature_member']; ?>" target="_blank">View</a>
    										    <?php } ?>
    										</td>
    									</tr>
    								</table>
    								<div class="clearfix"></div>
    								<p>&nbsp;</p>
    								<div class="text-right">
    									<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
    									<input type="hidden" class="form-control" name="member_details_id" value="<?php echo $member_details_id; ?>" required>
    									<input type="submit" class="btn btn-primary"  value="Submit" style="width:100%;">
    								</div>
								</form>
								<?php } ?>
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