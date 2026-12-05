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
    
    <!-- Common Banner Area -->
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_cub.webp" width="100%" />
    </section>

    <!-- About Us -->
    <div class="col-lg-12">
        <div class="theme_search_form_area" style="background:transparent;border-radius:0px;box-shadow:none;">
            <div class="theme_search_form_tabbtn">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="cub-tab" data-bs-toggle="tab" data-bs-target="#cub" type="button" role="tab" aria-controls="cub" aria-selected="true">CUB SECTION</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bulbul-tab" data-bs-toggle="tab" data-bs-target="#bulbul" type="button" role="tab" aria-controls="bulbul" aria-selected="false">BULBUL SECTION</button>
                    </li>
                </ul>
            </div> 
        <p>&nbsp;</p>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade active show" id="cub" role="tabpanel" aria-labelledby="cub-tab">
        <section id="about_us_top" class="section_padding">
            <div class="container">
                <div class="row">
                    <div class="section_heading_center" style="padding-bottom:7px;">
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">The Cub movement</h2>
                        <p style="font-weight:bold;text-align:left;">The Cub salute is a gesture of respect, made with the right hand.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="about_us_left">
                            <p>It is all about helping young people grow into confident, responsible, and capable individuals. Through fun activities like camping, hiking, and community service, it teaches valuable life skills like teamwork, leadership, and problem-solving.</p><br />
                            <h4>What We Aim For:</h4><br />
                            <table class="table table-bordered">
                                <tr>
                                    <td>Helping young minds grow physically, mentally, and morally.</td>
                                </tr>
                                <tr>
                                    <td>Building values like honesty, loyalty, and self-reliance.</td>
                                </tr>
                                <tr>
                                    <td>Encouraging a spirit of service and care for the environment.</td>
                                </tr>
                            </table>
    
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="slideshow-container cub-slides">
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides cub-slide fade">
                              <img src="assets/img/cub_and_bulbul/cub_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            </div>
                            <br>
                            
                            <div style="text-align:center">
                              <span class="dot"></span> 
                              <span class="dot"></span> 
                              <span class="dot"></span> 
                            </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="customer_reviews" class="section_padding_bottom">
            <div class="container">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center">
                        <h2 style="color: #003e85;">Advancement of Cub</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <a href="cub_pravesh_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area">
                                    <div class="all_review_date"></div>
                                    <div class="all_review_star"></div>
                                </div>
                                <div class="all_review_text">
                                    <img src="assets/img/pravesh_cub.webp">
                                    <h4 style="color:#003f87;">PRAVESH</h4>
                                    <span style="color:#003f87;">3 Months</span>
                                    <p>The Cub Pravesh Badge is earned after completing three months of participation, during which the Cub learns the basic Law and Motto and performs daily good turns.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="cub_pratham_charan_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area"></div>
                                <div class="all_review_text">
                                    <img src="assets/img/pratham_charan_cub.webp">
                                    <h4 style="color:#003f87;">PRATHAM CHARAN</h4>
                                    <span style="color:#003f87;">3 Months</span>
                                    <p>Cubs earn this badge by practicing physical activities like hopping and skipping, maintaining personal hygiene, and understanding basic road safety rules.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="cub_dwitiya_charan_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area"></div>
                                <div class="all_review_text">
                                    <img src="assets/img/dwitiya_charana_cub.webp">
                                    <h4 style="color:#003f87;">DWITIYA CHARAN</h4>
                                    <span style="color:#003f87;">3 Months</span>
                                    <p>This badge requires Cubs to complete tasks such as crafting, participating in conservation activities, and demonstrating responsibility in daily chores.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section id="customer_reviews" class="section_padding_bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <a href="cub_tritiya_charan_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area">
                                    <div class="all_review_date"></div>
                                    <div class="all_review_star"></div>
                                </div>
                                <div class="all_review_text">
                                    <img src="assets/img/tritiya_charana_cub.webp">
                                    <h4 style="color:#003f87;">TRITIYA CHARAN</h4>
                                    <span style="color:#003f87;">9 Months</span>
                                    <p>Cubs must showcase advanced scouting skills like compass navigation, first aid for sprains, and leading group activities to earn this badge.</p>
                                    <br>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="cub_chaturtha_charan_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area"></div>
                                <div class="all_review_text">
                                    <img src="assets/img/chaturtha_charana_cub.webp">
                                    <h4 style="color:#003f87;">CHATURTHA CHARAN</h4>
                                    <span style="color:#003f87;">9 Months</span>
                                    <p>Awarded after demonstrating leadership in community activities, participating in overnight camps, and qualifying in proficiency badges like Cyclist or World Conservation.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                   <div class="col-lg-4 col-md-6">
                        <a href="cub_golden_arrow_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area"></div>
                                <div class="all_review_text">
                                    <img src="assets/img/golden_arrow_cub.webp">
                                    <h4 style="color:#003f87;">GOLDEN ARROW BADGE</h4>
                                    <span style="color:#003f87;">Below 10 Months</span>
                                    <p>The highest honor for Cubs, this prestigious badge symbolizes excellence, dedication, and the culmination of their efforts in embracing Scouting ideals.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section id="video_area_two">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="video_two_left_side" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                            <h4 style="text-align:center;">THE CUB PROMISE</h4>
                            <p>&nbsp;</p>
                                    “I promise to do my best To do my duty to God* and my country To keep the Cub Law and To do a Good-turn every day.”* The word ‘Dharma’ may be substituted for the word “God” if so desired.
                                    <p>&nbsp;</p>
                                    <h4 style="text-align:center;">MOTTO </h4>
                                    <p>&nbsp;</p>
                                    The Cub motto is “ Be Prepared”. This has to be achieved by being physically strong, mentally awake and morally straight.
                                    
                                    <p>&nbsp;</p>
                                    <h4 style="text-align:center;">SIGN </h4>
                                    <p>&nbsp;</p>
                                    The Cub sign is made with the right hand, fingers extended, thumb down across the palm, symbolizing the Cub's promise to obey the Scout Law and help others.
                                    
                                    <p>&nbsp;</p>
                                    <h4 style="text-align:center;">SALUTE </h4>
                                    <p>&nbsp;</p>
                                    The Cub salute is a gesture of respect, made with the right hand. Here's a detailed breakdown:Position of the Hand: The right hand is raised to the forehead, with the palm facing outward.Fingers: The fingers are held straight and close together, while the thumb holds the little finger down across the palm. This ensures a clean and neat posture.: The Cub salute represents the Cub's commitment to the Scout Law and their promise to serve others. It is a symbolic gesture of loyalty, respect, and readiness to follow the Cub's ideals.Cubs typically salute when greeting a leader, during the Scout Promise, or when showing respect to others. It is also used when making a promise or taking an oath.
                                </div>
                            </div>
                    <div class="col-lg-6">
                        <div class="tour_details_leftside_wrapper">
                            <div class="tour_details_top_bottom" style="margin-top:0px !important;">
                                <div class="toru_details_top_bottom_item">
                                    <div class="tour_details_top_bottom_icon">
                                        <i class="fas fa-map-marked"></i>
                                    </div>
                                    <div class="tour_details_top_bottom_text">
                                        <h5>Locations</h5>
                                        <p>2000+ Institutes</p>
                                    </div>
                                </div>
                                <div class="toru_details_top_bottom_item">
                                    <div class="tour_details_top_bottom_icon">
                                        <i class="fas fa-paw"></i>
                                    </div>
                                    <div class="tour_details_top_bottom_text">
                                        <h5>Students</h5>
                                        <p>52,000+ Cub</p>
                                    </div>
                                </div>
                                <div class="toru_details_top_bottom_item">
                                    <div class="tour_details_top_bottom_icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="tour_details_top_bottom_text">
                                        <h5>Staffs</h5>
                                        <p>300+ people</p>
                                    </div>
                                </div>
                            </div> 
                        </div>
                        <div class="video_two_right_side">
                            <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/UgRlvT3zNZs?si=BGKDPeg5ckIwGB5-" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            <p>&nbsp;</p>
                            <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/cAwdQGtcPaA?si=KAryGTJFRGtgQZ_b" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div> 
                    </div>
                </div>
            </div>
        </section>
        <p>&nbsp;</p>
       <section id="top_testinations" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="top_destinations_box img_hover">
                                <div class="heart_destinations">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <a href="#"><img src="assets/img/cubs_meet_up.webp" alt="img"></a>
                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                    <h4><a href="#">Cub Meet Up</a></h4>
                                    <p><span class="review_rating">07-12-2024</span> <span class="review_count">(Saturday)</span></p>
                                    <h3>Karnataka State</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="top_destinations_box img_hover">
                                <div class="heart_destinations">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <a href="#"><img src="assets/img/cubs_meet_up_1.webp" alt="img"></a>
                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                    <h4><a href="#">Cub Meet Up</a></h4>
                                    <p><span class="review_rating">09-12-2024</span> <span class="review_count">(Monday)</span></p>
                                    <h3>Karnataka State</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="top_destinations_box img_hover">
                                <div class="heart_destinations">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <a href="#"><img src="assets/img/cubs_meet_up_2.webp" alt="img"></a>
                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                    <h4><a href="#">Cub Meet Up</a></h4>
                                    <p><span class="review_rating">10-12-2024</span> <span class="review_count">(Tuesday)</span></p>
                                    <h3>Karnataka State</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>
    <div class="tab-pane fade" id="bulbul" role="tabpanel" aria-labelledby="bulbul-tab">
        <section id="about_us_top" class="section_padding">
            <div class="container">
                <div class="row">
                    <div class="section_heading_center" style="padding-bottom:7px;">
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">The Bulbul movement</h2>
                        <p style="font-weight:bold;text-align:left;">The Bulbul Salute is given by raising the right arm smartly to the level of the shoulder.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="about_us_left">
                           
                            <p>The Bulbul program is where young girls begin their Scouting journey, nurturing values of obedience, politeness, and community service. The structured program encourages them to discover their potential while enjoying playful learning and fostering a spirit of cooperation.</p><br />
                            <h4>What We Aim For:</h4><br />
                            <table class="table table-bordered">
                                <tr>
                                    <td>Helping young minds grow physically, mentally, and morally.</td>
                                </tr>
                                <tr>
                                    <td>Building values like honesty, loyalty, and self-reliance.</td>
                                </tr>
                                <tr>
                                    <td>Encouraging a spirit of service and care for the environment.</td>
                                </tr>
                            </table>
    
                        </div>
                    </div>
                    <div class="col-lg-5">
                         <div class="slideshow-container bulbul-slides">
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_3.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_2.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            <div class="mySlides bulbul-slide fade">
                              <img src="assets/img/cub_and_bulbul/bulbul_1.webp" style="width:100%; border-radius: 12px;">
                            </div>
                            
                            </div>
                            <br>
                            
                            <div style="text-align:center">
                              <span class="dot"></span> 
                              <span class="dot"></span> 
                              <span class="dot"></span> 
                            </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="customer_reviews" class="section_padding_bottom">
            <div class="container">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center">
                        <h2 style="color: #003e85;">Advancement of Bulbul</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <a href="parvesh_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area">
                                    <div class="all_review_date"></div>
                                    <div class="all_review_star"></div>
                                </div>
                                <div class="all_review_text">
                                    <img src="assets/img/pravesh_cub.webp">
                                    <h4 style="color:#003f87;">PRAVESH</h4>
                                    <span style="color:#003f87;">3 Months</span>
                                    <p>The first step in the Bulbul journey, where a child learns the basics of Scouting. It’s a world of fun and discovery, teaching the importance of doing a Good Turn daily and following the Bulbul Promise and Law. This stage builds excitement and lays the foundation for the path ahead.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="komal_pankh_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area">
                                </div>
                                <div class="all_review_text">
                                    <img src="assets/img/komal_pankh.webp" style="width:175px;">
                                    <h4 style="color:#003f87;">KOMAL PANKH</h4>
                                    <span style="color:#003f87;">6 Months</span>
                                    <p>A stage that emphasizes personal growth and practical skills. At this level, Bulbuls begin to develop independence by learning to care for their belongings, maintain hygiene, and stay active through exercises. It’s a step toward becoming more self-reliant and observant of the world around them.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="rajat_pankh_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area"></div>
                                <div class="all_review_text">
                                    <img src="assets/img/rajat_pankh.webp" style="width:175px;">
                                    <h4 style="color:#003f87;">RAJAT PANKH</h4>
                                    <span style="color:#003f87;">6 to 12 Months</span>
                                    <p>This badge introduces Bulbuls to the wonders of nature and community care. They learn about the environment, engage in creative activities, and take their first steps into leadership by helping others. It’s a transformative stage where curiosity and responsibility blend.</p>
                                    <br>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section id="customer_reviews" class="section_padding_bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <a href="swarna_pankh_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area">
                                    <div class="all_review_date"></div>
                                    <div class="all_review_star"></div>
                                </div>
                                <div class="all_review_text">
                                    <img src="assets/img/swarna_pankh.webp" style="width:175px;">
                                    <h4 style="color:#003f87;">SWARNA PANKH</h4>
                                    <span style="color:#003f87;">12 Months</span>
                                    <p>A milestone in the Bulbul journey, where girls engage in teamwork, take on meaningful tasks, and explore their creativity. They learn advanced skills such as understanding maps and compass directions while actively contributing to their communities.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="heerak_pankh_details.php" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area"></div>
                                <div class="all_review_text">
                                    <img src="assets/img/heerak_pankh.webp" style="width:175px;">
                                    <h4 style="color:#003f87;">HEERAK PANKH</h4>
                                    <span style="color:#003f87;">12 to 18 Months</span>
                                    <p>This stage challenges Bulbuls to take initiative and embrace leadership. Through projects like planting saplings or guiding younger children, they leave a lasting impact. It’s the pinnacle of their journey, preparing them for the next stage of Scouting.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="golden_arrow_badge_details.php" target="_blank" style="text-decoration: none; color: inherit;">
                            <div class="all_review_box">
                                <div class="all_review_date_area"></div>
                                <div class="all_review_text">
                                    <img src="assets/img/golden_arrow_cub.webp">
                                    <h4 style="color:#003f87;">GOLDEN ARROW BADGE</h4>
                                    <span style="color:#003f87;">Below 10 Months</span>
                                    <p>The highest honor for Bulbuls, this prestigious badge symbolizes excellence, dedication, and the culmination of their efforts in embracing Scouting ideals.</p>
                                    <br>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section id="video_area_two">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="video_two_left_side" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                            <h4 style="text-align:center;">THE BULBUL PROMISE</h4>
                            <p>&nbsp;</p>
                                    “I promise to do my best To do my duty to God* and my country To keep the Bulbul Law and To do a Good-turn every day.”* The word ‘Dharma’ may be substituted for the word “God” if so desired.
                                    <p>&nbsp;</p>
                                    <h4 style="text-align:center;">MOTTO </h4>
                                    <p>&nbsp;</p>
                                    The Motto for the Bulbul is Do Your Best
                                    
                                    <p>&nbsp;</p>
                                    <h4 style="text-align:center;">SIGN </h4>
                                    <p>&nbsp;</p>
                                    The bulbul sign is made with the right hand, fingers extended, thumb down across the palm, symbolizing the bulbul's promise to obey the Scout Law and help others.
                                    
                                    <p>&nbsp;</p>
                                    <h4 style="text-align:center;">SALUTE </h4>
                                    <p>&nbsp;</p>
                                    The Bulbul Salute is given by raising the right 
                                        arm smartly to the level of the shoulder, palm 
                                        to the front, with the first two fingers stretched 
                                        together, the first just touching the forehead and 
                                        thumb closing on the last two fingers. After the 
                                        salute the arm is smartly brought down
                                </div>
                            </div>
                    <div class="col-lg-6">
                        <div class="tour_details_leftside_wrapper">
                            <div class="tour_details_top_bottom" style="margin-top:0px !important;">
                                <div class="toru_details_top_bottom_item">
                                    <div class="tour_details_top_bottom_icon">
                                        <i class="fas fa-map-marked"></i>
                                    </div>
                                    <div class="tour_details_top_bottom_text">
                                        <h5>Locations</h5>
                                        <p>2000+ Institutes</p>
                                    </div>
                                </div>
                                <div class="toru_details_top_bottom_item">
                                    <div class="tour_details_top_bottom_icon">
                                        <i class="fas fa-paw"></i>
                                    </div>
                                    <div class="tour_details_top_bottom_text">
                                        <h5>Students</h5>
                                        <p>44,000+ Bulbul</p>
                                    </div>
                                </div>
                                <div class="toru_details_top_bottom_item">
                                    <div class="tour_details_top_bottom_icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="tour_details_top_bottom_text">
                                        <h5>Staffs</h5>
                                        <p>300+ people</p>
                                    </div>
                                </div>
                            </div> 
                        </div>
                        <div class="video_two_right_side">
                            <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/UgRlvT3zNZs?si=BGKDPeg5ckIwGB5-" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            <p>&nbsp;</p>
                            <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/cAwdQGtcPaA?si=KAryGTJFRGtgQZ_b" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div> 
                    </div>
                </div>
            </div>
        </section>
        <p>&nbsp;</p>
        <section id="top_testinations" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="top_destinations_box img_hover">
                                <div class="heart_destinations">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <a href="#"><img src="assets/img/bubul_meet_up.webp" alt="img"></a>
                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                    <h4><a href="#">Bulbul Meet Up</a></h4>
                                    <p><span class="review_rating">07-12-2024</span> <span class="review_count">(Saturday)</span></p>
                                    <h3>Karnataka State</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="top_destinations_box img_hover">
                                <div class="heart_destinations">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <a href="#"><img src="assets/img/bubul_meet_up_1.webp" alt="img"></a>
                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                    <h4><a href="#">Bulbul Meet Up</a></h4>
                                    <p><span class="review_rating">09-12-2024</span> <span class="review_count">(Monday)</span></p>
                                    <h3>Karnataka State</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="top_destinations_box img_hover">
                                <div class="heart_destinations">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <a href="#"><img src="assets/img/bubul_meet_up_2.webp" alt="img"></a>
                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                    <h4><a href="#">Bulbul Meet Up</a></h4>
                                    <p><span class="review_rating">09-12-2024</span> <span class="review_count">(Monday)</span></p>
                                    <h3>Karnataka State</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
        
            </div>
        </div>
    </div>
</div>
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
    <script>
        let slideIndex = 0;
        
        function showSlides(slidesClass) {
        const slides = document.querySelectorAll(slidesClass);
        slides.forEach((slide, index) => {
        slide.style.display = "none"; // Hide all slides
        });
        slideIndex++;
        if (slideIndex > slides.length) {
        slideIndex = 1;
        }
        slides[slideIndex - 1].style.display = "block"; // Show the current slide
        setTimeout(() => showSlides(slidesClass), 2000); // Change image every 2 seconds
        }
        
        // Initialize for the active tab
        document.querySelector('#cub-tab').addEventListener('click', () => {
        slideIndex = 0;
        showSlides('.cub-slide');
        });
        
        document.querySelector('#bulbul-tab').addEventListener('click', () => {
        slideIndex = 0;
        showSlides('.bulbul-slide');
        });
        
        // Default to CUB on page load
        showSlides('.cub-slide');
    </script>   
</body>
</html>