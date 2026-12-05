<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$role = $_SESSION['role'];
	$member_details_id = $_SESSION['member_details_id']; 
	$fetchDistrictAssociationObj = new User();
    if($role ='district_association'){
        $fetchDistrictAssociationID = $fetchDistrictAssociationObj->fetchDistrictAssociationID($member_details_id);
    }
    if($role ='local_association'){
        $fetchLocalAssociationByID = $fetchDistrictAssociationObj->fetchLocalAssociationByID($member_details_id);
    }
    if($role ='school'){
     $fetchSchoolMasterBYID = $fetchDistrictAssociationObj->fetchSchoolMasterBYID($member_details_id);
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
	    .disabled-section {
            opacity: 0.5; /* Make it visually faded */
            pointer-events: none; /* Disable interactions */
        }
        
        .disabled-section select,
        .disabled-section input {
            background-color: #e9ecef; /* Greyed-out background */
            cursor: not-allowed; /* Show disabled cursor */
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
						<!-- Basic layout-->
						<div class="panel panel-flat">
							<center>
							<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
								<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Badge. Please contact technical support</div>
							<?php } elseif($_REQUEST['auth']=='s'){ ?>
								<div style="color:green; text-align:center; font-weight:500;">Badge added successfully.</div>
							<?php } } ?>
							</center>
							    
							<div class="panel-body">
							    <div class="well well-sm">
				                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
				                        <?php if ($role == 'district_association') { ?>
    										<div class="tooltip-inner" style="max-width: none;">
    											The Bharat Scouts and Guides, Karnataka  <?php echo ucwords(strtolower($fetchDistrictAssociationID[0]['district_association_name'])); ?>  Report
    										</div>
										<?php } ?>
				                        <?php if ($role == 'local_association') { ?>
    										<div class="tooltip-inner" style="max-width: none;">
    											The Bharat Scouts and Guides, Karnataka  <?php echo ucwords(strtolower($fetchLocalAssociationByID[0]['local_association_name'])); ?>  Report
    										</div>
										<?php } ?>
				                        <?php if ($role == 'school') { ?>
    										<div class="tooltip-inner" style="max-width: none;">
    											The Bharat Scouts and Guides, Karnataka  <?php echo ucwords(strtolower($fetchSchoolMasterBYID[0]['school_name'])); ?>  Report
    										</div>
										<?php } ?>
				                        <?php if ($role == 'super_admin') { ?>
    										<div class="tooltip-inner" style="max-width: none;">
    											The Bharat Scouts and Guides, Karnataka  Member  Report
    										</div>
										<?php } ?>
										<div class="tooltip-arrow" style="bottom: -4px;"></div>
									</div>
								</div><br>
								<?php if($role == 'super_admin'){ ?>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">District Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all District Wise Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>DISTRICT ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td>
                                                            <?php $fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociation(); ?>
                                                            <select name="district_association" id="district_association" class="select district_association" required>
                                                                <option value="">Select District Association</option>
                                                                <option value="all">All District Association</option>
                                                                <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                                <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                                <?php } ?>
                                                            </select>
    												    </td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Local Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all Local Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>LOCAL ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="local_association_master_id" id="local_association_master_id" class="select local_association_master_id" required>
                                                                <option value="">Select Local Association</option>
                                                                <option value="all">All Local Association</option>
                                                                <?php $fetchLocalAssociation = $fetchDistrictAssociationObj->fetchLocalAssociation();
                                                                foreach($fetchLocalAssociation as $fetchLocalAssociation){ ?>
                                                                <option value="<?php echo $fetchLocalAssociation['local_association_master_id']; ?>"><?php echo $fetchLocalAssociation['local_association_name']; ?></option>
                                                                <?php } ?>
                                                            </select>
    													</td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">School Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all School Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>SCHOOL</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="school_master_id" id="school_master_id" class="select school_master_id" required>
                                                                <option value="">Select School</option>
                                                                <option value="all">All School</option>
                                                                <?php $fetchSchool = $fetchDistrictAssociationObj->fetchSchool();
                                                                foreach($fetchSchool as $fetchSchool){ ?>
                                                                <option value="<?php echo $fetchSchool['school_master_id']; ?>"><?php echo strtoupper($fetchSchool['school_name']); ?></option>
                                                                <?php } ?>
                                                            </select>
    													</td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td> 
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Student Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>STUDENT ID</th>
    												</tr>
    												<tr>
    													<td>
                                                            <input type="text" class="form-control" name="state_member_id" placeholder="Enter Student ID" required>
    												    </td>
    												</tr>
    												
											    </tbody>
											</table><br>
											<p style="text-align:center;">Displays all the student information available in the system, which can be downloaded or printed.</p>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="clearfix"></div>
							<?php } elseif($role == 'district_association') {
						    $district_association_master_id = $_SESSION['member_details_id'];
							$fetchDistrictAssociationDetails = $fetchDistrictAssociationObj->fetchDistrictAssociationID($district_association_master_id); ?>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">District Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays District Wise Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>DISTRICT ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td>
                                                            <input type="text" class="form-control" name="district_association_name" value="<?php echo $fetchDistrictAssociationDetails[0]['district_association_name']; ?>" readonly>
                                                            <input type="hidden" class="form-control" name="district_association" value="<?php echo $fetchDistrictAssociationDetails[0]['district_association_master_id']; ?>">
    												    </td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Local Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all Local Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>LOCAL ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="local_association_master_id" id="local_association_master_id" class="select local_association_master_id" required>
                                                                <option value="">Select Local Association</option>
                                                                <option value="all">All Local Association</option>
                                                                <?php $fetchLocalAssociation = $fetchDistrictAssociationObj->fetchLocalAssociationBYDistrictAssociation($district_association_master_id);
                                                                foreach($fetchLocalAssociation as $fetchLocalAssociation){ ?>
                                                                <option value="<?php echo $fetchLocalAssociation['local_association_master_id']; ?>"><?php echo $fetchLocalAssociation['local_association_name']; ?></option>
                                                                <?php } ?>
                                                            </select>
    													</td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">School Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all School Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>SCHOOL</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="school_master_id" id="school_master_id" class="select school_master_id" required>
                                                                <option value="">Select School</option>
                                                                <option value="all">All School</option>
                                                                <?php $fetchSchool = $fetchDistrictAssociationObj->fetchSchoolByDistrict($district_association_master_id);
                                                                foreach($fetchSchool as $fetchSchool){ ?>
                                                                <option value="<?php echo $fetchSchool['school_master_id']; ?>"><?php echo strtoupper($fetchSchool['school_name']); ?></option>
                                                                <?php } ?>
                                                            </select>
    													</td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Student Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>STUDENT ID</th>
    												</tr>
    												<tr>
    													<td>
                                                            <input type="text" class="form-control" name="state_member_id" placeholder="Enter Student ID" required>
    												    </td>
    												</tr>
											    </tbody>
											</table><br>
											<p style="text-align:center;">Displays all the student information available in the system, which can be downloaded or printed.</p>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="clearfix"></div>
							<?php } elseif($role == 'local_association') {
							    $local_association_master_id = $_SESSION['member_details_id'];
								$fetchLocalAssociationDetails = $fetchDistrictAssociationObj->fetchLocalAssociationByID($local_association_master_id); ?>
								<div class="col-lg-3 disabled-section">
							        <form action="#" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">District Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all District Wise Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>DISTRICT ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td>
                                                            <?php $fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociation(); ?>
                                                            <select name="district_association" id="district_association" class="select district_association" required>
                                                                <option value="">Select District Association</option>
                                                                <option value="all">All District Association</option>
                                                                <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                                <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                                <?php } ?>
                                                            </select>
    												    </td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Local Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays Local Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>LOCAL ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td><input type="text" class="form-control" name="local_association_name" value="<?php echo $fetchLocalAssociationDetails[0]['local_association_name']; ?>" readonly></td>
    													<input type="hidden" name="local_association_master_id" value="<?php echo $fetchLocalAssociationDetails[0]['local_association_master_id']; ?>">
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">School Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all School Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>SCHOOL</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="school_master_id" id="school_master_id" class="select school_master_id" required>
                                                                <option value="">Select School</option>
                                                                <option value="all">All School</option>
                                                                <?php $fetchSchool = $fetchDistrictAssociationObj->fetchSchoolByLocal($local_association_master_id);
                                                                foreach($fetchSchool as $fetchSchool){ ?>
                                                                <option value="<?php echo $fetchSchool['school_master_id']; ?>"><?php echo strtoupper($fetchSchool['school_name']); ?></option>
                                                                <?php } ?>
                                                            </select>
    													</td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Student Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>STUDENT ID</th>
    												</tr>
    												<tr>
    													<td>
                                                            <input type="text" class="form-control" name="state_member_id" placeholder="Enter Student ID" required>
    												    </td>
    												</tr>
											    </tbody>
											</table><br>
											<p style="text-align:center;">Displays all the student information available in the system, which can be downloaded or printed.</p>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="clearfix"></div>
							<?php } elseif($role == 'school') {
						    $school_master_id = $_SESSION['member_details_id'];
							$fetchSchoolDetails = $fetchDistrictAssociationObj->fetchSchoolMasterBYID($school_master_id); ?>
								<div class="col-lg-3 disabled-section">
							        <form action="#" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">District Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all District Wise Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>DISTRICT ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td>
                                                            <?php $fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociation(); ?>
                                                            <select name="district_association" id="district_association" class="select district_association">
                                                                <option value="">Select District Association</option>
                                                                <option value="all">All District Association</option>
                                                                <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                                <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                                <?php } ?>
                                                            </select>
    												    </td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3 disabled-section">
							        <form action="#" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Local Association Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all Local Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>LOCAL ASSOCIATION</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="local_association_master_id" id="local_association_master_id" class="select local_association_master_id">
                                                                <option value="">Select Local Association</option>
                                                                <option value="all">All Local Association</option>
                                                                <?php $fetchLocalAssociation = $fetchDistrictAssociationObj->fetchLocalAssociation();
                                                                foreach($fetchLocalAssociation as $fetchLocalAssociation){ ?>
                                                                <option value="<?php echo $fetchLocalAssociation['local_association_master_id']; ?>"><?php echo $fetchLocalAssociation['local_association_name']; ?></option>
                                                                <?php } ?>
                                                            </select>
    													</td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">School Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays School Wise Members</p>
											<table class="table table-bordered">
												<tbody>
    												<tr>
    													<th>SCHOOL</th>
    												</tr>
    												<tr>
    													<td>
                                                            <input type="text" class="form-control" name="school_name" value="<?php echo $fetchSchoolDetails[0]['school_name']; ?>" readonly>
                                                            <input type="hidden" class="form-control" name="school_master_id" value="<?php echo $fetchSchoolDetails[0]['school_master_id']; ?>">
    													</td>
    												</tr>
    												<tr>
    													<th>MEMBER TYPE</th>
    												</tr>
    												<tr>
    													<td>
                                                            <select name="member_type" id="member_type" class="select member_type" required>
                                                                <option value="">Select Member Type</option>
                                                                <option value="all">All Member Type</option>
                                                                <option value="cub">CUB</option>
                                                                <option value="bulbul">BULBUL</option>
                                                                <option value="scout">SCOUT</option>
                                                                <option value="ranger">RANGER</option>
                                                                <option value="rover">ROVER</option>
                                                                <option value="guide">GUIDE</option>
                                                                <option value="bunnies">BUNNIES</option>  
                                                            </select>
    													</td>
    												</tr>
											    </tbody>
											</table>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="col-lg-3">
							        <form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=report" method="POST" enctype="multipart/form-data">
    									<!-- Traffic sources -->
    									<div class="panel panel-body border-top-primary text-center">
    										<h6 class="no-margin text-semibold">Student Wise Report</h6>
    										<p class="content-group-sm text-muted">Displays all Members</p>
											<table class="table table-bordered">
												<tbody>
												    <tr>
    													<th>STUDENT ID</th>
    												</tr>
    												<tr>
    													<td>
                                                            <input type="text" class="form-control" name="state_member_id" placeholder="Enter Student ID">
    												    </td>
    												</tr>
    												
											    </tbody>
											</table><br>
											<p style="text-align:center;">Displays all the student information available in the system, which can be downloaded or printed.</p>
											<input type="submit" class="btn btn-primary legitRipple" value="Check Report" style="width:100%;">
										</div>
    									<!-- /traffic sources -->
									</form>
								</div>
								<div class="clearfix"></div>
							<?php } ?>
								<p>&nbsp;</p>
								</div>
							</div>
						</form>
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