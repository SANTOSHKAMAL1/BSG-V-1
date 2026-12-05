<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$member_details_id = $_SESSION['member_details_id'];
    $fetchMemberDetailsObj = new User();
    $fetchMemberBYIDForMemberDashboard = $fetchMemberDetailsObj->fetchMemberBYIDForMemberDashboard($member_details_id);
    $member_type = $fetchMemberBYIDForMemberDashboard[0]['member_type'];
    if($member_type =='scout'|| $member_type =='guide'){
        $member_type = 'scout/guide';
    }
    if($member_type =='ranger'|| $member_type =='rover'){
        $member_type = 'rover/ranger';
    }
    $fetchSubjectOfMemberType = $fetchMemberDetailsObj->fetchSubjectOfMemberType($member_type);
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
			    <div class="panel-flat">
    				<div class="col-md-12">
    			        <div class="col-md-6">
    				        <div class="col-md-12 panel panel-flat">
            			        <table class="table table-bordered">
            			            <tr>
            			                <td rowspan="3">
            			                    <?php if($fetchMemberBYIDForMemberDashboard[0]['passport_photo'] != ''){ ?>
                    					        <img src="../document/passport_photo/<?php echo $fetchMemberBYIDForMemberDashboard[0]['passport_photo']; ?>" style="width: 150px;">
                    					    <?php } else { ?>
                    					        <img src="assets/images/profile2.png" style="width: 150px;">
                        					<?php } ?>
            			                </td>
                                        <th colspan="3">Name: <?php echo $fetchMemberBYIDForMemberDashboard[0]['member_name'];?></th>
            			            </tr>
                                    <tr>
                                        <th colspan="3">Father's Name: <?php echo $fetchMemberBYIDForMemberDashboard[0]['father_name'];?></th>
                                    </tr>
                                    <tr>
                                        <th colspan="3">Mother's Name: <?php echo $fetchMemberBYID[0]['mother_name'];?></th>
                                    </tr>
                                    <tr> 
                                        <th colspan="4">Address: <?php echo $fetchMemberBYIDForMemberDashboard[0]['address_communication'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Contact No: <?php echo $fetchMemberBYIDForMemberDashboard[0]['mobile_number'];?></th>
                                        <th>Email ID: <?php echo $fetchMemberBYIDForMemberDashboard[0]['email_id'];?></th>
                                        <th colspan="2">Aadhaar No: <?php echo $fetchMemberBYIDForMemberDashboard[0]['aadhar_no'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth(DD/MM/YYYY): <?php echo $fetchMemberBYIDForMemberDashboard[0]['dob'];?></th>
                                        <th>Date of Joining: <?php echo $fetchMemberBYIDForMemberDashboard[0]['doj'];?></th>
                                        <th>Date of Investiture: <?php echo $fetchMemberBYIDForMemberDashboard[0]['date_of_investiture'];?></th>
                                        <th>Date of Leaving the Unit: <?php echo $fetchMemberBYIDForMemberDashboard[0]['date_of_leaving'];?></th>
                                    </tr>
                                    <tr>
                                        <th colspan="4">Unit Address: <?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_address'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Name of the Crew/Team: <?php echo $fetchMemberBYIDForMemberDashboard[0]['crew_or_team'];?></th>
                                        <th>Pin: <?php echo $fetchMemberBYIDForMemberDashboard[0]['unit_pin'];?></th>
                                        <th colspan="2">Signature of Rover/Ranger: <?php echo $fetchMemberBYIDForMemberDashboard[0]['signature_member'];?></th>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <a href="edit_member.php?member_details_id=<?php echo $fetchMemberBYIDForMemberDashboard[0]['member_details_id']; ?>" style="background:red; padding:5px 20px; color:#FFF; border-radius:5px; float:right;">Edit Details</a>
                                        </td>
                                    </tr>
                                </table>
							    <p>&nbsp;</p>
    			            </div>
    			        </div>
    				    <div class="col-md-6">
    				        <div class="col-md-12 panel panel-flat"><br>
        				        <?php foreach($fetchSubjectOfMemberType as $fetchSubjectOfMemberType) { ?>
        					    <!--<div class="col-md-6">
            						<div class="mb-15">
            							<div class="well well-sm">
            								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
            									<div class="card bg-blue-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
            										<blockquote class="blockquote mb-0">
            											<footer class="blockquote-footer text-white" style="margin-top:0px !important;">
            												<a href="edit_exam_status.php?exam_name=<?php echo $fetchSubjectOfMemberType['exam_name'];?>&member_type=<?php echo $member_type;?>" style="background:#FFF; color:#000;" class="btn btn-labeled legitRipple"><b><i class="icon-file-presentation"></i></b>UPDATE <?php echo $fetchSubjectOfMemberType['exam_name'];?></a>
            											</footer>
            										</blockquote>
            									</div>
            								</div>
            							</div>
            						</div>
            					</div>-->
        					    <div class="col-md-6">
            						<div class="mb-15">
            							<div class="well well-sm">
            								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
            									<div class="card bg-blue-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
            										<a href="edit_exam_status.php?exam_name=<?php echo $fetchSubjectOfMemberType['exam_name'];?>&member_type=<?php echo $member_type;?>">
            										    <div style="padding:15px;">
            											    <span style="color:white; font-size:14px; font-weight:bold;">UPDATE <?php echo $fetchSubjectOfMemberType['exam_name'];?></span>
            										    </div>
            								        </a>
            									</div>
            								</div>
            							</div>
            						</div>
            					</div>
                                <?php } ?>
                                <div class="clearfix"></div>
        					    <div class="col-md-6">
            						<div class="mb-15">
            							<div class="well well-sm">
            								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
            									<div class="card bg-success-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
            										<a href="view_member_badges.php?member_details_id=<?php echo $_SESSION['member_details_id']; ?>">
            										    <div style="padding:15px;">
            											    <span style="color:white; font-size:14px; font-weight:bold;">VIEW BADGES</span>
            										    </div>
            								        </a>
            									</div>
            								</div>
            							</div>
            						</div>
            					</div>
        					    <div class="col-md-6">
            						<div class="mb-15">
            							<div class="well well-sm">
            								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
            									<div class="card bg-success-800 text-white text-center p-3" style="background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
            										<a href="view_member_achievements.php?member_details_id=<?php echo $_SESSION['member_details_id']; ?>">
            										    <div style="padding:15px;">
            											    <span style="color:white; font-size:14px; font-weight:bold;">VIEW ACHIEVEMENTS</span>
            										    </div>
            								        </a>
            									</div>
            								</div>
            							</div>
            						</div>
            					</div>
        					</div>
        					<div class="col-md-12 panel panel-flat"><br />
                                <table class="table table-bordered" style="border:none;">
                                    <tr style="border:none;">
                                        <td style="border:none;"><b>EVENTS</b><a href="" style="float:right;">View all</a></td>
                                    </tr>
                                    <tr>
                                        <td style="border:none;"><b>Hrishikesh Trekking</b> 5 Days Adventure <a href="" style="background:red; padding:5px; color:#FFF; border-radius:5px;">Click Here</a></td>
                                    </tr>
                                    <tr>
                                        <td style="border:none;"><b>Camping:</b> Setting up tents, cooking outdoors, experiencing nature. <a href="" style="background:red; padding:5px; color:#FFF; border-radius:5px;">Click Here</a></td>
                                    </tr>
                                    <tr>
                                        <td style="border:none;"><b>Adventure Sports:</b> Rock climbing, rappelling, ziplining, etc. <a href="" style="background:red; padding:5px; color:#FFF; border-radius:5px;">Click Here</a></td>
                                    </tr>
                                    <tr>
                                        <td style="border:none;"><b>Map Reading and Navigation:</b> Using compasses & maps effectively. <a href="" style="background:red; padding:5px; color:#FFF; border-radius:5px;">Click Here</a></td>
                                    </tr>
                                </table>
                			</div>
    				    </div>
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