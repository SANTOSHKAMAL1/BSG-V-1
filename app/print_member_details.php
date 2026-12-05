<?php
    include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$member_details_id = $_REQUEST['member_details_id'];
	$fetchMemberBYIDObj = new User();	
	$fetchMemberBYID = $fetchMemberBYIDObj->fetchMemberBYID($member_details_id);
	$member_type = $fetchMemberBYID[0]['member_type'];
   
    $fetchSubjectOfMemberType = $fetchMemberBYIDObj->fetchSubjectOfMemberType($member_type);
   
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
			#printable_area {
				zoom: 83%;
			}
			#noprint{
    			display:none;
    		}
		}
	</style>
</head>

<body>

	<!-- Main navbar -->
	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>

	<!-- Page container -->
	<div class="page-container">
		<!-- Page content -->
		<div class="page-content">
			<!-- Main content -->
			<div class="content-wrapper" id="printable_area">
				<!-- Dashboard content -->
				<div class="row">
					<div class="col-lg-12">
						<!-- Basic layout-->
						<div class="panel panel-flat">
							<div class="panel-body">
								<table class="table table-bordered">
                                    <tr>
                                        <td width="12%" rowspan="2"><img src="assets/images/bsg_logo_print.png" width="100%" /></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <center>
                                                <font style="font-weight:bold; font-size:16px; border-bottom: 1px solid black; padding-bottom: 2px;">Progress Card</font><br />
                                                <font style="font-weight:600; font-size:20px;">THE BHARAT SCOUTS AND GUIDES</font><br />
                                                <font style="font-weight:500;">
                                                    Lakshmi Mazumdar Bhawan, 16, Mahatma Gandhi Marg, Indraprastha Estate, New Delhi - 110002<br />
                                                    GSTIN: 23AAA000000AA02 | Email: info@bsgindia.org | Phone: 011 23378667
                                                </font>
                                            </center>
                                        </td>
                                       <!-- <td width="12%"><img src="assets/images/profile_print.png" width="100%" /></td>-->
                                        <a href="#" class="display-inline-block content-group-sm">
    								    <?php if($fetchMemberBYID[0]['passport_photo'] != ''){?>
    								    <td width="12%"><img src="../document/passport_photo/<?php echo $fetchMemberBYID[0]['passport_photo']; ?>" width="100%" /></td>
                					    <?php } else {?>
                					        <td width="12%"><img src="assets/images/profile_print.png" width="100%" /></td>
                    					<?php } ?>
    								</a>
                                    </tr>
                                </table>
                                <br>
                               <?php if($member_type == 'scout/guide'){ ?> 
                                <div class="well well-sm" style="padding: 4px;">
                                    <div class="tooltip-inner" style="max-width: none;">
                                        Scout/Guide Progress Card
                                    </div>
                                </div>
                                <br>
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Name: <?php echo $fetchMemberBYID[0]['member_name'];?></th>
                                        <th>Father's Name: <?php echo $fetchMemberBYID[0]['father_name'];?></th>
                                        <th>Mother's Name: <?php echo $fetchMemberBYID[0]['mother_name'];?></th>
                                        <th>Date of Birth: <?php echo $fetchMemberBYID[0]['dob'];?></th>
                                    </tr>
                                    <tr>
                                        <th colspan="4">Home Address: <?php echo $fetchMemberBYID[0]['address_communication'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Contact No: <?php echo $fetchMemberBYID[0]['mobile_number'];?></th>
                                        <th>Email ID: <?php echo $fetchMemberBYID[0]['email_id'];?></th>
                                        <th>Aadhaar No: <?php echo $fetchMemberBYID[0]['aadhar_no'];?></th>
                                        <th>UID No: <?php echo $fetchMemberBYID[0]['uid_no'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Name of the Troop / Company: <?php echo $fetchMemberBYID[0]['troop_or_company'];?></th>
                                        <th>Date of Joining the Unit: <?php echo $fetchMemberBYID[0]['doj'];?></th>
                                        <th>Date of Investiture: <?php echo $fetchMemberBYID[0]['date_of_investiture'];?></th>
                                        <th>Date of Leaving the Unit: <?php echo $fetchMemberBYID[0]['date_of_leaving'];?></th>
                                    </tr>
                                    <tr>
                                        <th colspan="4">Unit Address: <?php echo $fetchMemberBYID[0]['unit_address'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Pin: <?php echo $fetchMemberBYID[0]['unit_pin'];?></th>
                                        <th colspan="3">Signature of Scout/Guide: <?php echo $fetchMemberBYID[0]['signature_member'];?></th>
                                    </tr>
                                </table>
                                <?php } ?> 
                                <?php if($member_type =='rover/ranger'){ ?> 
                                <div class="well well-sm" style="padding: 4px;">
    						    	<div class="tooltip-inner" style="max-width: none;">
    									ROVER/RANGER PROGRESS CARD
    								</div>
								</div><br>
								<table class="table table-bordered">
                                    <tr>
                                        <th>Name: <?php echo $fetchMemberBYID[0]['member_name'];?></th>
                                        <th>Father's Name: <?php echo $fetchMemberBYID[0]['father_name'];?></th>
                                        <th colspan="2">Mother's Name: <?php echo $fetchMemberBYID[0]['mother_name'];?></th>
                                    </tr>
                                    <tr> 
                                        <th colspan="4">Address: <?php echo $fetchMemberBYID[0]['address_communication'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Contact No: <?php echo $fetchMemberBYID[0]['mobile_number'];?></th>
                                        <th>Email ID: <?php echo $fetchMemberBYID[0]['email_id'];?></th>
                                        <th colspan="2">Aadhaar No: <?php echo $fetchMemberBYID[0]['aadhar_no'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth(DD/MM/YYYY): <?php echo $fetchMemberBYID[0]['dob'];?></th>
                                        <th>Date of Joining: <?php echo $fetchMemberBYID[0]['doj'];?></th>
                                        <th>Date of Investiture: <?php echo $fetchMemberBYID[0]['date_of_investiture'];?></th>
                                        <th>Date of Leaving the Unit: <?php echo $fetchMemberBYID[0]['date_of_leaving'];?></th>
                                    </tr>
                                    <tr>
                                        <th colspan="4">Unit Address: <?php echo $fetchMemberBYID[0]['unit_address'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Name of the Crew/Team: <?php echo $fetchMemberBYID[0]['crew_or_team'];?></th>
                                        <th>Pin: <?php echo $fetchMemberBYID[0]['unit_pin'];?></th>
                                        <th colspan="2">Signature of Rover/Ranger: <?php echo $fetchMemberBYID[0]['signature_member'];?></th>
                                    </tr>
                                </table>
                                <?php } ?>
                                <?php if($member_type == 'cub'){ ?>
                            	<div class="well well-sm" style="padding: 4px;">
							    	<div class="tooltip-inner" style="max-width: none;">
										CUB PROGRESS CARD
									</div>
							    </div><br>
								<table class="table table-bordered">
								    <tr>
                                        <th>Name: <?php echo $fetchMemberBYID[0]['member_name'];?></th>
                                        <th>Name of the Cub: <?php echo $fetchMemberBYID[0]['member_name'];?></th>
                                        <th>Father's Name: <?php echo $fetchMemberBYID[0]['father_name'];?></th>
                                        <th>Mother's Name: <?php echo $fetchMemberBYID[0]['mother_name'];?></th>
                                    </tr>
                                    <tr>
                                        <th colspan="4">Address: <?php echo $fetchMemberBYID[0]['address_communication'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Contact No: <?php echo $fetchMemberBYID[0]['mobile_number'];?></th>
                                        <th>Email ID: <?php echo $fetchMemberBYID[0]['email_id'];?></th>
                                        <th>Aadhaar No: <?php echo $fetchMemberBYID[0]['aadhar_no'];?></th>
                                        <th>BSG UID NO: <?php echo $fetchMemberBYID[0]['uid_no'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth: <?php echo $fetchMemberBYID[0]['dob'];?></th>
                                        <th>Date of Joining the Pack: <?php echo $fetchMemberBYID[0]['doj'];?></th>
                                        <th colspan="2">Name and Address of the Unit: <?php echo $fetchMemberBYID[0][''];?></th>
                                    </tr>
                                    <tr>
                                        <th>Pin: <?php echo $fetchMemberBYID[0]['unit_pin'];?></th>
                                        <th>Signature of Cub: <?php echo $fetchMemberBYID[0]['signature_member'];?></th>
                                        <th colspan="2">Signature of CM: <?php echo $fetchMemberBYID[0]['signature_cm'];?></th>
                                    </tr>
								</table>
                                <?php } ?>  
                                <?php if($member_type == 'bulbul'){ ?> 
								<div class="well well-sm" style="padding: 4px;">
							    	<div class="tooltip-inner" style="max-width: none;">
										BULBUL PROGRESS CARD
									</div>
								</div><br>
								<table class="table table-bordered">
								    <tr>
                                        <th>Name: <?php echo $fetchMemberBYID[0]['member_name'];?></th>
                                        <th>Name of the Bulbul: <?php echo $fetchMemberBYID[0]['member_name'];?></th>
                                        <th>Father's Name: <?php echo $fetchMemberBYID[0]['father_name'];?></th>
                                        <th>Mother's Name: <?php echo $fetchMemberBYID[0]['mother_name'];?></th>
                                    </tr>
                                    <tr>
                                        <th colspan="4">Address: <?php echo $fetchMemberBYID[0]['address_communication'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Contact No: <?php echo $fetchMemberBYID[0]['mobile_number'];?></th>
                                        <th>Email ID: <?php echo $fetchMemberBYID[0]['email_id'];?></th>
                                        <th>Aadhaar No: <?php echo $fetchMemberBYID[0]['aadhar_no'];?></th>
                                        <th>BSG UID NO: <?php echo $fetchMemberBYID[0]['uid_no'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth: <?php echo $fetchMemberBYID[0]['dob'];?></th>
                                        <th>Date of Joining the Flock: <?php echo $fetchMemberBYID[0]['doj'];?></th>
                                        <th colspan="2">Name and Address of the Unit: <?php echo $fetchMemberBYID[0]['unit_address'];?></th>
                                    </tr>
                                    <tr>
                                        <th>Pin: <?php echo $fetchMemberBYID[0]['unit_pin'];?></th>
                                        <th>Signature of Bulbul: <?php echo $fetchMemberBYID[0]['signature_member'];?></th>
                                        <th colspan="2">Signature of F.L: <?php echo $fetchMemberBYID[0]['signature_fl'];?></th>
                                    </tr>
								</table>
                                <?php } ?>
                                <br>
                                <?php foreach ($fetchSubjectOfMemberType as $subject) {
                                $exam_name = $subject['exam_name'];
                                $fetchSubjects = $fetchMemberBYIDObj->fetchSubjectOfMemberExamType($member_type, $exam_name);
                            
                                if (!empty($fetchSubjects)) { ?>
                                <div class="well well-sm" style="padding: 4px;">
                                    <div class="tooltip-inner" style="max-width: none;">
                                        <?= htmlspecialchars($exam_name, ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                </div>
                                <br>
                                <table class="table table-bordered">
                                    <tr>
                                        <th>SL No</th>
                                        <th>Subject</th>
                                        <th>Date of Passing</th>
                                        <th>Signature of Examiner</th>
                                    </tr> 
                        
                                    <?php 
                                    // Step 1: Count occurrences of each `group_no` before looping
                                    $groupCounts = [];
                                    foreach ($fetchSubjects as $fetchSubject) {
                                        $group_no = $fetchSubject['group_no'];
                                        if (!isset($groupCounts[$group_no])) {
                                            $groupCounts[$group_no] = 0;
                                        }
                                        $groupCounts[$group_no]++;
                                    }
                        
                                    // Step 2: Track printed `group_no` to apply rowspan correctly
                                    $printedGroups = [];
                        
                                    foreach ($fetchSubjects as $fetchSubject) {
                                        $subject_id = $fetchSubject['subject_id'];
                                        $group_no = $fetchSubject['group_no'];
                                        $fetchResult = $fetchMemberBYIDObj->fetchResultOfMember($member_details_id, $subject_id, $exam_name);
                                    ?>
                                        <tr>
                                            <?php if (!isset($printedGroups[$group_no])) { ?>
                                                <td rowspan="<?= $groupCounts[$group_no]; ?>">
                                                    <?= htmlspecialchars($fetchSubject['group_no'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>
                                            <?php 
                                                $printedGroups[$group_no] = true; // Mark group_no as printed
                                            } ?>
                                            
                                            <td><?= htmlspecialchars($fetchSubject['subject_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?= htmlspecialchars($fetchResult[0]['date_of_passing'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?= htmlspecialchars($fetchResult[0]['examiner_signature'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    <?php } ?>
                                </table><br>
                                <?php } 
                                } 
                                ?>
								<p>&nbsp;</p>
								<center>This is a Computer Generated Document</center>
								<div class="clearfix"></div>
								
								<div class="noprint">
								    <a href="create_member_report_card_pdf.php?member_details_id=<?php echo $member_details_id;?>" class="btn btn-primary" style="width:10%" target="_blank">Download</a>		
								</div>
								<div class="noprint">
									<button type="submit" onclick="window.print()" id="noprint" class="btn btn-primary" style="width:10%; float:right; margin-top:-45px;">Print<i class="icon-arrow-right14 position-right"></i></button>		
								</div>
								
								<p>&nbsp;</p>
								<p>&nbsp;</p>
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

</body>
</html>