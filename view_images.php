<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
    $category_master_id = $_REQUEST['category_master_id'];
	$fetchGalleryObj = new User();
	$fetchGallery = $fetchGalleryObj->fetchGalleryBYCategoryID($category_master_id);
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?>
   <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
   <style>
    .gallery-container {
        margin-top: 20px;
    }
    
    /* CARD */
    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        cursor: pointer;
    }
    
    /* IMAGE */
    .gallery-item img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 12px;
        transition: transform 0.4s ease;
    }
    
    /* HOVER ZOOM */
    .gallery-item:hover img {
        transform: scale(1.1);
    }
    
    /* OVERLAY */
    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.5);
        opacity: 0;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* SHOW OVERLAY */
    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }
    
    /* ICON */
    .gallery-overlay span {
        color: #fff;
        font-size: 20px;
        background: rgba(255,255,255,0.2);
        padding: 10px 14px;
        border-radius: 50%;
    }
    
    /* GRID FIX */
    .row.gallery-container > div {
        margin-bottom: 20px;
    }
    .zoom-icon {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Position close button clearly at top */
    .lb-data .lb-close {
        position: fixed;
        /*top: 20px;
        right: 25px;*/
        top:40px;
        right:300px;
        width: 40px;
        height: 40px;
        background: rgba(0,0,0,0.6);
        border-radius: 50%;
        opacity: 1 !important;
    }
    
    /* Make "X" visible */
    .lb-data .lb-close:after {
        content: "✕";
        color: #fff;
        font-size: 22px;
        position: absolute;
        top: 5px;
        left: 12px;
    }
    
    /* Hide default background image */
    .lb-close {
        background: none !important;
    }
    .gallery-card {
        text-align: center;
    }
    
    /* Title */
    .gallery-title {
        margin-top: 10px;
        font-size: 15px;
        font-weight: 600;
        color: #333;
        padding: 0 8px;
    
        /* prevent layout break */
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
                        <h2 style="color:#164b88; text-align:center; padding-bottom:0px !important;"><?php echo $fetchGallery[0]['category_name'];?></h2>
                        <p style="font-weight:bold;text-align:center;">The Bharath Scouts and Guides Karnataka</p>
                    </div>
                </div>
                <div class="row gallery-container">
                <?php foreach($fetchGallery as $records){ 
                    $img = !empty($records['image_path']) ? $records['image_path'] : 'default-bsg.jpg';
                ?>
                
                    <div class="col-lg-3 col-md-4 col-sm-6">
                
                        <div class="gallery-card">
                
                            <!-- IMAGE -->
                            <div class="gallery-item">
                                
                                <a href="app/gallery/<?php echo $img; ?>" 
                                   data-lightbox="gallery" 
                                   data-title="<?php echo htmlspecialchars($records['name']); ?>">
                
                                    <img src="app/gallery/<?php echo $img; ?>" 
                                         alt="<?php echo htmlspecialchars($records['name']); ?>">
                
                                    <div class="gallery-overlay">
                                        <span class="zoom-icon">
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                                <circle cx="11" cy="11" r="7" stroke="white" stroke-width="2"/>
                                                <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                    </div>
                
                                </a>
                
                            </div>
                
                            <!-- ✅ TITLE BELOW -->
                            <h5 class="gallery-title" 
                                title="<?php echo htmlspecialchars($records['name']); ?>">
                                <?php echo htmlspecialchars($records['name']); ?>
                            </h5>
                
                        </div>
                
                    </div>
                
                <?php } ?>
                
                </div>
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
    <script>
    lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true,
      'showImageNumberLabel': false,
      'disableScrolling': true
    });
    </script>
</body>
</html>
