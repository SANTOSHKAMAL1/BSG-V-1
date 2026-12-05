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
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">Publication</h2>
                        <p style="font-weight:bold;text-align:left;">Publications of Bharath Scouts & Guides Karnataka</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/October_Inner_Page_2025.pdf" target="_blank">
                            <img src="assets/img/october_inner_page.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    From October 9 to 23, 2025, the State-level Rover and Ranger service camp was successfully held at Shri Hassanamba Darshana in Hassan, in which Rangers participated.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/September_Inner_Page.pdf" target="_blank">
                            <img src="assets/img/September_2025.avif" alt="PDF" />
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
                        <a href="assets/August_Inner_Page.pdf" target="_blank">
                            <img src="assets/img/august_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    On August 15, 2025, as part of the 79th Independence Day celebrations held at Manekshaw Parade Ground in Bengaluru.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/11_July_2025.pdf" target="_blank">
                            <img src="assets/img/july_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    On 22nd July 2025, at the programme held in Rashtrapati Bhavan’s Godavari Hall, New Delhi, the Hon’ble President of India, Smt. Droupadi Murmu…
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/10_June_2025.pdf" target="_blank">
                            <img src="assets/img/june_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    The June 2025 edition of Karnataka Scout & Guide features state-level programs, achievements, and inspiring stories of Scouts and Guides.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/May_Inner_Page_2025.pdf" target="_blank">
                            <img src="assets/img/may_inner_page.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    From May 9 to 11, the State-level Rover and Ranger camp was held at Kukke Shri Subrahmanya Mahavidyalaya, Subrahmanya, in Dakshina Kannada district. It was inaugurated by the State Chief Commissioner, Shri PGR Sindhia.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/08_April_2025.pdf" target="_blank">
                            <img src="assets/img/april_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    April 2025 edition of Karnataka Scout and Guide showcases events, achievements, and inspiring activities from across the state.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/07_March_2025.pdf" target="_blank">
                            <img src="assets/img/march_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    The March 2025 edition of Karnataka Scout & Guide highlights the State Awards Ceremony held at Vidhana Soudha, Bengaluru. This issue celebrates the achievements and contributions of Scouts, Guides, and leaders across Karnataka.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/06_February_2025.pdf" target="_blank">
                            <img src="assets/img/february_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    The February 2025 edition of Karnataka Scout & Guide celebrates inspiring activities, achievements, and leadership across the movement.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
               <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/05_January _2025.pdf" target="_blank">
                            <img src="assets/img/january_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    The January 2025 edition of Karnataka Scout & Guide showcases inspiring activities, achievements, and leadership initiatives. A must-read for all Scouts, Guides, leaders, and supporters.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/04_December_2024.pdf" target="_blank">
                            <img src="assets/img/December_2024.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Remembering Dr. Manmohan Singh, former Prime Minister of India, for his remarkable leadership and service to the nation.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/03_November_2024.pdf" target="_blank">
                            <img src="assets/img/November_2024.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Paying tribute to a great leader whose life was dedicated to service and guidance.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <p>&nbsp;</p>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/02_October_2024.pdf" target="_blank">
                            <img src="assets/img/October_2024.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Celebrating the spirit of unity and teamwork at the Karnataka State Scouts and Guides camp.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/01_September_2024.pdf" target="_blank">
                            <img src="assets/img/september_2025.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Mahatma Gandhi’s life continues to inspire the values of truth, non-violence, and selfless service. His principles remain a guiding light for Scouts and Guides across the nation.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/December January 26.pdf" target="_blank">
                            <img src="assets/img/dec_jan.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Mahatma Gandhi’s life continues to inspire the values of truth, non-violence, and selfless service. His principles remain a guiding light for Scouts and Guides across the nation.
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="publication-card">
                        <a href="assets/November Inner Page.pdf" target="_blank">
                            <img src="assets/img/nov_inner_page.avif" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    Mahatma Gandhi’s life continues to inspire the values of truth, non-violence, and selfless service. His principles remain a guiding light for Scouts and Guides across the nation.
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