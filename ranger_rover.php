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
        <img src="assets/img/section_banner_rover.webp" width="100%" />
    </section>
    
        <div class="col-lg-12">
            <div class="theme_search_form_area" style="background:transparent;border-radius:0px;box-shadow:none;">
                <div class="theme_search_form_tabbtn">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                          <button class="nav-link active" id="rover-tab" data-bs-toggle="tab" data-bs-target="#rover" type="button" role="tab" aria-controls="rover" aria-selected="false">ROVER SECTION</button> 
                        </li>
                        <li class="nav-item" role="presentation">
                             <button class="nav-link" id="ranger-tab" data-bs-toggle="tab" data-bs-target="#ranger" type="button" role="tab" aria-controls="ranger" aria-selected="true">RANGER SECTION</button>
                        </li>
                    </ul>
                </div> 
                    <p>&nbsp;</p>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade  active show" id="rover" role="tabpanel" aria-labelledby="rover-tab">   
                        <div class="row">
                            
                            <div class="col-lg-12">
                                <section id="about_us_top" class="section_padding">
                                    <div class="container">
                                        <div class="row">
                                            <div class="section_heading_center" style="padding-bottom:7px;">
                                                <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">The Rovers movement</h2>
                                                <p style="font-weight:bold;text-align:left;">A Rover Aspirant can be invested as a Rover only after completion of fifteen years of age.</p>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="about_us_left">
                                                    <p>It is the senior sections in Scouting for young men (Rovers), typically aged 15+ to 25 years. Both focus on leadership, community service, outdoor activities, and personal development.</p>
                                                    <p>A Rover Aspirant can be invested as a Rover only after completion of fifteen years of age and should have worked for three months for Pravesh Test.</p>
                                                    <p>A Rover Aspirant who had been a Scout or who on admission as Rover Aspirant passes Pravesh Badge test as laid down for Scout shall wear uniform as a Rover.</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="slideshow-container rover-slides">
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides rover-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rovers_3.webp" style="width:100%; border-radius: 12px;">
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
                                                    <h2 style="color: #003e85;">Advancement of Rovers</h2>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="pravesh_rover_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/pravesh_ranger_rover.webp">
                                                                <h4 style="color:#003f87;">PRAVESH</h4>
                                                                <span style="color:#003f87;">3 Months</span>
                                                                <p>The Rover Pravesh Badge is awarded to Rovers who commit to the Rover Promise and Law and engage in community service for three months.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="nipun_rover_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/ranger_and_rover_1.webp">
                                                                <h4 style="color:#003f87;">NIPUN</h4>
                                                                <span style="color:#003f87;">6 Months</span>
                                                                <p>Rovers earn this badge by organizing hikes, treks, and service projects, demonstrating leadership and self-reliance.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="rajya_puraskar_rover_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                           <div class="all_review_text">
                                                              <img src="assets/img/ranger_and_rover_1.webp">
                                                              <h4 style="color:#003f87;">RAJYA PURASKAR</h4>
                                                              <span style="color:#003f87;">9 Months</span>
                                                              <p>This badge is awarded for significant contributions to community development, advanced camping and mapping skills, and acquiring multiple proficiency badges.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <p>&nbsp;</p>
                                                <p>&nbsp;</p>
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="rashtrapati_award_rover_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/rastra_paraskar_rover.webp">
                                                                <h4 style="color:#003f87;">RASHTRAPATI AWARD</h4>
                                                                <span style="color:#003f87;">12 Months</span>
                                                                <p>The highest badge in the Rover program, awarded for exceptional achievement in leadership, advanced scouting, and significant service to the community.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-8 col-md-12">
                                                    <div class="all_review_box" style="margin-top:0px !important;">
                                                        <div class="all_review_text" style="text-align:left;">
                                                        <p>&nbsp;</p>
                                                        <p>&nbsp;</p>
                                                            <p><b>Target Group: </b>The Rover Movement is for young adults aged 15-25, focusing on leadership and personal development.</p>
                                                                                
                                                            <p><b>Core Values:</b> Rovers live by the Scout and Guide Laws, embracing the motto of "Service" and committing to contribute to society and help others.</p>
                                                            <p><b>Community Service: </b>Rovers engage in various service projects that benefit their communities, including environmental conservation and social welfare.</p>
                                                            <p><b>Outdoor Activities: </b>The movement includes adventure-based activities like hiking, trekking, and camping, which promote physical fitness, teamwork, and resilience.</p>
                                                        </div>
                                                        <p>&nbsp;</p>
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
                                                                        <p>6,00,000+ Rangers & Rover</p>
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
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                    <section id="video_area_two">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-6"><iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/UgRlvT3zNZs?si=BGKDPeg5ckIwGB5-" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                            </div>
                                            <div class="col-lg-6">
                                                 <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/cAwdQGtcPaA?si=KAryGTJFRGtgQZ_b" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                            </div>
                                            </div>
                                        </div>
                                    </section><br/>
                                    <section id="top_testinations" class="section_padding" style="padding-bottom:0px !important;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="row">
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                                            <div class="top_destinations_box img_hover">
                                                                <div class="heart_destinations">
                                                                    <i class="fas fa-heart"></i>
                                                                </div>
                                                                <a href="#"><img src="assets/img/rover_meet_up.webp" alt="img"></a>
                                                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                    <h4><a href="#">Rover Meet Up</a></h4>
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
                                                                <a href="#"><img src="assets/img/rover_meet_up_1.webp" alt="img"></a>
                                                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                    <h4><a href="#">Rover Meet Up</a></h4>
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
                                                                <a href="#"><img src="assets/img/rover_meet_up_2.webp" alt="img"></a>
                                                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                    <h4><a href="#">Rover Meet Up</a></h4>
                                                                    <p><span class="review_rating">10-12-2024</span><span class="review_count">(Tuesday)</span></p>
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
                    <div class="tab-pane fade" id="ranger" role="tabpanel" aria-labelledby="ranger-tab">
                        <div class="row">
                            <div class="col-lg-12">
                                <section id="about_us_top" class="section_padding">
                                    <div class="container">
                                        <div class="row">
                                            <div class="section_heading_center" style="padding-bottom:7px;">
                                                <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">The Rangers movement</h2>
                                                <p style="font-weight:bold;text-align:left;">A Ranger Aspirant can be invested as a Ranger only after completion of fifteen years of age.</p>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="about_us_left">
                                                    <p>The Ranger Movement is part of the Bharat Scouts & Guides program, specifically designed for young women aged 15+ to 25.</p>
                                                    <p>It focuses on fostering leadership, personal growth, and community service while embracing the core principles of Scouting. Rangers are expected to develop practical skills, serve their communities, and engage in adventurous activities.</p>
                                                    <p>The movement promotes empowerment, self-reliance, and global understanding, equipping young women with the tools to become active leaders in society.</p>
                            
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="slideshow-container ranger-slides">
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides ranger-slide fade">
                                                      <img src="assets/img/rover_and_ranger/rangers_3.webp" style="width:100%; border-radius: 12px;">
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
                                                    <h2 style="color: #003e85;">Advancement of Rangers</h2>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="pravesh_ranger_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/pravesh_ranger_rover.webp">
                                                                <h4 style="color:#003f87;">PRAVESH</h4>
                                                                <span style="color:#003f87;">3 Months</span>
                                                                <p>This is the initial stage when a young woman joins the Ranger Movement and begins learning the fundamental principles of Scouting.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="nipun_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/ranger_and_rover_1.webp">
                                                                <h4 style="color:#003f87;">NIPUN</h4>
                                                                <span style="color:#003f87;">6 Months</span>
                                                                <p>This stage involves developing advanced leadership skills, community service, and earning proficiency badges.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="rajya_puraskar_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/ranger_and_rover_1.webp">
                                                                <h4 style="color:#003f87;">RAJYA PURASKAR</h4>
                                                                <span style="color:#003f87;">9 Months</span>
                                                                <p>This badge is awarded for significant contributions to community development, advanced camping and mapping skills, and acquiring multiple proficiency badges.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                
                                                <p>&nbsp;</p>
                                                <p>&nbsp;</p>
                                                <div class="col-lg-4 col-md-6">
                                                    <a href="rastrapati_award_details.php" style="text-decoration: none; color: inherit;">
                                                        <div class="all_review_box">
                                                            <div class="all_review_text">
                                                                <img src="assets/img/rastra_paraskar_ranger.webp">
                                                                <h4 style="color:#003f87;">RASHTRAPATI AWARD</h4>
                                                                <span style="color:#003f87;">12 Months</span>
                                                                <p>The highest badge in the Rover program, awarded for exceptional achievement in leadership, advanced scouting, and significant service to the community.</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-lg-8 col-md-12">
                                                    <div class="all_review_box" style="margin-top:0px;">
                                                        <div class="all_review_text" style="text-align:left;">
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                            <p><b>Target Group: </b>The Ranger Movement is for young women between the ages of 15 and 25, providing them with opportunities for personal and leadership development.</p>
                                        <p><b>Core Values and Motto: </b>Rangers live by the principles of the Scout and Guide Laws, with a strong emphasis on service, leadership, and self-reliance. The movement encourages members to embrace the motto "Service", focusing on contributing to society.</p>
                                        <p><b>Leadership Development: </b>Rangers take on leadership roles within their teams and engage in community service projects. They are encouraged to be responsible, effective leaders, ready to inspire others.</p>
                                        <p><b>Community Service and Outdoor Activities: </b>Rangers actively participate in community service initiatives, such as environmental conservation and social welfare projects. They also engage in adventurous outdoor activities like camping, trekking, and expeditions to enhance teamwork, resilience, and personal growth.</p>
                                        </div>
                                        <p>&nbsp;</p>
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
                                                                        <p>6,00,000+ Rangers & Rover</p>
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
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                        </div>
                                    </section>
                                  
                                    <section id="video_area_two">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/UgRlvT3zNZs?si=BGKDPeg5ckIwGB5-" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                                </div>
                                                <div class="col-lg-6">
                                                    <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/cAwdQGtcPaA?si=KAryGTJFRGtgQZ_b" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </section><br/>
                                    <section id="top_testinations" class="section_padding" style="padding-bottom:0px !important;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="row">
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                                            <div class="top_destinations_box img_hover">
                                                                <div class="heart_destinations">
                                                                    <i class="fas fa-heart"></i>
                                                                </div>
                                                                <a href="#"><img src="assets/img/ranger_meet_up.webp" alt="img"></a>
                                                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                    <h4><a href="#">Ranger Meet Up</a></h4>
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
                                                                <a href="#"><img src="assets/img/ranger_meet_up_1.webp" alt="img"></a>
                                                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                    <h4><a href="#">Ranger Meet Up</a></h4>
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
                                                                <a href="#"><img src="assets/img/ranger_meet_up_3.webp" alt="img"></a>
                                                                <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                    <h4><a href="#">Ranger Meet Up</a></h4>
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
        document.querySelector('#rover-tab').addEventListener('click', () => {
        slideIndex = 0;
        showSlides('.rover-slide');
        });
        
        document.querySelector('#ranger-tab').addEventListener('click', () => {
        slideIndex = 0;
        showSlides('.ranger-slide');
        });
        
        // Default to CUB on page load
        showSlides('.rover-slide');

    </script>   
</body>
</html>