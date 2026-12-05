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
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding User. Please contact technical support</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">User added successfully</div>
								<?php } } ?>
							</center>
							    
							<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addUser" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								     <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD USER
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
									<table class="table table-bordered">
										<tr>
											<th>User Name</th>
											<th>Password</th>
											<th>Role</th>
										</tr>
										<tr>
											<td>
												<input type="text" class="form-control" name="user_name" placeholder="User Name" required>
											</td>
											<td>
												<input type="text" class="form-control" name="password" value="123456" readonly>
											</td>
											<td>
											    <select class="select" name="role" id="role" required>
										            <option value="">Select</option>
										            <option value="district_association">DISTRICT ASSOCIATION</option>
										            <option value="local_association">LOCAL ASSOCIATION</option>
										            <option value="school">SCHOOL</option>
										            <option value="super_admin">SUPER ADMIN</option>
											    </select>
											</td>
										</tr>
									    <tr>
									        <th>Mobile No</th>
									        <th>Email</th>
									        <th>District/Local/School/Member</th>
									    </tr>
									    <tr>
									        <td><input type="number" class="form-control" name="mobile_no" required></td>
									        <td><input type="email" class="form-control" name="email_id" required></td>
									        <td>
									            <select class="select" name="member_details_id" id="member_details_id" required>
									            </select>
									        </td>
									    </tr>
									</table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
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
        $("#role").change(function(){
            var role = $(this).val();
            $("#member_details_id").empty();
            $.ajax({
        		url: 'scouts_guides_actions_file/getdetailsofrole.php',
        		type: 'post',
        		data: {role:role},
        		dataType: 'json',
        		success:function(response){
    				var len = response.length;
    				$("#member_details_id").append("<option value=''>Select</option>");
    				for( var i = 0; i<len; i++){
    					var member_details_id = response[i]['member_details_id'];
    					var member_name = response[i]['member_name'];
    					$("#member_details_id").append("<option value='"+member_details_id+"'>"+member_name+"</option>");
    				}
        		}
        	});
        });
    });
</script>