<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?>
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
                        <h3 style="color:#164b88; padding-bottom:3px; text-align:left;"><b>ADVANCED COURSE</b></h3>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/advanced_course/ADVANCED COURSE FOR  FLOCK LEADER.pdf" target="_blank">
                                <img src="document/self_learning/advanced_course/advanced.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/advanced_course/Advanced Course for Guide Captains.pdf" target="_blank">
                                <img src="document/self_learning/advanced_course/advanced.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/advanced_course/Advanced Course for Ranger Leader (1).pdf" target="_blank">
                                <img src="document/self_learning/advanced_course/advanced.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;">
                        <h3 style="color:#164b88; padding-bottom:3px; text-align:left;"><b>BASIC COURSE</b></h3>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/basic_course/BASIC COURSE FOR  FLOCK LEADER.pdf" target="_blank">
                                <img src="document/self_learning/basic_course/basic.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/basic_course/Basic Course for Guide Captain (2).pdf" target="_blank">
                                <img src="document/self_learning/basic_course/basic.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/basic_course/BASIC COURSE FOR RANGER LEADER (2).pdf" target="_blank">
                                <img src="document/self_learning/basic_course/basic.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;">
                        <h3 style="color:#164b88; padding-bottom:3px; text-align:left;"><b>HWB COURSE</b></h3>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/hwb_course/HWB COURSE FOR  FLOCK LEADER.pdf" target="_blank">
                                <img src="document/self_learning/hwb_course/hwb.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/hwb_course/HWB Course for Guide Captain (1).pdf" target="_blank">
                                <img src="document/self_learning/hwb_course/hwb.jpg" alt="PDF" style="width: 100%; display: block;" />
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3"> 
                    <div style="box-shadow: 0 0 10px #cfcfcf; border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="position: relative;">
                            <a href="document/self_learning/hwb_course/HWB Course for Ranger Leaders (1).pdf" target="_blank">
                                <img src="document/self_learning/hwb_course/hwb.jpg" alt="PDF" style="width: 100%; display: block;" />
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