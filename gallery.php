<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
    
	$fetchGalleryObj = new User();
	$fetchGalleryBYCategory = $fetchGalleryObj->fetchGalleryBYCategory();
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
    <style>
    .gallery-card {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .gallery-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    /* IMAGE WRAPPER */
    .gallery-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 200px;
    }
    
    /* IMAGE */
    .gallery-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    /* ZOOM EFFECT */
    .gallery-card:hover img {
        transform: scale(1.1);
    }
    
    /* OVERLAY */
    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgb(29 62 171), transparent);
        opacity: 0;
        transition: 0.3s;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 10px;
    }
    
    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }
    
    /* OVERLAY TEXT */
    .gallery-overlay span {
        color: #fff;
        font-size: 14px;
        background: rgba(255,255,255,0.2);
        padding: 5px 10px;
        border-radius: 20px;
    }
    
    /* TITLE */
    .gallery-title {
        text-align: center;
        padding: 12px;
        font-size: 15px;
        font-weight: 600;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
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
    <!-- Gallery Section -->
    <section id="about_us_top" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_heading_center" style="padding-bottom:0px !important;">
                        <h2 style="color:#164b88; text-align:center; padding-bottom:0px !important;">Gallery</h2>
                        <p style="font-weight:bold;text-align:center;">The Bharath Scouts and Guides Karnataka</p>
                    </div>
                </div>
                <?php foreach($fetchGalleryBYCategory as $records){ ?>
                    <div class="col-md-3 mb-4">
                        <div class="gallery-card">
                
                            <div class="gallery-img-wrapper">
                                <a href="view_images.php?category_master_id=<?php echo $records['category_master_id'];?>" target="_blank">
                                    <img src="assets/img/default_logo.jpg" alt="">
                                    
                                    <div class="gallery-overlay">
                                        <span>View Image</span>
                                    </div>
                                </a>
                            </div>
                
                            <h5 class="gallery-title" 
                                title="<?php echo htmlspecialchars($records['category_name']); ?>">
                                <?php echo htmlspecialchars($records['category_name']); ?>
                            </h5>
                
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include_once "includes/footer.php"; ?>

    <!-- JS Libraries -->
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
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
</body>
</html>
