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
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Guide Wing Application Forms</h2>
                        <p style="font-weight:bold;text-align:center;">Guide Wing Application Forms The Bharath Scouts and Guides Karnataka</p>
                    </div>
                </div>
               <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/basic_course_flock_leader_&_guide_captain.pdf" target="_blank">
                                <img src="assets/img/basic_course_folk_and_guide.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Basic Course of Flock Leader and Guide Captain
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/basic_course_ranger_leader.pdf" target="_blank">
                                <img src="assets/img/ranger_leader.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for the Basic Course for Ranger Leader
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/advance_course_ranger_leader.pdf" target="_blank">
                                <img src="assets/img/advance_course_ranger_leader.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for the Advance Course for Ranger Leader
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/application_for_the_course_for_leader_trainer.pdf" target="_blank">
                                <img src="assets/img/application_for_the_course_for_leader_trainer.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Application for the Course For The Leader Trainer
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/assistant_for_the_course_for_assistant_leader_trainer.pdf" target="_blank">
                                <img src="assets/img/ALT.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Application for the Course for Assistant Leader Trainers
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/pre_assistant_for_the_leader_trainer.pdf" target="_blank">
                                <img src="assets/img/pre_assistant_for_the_leader_trainer.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for Pre-Assistants for the Leader Trainer
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/commissioners_basic_course.pdf" target="_blank">
                                <img src="assets/img/commissioners_basic_course.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Application for Basic Course for the Commissioners
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/himalayan_wood_badges.pdf" target="_blank">
                                <img src="assets/img/himalayan_wood_badges.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                        Application for the Himalayan Wood Badges
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                 <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/medal_of_merit_&_bar_to_medal_of_merit.pdf" target="_blank">
                                <img src="assets/img/medal_of_Merit_&_bar_to_medal_of_merit.avif" alt="PDF" style="width: 100%; display: block;" />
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
                            <a href="assets/quadrennial_report_form.pdf" target="_blank">
                                <img src="assets/img/quadrennial_report_form.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Quadranniel Report by Trainers for Renewal of Hon'ble Charges
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="assets/proforma_application.pdf" target="_blank">
                                <img src="assets/img/proforma_application.avif" alt="PDF" style="width: 100%; display: block;" />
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
                            <a href="assets/re_orientation_course.pdf" target="_blank">
                                <img src="assets/img/re_orientation_course_1.avif" alt="PDF" style="width: 100%; display: block;" />
                                <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); ">
                                    <h5 style="font-size: 16px; color: #fff; text-align: center; margin-bottom: 10px;">
                                         Application for Re-orientation Course for Trainers
                                    </h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:transparent; z-index:999;" onclick="closePopup()"></div>

    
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