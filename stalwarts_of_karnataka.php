<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?> 
    <style>
        .mySlides {display: none;}
        
        /* Slideshow container */
        .slideshow-container {
          max-width: 100%;
          position: relative;
          margin: auto;
        }
        
        /* Caption text */
        .text {
          color: #f2f2f2;
          font-size: 15px;
          padding: 8px 12px;
          position: absolute;
          bottom: 8px;
          width: 100%;
          text-align: center;
        }
        
        /* Number text (1/3 etc) */
        .numbertext {
          color: #f2f2f2;
          font-size: 12px;
          padding: 8px 12px;
          position: absolute;
          top: 0;
        }
        
        /* The dots/bullets/indicators */
        .dot {
          height: 15px;
          width: 15px;
          margin: 0 2px;
          background-color: #bbb;
          border-radius: 50%;
          display: inline-block;
          transition: background-color 0.6s ease;
        }
        
        /* Fading animation */
        .fade {
          animation-name: fade;
          animation-duration: 5s;
        }
        
        @keyframes fade {
          from {opacity: .4} 
          to {opacity: 1}
        }
        
        /* On smaller screens, decrease text size */
        @media only screen and (max-width: 300px) {
          .text {font-size: 11px}
        }
         .theme_search_form_tabbtn {
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<body>
    
    <?php include_once "includes/header.php"; ?>
    
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
        <div class="col-lg-12">
            <div class="theme_search_form_area" style="background:transparent;border-radius:0px;box-shadow:none;">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade  active show" id="rover" role="tabpanel" aria-labelledby="rover-tab">   
                        <div class="row">
                            <div class="col-lg-12">
                                    <section id="customer_reviews" class="section_padding_bottom">
                                        <div class="container">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                <div class="section_heading_center">
                                                    <h2 style="color: #003e85; padding-bottom:0px !important;">List of Awardees</h2>
                                                    <p style="font-weight:bold; text-align:center;">The Bharath Scouts and Guides</p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3 col-md-6 col-sm-12">
                                                    <a href="silver_star.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/service_star.webp">
                                                                <h4 style="color:#003f87;">SILVER STAR</h4>
                                                                <p>The Silver Star is a prestigious award given by the Bharat Scouts and Guides for their noteworthy contribution and dedicated service to the Scouting and Guiding movement, leadership, and a spirit of selflessness.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-12">
                                                    <a href="bar_to_silver_star.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/bar_to_silver_star.webp">
                                                                <h4 style="color:#003f87;">BAR TO SILVER STAR</h4>
                                                                <p>The Bar to Silver Star is a distinguished recognition awarded to recipients of the Silver Star for continued outstanding service. It signifies an additional honor reflecting sustained dedication to Scouting and Guiding.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-12">
                                                    <a href="silver_elephant.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/silver_elephant.webp">
                                                                <h4 style="color:#003f87;">SILVER ELEPHANT</h4>
                                                                <p>The Silver Elephant is the highest national award conferred by the Bharat Scouts and Guides. It is awarded for distinguished service of exceptional character to the Scouting and Guiding movement in India.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-12">
                                                    <a href="prestigious_bronze_wolf_recepient.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/bronze_wolf_recepient.webp">
                                                                <h4 style="color:#003f87;">BRONZE WOLF RECIPIENT</h4>
                                                                <p>The Prestigious Bronze Wolf award is the only distinction presented by WOSM. It honors individuals for exceptional service to world Scouting. Receiving the Bronze Wolf is a rare.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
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