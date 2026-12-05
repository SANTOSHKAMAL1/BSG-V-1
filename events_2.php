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
                        <p style="font-weight:bold;text-align:left;">Foundation Stone Laying Ceremony of A.M. Ningegowda</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>Foundation Stone Laying Ceremony of A.M. Ningegowda Memorial Scouts and Guides District Training Centre Building Complex</p>
                        <p>The Foundation Stone Laying Ceremony of the A.M. Ningegowda Memorial Scouts and Guides District Training Centre Building Complex of The Bharat Scouts and Guides, Chikkamagaluru District Association was held with great enthusiasm and devotion</p>
                        <p>Shri P. G. R. Sindhia, State Chief Commissioner, The Bharat Scouts and Guides, Karnataka, graced the occasion as the Chief Guest, performed the Shilanyas (foundation stone laying) and conveyed his best wishes.<br></p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_15.avif" style="border-radius: 10px;width:100%;">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="about_us_left">
                        <p>The ceremony was inaugurated by Shri H. D. Thammaiah, Hon’ble MLA, Chikkamagaluru Constituency. Shri S. L. Bhojegowda, Hon’ble Member of the Legislative Council, participated as the Guest of Honour and addressed the gathering.</p>
                    </div>
                </div>
            </div>
            <p>&nbsp;</p>
            <div class="row">
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_16.avif" style="border-radius: 10px;width:100%;">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>Other distinguished guests included Shri M. C. Shivananda Swamy, President, District Guarantee Implementation Committee, Chikkamagaluru; Shri Roshan R., General Manager, CSR & BIA, Toyota Company; and Shri Eshwar Babu Sopp, Manager, CSR, Toyota Company. They extended their good wishes and spoke on the occasion.</p>
                        <p>Shri A. N. Mahesh, Vice President, The Bharat Scouts and Guides, Karnataka State Association, delivered the introductory address.</p>
                        <p>The function was presided over by Shri M. N. Shadakshari, District Chief Commissioner. Smt. D. S. Mamatha, District Guide Commissioner, extended a warm welcome to the guests, and Smt. M. V. Prathima, District Training Commissioner, compered the programme.</p>
                   </div>
                </div>
                <div class="col-lg-12">
                    <div class="about_us_left">
                        <p>Shri Sharath Krishnamurthy, Smt. Savitha, Shri L. T. Lokesh, and Shri M. Prabhakara Bhat were also present on the occasion.</p>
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
