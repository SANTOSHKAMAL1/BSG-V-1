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
.publication-card {
    box-shadow: 0 0 10px #cfcfcf;
    border-radius: 10px;
    overflow: hidden;
    position: relative;
}

.publication-card img {
    width: 100%;
    display: block;
    transition: transform 0.3s ease-in-out;
}

.publication-card:hover img {
    transform: scale(1.05); /* zoom effect (optional) */
}

.publication-content {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 15px;
    background: rgba(0, 0, 0, 0.7);
    color: #fff;
    opacity: 0;
    transition: opacity 0.4s ease-in-out;
}

.publication-card:hover .publication-content {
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
    <p>&nbsp;</p>
     <section id="top_testinations">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;">
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">Events</h2>
                        <p style="font-weight:bold;text-align:left;">Events of Bharath Scouts & Guides Karnataka</p> 
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_13.php" target="_blank">
                            <img src="assets/img/events/june/event_13.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Monthly Report – June 2026
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_12.php" target="_blank">
                            <img src="assets/img/events/may/event_12.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Monthly Report – May 2026
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_8.php" target="_blank">
                            <img src="assets/img/events/events_8.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    One-Day Workshop on Establishment of Bharat Scouts & Guides Units at VTU
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_7.php" target="_blank">
                            <img src="assets/img/hwb_holders_meet.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    State Level Himalayan Wood Badge Holders Meet – 2026
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_6.php" target="_blank">
                            <img src="assets/img/event_jumborette.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    The bharath scouts and guides karnataka 29th state jumborette 27-12-2025 to 1-1-2026
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_1.php" target="_blank">
                            <img src="assets/img/events.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Hon'ble Governor appreciation felicitation function was organised by The Bharat Scouts and Guides, Karnataka at Raj Bhavan, Bengaluru, on 26th September 2025 at 11.00 AM
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_2.php" target="_blank">
                            <img src="assets/img/events_17.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Foundation Stone Laying Ceremony of A.M. Ningegowda Memorial Scouts and Guides District Training Centre Building Complex
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_3.php" target="_blank">
                            <img src="assets/img/events_19.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    State-Level HWB (Scout Wing & Guide Wing) Training Course. Course Report – 2025
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="coming_soon.php" target="_blank">
                            <img src="assets/img/events_18.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    The 45th State-level Cub Bulbul Utsav was grandly held at Anandatirtha Vidyalaya in Pajaka, Udupi district.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_4.php" target="_blank">
                            <img src="assets/img/events_23.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Messengers of Peace (MoP) Star Award 2023 Presentation Ceremony
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="events_5.php" target="_blank">
                            <img src="assets/img/events_26.avif" alt="Events" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    The Bharat Scouts and Guides, National Headquarters, is conducting three special and innovative national initiatives at the Scout-Guide Kannada Bhawan, Moodabidri, Dakshina Kannada, Karnataka, from 25th to 29th October 2025.
                                </h5>
                            </div>
                        </a>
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