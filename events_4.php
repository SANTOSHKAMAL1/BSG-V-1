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
                        <p style="font-weight:bold;text-align:left;">Messengers of Peace (MoP) Star Award 2023 Presentation Ceremony</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>held at Moodbidri, Dakshina Kannada on 26 October 2025 The Messengers of Peace (MoP) Star Award 2023 Presentation Ceremony was held at the Scout Guide Bhawan, Moodbidri, on 26th October 2025 at 11:30 am which bringing together 24 Awardees from across Nation to celebrate their outstanding contributions to peace-building and community development through Scouting and Guiding.</p>
                        <p>Shri P. G. R. Sindhia, State Chief Commissioner, Karnataka State Bharat Scouts and Guides, and former Minister, Government of Karnataka, grace the occasion as the Chief Guest and motivated the young change makers to contribute in the nation building through community services. Shri Madhusudan Avala, 
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_24.avif" style="border-radius: 10px;width:100%;">
                    </div>
                </div>
            </div>
            <p>&nbsp;</p>
            <div class="row">
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_25.avif" style="border-radius: 10px;width:100%;">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>Additional International Commissioner (Scout); BSG, Shri Krishnaswamy R, former Director, BSG; Shri Analendra Sarma, Assistant Director (Youth Programme); and Shri Prabhakar Batt, State Organising Commissioner (Scouts), Karnataka State, along with District Office bearers from the Dakshina Kannada District Association present in the ceremony.</p>
                        <p>Out of the 48 awardees from various states across India, 21 Individual recipients and three States representatives were present to receive the Messengers of Peace Star Award. The event served as an inspiring platform to recognize and celebrate the continued efforts of Scouts and Guides in promoting peace, harmony, and sustainable community action, truly embodying the spirit of the Messengers of Peace initiative. #bsgindia #mop #mopindia #MessengerOfPeace</p>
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
    

</body>
</html>
