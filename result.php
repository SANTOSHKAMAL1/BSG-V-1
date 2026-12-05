<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
	
	$unique_id = $_REQUEST['unique_id'];
	$fetchResultsObj = new User();
	if($unique_id != ''){
	    $fetchResultMasterBYUniqueID = $fetchResultsObj->fetchResultMasterBYUniqueID($unique_id);  
	}
	
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?> 
	<style>
	  .form-group {
		  position: relative;
		  min-height: 3.5em;
		}
		
		input.form-control {
		  height: 3em;
		  position: absolute;
		  top: 0;
		  left: 0;
		  background:#FFF;
		  border:1px solid #464444
		}

		label.form-control-label {
		  position: absolute;
		  font-size: 10px;
			top: -5px;
			left: 20px;
			font-weight: 600;
			background: #FFF;
			text-transform: uppercase;
			padding: 0 10px 0 10px;
		}
		.select{
			height: 40px;
			margin-bottom: 10px;
			border: 1px solid #CCC;
			width: auto;
			padding: 0.375rem 0.75rem;
			
		}
		.navbar-area.is-sticky{
			position: absolute;
		}
		
		.suggestion-item{
		    padding: 7px 13px;
            height: 32px;
            font-size: 14px;
            background: #fff;
            
		}

        .gsc-control-cse{
            background-color: transparent !important;
            border: none !important;
            padding: 0px !important;
        }
        table.gsc-search-box{
            margin-bottom: 0px !important;
        }
        .gsc-input{
            font-size:9px !important;
        }
        table.gsc-search-box td.gsc-input{
            padding-right: 0px !important;
        }
        form.gsc-search-box{s
            margin-bottom:0px !important;
        }
        .gsc-search-button-v2{
            padding: 6px 7px !important;
        }
        
        .icon-box-tabs .nav-pills > li .active {
            border-left: 5px solid #ff6c3a;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .icon-box-tabs .nav > li > a {
            padding: 10px 15px;
        }

        .marquee {
            width: 100%;
            margin: 0 auto;
            overflow: hidden;
            white-space: nowrap;
            box-sizing: border-box;
            animation: marquee 40s linear infinite;
        }

        .marquee:hover {
            animation-play-state: paused
        }
    </style>
</head>
<body style="background-image:none !important; background:#fff !important;">
    <?php include_once "includes/header.php"; ?>
    <section id="home_two_banner">
		<div class="home_two_banner_slider_wrapper owl-carousel owl-theme">
            <div class="banner_two_slider_item fadeInUp" data-wow-duration="2s">
               <img src="assets/img/section_banner_general.webp" width="100%" />
            </div>
        </div>
    </section>
	

    <!-- imagination Area -->
    <section id="go_beyond_area" class="section_padding_top" style="padding-bottom:0px !important;padding-top:30px !important;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <p style="text-align:center;font-weight: 500; color: #000; font-size: 14px;">Please check your result by entering your ID.</p>
				</div>
                <div class="col-lg-12">
                    <div class="theme_search_form_area" style="box-shadow: none; padding-left:10px; padding-right:10px;padding-top: 0px;">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade active show" id="flights" role="tabpanel" aria-labelledby="flights-tab">
                                <form action="result.php" id="uploadForm" method="get">
                                    <div class="row" style="padding:20px !important;">
                                        
                                        <div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                            <div class="form-group">
                                                <input type="text" 
                                                       name="unique_id" 
                                                       id="unique_id"
                                                       class="form-control" 
                                                       placeholder="Enter your ID" 
                                                       style="font-size:13px;padding:23px;color:#000;" 
                                                       required>
                                
                                                <label class="form-control-label" for="unique_id">
                                                    Enter your ID
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                            <div class="form-group quantity">
                                                <input type="submit" 
                                                       value="Submit" 
                                                       class="btn btn_theme btn_md" style="width: 100%;padding: 11px;">
                                            </div>
                                        </div>
                                    <?php if(count($fetchResultMasterBYUniqueID) > 0){?>
                                       <div class="col-lg-6">
                                            <?php if($fetchResultMasterBYUniqueID[0]['remarks'] == 'QUALIFIED'){ ?>
                                                <p class="btn btn_theme btn_md" style="width: 100%;padding: 11px;background:green;color:#fff;padding: 11px 0;font-size: 15px;">
                                                Congratulations! You have qualified for the Rajyapuraskar Award. 
                                         
                                                </p>
                                            <?php } else { ?>
                                                <p class="btn btn_theme btn_md" style="width: 100%;padding: 11px;background:red;color:#fff;">
                                                    Not Qualified. Please try again next time.
                                                </p>
                                            <?php } ?>
                                        </div>
                                        <div class="col-lg-12">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th colspan="3" style="text-align: center;background: #414575;color: #fff;">STUDENT ID : <?php echo $fetchResultMasterBYUniqueID[0]['unique_id'];?></th>
                                                </tr>
                                                <tr>
                                                    <td>DISTRICT : <?php echo $fetchResultMasterBYUniqueID[0]['district'];?></td>
                                                    <td>BSG UID : <?php echo $fetchResultMasterBYUniqueID[0]['bsg_uid'];?></td>
                                                    <td>APPLICANT NAME : <?php echo $fetchResultMasterBYUniqueID[0]['applicant_name'];?></td>
                                                </tr>
                                                <tr>
                                                    <td>FATHER NAME : <?php echo $fetchResultMasterBYUniqueID[0]['father_name'];?></td>
                                                    <td>MOTHER NAME : <?php echo $fetchResultMasterBYUniqueID[0]['mother_name'];?></td>
                                                    <td>SECTION : <?php echo $fetchResultMasterBYUniqueID[0]['section'];?></td>
                                                </tr>
                                                <tr>
                                                    <td>COLLEGE NAME : <?php echo $fetchResultMasterBYUniqueID[0]['college_name'];?></td>
                                                    <td>DOB : <?php echo $fetchResultMasterBYUniqueID[0]['dob'];?></td>
                                                    <td>REMARKS : <?php echo $fetchResultMasterBYUniqueID[0]['remarks'];?></td>
                                                </tr>
                                            </table>
                                        </div>
                                    <?php } ?>
                                    </div>
                                </form>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include_once "includes/footer.php"; ?>
    
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap js -->
    <script src="assets/js/bootstrap.bundle.js"></script>
    <!-- Meanu js -->
    <script src="assets/js/jquery.meanmenu.js"></script>
    <!-- owl carousel js -->
    <script src="assets/js/owl.carousel.min.js"></script>
    <!-- wow.js -->
    <script src="assets/js/wow.min.js"></script>
    <!-- Custom js -->
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/add-form.js"></script>
    <script src="assets/js/form-dropdown.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>