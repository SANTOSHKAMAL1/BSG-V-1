<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$fetchAchievementObj = new User();
    $fetchAchievement = $fetchAchievementObj->fetchAchievement();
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
</head>

<body>
    
    <?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
	<!-- Main navbar -->
	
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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Subject. Please contact technical support</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Subject added successfully</div>
								<?php } } ?>
							</center>
							    
							<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addSubject" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								     <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD SUBJECT
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
									<table class="table table-bordered">
										<tr>  
											<th>Exam Name</th>
										</tr>
										<tr> 
											<td>
											    <select class="select" name="achievement_master_id" id="achievement_master_id" required>
                                                    <option value="">Select Exam Name</option>
                                                    <?php foreach($fetchAchievement as $fetchAchievement){ ?>
                                                        <option 
                                                            value="<?php echo $fetchAchievement['achievement_master_id']; ?>" 
                                                            data-sector="<?php echo $fetchAchievement['achievement_sector']; ?>"  
                                                            data-name="<?php echo $fetchAchievement['achievement_name']; ?>">
                                                            <?php echo $fetchAchievement['achievement_name'] . "  -   " . strtoupper($fetchAchievement['achievement_sector']); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                
                                                <!-- Hidden field for sector -->
                                                <input type="hidden" name="member_type" id="achievement_sector">
                                                <input type="hidden" name="exam_name" id="achievement_name">
											</td>
										</tr>
									</table>
									<table class="table table-bordered" id="subject">
									    <tr>
									        <th>Group No</th>
									        <th>Subject Title</th>
									        <th>Subject Name</th>
									        <th>Type</th>
									        <th>Action</th>
									    </tr>
									    <tr>
									        <td><input type="number" class="form-control" name="group_no[]"></td>
									        <td><input type="text" class="form-control" name="subject_title[]"></td>
									        <td><input type="text" class="form-control" name="subject_name[]" required></td>
									        <td>
									            <select class="select subject_type" name="subject_type[]" required>
									                <option value="non-editable">Non-Editable</option>
									                <option value="editable">Editable</option>
									            </select>
									        </td>
											<td><button class="btn btn-primary addrow">+</button></td>
									    </tr>
									</table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
										<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
										<input type="submit" class="btn btn-primary"  value="Submit">
									</div>
								</div>
        					</form>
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
    $(document).ready(function(){
    	$(document).on('click','.addrow',function(event){
    		event.preventDefault();
            $('.subject_type').select2("destroy");
    		$(this).closest('tr').find('.parent');
    		var cloned_row = $(this).closest('tr').clone();
    		cloned_row.find('input').val("");
    		cloned_row.find('Select').val("non-editable");
    		cloned_row.find('.addrow').addClass('remove');
    		cloned_row.find('.addrow').text('-');
    		cloned_row.find('.addrow').removeClass('addrow');
    		$('#subject tbody').append(cloned_row);	
    		
            $(".subject_type").select2({
                allowClear: true,
            });
    	});
    	
    	$(document).on('click','.remove',function(){
    		$(this).closest('tr').remove();
    	});
    	
    $("#achievement_master_id").change(function() {
        let sector = $(this).find(":selected").data("sector"); 
        let name   = $(this).find(":selected").data("name");
    
        $("#achievement_sector").val(sector); // store sector in hidden input
        $("#achievement_name").val(name);     // store exam name in text field
    });


    });
</script>