<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$member_details_id = $_SESSION['member_details_id'];
    $fetchMemberDetailsObj = new User();
    $fetchMemberBYIDForMemberDashboard = $fetchMemberDetailsObj->fetchMemberBYIDForMemberDashboard($member_details_id);
    $member_type = $fetchMemberBYIDForMemberDashboard[0]['member_type'];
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
			<div class="content-wrapper">
			    <div class="panel-flat">
    				<div class="col-md-12">
    			        <div class="col-md-3">
    			            <div class="content-group">
    							<div class="panel-body bg-teal border-radius-top text-center">
    								<div class="content-group-sm">
    									<h5 class="text-semibold no-margin-bottom">
    										<?php echo $fetchMemberBYIDForMemberDashboard[0]['member_name'];?>
    									</h5>
    									<span class="display-block"><?php echo $fetchMemberBYIDForMemberDashboard[0]['mobile_number']; ?></span>
    								</div>
    
    								<a href="#" class="display-inline-block content-group-sm">
    								    <?php if($fetchMemberBYIDForMemberDashboard[0]['passport_photo'] != ''){ ?>
                					        <img src="../document/passport_photo/<?php echo $fetchMemberBYIDForMemberDashboard[0]['passport_photo']; ?>" style="width: 120px; height: 120px;">
                					    <?php } else { ?>
                					        <img src="assets/images/profile_print.png" class="img-circle img-responsive" style="width: 120px; height: 120px;">
                    					<?php } ?>
    									<img src="assets/images/placeholder.jpg" alt="" >
    								</a>
    
    								
    							</div>
    
    							<div class="panel panel-body no-border-top no-border-radius-top">
    								<div class="form-group mt-5" style="margin-bottom: 5px !important;">
    									<label class="text-semibold">Father Name : </label>
    									<span class="pull-right-sm"><?php echo $fetchMemberBYIDForMemberDashboard[0]['father_name']; ?></span>
    								</div>
    
    								<div class="form-group" style="margin-bottom: 5px !important;">
    									<label class="text-semibold">Mother Name : </label>
    									<span class="pull-right-sm"><?php echo $fetchMemberBYIDForMemberDashboard[0]['mother_name']; ?></span>
    								</div>
    
    								<div class="form-group" style="margin-bottom: 5px !important;">
    									<label class="text-semibold">Email ID :</label>
    									<span class="pull-right-sm"><a href="<?php echo $fetchMemberBYIDForMemberDashboard[0]['email_id']; ?>"><?php echo $fetchMemberBYIDForMemberDashboard[0]['email_id']; ?></a></span>
    								</div>
    
    								<div class="form-group no-margin-bottom" style="margin-bottom: 5px !important;">
    									<span class="pull-right-sm"><a href="#"><?php echo $fetchMemberBYIDForMemberDashboard[0]['address_communication']; ?></a></span>
    								</div>
    							<p>&nbsp;</p>
    							<a style="float:left; color:red;" href="print_member_details.php?member_details_id=<?php echo $_SESSION['member_details_id'];?>">Download Progress Card</a>
                                <a style="float:right; color:red;" href="edit_member.php?member_details_id=<?php echo $fetchMemberBYIDForMemberDashboard[0]['member_details_id']; ?>">Edit Profile Details</a>
                                </div>
    						</div>
    			        </div>
    			        
    				    <div class="col-md-3">
    				         <?php foreach($fetchSubjectOfMemberType as $fetchSubjectOfMemberType) {
    				            $exams_completed = 0;
    				            $exam_name = $fetchSubjectOfMemberType['exam_name'];
                                $fetchAllSubject = $fetchMemberDetailsObj->fetchSubjectOfMemberExamType($member_type, $exam_name);
                                $total_subject = count($fetchAllSubject);
                                foreach($fetchAllSubject as $subject){
                                    $subject_id = $subject['subject_id'];
                                    $fetchResult = $fetchMemberDetailsObj->fetchResultOfMember($member_details_id, $subject_id, $exam_name);
                                    if($fetchResult){
                                        $exams_completed++;
                                    }
                                }
    				            $profile_complete_percent = round(((float)$exams_completed * 100) / (float)$total_subject, 2); ?>
    					   
    						<div class="panel panel-body" style="margin-bottom: 10px;">
    							<div class="media no-margin-top content-group">
    								<div class="media-body">
    									<a href="edit_exam_status.php?exam_name=<?php echo $fetchSubjectOfMemberType['exam_name'];?>&member_type=<?php echo $member_type;?>">
    									    <h6 class="no-margin text-semibold"><?php echo $fetchSubjectOfMemberType['exam_name'];?></h6>
    									    </a>
    									<span class="text-muted" style="font-size:10px;">Until <?php echo date('d-m-Y'); ?></span>
    								</div>
    
    								<div class="media-right media-middle">
    									<a href="edit_exam_status.php?exam_name=<?php echo $fetchSubjectOfMemberType['exam_name'];?>&member_type=<?php echo $member_type;?>">
    									    <i class="icon-cog3 icon-2x text-indigo-400 opacity-75"></i>
    									    </a>
    								</div>
    							</div>
    
    							<div class="progress progress-micro mb-10">
                                    <div class="progress-bar bg-indigo-400" 
                                         style="width: <?php echo ($profile_complete_percent > 0) ? $profile_complete_percent . '%' : '0%'; ?>">
                                        <span class="sr-only"><?php echo $profile_complete_percent; ?>% Complete</span>
                                    </div>
                                </div>
    			                <span class="pull-right"><?php echo $profile_complete_percent; ?>%</span>
    			                Completed Progress
    						</div>
    						<div class="clearfix"></div>
    						<?php } ?>
    				    </div>
    				    
    				    <div class="col-md-6">
    				        <div class="col-md-6">
    					        <div class="panel">
        							<div class="panel-body text-center">
        								<div class="icon-object border-success text-success"><i class="icon-book"></i></div>
        								<h5 class="text-semibold">Badges</h5>
        								<p class="mb-15">are awarded for participating in various skills such as camping, first aid, community service, adventure, and leadership...</p>
        								<a href="view_member_badges.php?member_details_id=<?php echo $_SESSION['member_details_id']; ?>" class="btn bg-success-400 legitRipple">Browse Badges</a>
        							</div>
        						</div>
        					</div>
    					    <div class="col-md-6">
    					        <div class="panel">
        							<div class="panel-body text-center">
        								<div class="icon-object border-danger text-danger"><i class="icon-medal-star"></i></div>
        								<h5 class="text-semibold">Achievements</h5>
        								<p class="mb-15">prestigious awards such as the Rajya Puraskar, Rashtrapati Award, and the Golden Arrow Award for outstanding performance...</p>
        								<a href="view_member_achievements.php?member_details_id=<?php echo $_SESSION['member_details_id']; ?>" class="btn bg-danger-400 legitRipple">Browse Achievements</a>
        							</div>
        						</div>
        					</div>
    				       
                            <div class="clearfix"></div>
    					    <div class="tabbable">
									<ul class="nav nav-tabs nav-justified">
										<li class="active"><a href="#basic-justified-tab1" data-toggle="tab" aria-expanded="true"> New Events</a></li>
										<li class=""><a href="#basic-justified-tab2" data-toggle="tab" aria-expanded="false"> Enrolled Events</a></li>
										<li class=""><a href="#basic-justified-tab3" data-toggle="tab" aria-expanded="false"> Completed Event</a></li>
										
									</ul>

									<div class="tab-content">
										<div class="tab-pane active" id="basic-justified-tab1">
										    <table class="table table-bordered" style="border:none;">
                                                <?php
                                                    $fetchEventObj = new User();
                                                    $date = date('Y-m-d');
                                                    $fetchEventEnrollNow = $fetchEventObj->fetchEventEnrollNow($date);
                                                    if(count($fetchEventEnrollNow)>0){
                                                    foreach($fetchEventEnrollNow as $fetchEventEnrollNow){
                                                        $event_master_id  = $fetchEventEnrollNow['event_master_id'];
                                                        $fetchEventMemberAlreadyEnrolled = $fetchEventObj->fetchEventMemberAlreadyEnrolled($member_details_id,$event_master_id);
                                            
                                                        // Check if not already enrolled
                                                        if(empty($fetchEventMemberAlreadyEnrolled)){
                                                            $fetchEvent = $fetchEventObj->fetchEventMasterBYID($event_master_id);
                                            
                                                            $url = "add_event_attendence.php?event_master_id=" . $fetchEvent[0]['event_master_id'] . "&member_details_id=" . $member_details_id . "&user_id=" . $_SESSION['user_id'];
                                                            $button_name = 'Enroll Now';
                                                            $btn_color = '#28a745'; // green
                                                        ?>
                                                            <tr>
                                                                <td style="border:none;">
                                                                    <b><?php echo $fetchEvent[0]['event_name']; ?></b> 
                                                                    <?php 
                                                                        $description = $fetchEvent[0]['event_description'];
                                                                        if(strlen($description) > 50){
                                                                            $description = substr($description, 0, 50) . '...';
                                                                        }
                                                                        echo $description;
                                                                    ?>
                                            
                                                                    <a href="<?php echo $url; ?>" style="background:<?php echo $btn_color; ?>; padding:6px 12px; color:#FFF; border-radius:5px; text-decoration:none; font-weight:600; display:inline-block; margin-top:5px;">
                                                                        <?php echo $button_name; ?>
                                                                    </a>
                                                                </td>
                                                            </tr>  
                                                <?php }}}else{ ?>
                                                <center>
                                                    <div class="alert alert-info" role="alert">
                                                        No events available to enroll
                                                    </div>
                                                </center>
                                                <?php } ?>
                                            </table>
										</div>

										<div class="tab-pane" id="basic-justified-tab2">
											<table class="table table-bordered" style="border:none;">
                                                <?php
                                                    $fetchEventObj = new User();
                                                    $fetchEventAlreadyEnrolled = $fetchEventObj->fetchEventAlreadyEnrolled($member_details_id);
                                                    if(count($fetchEventAlreadyEnrolled) > 0 ){
                                                    foreach($fetchEventAlreadyEnrolled as $fetchEventAlreadyEnrolled){
                                                       $event_master_id =  $fetchEventAlreadyEnrolled['event_master_id'];
                                                         $fetchEvent = $fetchEventObj->fetchEventMasterBYID($event_master_id);
                                                        $url = "#";
                                                            $button_name = 'Already Enrolled';
                                                            $btn_color = '#007bff'; // blue
                                                        
                                                ?>
                                                    <tr>
                                                        <td style="border:none;">
                                                            <b><?php echo $fetchEvent[0]['event_name']; ?></b> 
                                                            <?php 
                                                                $description = $fetchEvent[0]['event_description'];
                                                                
                                                                // Limit to 100 characters and add "..." if longer
                                                                if(strlen($description) > 50){
                                                                    $description = substr($description, 0, 50) . '...';
                                                                }
                                                                
                                                                echo $description;
                                                                ?>

                                                            <a href="<?php echo $url; ?>" style="background:<?php echo $btn_color; ?>; padding:6px 12px; color:#FFF; border-radius:5px; text-decoration:none; font-weight:600; display:inline-block; margin-top:5px;">
                                                                <?php echo $button_name; ?>
                                                            </a>
                                                        </td>
                                                    </tr>  
                                                <?php } } else {?>
                                                    <center>
                                                        <div class="alert alert-info" role="alert">
                                                            There are no already enrolled events to display
                                                        </div>
                                                    </center>
                                                <?php } ?>
                                            </table>
										</div>

										<div class="tab-pane" id="basic-justified-tab3">
											<table class="table table-bordered" style="border:none;">
                                                <?php
                                                    $fetchEventObj = new User();
                                                    $date = date('Y-m-d');
                                                    $fetchEvent = $fetchEventObj->fetchEventFinished($date);
                                                if(count($fetchEvent) > 0){
                                                    foreach($fetchEvent as $fetchEvent){
                                                        $url = "#";
                                                        $button_name = 'Event Finished';
                                                        $btn_color = '#009688';
                                                ?>
                                                    <tr>
                                                        <td style="border:none;">
                                                            <b><?php echo $fetchEvent['event_name']; ?></b> 
                                                            <?php 
                                                                $description = $fetchEvent['event_description'];
                                                                
                                                                // Limit to 100 characters and add "..." if longer
                                                                if(strlen($description) > 50){
                                                                    $description = substr($description, 0, 50) . '...';
                                                                }
                                                                
                                                                echo $description;
                                                                ?>

                                                            <a href="<?php echo $url; ?>" style="background:<?php echo $btn_color; ?>; padding:6px 12px; color:#FFF; border-radius:5px; text-decoration:none; font-weight:600; display:inline-block; margin-top:5px;">
                                                                <?php echo $button_name; ?>
                                                            </a>
                                                        </td>
                                                    </tr>  
                                                <?php } }else{ ?>
                                                    <center>
                                                        <div class="alert alert-info" role="alert">
                                                            There are no completed events to display
                                                        </div>
                                                    </center>
                                                <?php }  ?>
                                            </table>
										</div>
									</div>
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
<script>
    document.querySelectorAll(".tab-link").forEach(button => {
        button.addEventListener("click", () => {
            const target = button.getAttribute("data-target");
    
            // Remove active class from all buttons
            document.querySelectorAll(".tab-link").forEach(btn => btn.classList.remove("active"));
    
            // Hide all tab panes
            document.querySelectorAll(".tab-pane").forEach(pane => pane.classList.remove("active"));
    
            // Activate clicked tab & pane
            button.classList.add("active");
            document.getElementById(target).classList.add("active");
        });
    });
</script>