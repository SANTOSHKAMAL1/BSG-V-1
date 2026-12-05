<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
    $role = $_SESSION['role'];
    $fetchSchoolObj = new User();
    if($role == 'district_association'){
        $district_association_master_id = $_SESSION['member_details_id'];
	    $fetchSchool = $fetchSchoolObj->fetchSchoolCreatedBYLocal($district_association_master_id);
	    $fetchSchoolApproved = $fetchSchoolObj->fetchSchoolApprovedByDistrictAssociation($district_association_master_id);
	    $fetchSchoolRejected = $fetchSchoolObj->fetchSchoolRejectedByDistrictAssociation($district_association_master_id);
    } else if($role == 'super_admin'){
	    $fetchSchool = $fetchSchoolObj->fetchSchoolApprovedByAllDistrictAssociation();
        $fetchSchoolApproved = $fetchSchoolObj->fetchSchoolApprovedBYState();
        $fetchSchoolRejected = $fetchSchoolObj->fetchSchoolRejectedByState();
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
	
    <style>
       .nav-tabs > li > a {
            background-color: #f8f9fa;   /* default background */
            color: #000;                 /* default text color */
            font-weight: 600;
            border-radius: 6px 6px 0 0;  /* rounded corners */
        }
        
        .nav-tabs > li.active > a,
        .nav-tabs > li.active > a:focus,
        .nav-tabs > li.active > a:hover {
            background-color: #237472;   /* active background */
            color: #fff !important;      /* active text color */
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
				<!-- Dashboard content -->
				<div class="row">
					<div class="col-lg-12">
    				    <div class="tabbable">
							<ul class="nav nav-tabs nav-justified">
								<li class="active"><a href="#basic-justified-tab1" data-toggle="tab" aria-expanded="true"> Explore Available Schools</a></li>
								<li class=""><a href="#basic-justified-tab2" data-toggle="tab" aria-expanded="false"> View All approved Schools</a></li>
								<li class=""><a href="#basic-justified-tab3" data-toggle="tab" aria-expanded="false"> View All Unapproved Schools</a></li>
							</ul>
    
							<div class="tab-content">
								<div class="tab-pane active" id="basic-justified-tab1">
								    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="panel panel-flat">
                    						    <center>
                    						         <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='s'){ ?>
                    									<div style="color:green; text-align:center; font-weight:500;">The school has been rejected successfully.</div> <br />
                    								<?php } elseif($_REQUEST['auth']=='f'){ ?>
                    									<div style="color:red; text-align:center; font-weight:500;">Unable To Approve Due To A Technical Issue. Please contact The Support Team.</div> <br />
                    								<?php } elseif($_REQUEST['auth']=='as'){ ?>
                    									<div style="color:green; text-align:center; font-weight:500;">The school has been approved successfully.</div> <br />
                    								<?php } elseif($_REQUEST['auth']=='af'){ ?>
                    									<div style="color:red; text-align:center; font-weight:500;">Unable To Approve Due To A Technical Issue. Please contact The Support Team.</div> <br />
                    								<?php } } ?>
                    						    </center>
                    							    
                    							<div class="panel-body">
                    							    <div class="well well-sm">
                    				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
                    										<div class="tooltip-inner" style="max-width: none;">
                    											VIEW ALL SCHOOL AVAILABLE
                    										</div>
                    										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                    									</div>
                    								</div>
                    								<table class="table datatable-button-html5-basic">
                    							        <thead>
                    										<tr>
                    											<th>School</th>
                    											<th>State</th>
                    											<th>District</th>
                    											<th>District Association</th>
                    											<th>Local Association</th>
                    											<th>Taluk</th>
                    											<th>Created Date</th>
                    											<th>Created By</th>
                    											<th>ACtion</th>
                    										</tr>
                    									</thead>
                    									<tbody>
                    									<?php foreach($fetchSchool as $records){ ?>
                    										<tr>
                    											<td><?php echo $records['school_name']; ?></td>
                    											<td><?php echo $records['state_name']; ?></td>
                    											<td><?php echo $records['district_name']; ?></td>
                    											<td><?php echo $records['district_association_name']; ?></td>
                    											<td><?php echo $records['local_association_name']; ?></td>
                    											<td><?php echo $records['taluk']; ?></td>
                    											<td><?php echo $records['created_date']; ?></td>
                    											<td><?php echo $records['user_name']; ?></td>
                    											<td>
                        											<?php if($role == 'district_association'){ ?>
                                            						    <a style="background:#004185;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;" href="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateApprovalSchoolByDistrictAssociation&school_master_id=<?php echo $records['school_master_id']; ?>">Approve</a>
                                            						    <a href="javascript:void(0);" onclick="openRejectModal(<?php echo $records['school_master_id']; ?>, '<?php echo addslashes($records['district_association_name']); ?>')" style="background:#d30f34;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;"><b>Reject</b></a>
                                        						    <?php } else if($role == 'super_admin'){ ?>
                                            						    <a style="background:#004185;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;" href="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateApprovalSchoolBystate&school_master_id=<?php echo $records['school_master_id']; ?>">Approve</a>
                                            						    <a href="javascript:void(0);" onclick="openRejectStateModal(<?php echo $records['school_master_id']; ?>)" style="background:#d30f34;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;"><b>Reject</b></a>
                                        						    <?php } ?>
                                        						
                                        						</td>
                    										</tr>
                    									<?php } ?>
                    									</tbody>
                    								</table>
                    							</div> 
                    						</div>
                                        </div>
                                    </div>
								</div>
							
								<div class="tab-pane" id="basic-justified-tab2">
									<div class="row">
                                        <div class="col-lg-12">
                                            <div class="panel panel-flat">    
                    							<div class="panel-body">
                    							    <div class="well well-sm">
                    				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
                    										<div class="tooltip-inner" style="max-width: none;">
                    											VIEW ALL APPROVED SCHOOLS
                    										</div>
                    										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                    									</div>
                    								</div>
                    								<table class="table datatable-button-html5-basic">
                    									<thead>
                    										<tr>
                    											<th>School</th>
                    											<th>State</th>
                    											<th>District</th>
                    											<th>District Association</th>
                    											<th>Local Association</th>
                    											<th>Taluk</th>
                    											<th>Created Date</th>
                    											<th>Created By</th>
                    											<th>Approved BY</th>
                    										</tr>
                    									</thead>
                    									<tbody>
                    									<?php foreach($fetchSchoolApproved as $records){ ?>
                    										<tr>
                    											<td><?php echo $records['school_name']; ?></td>
                    											<td><?php echo $records['state_name']; ?></td>
                    											<td><?php echo $records['district_name']; ?></td>
                    											<td><?php echo $records['district_association_name']; ?></td>
                    											<td><?php echo $records['local_association_name']; ?></td>
                    											<td><?php echo $records['taluk']; ?></td>
                    											<td><?php echo $records['created_date']; ?></td>
                    											<td><?php echo $records['user_name']; ?></td>
                    											<td><?php echo $records['user']; ?></td>	
                    										</tr>
                    									   <?php } ?>
                    									</tbody>
                    								</table>
                    							</div>
                    						</div>
                                        </div>
                                    </div>
								</div>
							
								<div class="tab-pane" id="basic-justified-tab3">
								    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="panel panel-flat">
                    							<div class="panel-body">
                    							    <div class="well well-sm">
                    				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
                    										<div class="tooltip-inner" style="max-width: none;">
                    											VIEW ALL REJECTED SCHOOLS
                    										</div>
                    										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                    									</div>
                    								</div>
                    								<table class="table datatable-button-html5-basic">
                    									<thead>
                    										<tr>
                    											<th>School</th>
                    											<th>State</th>
                    											<th>District</th>
                    											<th>District Association</th>
                    											<th>Local Association</th>
                    											<th>Taluk</th>
                    											<th>Created Date</th>
                    											<th>Created By</th>
                    											<th>Rejetced By</th>
                    											<th>Rejetced Reason</th>
                    										</tr>
                    									</thead>
                    									<tbody>
                    									<?php foreach($fetchSchoolRejected as $records){ ?>
                    										<tr>
                    											<td><?php echo $records['school_name']; ?></td>
                    											<td><?php echo $records['state_name']; ?></td>
                    											<td><?php echo $records['district_name']; ?></td>
                    											<td><?php echo $records['district_association_name']; ?></td>
                    											<td><?php echo $records['local_association_name']; ?></td>
                    											<td><?php echo $records['taluk']; ?></td>
                    											<td><?php echo $records['created_date']; ?></td>
                    											<td><?php echo $records['user_name']; ?></td>
                    											<td><?php echo $records['user']; ?></td>
                    											<?php if($role == 'district_association') {?>
                    											<td><?php echo $records['da_reject_reason']; ?></td>
                    											<?php } elseif($role == 'super_admin'){?>
                    											<td><?php echo $records['state_reject_reason']; ?></td>
                    											<?php } ?>
                    										</tr>
                									    <?php } ?>
                									    </tbody>
                    								</table>
                    							</div>
                    						</div>
                                        </div>
                                    </div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /dashboard content -->
			</div>
			<!-- /main content -->
		</div>
		<!-- /page content -->
	</div>
	<!-- /page container -->
	
	<div id="rejectModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reason for Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="post" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=rejectSchoolBYDistrictAssociation">
                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea type="text" class="form-control" id="remarks" name="da_reject_reason" rows="5" required></textarea>
                        </div>
                        <input type="hidden" id="school_master_id" name="school_master_id" value="">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
	<div id="rejectStateModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reason for Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="post" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=rejectSchoolBYState">
                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea type="text" class="form-control" id="remarks" name="state_reject_reason" rows="5" required></textarea>
                        </div>
                        <input type="hidden" id="state_school_master" name="school_master_id" value="">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
	
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>
<script>
    window.openRejectModal = function(leaveApplicationId) {
        $('#school_master_id').val(leaveApplicationId);
        $('#rejectModal').modal('show');
    };
    
    window.openRejectStateModal = function(schoolmasterID) {
        $('#state_school_master').val(schoolmasterID);
        $('#rejectStateModal').modal('show');
    };
</script>