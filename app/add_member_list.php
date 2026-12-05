<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
	$fetchCategoryObj = new User();
	$fetchCategory = $fetchCategoryObj->fetchCategory(); 
	$fetchDistrict = $fetchCategoryObj->fetchDistrict(); 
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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Committees. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Committees added successfully.
									</div>
								<?php } } ?></center>
							    
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addCommittees" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD COMMITTEES
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
								    <table class="table table-bordered" id="district">
										<tr>
											<th>Category</th>
										</tr>
										<tr>
											<td>
												<select class="select" name="category_master_id" id="category_master_id" required>
												    <option value="">Select Category</option>
    												<?php foreach($fetchCategory as $records){
    												    if($records['group_type'] == 'Member'){
    												?>
    												    <option value="<?php echo $records['category_master_id']?>"><?php echo $records['category_name']?></option>
    												<?php }} ?>
												</select>
											</td>
										</tr>
									</table>
									<table class="table table-bordered" id="documents">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>District</th>
                                                <th>Email ID</th>
                                                <th>Mobile No</th>
                                                <th width="80">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
    											<td>
    												<input type="text" class="form-control" name="name[]" placeholder="Enter Name" required>
    											</td>
    											<td>
    												<select class="select" name="district_master_id[]">
    												    <option value="">Select District</option>
        												<?php foreach($fetchDistrict as $records){
        												?>
        												    <option value="<?php echo $records['district_master_id']?>"><?php echo $records['district_name']?></option>
        												<?php } ?>
    												</select>
    											</td>
    											<td>
    												<input type="text" class="form-control" name="email_id[]" placeholder="Enter Email ID">
    											</td>
    											<td>
    												<input type="text" class="form-control" name="mobile_no[]" placeholder="Enter Mobile No">
    											</td>
                                                <td>
                                                    <button type="button" class="btn btn-primary addrow">+</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
										<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
										<input type="submit" class="btn btn-primary"  value="Submit">
									</div>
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
<script>
$(document).on('click', '.addrow', function (event) {
    event.preventDefault();
    $('.select').select2('destroy');
    var cloned_row = $(this).closest('tr').clone();
    cloned_row.find('input').val('');
    cloned_row.find('textarea').val('');
    cloned_row.find('select').val('');

    cloned_row.find('.addrow')
        .removeClass('addrow btn-primary')
        .addClass('remove btn-danger')
        .text('-');
    $('#documents tbody').append(cloned_row);
    $('.select').select2({
        placeholder: "Select District",
        allowClear: true,
        width: '100%'
    });

});

$(document).on('click', '.remove', function () {

    $(this).closest('tr').remove();

});
</script>