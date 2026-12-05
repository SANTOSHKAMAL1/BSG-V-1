<?php
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include_once "includes/head.php";
    
        $regionId = $_REQUEST['regionId'];
        $bunnies = $_REQUEST['bunnies'];
        $cubs = $_REQUEST['cubs'];
        $bulbul = $_REQUEST['bulbul'];
        $scouts = $_REQUEST['scouts'];
        $guides = $_REQUEST['guides'];
        $rangers = $_REQUEST['rangers'];
        $rovers = $_REQUEST['rovers'];
      
      $fetchDistrictAssociationObj = new User();
      
        if($regionId == 'BANGALORE_RURAL'){
            $regionId = 'Bengaluru Rural';
        } else if($regionId == 'BANGALORE_URBAN'){
            $regionId = 'Bruhat Bengaluru Mahanagara Palike';
        } else if($regionId == 'DAKSHINA_KANNADA'){
            $regionId = 'DAKSHINA KANNADA';
        } else if($regionId == 'GULBARGA'){
            $regionId = 'KALABURAGI';
        } else if($regionId == 'BANGALORE_NORTH'){
            $regionId = 'BENGALURU NORTH';
        } else if($regionId == 'BANGALORE_SOUTH'){
            $regionId = 'BENGALURU SOUTH';
        } else if($regionId == 'BANGALORE_EAST'){
            $regionId = 'BENGALURU EAST';
        }
        $fetchDistrictAssociation = $fetchDistrictAssociationObj->fetchDistrictAssociationBYRegionID($regionId);
        $district_master_id = $fetchDistrictAssociation[0]['district_master_id'];
        $fetchLocalAssociationBYDistrict = $fetchDistrictAssociationObj->fetchLocalAssociationBYDistrict($district_master_id);
        $fetchUnitByDistrict = $fetchDistrictAssociationObj->fetchUnitsByDistrict($district_master_id);
      
    ?> 
</head>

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
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;"><?php  echo $regionId; ?></h2>
                        
                    </div>
                     <table class="table table-bordered" style="text-align:center;">
                        <tbody>
                           <tr>
                                <th>Bunnies</th>
                                <th>Cubs</th>
                                <th>Bulbul</th>
                                <th>Scouts</th>
                                <th>Guides</th>
                                <th>Rangers</th>
                                <th>Rovers</th>
                           </tr>
                            <tr>
                              <td><?php echo $bunnies;?></td>
                              <td><?php echo $cubs;?></td>
                              <td><?php echo $bulbul;?></td>
                              <td><?php echo $scouts;?></td>
                              <td><?php echo $guides;?></td>
                              <td><?php echo $rangers;?></td>
                              <td><?php echo $rovers;?></td>
                            </tr>
                       </tbody>
                   </table>
                     <table class="table table-bordered" style="text-align:center;">
                           <tbody>
                               <tr>
                                    <td colspan="11" style="background-color: #1d3a7c; color: #fff; text-align: center; border: 1px solid black; padding: 8px;">
                                        District Association
                                    </td>
                                </tr>
                                <tr>
                                    <th>District Name</th>
                                    <th>District Association President</th>
                                    <th>Vice President 1</th>
                                    <th>Vice President 2</th>
                                    <th>Vice President 3</th>
                                    <th>Vice President 4</th>
                                    <th>Vice President 5</th>
                                    <th>Vice President 6</th>
                                    <th>Chief Commissioner Name</th>
                                    <th>Mobile Number</th>
                                </tr>
                                <?php if(count($fetchDistrictAssociation) != 0) {?>
                                <tr>
                                   <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_name'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_name'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_name'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                     <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_association_president'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_association_president'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_association_president'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_vice_president_1'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_vice_president_1'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_vice_president_1'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_vice_president_2'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_vice_president_2'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_vice_president_2'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                     <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_vice_president_3'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_vice_president_3'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_vice_president_3'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                     <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_vice_president_4'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_vice_president_4'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_vice_president_4'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                     <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_vice_president_5'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_vice_president_5'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_vice_president_5'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                     <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_vice_president_6'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_vice_president_6'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_vice_president_6'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_chief_commissioner_name'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_chief_commissioner_name'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_chief_commissioner_name'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_chief_commissioner_mobile'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_chief_commissioner_mobile'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_chief_commissioner_mobile'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php } else { ?>
                                <tr>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                </tr>
                                <?php }  ?>
                                <tr>
                                    <th>District Commissioner(S)</th>
                                    <th>Mobile Number</th>
                                    <th>District Commissioner(G)</th>
                                    <th>Mobile Number</th>
                                    <th>District Treasurer</th>
                                    <th>Mobile Number</th>
                                    <th>Secretary Name</th>
                                    <th>Mobile Number</th>
                                    <th colspan="2">DA Charter No & Date</th>
                                </tr>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_commissioner_scout_name'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_commissioner_scout_name'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_commissioner_scout_name'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_commissioner_scout_mobile'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_commissioner_scout_mobile'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_commissioner_scout_mobile'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_commissioner_guide_name'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_commissioner_guide_name'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_commissioner_guide_name'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_commissioner_guide_mobile'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_commissioner_guide_mobile'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_commissioner_guide_mobile'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_treasurer_name'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_treasurer_name'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_treasurer_name'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_treasurer_mobile'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_treasurer_mobile'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_treasurer_mobile'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_secretary_name'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_secretary_name'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_secretary_name'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_secretary_mobile'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_secretary_mobile'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_secretary_mobile'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td colspan="2" style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_charter_no'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_charter_no'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_charter_no']. ' - '.$fetchDistrictAssociation[0]['district_charter_no_date'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                <tr>
                                    <th colspan="5"><b>Chief Commissioner Address</b></th>
                                    <th colspan="5"><b>Secretary Address</b></th>
                                </tr>
                                <?php if(count($fetchDistrictAssociation) != 0) {?>
                                <tr>
                                    <td colspan="5" style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_chief_commissioner_address'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_chief_commissioner_address'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_chief_commissioner_address'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td colspan="5" style="font-size: 14px; color: <?php echo ($fetchDistrictAssociation[0]['district_secretary_address'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchDistrictAssociation[0]['district_secretary_address'] != '') {
                                            echo $fetchDistrictAssociation[0]['district_secretary_address'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php } else { ?>
                                <tr>
                                    <td  colspan="5" style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td  colspan="5" style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                </tr>
                                <?php }  ?>
                           </tbody>
                       </table>
                         <table class="table table-bordered" style="text-align:center;">
                               <tbody>
                                   <tr>
                                        <td colspan="5" style="background-color: #1d3a7c; color: #fff; text-align: center; border: 1px solid black; padding: 8px;">
                                            Local Association
                                      </td>
                                   </tr>
                                <tr>
                                    <th>Name</th>
                                    <th>Secretary</th>
                                    <th>Mobile Number</th>
                                    <th>What'sUp Number</th>
                                    <th>Address</th>
                                </tr>
                                <?php
                                        if(count($fetchLocalAssociationBYDistrict) != 0){
                                        foreach($fetchLocalAssociationBYDistrict as $fetchLocalAssociationBYDistrict){
                                ?>
                                <tr>
                                     <td style="font-size: 14px; color: <?php echo ($fetchLocalAssociationBYDistrict['local_association_name'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchLocalAssociationBYDistrict['local_association_name'] != '') {
                                            echo $fetchLocalAssociationBYDistrict['local_association_name'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchLocalAssociationBYDistrict['local_association_secretary'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchLocalAssociationBYDistrict['local_association_secretary'] != '') {
                                            echo $fetchLocalAssociationBYDistrict['local_association_secretary'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchLocalAssociationBYDistrict['local_association_mobile_number'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchLocalAssociationBYDistrict['local_association_mobile_number'] != '') {
                                            echo $fetchLocalAssociationBYDistrict['local_association_mobile_number'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchLocalAssociationBYDistrict['local_association_whatups_number'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchLocalAssociationBYDistrict['local_association_whatups_number'] != '') {
                                            echo $fetchLocalAssociationBYDistrict['local_association_whatups_number'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                    <td style="font-size: 14px; color: <?php echo ($fetchLocalAssociationBYDistrict['local_association_address'] != '') ? '#212529' : '#9E9E9E'; ?>;">
                                        <?php 
                                        if ($fetchLocalAssociationBYDistrict['local_association_address'] != '') {
                                            echo $fetchLocalAssociationBYDistrict['local_association_address'];
                                        } else {
                                            echo "No Record Available";
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                <tr>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                    <td style="font-size: 14px;color: #9E9E9E;"><?php echo 'No Record Available' ;?></td>
                                </tr>
                                <?php }  ?>
                               </tbody>
                       </table>
                     <table class="table table-bordered" style="text-align:center;">
                           <tbody><tr>
                               <td colspan="4" style="background-color: #1d3a7c; color: #fff; text-align: center; border: 1px solid black; padding: 8px;">
                                Unit Leaders
                              </td>
                           </tr>
                           <tr>
                               <th>NAME</th>
                               <th>UID</th>
                               <th>EMAIL</th>
                               <th>CONTACT NUMBER</th>
                           </tr>
                           <?php foreach($fetchUnitByDistrict as $record){ ?>
                           <tr>
                                <td><?php echo $record['name'];?></td>
                                <td><?php echo $record['UID'];?></td>
                                <td><?php echo $record['email_id'];?></td>
                                <td><?php echo $record['contact_no'];?></td>
                           </tr>
                           <?php } ?>
                       </tbody>
                   </table>
                </div>
                
            </div>
        </div>
    </section>
    <!-- Footer  -->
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