<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$member_details_id = $_SESSION['member_details_id'];
	$member_type = $_REQUEST['member_type'];
	$exam_name = $_REQUEST['exam_name'];
	
    $fetchSubjectObj = new User();
    $fetchSubject = $fetchSubjectObj->fetchSubjectOfMemberExamType($member_type, $exam_name);
    $achievement_master_id = $fetchSubject[0]['achievement_master_id'];
    $totalsubject = count($fetchSubject);
    $fetchExamResult = $fetchSubjectObj->fetchExamResult($member_details_id, $exam_name);
    $totalresult = count($fetchExamResult);
    
    // To count occurance of each group
	$prev_group_no = null;
    $rowspan_count = [];
    
    foreach ($fetchSubject as $fetch) {
        $group_no = $fetch['group_no'];
        if (!isset($rowspan_count[$group_no])) {
            $rowspan_count[$group_no] = 0;
        }
        $rowspan_count[$group_no]++;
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
    .modal {
        display: none; /* hidden by default */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5); /* semi-transparent background */
        z-index: 9999;
    }
    
    .modal-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #1b214efa; /* green for success */
        padding: 30px 40px;
        border-radius: 10px;
        text-align: center;
        color: white;
        font-family: Arial, sans-serif;
        font-size: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    
    #modal-ok {
        margin-top: 20px;
        padding: 3px 15px;
        background-color: #fff;
        color: #1b214efa;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }
    #modal-ok:hover {
        background-color: #f1f1f1;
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
    								<div style="color:red; text-align:center; font-weight:500;">Oops! There was an error updating the exam result date. Please contact technical support.
    								</div>
    							<?php } elseif($_REQUEST['auth']=='s'){ ?>
    								<div style="color:green; text-align:center; font-weight:500;">Exam result date updated successfully..
    								</div>
    							<?php } } ?>
    						</center>
							<div class="panel-body">
								<div class="well well-sm" style="padding: 4px;">
							    	<div class="tooltip-inner" style="max-width: none;">
										<?php echo $exam_name; ?>
									</div>
								</div><br>
								<table class="table table-bordered">
                                    <tr>
                                        <th style="width: 6%;">Sl No</th>
                                        <th>Subject</th>
                                        <th style="width: 10%;">Date of Passing</th>
                                        <th style="width: 6%;">Action</th>
                                    </tr>
                                
                                    <?php 
                                    $prev_group_no = null;
                                    foreach ($fetchSubject as $fetchSubject) { 
                                        $subject_id = $fetchSubject['subject_id'];
                                        $group_no = $fetchSubject['group_no'];
                                        $subject_title = $fetchSubject['subject_title'];
                                        $fetchResult = $fetchSubjectObj->fetchResultOfMember($member_details_id, $subject_id, $exam_name);
                                    ?>
                                    <tr>
                                        <form method="POST" class="update-form">
                                            <?php if ($group_no !== $prev_group_no) { ?>
                                                <td rowspan="<?php echo $rowspan_count[$group_no]; ?>">
                                                    <?php echo $group_no; ?>
                                                </td>
                                            <?php } ?>
                                
                                            <?php if(count($fetchResult) > 0){ ?>
                                            <td><textarea class="form-control" name="subject_name" readonly><?php echo $fetchResult[0]['subject_title'] . "\n" . $fetchResult[0]['subject_name']; ?></textarea></td>
                                            <td><input type="date" class="form-control date_of_passing" name="date_of_passing" value="<?php echo $fetchResult[0]['date_of_passing']; ?>" readonly></td>
                                            <td></td>
                                            <?php } else { ?>
                                            <td>
                                                <?php if (!empty($subject_title)) { ?>
                                                    <?php echo $subject_title; ?><br>
                                                <?php } ?>
                                
                                                <?php if ($fetchSubject['subject_type'] === 'editable') { ?>
                                                    <textarea class="form-control subject_name" 
                                                              name="subject_name" 
                                                              data-original="<?php echo trim($fetchSubject['subject_name']); ?>">
                                                        <?php echo trim($fetchSubject['subject_name']); ?>
                                                    </textarea>
                                                <?php } else { ?>
                                                    <input type="text" class="form-control subject_name" 
                                                           name="subject_name" 
                                                           value="<?php echo $fetchSubject['subject_name']; ?>" 
                                                           readonly>
                                                <?php } ?>

                                
                                                <input type="hidden" class="subject_id" name="subject_id" value="<?php echo $subject_id; ?>">
                                                <input type="hidden" class="subject_title" name="subject_title" value="<?php echo $subject_title; ?>">
                                                <input type="hidden" class="exam_name" name="exam_name" value="<?php echo $exam_name; ?>">
                                                <input type="hidden" class="group_no" name="group_no" value="<?php echo $group_no; ?>">
                                            </td>
                                            <td>
                                              <input type="date" 
                                                     class="form-control date_of_passing" 
                                                     name="date_of_passing" 
                                                     required 
                                                     max="<?php echo date('Y-m-d'); ?>">
                                            </td>

                                            <td><button type="button" class="btn-secondary update-btn">Update</button></td>
                                            <?php } ?>
                                        </form>
                                    </tr>
                                    <?php $prev_group_no = $group_no; } ?>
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
         <?php
            $fetchMemberExamApproval = $fetchSubjectObj->fetchMemberExamApproval($member_details_id, $exam_name);
        
            if (count($fetchMemberExamApproval) > 0) {
                if ($fetchMemberExamApproval[0]['la_approval'] == 'Not Approved' && $fetchMemberExamApproval[0]['la_reject_reason'] == '') {?>
                   <h5 class="panel-title" style="background-color: #3f5989; color: #fff; text-align: center; border-radius: 4px;">
                        Awaiting approval. You will be notified shortly
                    </h5>
                <?php }elseif($fetchMemberExamApproval[0]['la_approval'] == 'Approved' && $fetchMemberExamApproval[0]['da_approval'] == 'Not Approved' && $fetchMemberExamApproval[0]['la_reject_reason'] == ''&& $fetchMemberExamApproval[0]['da_reject_reason'] == ''){?>
                        <h5 class="panel-title" style="background-color: #44893f; color: #fff; text-align: center; border-radius: 4px;">
                        <?php 
                            $la_user_id = $fetchMemberExamApproval[0]['la_user_id'];
                            $fetchUserBYID = $fetchSubjectObj->fetchUserBYID($la_user_id);
                            $local_user_name = $fetchUserBYID[0]['user_name'];
                        ?>
                        Approved by the Local Association of <?php echo $local_user_name;?> and awaiting District Association approval
                <?php } elseif($fetchMemberExamApproval[0]['la_approval'] == 'Not Approved' && $fetchMemberExamApproval[0]['la_reject_reason'] != ''){?>
                        <h5 class="panel-title" style="background-color: #44893f; color: #fff; text-align: center; border-radius: 4px;">
                        <?php 
                            $la_user_id = $fetchMemberExamApproval[0]['la_user_id'];
                            $fetchUserBYID = $fetchSubjectObj->fetchUserBYID($la_user_id);
                            $local_user_name = $fetchUserBYID[0]['user_name'];
                        ?>
                        Rejected by the Local Association of <?php echo $local_user_name;?>'
                        </h5><center><p style="font-size: 17px;"><b>Reason</b> : <?php echo$fetchMemberExamApproval[0]['la_reject_reason'];?></p></center>
                <?php } elseif($fetchMemberExamApproval[0]['la_approval'] == 'Approved' && $fetchMemberExamApproval[0]['da_approval'] == 'Approved' && $fetchMemberExamApproval[0]['la_reject_reason'] == '' && $fetchMemberExamApproval[0]['da_reject_reason'] == '' && $fetchMemberExamApproval[0]['state_approval'] == 'Not Approved' && $fetchMemberExamApproval[0]['state_reject_reason'] == '' ){?>
                       <h5 class="panel-title" style="background-color: #44893f; color: #fff; text-align: center; border-radius: 4px;">
                        <?php 
                            $da_user_id = $fetchMemberExamApproval[0]['da_user_id'];
                            $fetchUserBYID = $fetchSubjectObj->fetchUserBYID($da_user_id);
                            $district_user_name = $fetchUserBYID[0]['user_name'];
                        ?>
                        Approved by the District Association of <?php echo $district_user_name;?> and awaiting State approval.
                <?php } elseif($fetchMemberExamApproval[0]['la_approval'] == 'Approved' && $fetchMemberExamApproval[0]['da_approval'] == 'Not Approved' && $fetchMemberExamApproval[0]['la_reject_reason'] == '' && $fetchMemberExamApproval[0]['da_reject_reason'] != '' && $fetchMemberExamApproval[0]['state_approval'] == 'Not Approved' && $fetchMemberExamApproval[0]['state_reject_reason'] == ''){?>
                     <h5 class="panel-title" style="background-color: #44893f; color: #fff; text-align: center; border-radius: 4px;">
                        <?php 
                            $da_user_id = $fetchMemberExamApproval[0]['da_user_id'];
                            $fetchUserBYID = $fetchSubjectObj->fetchUserBYID($da_user_id);
                            $district_user_name = $fetchUserBYID[0]['user_name'];
                        ?>
                        Rejected by the District Association of <?php echo $district_user_name;?>.
                        </h5><center><p style="font-size: 17px;"><b>Reason</b> : <?php echo$fetchMemberExamApproval[0]['da_reject_reason'];?></p></center>
                <?php } elseif($fetchMemberExamApproval[0]['da_approval'] == 'Approved' && $fetchMemberExamApproval[0]['state_approval'] == 'Approved' && $fetchMemberExamApproval[0]['state_reject_reason'] == '' && $fetchMemberExamApproval[0]['da_reject_reason'] == ''){?>
                    <h5 class="panel-title" style="background-color: #44893f; color: #fff; text-align: center; border-radius: 4px;">
                        <?php 
                            $state_user_id = $fetchMemberExamApproval[0]['state_user_id'];
                            $fetchUserBYID = $fetchSubjectObj->fetchUserBYID($state_user_id);
                            $state_user_name = $fetchUserBYID[0]['user_name'];
                        ?>
                        Approved by the State of <?php echo $state_user_name;?>
                <?php } elseif($fetchMemberExamApproval[0]['da_approval'] == 'Approved' && $fetchMemberExamApproval[0]['state_approval'] == 'Not Approved' && $fetchMemberExamApproval[0]['state_reject_reason'] != '' && $fetchMemberExamApproval[0]['da_reject_reason'] == ''){?>
                    <h5 class="panel-title" style="background-color: #44893f; color: #fff; text-align: center; border-radius: 4px;">
                        <?php 
                            $state_user_id = $fetchMemberExamApproval[0]['state_user_id'];
                            $fetchUserBYID = $fetchSubjectObj->fetchUserBYID($state_user_id);
                            $state_user_name = $fetchUserBYID[0]['user_name'];
                        ?>
                        Rejected by the State of <?php echo $state_user_name;?>.
                        </h5><center><p style="font-size: 17px;"><b>Reason</b> : <?php echo$fetchMemberExamApproval[0]['state_reject_reason'];?></p></center>
                <?php } }elseif($totalsubject == $totalresult) { ?>
              <a href="scouts_guides_actions_file/scouts_guides_user_action.php?f=addExamapproval&exam_name=<?php echo $_REQUEST['exam_name'];?>&member_details_id=<?php echo $_SESSION['member_details_id'];?>&member_type=<?php echo $_REQUEST['member_type'];?>&achievement_master_id=<?php echo $achievement_master_id;?>" class="tooltip-inner" style="float: right;margin: 10px;font-size: 12px;">
                COMPLETED <?php echo $exam_name; ?> EXAM
            </a>  
          <?php  } ?>
	</div>
	<div id="custom-modal" class="modal">
      <div class="modal-content">
        <p id="modal-message"></p>
        <button id="modal-ok">OK</button>
      </div>
    </div>

<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>
<script>
$(document).ready(function() {
   $(".update-btn").click(function() {
        let row = $(this).closest("tr"); // Get the clicked row
    
        // Extract values from the row
        let subject_name_el = row.find(".subject_name");
        let subject_name = subject_name_el.val().trim();
        let original_subject_name = subject_name_el.data("original"); // original from PHP
        let subject_id = row.find(".subject_id").val();
        let subject_title = row.find(".subject_title").val();
        let group_no = row.find(".group_no").val();
        let exam_name = row.find(".exam_name").val();
        let date_of_passing = row.find(".date_of_passing").val();
    
        // Validation
        if (!date_of_passing) {
            showModal("Please enter the Date!");
            return false;
        }
        
        if (subject_name_el.is("textarea") && subject_name === original_subject_name) {
            showModal('Please edit the Subject Name: "' + original_subject_name + '" before saving.', function() {
                subject_name_el.focus(); // move cursor to that textarea after modal closes
            });
            return false;
        }

        // Create an object with the data
        let formData = {
            subject_name: subject_name,
            subject_id: subject_id,
            subject_title: subject_title,
            group_no: group_no,
            exam_name: exam_name,
            date_of_passing: date_of_passing
        };
    
        // Send AJAX request
        $.ajax({
            url: "scouts_guides_actions_file/updateexamresult.php",
            type: "POST",
            data: formData,
            success: function(response) {
                console.log("Server Response:", response);
    
               if (response.trim() == "1") {
                    // Show modal and remove Update button only after OK is clicked
                    showModal("Data updated successfully!", function() {
                        // Hide the Update button for this row
                        row.find(".update-btn").hide();
            
                        // Make inputs readonly so they cannot be edited again
                        row.find(".subject_name, .date_of_passing").prop("readonly", true);
            
                        // Optional: remove textarea border
                        row.find(".subject_name").css({
                            "border": "none",
                            "background-color": "transparent",
                            "resize": "none"
                        });
                    });
                } else {
                    showModal("Update failed. Please try again.");
                }
            },

            error: function(xhr, status, error) {
                alert("Error updating data.");
                console.error("AJAX Error:", status, error, xhr.responseText);
            }
        });
    });

});
</script>
<script>
   function showModal(message, onOkCallback) {
        $("#modal-message").text(message);
        $("#custom-modal").fadeIn();
    
        $("#modal-ok").off("click").on("click", function() {
            $("#custom-modal").fadeOut();
            if (typeof onOkCallback === "function") {
                onOkCallback(); // run callback when OK is clicked
            }
        });
    }
</script>