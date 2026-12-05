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
        <img src="assets/img/section_banner.webp" width="100%" />
    </section>

    <div class="col-lg-12">
            <div class="theme_search_form_area" style="background:transparent;border-radius:0px;box-shadow:none;">
                <div class="theme_search_form_tabbtn">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active"  id="scout-tab" data-bs-toggle="tab" data-bs-target="#scout" type="button" role="tab" aria-controls="scout" aria-selected="true">SCOUT SECTION</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link"  id="guide-tab" data-bs-toggle="tab" data-bs-target="#guide" type="button" role="tab" aria-controls="guide" aria-selected="false">GUIDE SECTION</button>
                        </li>
                    </ul>
                </div> 
                    <p>&nbsp;</p>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade active show" id="scout" role="tabpanel" aria-labelledby="scout-tab">
                        <div class="row">
                            <div class="col-lg-12">
                               <section id="about_us_top" class="section_padding">
                                    <div class="container">
                                        <div class="row">
                                            <div class="section_heading_center" style="padding-bottom:7px;">
                                                <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">The Scout movement</h2>
                                                <p style="font-weight:bold;text-align:left;">The Scout sign is given by raising the right hand in level with the shoulder, palm to the front with three fingers stretched together and the thumb closing on the little finger.</p>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="about_us_left">
                                                    <p>The Scout Movement is a global youth development initiative founded by Lord Baden-Powell with the aim of building character, developing skills, and promoting citizenship.</p><br />
                                                    <h4>What We Aim For:</h4><br />
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td>Boys aged 10-17 can join the Scout section after completing the Pravesh test.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A Scout Troop comprises 12-32 Scouts, forming patrols led by Patrol Leaders.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>The troop operates under the guidance of a Scout Master, with support from Assistant Scout Masters.</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="slideshow-container scout-slides">
                                                    <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                     <div class="mySlides scout-slide fade">
                                                      <img src="assets/img/scouts_and_guides/scouts_3.webp" style="width:100%; border-radius: 12px;">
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
                                                <h2 style="color: #003e85;">Advancement of Scout</h2>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4 col-md-6">
                                                <a href="pravesh_scout_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/pravesh_scouts.webp">
                                                            <h4 style="color:#003f87;">PRAVESH</h4>
                                                            <span style="color:#003f87;">3 Months</span>
                                                            <p>The Scout Pravesh Badge is awarded to a Scout after they learn the Scout Promise, Law, and Motto, demonstrate basic Scout skills, and attend at least four troop meetings over three months.</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="scout_pratham_sopan_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/pratham_scouts.webp">
                                                            <h4 style="color:#003f87;">PRATHAM SOPAN</h4>
                                                            <span style="color:#003f87;">6 Months</span>
                                                            <p>Scouts earn the Pratham Sopan Badge by mastering basic knots, completing a first-aid activity, participating in camping and hiking, and performing community service.</p><br>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="scout_dwitiya_sopan_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/dwitiya_scouts.webp">
                                                            <h4 style="color:#003f87;">DWITIYA SOPAN</h4>
                                                            <span style="color:#003f87;">6 Months</span>
                                                            <p>This badge is given after a Scout demonstrates advanced camping skills, navigation using a compass, first aid for injuries, and engages in a leadership role in their patrol.</p><br>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <p>&nbsp;</p>
                                            <p>&nbsp;</p>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="scout_tritiya_sopan_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/tritiya_scouts.webp">
                                                            <h4 style="color:#003f87;">TRITIYA SOPAN</h4>
                                                            <span style="color:#003f87;">6 Months</span>
                                                            <p>To achieve this badge, Scouts must complete pioneering projects, cook meals outdoors, participate in a nature study, and prove proficiency in several specialized areas like mapping or signaling.</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="scout_rajya_puraskar_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/rajya_puraskar_scouts.webp">
                                                            <h4 style="color:#003f87;">RAJYA PURASKAR</h4>
                                                            <span style="color:#003f87;">9 Months</span>
                                                            <p>Awarded for comprehensive skills across the scouting program, including advanced first aid, overnight hikes or treks, and active participation in community service projects.</p><br>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                           <div class="col-lg-4 col-md-6">
                                                <a href="scout_rashtrapati_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/rastra_paraskar_scouts.webp">
                                                            <h4 style="color:#003f87;">RASHTRAPATI</h4>
                                                            <span style="color:#003f87;">12 Months</span>
                                                            <p>The highest badge for Scouts requires exceptional service, advanced knowledge of national heritage, global scouting, and leadership in large-scale activities.</p><br>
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
                                                    <h4 style="text-align:center;">THE SCOUT PROMISE </h4>
                                                    <p>&nbsp;</p>
                                                    “On my honour, I promise that I will do my best To do my duty to God* and my country, To help other people and To obey the Scout Law
                                                    <p>&nbsp;</p>
                                                    <h4 style="text-align:center;">MOTTO </h4>
                                                    <p>&nbsp;</p>
                                                    The Scout motto is “ Be Prepared”. This has to be achieved by being physically strong, mentally awake and morally straight.
                                                    
                                                    <p>&nbsp;</p>
                                                    <h4 style="text-align:center;">SIGN </h4>
                                                    <p>&nbsp;</p>
                                                    The Scout sign is given by raising the right hand in level with the shoulder, palm to the front with three fingers stretched together and the thumb closing on the little finger.
                                                    
                                                    <p>&nbsp;</p>
                                                    <h4 style="text-align:center;">SALUTE </h4>
                                                    <p>&nbsp;</p>
                                                    The Scout Salute is given by raising the right arm smartly to the level of the shoulder, palm to the front with three fingers stretched together, the first touching the forehead above the centre of right eye brow and thumb closing on the little finger. After salute the arm is smartly brought down. If a stick or thumb stick is carried, it must be passed to left hand or kept under left arm pit. When a staff is carried the salute is given with left forearm bent at right angle at elbow with three fingers open, thumb closing on the little finger palm down wards, the first finger touching the staff. When hands are occupied, the salute is given by eyes left or right as the case may be.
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
                                                                <p>6,00,000+ Scout & Guide</p>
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
                                                     <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/UgRlvT3zNZs?si=BGKDPeg5ckIwGB5-" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe><p>&nbsp;</p>
                                                    <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/cAwdQGtcPaA?si=KAryGTJFRGtgQZ_b" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                                </div>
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
                                                            <a href="#"><img src="assets/img/scouts_meet_up.webp" alt="img"></a>
                                                            <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                <h4><a href="#">Scout Meet Up</a></h4>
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
                                                            <a href="#"><img src="assets/img/scouts_meet_up_1.webp" alt="img"></a>
                                                            <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                <h4><a href="#">Scout Meet Up</a></h4>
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
                                                            <a href="#"><img src="assets/img/scouts_meet_up_2.webp" alt="img"></a>
                                                            <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                <h4><a href="#">Scout Meet Up</a></h4>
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
                    <div class="tab-pane fade" id="guide" role="tabpanel" aria-labelledby="guide-tab">
                        <div class="row">
                            <div class="col-lg-12">
                               <section id="about_us_top" class="section_padding">
                                    <div class="container">
                                        <div class="row">
                                            <div class="section_heading_center" style="padding-bottom:7px;">
                                                <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">The Guide movement</h2>
                                                <p style="font-weight:bold;text-align:left;">The Guide sign is given by raising the right hand in level with the shoulder, palm to the front with three fingers stretched together and the thumb closing on the little finger.</p>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="about_us_left">
                                                    <p>The Guide Movement is a global youth development initiative founded by Olave Baden-Powell, with the aim of building character, developing skills, and promoting citizenship.</p><br />
                                                    <h4>What We Aim For:</h4><br />
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td>The Guide Movement is part of the Bharat Scouts & Guides, focused on girls aged 10–17 years.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>It emphasizes character building, self-reliance, and service to others.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Guides are organized into companies, each divided into patrols led by Patrol Leaders.</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="slideshow-container guide-slides">
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_3.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_1.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_2.webp" style="width:100%; border-radius: 12px;">
                                                    </div>
                                                    
                                                    <div class="mySlides guide-slide fade">
                                                      <img src="assets/img/scouts_and_guides/guides_3.webp" style="width:100%; border-radius: 12px;">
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
                                                <h2 style="color: #003e85;">Advancement of Guide</h2>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4 col-md-6">
                                                <a href="pravesh_guides_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/pravesh_scouts.webp">
                                                            <h4 style="color:#003f87;">PRAVESH</h4>
                                                            <span style="color:#003f87;">3 Months</span>
                                                            <p>The Guide Pravesh Badge is awarded to a Scout after they learn the Guide Promise, Law, and Motto, demonstrate basic Guide skills, and attend at least four troop meetings over three months.</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="pratham_sopan_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/pratham_scouts.webp">
                                                            <h4 style="color:#003f87;">PRATHAM SOPAN</h4>
                                                            <span style="color:#003f87;">6 Months</span>
                                                            <p>Guide earn the Pratham Sopan Badge by mastering basic knots, completing a first-aid activity, participating in camping and hiking, and performing community service.</p><br>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="dwitiya_sopan_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/dwitiya_scouts.webp">
                                                            <h4 style="color:#003f87;">DWITIYA SOPAN</h4>
                                                            <span style="color:#003f87;">6 Months</span>
                                                            <p>This badge is given after a Guide demonstrates advanced camping skills, navigation using a compass, first aid for injuries, and engages in a leadership role in their patrol.</p><br>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <p>&nbsp;</p>
                                            <p>&nbsp;</p>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="tritiya_sopan_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/tritiya_scouts.webp">
                                                            <h4 style="color:#003f87;">TRITIYA SOPAN</h4>
                                                            <span style="color:#003f87;">6 Months</span>
                                                            <p>To achieve this badge, Guides must complete pioneering projects, cook meals outdoors, participate in a nature study, and prove proficiency in several specialized areas like mapping or signaling.</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="rajya_puraskar_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/rajya_puraskar_scouts.webp">
                                                            <h4 style="color:#003f87;">RAJYA PURASKAR</h4>
                                                            <span style="color:#003f87;">9 Months</span>
                                                            <p>Awarded for comprehensive skills across the scouting program, including advanced first aid, overnight hikes or treks, and active participation in community service projects.</p><br>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <a href="rashtrapati_details.php" style="text-decoration: none; color: inherit;">
                                                    <div class="all_review_box">
                                                        <div class="all_review_text">
                                                            <img src="assets/img/rastra_paraskar_guide.webp">
                                                            <h4 style="color:#003f87;">RASHTRAPATI</h4>
                                                            <span style="color:#003f87;">12 Months</span>
                                                            <p>The highest badge for Guide requires exceptional service, advanced knowledge of national heritage, global scouting, and leadership in large-scale activities.</p><br>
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
                                                    <h4 style="text-align:center;">THE GUIDE PROMISE </h4>
                                                    <p>&nbsp;</p>
                                                            “On my honour, I promise that I will do my best to do my duty to “God” and my country, to help other people and to obey the Guide law.” The word “Dharam” may be substituted for the word ‘God’ if so desired.
                                                            <p>&nbsp;</p>
                                                            <h4 style="text-align:center;">MOTTO </h4>
                                                            <p>&nbsp;</p>The Motto of the Guide is “Be prepared”. This has to be achieved by being physically strong, mentally awake and morally straight.
                                                            <p>&nbsp;</p>
                                                            <h4 style="text-align:center;">SIGN </h4>
                                                            <p>&nbsp;</p>
                                                            The Guide sign is given by raising the right hand in level with the shoulder, palm to the front with three fingers stretched together and the thumb closing on the little finger. 
                                                            <p>&nbsp;</p>
                                                            <h4 style="text-align:center;">SALUTE </h4>
                                                            <p>&nbsp;</p>
                                                             The Guide Salute is given by raising the right arm smartly to the level of the shoulder, palm to the front with three fingers stretched together, the first touching the forehead above the right eyebrow and thumb closing on the little finger. After salute the arm is smartly brought down. If a stick or thumb stick is carried, it must be passed to left hand or kept under left arm pit. When a staff is carried the salute is given with left forearm bent at right angle at elbow with three fingers open, thumb closing on the little finger palm downwards, the first finger touching the staff. When hands are occupied, the salute is given by eyes left or right as the case may be.</div>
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
                                                                <p>6,00,000+ Scout & Guide</p>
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
                                                     <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/UgRlvT3zNZs?si=BGKDPeg5ckIwGB5-" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe><p>&nbsp;</p>
                                                    <iframe width="100%" height="315" loading="lazy" src="https://www.youtube.com/embed/cAwdQGtcPaA?si=KAryGTJFRGtgQZ_b" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                                </div>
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
                                                            <a href="#"><img src="assets/img/guide_meet_up_1.webp" alt="img"></a>
                                                            <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                <h4><a href="#">Guide Meet Up</a></h4>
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
                                                            <a href="#"><img src="assets/img/guide_meet_up_2.webp" alt="img"></a>
                                                            <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                <h4><a href="#">Guide Meet Up</a></h4>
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
                                                            <a href="#"><img src="assets/img/guide_meet_up.webp" alt="img"></a>
                                                            <div class="top_destinations_box_content" style="background: rgb(32 54 100 / 70%);">
                                                                <h4><a href="#">Guide Meet Up</a></h4>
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
        document.querySelector('#scout-tab').addEventListener('click', () => {
        slideIndex = 0;
        showSlides('.scout-slide');
        });
        
        document.querySelector('#guide-tab').addEventListener('click', () => {
        slideIndex = 0;
        showSlides('.guide-slide');
        });
        
        // Default to CUB on page load
        showSlides('.scout-slide');

    </script> 
</body>
</html>