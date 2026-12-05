<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
	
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
    
    <!-- Banner Area -->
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
                    <p style="text-align:center;font-weight: 500; color: #000; font-size: 14px;">This is only for Young People of Age 5 to 30 Years of age who are CUB /BULBUL /SCOUT /GUIDE /ROVER /RANGER of the Bharat Scouts and Guides Karnataka. This registration is for both existing members and who wish to join new to Scouting.</p>
				</div>
				<center>
					<?php if (isset($_REQUEST['auth'])): ?>
                        <?php if ($_REQUEST['auth'] === 'f'): ?>
                            <div style="color:red; text-align:center; font-weight:500;">
                                Oops! There was an error while adding the member. Please contact technical support.
                            </div>
                        <?php elseif ($_REQUEST['auth'] === 'd'): ?>
                            <div style="color:blue; text-align:center; font-weight:500;">
                                Duplicate mobile number. This number is already registered. Please use a different mobile number.
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

				</center>
                <div class="col-lg-12">
                    <div class="theme_search_form_area" style="box-shadow: none; padding-left:10px; padding-right:10px;">
                        <center>
                            <div class="theme_search_form_tabbtn">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="flights-tab" data-bs-toggle="tab" data-bs-target="#flights" type="button" role="tab" aria-controls="flights" aria-selected="true"><i class="fas fa-globe"></i> Existing member of BSG Karnataka</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="tours-tab" data-bs-toggle="tab" data-bs-target="#tours" type="button" role="tab" aria-controls="tours" aria-selected="false"><i class="fas fa-archway"></i> Like to Join as New of BSG Karnataka</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="unit-leader" data-bs-toggle="tab" data-bs-target="#unit" type="button" role="tab" aria-controls="unit" aria-selected="false"><i class="fas fa-archway"></i>Unit Leader Registration</button>
                                    </li>
                                </ul>
                            </div>
                        </center>
                        <p>&nbsp;</p>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade active show" id="flights" role="tabpanel" aria-labelledby="flights-tab">
                                <form action="app/scouts_guides_actions_file/scouts_guides_user_action.php?f=addExistingMember"  id="uploadForm" method="POST" enctype="multipart/form-data">
        			                <div class="row" style="padding:20px !important;">
                            			<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                            			    <div class="form-group quantity">
                        						<label class="form-control-label" for="phone_number">District - Region</label>
                        						<?php
                        						    $fetchDistrictAssociationObj = new User();
        	                                    	$fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociation();
                        						?>
                        						<select name="district_association" id="district_association" class="form-control district_association" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                    <option value="" >Select District - Region</option>
                                                    <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                        <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                    <?php } ?>
                                                </select>
                        					</div>
                            			</div>
                            			<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                            			    <div class="form-group quantity">
                        						<label class="form-control-label" for="phone_number">Local Association</label>
                        						<select name="local_association_master_id" id="local_association_master_id" class="form-control local_association_master_id" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                        						    <option value="">Select Local Association</option>
                                                    
                                                </select>
                        					</div>
                            			</div>
                            			<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group">
                        						<input type="date" name="doj" class="form-control" style="font-size:13px;padding:23px;color:#9E9E9E;" required>
                        						<label class="form-control-label" for="phone_number">Date of Joining in Scouts / Guides Movement</label>
                        					</div>
                        				</div>
                        				<p>&nbsp;</p>
                            			<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group">
                        						<input type="text" name="member_name" class="form-control" placeholder="Name" style="font-size:13px;padding:23px;color:#9E9E9E;" required>
                        						<label class="form-control-label" for="phone_number">Name</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group">
                        						<input type="text" name="father_name" placeholder="Father Name" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input">
                        						<label class="form-control-label" for="phone_number">Father Name</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group">
                        						<input type="text" name="mother_name" placeholder="Mother Name" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input">
                        						<label class="form-control-label" for="phone_number">Mother Name</label>
                        					</div>
                        				</div>
                        				 <div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                            <div class="form-group quantity">
                                                <input type="number" id="mobile_number" placeholder="Mobile Number" style="font-size:13px;padding:23px;color:#9E9E9E;"  name="mobile_number" class="form-control bg_input" required>
                                                <label class="form-control-label" for="mobile_number">Mobile Number</label>
                                            </div>
                                        </div>
                            			<p>&nbsp;</p>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                            <div class="form-group quantity">
                                                <input type="number" id="whatsup_number" name="whatsup_number" placeholder="What'sUp Number" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input" required>
                                                <label class="form-control-label" for="whatsup_number">What'sUp Number</label>
                                            </div>
                                        </div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<input type="text" name="email_id" placeholder="Email ID" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input">
                        						<label class="form-control-label" for="email_id">Email ID</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="email_id">Are you Attached to *</label>
                        						<select name="group_type" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                    <option value="">Select Group Type</option>
                                                    <option value="Your School Group">Your School Group</option>
                                                    <option value="Open Group">Open Group</option>
                                                </select>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="phone_number">Gender </label>
                        						<select name="gender" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                    <option value="">Select</option>
                                                    <option value="female">Female</option>
                                                    <option value="male">Male</option>
                                                </select>
                        					</div>
                        				</div>
        				                <p>&nbsp;</p>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        					    <label class="form-control-label" for="phone_number">Blood Group</label>
                        					    <select name="blood_group" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                    <option value="">Select Blood Group</option>
                                                    <option value="A+">A+</option>
                                                    <option value="A-">A-</option>
                                                    <option value="B+">B+</option>
                                                    <option value="B-">B-</option>
                                                    <option value="O+">O+</option>
                                                    <option value="O-">O-</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="AB-">AB-</option>
                                                </select>
                        					</div>
                        				</div>	
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<input type="date" name="dob" class="form-control bg_input" placeholder="Date of Birth" style="font-size:13px;padding:23px;color:#9E9E9E;"  required>
                        						<label class="form-control-label" for="phone_number">Date of Birth </label>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="phone_number">Your present Advancement</label>
                        						<select name="present_advancement" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                    <option value="">Select</option>
                                                    <option value="scout">scout</option>
												    <option value="guide">guide</option>
												    <option value="rover">rover</option>
												    <option value="ranger">ranger </option>
												    <option value="cub">cub</option>
												    <option value="bulbul">bulbul </option>
                                                </select>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        					    	<input type="text" name="sats_number" placeholder="SATS Number by Dept. of Education" style="font-size:13px;padding:23px;color:#9E9E9E;" class="form-control bg_input">
                        						<label class="form-control-label" for="mobile_number">SATS Number by Dept. of Education </label>
                        					</div>
                        				</div>
                        				<p>&nbsp;</p>
                        				<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="address_institution">Your School / College / Institution Name in which you are presently studying.</label>
                        						<select name="school_master_id" id="school_master_id" class="form-control school_master_id" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                        						    <option value="">Select School</option>
                                                    
                                                </select>
                                                
                                                <!-- Hidden field to store the school_name -->
                                                <input type="hidden" name="school_name" id="school_name" value="">
                        					</div>
                        				</div>
                        				<p>&nbsp;</p>
                        				<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<textarea rows="4" type="text" name="address_communication" placeholder="Your Present Residence Address for Communication  (Door number with street address)" class="form-control bg_input" style="background:#FFF;border:1px solid #000;font-size: 13px;padding: 20px;"></textarea>
                        						<label class="form-control-label" for="address_communication">Your Present Residence Address for Communication  (Door number with street address)</label>
                        					</div>
                        				</div>
                        			
                        				<p>&nbsp;</p>
        					
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="phone_number">State</label>
                        						<select name="state_master_id" id="state_master_id" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                     <option value="">Select State</option>
                                                    <?php
                                                        $fetchDistrictAssociationObj = new User();
                        							    $fetchState = $fetchDistrictAssociationObj->fetchState();
                        								foreach($fetchState as $fetchState){ ?>
                        								    <option value="<?php echo $fetchState['state_master_id'];?>"><?php echo $fetchState['state_name']; ?></option>
                        							<?php } ?>
                        						</select>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="phone_number">City </label>
                        						<select name="district_master_id" id="district_master_id" class="form-control district_master_id" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                        						    <option value="">Select City</option>
                                                </select>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        					    <input type="text" name="postal_zip_code" placeholder="Postal / Zip Code" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input" required>
                        						<label class="form-control-label" for="mobile_number">Postal / Zip Code</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        					    <input type="text" name="country"  value="INDIA" class="form-control bg_input" readonly>
                        						<label class="form-control-label" for="mobile_number">Country</label>
                        					</div>
                        				</div>
                        				<p>&nbsp;</p>
                        				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<input type="file" name="valid_id_card" class="form-control bg_input" required>
                        						<label class="form-control-label" for="valid_id_card">Upload your Valid ID CARD *</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<input type="file" name="passport_photo" class="form-control bg_input" required>
                        						<label class="form-control-label" for="valid_id_card">Upload your Passport Size Photo</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<input type="text" name="class" placeholder="Class in which you are presently Studying" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input">
                        						<label class="form-control-label" for="class">Class in which you are presently Studying</label>
                        					</div>
                        				</div>
                        				<p>&nbsp;</p>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<input type="text" name="unit_name" placeholder="Unit Name" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input" required>
                        						<label class="form-control-label" for="valid_id_card">Unit Name</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<input type="text" name="unit_leader_name" placeholder="Unit Leader Name" style="font-size:13px;padding:23px;color:#9E9E9E;"  class="form-control bg_input" required>
                        						<label class="form-control-label" for="class">Unit Leader Name</label>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="class">Are you in Social Media</label>
                        						    <select name="social_media" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                                        <option value="">Select</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                        					</div>
                        				</div>
                        				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group quantity">
                        						<label class="form-control-label" for="class">How did you receive the registration link</label>
                        						    <select name="refference_by" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                                        <option value="">Select the reference type</option>
                                                        <option value="Whatsapp Message">Whatsapp Message</option>
                                                        <option value="Facebook">Facebook</option>
                                                        <option value="Instagram">Instagram</option>
                                                        <option value="bsgkarnataka.org website">bsgkarnataka.org website</option>
                                                        <option value="SMS from BSGKAR">SMS from BSGKAR</option>
                                                        <option value="From my Unit Leader">From my Unit Leader</option>
                                                        <option value="From My Local Association">From My Local Association</option>
                                                        <option value="From My District Association">From My District Association</option>
                                                        <option value="From State Headquarters Circular">From State Headquarters Circular</option>
                                                        <option value="Through My Institution">Through My Institution</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                        					</div>
                        				</div>
                        				<p>&nbsp;</p>
                        				
                        				<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                        					<div class="form-group">
                        						<h5 class="heading_theme arrow-left" style="width:100%;margin-bottom:0px; border-bottom:none;">TERMS & CONDITIONS *</h5>
                        						<p style="font-weight: 500; color: rgb(75, 0, 153); font-size: 14px;">1: All information's filled in this registration form is done by me and it is correct up to my knowledge.</p>
                        						<p style="font-weight: 500; color: #000; font-size: 14px;">2: I agree the bharat scouts and guides to use my registration details for communication with me and for records of the organization at all levels.</p>
                        						<p style="font-weight: 500; color: red; font-size: 14px;">3: I agree to receive information through sms or whatsapp or by email on the details furnished by me at the time of registration.</p>
                        						<p>&nbsp;</p>
                                                <div class="form-group">
                                                    <input type="checkbox" name="terms" id="terms" required>
                                                    <span style="font-weight: 500; color: #000; font-size: 14px;">I Accept The Terms & Conditions.</span>
                                                </div>
                        
                        						<input type="submit" name="booking_button_full" class="btn btn_theme btn_md" value="SUBMIT FOR REVIEW" id="booking_button_full" style="background: rgb(0, 0, 0); width: 100%; display: block;">
                                			   
                        					</div>
                        				</div>
                        			</div>
                        		</form>	
                            </div>
                            <div class="tab-pane fade" id="tours" role="tabpanel" aria-labelledby="tours-tab">
                                <div class="row">
                                    <div class="col-lg-12">
                        				<form action="app/scouts_guides_actions_file/scouts_guides_user_action.php?f=addNewMember"  id="uploadForm" method="POST" enctype="multipart/form-data">
                			                <div class="row" style="padding:20px !important;">
                                    			<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                    			    <div class="form-group quantity">
                                						<label class="form-control-label" for="phone_number">District - Region</label>
                                						<?php
                                						    $fetchDistrictAssociationObj = new User();
                	                                    	$fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociation();
                                						?>
                                						<select name="district_association" id="district_association_new_member" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select District - Region</option>
                                                            <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                                <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                            <?php } ?>
                                                        </select>
                                					</div>
                                    				
                                    			</div>
                                    			<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group">
                                						<input type="text" name="member_name" class="form-control" placeholder="Name" style="font-size:13px;padding:23px;color:#9E9E9E;" required>
                                						<label class="form-control-label" for="phone_number">Name</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group">
                                						<input type="text" name="father_name" class="form-control bg_input" placeholder="Father Name" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                						<label class="form-control-label" for="phone_number">Father Name</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group">
                                						<input type="text" name="mother_name" class="form-control bg_input" placeholder="Mother Name" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                						<label class="form-control-label" for="phone_number">Mother Name</label>
                                					</div>
                                				</div>
                                    			<p>&nbsp;</p>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<input type="number" name="mobile_number" id="mobile_number_new_member" class="form-control bg_input" placeholder="Mobile Number" style="font-size:13px;padding:23px;color:#9E9E9E;" required>
                                						<label class="form-control-label" for="mobile_number">Mobile Number </label>
                                					</div>
                                				</div>
                            					<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                                    <div class="form-group quantity">
                                                        <input type="number" id="whatsup_number_new_member" name="whatsup_number" placeholder="What'sUp Number" style="font-size:13px;padding:23px;color:#9E9E9E;" class="form-control bg_input" required>
                                                        <label class="form-control-label" for="whatsup_number">What'sUp Number</label>
                                                    </div>
                                                </div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<input type="text" name="email_id" class="form-control bg_input" placeholder="Email ID" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                						<label class="form-control-label" for="email_id">Email ID</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<label class="form-control-label" for="phone_number">Gender </label>
                                						<select name="gender" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select</option>
                                                            <option value="female">Female</option>
                                                            <option value="male">Male</option>
                                                        </select>
                                					</div>
                                				</div>	
                				                <p>&nbsp;</p>
                				               <div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                					    <label class="form-control-label" for="phone_number">Blood Group</label>
                                					    <select name="blood_group" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select Blood Group</option>
                                                            <option value="A+">A+</option>
                                                            <option value="A-">A-</option>
                                                            <option value="B+">B+</option>
                                                            <option value="B-">B-</option>
                                                            <option value="O+">O+</option>
                                                            <option value="O-">O-</option>
                                                            <option value="AB+">AB+</option>
                                                            <option value="AB-">AB-</option>
                                                        </select>
                                					</div>
                                				</div>	
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<input type="date" name="dob" class="form-control bg_input" placeholder="Date of Birth" style="font-size:13px;padding:23px;color:#9E9E9E;" required>
                                						<label class="form-control-label" for="phone_number">Date of Birth </label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<label class="form-control-label" for="phone_number">Your present Advancement</label>
                                						<select name="present_advancement" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select</option>
                                                            <option value="scout">scout</option>
        												    <option value="guide">guide</option>
        												    <option value="rover">rover</option>
        												    <option value="ranger">ranger </option>
        												    <option value="cub">cub</option>
        												    <option value="bulbul">bulbul </option>
                                                        </select>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                					    	<input type="text" name="sats_number" class="form-control bg_input" placeholder="SATS Number by Dept. of Education" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                						<label class="form-control-label" for="mobile_number">SATS Number by Dept. of Education </label>
                                					</div>
                                				</div>
                                				<p>&nbsp;</p>
                                				<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<label class="form-control-label" for="address_institution">Your School / College / Institution Name in which you are presently studying.</label>
                                						
                                                        <select name="school_master_id" id="school_master_new_member_id" class="form-control school_master_id_new" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                						    <option value="">Select School</option>
                                                            
                                                        </select>
                                                        
                                                        <!-- Hidden field to store the school_name -->
                                                        <input type="hidden" name="school_name" id="school_name_new_member" value="">
                                					</div>
                                				</div>
                                				<p>&nbsp;</p>
                                				<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<textarea rows="4" type="text" name="address_communication" class="form-control bg_input" placeholder="Your Present Residence Address for Communication  (Door number with street address)" style="background:#FFF;border:1px solid #000;color:#9E9E9E;font-size:13px;padding:14px;"></textarea>
                                						<label class="form-control-label" for="address_communication">Your Present Residence Address for Communication  (Door number with street address)</label>
                                					</div>
                                				</div>
                                			
                                				<p>&nbsp;</p>
                					
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<label class="form-control-label" for="phone_number">State</label>
                                						<select name="state_master_id" id="state_master_id_new" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                             <option value="">Select State</option>
                                                            <?php
                                                                $fetchDistrictAssociationObj = new User();
                                							    $fetchState = $fetchDistrictAssociationObj->fetchState();
                                								foreach($fetchState as $fetchState){ ?>
                                								    <option value="<?php echo $fetchState['state_master_id'];?>"><?php echo $fetchState['state_name']; ?></option>
                                							<?php } ?>
                                						</select>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<label class="form-control-label" for="phone_number">City </label>
                                						<select name="district_master_id" id="district_master_id_new" class="form-control district_master_id_new" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                						    <option value="">Select City</option>
                                                        </select>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                					    <input type="number" name="postal_zip_code" class="form-control bg_input" placeholder="Postal / Zip Code" style="font-size:13px;padding:23px;color:#9E9E9E;" required>
                                						<label class="form-control-label" for="mobile_number">Postal / Zip Code</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                					    <input type="text" name="country"  value="INDIA" class="form-control bg_input" placeholder="Country" style="font-size:13px;padding:23px;color:#9E9E9E;" readonly>
                                						<label class="form-control-label" for="mobile_number">Country</label>
                                					</div>
                                				</div>
                                				<p>&nbsp;</p>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<input type="file" name="valid_id_card" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf" required>
                                						<label class="form-control-label" for="valid_id_card">Upload your Valid ID CARD</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<input type="file" name="passport_photo" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf" required>
                                					    <label class="form-control-label" for="email_id">Upload your Passport Size Photo</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<input type="text" name="class" class="form-control bg_input" placeholder="What class are you currently in?" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                						<label class="form-control-label" for="class">What class are you currently in?</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<label class="form-control-label" for="class">Are you in Social Media</label>
                                						    <select name="social_media" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                                                <option value="">Select</option>
                                                                <option value="yes">Yes</option>
                                                                <option value="no">No</option>
                                                            </select>
                                					</div>
                                				</div>
                                				<p>&nbsp;</p>
                                				
                                				<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group">
                                						<h5 class="heading_theme arrow-left" style="width:100%;margin-bottom:0px; border-bottom:none;">TERMS & CONDITIONS *</h5>
                                						<p style="font-weight: 500; color: rgb(75, 0, 153); font-size: 14px;">1: All information's filled in this registration form is done by me and it is correct up to my knowledge.</p>
                                						<p style="font-weight: 500; color: #000; font-size: 14px;">2: I agree the bharat scouts and guides to use my registration details for communication with me and for records of the organization at all levels.</p>
                                						<p style="font-weight: 500; color: red; font-size: 14px;">3: I agree to receive information through sms or whatsapp or by email on the details furnished by me at the time of registration.</p>
                                						<p>&nbsp;</p>
                                                        <div class="form-group">
                                                            <input type="checkbox" name="terms" id="terms" required>
                                                            <span style="font-weight: 500; color: #000; font-size: 14px;">I Accept The Terms & Conditions.</span>
                                                        </div>
                                
                                						<input type="submit" name="booking_button_full" class="btn btn_theme btn_md" value="SUBMIT FOR REVIEW" id="booking_button_full" style="background: rgb(0, 0, 0); width: 100%; display: block;">
                                        			
                                					</div>
                                				</div>
                                			</div>
                                		</form>	
                        			</div>  
                                </div>
                            </div> 
                            <div class="tab-pane fade" id="unit" role="tabpanel" aria-labelledby="unit-leader">
                                <div class="row">
                                    <div class="col-lg-12">
                        				<form action="app/scouts_guides_actions_file/scouts_guides_user_action.php?f=addUnitLeader" id="uploadForm" method="POST" enctype="multipart/form-data">
                			                <div class="row" style="padding:20px !important;">
                                        		<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                    			    <div class="form-group quantity">
                                						<label class="form-control-label" for="phone_number">District - Region</label>
                                						<?php
                                						    $fetchDistrictAssociationObj = new User();
                	                                    	$fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociation();
                                						?>
                                						<select name="district_association" id="district_association_new" class="form-control district_association_new" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select District - Region</option>
                                                            <?php foreach($fetchDistrictAssociation as $fetchDistrictAssociation){ ?>
                                                                <option value="<?php echo $fetchDistrictAssociation['district_association_master_id']; ?>"><?php echo $fetchDistrictAssociation['district_association_name']; ?></option>
                                                            <?php } ?>
                                                        </select>
                                					</div>
                                    			</div>
                                    			<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                    			    <div class="form-group quantity">
                                						<label class="form-control-label" for="phone_number">Local Association</label>
                                						<select name="local_association_master_id" id="local_association_master_id_new" class="form-control local_association_master_id_new" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                						    <option value="">Select Local Association</option>
                                                            
                                                        </select>
                                					</div>
                                    			</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                                    <!-- Input and Select elements -->
                                                    <input type="text" id="institution_name" name="institution_name" class="form-control bg_input" placeholder="Name" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                                    <select id="institution_select" class="form-control bg_input" style="display:none;border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                                        <option disabled selected>Select an institution</option>
                                                        <!-- Options will be dynamically added here -->
                                                        <option value="custom">Enter new institution</option> <!-- Custom entry option -->
                                                    </select>

                                                    <label class="form-control-label" for="address_institution">School / College / Institution Name.</label>
                                					</div>
                                				</div>
                                				<p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                						<label class="form-control-label" for="class">Institution</label>
                            						    <select name="institution" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                                            <option value="">Select</option>
                                                            <option value="govt">Govt</option>
                                                            <option value="govt_aided">Govt. Aided</option>
                                                            <option value="private_management">Private Management</option>
                                                            <option value="open_unit">Open Unit</option>
                                                        </select>
                                					</div>
                                				</div>
                                				<div class="col-lg-2" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                					    <label class="form-control-label" for="address_institution">Title Unit Leader.</label>
                                					    <select name="title_unit_leader_name" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                                            <option value="">Select</option>
                                                            <option value="Mr.">Mr.</option>
                                                            <option value="Mrs.">Mrs.</option>
                                                            <option value="Ms">Ms</option>
                                                        </select>
                                					</div>
                                				</div>
                                				<div class="col-lg-2" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                							<input type="text" name="unit_leader_name" class="form-control bg_input" placeholder="Unit Leader Name" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="address_institution">Name of the Unit Leader.</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-2" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                					    <label class="form-control-label" for="address_institution">Title Father / Husband</label>
                                					    <select name="title_father_or_husband_name" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;">
                                                            <option value="">Select</option>
                                                            <option value="Mr.">Mr.</option>
                                                            <option value="Mrs.">Mrs.</option>
                                                            <option value="Ms">Ms</option>
                                                        </select>
                                					</div>
                                				</div>
                                				<div class="col-lg-2" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="father_or_husband_name" class="form-control bg_input" placeholder="Father / Husband Name" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="address_institution">Father / Husband Name</label>
                                					</div>
                                				</div>
                                				<p>&nbsp;</p>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="dob" class="form-control bg_input" placeholder="Date Of Birth" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="dob">Date Of Birth</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="phone" class="form-control bg_input" placeholder="Phone" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="phone">Phone</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="email_id" class="form-control bg_input" placeholder="Email ID" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Email ID</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                        								<label class="form-control-label" for="phone_number">Gender </label>
                                						<select name="gender" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select</option>
                                                            <option value="female">Female</option>
                                                            <option value="male">Male</option>
                                                        </select>
                                					</div>
                                				</div>
                                				<p>&nbsp;</p>
                                				<div class="col-lg-2" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="unit_name" class="form-control bg_input" placeholder="Unit Name" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Unit Name</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                        								<label class="form-control-label" for="phone_number">Unit Leader of Which Section</label>
                                						<select name="unit_section" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select</option>
                                                            <option value="scout">scout</option>
        												    <option value="guide">guide</option>
        												    <option value="rover">rover</option>
        												    <option value="ranger">ranger </option>
        												    <option value="cub">cub</option>
        												    <option value="bulbul">bulbul </option>
                                                        </select>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="unit_members_strength_member" class="form-control bg_input" placeholder="Unit Members Strength Members" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Unit Members Strength Members</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                        								<label class="form-control-label" for="phone_number">Do you have Warrant issued</label>
                                						<select name="warrant_issued" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select</option>
                                                            <option value="Yes, Issued and I have">Yes, Issued and I have</option>
                                                            <option value="Yes, Issued and I have I will update it later">Yes, Issued and I have I will update it later</option>
                                                            <option value="No, Not Issued to me by the State">No, Not Issued to me by the State</option>
                                                            <option value="Issued but i have lost my warrant details">Issued but i have lost my warrant details</option>
                                                            <option value="I don't Know what is Warrant and Charter">I don't Know what is Warrant and Charter</option>
                                                            <option value="Other">Other</option>
                                                        </select>
                                					</div>
                                				</div>
                            					<p>&nbsp;</p>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="warrant_number" class="form-control bg_input" placeholder="Your Warrant Number" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="warrant_number">Your Warrant Number</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="warrant_date" class="form-control bg_input" placeholder="Warrant Date" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Warrant Date</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="unit_charter_number" class="form-control bg_input" placeholder="Your Unit Charter Number" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Your Unit Charter Number</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="charter_date" class="form-control bg_input" placeholder="Unit Charter Date" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Unit Charter Date</label>
                                					</div>
                                				</div>
                        				    	<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                        						    <center>
                        						        <h5 class="heading_theme arrow-left" style="width:100%;margin-bottom:10px; border-bottom:none;margin-top: 8px;">BASIC TRAINING COURSE DETAILS</h5>
                    						        </center>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="training_course_details" class="form-control bg_input" placeholder="Basic Training Course Details" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Basic Training Course Details</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                                					    <label class="form-control-label" for="email_id">Basic Training Undergone in</label>
                                					    <select name="training_undergone" id="selection" class="form-control" style="border: 1px solid #000; padding: 7px 13px; height: 48px;font-size: 14px;color:#9E9E9E;" required>
                                                            <option value="">Select</option>
                                                            <option value="bunny_aunties">Bunny Aunties</option>
                                                            <option value="cub_master">Cub Master</option>
                                                            <option value="flock_leader">Flock Leader</option>
                                                            <option value="scout_master">Scout Master</option>
                                                            <option value="guide_captain">Guide Captain</option>
                                                            <option value="rover_scout_leader">Rover Scout Leader</option>
                                                            <option value="ranger_leader">Ranger Leader</option>
                                                            <option value="venture_leader">Venture Leader</option>
                                                            <option value="commissioner_course">Commissioner Course</option>
                                                        </select>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="basic_training_certificate_number" class="form-control bg_input" placeholder="Basic Training Certificate Number" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Basic Training Certificate Number</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="basic_training_certificate_date" class="form-control bg_input" placeholder="Basic Training Certificate Date" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Basic Training Certificate Date</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="beginners_course_section" class="form-control bg_input" placeholder="Beginners Course (Section)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Beginners Course (Section)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="beginners_course_certificate_no" class="form-control bg_input" placeholder="Beginners Course (Certificate No)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Beginners Course (Certificate No)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="beginners_course_certificate_date" class="form-control bg_input" placeholder="Beginners Course (Certificate Date)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Beginners Course (Certificate Date)</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="basic_course_section" class="form-control bg_input" placeholder="Basic Course (Section)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Basic Course (Section)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="basic_course_certificate_no" class="form-control bg_input" placeholder="Basic Course (Certificate No)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Basic Course (Certificate No)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="basic_course_certificate_date" class="form-control bg_input" placeholder="Basic Course (Certificate Date)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Basic Course (Certificate Date)</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="advanced_course_section" class="form-control bg_input" placeholder="Advanced Course (Section)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Advanced Course (Section)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="advanced_course_certificate_no" class="form-control bg_input" placeholder="Advanced Course (Certificate No)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Advanced Course (Certificate No)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="advanced_course_certificate_date" class="form-control bg_input" placeholder="Advanced Course (Certificate Date)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Advanced Course (Certificate Date)</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="hwd_section" class="form-control bg_input" placeholder="HWB (Section)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">HWB (Section)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="hwd_certificate_no" class="form-control bg_input" placeholder="HWB (Certificate No)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">HWB (Certificate No)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="hwd_certificate_date" class="form-control bg_input" placeholder="HWB (Certificate Date)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">HWB (Certificate Date)</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="pre_alt_section" class="form-control bg_input" placeholder="Pre-ALT (Section)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Pre-ALT (Section)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="pre_alt_certificate_no" class="form-control bg_input" placeholder="Pre-ALT (Certificate No)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Pre-ALT (Certificate No)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="pre_alt_certificate_date" class="form-control bg_input" placeholder="Pre-ALT (Certificate Date)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Pre-ALT (Certificate Date)</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="asst_leader_trainer_section" class="form-control bg_input" placeholder="Asst. Leader Trainer (Section)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Asst. Leader Trainer (Section)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="asst_leader_trainer_certificate_no" class="form-control bg_input" placeholder="Asst. Leader Trainer (Certificate No)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Asst. Leader Trainer (Certificate No)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="asst_leader_trainer_certificate_date" class="form-control bg_input" placeholder="Asst. Leader Trainer (Certificate Date)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Asst. Leader Trainer (Certificate Date)</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="leader_trainer_section" class="form-control bg_input" placeholder="Leader Trainer (Section)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Leader Trainer (Section)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="leader_trainer_certificate_no" class="form-control bg_input" placeholder="Leader Trainer (Certificate No)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Leader Trainer (Certificate No)</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="date" name="leader_trainer_certificate_date" class="form-control bg_input" placeholder="Leader Trainer (Certificate Date)" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Leader Trainer (Certificate Date)</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="file" name="passport_photo" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf">
                                					    <label class="form-control-label" for="email_id">Upload your Passport Size Photo</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="file" name="basic_training_certificate" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf">
                                					    <label class="form-control-label" for="email_id">Upload your Basic Training Certificate</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="file" name="advanced_training_certificate" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf">
                                					    <label class="form-control-label" for="email_id">Upload your Advanced Training Certificate</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="file" name="HWD_training_certificate" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf">
                                					    <label class="form-control-label" for="email_id">Upload your HWB Training Certificate</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="file" name="warrant" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf">
                                					    <label class="form-control-label" for="email_id">Upload your Warrant</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-4" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="file" name="charter" class="form-control bg_input" accept=".jpg, .jpeg, .png, .pdf">
                                					    <label class="form-control-label" for="email_id">Upload your Charter</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="bank_account_name" class="form-control bg_input" placeholder="Bank Account Holder Name" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Bank Account Holder Name</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="bank_account_number" class="form-control bg_input" placeholder="Bank Account Number" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Bank Account Number</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="ifs_code" class="form-control bg_input" placeholder="IFS Code" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">IFS Code</label>
                                					</div>
                                				</div>
                                				<div class="col-lg-3" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group quantity">
                            							<input type="text" name="branch_address" class="form-control bg_input" placeholder="Branch Address" style="font-size:13px;padding:23px;color:#9E9E9E;">
                                					    <label class="form-control-label" for="email_id">Branch Address</label>
                                					</div>
                                				</div>
                            				    <p>&nbsp;</p>
                                				<div class="col-lg-12" style="padding-right:5px;padding-left:0px;">
                                					<div class="form-group">
                                						<h5 class="heading_theme arrow-left" style="width:100%;margin-bottom:0px; border-bottom:none;">TERMS & CONDITIONS *</h5>
                                						<p style="font-weight: 500; color: rgb(75, 0, 153); font-size: 14px;">1: All information's filled in this registration form is done by me and it is correct up to my knowledge.</p>
                                						<p style="font-weight: 500; color: #000; font-size: 14px;">2: I agree the bharat scouts and guides to use my registration details for communication with me and for records of the organization at all levels.</p>
                                						<p style="font-weight: 500; color: red; font-size: 14px;">3: I agree to receive information through sms or whatsapp or by email on the details furnished by me at the time of registration.</p>
                                						<p>&nbsp;</p>
                                                        <div class="form-group">
                                                            <input type="checkbox" name="terms" id="terms" required>
                                                            <span style="font-weight: 500; color: #000; font-size: 14px;">I Accept The Terms & Conditions.</span>
                                                        </div>
                                
                                						<input type="submit" name="booking_button_full" class="btn btn_theme btn_md" value="SUBMIT FOR REVIEW" id="booking_button_full" style="background: rgb(0, 0, 0); width: 100%; display: block;">
                                        			
                                					</div>
                                				</div>
                                			</div>
                                		</form>	
                        			</div>  
                                </div>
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


<script>
    $(document).ready(function(){
        $('#uploadForm').on('submit', function(e) {
            var maxSize = 1 * 1024 * 1024; // 1MB in bytes
            var isValid = true; // Flag to check if all files are valid
    
            $('input[type="file"]').each(function() {
                var file = this.files[0]; // Get the selected file
                if (file && file.size > maxSize) {
                    alert('File "' + file.name + '" size should be less than 1MB.'); // Show alert with the specific file name
                    $(this).val(''); // Clear the file input
                    isValid = false; // Set flag to false if any file is invalid
                }
            });
    
            if (!isValid) {
                e.preventDefault(); // Prevent form submission if any file is invalid
            }
        });
        
     
        $("#state_master_id").change(function(){
    		var state_master_id = $(this).val();
    		$('#district_master_id').empty();
    		
    		$.ajax({
    			url: 'app/scouts_guides_actions_file/getdistrict.php',
    			type: 'post',
    			data: {state_master_id:state_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".district_master_id").append("<option value=''>No District Found</option>");
    				} else {
    					for( var i = 0; i<len; i++){
    						var district_master_id = response[i]['district_master_id'];
    						var district_name = response[i]['district_name'];
    						
    						$(".district_master_id").append("<option value='"+district_master_id+"'>"+district_name+"</option>");
    					}
    				}
    			}
    		});
    	});
    	
        $("#state_master_id_new").change(function(){
    		var state_master_id = $(this).val();
    		$('#district_master_id_new').empty();
    		$.ajax({
    			url: 'app/scouts_guides_actions_file/getdistrict.php',
    			type: 'post',
    			data: {state_master_id:state_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".district_master_id_new").append("<option value=''>No District Found</option>");
    				} else {
    					for( var i = 0; i<len; i++){
    						var district_master_id = response[i]['district_master_id'];
    						var district_name = response[i]['district_name'];
    						$(".district_master_id_new").append("<option value='"+district_master_id+"'>"+district_name+"</option>");
    					}
    				}
    			}
    		});
    	});
    	
       $("#district_association").change(function(){
            var district_association_master_id = $(this).val();
            $('#local_association_master_id').empty();
            
            $.ajax({
                url: 'app/scouts_guides_actions_file/getlocalassociation.php',
                type: 'post',
                data: {district_association_master_id: district_association_master_id},
                dataType: 'json',
                success: function(response){
                    if(response.status === "No Records"){
                        $(".local_association_master_id").append("<option value=''>No Local Association Found</option>");
                    } else{
                       var localAssociations = response.data;
                        $(".local_association_master_id").append("<option value=''>Select Local Association</option>");
                        for(var i = 0; i < localAssociations.length; i++){
                            var local_association_master_id = localAssociations[i]['local_association_master_id'];
                            var local_association_name = localAssociations[i]['local_association_name'];
                            $(".local_association_master_id").append("<option value='"+local_association_master_id +"'>"+local_association_name+"</option>");
                        }
                    }
                }
            });
        });
        
       $("#local_association_master_id").change(function(){
            var local_association_master_id = $(this).val();
            $('#school_master_id').empty();
            
            $.ajax({
                url: 'app/scouts_guides_actions_file/getschoolbylocalassociationBYID.php',
                type: 'post',
                data: {local_association_master_id: local_association_master_id},
                dataType: 'json',
                	success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".school_master_id").append("<option value=''>No School Found</option>");
    				} else {
    				    $(".school_master_id").append("<option value=''>Select School</option>");
    					for( var i = 0; i<len; i++){
    						var school_master_id = response[i]['school_master_id'];
    						var school_name = response[i]['school_name'];
    						$(".school_master_id").append("<option value='"+school_master_id+"'>"+school_name+"</option>");
    					}
    				}
    			}
            });
        });

    	
        $("#district_association_new").change(function(){
    		var district_association_master_id = $(this).val();
    		$('#local_association_master_id_new').empty();
    		
    		$.ajax({
    			url: 'app/scouts_guides_actions_file/getlocalassociation.php',
    			type: 'post',
    			data: {district_association_master_id:district_association_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".local_association_master_id_new").append("<option value=''>No Local Association Found</option>");
    				} else {
    				    
    				    var localAssociations = response.data;
                        $(".local_association_master_id").append("<option value=''>Select Local Association</option>");
                        for(var i = 0; i < localAssociations.length; i++){
                            var local_association_master_id = localAssociations[i]['local_association_master_id'];
                            var local_association_name = localAssociations[i]['local_association_name'];
                            $(".local_association_master_id_new").append("<option value='"+local_association_master_id +"'>"+local_association_name+"</option>");
                        }
    				
    				}
    			}
    		});
    	});
    	
        $("#district_association_new_member").change(function(){
    		var district_association_master_id = $(this).val();
    		$('#school_master_new_member_id').empty();
    		$.ajax({
    			url: 'app/scouts_guides_actions_file/getschoolbydistrictassociation.php',
    			type: 'post',
    			data: {district_association_master_id:district_association_master_id},
    			dataType: 'json',
    			success:function(response){
    				var len = response.length;
    				if(response == "No Records"){
    				    $(".school_master_id_new").append("<option value=''>No School Found</option>");
    				} else {
                        $(".school_master_id_new").append("<option value=''>Select School</option>");
                        for(var i = 0; i < response.length; i++){
                            var school_master_id = response[i]['school_master_id'];
    						var school_name = response[i]['school_name'];
                            $(".school_master_id_new").append("<option value='"+school_master_id +"'>"+school_name+"</option>");
                        }
    				
    				}
    			}
    		});
    	});
    	
        function syncMobileAndWhatsApp(mobileId, whatsappId) {
            const mobileInput = document.getElementById(mobileId);
            const whatsappInput = document.getElementById(whatsappId);
        
            // Flag to determine if the user is manually editing the WhatsApp number
            let isWhatsAppManuallyEdited = false;
        
            // Sync the mobile number to WhatsApp number unless manually edited
            mobileInput.addEventListener('input', function () {
                if (!isWhatsAppManuallyEdited) {
                    whatsappInput.value = this.value;
                }
            });
        
            // Detect manual editing of the WhatsApp number
            whatsappInput.addEventListener('input', function () {
                isWhatsAppManuallyEdited = true;
            });
        
            // Reset the flag when WhatsApp number matches the mobile number
            whatsappInput.addEventListener('blur', function () {
                if (whatsappInput.value === mobileInput.value) {
                    isWhatsAppManuallyEdited = false;
                }
            });
    }

    // Call the function for each pair of fields
    syncMobileAndWhatsApp('mobile_number', 'whatsup_number');
    syncMobileAndWhatsApp('mobile_number_new_member', 'whatsup_number_new_member');
        
        
        
    });
    
    document.getElementById("school_master_id").addEventListener("change", function() {
        var selectedText = this.options[this.selectedIndex].text;
        document.getElementById("school_name").value = selectedText;
    });
    document.getElementById("school_master_new_member_id").addEventListener("change", function() {
        var selectedText = this.options[this.selectedIndex].text;
        document.getElementById("school_name_new_member").value = selectedText;
    });
</script>

</body>
</html>