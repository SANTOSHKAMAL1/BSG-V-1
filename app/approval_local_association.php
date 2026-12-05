<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$role = $_SESSION['role'];
	
    $fetchApproveDetailsObj = new User();
    $member_details_id = $_SESSION['member_details_id'];
    
    //state Approval
    if($role == 'super_admin'){
        $fetchMemberDetailsForApproval = $fetchApproveDetailsObj->fetchLocalAssociationForStateApproval();
        $fetchLocalAssociationApprovedByState = $fetchApproveDetailsObj->fetchLocalAssociationApprovedByState();
        $fetchLocalAssociationRejectedByState = $fetchApproveDetailsObj->fetchLocalAssociationRejectedByState();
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
    								<li class="active"><a href="#basic-justified-tab1" data-toggle="tab" aria-expanded="true"> Explore Local Associations</a></li>
    								<li class=""><a href="#basic-justified-tab2" data-toggle="tab" aria-expanded="false"> View Approved Local Associations</a></li>
    								<li class=""><a href="#basic-justified-tab3" data-toggle="tab" aria-expanded="false"> View Rejected Local Associations</a></li>
    								
    							</ul>
    
    							<div class="tab-content">
    								<div class="tab-pane active" id="basic-justified-tab1">
    								   <div class="row">
                                            <div class="col-lg-12">
                                                <div class="panel panel-flat">
                            						    <center>
                            						         <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
                            									<div style="color:red; text-align:center; font-weight:500;">Unable To Approve Due To A Technical Issue. Please contact The Support Team.</div> <br />
                            								<?php } elseif($_REQUEST['auth']=='s'){ ?>
                            									<div style="color:green; text-align:center; font-weight:500;">The Local Association has been Approved successfully.</div> <br />
                            								<?php } elseif($_REQUEST['auth']=='rs'){ ?>
                            									<div style="color:green; text-align:center; font-weight:500;">The Local Association has been rejected successfully.</div> <br />
                            								<?php } elseif($_REQUEST['auth']=='rf'){ ?>
                            									<div style="color:red; text-align:center; font-weight:500;">Unable To rejected Due To A Technical Issue. Please contact The Support Team.</div> <br />
                            								<?php } } ?>
                            						    </center>
                            							    
                            							<div class="panel-body">
                            							    <div class="well well-sm">
                            				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
                            										<div class="tooltip-inner" style="max-width: none;">
                            											VIEW UNAPPROVED LOCAL ASSOCIATION
                            										</div>
                            										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                            									</div>
                            								</div>
                                                            
                                                            <table class="table datatable-button-html5-basic">
                                                            <thead>		    
                                								<tr>
                                									<th>Local Association Name</th>
                                									<th>Local Association Code</th>
                                									<th>Local Association Charter Number</th>
                                									<th>District Name</th>
                                									<th>District Association Name</th>
                                									<th>Mobile Number</th>
                                									<th style="width=16%;">Action</th>
                                								</tr>
                                							</thead>
                                							<tbody>
                                							    <?php 
                                                                 if(count($fetchMemberDetailsForApproval) != 0)
                                                                     foreach($fetchMemberDetailsForApproval as $records) { {  ?>
                                										<tr>
                                											<td><?php echo $records['local_association_name']; ?></td>
                                											<td><?php echo $records['local_association_code']; ?></td>
                                											<td><?php echo $records['local_association_charter_number']; ?></td>
                                											<td><?php echo $records['district_name']; ?></td>
                                											<td><?php echo $records['district_association_name']; ?></td>
                                											<td><?php echo $records['local_association_mobile_number']; ?></td>
                                											<td>
                                										        <a href="scouts_guides_actions_file/scouts_guides_user_action.php?f=UpdateapprovalLocalBYState&local_association_master_id=<?php echo $records['local_association_master_id']; ?>" ><b style="background: #004185;color: #FFF;padding: 7px;border-radius: 5px;margin-right: 8px;">Approve</b></a>
                                										        <a href="javascript:void(0);" onclick="openStateRejectModal(<?php echo $records['local_association_master_id']; ?>)" style="background: #d30f34;color: #FFF;padding: 7px;border-radius: 5px;margin-right: 8px;"><b>Reject</b></a>
                                										    </td>
                                										</tr>
                                							   <?php } }  ?>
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
                        											VIEW APPROVED LOCAL ASSOCIATION
                        										</div>
                        										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                        									</div>
                        								</div>
                                                        <table class="table datatable-button-html5-basic">
                                                        <thead>		    
                            								<tr>
                            									<th>Local Association Name</th>
                            									<th>Local Association Code</th>
                            									<th>Local Association Charter Number</th>
                            									<th>District Name</th>
                            									<th>District Association Name</th>
                            									<th>Mobile Number</th>
                            									<th>Created By</th>
                            									<th>Approved By</th>
                            								</tr>
                            							</thead>
                            							<tbody>
                            							    
                                                             <?php if(count($fetchLocalAssociationApprovedByState) != 0)
                                                                 foreach($fetchLocalAssociationApprovedByState as $records) { { ?>
                            										<tr>
                            											<td><?php echo $records['local_association_name']; ?></td>
                            											<td><?php echo $records['local_association_code']; ?></td>
                            											<td><?php echo $records['local_association_charter_number']; ?></td>
                            											<td><?php echo $records['district_name']; ?></td>
                            											<td><?php echo $records['district_association_name']; ?></td>
                            											<td><?php echo $records['local_association_mobile_number']; ?></td>
                            											<td><?php echo $records['created_by']; ?></td>
                            											<td><?php echo $records['state_user']; ?></td>
                            										</tr>
                            							   <?php } }  ?>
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
                        											VIEW REJECTED LOCAL ASSOCIATION
                        										</div>
                        										<div class="tooltip-arrow" style="bottom: -4px;"></div>
                        									</div>
                        								</div>
                                                       
                                                        <table class="table datatable-button-html5-basic">
                                                        <thead>		    
                            								<tr>
                            									<th>Local Association Name</th>
                            									<th>Local Association Code</th>
                            									<th>Local Association Charter Number</th>
                            									<th>District Name</th>
                            									<th>District Association Name</th>
                            									<th>Mobile Number</th>
                            									<th>Created By</th>
                            									<th>Rejected By</th>
                            									<th>Rejected Reason</th>
                            								</tr>
                            							</thead>
                            							<tbody>
                                                            <?php if(count($fetchLocalAssociationRejectedByState) != 0){?>
                                                                <?php foreach($fetchLocalAssociationRejectedByState as $records){ ?>
                            										<tr>
                            											<td><?php echo $records['local_association_name']; ?></td>
                            											<td><?php echo $records['local_association_code']; ?></td>
                            											<td><?php echo $records['local_association_charter_number']; ?></td>
                            											<td><?php echo $records['district_name']; ?></td>
                            											<td><?php echo $records['district_association_name']; ?></td>
                            											<td><?php echo $records['local_association_mobile_number']; ?></td>
                            											<td><?php echo $records['created_by']; ?></td>
                            											<td><?php echo $records['state_user']; ?></td>
                            											<td><?php echo $records['state_reject_reason']; ?></td>
                            										</tr>
                            							   <?php } }  ?>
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
    				<!-- /dashboard content -->
    			</div>
    			<!-- /main content -->
    		</div>
		<!-- /page content -->
	</div>
	<!-- /page container -->
	<div id="StateRejectModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reason for Local Association Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="post" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=rejectLocalBYState">
                        <div class="form-group">
                            <label for="reject_reason">Reject Reason</label>
                            <textarea type="text" class="form-control" id="state_reject_reason" name="state_reject_reason" rows="5" required></textarea>
                        </div>
                        <input type="hidden" id="local_association_master_id" name="local_association_master_id" value="">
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
window.openStateRejectModal = function(local_association_master_id) {
    $('#local_association_master_id').val(local_association_master_id);
    $('#StateRejectModal').modal('show'); 
}

    document.querySelectorAll("th").forEach(el => {
    el.innerText = el.innerText
        .toLowerCase()
        .replace(/\b\w/g, c => c.toUpperCase());
    });


</script>