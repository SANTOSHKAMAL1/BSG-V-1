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
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Staffs</h2>
                        <p style="font-weight:bold;text-align:center;">Staffs The Bharath Scouts and Guides, Karnataka</p>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/staff/mythravathi_eng.avif" alt="Staff">
                                <p style="text-align: center;color: red;"><b>Mrs. Maithravati M.G.</b></p>
                                <p style="text-align: center;"><b>Second Grade Assistant</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/staff/manjula_eng.avif" alt="Staff">
                                <p style="text-align: center;color: red;"><b>Mrs. Manjula T.B</b></p>
                                <p style="text-align: center;"><b>Second Grade & Computer Assistant</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/staff/prathibha_eng.avif" alt="Staff">
                                <p style="text-align: center;color: red;"><b>Mrs. Pratibha D.M.</b></p>
                                <p style="text-align: center;"><b>Second Grade & Computer Assistant</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/staff/kusuma_eng.avif" alt="Staff">
                                <p style="text-align: center;color: red;"><b>Ms. Kusuma M.</b></p>
                                <p style="text-align: center;"><b>Warden</b></p>
                            </div>
                        </div>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="d-flex justify-content-center">
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/staff/sumalatha_eng.avif" alt="Staff">
                                <p style="text-align: center;color: red;"><b>Mrs. Sumalatha K.</b></p>
                                <p style="text-align: center;"><b> S.G.V.,Head Office</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/staff/shalini_eng.avif" alt="Staff">
                                <p style="text-align: center;color: red;"><b>Mrs. Shalini</b></p>
                                <p style="text-align: center;"><b>Computer Operator</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="about_us_right">
                            <div class="image-hover-container">
                                <img src="assets/img/staff/sachin_eng.avif" alt="Staff">
                                <p style="text-align: center;color: red;"><b>Shri M.K. Sachin</b></p>
                                <p style="text-align: center;"><b>Office Assistant</b></p>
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