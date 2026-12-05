<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$role = $_SESSION['role'];
	
    $fetchMemberDetailsObj = new User();
    $member_details_id = $_SESSION['member_details_id'];
    
    //local association
    if($role == 'local_association'){
        $fetchMemberBadgesForApproval = $fetchMemberDetailsObj->fetchMemberBadgesApprovalBYLocalAssociation($member_details_id);
        $fetchMemberBadgesApproved = $fetchMemberDetailsObj->fetchMemberBadgesApprovedBYLocalAssociation($member_details_id);
        $fetchMemberBadgesRejected = $fetchMemberDetailsObj->fetchMemberBadgesRejectedBYLocalAssociation($member_details_id);
    }
    
    //district association 
    if($role == 'district_association'){
        $fetchMemberBadgesForApproval = $fetchMemberDetailsObj->fetchMemberBadgesApprovalBYDistrictAssociation($member_details_id);
        $fetchMemberBadgesApproved = $fetchMemberDetailsObj->fetchMemberBadgesApprovedBYDistrictAssociation($member_details_id);
        $fetchMemberBadgesRejected = $fetchMemberDetailsObj->fetchMemberBadgesRejetedBYDistrictAssociation($member_details_id);
    }
    
    //state Approval
    if($role == 'super_admin'){
        $fetchMemberBadgesForApproval = $fetchMemberDetailsObj->fetchMemberBadgesApprovalBYSuperAdmin();
        $fetchMemberBadgesApproved = $fetchMemberDetailsObj->fetchMemberBadgesApprovedBYSuperAdmin();
        $fetchMemberBadgesRejected = $fetchMemberDetailsObj->fetchMemberBadgesRejectedBYSuperAdmin();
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
    							<li class="active"><a href="#basic-justified-tab1" data-toggle="tab" aria-expanded="true">Explore Member Badges Approval</a></li>
    							<li class=""><a href="#basic-justified-tab2" data-toggle="tab" aria-expanded="false"> View Approved Members Badges</a></li>
    							<li class=""><a href="#basic-justified-tab3" data-toggle="tab" aria-expanded="false"> View Rejected Members Badges</a></li>
    						</ul>
    
    						<div class="tab-content">
    							<div class="tab-pane active" id="basic-justified-tab1">
    							    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="panel panel-flat">
                    						    <center>
                    						        <?php if(isset($_REQUEST['auth'])){ 
                            				         if($_REQUEST['auth']=='rsb'){ ?>
                            							<div style="color:green; text-align:center; font-weight:500;">The Badge has been rejected successfully.</div> <br />
                            						<?php } elseif($_REQUEST['auth']=='rfb'){ ?>
                            							<div style="color:red; text-align:center; font-weight:500;">Unable To Approve Due To A Technical Issue. Please contact The Support Team.</div> <br />
                            						<?php } elseif($_REQUEST['auth']=='sbs'){ ?>
                            							<div style="color:green; text-align:center; font-weight:500;">The Badge has been approved successfully.</div> <br />
                            						<?php } elseif($_REQUEST['auth']=='sbf'){ ?>
                            							<div style="color:red; text-align:center; font-weight:500;">Unable To Approve Due To A Technical Issue. Please contact The Support Team.</div> <br />
                            						<?php } } ?>
                    						    </center>
                    							    
                    							<div class="panel-body">
                    							    <div class="well well-sm">
                    				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
                    										<div class="tooltip-inner" style="max-width: none;">
                    											VIEW UNAPPROVED MEMBERS BADGES
                    										</div>
                    										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                    									</div>
                    								</div>
                                                    
                                                    <table class="table datatable-button-html5-basic">
                                                        <thead>		    
                        									<tr>
                                    							<th>Member Name</th>
                                    							<th>Local Association Name</th>
                                    							<th>District Association Name</th>
                                    							<th>Badge Name</th>
                                    							<th>Action</th>
                                    						</tr>
                            							</thead>
                        							    <tbody>
                        							       <?php 
                                            				    foreach($fetchMemberBadgesForApproval as $records){?>
                                            					<tr>
                                            						<td><?php echo $records['member_name']; ?></td>
                                            						<td><?php echo $records['local_association_name']; ?></td>
                                            						<td><?php echo $records['district_association_name']; ?></td>
                                            						<td><?php echo $records['badge_name']; ?></td>
                                            						<?php if($role == 'super_admin'){?>
                                            						<td>
                                            						    <a style="background:#004185;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;" href="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateApprovalBadgeBySuperAdmin&member_badge_id=<?php echo $records['member_badge_id']; ?>">Approve</a>
                                            						     <a href="javascript:void(0);" onclick="openRejectModalSuperAdminBadges(<?php echo $records['member_badge_id']; ?>)" style="background:#d30f34;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;"><b>Reject</b></a>
                                            					    </td>
                                            					    <?php }else if($role == 'district_association'){?>
                                            					    <td>
                                                					    <a style="background:#004185;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;" href="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateApprovalBadgesByDistrictAssociation&district_association_name=<?php echo $records['district_association_name']; ?>&member_badge_id=<?php echo $records['member_badge_id']; ?>">Approve</a>
                                                					    <a href="javascript:void(0);" onclick="openRejectModalDABadges(<?php echo $records['member_badge_id']; ?>)" style="background:#d30f34;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;"><b>Reject</b></a>
                                                
                                                					</td>
                                            					    <?php }else if($role == 'local_association'){?>
                                            					    <td>
                                                					    <a style="background:#004185;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;" href="scouts_guides_actions_file/scouts_guides_user_action.php?f=updateApprovalBadgesByLocalAssociation&member_badge_id=<?php echo $records['member_badge_id']; ?>">Approve</a>
                                                						<a href="javascript:void(0);" 
                                                                           onclick="openRejectModalLABadge(<?php echo $records['member_badge_id']; ?>)" 
                                                                           style="background:#d30f34;color:#FFF;padding:7px;border-radius:5px;margin-right:8px;">
                                                                           <b>Reject</b>
                                                                        </a>
                                            						</td>
                                            					    <?php }?>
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
                    											VIEW APPROVED MEMBERS BADGES
                    										</div>
                    										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                    									</div>
                    								</div>
                                                    <table class="table datatable-button-html5-basic">
                                                        <thead>		    
                            								<tr>
                                    							<th>Member Name</th>
                                    							<th>Local Association Name</th>
                                    							<th>District Association Name</th>
                                    							<th>Badge Name</th>
                                    							<th>Created By</th>
                                    							<th>Approved By</th>
                                    						</tr>
                            							</thead>
                            							<tbody>
                        							       <?php 
                                            				    foreach($fetchMemberBadgesApproved as $records){?>
                                            					<tr>
                                            						<td><?php echo $records['member_name']; ?></td>
                                            						<td><?php echo $records['local_association_name']; ?></td>
                                            						<td><?php echo $records['district_association_name']; ?></td>
                                            						<td><?php echo $records['badge_name']; ?></td>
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
                    											VIEW REJECTED MEMBERS BADGES
                    										</div>
                    										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                    									</div>
                    								</div>
                                                   
                                                    <table class="table datatable-button-html5-basic">
                                                        <thead>		    
                            								<tr>
                                    							<th>Member Name</th>
                                    							<th>Local Association Name</th>
                                    							<th>District Association Name</th>
                                    							<th>Badge Name</th>
                                    							<th>Created BY</th>
                                    							<th>Rejected BY</th>
                                    							<th>Rejected Reason</th>
                                    						</tr>
                            							</thead>
                        							    <tbody>
                        							       <?php 
                                            				    foreach($fetchMemberBadgesRejected as $records){?>
                                            					<tr>
                                            						<td><?php echo $records['member_name']; ?></td>
                                            						<td><?php echo $records['local_association_name']; ?></td>
                                            						<td><?php echo $records['district_association_name']; ?></td>
                                            						<td><?php echo $records['badge_name']; ?></td>
                                            						<td><?php echo $records['user_name']; ?></td>
                                            						<td><?php echo $records['user']; ?></td>
                                            						<td>
                                                						<?php if($role == 'super_admin'){
                                                						echo $records['state_reject_reason']; 
                                                						} elseif($role == 'district_association'){
                                                						 echo $records['da_reject_reason']; 
                                                						} elseif($role == 'local_association'){
                                                						 echo $records['la_reject_reason']; 
                                                						}?>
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
	
    <div id="rejectModalSuperAdminBadges" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reason for Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="post" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=rejectBadgeBySuperAdmin">
                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea type="text" class="form-control" id="state_reject_reason" name="state_reject_reason" rows="5" required></textarea>
                        </div>
                        <input type="hidden" id="member_badge_id" name="member_badge_id" value="">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div id="rejectModalDABadges" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reason for Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="post" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=rejectBadgeBYDA">
                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea type="text" class="form-control" id="da_reject_reason" name="da_reject_reason" rows="5" required></textarea>
                        </div>
                        <input type="hidden" id="member_badge_district" name="member_badge_id" value="">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div id="rejectModalLABadge" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reason for Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="post" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=rejectBadgeBYLA">
                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea type="text" class="form-control" id="la_reject_reason" name="la_reject_reason" rows="5" required></textarea>
                        </div>
                        <input type="hidden" id="member_badge_local" name="member_badge_id" value="">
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
     window.openRejectModalSuperAdminBadges = function(leaveApplicationId) {
        $('#member_badge_id').val(leaveApplicationId);
        $('#rejectModalSuperAdminBadges').modal('show'); 
    };
     window.openRejectModalDABadges = function(leaveApplicationId) {
        $('#member_badge_district').val(leaveApplicationId);
        $('#rejectModalDABadges').modal('show'); 
    };
    window.openRejectModalLABadge = function(leaveApplicationId) {
        $('#member_badge_local').val(leaveApplicationId);
        $('#rejectModalLABadge').modal('show'); 
    };
</script>