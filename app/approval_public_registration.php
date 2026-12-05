<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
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
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/datatables.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/jszip/jszip.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/buttons.min.js"></script>
	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<script type="text/javascript" src="assets/js/pages/datatables_extension_buttons_html5.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/ripple.min.js"></script>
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
							<div class="panel-body">
							    <center>
    						         <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
    									<div style="color:red; text-align:center; font-weight:500;">Unable To Approve Due To A Technical Issue. Please contact The Support Team.</div> <br />
    								<?php } elseif($_REQUEST['auth']=='s'){ ?>
    									<div style="color:green; text-align:center; font-weight:500;">The Member has been Approved successfully.</div> <br />
    								<?php } elseif($_REQUEST['auth']=='rs'){ ?>
    									<div style="color:green; text-align:center; font-weight:500;">The Member has been rejected successfully.</div> <br />
    								<?php } elseif($_REQUEST['auth']=='rf'){ ?>
    									<div style="color:red; text-align:center; font-weight:500;">Unable To rejected Due To A Technical Issue. Please contact The Support Team.</div> <br />
    								<?php } } ?>
    						    </center>
							    <div class="well well-sm">
				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
										<div class="tooltip-inner" style="max-width: none;">
											VIEW ALL PUBLIC REGISTRATION STUDENTS
										</div>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div>
								<table class="table datatable-button-html5-basic">
									<thead>
										<tr>
											<th>Name</th>
											<th>Father Name</th>
											<th>Mother Name</th>
											<th>Present Advancement</th>
											<th>School</th>
											<th>District Association</th>
											<th>Local Association</th>
											<!--<th>Unit Name</th>-->
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
									<?php $role = $_SESSION['role'];
									   $fetchStudentObj = new User();
									   if($role == 'school') {
									        $user_id = $_SESSION['user_id'];
    									    $fetchUserBYID = $fetchStudentObj->fetchUserBYID($user_id);
    									    $school_master_id = $fetchUserBYID[0]['member_details_id'];
    									    $fetchStudent = $fetchStudentObj->fetchStudentByMemberRegistration($school_master_id);
									   }

									   if($fetchStudent != 0){
											foreach($fetchStudent as $records){
									?>
										<tr>
											<td><?php echo $records['member_name']; ?></td>
											<td><?php echo $records['father_name']; ?></td>
											<td><?php echo $records['mother_name']; ?></td>
											<td><?php echo $records['present_advancement']; ?></td>
											<td><?php echo $records['school_name']; ?></td>
											<td><?php echo $records['district_association_name']; ?></td>
											<td><?php echo $records['local_association_name']; ?></td>
											<!--<td><?php echo $records['unit_name']; ?></td>-->
											<td>
										        <a href="scouts_guides_actions_file/scouts_guides_user_action.php?f=UpdateapprovalPublicRegistration&member_registration_details_id=<?php echo $records['member_registration_details_id']; ?>" ><b style="background: #004185;color: #FFF;padding: 7px;border-radius: 5px;margin-right: 8px;">Approve</b></a>
										        <a href="javascript:void(0);" onclick="openRejectModal(<?php echo $records['member_registration_details_id']; ?>)" style="background: #d30f34;color: #FFF;padding: 7px;border-radius: 5px;margin-right: 8px;"><b>Reject</b></a>
										    </td>
										</tr>
									  <?php } 
                                        } else { ?>
                                            <tr>
                                                <td colspan="9" style="text-align:center; color:#888;">
                                                    No Student Records Available
                                                </td>
                                            </tr>
                                        <?php } ?>
									</tbody>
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
	<div id="RejectModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reason for Member Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="post" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=rejectMemberRegistrationBYSchool">
                        <div class="form-group">
                            <label for="reject_reason">Reject Reason</label>
                            <textarea type="text" class="form-control" id="school_reject_reason" name="school_reject_reason" rows="5" required></textarea>
                        </div>
                        <input type="hidden" id="member_registration_details_id" name="member_registration_details_id" value="">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
	<!-- /page container -->
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>
<script>
    
window.openRejectModal = function(member_registration_details_id) {
    $('#member_registration_details_id').val(member_registration_details_id);
    $('#RejectModal').modal('show'); 
}

    document.querySelectorAll("th").forEach(el => {
    el.innerText = el.innerText
        .toLowerCase()
        .replace(/\b\w/g, c => c.toUpperCase());
    });
</script>