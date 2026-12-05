<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?>
    <style>
        .col-lg-3{
            padding-bottom:30px;
        }
    </style>
</head>

<body>
    
    <?php include_once "includes/header.php"; ?>
    
    <!-- Common Banner Area -->
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
    <p>&nbsp;</p>
     <section id="top_testinations">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;">
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Scout Wing Application Forms</h2>
                        <p style="font-weight:bold;text-align:center;">Scout Wing Application Forms The Bharath Scouts and Guides Karnataka</p>
                    </div>
                </div>
                
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/basic_course_ranger_scout_leader.pdf" target="_blank">
                                <img src="assets/img/basic_course_ranger_scout_leader.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Registration Form for Basic Course for Rover Scout Leader
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/basic_course_cub_&_scout.pdf" target="_blank">
                                <img src="assets/img/basic_course_cub_&_scout.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Registration Form for Basic Course for Cub and Scout
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/advance_course_cub_&_scout.pdf" target="_blank">
                                <img src="assets/img/advance_course_cub_&_scout.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for Advance Course for Cub and Scout 
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
               <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/advance_course_ranger_scout_leader.pdf" target="_blank">
                                <img src="assets/img/advance_course_ranger_scout_leader.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Registration Form for Advance Course for Rover Scout Leader
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/leader_trainer.pdf" target="_blank">
                                <img src="assets/img/leader_trainer.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application Form for the Leader Trainer
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/assistant_for_the_course_for_leader_trainer.pdf" target="_blank">
                                <img src="assets/img/assistant_for_the_course_for_leader_trainer.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Application for the Course For The Assistant Leader Trainer
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                 <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/Pre-assistants_leader_trainer.pdf" target="_blank">
                                <img src="assets/img/Pre-assistants_leader_trainer.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for Pre-Assistants Leader Trainer
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/commissioners_basic_course_scout_wing.pdf" target="_blank">
                                <img src="assets/img/commissioners_basic_course (1).avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for Commissioners Basic Course 
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                 <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/himalayan_wood_badges_course.pdf" target="_blank">
                                <img src="assets/img/himalayan_wood_badges_course.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application Form for Himalayan Wood Badges Course
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/medal_of_merit_&_bar_to_medal_of_merit_scout_wing.pdf" target="_blank">
                                <img src="assets/img/medal_of_merit_&_bar_to_medal_of_merit.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for Medal of Merit and Bar to Medal of Merit
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                 <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/quadrennial_report_form_scout_wing.pdf" target="_blank">
                                <img src="assets/img/quadrennial_report_form_1.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Quadrannial Report by Trainers for Renewal of Hon'ble Charges 
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/proforma_application_scout_wing.pdf" target="_blank">
                                <img src="assets/img/proforma_application_1.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for the Proforma Application
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/re_orientation_course_scout_wing.pdf" target="_blank">
                                <img src="assets/img/re_orientation_course_1.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for Re-Orientation Course
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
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
    <!-- Range js -->
    <script src="assets/js/nouislider.min.js"></script>
    <script src="assets/js/wNumb.js"></script>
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