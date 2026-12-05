<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
    $member_details_id = $_SESSION['member_details_id'];
    
    $fetchMemberDetailsObj = new User();
    $fetchMemberBYID = $fetchMemberDetailsObj->fetchMemberBYID($member_details_id);
    $fetchMemberAchievementActive = $fetchMemberDetailsObj->fetchMemberAchievementActive($member_details_id);
    $fetchMemberAchievement = $fetchMemberDetailsObj->fetchMemberAchievement($member_details_id);
    $member_type = $fetchMemberBYID[0]['member_type'];
    $member_name = $fetchMemberBYID[0]['member_name'];
   /* $fetchAchievementBYMemberType = $fetchMemberDetailsObj->fetchAchievementBYMemberType($member_type);*/
    $fetchAchievementBYMemberType = $fetchMemberDetailsObj->fetchAchievementsByMemberTypeRemaining($member_type,$member_details_id);
	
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

	<script type="text/javascript" src="assets/js/plugins/tables/datatables/datatables.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/jszip/jszip.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/tables/datatables/extensions/buttons.min.js"></script>

	<script type="text/javascript" src="assets/js/pages/datatables_extension_buttons_html5.js"></script>
    <style>
        .zoom-img {
        transition: transform 0.3s ease;
        cursor: pointer;
        }
        
        .zoomed {
        transform: scale(2); /* Zoom level */
        z-index: 999;
        position: relative;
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
						<div class="col-lg-3">
					        <div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-success-800 text-white text-center p-3" style="background:#004964de;background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												EARNED ACHIEVEMENT
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:30px;"><?php echo count($fetchMemberAchievementActive);?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    										</blockquote>
    										<br />
    									</div>
    								</div>
    							</div>
    						</div>	        
						</div>
						<div class="col-lg-3">
					        <div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<div class="card bg-success-800 text-white text-center p-3" style="background:#074236e3;background-image: url(assets/images/backgrounds/panel_bg.png); background-size: contain;">
    										<div>
    											<p class="btn btn-lg btn-icon mb-3 mt-1 border-white bg-white rounded-round border-2 legitRipple" style="color:#000;">
    												APPLIED ACHIEVEMENT
    											</p>
    										</div>
    										<blockquote class="blockquote mb-0">
    											<span style="font-size:30px;"><?php echo count($fetchMemberAchievement);?></span><div class="text-muted text-size-small" style="color:#FFF;">as on <?php echo date('d-m-Y'); ?></div>
    										</blockquote>
    										<br />
    									</div>
    								</div>
    							</div>
    						</div>	        
						</div>
					    <div class="col-lg-6">
                             <center>
                                <?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
                                <div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Achievement. Please contact technical support
                                </div>
                                <?php } elseif($_REQUEST['auth']=='s'){ ?>
                                <div style="color:green; text-align:center; font-weight:500;">Achievement added successfully.
                                </div>
                                <?php } } ?>
                            </center>
							
							<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addMemberAchievement" method="POST" enctype="multipart/form-data">
						
						    <div class="mb-15">
    							<div class="well well-sm">
    								<div class="popover top" style="position: relative; display: block; margin: 0; width: 100%; max-width: none; z-index: 101">
    									<table class="table table-bordered" id="district">
								<tr>
									<th style="text-align:center;">Stack up your achievements, one achievement at a time.</th>
								</tr>
								<tr>
									<td>
										<select class="select" name="achievement_master_id" id="achievement_master_id" required>
										    <option value="">Select Achievement Name</option>
										    <?php foreach($fetchAchievementBYMemberType as $fetchAchievementBYMemberType){ ?>
										    <option value="<?php echo $fetchAchievementBYMemberType['achievement_master_id']; ?>"><?php echo $fetchAchievementBYMemberType['achievement_name']; ?></option>
										    <?php } ?>
										</select>
									</td>
								</tr>
								<tr>
									<td>
                                        <input type="hidden" class="form-control" name="user_id" value="<?php echo  $_SESSION['user_id']; ; ?>" required>
                                        <input type="submit" class="btn btn-primary"  value="Submit" style="width:100%;">
									</td>
								</tr>
							</table>
    								</div>
    							</div>
    						</div>
						    
					    </form>		
					</div>
						
						<p>&nbsp;</p>
							<h5 class="panel-title" style="font-weight:600;">
                                <?php echo $member_name; ?> achievement approved and pending status.
                            </h5>
						    	<table class="table datatable-button-html5-basic">
                                    <thead>
                                        <tr>
                                            <th>Achievement</th>
                                            <th>Local Association</th>
                                            <th>District Association</th>
                                            <th>LA Approved</th>
                                            <th>DA Approved</th>
                                            <th>State Approved</th>
                                            <th>LA Rejected</th>
                                            <th>DA Rejected</th>
                                            <th>State Rejected</th>
                                        </tr>
                                    </thead>
                                    <?php
                                        $fetchAchievementObj = new User();
							            $fetchMemberAchievement = $fetchAchievementObj->fetchMemberAchievement($member_details_id);
                                        foreach($fetchMemberAchievement as $records){
                                    ?>
                                    <tr>
                                        <td>
                                            <img 
                                                class="zoom-trigger"
                                                src="assets/images/achievement/<?php echo $records['achievement_image_path']; ?>" 
                                                alt="<?php echo $records['achievement_name']; ?>" 
                                                data-src="assets/images/achievement/<?php echo $records['achievement_image_path']; ?>"
                                                style="width:30%; object-fit:cover; opacity:1; cursor:pointer;"
                                            >
                                            <p style="font-size: 10px;font-weight: 500; margin-top: 6px;">
                                                <?php echo $records['achievement_name']; ?>
                                            <p>
                                        </td>
                                        <td><?php echo $records['local_association_name'];?></td>
                                        <td><?php echo $records['district_association_name'];?></td>
                                        <td>
                                            <?php 
                                            if ($records['la_approval'] == 'Approved') {
                                                $la_user_id = $records['la_user_id'];
                                                $fetchUserBYID = $fetchAchievementObj->fetchUserBYID($la_user_id);
                                        
                                                if (!empty($fetchUserBYID)) {
                                                    echo $fetchUserBYID[0]['user_name'];
                                                } else {
                                                    echo "<span style='color:red;'>User not found</span>";
                                                }
                                            } else {
                                                echo "<span style='color:gray;'>Not Approved</span>";
                                            }
                                            ?>
                                       </td>
                                       <td>
                                            <?php 
                                            if ($records['da_approval'] == 'Approved') {
                                                $da_user_id = $records['da_user_id'];
                                                $fetchUserBYID = $fetchAchievementObj->fetchUserBYID($da_user_id);
                                        
                                                if (!empty($fetchUserBYID)) {
                                                    echo $fetchUserBYID[0]['user_name'];
                                                } else {
                                                    echo "<span style='color:red;'>User not found</span>";
                                                }
                                            } else {
                                                echo "<span style='color:gray;'>Not Approved</span>";
                                            }
                                            ?>
                                       </td>
                                       <td>
                                            <?php 
                                            if ($records['state_approval'] == 'Approved') {
                                                $state_user_id = $records['state_user_id'];
                                                $fetchUserBYID = $fetchAchievementObj->fetchUserBYID($state_user_id);
                                        
                                                if (!empty($fetchUserBYID)) {
                                                     if($fetchUserBYID[0]['user_name']=='admin'){
                                                         echo 'State';
                                                     }
                                                } else {
                                                    echo "<span style='color:red;'>User not found</span>";
                                                }
                                            } else {
                                                echo "<span style='color:gray;'>Not Approved</span>";
                                            }
                                            ?>
                                       </td>
                                       <td>
                                           <?php 
                                                if ($records['la_approval'] == 'Not Approved') {      
                                                    echo $records['la_reject_reason'];
                                                }
                                            ?>
                                       </td>
                                       <td>
                                           <?php 
                                                if ($records['da_approval'] == 'Not Approved') {      
                                                    echo $records['da_reject_reason'];
                                                }
                                            ?>
                                       </td>
                                       <td>
                                           <?php 
                                                if ($records['state_approval'] == 'Not Approved') {      
                                                    echo $records['state_reject_reason'];
                                                }
                                            ?>
                                       </td>
                                    </tr>
                                    <?php } ?>
                                </table>
					        </div>
                    <!-- Fullscreen zoom overlay -->
                            <div id="zoom-overlay" style="display: none;position: fixed;top: 50%;left: 50%;transform: translate(-50%, -50%);background: white;border: 1px solid #ccc;padding: 20px;z-index: 9999;border-radius: 10px;box-shadow: 0 0 30px rgba(0,0,0,0.4);text-align: center;">
                                    <button id="close-zoom" style="position: absolute;top: 6px;right: 6px;color: red;border: none;width: 20px;height: 20px;font-size: 18px;background:#fff;cursor: pointer;
                                    ">×</button>
                                <img id="zoomed-image" src="" style="max-width: 100vw;max-height: 100vh;object-fit: contain;border-radius: 10px;">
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
<script>
$(document).ready(function () {
    $('.zoom-trigger').click(function () {
        const imgSrc = $(this).data('src');
        $('#zoomed-image').attr('src', imgSrc);
        $('#zoom-overlay').fadeIn();
    });

    $('#close-zoom').click(function () {
        $('#zoom-overlay').fadeOut();
    });
});
</script>