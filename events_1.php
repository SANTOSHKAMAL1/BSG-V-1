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
                        <p style="font-weight:bold;text-align:left;">Governor Appreciation Felicitation Function</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>The Bharat Scouts and Guides, Karnataka, organized a Governor Appreciation Felicitation Function at Raj Bhavan, Bengaluru, on 26th September 2025 at 11:00 AM, chaired by Hon’ble Governor Dr. Thawarchand Gehlot.</p>
                        <p>On this occasion, the Honorable Governor felicitated District Chief Commissioners, District Secretaries, and all Leader Trainers of The Bharat Scouts and Guides, Karnataka.</p>
                        <p>The official website of The Bharat Scouts and Guides, Karnataka, was also launched by Dr. Krishna Kumar Khandelwal, Chief National Commissioner of The Bharat Scouts and Guides, India, who addressed the gathering.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_1.webp" style="border-radius: 10px;width:100%;">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="about_us_left">
                        <p>In his address, the Honorable Governor appreciated the community service initiatives, the sacrifice, and the dedicated work of the office bearers of The Bharat Scouts and Guides, and also acknowledged the Government’s efforts in supporting the Scouts and Guides Movement.</p>
                    </div>
                </div>
            </div>
            <p>&nbsp;</p>
            <div class="row">
                <div class="col-lg-4">
                    <div class="about_us_right">
                        <img src="assets/img/events_2.webp" style="border-radius: 10px;width:100%;">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>The function was graced by Sri P.G.R. Sindhia, Ex-Minister and State Chief Commissioner, along with Sri K. B. Shanmukhappa (Vice President), Sri M. A. Khalid (State Commissioner, Scouts), Smt. Geetha Nataraj (State Commissioner, Guides), Dr. Mohan Alva (Chairman, Alva’s Education Trust), and Sri Thrilok Chandra (Commissioner of School Education).</p>
                   </div>
                </div>
            </div>
        </div>
    </section>

    <p>&nbsp;</p>

    <!-- ✅ Modern Gallery with Zoom & Navigation -->
    <section id="about_us_top" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_heading_center" style="padding-bottom:0px !important;"></div>
                </div>

                <div class="d-flex justify-content-center flex-wrap glightbox-gallery">
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_3.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_4.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_5.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_6.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_9.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_10.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_8.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_7.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_11.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_12.avif" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/events_13.avif" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/events_14.avif" class="img-fluid" alt="Gallery">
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
