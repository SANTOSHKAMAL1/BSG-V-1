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
							    <div class="well well-sm">
				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
										<div class="tooltip-inner" style="max-width: none;">
											VIEW ALL MESSAGE AVAILABLE
										</div>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div>
							    <table class="table datatable-button-html5-basic">
									<thead>
										<tr>
    										<th>Created Date</th>
											<th>Chat Unique Id</th>
											<th>Subject</th>
											<th>Message</th>
											<th>From User</th>
											<th>To User</th>
											<th>Read Status</th>
											<th>Action</th>
										</tr>
									</thead>
									<?php  $user_id = $_SESSION['user_id'];
								        $fetchInternalmessageObj = new User();
								        $fetchInternalmessageBYID = $fetchInternalmessageObj->fetchInternalMessage(); ?>
									    <?php foreach($fetchInternalmessageBYID as $records){
								            $from_user_id = $records['from_user_id'];
								            $to_user_id = $records['to_user_id'];
									        if($from_user_id == $user_id || $to_user_id == $user_id){
									            $from_user = $fetchInternalmessageObj->fetchUserBYID($from_user_id);
									            $from_member_id = $from_user[0]['member_details_id'];
									            $from_role = $from_user[0]['role'];
									            if($from_role == 'super_admin'){
									                $from_name = $from_user[0]['user_name'];
									            } else if($from_role == 'district_association'){
									                $fetchDistrictAssociation = $fetchInternalmessageObj->fetchDistrictAssociationID($from_member_id);
									                $from_name = $fetchDistrictAssociation[0]['district_association_name'];
									            } elseif($from_role == 'local_association'){
									                $fetchLocalAssociation = $fetchInternalmessageObj->fetchLocalAssociationByID($from_member_id);
									                $from_name = $fetchLocalAssociation[0]['local_association_name'];
								                } elseif($from_role == 'school'){
									                $fetchSchool = $fetchInternalmessageObj->fetchSchoolMasterBYID($from_member_id);
									                $from_name = $fetchSchool[0]['school_name'];
								                } elseif($from_role == 'member'){
									                $fetchMember = $fetchInternalmessageObj->fetchMemberDetailsBYID($from_member_id);
									                $from_name = $fetchMember[0]['member_name'];
								                }
								                
									            $to_user = $fetchInternalmessageObj->fetchUserBYID($to_user_id);
									            $to_member_id = $to_user[0]['member_details_id'];
									            $to_role = $to_user[0]['role'];
									            if($to_role == 'super_admin'){
									                $to_name = $from_user[0]['user_name'];
									            } else if($to_role == 'district_association'){
									                $fetchDistrictAssociation = $fetchInternalmessageObj->fetchDistrictAssociationID($to_member_id);
									                $to_name = $fetchDistrictAssociation[0]['district_association_name'];
									            } elseif($to_role == 'local_association'){
									                $fetchLocalAssociation = $fetchInternalmessageObj->fetchLocalAssociationByID($to_member_id);
									                $to_name = $fetchLocalAssociation[0]['local_association_name'];
								                } elseif($to_role == 'school'){
									                $fetchSchool = $fetchInternalmessageObj->fetchSchoolMasterBYID($to_member_id);
									                $to_name = $fetchSchool[0]['school_name'];
								                } elseif($to_role == 'member'){
									                $fetchMember = $fetchInternalmessageObj->fetchMemberDetailsBYID($to_member_id);
									                $to_name = $fetchMember[0]['member_name'];
								                }
									    ?>
										<tr>
											<td><?php echo $records['created_date']; ?></td>
											<td><?php echo $records['chat_unique_id']; ?></td>
											<td><?php echo $records['subject']; ?></td>
											<td><?php echo $records['message']; ?></td>
											<td><?php echo $from_name; ?></td>
											<td><?php echo $to_name; ?></td>
											<td><?php echo $records['read_status']; ?></td>
											<td style="width:12%;padding:10px !important;"><a href="scouts_guides_actions_file/scouts_guides_user_action.php?f=readMessage&internal_messages_id=<?php echo $records['internal_messages_id']; ?>" style="background:#004185;color:#FFF;padding: 7px;border-radius: 5px;margin-right: 8px;">Open Message</a></td>
										</tr>
										<?php } } ?>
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