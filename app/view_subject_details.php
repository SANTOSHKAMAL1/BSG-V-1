<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$member_type = $_REQUEST['member_type'];
	$exam_name = $_REQUEST['exam_name'];
    $fetchSubjectObj = new User();
    $fetchSubject = $fetchSubjectObj->fetchSubjectOfMemberExamType($member_type, $exam_name);
    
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
								<div class="well well-sm" style="padding: 4px;">
							    	<div class="tooltip-inner" style="max-width: none;">
										<?php echo $exam_name; ?>
									</div>
								</div><br>
								<table class="table table-bordered">
                                    <tr>
                                        <th>SL No</th>
                                        <th style="width: 40%;">Subject</th>
                                        <th>Date of Passing</th>
                                        <th>Signature of Examiner</th>
                                    </tr>
                                    <?php $prev_group_no = null;
                                    foreach ($fetchSubject as $fetchSubject) { 
                                        $group_no = $fetchSubject['group_no']; ?>
                                    <tr>
                                    <?php if ($group_no !== $prev_group_no) { ?>
                                        <td rowspan="<?php echo $rowspan_count[$group_no]; ?>">
                                            <?php echo $group_no; ?>
                                        </td>
                                    <?php } ?>
                                    <td>
                                        <?php if ($fetchSubject['subject_title'] != '') { ?>
                                            <?php echo $fetchSubject['subject_title']; ?><br>
                                        <?php } ?>
                                        <?php echo $fetchSubject['subject_name']; ?>
                                    </td>
                                    <td></td>
                                    <td></td>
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
		<!-- /page content -->
	</div>
	<!-- /page container -->
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>