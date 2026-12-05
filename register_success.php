<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	//include_once "app/scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include_once "includes/head.php"; ?> 
	 <style>
        .form-group {
		  position: relative;
		  min-height: 3.5em;
		}
		
		input.form-control {
		  height: 3em;
		  position: absolute;
		  top: 0;
		  left: 0;
		  background:#FFF;
		  border:1px solid #464444
		}

		label.form-control-label {
		  position: absolute;
		  font-size: 10px;
			top: -5px;
			left: 20px;
			font-weight: 600;
			background: #FFF;
			text-transform: uppercase;
			padding: 0 10px 0 10px;
		}
		.select{
			height: 40px;
			margin-bottom: 10px;
			border: 1px solid #CCC;
			width: auto;
			padding: 0.375rem 0.75rem;
		}
		.navbar-area.is-sticky{
			position: absolute;
		}
		
    </style>
</head>

<body>

    <?php include_once "includes/header.php"; ?>

    <!-- Banner Area -->
    <section id="home_two_banner">
		<div class="home_two_banner_slider_wrapper owl-carousel owl-theme">
            <div class="banner_two_slider_item fadeInUp" data-wow-duration="2s">
               <img src="assets/img/section_banner.webp" width="100%" />
            </div>
        </div>
    </section>
	
    <!-- imagination Area -->
    <section id="go_beyond_area" class="section_padding_top" style="padding-bottom:0px !important;padding-top:30px !important;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <h2 style="font-style:italic;text-align:center;">Thank you for registering!</h2><br>
                    <p style="text-align:center;font-weight: 500; color:green; font-size: 14px;">Your account has been successfully created. You can now <a  style="color:red;font-weight:bold;" href="app/">login </a>and start using the platform.</p><p>&nbsp;</p>
				</div>
            </div>
        </div>
    </section>

    <?php include_once "includes/footer.php"; ?>
    
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap js -->
    <script src="assets/js/bootstrap.bundle.js"></script>
    <!-- Meanu js -->
    <script src="assets/js/jquery.meanmenu.js"></script>
    <!-- owl carousel js -->
    <script src="assets/js/owl.carousel.min.js"></script>
    <!-- wow.js -->
    <script src="assets/js/wow.min.js"></script>
    <!-- Custom js -->
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/add-form.js"></script>
    <script src="assets/js/form-dropdown.js"></script>
</body>

</html>