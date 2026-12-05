<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include_once "includes/head.php"; ?>
    
<style>
    .image-hover-container {
        position: relative;
        width: 100%;
        border-radius: 5px;
        overflow: hidden;
        cursor: pointer;
    }

    .image-hover-container img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 5px;
    }

    .hover-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(22, 75, 136, 0.85); /* Dark blue overlay */
        color: #fff;
        padding: 15px;
        text-align: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        font-weight: bold;
        font-size: 16px;
    }

    .image-hover-container:hover .hover-info {
        opacity: 1;
    }
</style>
</head>

<body>
   
    <?php include_once "includes/header.php"; ?>
    <!-- Common Banner Area -->
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
    <section id="about_us_top" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">District Organisers</h2>
                        <p style="font-weight:bold;text-align:center;">District Organisers The Bharath Scouts and Guides, Karnataka</p>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                        <div class="col-lg-3">
                            <div class="about_us_right">
                                <div class="image-hover-container">
                                    <img src="assets/img/district_organisers/kiran_kumar_eng.avif" alt="Scout Guide Assistants">
                                    <p style="text-align: center;color: red;"><b>Shri B.N. Kiran Kumar</b></p>
                                    <p style="text-align: center;"><b>District Organizer, Chikmagalur</b></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="about_us_right">
                                <div class="image-hover-container">
                                    <img src="assets/img/district_organisers/malleshappa_eng.avif" alt="Scout Guide Assistants">
                                    <p style="text-align: center;color: red;"><b>Shri K.T. Malleshappa</b></p>
                                    <p style="text-align: center;"><b>District Organizer (Scout), Chitradurga</b></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/district_organisers/nagarathna_patil_eng.avif" alt="Scout Guide Assistants">
                                <p style="text-align: center;color: red;"><b>Mrs. Nagaratna Patil</b></p>
                                <p style="text-align: center;"><b>District Organizer (Guide), Yadgiri</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/district_organisers/dhamayanthi_eng.avif" alt="Scout Guide Assistants">
                                <p style="text-align: center;color: red;"><b>Mrs. U.C. Damayanti</b></p>
                                <p style="text-align: center;"><b>District Organizer, Kodagu</b></p>
                            </div>
                        </div>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="d-flex justify-content-center">
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/district_organisers/chandru_eng.avif" alt="Scout Guide Assistants">
                                <p style="text-align: center;color: red;"><b>Shri R.P. Chandru</b></p>
                                <p style="text-align: center;"><b>District Organizer (Scout), Mandya</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/district_organisers/ashok_kumar_eng.avif" alt="Scout Guide Assistants">
                                <p style="text-align: center;color: red;"><b>Shri Ashok Kumar K.P.</b></p>
                                <p style="text-align: center;"><b>District Organizer (Scout), Chamarajanagar</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                    <div class="about_us_right">
                        <div class="image-hover-container">
                            <img src="assets/img/district_organisers/vishwanath_eng.avif" alt="Scout Guide Assistants">
                            <p style="text-align: center;color: red;"><b>Shri V. Vishwanath</b></p>
                            <p style="text-align: center;"><b>District Organizer (Scout), S.H.Q Bangalore</b></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!-- Footer  -->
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