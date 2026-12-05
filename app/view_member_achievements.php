<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
    $member_details_id = $_SESSION['member_details_id'];
    
    $fetchMemberDetailsObj = new User();
    $fetchMemberDetailsBYID = $fetchMemberDetailsObj->fetchMemberDetailsBYID($member_details_id);
    $member_name = $fetchMemberDetailsBYID[0]['member_name'];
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
    <style>
/* Step-by-step responsive achievement grid */
.achievement-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr); /* 5 columns on desktop */
    gap: 20px;
    text-align: center;
}

@media (max-width: 1200px) {
    .achievement-grid {
        grid-template-columns: repeat(4, 1fr); /* 4 columns */
    }
}

@media (max-width: 992px) {
    .achievement-grid {
        grid-template-columns: repeat(3, 1fr); /* 3 columns */
    }
}

@media (max-width: 768px) {
    .achievement-grid {
        grid-template-columns: repeat(2, 1fr); /* 2 columns */
    }
}

@media (max-width: 480px) {
    .achievement-grid {
        grid-template-columns: repeat(1, 1fr); /* 1 column */
    }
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
                            <h5 class="panel-title" style="font-weight:600;">
                                <?php echo $member_name; ?> Achievement.
                            </h5>
                            <br>
                            
                            <div class="achievement-grid">
                                <?php
                                    $fetchAchievementObj = new User();
                                    $fetchMemberAchievement = $fetchAchievementObj->fetchMemberAchievement($member_details_id);
                                    if(count($fetchMemberAchievement) > 0){
                                    foreach($fetchMemberAchievement as $records){
                                        $achievement_active = $records['achievement_active'];
                        
                                        // default opacity
                                        $opacity = "1";
                        
                                        // if achievement is not active, reduce opacity
                                        if ($achievement_active == 'not_active') {
                                            $opacity = "0.3";
                                        }
                                ?>
                                <div class="achievement-item" style="opacity:<?php echo $opacity; ?>;">
                                    <img 
                                        class="zoom-trigger"
                                        src="assets/images/achievement/<?php echo $records['achievement_image_path']; ?>" 
                                        alt="<?php echo $records['achievement_name']; ?>" 
                                        data-src="assets/images/achievement/<?php echo $records['achievement_image_path']; ?>"
                                        style="object-fit:cover; width:120px; height:120px; max-width:100%; cursor:pointer;"
                                    >
                                    <p style="opacity:<?php echo $opacity; ?>; font-size:12px; font-weight:600; margin-top:8px; margin-bottom:0; word-wrap:break-word;">
                                        <?php echo $records['achievement_name']; ?>
                                    </p>
                                </div>
                                <?php } } else { ?>
                                <center>
                                    <div class="alert alert-info" role="alert">
                                        No achievements records available.
                                    </div>
                                </center>
                                <?php } ?>
                            </div>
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