<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?> 
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
</head>

<style>
    .glightbox-container .ginner-container img,
    .glightbox-container .gslide-media img {
      border: 5px solid #fff;
      border-radius: 12px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.6);
      max-height: 85vh;
      object-fit: contain;
    }
    
    .glightbox-container .gslide-media {
      position: relative !important;
      display: inline-block;
    }
    
    .glightbox-clean .gbtn,
    .glightbox-modern .gbtn {
      background: rgba(0, 0, 0, 0.45);
      color: #fff !important;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.3s ease;
      position: absolute !important;
      z-index: 9999;
    }
    .glightbox-clean .gbtn:hover,
    .glightbox-modern .gbtn:hover {
      background: rgba(0, 0, 0, 0.75);
    }
    
    .glightbox-clean .gclose,
    .glightbox-modern .gclose {
      top: 15px !important;
      right: 15px !important;
    }
    
    .glightbox-clean .gnext,
    .glightbox-modern .gnext,
    .glightbox-clean .gprev,
    .glightbox-modern .gprev {
      top: 50% !important;
      transform: translateY(-50%);
      font-size: 22px;
      opacity: 0.9;
    }
    
    .glightbox-clean .gnext,
    .glightbox-modern .gnext {
      right: 25px !important;
    }
    .glightbox-clean .gprev,
    .glightbox-modern .gprev {
      left: 25px !important;
    }
    
    .glightbox-container .gslide-image img {
      transition: transform 0.3s ease-in-out;
    }
    .glightbox-container .gslide-image:hover img {
      transform: scale(1.02);
    }
</style>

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
                        <p style="font-weight:bold;text-align:left;">National Headquarters, is conducting three special and innovative national initiatives at the Scout-Guide Kannada Bhawan, Moodabidri, Dakshina Kannada, Karnataka, from 25th to 29th October 2025.</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>251 participants from 12 State Associations (Andhra Pradesh, Eastern Railway, Karnataka, Kerala, Madhya Pradesh, N.F. Railway, Odisha, Rajasthan, S.E. Railway, Tamil Nadu, Telangana, and West Bengal) are taking part in the following three events:</p>
                        <p>1. National Level Training on STEM</p> 
                        <p>2. National Level Robotics and AI Workshop</p>
                        <p>3. National Level Youth Entrepreneurship Programme</p>
                        <p>The Opening Ceremony was graced by Prof. P. L. Dharma, Hon’ble Vice Chancellor of Mangalore University; Shri P. G. R. Sindhia, State Chief Commissioner of the Karnataka State Bharat Scouts and Guides,</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_28.avif" style="border-radius: 10px;width:100%;">
                    </div>
                </div>
            </div>
           <!-- <p>&nbsp;</p>
            <div class="row">
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_25.avif" style="border-radius: 10px;width:100%;">
                    </div>
                </div>-->
                <div class="col-lg-12">
                    <div class="about_us_left">
                        <p>Secretary General - President in Council, Bharat Scouts and Guides, India, and former Minister of Karnataka; Shri Vivek Alva, Visionary Educationist, Youth Mentor, and Nation Builder, Trustee of Alva’s Education Foundation—an institution synonymous with academic excellence, skill development, and holistic student empowerment; Shri Krishnaswamy R., Former Director of the Bharat Scouts and Guides; and other distinguished dignitaries.</p>
                   </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="about_us_top" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_heading_center" style="padding-bottom:0px !important;"></div>
                </div>

                <div class="d-flex justify-content-center flex-wrap glightbox-gallery">
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_27.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_29.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_30.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_31.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_32.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_33.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_34.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_35.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include_once "includes/footer.php"; ?>
    
    <!-- Common JS -->
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.bundle.js"></script>
    <script src="assets/js/jquery.meanmenu.js"></script>
    <script src="assets/js/nouislider.min.js"></script>
    <script src="assets/js/wNumb.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/add-form.js"></script>
    <script src="assets/js/form-dropdown.js"></script>
    <!-- ✅ GLightbox JS -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const lightbox = GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                zoomable: true,
                openEffect: 'zoom',
                closeEffect: 'fade',
                slideEffect: 'slide'
            });
        });
    </script>

</body>
</html>
