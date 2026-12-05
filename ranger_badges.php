<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include_once "includes/head.php"; ?>
</head>

<style>
    .info-box {
        display: none;
        position: absolute;
        background: linear-gradient(135deg, #3b5999, #2575fc);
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

    /* Optional: Make sure info-box does not overflow out of the viewport */
    .info-box.visible {
        display: block;
    }
    
    .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .hover-target img {
    cursor: pointer;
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
    <section id="about_us_top" class="section_padding" style="padding-top:0px;">
        <div class="container">
            <div class="row">
                <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                    <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Ranger Proficiency Badges</h2>
                    <p style="font-weight:bold;text-align:center;">Holder of a Proficiency Badge should always keep her knowledge up-to-date. If not found sby an appropriate authority the badge can be withdrawn.</p>
                </div>
                <div class="table-container" style="padding:10px; border:1px solid #eee; border-radius:10px;">
                        
                         <table class="table table-bordered" style="max-width:100%;">
                            <tr>
                                <td id="aidsAwareness" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/ranger/Aids awareness.jpg" width="100%" onclick="showTable('aidsAwarenessTable')" /></td>
                                <td style="width:14.14%;"><img src="assets/img/badges/ranger/Air hostress.jpg" width="100%"/></td>
                                <td id="airMechanic" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/ranger/air mechanic.jpg" width="100%" onclick="showTable('airMechanicTable')" /></td>
                                <td id="airSpotter" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/ranger/AIR SPOTTER.jpg" width="100%" onclick="showTable('airSpotterTable')" /></td>
                                <td id="airman" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/ranger/AIRMAN.jpg" width="100%" onclick="showTable('airmanTable')" /></td>
                                <td id="athlete" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/ranger/ATHLETE.jpg" width="100%" onclick="showTable('athleteTable')" /></td>
                                <td id="aviator" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/ranger/AVIATOR.jpg" width="100%" onclick="showTable('aviatorTable')" /></td>
                            </tr>
                            <tr>
                                <th>AIDS AWARENESS</th>
                                <th>AIR HOSTRESS</th>
                                <th>AIR MECHANIC</th>
                                <th>AIR SPOTTER</th>
                                <th>AIRMAN</th>
                                <th>ATHLETE</th>
                                <th>AVIATOR</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="beautician" class="hover-target"><img src="assets/img/badges/ranger/BEAUTICIAN.jpg" width="100%" onclick="showTable('beauticianTable')" /></td>
                                 <td id="bloodDonor" class="hover-target"><img src="assets/img/badges/ranger/BLOOD DONOR.jpg" width="100%" onclick="showTable('bloodDonorTable')" /></td>
                                 <td id="boxer" class="hover-target"><img src="assets/img/badges/ranger/BOXER.jpg" width="100%" onclick="showTable('boxerTable')" /></td>
                                 <td id="cellPhoneMechanic" class="hover-target"><img src="assets/img/badges/ranger/CELL PHONE MECHANIC.jpg" width="100%" onclick="showTable('cellPhoneMechanicTable')" /></td>
                                 <td id="desertFolk" class="hover-target"><img src="assets/img/badges/ranger/DESERT FOLK.jpg" width="100%" onclick="showTable('desertFolkTable')" /></td>
                                 <td id="disasterManagement" class="hover-target"><img src="assets/img/badges/ranger/DISASTER MANGEMENT.jpg" width="100%" onclick="showTable('disasterManagementTable')" /></td>
                                 <td id="disasterPreparedness" class="hover-target"><img src="assets/img/badges/ranger/DISASTER PREPAREDNESS.jpg" width="100%" onclick="showTable('disasterPreparednessTable')" /></td>
                            </tr>
                            <tr>
                                <th>BEAUTICIAN</th>
                                <th>BLOOD DONOR</th>
                                <th>BOXER</th>
                                <th>CELL PHONE MECHANIC</th>
                                <th>DESERT FOLK</th>
                                <th>DISASTER MANAGEMENT</th>
                                <th>DISASTER PREPAREDNESS</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="ecologist" class="hover-target"><img src="assets/img/badges/ranger/ECOLOGIST.jpg" width="100%" onclick="showTable('ecologistTable')" /></td>
                                 <td id="energyConservator" class="hover-target"><img src="assets/img/badges/ranger/ENERGY CONSERVATOR.jpg" width="100%" onclick="showTable('energyConservatorTable')" /></td>
                                 <td id="explorer" class="hover-target"><img src="assets/img/badges/ranger/EXPLORER.jpg" width="100%" onclick="showTable('explorerTable')" /></td>
                                 <td id="familyLifeEducator" class="hover-target"><img src="assets/img/badges/ranger/FAMILY LIFE EDUCATOR.jpg" width="100%" onclick="showTable('familyLifeEducatorTable')" /></td>
                                 <td id="fashionDesigner" class="hover-target"><img src="assets/img/badges/ranger/FASHION DESIGNER.jpg" width="100%" onclick="showTable('fashionDesignerTable')" /></td>
                                 <td id="fineArts" class="hover-target"><img src="assets/img/badges/ranger/FINE ART.jpg" width="100%" onclick="showTable('fineArtsTable')" /></td>
                                 <td id="firstAider" class="hover-target"><img src="assets/img/badges/ranger/FIRST AIDER.jpg" width="100%" onclick="showTable('firstAiderTable')" /></td>
                            </tr>
                            <tr>
                                <th>ECOLOGIST</th>
                                <th>ENERGY CONSERVATOR</th>
                                <th>EXPLORER</th>
                                <th>FAMILY LIFE EDUCATOR</th>
                                <th>FASHION DESIGNER</th>
                                <th>FINE ART</th>
                                <th>FIRST AIDER</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="firstKnot" class="hover-target"><img src="assets/img/badges/ranger/FIRST KNOT.jpg" width="100%" onclick="showTable('firstKnotTable')" /></td>
                                 <td id="forester" class="hover-target"><img src="assets/img/badges/ranger/FORESTER.jpg" width="100%" onclick="showTable('foresterTable')" /></td>
                                 <td id="fbm" class="hover-target"><img src="assets/img/badges/ranger/FREE BEING ME.jpg" width="100%" onclick="showTable('fbmTable')" /></td>
                                 <td id="gymnast" class="hover-target"><img src="assets/img/badges/ranger/GYMNAST.jpg" width="100%" onclick="showTable('gymnastTable')" /></td>
                                 <td id="hairDresser" class="hover-target"><img src="assets/img/badges/ranger/HAIR DRESSER.jpg" width="100%" onclick="showTable('hairDresserTable')" /></td>
                                 <td id="heritage" class="hover-target"><img src="assets/img/badges/ranger/HERITAGE.jpg" width="100%" onclick="showTable('heritageTable')" /></td>
                                 <td id="hostess" class="hover-target"><img src="assets/img/badges/ranger/HOSTESS.jpg" width="100%" onclick="showTable('hostessTable')" /></td>
                            </tr>
                            <tr>
                                <th>FIRST KNOT</th>
                                <th>FORESTER</th>
                                <th>FREE BEING ME</th>
                                <th>GYMNAST</th>
                                <th>HAIR DRESSER</th>
                                <th>HERITAGE</th>
                                <th>HOSTESS</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="it" class="hover-target"><img src="assets/img/badges/ranger/INFORMATION TECHNOLOGY.jpg" width="100%" onclick="showTable('itTable')" /></td>
                                 <td id="journalist" class="hover-target"><img src="assets/img/badges/ranger/JOURNALIST.jpg" width="100%" onclick="showTable('journalistTable')" /></td>
                                 <td id="literacy" class="hover-target"><img src="assets/img/badges/ranger/LITERACY.jpg" width="100%" onclick="showTable('literacyTable')" /></td>
                                 <td id="modelling" class="hover-target"><img src="assets/img/badges/ranger/MODELLING.jpg" width="100%" onclick="showTable('modellingTable')" /></td>
                                 <td id="motorMechanic" class="hover-target"><img src="assets/img/badges/ranger/MOTOR MECHANIC.jpg" width="100%" onclick="showTable('motorMechanicTable')" /></td>
                                 <td id="personalityDevelopment" class="hover-target"><img src="assets/img/badges/ranger/PERSONALITY DEVELOPMENT.jpg" width="100%"  onclick="showTable('personalityDevelopmentTable')"/></td>
                                 <td id="photographer" class="hover-target"><img src="assets/img/badges/ranger/PHOTOGRAPHER.jpg" width="100%" onclick="showTable('photographerTable')" /></td>
                            </tr>
                            <tr>
                                <th>INFORMATION TECHNOLOGY</th>
                                <th>JOURNALIST</th>
                                <th>LITERACY</th>
                                <th>MODELLING</th>
                                <th>MOTOR MECHANIC</th>
                                <th>PERSONALITY DEVELOPMENT</th>
                                <th>PHOTOGRAPHER</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="pollutionControl" class="hover-target"><img src="assets/img/badges/ranger/POLLUTION CONTROL.jpg" width="100%" onclick="showTable('pollutionControlTable')" /></td>
                                 <td id="populationEducation" class="hover-target"><img src="assets/img/badges/ranger/POPULATION EDUCATION.jpg" width="100%" onclick="showTable('populationEducationTable')" /></td>
                                 <td id="publicSpeaker" class="hover-target"><img src="assets/img/badges/ranger/PUBLIC SPEAKER.jpg" width="100%" onclick="showTable('publicSpeakerTable')" /></td>
                                 <td id="rambler" class="hover-target"><img src="assets/img/badges/ranger/RAMBLER.jpg" width="100%" onclick="showTable('ramblerTable')" /></td>
                                 <td id="rockClimber" class="hover-target"><img src="assets/img/badges/ranger/ROCK CLIMBER.jpg" width="100%" onclick="showTable('rockClimberTable')" /></td>
                                 <td id="ruralWorker" class="hover-target"><img src="assets/img/badges/ranger/RURAL WORKER.jpg" width="100%" onclick="showTable('ruralWorkerTable')" /></td>
                                 <td id="sanitationPromoter" class="hover-target"><img src="assets/img/badges/ranger/SANITATION PROMOTER.jpg" width="100%" onclick="showTable('sanitationPromoterTable')" /></td>
                            </tr>
                            <tr>
                                <th>POLLUTION CONTROL</th>
                                <th>POPULATION EDUCATION</th>
                                <th>PUBLIC SPEAKER</th>
                                <th>RAMBLER</th>
                                <th>ROCK CLIMBER</th>
                                <th>RURAL WORKER</th>
                                <th>SANITATION PROMOTER</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="secondKnot" class="hover-target"><img src="assets/img/badges/ranger/SCOND KNOT.jpg" width="100%" onclick="showTable('secondKnotTable')" /></td>
                                 <td id="selfDefence" class="hover-target"><img src="assets/img/badges/ranger/SELF DEFENCE.jpg" width="100%" onclick="showTable('selfDefenceTable')" /></td>
                                 <td id="soilConservation" class="hover-target"><img src="assets/img/badges/ranger/SOIL CONSERVATION.jpg" width="100%" onclick="showTable('soilConservationTable')" /></td>
                                 <td id="sportsman" class="hover-target"><img src="assets/img/badges/ranger/SPORTSMAN.jpg" width="100%" onclick="showTable('sportsmanTable')" /></td>
                                 <td id="tailor" class="hover-target"><img src="assets/img/badges/ranger/TAILOR.jpg" width="100%" onclick="showTable('tailorTable')" /></td>
                                 <td id="webSafety" class="hover-target"><img src="assets/img/badges/ranger/WEB SAFETY.jpg" width="100%" onclick="showTable('webSafetyTable')" /></td>
                                 <td id="worldConservation" class="hover-target"><img src="assets/img/badges/ranger/WORLD CONSERVATION.jpg" width="100%" onclick="showTable('worldConservationTable')" /></td>
                            </tr>
                            <tr>
                                <th>SECOND KNOT</th>
                                <th>SELF DEFENCE</th>
                                <th>SOIL CONSERVATION</th>
                                <th>SPORTSMAN</th>
                                <th>TAILOR</th>
                                <th>WEB SAFETY</th>
                                <th>WORLD CONSERVATION</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="worldFriendship" class="hover-target"><img src="assets/img/badges/ranger/WORLD FRIENDSHIP.jpg" width="100%" onclick="showTable('worldFriendshipTable')" /></td>
                                 <td id="worldGuideEnvironment" class="hover-target"><img src="assets/img/badges/ranger/WORLD GUIDE ENVIRONMENT.jpg" width="100%" onclick="showTable('worldGuideEnvironmentTable')" /></td>
                                 <td id="yogaInstructor" class="hover-target"><img src="assets/img/badges/ranger/YOGA INSTRUCTOR.jpg" width="100%" onclick="showTable('yogaInstructorTable')" /></td>
                                 <td colspan="4"></td>
                            </tr>
                            <tr>
                                <th>WORLD FRIENDSHIP</th>
                                <th>WORLD GUIDE ENVIRONMENT</th>
                                <th>YOGA INSTRUCTOR</th>
                                <th colspan="4"></th>
                            </tr>
                        </table>
                        <div class="info-box" id="infoBox"></div>
                    </div>   
                </div>
                <p>&nbsp;</p>
            </div>
        </section>
    <table id="aidsAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/Aids awareness.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Aids Awareness</th></tr>
        <tr><td>Understand HIV/AIDS: Learn about modes of transmission, prevention methods, and the natural history of the disease.</td></tr>
        <tr><td>Public Awareness Campaigns: Plan programs focusing on myths, risks, and prevention strategies.</td></tr>
        <tr><td>Engagement Activities: Organize rallies, street plays, or quizzes tpromote awareness.</td></tr>
    </table>
    <table id="airHostessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/HOSTESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Air Hostess</th></tr>
        <tr><td>Eligibility:<br>
             Minimum 12th standard pass.<br>
             Height: 154.5 cm (Air Hostess), 170 cm (Flight Steward).<br>
             Weight: Not exceeding 60 kg; good vision.</td></tr>
        <tr><td>Skills<br>
            Fluent in English and Hindi.<br>
            Hospitality and catering proficiency.<br>
            Strong personality and communication skills.</td></tr>
        <tr><td>Career Insights<br>
             Knowledge of airlines, training institutes, and responsibilities.</td></tr>
    </table>
    <table id="airMechanicTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/air mechanic.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Air Mechanic</th></tr>
        <tr><td>Essential Knowledge:<br>
            Aircraft documents and maintenance procedures.<br>
            Safety measures during fueling and inspections.</td></tr>
        <tr><td>Technical Skills:<br>
             Handling tools, identifying approved materials, and understanding engines.</td></tr>
    </table>
    <table id="airSpotterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/AIR SPOTTER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Air Spotter</th></tr>
        <tr><td>Aircraft Identification: Recognize silhouettes of military and civil aircraft.</td></tr>
        <tr><td>Model Building: Create static aircraft models for practice.</td></tr>
        <tr><td>Observational Skills: Log details of aircraft sightings and identify planes in flight.</td></tr>
    </table>
    
    <table id="airmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/AIRMAN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Airman</th></tr>
        <tr><td>Technical Knowledge:<br>
            Air traffic signals and radar systems.<br>
            Cockpit operations and take-off/landing techniques.</td></tr>
    </table>
    <table id="athleteTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/ATHLETE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Athlete</th></tr>
        <tr><td>Fitness Standards:<br>
            Demonstrate proper running, jumping, and racing techniques.<br>
            Achieve milestones in events like sprints, long jump, and shot put.</td></tr>
    </table>
    <table id="aviatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/AVIATOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Aviator</th></tr>
        <tr><td>Safety Protocols:<br>
            Manage aerodrome operations safely.<br>
            Assist in aircraft landing and towing.</td></tr>
        <tr><td>Model Demonstration:<br>
            Build and test functional model airplanes.</td></tr>
    </table>
    <table id="beauticianTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/BEAUTICIAN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Beautician</th></tr>
        <tr><td>Expertise:<br>
            SPA treatments, skin/hair care, and event styling.<br>
            Practical experience at a beauty parlor for at least a month.</td></tr>
    </table>
    <table id="bloodDonorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/BLOOD DONOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Blood Donor</th></tr>
        <tr><td>Awareness: Functions and importance of blood groups.</td></tr>
        <tr><td>Participation: Educate others, enlist donors, and help organize donation drives.</td></tr>
    </table>
    <table id="boxerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/BOXER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Boxer</th></tr>
        <tr><td>Fitness & Training:<br>
            Practice boxing under professional coaches.<br>
            Participate in competitions at various levels.</td></tr>
    </table>
    <table id="cellPhoneMechanicTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/CELL PHONE MECHANIC.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cell Phone Mechanic</th></tr>
        <tr><td>Technical Proficiency:<br>
            Debugging, mobile networking, and app installation.<br>
            Training in mobile phone repairs for at least three months.</td></tr>
    </table>
    <table id="civilDefenceTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/123.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Civil Defence</th></tr>
        <tr><td>Preparedness:<br>
            Familiarize with local Civil Defence services.<br>
            Training in first aid, firefighting, and rescue operations.</td></tr>
    </table>
    <table id="communityWorkerTable" style="display: none;">
        <tr><th>Community Worker</th></tr>
        <tr><td>Development Initiatives:<br>
            Organize camps and assist in solving community needs like clean water and education.</td></tr>
    </table>
    <table id="computerOperatorTable" style="display: none;">
        <tr><th>Computer Operator</th></tr>
        <tr><td>Skills:<br>
            Proficiency in MS Office, data entry, and teaching computer basics.<br>
            Knowledge of hardware, software, and internet settings.</td></tr>
    </table>
    <table id="climberTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/123.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Climber</th></tr>
        <tr><td>Mountain Skills:<br>
            Navigate routes using maps and compasses.<br>
            Attend mountaineering courses and practice safety techniques.</td></tr>
    </table>
    <table id="desertFolkTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/DESERT FOLK.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Desert Folk</th></tr>
        <tr><td>Cultural Insight:<br>
            Study desert life, traditions, and natural phenomena.</td></tr>
        <tr><td>Hands-On Skills:<br>
            Create handicrafts and assist in irrigation.</td></tr>
    </table>
    
    <table id="disasterManagementTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/DISASTER MANGEMENT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Disaster Management</th></tr>
        <tr><td>Preparedness:<br>
            Identify disaster types and accident-prone areas.<br>
            Collaborate with agencies during relief operations.</td></tr>
    </table>
    
    <table id="disasterPreparednessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/DISASTER PREPAREDNESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Disaster Preparedness</th></tr>
        <tr><td>Understand the types of disasters (natural and man-made).</td></tr>
        <tr><td>Attend a Disaster Management Course organized by Bharat Scouts & Guides or recognized institutions.</td></tr>
        <tr><td>Gain general knowledge of Civil Defense and rescue methods.</td></tr>
        <tr><td>Organize public awareness campaigns using:<br>
            Exhibitions<br>
            Nukkad Natak (street plays)<br>
            Home-to-home surveys<br>
            Film shows</td></tr>
        <tr><td>Focus on precautions before and during disasters such as earthquakes, floods, wars, or locally expected events.</td></tr>
    </table>
    
    <table id="ecologistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/ECOLOGIST.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Ecologist</th></tr>
        <tr><td>Learn about organizations working for ecological balance.</td></tr>
        <tr><td>Advocate against deforestation.</td></tr>
        <tr><td>Organize "Van Mahotsav" (Tree Plantation Festivals) during the monsoon.</td></tr>
        <tr><td>Educate the community about local pollution issues.</td></tr>
        <tr><td>Work on solving three key problems:<br>
            1. Soil erosion<br>
            2. Deforestation<br>
            3. Water or air pollution</td></tr>
        <tr><td>Create awareness campaigns using exhibitions or Nukkad Natak temphasize the importance of trees.</td></tr>
        <tr><td>Celebrate events like Environmental Day or Earth Day by organizing special programs.</td></tr>
    </table>
    
    <table id="energyConservatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/ENERGY CONSERVATOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Energy Conservator</th></tr>
        <tr><td>Understand various energy sources and their uses.</td></tr>
        <tr><td>List non-conventional energy resources in India.</td></tr>
        <tr><td>Learn about the electricity supply system.</td></tr>
        <tr><td>Practice energy conservation by switching off unused lights and fans.</td></tr>
        <tr><td>Promote solar energy and explore government schemes related tit.</td></tr>
        <tr><td>Submit a report showing the energy saved over three months.</td></tr>
    </table>
    
    <table id="explorerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/EXPLORER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Explorer</th></tr>
        <tr><td>Learn how tread maps and identify locations.</td></tr>
        <tr><td>Mark important places on a map.</td></tr>
        <tr><td>Embark on a 75 km hike/trek, documenting the journey with pictures and sketch maps.</td></tr>
        <tr><td>Guide a group of four texplore the same location.</td></tr>
        <tr><td>Document the flora, fauna, and geographical features of the area.</td></tr>
    </table>
    
    <table id="familyLifeEducatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/FAMILY LIFE EDUCATOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Family Life Educator</th></tr>
        <tr><td>Educate families on healthy functioning and family welfare programs.</td></tr>
        <tr><td>Address issues such as substance abuse, domestic violence, unemployment, and child abuse by organizing campaigns.</td></tr>
        <tr><td>Arrange exhibitions with posters on family life education.</td></tr>
        <tr><td>Motivate families tadopt population control schemes and report progress.</td></tr>
    </table>
    
    <table id="fashionDesignerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/FASHION DESIGNER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Fashion Designer</th></tr>
        <tr><td>Understand the basics of fashion designing and related terminology.</td></tr>
        <tr><td>Create four designs (e.g., T-shirts, blouses, skirts).</td></tr>
        <tr><td>Prepare a garment (e.g., basic T-shirt for children) and showcase it tan examiner.</td></tr>
        <tr><td>Learn and apply design principles like balance, proportion, and harmony.</td></tr>
        <tr><td>Explore concepts in designing various skirts or trousers.</td></tr>
    </table>
    <table id="fineArtsTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/FINE ART.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Fine Arts</th></tr>
        <tr><td>Choose from one of the following specializations:<br>
            Drawing & Painting: Sketch, proportion drawing, still life, landscapes.<br>
            Sculpture: Work with clay, wood, or stone.<br>
            Applied Arts: Explore graphic design, fashion design, and architecture.<br>
            Commercial Arts: Create magazine or newspaper cover designs.</td></tr>
        <tr><td>Exhibit your artwork at training centers or exhibitions.</td></tr>
    </table>

    <table id="firstAiderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/FIRST AIDER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>First Aider</th></tr>
        <tr><td>Understand the principles of first aid and golden rules.</td></tr>
        <tr><td>Demonstrate how thelp someone whose clothes have caught fire.</td></tr>
        <tr><td>Conduct mock drills for fire safety and poisonous gas rescue.</td></tr>
        <tr><td>Train others in life-saving techniques like:<br>
            Throwing a lifeline<br>
            Rescuing drowning victims<br>
            Resuscitation (ABC: Airway, Breathing, Circulation)</td></tr>
        <tr><td>Volunteer at a health center or hospital for three months and submit a report.</td></tr>
    </table>
    
    <table id="firstKnotTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/FIRST KNOT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>First Knot</th></tr>
        <tr><td>Understand the types of ropes and their parts.</td></tr>
        <tr><td>Learn the concepts of hitches, bends, bights, and stopper knots.</td></tr>
        <tr><td>Know what "Jim" is.</td></tr>
        <tr><td>Earn the Scout Pioneer Badge.</td></tr>
        <tr><td>Master the following knots and their uses:<br>
            1. Double Sheet Bend<br>
            2. Tautline Hitch<br>
            3. Left-Handed Sheet Bend<br>
            4. Thief Knot<br>
            5. Overhand Knot<br>
            6. Savoy Knot<br>
            7. Waterman’s Knot<br>
            8. Lark’s Head</td></tr>
    </table>
    
    <table id="foresterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/FORESTER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Forester</th></tr>
        <tr><td>Understand forests, their growth process, and their impact on life cycles.</td></tr>
        <tr><td>Identify trees based on leaves, trunks, and shapes.</td></tr>
        <tr><td>List the uses of at least 50 trees.</td></tr>
        <tr><td>Conduct awareness campaigns on deforestation and its harmful effects.</td></tr>
        <tr><td>Suggest alternatives tusing wood for fuel.</td></tr>
        <tr><td>Explain the greenhouse effect in detail.</td></tr>
        <tr><td>Classify and list types of forests.</td></tr>
        <tr><td>Advocate for judicious use of wood and demonstrate alternatives during campfires.</td></tr>
        <tr><td>Organize a tree plantation program tplant at least 20 trees.</td></tr>
    </table>
    
    <table id="fbmTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/FREE BEING ME.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Free Being Me (FBM)</th></tr>
        <tr><td>Understand the concept of FBM.</td></tr>
        <tr><td>Complete a Peer Educator Workshop on FBM.</td></tr>
        <tr><td>Lead 50 Guides tearn the FBM badge.</td></tr>
        <tr><td>Register at least 20 Guides in the Messengers of Peace (MOP) initiative.</td></tr>
        <tr><td>Upload a service report of at least 200 hours tthe MOP site.</td></tr>
    </table>
    
    <table id="gymnastTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/GYMNAST.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Gymnast</th></tr>
        <tr><td>Guides must train under a professional gymnast before attempting this badge.</td></tr>
        <tr><td>Maintain a good upright posture while walking and running.</td></tr>
        <tr><td>Regularly attend gymnastic classes or physical training sessions.</td></tr>
        <tr><td>Perform a set of free-standing exercises approved by an examiner.</td></tr>
        <tr><td>Demonstrate balance skills on a narrow bar:<br>
            Walk forward while throwing and catching a ball.<br>
            Walk sideways without support.<br>
            Perform a balancing act by lifting one leg sideways.<br>
            Walk with knees bent and stretch every third step.</td></tr>
        <tr><td>Choose one advanced activity:<br>
            Rope climbing (5 meters), sideways bar travel, or bar travel backward.<br>
            Handstand unsupported or perform a somersault.</td></tr>
    </table>
    <table id="hairDresserTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/HAIR DRESSER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Hair Dresser</th></tr>
        <tr><td>Learn hair-cutting techniques.</td></tr>
        <tr><td>Visit a parlor tunderstand hair treatments, massages, coloring, and shampoos for different hair types.</td></tr>
        <tr><td>Change the hairstyle of a Ranger for cultural events and submit a report.</td></tr>
        <tr><td>Learn hair dyeing procedures and demonstrate them on at least twindividuals.</td></tr>
    </table>
    
    <table id="heritageTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/HERITAGE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Heritage</th></tr>
        <tr><td>Prepare a logbook covering:<br>
            India’s physical environment (hills, rivers, flora, and fauna).<br>
            Local seasons, festivals, and traditions.<br>
            Indian art, culture, and heritage, including architectural styles, music, dance, and literature.</td></tr>
        <tr><td>Conduct practical activities (choose any four):<br>
            Educate five people about Indian culture and its global impact.<br>
            Research government and non-government efforts tpreserve monuments and prepare a report.<br>
            Organize cultural competitions or exhibitions.<br>
            Write about areas inhabited by wildlife.<br>
            Adopt and maintain an archaeological site for twmonths.<br>
            Serve as a guide thistorical monuments and lead a group visit.</td></tr>
    </table>
    
    <table id="hostessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/HOSTESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Hostess</th></tr>
        <tr><td>Master the art of welcoming guests with a pleasing smile.</td></tr>
        <tr><td>Develop a pleasant voice and communication skills.</td></tr>
        <tr><td>Learn hosting methods from three different regions in India.</td></tr>
        <tr><td>Share insights on your own cultural way of greeting guests.</td></tr>
        <tr><td>Learn tannounce and serve meals tguests.</td></tr>
        <tr><td>Participate in twservice camps at the district, state, or national level, serving in reception committees.</td></tr>
    </table>
    
    <table id="itTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/INFORMATION TECHNOLOGY.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Information Technology</th></tr>
        <tr><td>Gain knowledge of operating systems and data storage.</td></tr>
        <tr><td>Learn software like Photoshop or Corel Draw.</td></tr>
        <tr><td>Understand database functions and telecommunication mediums.</td></tr>
        <tr><td>Explore at least 10 websites and their utilities.</td></tr>
        <tr><td>Encourage unit members tcreate email IDs.</td></tr>
        <tr><td>Study the latest Microsoft operating system and its features.</td></tr>
        <tr><td>Learn internet protocols and submit findings in a diary.</td></tr>
    </table>
    
    <table id="journalistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/JOURNALIST.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Journalist</th></tr>
        <tr><td>Write a two-page report on group, local, or district activities.</td></tr>
        <tr><td>Report on one of the following:<br>
            Lectures, debates, or rallies.</td></tr>
        <tr><td>Serve as a scribe on six occasions.</td></tr>
        <tr><td>Edit and submit a speech or report tan examiner.</td></tr>
        <tr><td>Serve on the editorial staff of a paper or magazine for six months.</td></tr>
        <tr><td>Understand printing correction symbols and proofread a book or magazine.</td></tr>
        <tr><td>Prepare and publish a press release about a significant event.</td></tr>
    </table>
    
    <table id="literacyTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/LITERACY.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Literacy</th></tr>
        <tr><td>Organize a literacy drive for adults.</td></tr>
        <tr><td>Motivate parents tensure education for all girls.</td></tr>
        <tr><td>Start or help run a night school for adults or dropouts.</td></tr>
        <tr><td>Teach reading, writing, and arithmetic tat least 10 illiterate individuals.</td></tr>
        <tr><td>Design and display 10 posters promoting adult and girl education campaigns.</td></tr>
        <tr><td>Arrange exhibitions with government and NGmaterials.</td></tr>
        <tr><td>Perform Nukkad Nataks or skits tspread awareness about literacy.</td></tr>
    </table>
    
    <table id="modellingTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/MODELLING.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Modelling</th></tr>
        <tr><td>Focus on clear, glowing skin and healthy hair. Stay fit and document your progress.</td></tr>
        <tr><td>Choose your desired modeling niche.</td></tr>
        <tr><td>Gain experience by visiting a modeling agency or studifor twweeks and taking model-like snapshots.</td></tr>
        <tr><td>Develop professional relationships with photographers and build a portfoliof at least 100 photographs.</td></tr>
        <tr><td>Participate in local or college-level modeling competitions and fashion shows.</td></tr>
    </table>
    
    <table id="motorMechanicTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/MOTOR MECHANIC.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Motor Mechanic</th></tr>
        <tr><td>Understand internal combustion engines and identify principal parts.</td></tr>
        <tr><td>Demonstrate essential skills:<br>
            Oiling and greasing chassis points.<br>
            Adjusting brakes and replacing car wheels.<br>
            Cleaning spark plugs and testing ignition timing.</td></tr>
        <tr><td>Maintain a record of fuel consumption and troubleshoot car issues.</td></tr>
        <tr><td>Hold a valid driving license and drive a four-wheeler for at least 50 km.</td></tr>
    </table>
    
    
    <table id="photographerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/PHOTOGRAPHER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Photographer</th></tr>
        <tr><td>Capture and print photographs of varied subjects (interiors, landscapes, action shots).</td></tr>
        <tr><td>Learn camera theory, lenses, and digital camera functions.</td></tr>
        <tr><td>Create a photalbum showcasing Ranger activities and natural scenes.</td></tr>
        <tr><td>Serve as a photographer in events at local, district, or national levels.</td></tr>
    </table>
    
    
    <table id="populationEducationTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/POPULATION EDUCATION.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Population Education</th></tr>
        <tr><td>Spread awareness about child rights and the impacts of overpopulation on children, families, and communities.</td></tr>
        <tr><td>Motivate others tadopt family welfare programs.</td></tr>
        <tr><td>Conduct family planning drives and arrange exhibitions using materials from organizations like the UNO.</td></tr>
    </table>
    
    <table id="publicSpeakingTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/123.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Public Speaking</th></tr>
        <tr><td>Master the art of public speaking and tailor talks tdifferent audiences.</td></tr>
        <tr><td>Prepare and deliver speeches on topics like social issues, environmental challenges, or career development.</td></tr>
    </table>
    
    <table id="ramblerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/RAMBLER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rambler</th></tr>
        <tr><td>Train and guide others in various outdoor proficiency badges.</td></tr>
        <tr><td>Undertake long-distance treks, bike rides, or kayaking journeys, keeping detailed logs of your trips.</td></tr>
        <tr><td>Include maps, nature notes, and recommendations in your travel records.</td></tr>
    </table>
    
    <table id="ruralWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/RURAL WORKER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rural Worker</th></tr>
        <tr><td>Gather detailed information about a village, including demographics, resources, and sanitation.</td></tr>
        <tr><td>Provide six months of continuous service or participate in a recognized village labor camp.</td></tr>
        <tr><td>Assist in health campaigns, such as leprosy checkups, immunizations, and oral rehydration therapy.</td></tr>
    </table>
    
    <table id="sanitationPromoterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/SANITATION PROMOTER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sanitation Promoter</th></tr>
        <tr><td>Survey localities and educate people on clean water usage, waste disposal, and food protection.</td></tr>
        <tr><td>Demonstrate methods for filtering water and constructing inexpensive latrines.</td></tr>
        <tr><td>Promote smokeless chulhas and health salt usage in at least 25 households.</td></tr>
    </table>
    
    
    <table id="personalityDevelopmentTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/PERSONALITY DEVELOPMENT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Personality Development</th></tr>
        <tr><td>Cultivate pleasant manners, perseverance, and confidence.</td></tr>
        <tr><td>Help at least five unit members develop their personalities.</td></tr>
        <tr><td>Enhance communication skills and show progress in related subjects.</td></tr>
    </table>
    
    
    <table id="pollutionControlTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/POLLUTION CONTROL.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Pollution Control</th></tr>
        <tr><td>Learn about pollution types and control methods.</td></tr>
        <tr><td>Create posters or slogans on pollution issues.</td></tr>
        <tr><td>Organize campaigns, quizzes, and educate your community about pollution control.</td></tr>
    </table>
    
    
    <table id="publicSpeakerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/PUBLIC SPEAKER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Public Speaker</th></tr>
        <tr><td>Prepare and present speeches on topics like social issues, environmental concerns, and career development.</td></tr>
        <tr><td>Deliver 10-minute and 15-minute talks tdifferent audiences.</td></tr>
    </table>
    
    
    <table id="rockClimberTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/ROCK CLIMBER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rock Climber</th></tr>
        <tr><td>Learn climbing techniques and emergency communication skills.</td></tr>
        <tr><td>Participate in mountaineering programs and submit reports.</td></tr>
    </table>
    
    <table id="secondKnotTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/SCOND KNOT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Second Knot</th></tr>
        <tr><td>Master knots like Nautical, Carrick Bend, and Monkey Fist.</td></tr>
    </table>
    
    <table id="selfDefenceTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/SELF DEFENCE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Self Defence</th></tr>
        <tr><td>Train in Karate, Judo, or Kung Fu under a certified coach.</td></tr>
        <tr><td>Demonstrate key techniques like self-defense against grabs.</td></tr>
    </table>
    
    <table id="soilConservationTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/SOIL CONSERVATION.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Soil Conservation</th></tr>
        <tr><td>Study soil erosion and conservation techniques.</td></tr>
        <tr><td>Participate in conservation projects and plant saplings.</td></tr>
    </table>
    
    <table id="sportsmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/SPORTSMAN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sportsman</th></tr>
        <tr><td>Learn about the lives of great sportspeople and national sports rules.</td></tr>
        <tr><td>Demonstrate proficiency in twgames and participate in district-level sports events.</td></tr>
    </table>
    
    <table id="tailorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/TAILOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Tailor</th></tr>
        <tr><td>Learn tcut and stitch garments and make buttonholes.</td></tr>
        <tr><td>Stitch your uniform and showcase samples during examinations.</td></tr>
    </table>
    
    <table id="webSafetyTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/WEB SAFETY.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Web Safety</th></tr>
        <tr><td>Understand software licensing and antivirus tools.</td></tr>
        <tr><td>Promote internet safety through social media and campaigns.</td></tr>
    </table>
    
    <table id="worldConservationTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/WORLD CONSERVATION.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Conservation</th></tr>
        <tr><td>Study ecology, conservation, and nature interdependence.</td></tr>
        <tr><td>Participate in conservation projects and learn about major organizations.</td></tr>
    </table>
    
    <table id="worldFriendshipTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/WORLD FRIENDSHIP.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Friendship</th></tr>
        <tr><td>Learn about the geography and culture of three countries.</td></tr>
        <tr><td>Correspond with Rangers abroad and participate in international activities.</td></tr>
    </table>
    
    <table id="worldGuideEnvironmentTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/WORLD GUIDE ENVIRONMENT.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Guide Environment</th></tr>
        <tr><td>Explore water treatment facilities and monitor air quality.</td></tr>
        <tr><td>Study natural habitats and observe environmental changes.</td></tr>
    </table>
    
    <table id="yogaInstructorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/ranger/YOGA INSTRUCTOR.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Yoga Instructor</th></tr>
        <tr><td>Undergyoga training and demonstrate asanas safely.</td></tr>
        <tr><td>Create a yoga booklet and conduct yoga classes.</td></tr>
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