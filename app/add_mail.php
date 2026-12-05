<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
    $member_details_id = $_SESSION['member_details_id'];
    $role = $_SESSION['role'];
    $user_id = $_SESSION['user_id'];
    
	$fetchLocalAssociationObj = new User();
    $fetchUserBYID = $fetchLocalAssociationObj->fetchUserBYID($user_id);
    
    if($role == 'super_admin'){
       $fetchUser = $fetchLocalAssociationObj->fetchUser(); 
    }
     
    if($role == 'district_association'){
        $fetchUser = $fetchLocalAssociationObj->fetchUser();//To fetch Super Admin
        $fetchLocalAssociationBYDistrictAssociation = $fetchLocalAssociationObj->fetchLocalAssociationBYDistrictAssociation($member_details_id);
        $fetchSchoolByDistrict = $fetchLocalAssociationObj->fetchSchoolByDistrict($member_details_id);
        $fetchMemberDetailsBYDistrictAssociationBYID = $fetchLocalAssociationObj->fetchMemberDetailsBYDistrictAssociationBYID($member_details_id);
    }
     
    if($role == 'local_association'){
        $fetchLocalAssociationByID = $fetchLocalAssociationObj->fetchLocalAssociationByID($member_details_id);
        $district_association_master_id = $fetchLocalAssociationByID[0]['district_association_master_id'];
        $fetchUserByDistrictAssociationID = $fetchLocalAssociationObj->fetchUserByDistrictAssociationID($district_association_master_id); 
        $fetchSchoolBYLocalAssociationBYID = $fetchLocalAssociationObj->fetchSchoolBYLocalAssociationBYID($member_details_id); 
        $fetchMemberDetailsByLocal = $fetchLocalAssociationObj->fetchMemberDetailsByLocal($member_details_id);     
    }
    
    if($role == 'school'){
        $fetchSchoolBYID = $fetchLocalAssociationObj->fetchSchoolMasterBYID($member_details_id);
        $local_association_id = $fetchSchoolBYID[0]['local_association_master_id'];
        $local_role = 'local_association';
        $fetchLocalAssociation = $fetchLocalAssociationObj->fetchLocalAssociationByRoleID($local_association_id, $local_role);
        $fetchMemberBYIDSchoolBYID = $fetchLocalAssociationObj->fetchMemberBYIDSchoolBYID($member_details_id);   
    }
    
    if($role == 'member'){
        $fetchMemberDetailsBYID = $fetchLocalAssociationObj->fetchMemberDetailsBYID($member_details_id);  
        $school_master_id = $fetchMemberDetailsBYID[0]['school_master_id'];
        $fetchUserBySchoolmasterID = $fetchLocalAssociationObj->fetchUserBySchoolmasterID($school_master_id);    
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
	<script type="text/javascript" src="assets/js/plugins/editors/summernote/summernote.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/styling/uniform.min.js"></script>
	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<script type="text/javascript" src="assets/js/pages/mail_list_write.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/ripple.min.js"></script>
	<!-- /theme JS files -->
	
	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/core/libraries/jquery_ui/interactions.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>
	<script type="text/javascript" src="assets/js/pages/form_select2.js"></script>
	<script type="text/javascript" src="assets/js/pages/form_inputs.js"></script>
	<!-- /theme JS files -->
	
	<style>
	    .note-insert, .note-view {
	        display:none !important;
	    }
	    .note-editing-area {
	        border: 1px solid #eee;
	    }
	    .note-editable{
	        height: 350px !important;
	    }
	    body, .subject {
            text-transform: none !important;
        }
	</style>
</head>
<body>

	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>

	<!-- Page container -->
	<div class="page-container">
		<!-- Page content -->
		<!--<center>-->
		<div class="page-content">
		    <!-- Main sidebar -->
		    <div class="col-md-3">
    			<div class="sidebar sidebar-main sidebar-default sidebar-separate">
    				<div class="sidebar-content" style="margin-bottom: 0px;">
						<!-- User details -->
						<div class="panel-body bg-blue-800 border-radius-top text-center" style="padding: 8px;">
						    <img src="assets/images/profile2.png" style="width: 100%;border-radius: 5px;">
							<div class="content-group-sm">
								<h6 class="text-semibold no-margin-bottom">
									<?php echo $fetchUserBYID[0]['user_name'];?>
								</h6>

								<span class="display-block">
								    <?php echo $fetchUserBYID[0]['mobile_no'];?>
								</span>
							</div>
						</div>
					<!-- /user details -->
				    </div>
    				<div class="sidebar-category">
    					<div class="category-title">
    					    <h6 class="text-semibold" style="font-size: 14px;">MEMBER INFORMATION</h6>
    					</div>
                        <div class="list-group no-border no-padding-top">
    						<a href="#" class="list-group-item">
    						    <b style="font-size:13px; font-weight:500; font-weight:500;">
    						        Member Name : <?php echo htmlspecialchars($fetchUserBYID[0]['user_name']); ?>
    					        </b>
    				        </a>
    					    <a href="#" class="list-group-item">
                                <b style="font-size:13px; font-weight:500;">
                                   Role : <?php echo htmlspecialchars($fetchUserBYID[0]['role']); ?>
                                </b>
                            </a>
    						<a href="#" class="list-group-item">
    						    <b style="font-size:13px; font-weight:500; font-weight:500;">
    						       Email ID : <?php echo htmlspecialchars($fetchUserBYID[0]['email_id']); ?>
    					        </b>
    				        </a>
    						<a href="#" class="list-group-item">
    						    <b style="font-size:13px; font-weight:500; font-weight:500;">
    						        Mobile Number : <?php echo $fetchUserBYID[0]['mobile_no']; ?>
    					        </b>
    				        </a>
    					</div>
    				</div>
			    </div>
			</div>
			<!-- /main sidebar -->
			<div class="col-md-9" style="padding-left:20px;padding-right:20px;">
			    <center>
		        	<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
						<p style="color:red; text-align:center; font-weight:600;">Couldn't send message. Please try again.</p> <br />
					<?php } elseif($_REQUEST['auth']=='s'){ ?>
						<p style="color:green; text-align:center; font-weight:600;">Message sent successfully.</p> <br />
					<?php } } ?>
			    </center>
    			   
            	<form id="mailForm" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addInternalMessage" method="POST" enctype="multipart/form-data">
        			<div class="text-left" style="padding:10px;">
						<input type="submit" id="submitBtn" class="btn btn-primary"  value="Send mail">
					</div>

					<!-- Mail details -->
					<div class="table-responsive mail-details-write">
						<table class="table">
							<tbody>
								<tr>
									<td>To:</td>
									<td class="no-padding">
									    <?php if ($role == 'super_admin') { ?>
                                        <select class="select" name="to_user_id" id="user_id" required>
                                            <option value="">Select</option>
                                            <?php 
                                            // Separate the records into categories
                                            $local_association = []; $district_association = []; $school = []; $member = [];
                                    
                                            // Categorize users based on their role
                                            foreach ($fetchUser as $record) {
                                                if ($record['role'] == 'local_association') {
                                                    $local_association[] = $record;
                                                } elseif ($record['role'] == 'district_association') {
                                                    $district_association[] = $record;
                                                } elseif ($record['role'] == 'school') {
                                                    $school[] = $record;
                                                } elseif ($record['role'] == 'member') {
                                                    $member[] = $record;
                                                }
                                            }
                                    
                                            // Display Local Association first
                                            foreach ($district_association as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>">
                                                    <?php echo $record['user_name']; ?>
                                                </option>
                                            <?php } ?>
                                    
                                            <!-- Display District Association next -->
                                            <?php foreach ($local_association as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>"><?php echo $record['user_name']; ?></option>
                                            <?php } ?>
                                    
                                            <!-- Display School next -->
                                            <?php foreach ($school as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>"><?php echo $record['user_name']; ?></option>
                                            <?php } ?>
                                    
                                            <!-- Display Member last -->
                                            <?php foreach ($member as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>"><?php echo $record['user_name']; ?></option>
                                            <?php } ?>
                                        </select>
                                        <?php } ?>

                                        <?php if($role == 'district_association') { ?>
                                        <select class="select" name="to_user_id" id="user_id" required>
                                            <option value="">Select</option>
                                            <option value="<?php echo $fetchUser[0]['user_id']; ?>"><?php echo $fetchUser[0]['user_name']; ?></option>
                                            <?php foreach($fetchLocalAssociationBYDistrictAssociation as $fetchLocalAssociationBYDistrictAssociation){
                                                $local_association_master_id = $fetchLocalAssociationBYDistrictAssociation['local_association_master_id'];
                                                $fetchUserBYLocalAssociationBYID = $fetchLocalAssociationObj->fetchUserBYLocalAssociationBYID($local_association_master_id);
                                                foreach ($fetchUserBYLocalAssociationBYID as $record) { ?>
                                                    <option value="<?php echo $record['user_id']; ?>"><?php echo $record['local_association_name']; ?></option>
                                                <?php } }
                                                
                                                foreach($fetchSchoolByDistrict as $fetchSchoolByDistrict){
                                                $school_master_id = $fetchSchoolByDistrict['school_master_id'];
                                                $fetchUserBySchoolmasterID = $fetchLocalAssociationObj->fetchUserBySchoolmasterID($school_master_id);
                                                foreach ($fetchUserBySchoolmasterID as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>"><?php echo $record['school_name']; ?></option>
                                                <?php } } ?>
                                                
                                                <?php foreach($fetchMemberDetailsBYDistrictAssociationBYID as $fetchMemberDetailsBYDistrictAssociationBYID){
                                                $member_details_id = $fetchMemberDetailsBYDistrictAssociationBYID['member_details_id'];
                                                $fetchuserBYMemberdetailsID = $fetchLocalAssociationObj->fetchuserBYMemberdetailsID($member_details_id);
                                                foreach ($fetchuserBYMemberdetailsID as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>"><?php echo $record['member_name']; ?></option>
                                                <?php } } ?>
                                        </select> 
                                        <?php } ?>
                                        
                                        <?php if($role == 'local_association') { ?>
                                        <select class="select" name="to_user_id" id="user_id" required>
                                            <option value="">Select</option>
                                            <?php foreach ($fetchUserByDistrictAssociationID as $record) { ?>
                                            <option value="<?php echo $record['user_id']; ?>"><?php echo $record['district_association_name']; ?></option>
                                            <?php } ?>
                                                
                                            <?php foreach($fetchSchoolBYLocalAssociationBYID as $fetchSchoolBYLocalAssociationBYID){
                                                $school_master_id = $fetchSchoolBYLocalAssociationBYID['school_master_id'];
                                                $fetchUserSchoolDetailsBYLAByID = $fetchLocalAssociationObj->fetchUserSchoolDetailsBYLAByID($school_master_id); 
                                                foreach ($fetchUserSchoolDetailsBYLAByID as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>"><?php echo $record['school_name']; ?></option>
                                            <?php } } ?>
                                                
                                            <?php foreach($fetchMemberDetailsByLocal as $fetchMemberDetailsByLocal){
                                                $member_details_id =  $fetchMemberDetailsByLocal['member_details_id'];
                                                $fetchuserBYMemberdetailsID = $fetchLocalAssociationObj->fetchuserBYMemberdetailsID($member_details_id);
                                                foreach ($fetchuserBYMemberdetailsID as $record) { ?>
                                                <option value="<?php echo $record['user_id']; ?>"><?php echo $record['member_name']; ?></option>
                                                <?php } } ?>
                                        </select> 
                                        <?php } ?>
                                        
									    <?php if($role == 'school'){ ?>
									    <select class="select" name="to_user_id" id="user_id" required>
                                            <option value="">Select</option>
                                            <option value="<?php echo $fetchLocalAssociation[0]['user_id']; ?>"><?php echo $fetchLocalAssociation[0]['local_association_name']; ?></option>
                                            <?php foreach($fetchMemberBYIDSchoolBYID as $fetchMemberBYIDSchoolBYID){
                                                $member_details_id =  $fetchMemberBYIDSchoolBYID['member_details_id'];
                                                $fetchuserBYMemberdetailsID = $fetchLocalAssociationObj->fetchuserBYMemberdetailsID($member_details_id);
                                                foreach ($fetchuserBYMemberdetailsID as $record) { ?>
                                                    <option value="<?php echo $record['user_id']; ?>"><?php echo $record['member_name']; ?></option>
                                                <?php } } ?>
                                        </select> 
                                        <?php } ?>
                                        
                                        <?php if($role == 'member') { ?>
                                        <select class="select" name="to_user_id" id="user_id" required>
                                            <option value="">Select</option>
                                            <?php foreach ($fetchUserBySchoolmasterID as $record) { ?>
                                            <option value="<?php echo $record['user_id']; ?>"><?php echo $record['school_name']; ?></option>
                                            <?php } ?>
                                        </select> 
                                        <?php } ?>
									</td>
								</tr>
								<tr>
									<td>Subject:</td>
									<td class="no-padding"><input type="text" class="form-control subject" name="subject" style="padding-left: 0px;" placeholder="subject"></td>
								</tr>
								<tr>
									<td colspan="2">
										<input type="file" id="fileInput" name="attachment_file[]" class="file-styled" multiple />
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<!-- /mail details -->

                    <input type="hidden" id="message" name="message">
					<!-- Mail container -->
					<div class="mail-container-write">
						<div class="summernote" style="border: 1px solid #eee;">
						</div>
					</div>
                </form>
            </div>
		</div>
		<!-- /page content -->
	</div>
	<!-- /page container -->
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>

<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200
        });
    
        $('#mailForm').on('submit', function() {
            var message = $('.summernote').summernote('code');
            if (message === '' || message === '<p><br></p>') {
                alert('Message cannot be empty!');
                event.preventDefault();
                return false;
            }
            $('#message').val(message);
            $('#submitBtn').prop('disabled', true);
            return true;
        });
    });
</script>