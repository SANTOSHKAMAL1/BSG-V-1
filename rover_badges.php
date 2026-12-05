<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include_once "includes/head.php"; ?>
</head>
<style>
    .info-box {
        display: none;
        position: absolute;
        background: linear-gradient(135deg, #d5191d, #ff281a);
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
        font-size: 14px;
        line-height: 1.5;
        white-space: nowrap;
        z-index: 1000;
        max-width: 100%;
        overflow: auto;
        max-height: auto;
        width: auto;
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    
    .hover-target:hover .info-box {
        opacity: 1;
    }
    
    .hover-target img {
    cursor: pointer;
    }

    /* Optional: Make sure info-box does not overflow out of the viewport */
    .info-box.visible {
        display: block;
    }
    
    .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    /* Ensure images inside the table scale properly */
    table img {
        max-width: 100%;
        height: auto;
    }
    
    /* Optional: Adjust text styles for mobile */
    @media (max-width: 768px) {
        table td {
            font-size: 12px; /* Adjust font size for smaller screens */
        }
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th, td {
        padding: 8px;
        text-align: left;
    }

    th {
        text-align:center;
		text-transform:uppercase;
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
                <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                    <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Rover Proficiency Badges</h2>
                    <p style="font-weight:bold;text-align:center;">Holder of a Proficiency Badge should always keep his knowledge up-to-date. If not found so by an appropriate authority the badge can be withdrawn.</p>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                        
                         <table class="table table-bordered" style="max-width:100%;">
                            <tr>
                                <td id="aidsAwareness" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/rover/AIDS AWARENESS.jpg" width="100%" onclick="showTable('aidsAwarenessTable')"  /></td>
                                <td id="airMechanic" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/rover/AIR MECHANIC.jpg" width="100%" onclick="showTable('airMechanicTable')"  /></td>
                                <td id="airSpotter" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/rover/AIR SPOTTER.jpg" width="100%" onclick="showTable('airSpotterTable')"  /></td>
                                <td id="airman" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/rover/AIRMAN.jpg" width="100%" onclick="showTable('airmanTable')"  /></td>
                                <td id="athlete" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/rover/ATHLETE.jpg" width="100%" onclick="showTable('athleteTable')"  /></td>
                                <td id="aviator" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/rover/AVIATOR.jpg" width="100%" onclick="showTable('aviatorTable')"  /></td>
                                <td id="bloodDonor" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/rover/BLOOD DONOR.jpg" width="100%"  onclick="showTable('bloodDonorTable')" /></td>
                            </tr>
                            <tr>
                                <th>AIDS AWARENESS</th>
                                <th>AIR MECHANIC</th>
                                <th>AIR SPOTTER</th>
                                <th>AIRMAN</th>
                                <th>ATHLETE</th>
                                <th>AVIATOR</th>
                                <th>BLOOD DONOR</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="boxer" class="hover-target"><img src="assets/img/badges/rover/BOXER.jpg" width="100%" onclick="showTable('boxerTable')"  /></td>
                                 <td id="cellPhoneMechanic" class="hover-target"><img src="assets/img/badges/rover/CELL PHONE MECHANIC.jpg" width="100%" onclick="showTable('cellPhoneMechanicTable')"  /></td>
                                 <td id="civilDefence" class="hover-target"><img src="assets/img/badges/rover/CIVIL DEFENCE.jpg" width="100%" onclick="showTable('civilDefenceTable')"  /></td>
                                 <td id="climber" class="hover-target"><img src="assets/img/badges/rover/CLIMBER.jpg" width="100%" onclick="showTable('climberTable')"  /></td>
                                 <td id="communityWorker" class="hover-target"><img src="assets/img/badges/rover/COMMUNITY WORKER.jpg" width="100%" onclick="showTable('communityWorkerTable')"  /></td>
                                 <td id="computerOperator" class="hover-target"><img src="assets/img/badges/rover/COMPUTER OPERATOR.jpg" width="100%" onclick="showTable('computerOperatorTable')"  /></td>
                                 <td id="desertFolk" class="hover-target"><img src="assets/img/badges/rover/DESERT FOLK.jpg" width="100%" onclick="showTable('desertFolkTable')"  /></td>
                            </tr>
                            <tr>
                                <th>BOXER</th>
                                <th>CELL PHONE MECHANIC</th>
                                <th>CIVIL DEFENCE</th>
                                <th>CLIMBER</th>
                                <th>COMMUNITY WORKER</th>
                                <th>COMPUTER OPERATOR</th>
                                <th>DESERT FOLK</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="disasterManagement" class="hover-target"><img src="assets/img/badges/rover/DISASTER MANAGEMENT.jpg" width="100%" onclick="showTable('disasterManagementTable')"  /></td>
                                 <td id="disasterPreparedness" class="hover-target"><img src="assets/img/badges/rover/DISASTER PREPAREDNESS.jpg" width="100%" onclick="showTable('disasterPreparednessTable')"  /></td>
                                 <td id="ecologist" class="hover-target"><img src="assets/img/badges/rover/ECOLOGIST.jpg" width="100%" onclick="showTable('ecologistTable')"  /></td>
                                 <td id="energyConservator" class="hover-target"><img src="assets/img/badges/rover/ENERGY CONSERVATOR.jpg" width="100%" onclick="showTable('energyConservatorTable')"  /></td>
                                 <td id="explorer" class="hover-target"><img src="assets/img/badges/rover/EXPLORER.jpg" width="100%" onclick="showTable('explorerTable')"  /></td>
                                 <td id="familyLifeEducatorReq" class="hover-target"><img src="assets/img/badges/rover/FAMILY LIFE EDUCATOR.jpg" width="100%" onclick="showTable('familyLifeEducatorReqTable')"  /></td>
                                 <td id="fashionDesignerReq" class="hover-target"><img src="assets/img/badges/rover/FASHION DESIGNER.jpg" width="100%" onclick="showTable('fashionDesignerReqTable')"  /></td>
                            </tr>
                            <tr>
                                <th>DISASTER MANAGEMENT</th>
                                <th>DISASTER PREPAREDNESS</th>
                                <th>ECOLOGIST</th>
                                <th>ENERGY CONSERVATOR</th>
                                <th>EXPLORER</th>
                                <th>FAMILY LIFE EDUCATOR</th>
                                <th>FASHION DESIGNER</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="fineArtReq" class="hover-target"><img src="assets/img/badges/rover/FINE ART.jpg" width="100%" onclick="showTable('fineArtReqTable')"  /></td>
                                 <td id="firstAiderReq" class="hover-target"><img src="assets/img/badges/rover/FIRST AIDER.jpg" width="100%" onclick="showTable('firstAiderReqTable')"  /></td>
                                 <td id="firstKnotReq" class="hover-target"><img src="assets/img/badges/rover/FIRST KNOT.jpg" width="100%" onclick="showTable('firstKnotReqTable')"  /></td>
                                 <td id="flightStewardReq" class="hover-target"><img src="assets/img/badges/rover/FLIGHT STEWARD.jpg" width="100%"  onclick="showTable('flightStewardReqTable')"  /></td>
                                 <td id="foresterReq" class="hover-target"><img src="assets/img/badges/rover/FORESTER.jpg" width="100%" onclick="showTable('foresterReqTable')"  /></td>
                                 <td id="freeBeingMeReq" class="hover-target"><img src="assets/img/badges/rover/FREE BEING ME.jpg" width="100%" onclick="showTable('freeBeingMeReqTable')"  /></td>
                                 <td id="gymnastReq" class="hover-target"><img src="assets/img/badges/rover/GYMNAST.jpg" width="100%" onclick="showTable('gymnastReqTable')"  /></td>
                            </tr>
                            <tr>
                                <th>FINE ART</th>
                                <th>FIRST AIDER</th>
                                <th>FIRST KNOT</th>
                                <th>FLIGHT STEWARD</th>
                                <th>FORESTER</th>
                                <th>FREE BEING ME</th>
                                <th>GYMNAST</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="hairDresserReq" class="hover-target"><img src="assets/img/badges/rover/HAIR DRESSER.jpg" width="100%" onclick="showTable('hairDresserReqTable')"  /></td>
                                 <td id="heritageReq" class="hover-target"><img src="assets/img/badges/rover/HERITAGE.jpg" width="100%" onclick="showTable('heritageReqTable')"  /></td>
                                 <td id="itReq" class="hover-target"><img src="assets/img/badges/rover/INFORMATION TECHNOLOGY.jpg" width="100%" onclick="showTable('itReqTable')"  /></td>
                                 <td id="journalistReq" class="hover-target"><img src="assets/img/badges/rover/JOURNALIST.jpg" width="100%" onclick="showTable('journalistReqTable')"/></td>
                                 <td id="literacyReq" class="hover-target"><img src="assets/img/badges/rover/LITERACY.jpg" width="100%" onclick="showTable('literacyReqTable')"  /></td>
                                 <td id="modellingReq" class="hover-target"><img src="assets/img/badges/rover/MODELLING.jpg" width="100%" onclick="showTable('modellingReqTable')"  /></td>
                                 <td id="motorMechanicReq" class="hover-target"><img src="assets/img/badges/rover/MOTOR MECHANIC.jpg" width="100%" onclick="showTable('motorMechanicReqTable')"  /></td>
                            </tr>
                            <tr>
                                <th>HAIR DRESSER</th>
                                <th>HERITAGE</th>
                                <th>INFORMATION TECHNOLOGY</th>
                                <th>JOURNALIST</th>
                                <th>LITERACY</th>
                                <th>MODELLING</th>
                                <th>MOTOR MECHANIC</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="personalityDevelopmentReq" class="hover-target"><img src="assets/img/badges/rover/PERSONALITY DEVELOPMENT.jpg" width="100%"  onclick="showTable('personalityDevelopmentReqTable')" /></td>
                                 <td id="photographerReq" class="hover-target"><img src="assets/img/badges/rover/PHOTOGRAPHER.jpg" width="100%" onclick="showTable('photographerReqTable')"  /></td>
                                 <td id="pollutionControlReq" class="hover-target"><img src="assets/img/badges/rover/POLLUTION CONTROL.jpg" width="100%" onclick="showTable('pollutionControlReqTable')"  /></td>
                                 <td id="populationEducationReq" class="hover-target"><img src="assets/img/badges/rover/POPULATION EDUCATION.jpg" width="100%" onclick="showTable('populationEducationReqTable')"  /></td>
                                 <td id="publicSpeakerReq" class="hover-target"><img src="assets/img/badges/rover/PUBLIC SPEAKER.jpg" width="100%" onclick="showTable('publicSpeakerReqTable')"  /></td>
                                 <td id="ramblerReq" class="hover-target"><img src="assets/img/badges/rover/RAMBLER.jpg" width="100%" onclick="showTable('ramblerReqTable')"  /></td>
                                 <td id="rockClimberReq" class="hover-target"><img src="assets/img/badges/rover/ROCK CLIMBER.jpg" width="100%" onclick="showTable('rockClimberReqTable')"  /></td>
                            </tr>
                            <tr>
                                <th>PERSONALITY DEVELOPMENT</th>
                                <th>PHOTOGRAPHER</th>
                                <th>POLLUTION CONTROL</th>
                                <th>POPULATION EDUCATION</th>
                                <th>PUBLIC SPEAKER</th>
                                <th>RAMBLER</th>
                                <th>ROCK CLIMBER</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="ruralWorkerReq" class="hover-target"><img src="assets/img/badges/rover/RURAL WORKER.jpg" width="100%" onclick="showTable('ruralWorkerReqTable')"  /></td>
                                 <td id="sanitationPromoterReq" class="hover-target"><img src="assets/img/badges/rover/SANITATION PROMOTOR.jpg" width="100%" onclick="showTable('sanitationPromoterReqTable')"   /></td>
                                 <td id="secondKnotReq" class="hover-target"><img src="assets/img/badges/rover/SECOND KNOT.jpg" width="100%" onclick="showTable('secondKnotReqTable')"  /></td>
                                 <td id="selfDefenceReq" class="hover-target"><img src="assets/img/badges/rover/SELF DEFENCE.jpg" width="100%" onclick="showTable('selfDefenceReqTable')"  /></td>
                                 <td id="soilConservationReq" class="hover-target"><img src="assets/img/badges/rover/SOIL CONSERVATION.jpg" width="100%" onclick="showTable('soilConservationReqTable')"  /></td>
                                 <td id="sportsmanReq" class="hover-target"><img src="assets/img/badges/rover/SPORTSMAN.jpg" width="100%" onclick="showTable('sportsmanReqTable')"  /></td>
                                 <td id="tailorReq" class="hover-target"><img src="assets/img/badges/rover/TAILOR.jpg" width="100%" onclick="showTable('tailorReqTable')"  /></td>
                            </tr>
                            <tr>
                                <th>RURAL WORKER</th>
                                <th>SANITATION PROMOTOR</th>
                                <th>SECOND KNOT</th>
                                <th>SELF DEFENCE</th>
                                <th>SOIL CONSERVATION</th>
                                <th>SPORTSMAN</th>
                                <th>TAILOR</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="webSafetyReq" class="hover-target"><img src="assets/img/badges/rover/WEB SAFETY.jpg" width="100%" onclick="showTable('webSafetyReqTable')"  /></td>
                                 <td id="worldConservationReq" class="hover-target"><img src="assets/img/badges/rover/WORLD CONSERVATION.jpg" width="100%" onclick="showTable('worldConservationReqTable')"  /></td>
                                 <td id="worldFriendshipReq" class="hover-target"><img src="assets/img/badges/rover/WORLD FRIENDSHIP.jpg" width="100%" onclick="showTable('worldFriendshipReqTable')"  /></td>
                                 <td id="worldScoutEnvReq" class="hover-target"><img src="assets/img/badges/rover/WORLD SCOUT ENVIRONMENT.jpg" width="100%" onclick="showTable('worldScoutEnvReqTable')"  /></td>
                                 <td id="yogaInstructorReq" class="hover-target"><img src="assets/img/badges/rover/YOGA INSTRUCTOR.jpg" width="100%" onclick="showTable('yogaInstructorReqTable')"  /></td>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <th>WEB SAFETY</th>
                                <th>WORLD CONSERVATION</th>
                                <th>WORLD FRIENDSHIP</th>
                                <th>WORLD SCOUT ENVIRONMENT</th>
                                <th>YOGA INSTRUCTOR</th>
                                <th colspan="2">&nbsp;</th>
                            </tr>
                        </table>
                        <div class="info-box" id="infoBox"></div>
                    </div>
                </div>
                
            </div>
            <p>&nbsp;</p>
        </div>
    </section>
    <table id="aidsAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/AIDS AWARENESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Aids Awareness</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Understanding HIV/AIDS transmission, prevention, and societal myths.</td></tr>
        <tr><td>2. Organizing public awareness programs, rallies, and events.</td></tr>
    </table>
    
    <table id="airMechanicTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/AIR MECHANIC.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Air Mechanic</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Familiarity with aircraft maintenance, safety, and operational procedures.</td></tr>
        <tr><td>2. Knowledge of technical manuals and engine mechanics.</td></tr>
    </table>
    
    <table id="airSpotterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/AIR SPOTTER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Air Spotter</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Identifying military and civil aircraft.</td></tr>
        <tr><td>2. Building airplane models for educational purposes.</td></tr>
    </table>
    
    <table id="airmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/AIRMAN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Airman</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Understanding air traffic and radar signals.</td></tr>
        <tr><td>2. Operating control panels and piloting aircraft.</td></tr>
    </table>
    
    <table id="athleteTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/ATHLETE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Athlete</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Demonstrating physical fitness and excelling in specific athletic benchmarks.</td></tr>
        <tr><td>2. Regular outdoor exercises and participation in athletic events.</td></tr>
    </table>
    
    <table id="aviatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/AVIATOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Aviator</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Knowledge of aerodromes, flight theory, and model airplane construction.</td></tr>
        <tr><td>2. Demonstrating safe practices near aircraft.</td></tr>
    </table>
    
    <table id="bloodDonorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/BLOOD DONOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Blood Donor</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Educating about blood donation, organizing donation drives, and personally donating blood.</td></tr>
    </table>
    
    <table id="boxerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/BOXER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Boxer</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Emphasizing fitness, hydration, and safety during boxing training.</td></tr>
        <tr><td>2. Competing at various levels with proper coaching.</td></tr>
    </table>
    
    <table id="cellPhoneMechanicTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/CELL PHONE MECHANIC.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cell Phone Mechanic</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Technical knowledge of mobile phones, operating systems, and repair.</td></tr>
        <tr><td>2. Hands-on training in mobile phone troubleshooting and networking.</td></tr>
    </table>
    
    <table id="civilDefenceTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/CIVIL DEFENCE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Civil Defence</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Familiarity with local civil defense resources and emergency response.</td></tr>
        <tr><td>2. Training in fire-fighting, first aid, and rescue techniques.</td></tr>
    </table>
    
    <table id="communityWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/COMMUNITY WORKER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Community Worker</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Engaging in community development projects.</td></tr>
        <tr><td>2. Organizing immunization camps and promoting local initiatives.</td></tr>
    </table>
    
    <table id="computerOperatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/COMPUTER OPERATOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Computer Operator</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Knowledge about the history of computers.</td></tr>
        <tr><td>2. Proficiency in MS Office and at least 3 months of data entry experience.</td></tr>
        <tr><td>3. Educate at least 10 local youths in basic computer skills.</td></tr>
        <tr><td>4. Knowledge of various software applications and their uses.</td></tr>
    </table>
    
    <table id="climberTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/CLIMBER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Climber</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Knowledge of mountainous areas, with at least 4 km radius familiarity.</td></tr>
        <tr><td>2. Ability to draw sketches and identify peaks.</td></tr>
        <tr><td>3. Competence in using a compass and survey maps.</td></tr>
        <tr><td>4. Experience hiking at least 1200 meters for a week with consecutive nights.</td></tr>
        <tr><td>5. Completion of a Basic Mountaineering course.</td></tr>
    </table>
    
    <table id="desertFolkTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/DESERT FOLK.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Desert Folk</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Knowledge about life in the desert: geography, crops, irrigation, and water conservation methods.</td></tr>
        <tr><td>2. Participation in anti-locust campaigns or social services.</td></tr>
    </table>
    <table id="disasterManagementTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/DISASTER MANAGEMENT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Disaster Management</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Understanding disaster definitions and types (natural and man-made).</td></tr>
        <tr><td>2. Knowledge of disaster management agencies.</td></tr>
        <tr><td>3. Understanding disaster preparedness tips.</td></tr>
        <tr><td>4. Ability to explain relief operations and the role of Rovers.</td></tr>
        <tr><td>5. Knowledge of Civil Defence, Fire Brigade, and Ham Services.</td></tr>
        <tr><td>6. First-aid, rescue services, and trauma care.</td></tr>
        <tr><td>7. Communication through HAM, telecommunications, and the internet.</td></tr>
        <tr><td>8. Knowledge of rehabilitative methods and support agencies.</td></tr>
        <tr><td>9. Participation in relief operations.</td></tr>
    </table>
    
    <table id="disasterPreparednessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/DISASTER PREPAREDNESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Disaster Preparedness</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Knowledge of disaster types.</td></tr>
        <tr><td>2. Completion of a Disaster Management course.</td></tr>
        <tr><td>3. Awareness of Civil Defense and Rescue methods.</td></tr>
        <tr><td>4. Organization of public awareness campaigns on disaster precautions.</td></tr>
    </table>
    
    <table id="ecologistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/ECOLOGIST.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Ecologist</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Awareness of ecological balance agencies.</td></tr>
        <tr><td>2. Advocacy against tree cutting and environmental pollution.</td></tr>
        <tr><td>3. Organization of Van Mahotsav and pollution awareness programs.</td></tr>
        <tr><td>4. Work on solving environmental issues like soil erosion, tree cutting, and water wastage.</td></tr>
        <tr><td>5. Organization of exhibitions or street plays for ecological awareness.</td></tr>
        <tr><td>6. Participation in environmental events like Earth Day.</td></tr>
    </table>
    
    <table id="energyConservatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/ENERGY CONSERVATOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Energy Conservator</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Knowledge of energy sources and conservation methods.</td></tr>
        <tr><td>2. Awareness of non-conventional energy resources.</td></tr>
        <tr><td>3. Understanding of the electricity supply system and its conservation.</td></tr>
        <tr><td>4. Promotion of solar energy use and government schemes.</td></tr>
        <tr><td>5. Report on energy saved over three months.</td></tr>
    </table>
    
    <table id="explorerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/EXPLORER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Explorer</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>1. Ability to read and interpret maps.</td></tr>
        <tr><td>2. Identification of important locations on maps.</td></tr>
        <tr><td>3. Completion of a 75 km hike or trek in 5 days with exploration.</td></tr>
        <tr><td>4. Guiding a group of 4 to the same place.</td></tr>
        <tr><td>5. Documentation of flora and fauna in the explored area.</td></tr>
        <tr><td>6. Knowledge of the geographical features of the site.</td></tr>
    </table>
    <table id="familyLifeEducatorReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FAMILY LIFE EDUCATOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Family Life Educator Requirements</th></tr>
        <tr><td>Teaching families the skills for healthy family functioning.</td></tr>
        <tr><td>Educating the locality on the adverse effects of large families.</td></tr>
        <tr><td>Organizing campaigns on substance abuse, domestic violence, or child abuse.</td></tr>
        <tr><td>Arranging family life education exhibitions.</td></tr>
        <tr><td>Motivating families to adopt family welfare programs and population control schemes.</td></tr>
    </table>
    
    <table id="fashionDesignerReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FASHION DESIGNER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Fashion Designer Requirements</th></tr>
        <tr><td>Knowledge about various areas of fashion designing.</td></tr>
        <tr><td>Understanding terms related to fashion designing.</td></tr>
        <tr><td>Draw four designs of basic clothing items such as a plain frock, blouse, T-shirt, or ladies' top.</td></tr>
        <tr><td>List at least five fashion designing institutions.</td></tr>
        <tr><td>Prepare and showcase a basic T-shirt or ladies' top (for kids aged 5 to 8 years).</td></tr>
        <tr><td>Apply principles of design – line, shape, form, color, and texture.</td></tr>
        <tr><td>Knowledge of design principles such as balance, proportion, and harmony.</td></tr>
        <tr><td>Basic concepts of designing skirts or trousers.</td></tr>
    </table>
    
    <table id="fineArtReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FINE ART.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Fine Art Requirements</th></tr>
        <tr><td>A Rover/Ranger may choose one subject from the following:</td></tr>
        <tr><td>Drawing and Painting: Sketching, proportion sketching, light & shade, still-life, and landscape painting.</td></tr>
        <tr><td>Sculpture: Relief and round sculpture, clay modeling, terra-cotta, carving in wood and stone, bronze casting, graphics.</td></tr>
        <tr><td>Applied Arts: Industrial design, graphic design, fashion design, interior design, decorative arts, architecture, photography.</td></tr>
        <tr><td>Commercial Arts: Prepare a magazine or newspaper cover page design.</td></tr>
        <tr><td>Display and exhibit the masterwork in a training center or exhibition, ensuring it is started in the presence of the examiner.</td></tr>
    </table>
    
    <table id="firstAiderReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FIRST AIDER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>First Aider Requirements</th></tr>
        <tr><td>Knowledge of the principles and golden rules of first aid.</td></tr>
        <tr><td>Know how to help someone whose clothes have caught fire.</td></tr>
        <tr><td>Demonstrate a mock drill for cloth fire in your locality.</td></tr>
        <tr><td>Train crew members on how to rescue a person from a fire or poisonous gases.</td></tr>
        <tr><td>Learn life-saving skills: throwing a life line, rescuing from drowning, and resuscitation (ABC).</td></tr>
        <tr><td>Serve a three-month campaign at a health or first aid center and submit a report.</td></tr>
    </table>
    
    <table id="firstKnotReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FIRST KNOT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>First Knot Requirements</th></tr>
        <tr><td>Knowledge of types of ropes and their parts.</td></tr>
        <tr><td>Understand hitches, bends, bights, and stopper knots.</td></tr>
        <tr><td>Know how to tie and use various knots such as Double Sheet Bend, Tautline Hitch, Thief Knot, and others.</td></tr>
        <tr><td>Earn the Scout Pioneer Badge.</td></tr>
    </table>
    
    <table id="flightStewardReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FLIGHT STEWARD.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Flight Steward Requirements</th></tr>
        <tr><td>Qualifications: At least 12th standard, height requirements (154.5 cm for Air Hostess, 170 cm for Flight Steward), and normal vision (6/24 in each eye).</td></tr>
        <tr><td>Demonstrate communication skills and knowledge of English and Hindi.</td></tr>
        <tr><td>Knowledge of guest reception and care.</td></tr>
        <tr><td>Skills in serving food and beverages.</td></tr>
        <tr><td>Awareness of general knowledge and current affairs.</td></tr>
        <tr><td>Understand the role and responsibilities of an air hostess.</td></tr>
        <tr><td>Knowledge of airlines operating in India and institutes providing training for air hostesses and flight stewards.</td></tr>
    </table>
    
    <table id="foresterReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FORESTER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Forester Requirements</th></tr>
        <tr><td>Knowledge of forests, growth processes, and the impact of forests on life.</td></tr>
        <tr><td>Ability to identify trees based on leaves, trunk, and shape.</td></tr>
        <tr><td>List the uses of at least 50 trees.</td></tr>
        <tr><td>Conduct awareness programs on deforestation and its effects.</td></tr>
        <tr><td>List alternative fuels to replace wood.</td></tr>
        <tr><td>Understand the greenhouse effect and types of forests.</td></tr>
        <tr><td>Advocate for the judicious use of wood and demonstrate alternatives during campfires.</td></tr>
        <tr><td>Observe World Forest Day and participate in tree plantation programs (plant at least 20 trees).</td></tr>
    </table>
    
    <table id="freeBeingMeReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/FREE BEING ME.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Free Being Me Requirements</th></tr>
        <tr><td>Understand the concept of Free Being Me (FBM).</td></tr>
        <tr><td>Complete the Peer Educator Workshop for FBM.</td></tr>
        <tr><td>Lead at least 50 Scouts/Guides to earn their FBM badge.</td></tr>
        <tr><td>Ensure at least 20 Scouts/Guides register in the MOP.</td></tr>
        <tr><td>Upload at least 200 hours of service reports to the MOP site.</td></tr>
    </table>
    
    <table id="gymnastReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/GYMNAST.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Gymnast Requirements</th></tr>
        <tr><td>Perform basic gymnastic exercises with proper technique.</td></tr>
        <tr><td>Attend gymnastic classes at school or approved physical training.</td></tr>
        <tr><td>Demonstrate skills on narrow balance bars and free-standing exercises.</td></tr>
        <tr><td>Perform climbing, handstands, or somersaults on bars or improvised apparatus.</td></tr>
    </table>
    <table id="hairDresserReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/HAIR DRESSER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Hair Dresser Requirements</th></tr>
        <tr><td>Knowledge of hair cutting, shaving, and related responsibilities.</td></tr>
        <tr><td>Visit a local parlor to learn about hair treatments, massages, coloring, and shampoos.</td></tr>
        <tr><td>Change the hairstyle of a Rover/Ranger during cultural events and submit a report.</td></tr>
        <tr><td>Learn and perform hair dyeing for at least two people.</td></tr>
    </table>
    
    <table id="heritageReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/HERITAGE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Heritage Requirements</th></tr>
        <tr><td><strong>Log Book:</strong> Document information on:</td></tr>
        <tr><td>Physical environment of India: famous hills, rivers, trees, plants, birds, rare flora and fauna, and seasons.</td></tr>
        <tr><td>Indian art, culture, and heritage: famous architectural styles, sculptures, worship places, music, dances, literature, and famous poets.</td></tr>
        <tr><td><strong>Practical Work:</strong> Complete any four of the following:</td></tr>
        <tr><td>Educate 5 people in your locality about Indian art, culture, and social development.</td></tr>
        <tr><td>Know about government and non-government agencies maintaining and restoring art, monuments, and archaeological ruins.</td></tr>
        <tr><td>Organize a competition/exhibition/quiz on cultural heritage topics.</td></tr>
        <tr><td>Write about wild animal habitats in India.</td></tr>
        <tr><td>Adopt an archaeological site or monument for two months to help maintain it.</td></tr>
        <tr><td>Serve as a guide to local school groups and take them to a monument or heritage site.</td></tr>
    </table>
    
    <table id="itReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/INFORMATION TECHNOLOGY.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Information Technology Requirements</th></tr>
        <tr><td>Knowledge about Operating systems and its concepts.</td></tr>
        <tr><td>Knowledge about Data storage and classify them.</td></tr>
        <tr><td>Have practical knowledge of the following software: Photoshop or Corel Draw.</td></tr>
        <tr><td>List the various functions of a Database.</td></tr>
        <tr><td>Know about at least 10 websites and their uses.</td></tr>
        <tr><td>Convince your Unit members to have their own email ID and compose emails.</td></tr>
        <tr><td>Explain the telecommunication medium with various examples.</td></tr>
        <tr><td>Explain the Latest operating system by Microsoft and its features.</td></tr>
        <tr><td>Demonstrate the use of the Internet and explain its importance.</td></tr>
        <tr><td>List the various types of Protocols in the Internet. Submit the diary to the examiner.</td></tr>
    </table>
    <table id="journalistReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/JOURNALIST.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Journalist Requirements</th></tr>
        <tr><td>Produce a report for at least two pages about group/Local/District activities.</td></tr>
        <tr><td>Prepare a report of any of the following events: lecture, debate, discussion, party, or rally.</td></tr>
        <tr><td>Serve as a scribe at least six occasions.</td></tr>
        <tr><td>Edit and submit any speech or report to the satisfaction of the examiner.</td></tr>
        <tr><td>Serve on the editorial staff of a paper or magazine for at least six months.</td></tr>
        <tr><td>Understand printer’s corrections signs and proofread at least one book or magazine.</td></tr>
        <tr><td>Prepare a press release on an important event and get it published in a newspaper.</td></tr>
    </table>
    
    <table id="literacyReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/LITERACY.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Literacy Requirements</th></tr>
        <tr><td>Organize a literacy drive for adults in the village/locality.</td></tr>
        <tr><td>Organize a survey and motivate parents to ensure no girl is deprived of education.</td></tr>
        <tr><td>Help/start a night school for adults/girls/dropouts.</td></tr>
        <tr><td>Teach the "Three R's" (Reading, Writing, and Arithmetic) to at least ten illiterate people.</td></tr>
        <tr><td>Prepare at least 10 posters to motivate Adult Literacy and Girl Education campaigns.</td></tr>
        <tr><td>Arrange an exhibition with posters published by Government and NGOs.</td></tr>
        <tr><td>Organize a Nukkad Natak/skit for awareness.</td></tr>
    </table>
    
    <table id="modellingReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/MODELLING.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Modelling Requirements</th></tr>
        <tr><td>Focus on maintaining clear skin, healthy hair, and fitness. Show progress in these areas.</td></tr>
        <tr><td>Decide on the kind of model you want to be.</td></tr>
        <tr><td>Visit a modeling agency/studio for two weeks and take snapshots like a model.</td></tr>
        <tr><td>Be professional, polite, and courteous.</td></tr>
        <tr><td>Develop relationships with photographers and prepare a profile with at least 100 photographs.</td></tr>
        <tr><td>Organize and participate in local/college-level modeling competitions or fashion shows.</td></tr>
    </table>
    <table id="motorMechanicReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/MOTOR MECHANIC.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Motor Mechanic Requirements</th></tr>
        <tr><td>Understand the working of an internal combustion engine and know the names and functions of all principal parts.</td></tr>
        <tr><td>Demonstrate the ability to:</td></tr>
        <tr><td>- Oil & grease chassis points.</td></tr>
        <tr><td>- Top up the battery.</td></tr>
        <tr><td>- Adjust brakes.</td></tr>
        <tr><td>- Replace a car wheel.</td></tr>
        <tr><td>- Check ignition timing, clean, and test spark plugs.</td></tr>
        <tr><td>- Dismantle, clean, reassemble, and adjust a carburetor.</td></tr>
        <tr><td>Maintain kilometer records of petrol consumption.</td></tr>
        <tr><td>Conduct a systematic check on a car that won’t start and determine the fault.</td></tr>
        <tr><td>Hold a driving license and drive a four-wheeler for at least 50 km.</td></tr>
    </table>
    
    <table id="personalityDevelopmentReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/PERSONALITY DEVELOPMENT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Personality Development Requirements</th></tr>
        <tr><td>Cultivate pleasant manners, traits, skills, perseverance, tolerance, and confidence.</td></tr>
        <tr><td>Have knowledge of the subjects required for personality development and show progress.</td></tr>
        <tr><td>Demonstrate good communication skills.</td></tr>
        <tr><td>Help at least 5 members of your unit with their personality development.</td></tr>
    </table>
    
    <table id="photographerReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/PHOTOGRAPHER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Photographer Requirements</th></tr>
        <tr><td>Take and print eight separate subjects: two interiors, two landscapes, and two instantaneous photographs.</td></tr>
        <tr><td>Know the theory and use of lenses, digital cameras, and action of developers.</td></tr>
        <tr><td>Prepare an album (soft copy or hard copies) of photographs from Rover/Ranger activities and natural scenes.</td></tr>
        <tr><td>Work as a photographer at any local, district, state, or national event of Bharat Scouts and Guides.</td></tr>
    </table>
    
    <table id="pollutionControlReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/POLLUTION CONTROL.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Pollution Control Requirements</th></tr>
        <tr><td>Have knowledge about various types of pollution and how to control them.</td></tr>
        <tr><td>Know about Government departments, NGOs, and international agencies working for pollution control.</td></tr>
        <tr><td>Prepare a poster or 20 slogans related to pollution problems.</td></tr>
        <tr><td>Organize a campaign to control pollution in your locality.</td></tr>
        <tr><td>Organize a quiz to educate children about pollution control.</td></tr>
    </table>
    <table id="populationEducationReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/POPULATION EDUCATION.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Population Education Requirements</th></tr>
        <tr><td>Educate people about:</td></tr>
        <tr><td>- The rights of a child.</td></tr>
        <tr><td>- The adverse effects of having more children (on children, mother, family, and community).</td></tr>
        <tr><td>- National problems due to population explosion.</td></tr>
        <tr><td>Motivate five persons to accept Family Welfare Programme.</td></tr>
        <tr><td>Promote Family Planning in areas where there is a need.</td></tr>
        <tr><td>Arrange an exhibition with posters published by the UNO.</td></tr>
    </table>
    
    <table id="publicSpeakerReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/PUBLIC SPEAKER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Public Speaker Requirements</th></tr>
        <tr><td>Prepare a list of important elements to be considered in public speaking and understand the audience.</td></tr>
        <tr><td>Prepare a talk on any five of the following subjects:</td></tr>
        <tr><td>- Social problems (dowry, female infanticide, communal riots).</td></tr>
        <tr><td>- Environmental issues.</td></tr>
        <tr><td>- Great political leaders of India/world.</td></tr>
        <tr><td>- Problems related to children (child labor, child abuse, child marriages).</td></tr>
        <tr><td>- Cultural variations in India.</td></tr>
        <tr><td>- Role of Media in India.</td></tr>
        <tr><td>- Religious tolerance.</td></tr>
        <tr><td>- Career development.</td></tr>
        <tr><td>Give a talk to a group of audience for 10 minutes on any subject of your choice.</td></tr>
        <tr><td>Give a talk to a group of audience for 15 minutes on any subject given by the examiner.</td></tr>
    </table>
    
    <table id="ramblerReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/RAMBLER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rambler Requirements</th></tr>
        <tr><td>Competency to instruct a Scout on requirements for the following proficiency badges: Camper, Climber, Explorer, Hiker, Pioneer.</td></tr>
        <tr><td>Qualified in first aid (Ambulance man Badge of Scouts).</td></tr>
        <tr><td>Walk, kayak, or cycle a total of 161 km or 300 km with overnight stays, keeping a log with details.</td></tr>
        <tr><td>Provide valuable information about the route, places of interest, camping, and safety.</td></tr>
    </table>
    
    <table id="rockClimberReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/ROCK CLIMBER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rock Climber Requirements</th></tr>
        <tr><td>Completed 16 years of age.</td></tr>
        <tr><td>Knowledge of climbing techniques, gear, and communication skills for emergencies.</td></tr>
        <tr><td>First aid knowledge for rock climbing emergencies.</td></tr>
        <tr><td>Participate in mountaineering programs and submit a report with evidence.</td></tr>
    </table>
    <table id="ruralWorkerReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/RURAL WORKER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rural Worker Requirements</th></tr>
        <tr><td>Knowledge of village details like area, population, traditions, sanitation, etc.</td></tr>
        <tr><td>Record continuous service to the village, including literacy, sanitation, farming, etc., for at least six months.</td></tr>
        <tr><td>Work for health campaigns, immunization, and community development.</td></tr>
    </table>
    
    <table id="sanitationPromoterReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/SANITATION PROMOTOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sanitation Promoter Requirements</th></tr>
        <tr><td>Help improve sanitation in the locality by educating people about clean water, food hygiene, waste disposal, and latrine construction.</td></tr>
        <tr><td>Promote healthy living practices, including proper waste disposal and water purification.</td></tr>
    </table>
    
    <table id="secondKnotReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/SECOND KNOT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Second Knot Requirements</th></tr>
        <tr><td>Learn to tie and understand the uses of:</td></tr>
        <tr><td>- Nautical Knot</td></tr>
        <tr><td>- Carrick Bend</td></tr>
        <tr><td>- Sailor’s Knots</td></tr>
        <tr><td>- Monkey Fist Knot</td></tr>
        <tr><td>- Hangman’s Knot</td></tr>
    </table>
    
    <table id="selfDefenceReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/SELF DEFENCE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Self Defence Requirements</th></tr>
        <tr><td>Karate: Sequential training under a qualified instructor. Learn stances, punches, breathing techniques, and defense against grabs.</td></tr>
        <tr><td>Judo: Learn techniques like break falling, balance breaking, throws, and self-defense maneuvers.</td></tr>
        <tr><td>Kungfoo: Earn a White Belt and demonstrate defense against attacks.</td></tr>
    </table>
    
    <table id="soilConservationReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/SOIL CONSERVATION.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Soil Conservation Requirements</th></tr>
        <tr><td>Understand soil erosion and conservation techniques.</td></tr>
        <tr><td>Study the local soil erosion problem and participate in conservation activities for at least 24 hours.</td></tr>
        <tr><td>Plant and care for saplings, including fruit-bearing plants, for at least three months.</td></tr>
        <tr><td>Knowledge of local conservation organizations and methods.</td></tr>
    </table>
    
    <table id="sportsmanReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/SPORTSMAN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sportsman Requirements</th></tr>
        <tr><td>Study the life history of great sportsmen.</td></tr>
        <tr><td>Knowledge of sports rules (National/International) for at least four sports.</td></tr>
        <tr><td>Show proficiency in two selected sports (one from each group).</td></tr>
        <tr><td>Participate in or attend a coaching camp for at least three months.</td></tr>
    </table>
    <table id="tailorReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/TAILOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Tailor Requirements</th></tr>
        <tr><td>Knowledge of cutting and stitching simple garments.</td></tr>
        <tr><td>Stitch a blouse, shirt, or pair of knickers for the exam.</td></tr>
        <tr><td>Learn how to make buttonholes, set gathers, and patch garments.</td></tr>
        <tr><td>Be able to stitch your own uniform.</td></tr>
    </table>
    
    <table id="webSafetyReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/WEB SAFETY.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Web Safety Requirements</th></tr>
        <tr><td>Know about software licensing, antivirus software, and internet security.</td></tr>
        <tr><td>Promote web safety through social media and campaigns.</td></tr>
        <tr><td>Conduct a web safety campaign and submit a report.</td></tr>
    </table>
    
    <table id="worldConservationReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/WORLD CONSERVATION.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Conservation Requirements</th></tr>
        <tr><td>Understand ecological terms and the balance of nature.</td></tr>
        <tr><td>Study the effects of pollution, wildlife protection, and flood control methods.</td></tr>
        <tr><td>Take part in a conservation project or work with conservation agencies.</td></tr>
        <tr><td>Understand laws related to environmental protection and wildlife conservation.</td></tr>
    </table>
    
    <table id="worldFriendshipReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/WORLD FRIENDSHIP.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Friendship Requirements</th></tr>
        <tr><td>Knowledge of geography, history, and culture of at least three countries.</td></tr>
        <tr><td>Correspond regularly with a Rover from another country for at least one year.</td></tr>
        <tr><td>Prepare a log on the international aspect of Scouting.</td></tr>
        <tr><td>Participate in international Scouting activities or entertain a Rover from abroad.</td></tr>
    </table>
    
    <table id="worldScoutEnvReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/WORLD SCOUT ENVIRONMENT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Scout Environment Requirements</th></tr>
        <tr><td>Learn about local water and air quality and participate in environmental conservation projects.</td></tr>
        <tr><td>Observe and record changes in natural areas, interdependencies in nature, and harmful substances in the environment.</td></tr>
        <tr><td>Work on local environmental issues such as pollution or deforestation.</td></tr>
    </table>
    
    <table id="yogaInstructorReqTable" style="display: none;">
        <tr><th><img src="assets/img/badges/rover/YOGA INSTRUCTOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Yoga Instructor Requirements</th></tr>
        <tr><td>Complete a basic Yoga instructor training.</td></tr>
        <tr><td>Teach Yoga Asanas, ensuring proper form and injury prevention.</td></tr>
        <tr><td>Demonstrate knowledge of the history of Yoga and Asanas, and create a booklet for distribution.</td></tr>
    </table>

<!-- Popup Container -->
<div id="popupContainer" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:white; border:1px solid #ccc; padding:20px; z-index:999; border-radius:10px;">
    <span style="cursor:pointer; float:right; font-size:20px;" onclick="closePopup()">&#10006;</span>
    <div id="popupContent"></div>
</div>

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
    
    <script>
    function showTable(tableId) {
        const tableContent = document.getElementById(tableId).innerHTML;
        document.getElementById('popupContent').innerHTML = '<table class="table table-bordered">' + tableContent + '</table>';
        document.getElementById('popupContainer').style.display = 'block';
        document.getElementById('overlay').style.display = 'block';
    }
    
    function closePopup() {
        document.getElementById('popupContainer').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    }
    </script>
</body>
</html>