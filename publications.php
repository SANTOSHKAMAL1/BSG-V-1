<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
	
	$fetchPublicationyObj = new User();
	$fetchPublicationsDistinct = $fetchPublicationyObj->fetchPublicationsDistinct();
	$current_year = $_GET['year'];
	if($current_year != ''){
	    $current = $_GET['year'];
	}else{
	    $current = date('Y'); 
	}
	
	$fetchPublications = $fetchPublicationyObj->fetchPublicationsByYear($current);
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
               <?php 
                    
                    
                    foreach($fetchPublicationsDistinct as $records){ 
                        $year = $records['year'];
                        $bg_color = ($current_year == $year) ? '#1e3b77' : 'green';
                    ?>
                        <div class="col-lg-3 mb-2">
                            <a 
                                href="publications.php?year=<?php echo $year; ?>" 
                                class="btn btn_theme btn_md"
                                style="width:100%; background:<?php echo $bg_color; ?>;"
                            >
                                <?php echo $year; ?>
                            </a>
                        </div>
                <?php } ?>
               <div class="clearfix"></div>
                <p>&nbsp;</p> 
            <?php
            foreach($fetchPublications as $records1){?>
                <div class="col-lg-3" style="margin-bottom: 10px;">
                    <div class="publication-card">
                        <a href="app/publications/<?php echo $records1['document_path'];?>" target="_blank">
                            <img src="app/publications/<?php echo $records1['image_path'];?>" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    <?php echo date('F Y', strtotime($records1['date'])); ?>
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
            <?php } ?>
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