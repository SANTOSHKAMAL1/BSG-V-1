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
    
    .hover-target img {
    cursor: pointer;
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
    
    
   <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
    <section id="about_us_top" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                    <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Scout Proficiency Badges</h2>
                    <p style="font-weight:bold;text-align:center;">Holder of a Proficiency Badge should always keep his knowledge up-to-date. If not found so by an appropriate authority the badge can be withdrawn.</p>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                        
                         <table class="table table-bordered" style="max-width:100%;">
                            <tr>
                                <td id="aidsAwareness" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/1.jpg" width="100%" onclick="showTable('aidsAwarenessTable')"/></td>
                                <td id="airSpotter" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/2.jpg" width="100%" onclick="showTable('airSpotterTable')"/></td>
                                <td id="ambulanceman" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/3.jpg" width="100%" onclick="showTable('ambulancemanTable')"/></td>
                                <td id="archer" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/4.jpg" width="100%" onclick="showTable('archerTable')"/></td>
                                <td id="artist" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/5.jpg" width="100%" onclick="showTable('artistTable')"/></td>
                                <td id="athlete" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/6.jpg" width="100%" onclick="showTable('athleteTable')"/></td>
                                <td id="aviator" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/7.jpg" width="100%" onclick="showTable('aviatorTable')"/></td>
                            </tr>
                            <tr>
                                <th>AIDS Awareness</th>
                                <th>Air Spotter</th>
                                <th>Ambulance man</th>
                                <th>Archer</th>
                                <th>Artist</th>
                                <th>Athlete</th>
                                <th>Aviator</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="backwoodsman" class="hover-target"><img src="assets/img/badges/8.jpg" width="100%"  onclick="showTable('backwoodsmanTable')"/></td>
                                 <td id="basketWorker" class="hover-target"><img src="assets/img/badges/9.jpg" width="100%"  onclick="showTable('basketWorkerTable')"/></td>
                                 <td id="beeMaster" class="hover-target"><img src="assets/img/badges/10.jpg" width="100%"  onclick="showTable('beeMasterTable')"/></td>
                                 <td id="birdWarden" class="hover-target"><img src="assets/img/badges/11.jpg" width="100%"  onclick="showTable('birdWardenTable')"/></td>
                                 <td id="boatman" class="hover-target"><img src="assets/img/badges/12.jpg" width="100%"  onclick="showTable('boatmanTable')"/></td>
                                 <td id="bookbinder" class="hover-target"><img src="assets/img/badges/13.jpg" width="100%"  onclick="showTable('bookbinderTable')"/></td>
                                 <td id="braille" class="hover-target"><img src="assets/img/badges/14.jpg" width="100%"  onclick="showTable('brailleTable')"/></td>
                            </tr>
                            <tr>
                                <th>Backwoodsman</th>
                                <th>Basket Worker</th>
                                <th>Bee Master</th>
                                <th>Bird Warden</th>
                                <th>Boatman</th>
                                <th>Bookbinder</th>
                                <th>Braille</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="camelman" class="hover-target"><img src="assets/img/badges/15.jpg" width="100%"   onclick="showTable('camelmanTable')"/></td>
                                 <td id="camper" class="hover-target"><img src="assets/img/badges/16.jpg" width="100%"   onclick="showTable('camperTable')"/></td>
                                 <td id="campWarden" class="hover-target"><img src="assets/img/badges/17.jpg" width="100%"   onclick="showTable('campWardenTable')"/></td>
                                 <td id="cancerAwareness" class="hover-target"><img src="assets/img/badges/18.jpg" width="100%"   onclick="showTable('cancerAwarenessTable')"/></td>
                                 <td id="carpenter" class="hover-target"><img src="assets/img/badges/19.jpg" width="100%"   onclick="showTable('carpenterTable')"/></td>
                                 <td id="citizen" class="hover-target"><img src="assets/img/badges/20.jpg" width="100%"   onclick="showTable('citizenTable')"/></td>
                                 <td id="climber" class="hover-target"><img src="assets/img/badges/21.jpg" width="100%"   onclick="showTable('climberTable')"/></td>
                            </tr>
                            <tr>
                                <th>Camelman</th>
                                <th>Camper</th>
                                <th>Camp Warden</th>
                                <th>Cancer Awareness</th>
                                <th>Carpenter</th>
                                <th>Citizen</th>
                                <th>Climber</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="civilDefence" class="hover-target"><img src="assets/img/badges/22.jpg" width="100%"   onclick="showTable('civilDefenceTable')"/></td>
                                 <td id="communitySinging" class="hover-target"><img src="assets/img/badges/23.jpg" width="100%"   onclick="showTable('communitySingingTable')"/></td>
                                 <td id="communityWorker" class="hover-target"><img src="assets/img/badges/24.jpg" width="100%"  onclick="showTable('communityWorkerTable')" /></td>
                                 <td id="computerAwareness" class="hover-target"><img src="assets/img/badges/25.jpg" width="100%"  onclick="showTable('computerAwarenessTable')" /></td>
                                 <td id="cook" class="hover-target"><img src="assets/img/badges/26.jpg" width="100%"   onclick="showTable('cookTable')"/></td>
                                 <td id="cyclist" class="hover-target"><img src="assets/img/badges/27.jpg" width="100%"   onclick="showTable('cyclistTable')"/></td>
                                 <td id="dairyman" class="hover-target"><img src="assets/img/badges/28.jpg" width="100%"   onclick="showTable('dairymanTable')"/></td>
                            </tr>
                            <tr>
                                <th>Civil Defence</th>
                                <th>Community Singing</th>
                                <th>Community Worker</th>
                                <th>Computer Awareness</th>
                                <th>cook</th>
                                <th>Cyclist</th>
                                <th>Dairyman</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td><img src="assets/img/badges/29.jpg" width="100%"/></td>
                                 <td id="desertFolk" class="hover-target"><img src="assets/img/badges/30.jpg" width="100%"  onclick="showTable('desertFolkTable')"/></td>
                                 <td id="drugAwareness" class="hover-target"><img src="assets/img/badges/31.jpg" width="100%" onclick="showTable('drugAwarenessTable')" /></td>
                                 <td id="disasterManagement" class="hover-target"><img src="assets/img/badges/32.jpg" width="100%" onclick="showTable('disasterManagementTable')" /></td>
                                 <td id="electrician" class="hover-target"><img src="assets/img/badges/33.jpg" width="100%"  onclick="showTable('electricianTable')"/></td>
                                 <td id="electronics" class="hover-target"><img src="assets/img/badges/34.jpg" width="100%"  onclick="showTable('electronicsTable')"/></td>
                                 <td><img src="assets/img/badges/35.jpg" width="100%"/></td>
                            </tr>
                            <tr>
                                <th>Debator</th>
                                <th>Desert Folk</th>
                                <th>Drug Awareness</th>
                                <th>Disaster Management</th>
                                <th>Electrician</th>
                                <th>Electronics</th>
                                <th>Entertainer</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td><img src="assets/img/badges/36.jpg" width="100%" /></td>
                                 <td><img src="assets/img/badges/37.jpg" width="100%" /></td>
                                 <td id="fireman" class="hover-target"><img src="assets/img/badges/38.jpg" width="100%"  onclick="showTable('firemanTable')"/></td>
                                 <td id="florist" class="hover-target"><img src="assets/img/badges/39.jpg" width="100%"   onclick="showTable('floristTable')"/></td>
                                 <td id="folkDancer" class="hover-target"><img src="assets/img/badges/40.jpg" width="100%"  onclick="showTable('folkDancerTable')"/></td>
                                 <td id="forester" class="hover-target"><img src="assets/img/badges/41.jpg" width="100%"  onclick="showTable('foresterTable')"/></td>
                                 <td id="friendToAnimals" class="hover-target"><img src="assets/img/badges/42.jpg" width="100%" onclick="showTable('friendToAnimalsTable')" /></td>
                            </tr>
                            <tr>
                                <th>Explorer</th>
                                <th>Farmer</th>
                                <th>Fireman</th>
                                <th>Florist</th>
                                <th>Folk dancer</th>
                                <th>Forester</th>
                                <th>Friend to Animals</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="gamesLeader" class="hover-target"><img src="assets/img/badges/43.jpg" width="100%"  onclick="showTable('gamesLeaderTable')" /></td>
                                 <td id="gardener" class="hover-target"><img src="assets/img/badges/44.jpg" width="100%"  onclick="showTable('gardenerTable')" /></td>
                                 <td id="goodNeighbour" class="hover-target"><img src="assets/img/badges/45.jpg" width="100%" onclick="showTable('goodNeighbourTable')"  /></td>
                                 <td id="gymnast" class="hover-target"><img src="assets/img/badges/46.jpg" width="100%" onclick="showTable('gymnastTable')"  /></td>
                                 <td id="handyman" class="hover-target"><img src="assets/img/badges/47.jpg" width="100%" onclick="showTable('handymanTable')"  /></td>
                                 <td id="healthyman" class="hover-target"><img src="assets/img/badges/48.jpg" width="100%"  onclick="showTable('healthymanTable')" /></td>
                                 <td id="herbalist" class="hover-target"><img src="assets/img/badges/49.jpg" width="100%"  onclick="showTable('herbalistTable')" /></td>
                            </tr>
                            <tr>
                                <th>Games Leader</th>
                                <th>Gardener</th>
                                <th>Good Neighbour</th>
                                <th>Gymnast</th>
                                <th>Handyman</th>
                                <th>Healthyman</th>
                                <th>Herbalist</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="heritage" class="hover-target"><img src="assets/img/badges/50.jpg" width="100%"  onclick="showTable('heritageTable')"/></td>
                                 <td><img src="assets/img/badges/51.jpg" width="100%"/></td>
                                 <td id="hospitalman" class="hover-target"><img src="assets/img/badges/52.jpg" width="100%"  onclick="showTable('hospitalmanTable')"/></td>
                                 <td id="interpreter" class="hover-target"><img src="assets/img/badges/53.jpg" width="100%"  onclick="showTable('interpreterTable')"/></td>
                                 <td id="interpreterDeaf" class="hover-target"><img src="assets/img/badges/54.jpg" width="100%" onclick="showTable('interpreterDeafTable')" /></td>
                                 <td id="journalist" class="hover-target"><img src="assets/img/badges/55.jpg" width="100%"  onclick="showTable('journalistTable')"/></td>
                                 <td id="launder" class="hover-target"><img src="assets/img/badges/56.jpg" width="100%"  onclick="showTable('launderTable')"/></td>
                            </tr>
                            <tr>
                                <th>HERITAGE</th>
                                <th>Hiker</th>
                                <th>Hospitalman</th>
                                <th>Interpreter</th>
                                <th>Interpreter to the Deaf</th>
                                <th>Journalist</th>
                                <th>Launder</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="leatherWorker" class="hover-target"><img src="assets/img/badges/57.jpg" width="100%"  onclick="showTable('leatherWorkerTable')" /></td>
                                 <td id="leprosyControl" class="hover-target"><img src="assets/img/badges/58.jpg" width="100%"  onclick="showTable('leprosyControlTable')" /></td>
                                 <td id="literacy" class="hover-target"><img src="assets/img/badges/59.jpg" width="100%"  onclick="showTable('literacyTable')" /></td>
                                 <td id="mapMaker" class="hover-target"><img src="assets/img/badges/60.jpg" width="100%"  onclick="showTable('mapMakerTable')" /></td>
                                 <td id="marksman" class="hover-target"><img src="assets/img/badges/61.jpg" width="100%" onclick="showTable('marksmanTable')" /></td>
                                 <td id="meteorologist" class="hover-target"><img src="assets/img/badges/62.jpg" width="100%" onclick="showTable('meteorologistTable')" /></td>
                                 <td id="motorMechanic" class="hover-target"><img src="assets/img/badges/63.jpg" width="100%" onclick="showTable('motorMechanicTable')" /></td>
                            </tr>
                            <tr>
                                <th>Leather Worker</th>
                                <th>Leprosy Control</th>
                                <th>Literacy</th>
                                <th>Map Maker</th>
                                <th>Marksman</th>
                                <th>Meteorologist</th>
                                <th>Motor Mechanic</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="musician" class="hover-target"><img src="assets/img/badges/64.jpg" width="100%"  onclick="showTable('musicianTable')" /></td>
                                 <td id="naturalist" class="hover-target"><img src="assets/img/badges/65.jpg" width="100%"  onclick="showTable('naturalistTable')"/></td>
                                 <td id="nutritionEducator" class="hover-target"><img src="assets/img/badges/66.jpg" width="100%" onclick="showTable('nutritionEducatorTable')" /></td>
                                 <td id="oarsman" class="hover-target"><img src="assets/img/badges/67.jpg" width="100%" onclick="showTable('oarsmanTable')" /></td>
                                 <td id="pathfinder" class="hover-target"><img src="assets/img/badges/68.jpg" width="100%"  onclick="showTable('pathfinderTable')"/></td>
                                 <td id="photographer" class="hover-target"><img src="assets/img/badges/69.jpg" width="100%"  onclick="showTable('photographerTable')"/></td>
                                 <td id="pioneer" class="hover-target"><img src="assets/img/badges/70.jpg" width="100%"  onclick="showTable('pioneerTable')"/></td>
                            </tr>
                            <tr>
                                <th>Musician</th>
                                <th>Naturalist</th>
                                <th>Nutrition Educator</th>
                                <th>Oarsman</th>
                                <th>Pathfinder</th>
                                <th>Photographer</th>
                                <th>Pioneer</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="plumber" class="hover-target"><img src="assets/img/badges/71.jpg" width="100%"  onclick="showTable('plumberTable')" /></td>
                                 <td id="poultryFarmer" class="hover-target"><img src="assets/img/badges/72.jpg" width="100%"  onclick="showTable('poultryFarmerTable')" /></td>
                                 <td><img src="assets/img/badges/73.jpg" width="100%"/></td>
                                 <td id="publicHealthyman" class="hover-target"><img src="assets/img/badges/74.jpg" width="100%"  onclick="showTable('publicHealthymanTable')" /></td>
                                 <td id="reader" class="hover-target"><img src="assets/img/badges/75.jpg" width="100%"  onclick="showTable('readerTable')" /></td>
                                 <td id="rescuer" class="hover-target"><img src="assets/img/badges/76.jpg" width="100%"  onclick="showTable('rescuerTable')" /></td>
                                 <td id="ruralEngineer" class="hover-target"><img src="assets/img/badges/77.jpg" width="100%"  onclick="showTable('ruralEngineerTable')" /></td>
                            </tr>
                            <tr>
                                <th>Plumber</th>
                                <th>Poultry Farmer</th>
                                <th>Printer</th>
                                <th>Public Healthyman</th>
                                <th>Reader</th>
                                <th>Rescuer</th>
                                <th>Rural Engineer</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td><img src="assets/img/badges/78.jpg" width="100%" /></td>
                                 <td><img src="assets/img/badges/79.jpg" width="100%" /></td>
                                 <td id="salesman" class="hover-target"><img src="assets/img/badges/80.jpg" width="100%" /></td>
                                 <td id="sanitationPromoter" class="hover-target"><img src="assets/img/badges/81.jpg" width="100%"  onclick="showTable('sanitationPromoterTable')"/></td>
                                 <td id="scholar" class="hover-target"><img src="assets/img/badges/82.jpg" width="100%"  onclick="showTable('scholarTable')"/></td>
                                 <td id="secretary" class="hover-target"><img src="assets/img/badges/83.jpg" width="100%"  onclick="showTable('secretaryTable')"/></td>
                                 <td id="seaFisherman" class="hover-target"><img src="assets/img/badges/84.jpg" width="100%"  onclick="showTable('seaFishermanTable')"/></td>
                            </tr>
                            <tr>
                                <th>Rural Worker</th>
                                <th>Safety Knowledge</th>
                                <th>Salesman</th>
                                <th>Sanitation Promoter</th>
                                <th>Scholar</th>
                                <th>Secretary</th>
                                <th>Sea Fisherman</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="selfDefense" class="hover-target"><img src="assets/img/badges/85.jpg" width="100%" onclick="showTable('selfDefenseTable')"/></td>
                                 <td id="signaller" class="hover-target"><img src="assets/img/badges/86.jpg" width="100%"  onclick="showTable('signallerTable')"/></td>
                                 <td id="soilConservator" class="hover-target"><img src="assets/img/badges/87.jpg" width="100%"onclick="showTable('soilConservatorTable')" /></td>
                                 <td id="solarEnergyAwareness" class="hover-target"><img src="assets/img/badges/88.jpg" width="100%" onclick="showTable('solarEnergyAwarenessTable')"/></td>
                                 <td id="stalker" class="hover-target"><img src="assets/img/badges/89.jpg" width="100%" onclick="showTable('stalkerTable')"/></td>
                                 <td id="starMan" class="hover-target"><img src="assets/img/badges/90.jpg" width="100%" onclick="showTable('starManTable')"/></td>
                                 <td id="swimmer" class="hover-target"><img src="assets/img/badges/91.jpg" width="100%" onclick="showTable('swimmerTable')"/></td>
                            </tr>
                            <tr>
                                <th>Self Defence</th>
                                <th>Signaller</th>
                                <th>Soil Conservator</th>
                                <th>Solar Energy Awareness</th>
                                <th>Stalker</th>
                                <th>Star man</th>
                                <th>Swimmer</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="tailor" class="hover-target"><img src="assets/img/badges/92.jpg" width="100%"  onclick="showTable('tailorTable')"/></td>
                                 <td id="telegraphist" class="hover-target"><img src="assets/img/badges/93.jpg" width="100%"  onclick="showTable('telegraphistTable')"/></td>
                                 <td id="worldConservation" class="hover-target"><img src="assets/img/badges/94.jpg" width="100%" onclick="showTable('worldConservationTable')" /></td>
                                 <td id="worldFriendship" class="hover-target"><img src="assets/img/badges/95.jpg" width="100%" onclick="showTable('worldFriendshipTable')" /></td>
                                 <td id="yoga" class="hover-target"><img src="assets/img/badges/96.jpg" width="100%"  onclick="showTable('yogaTable')"/></td>
                            </tr>
                            <tr>
                                <th>Tailor</th>
                                <th>Telegraphist</th>
                                <th>World Conservation</th>
                                <th>World Friendship</th>
                                <th>Yoga</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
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
        <tr><th><img src="assets/img/badges/1.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>AIDS Awareness</th></tr>
        <tr><td>Know and understand the modes of HIV transmission and the prevention methods.</td></tr>
        <tr><td>Understand the natural history of the disease.</td></tr>
        <tr><td>Be aware of the steps taken by health authorities to prevent the spread of HIV/AIDS.</td></tr>
        <tr><td>Plan a public awareness program on:</td></tr>
        <tr><td>The dangers of contracting HIV/AIDS.</td></tr>
        <tr><td>Modes of transmission.</td></tr>
        <tr><td>Dispel myths and disinformation about HIV/AIDS.</td></tr>
        <tr><td>Methods of prevention at both individual and community levels.</td></tr>
    </table>
    
    <table id="airSpotterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/2.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Air Spotter</th></tr>
        <tr><td>Recognize within 20 seconds the silhouettes of six military and six civil aircrafts currently in service in your country.</td></tr>
        <tr><td>Make three model airplanes (using kits is allowed) for identification and practice. These models do not need to fly.</td></tr>
        <tr><td>Know the national markings of both service and civil aircraft from India and two other foreign countries.</td></tr>
        <tr><td>For three months, record the number of aircraft passing by, noting the date, time, place, direction, whether they are service or civil, number, weather conditions, and country of origin, or demonstrate the ability to identify actual aircraft in flight.</td></tr>
    </table>
    
    <table id="ambulancemanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/3.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Ambulanceman</th></tr>
        <tr><td>Answer questions from Pratham Sopan, Dwitiya, and Tritiya Sopan tests for first aid.</td></tr>
        <tr><td>Know how to deal with both major and minor bleeding.</td></tr>
        <tr><td>Be able to diagnose and bind a broken limb.</td></tr>
        <tr><td>Know how to deal with choking using Heimlich’s maneuver.</td></tr>
        <tr><td>Demonstrate mouth-to-mouth resuscitation.</td></tr>
        <tr><td>Demonstrate how to make an improvised stretcher and apply a roller bandage.</td></tr>
        <tr><td>Demonstrate how to send a correct message (verbal, written, or by telephone).</td></tr>
        <tr><td>Demonstrate two methods of carrying a casualty with one first aider and two methods of carrying a casualty with two first aiders.</td></tr>
    </table>
    <table id="archerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/4.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Archer</th></tr>
        <tr><td>Make a bow and an arrow and achieve the following:</td></tr>
        <tr><td>Score 60 points (30 arrows) at 45.7 meters (50 yards) on a 1.2-meter (4 feet) target.</td></tr>
        <tr><td>Score 10 points (30 arrows) at 36.5 meters (40 yards) on the same target.</td></tr>
        <tr><td>Know the history of archery and famous archers and their records.</td></tr>
        <tr><td>Teach archery to at least three Scouts for a week or during a summer camp.</td></tr>
    </table>
    
    <table id="artistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/5.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Artist</th></tr>
        <tr><td>Demonstrate proficiency in one of the following:</td></tr>
        <tr><td>Graphic Art: Sketching, painting, etching, woodcuts, linocuts, etc.</td></tr>
        <tr><td>Decorative Work: Wallpaper design, woven fabrics, posters, book jackets, wrought iron, etc.</td></tr>
        <tr><td>Plastic Art: Modelling in clay, plasticine, designing pottery, etc.</td></tr>
        <tr><td>Carving: Wood, stone, or soap.</td></tr>
        <tr><td>Lettering: Roman script, etc.</td></tr>
        <tr><td><strong>Note:</strong></td></tr>
        <tr><td>The art must not be a copy or tracing, and the Scout must state on their honor that it is entirely their own work.</td></tr>
        <tr><td>The theme should relate to national problems such as conservation, education, population, etc.</td></tr>
        <tr><td>Prepare a masterpiece and keep it in the club room or present it to a disabled child.</td></tr>
        <tr><td>In front of the examiner, make a sketch of an object or group of objects related to the chosen theme.</td></tr>
    </table>
    <table id="athleteTable" style="display: none;">
        <tr><th><img src="assets/img/badges/6.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Athlete</th></tr>
        <tr><td>Demonstrate proper techniques for sitting, standing, walking, running, and starting a race.</td></tr>
        <tr><td>Provide evidence of proper training and regular outdoor exercise.</td></tr>
        <tr><td>For ages 12–14 years, gain points in four events:</td></tr>
        <tr><td>100 meters, 800 meters, running high jump, running long jump, cricket ball throw or shot put.</td></tr>
        <tr><td>Points vary by age group and performance standard.</td></tr>
        <tr><td>For ages 15–17 years, gain points in five events:</td></tr>
        <tr><td>100 meters, 800 meters, running high jump, running long jump, shot put, or cricket ball throw.</td></tr>
        <tr><td>Points vary by age group and performance standard.</td></tr>
    </table>
    
    <table id="aviatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/7.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Aviator (Open to Air Scouts)</th></tr>
        <tr><td>Know proper conduct and safety precautions around aerodromes and aircraft.</td></tr>
        <tr><td>Indicate wind direction for landing both day and night, assist in taxing and towing aircraft.</td></tr>
        <tr><td>Use chocks and understand the importance of keeping people away from stationary or moving aircraft.</td></tr>
        <tr><td>Identify a reasonable landing ground and name three possible landing grounds nearby. Know the compass directions of nearby aerodromes.</td></tr>
        <tr><td>Know the theory of flight and aerodrome operations.</td></tr>
        <tr><td>Construct a model airplane and demonstrate flight performance:</td></tr>
        <tr><td>Glider: Hand launched (25 seconds), tow launched (45 seconds).</td></tr>
        <tr><td>Aeroplane: Rubber powered (30 seconds), engine powered (45 seconds).</td></tr>
    </table>
    <table id="backwoodsmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/8.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Backwoodsman</th></tr>
        <tr><td>Build a satisfactory shelter for two people using local materials and sleep in it for at least one night.</td></tr>
        <tr><td>Cook food for the night without utensils (Troop camps do not count).</td></tr>
        <tr><td>Prove your skill in navigation:</td></tr>
        <tr><td>By day, use a compass to navigate for a distance of at least 5 km.</td></tr>
        <tr><td>By night, use stars for navigation for at least 2 km.</td></tr>
        <tr><td>Use a primus stove and cook a meal.</td></tr>
        <tr><td>Achieve Tritiya Sopan standard in pioneering.</td></tr>
        <tr><td>Know how to use a First Aid kit and methods for purifying water.</td></tr>
        <tr><td>Identify two poisonous snakes in your area and know how to manage snake bites.</td></tr>
        <tr><td>Build a "still" to collect water by condensation and demonstrate water purification.</td></tr>
    </table>
    
    <table id="basketWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/9.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Basket Worker</th></tr>
        <tr><td>Know the raw materials used for making baskets.</td></tr>
        <tr><td>Understand how raw materials are prepared for basket weaving.</td></tr>
        <tr><td>Produce a practical article made entirely by yourself from bamboo, cane, reed, straw, or other natural materials.</td></tr>
    </table>
    
    <table id="beeMasterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/10.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Bee Master</th></tr>
        <tr><td>Gain practical knowledge of managing bee hives, including swarming, dividing, and uniting hives.</td></tr>
        <tr><td>Own and maintain a hive for at least six months and extract at least 1.35 kg (3 lb) of honey.</td></tr>
        <tr><td>Prepare your own bee hive box.</td></tr>
        <tr><td>Involve five or six rural or slum youths and help them start their own hives.</td></tr>
        <tr><td>Contact the Agricultural Department for further advice on beekeeping.</td></tr>
    </table>
    <table id="birdWardenTable" style="display: none;">
        <tr><th><img src="assets/img/badges/11.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Bird Warden</th></tr>
        <tr><td>Prepare charts/pictures of threatened birds and display them.</td></tr>
        <tr><td>Construct three types of nest boxes for different bird species.</td></tr>
        <tr><td>Feed birds in the district for three months.</td></tr>
        <tr><td>Keep a notebook on the habits, calls, and appearance of seven bird species.</td></tr>
        <tr><td>Record details of one bird and its nest for at least three months or rear five pigeons and report to the Scout Master.</td></tr>
    </table>
    
    <table id="boatmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/12.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Boatman</th></tr>
        <tr><td>Hold the Oarsman Badge.</td></tr>
        <tr><td>Sail a boat, tack, wear, reef, and shorten sails.</td></tr>
        <tr><td>Bend sails and prepare them for storage.</td></tr>
        <tr><td>Identify types of sailing and stream vessels.</td></tr>
        <tr><td>Know the use of a sea anchor and the road at sea.</td></tr>
    </table>
    
    <table id="bookbinderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/13.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Bookbinder</th></tr>
        <tr><td>Prepare sections for sewing, sew sections on tapes, fold and paste end papers, glue, and line.</td></tr>
        <tr><td>Cut boards and cover with cloth/paper and assemble the book.</td></tr>
        <tr><td>Bind two textbooks for a disabled or poor student.</td></tr>
        <tr><td>Teach bookbinding to another scout.</td></tr>
    </table>
    
    <table id="brailleTable" style="display: none;">
        <tr><th><img src="assets/img/badges/14.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Braille</th></tr>
        <tr><td>Transcribe from print with no more than ten errors on three-layer sheets in Grade I Braille.</td></tr>
        <tr><td>Read books for a blind person for one hour per week.</td></tr>
    </table>
    
    <table id="camelmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/15.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Camelman</th></tr>
        <tr><td>Know transportation methods in desert areas.</td></tr>
        <tr><td>Understand camels (types, breeds, care, diseases, etc.) and how to saddle them.</td></tr>
        <tr><td>Undertake a camel journey of 48 km (30 miles), including studying desert life.</td></tr>
        <tr><td>Sing folk songs, play instruments, or participate in folk dances.</td></tr>
    </table>
    
    <table id="camperTable" style="display: none;">
        <tr><th><img src="assets/img/badges/16.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Camper</th></tr>
        <tr><td>Understand requirements for personal kits and equipment for camping.</td></tr>
        <tr><td>Know how to select a campsite or anchorage for a patrol camp.</td></tr>
        <tr><td>Demonstrate axe use, and tie specific knots.</td></tr>
        <tr><td>Pitch and pack tents, make repairs to shelters.</td></tr>
        <tr><td>Know camp cookery and proper food storage and disposal.</td></tr>
        <tr><td>Camped under canvas or in temporary huts for a total of at least 15 nights.</td></tr>
    </table>
    <table id="campWardenTable" style="display: none;">
        <tr><th><img src="assets/img/badges/17.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Camp Warden</th></tr>
        <tr><td>Camped for at least ten nights on four occasions.</td></tr>
        <tr><td>Assisted as a Quartermaster or Camp Warden for several days.</td></tr>
        <tr><td>Know tent craft and the safe storage of camping materials.</td></tr>
        <tr><td>Maintain a camp library and have knowledge of sanitation and first aid.</td></tr>
    </table>
    
    <table id="cancerAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/18.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cancer Awareness</th></tr>
        <tr><td>Recognize carcinogens encountered in daily life.</td></tr>
        <tr><td>Know cancer treatment basics and how to create public awareness.</td></tr>
        <tr><td>Promote understanding of cancer signs, symptoms, and myths.</td></tr>
    </table>
    
    <table id="carpenterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/19.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Carpenter</th></tr>
        <tr><td>Drive screws without damaging wood or screws.</td></tr>
        <tr><td>Make saw cuts, sharpen tools, and perform carpentry techniques.</td></tr>
        <tr><td>Construct furniture or assist in repairing school furniture.</td></tr>
    </table>
    
    <table id="citizenTable" style="display: none;">
        <tr><th><img src="assets/img/badges/20.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Citizen</th></tr>
        <tr><td>Know voter qualifications and encourage voting in the community.</td></tr>
        <tr><td>Understand the roles of government officials, local bodies, and the judicial system.</td></tr>
        <tr><td>Participate in a mock parliament.</td></tr>
    </table>
    
    <table id="climberTable" style="display: none;">
        <tr><th><img src="assets/img/badges/21.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Climber</th></tr>
        <tr><td>Must be at least 14 years old.</td></tr>
        <tr><td>Knowledge of a 2 km radius in a mountainous area, including nearest phone and doctor for emergencies.</td></tr>
        <tr><td>Navigate using a compass and a Survey of India map; demonstrate climbing ability.</td></tr>
        <tr><td>Knowledge of first aid for fractures, dislocations, bruises, concussions, and shock; know patient transport methods.</td></tr>
        <tr><td>Complete a three-day hike in a mountainous area of at least 1200 meters (not consecutive).</td></tr>
        <tr><td>Obtain a Rock Climbing Certificate from a recognized course.</td></tr>
    </table>
    
    <table id="civilDefenceTable" style="display: none;">
        <tr><th><img src="assets/img/badges/22.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Civil Defence</th></tr>
        <tr><td>Familiar with Civil Defence services in a 1 km radius, including Warden’s post, First Aid post, and hospitals.</td></tr>
        <tr><td>Fill and submit accurate emergency reports to Wardens.</td></tr>
        <tr><td>Knowledge of first aid and rescue methods for air raid casualties.</td></tr>
        <tr><td>Learn two fire-fighting methods.</td></tr>
        <tr><td>Provide a certificate for Civil Defence training in fire-fighting, first aid, messaging, or telecommunication.</td></tr>
        <tr><td>Techniques for rescuing people from collapsed buildings.</td></tr>
    </table>
    <table id="communitySingingTable" style="display: none;">
        <tr><th><img src="assets/img/badges/23.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Community Singing</th></tr>
        <tr><td>Sing two songs in a regional or mother tongue.</td></tr>
        <tr><td>Explain the meaning of the songs.</td></tr>
        <tr><td>Sing one song in a non-native language with correct pronunciation.</td></tr>
        <tr><td>Teach and present a song with a group in a campfire or rally.</td></tr>
    </table>
    
    <table id="communityWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/24.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Community Worker</th></tr>
        <tr><td>Understand the community development process.</td></tr>
        <tr><td>Recruit and inspire 12 young boys to join the movement.</td></tr>
        <tr><td>Act as a liaison between the community and development resources like banks and hospitals.</td></tr>
        <tr><td>Help solve two basic community needs (e.g., clean water or school buildings).</td></tr>
        <tr><td>Assist in an immunization camp in the locality.</td></tr>
    </table>
    
    <table id="computerAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/25.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Computer Awareness</th></tr>
        <tr><td>Knowledge of the history of computers and latest developments.</td></tr>
        <tr><td>Understand computer components and peripherals.</td></tr>
        <tr><td>Use computers for Scout/Guide activities.</td></tr>
        <tr><td>Familiarity with commonly used software packages.</td></tr>
        <tr><td>Perform:</td></tr>
        <tr><td>Use DVD, pendrive, and hard drive.</td></tr>
        <tr><td>Boot and shut down a computer.</td></tr>
    </table>
    
    <table id="cookTable" style="display: none;">
        <tr><th><img src="assets/img/badges/26.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cook</th></tr>
        <tr><td>Understand balanced diet essentials.</td></tr>
        <tr><td>Plan a week-long camp menu, including quantities for a patrol of six Scouts.</td></tr>
        <tr><td>Build a cooking area, use traditional methods (Maghan Chulah, trench fire), and prepare five dishes and two beverages.</td></tr>
        <tr><td>Serve food properly.</td></tr>
        <tr><td>Store provisions hygienically.</td></tr>
    </table>
    
    <table id="cyclistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/27.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cyclist</th></tr>
        <tr><td>Possess or use a bicycle/motorcycle for at least six months, equipped with basic safety features.</td></tr>
        <tr><td>Ride safely, maintain the machine, and repair punctures or brakes.</td></tr>
        <tr><td>Learn traffic rules, road signs, and the highway code.</td></tr>
        <tr><td>Recall a message after an hour’s ride.</td></tr>
        <tr><td>Carry a casualty on a bicycle ambulance.</td></tr>
    </table>
    
    <table id="dairymanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/28.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Dairyman</th></tr>
        <tr><td>Manage a dairy animal for three months (certificate required).</td></tr>
        <tr><td>Care for dairy utensils and demonstrate milking and milk sterilization.</td></tr>
        <tr><td>Knowledge of milk processing (e.g., curd, butter, ghee).</td></tr>
        <tr><td>Learn cattle first aid and common diseases from a vet.</td></tr>
        <tr><td>Promote improved cattle feed and artificial insemination.</td></tr>
    </table>
    <table id="debaterTable" style="display: none;">
        <tr><th>Debater</th></tr>
        <tr><td>Propose and oppose topics in debates.</td></tr>
        <tr><td>Deliver a 5-minute debate with prepared notes.</td></tr>
        <tr><td>Understand rules, duties, and powers of a debate chairman.</td></tr>
        <tr><td>Successfully lead group discussions.</td></tr>
    </table>
    
    <table id="desertFolkTable" style="display: none;">
        <tr><th><img src="assets/img/badges/30.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Desert Folk</th></tr>
        <tr><td>Study desert geography, lifestyle, and traditions through three 24 sq. km hikes.</td></tr>
        <tr><td>Understand irrigation methods, water conservation, and government assistance.</td></tr>
        <tr><td>Create handicrafts or ropes from local materials.</td></tr>
        <tr><td>Complete 51 hours of desert-related service (e.g., anti-locust campaigns).</td></tr>
    </table>
    
    <table id="disasterManagementTable" style="display: none;">
        <tr><th><img src="assets/img/badges/32.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Disaster Management</th></tr>
        <tr><td>Define disasters and hazards, both natural and manmade.</td></tr>
        <tr><td>Learn about disaster management agencies and civil defence basics.</td></tr>
        <tr><td>Understand safety tips for homes, industries, and traffic.</td></tr>
        <tr><td>Use communication tools like fax, email, and social media for disaster reporting.</td></tr>
        <tr><td>Learn rehabilitative methods and identify government and NGO support.</td></tr>
    </table>
    
    <table id="drugAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/31.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Drug Awareness</th></tr>
        <tr><td>Learn about various drugs and their health risks.</td></tr>
        <tr><td>Understand addiction, dependence, and withdrawal.</td></tr>
        <tr><td>Plan a drug awareness program and know available help for addicts.</td></tr>
    </table>
    
    <table id="ecologistTable" style="display: none;">
        <tr><th>Ecologist</th></tr>
        <tr><td> Work with specialists to educate about ecological balance.</td></tr>
        <tr><td>Organize Van Mahotsav during monsoons.</td></tr>
        <tr><td>Solve issues like soil erosion, tree cutting, water pollution, air pollution, or littering.</td></tr>
    </table>
    
    <table id="electricianTable" style="display: none;">
        <tr><th><img src="assets/img/badges/33.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Electrician</th></tr>
        <tr><td>Learn electrical terms and safety precautions.</td></tr>
        <tr><td>Replace switches, lamps, and fuses, and repair basic appliances.</td></tr>
        <tr><td>Understand electric meters and consumption calculation.</td></tr>
        <tr><td>Treat electric shocks.</td></tr>
    </table>
    
    <table id="electronicsTable" style="display: none;">
        <tr><th><img src="assets/img/badges/34.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Electronics</th></tr>
        <tr><td>Learn basic electronics theory and functions of resistors, capacitors, diodes, and transistors.</td></tr>
        <tr><td>Demonstrate simple electronic projects (e.g., electromagnet or telegraph key).</td></tr>
    </table>
    
    <table id="firemanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/38.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Fireman</th></tr>
        <tr><td>Dangers of inflammable articles: Oil lamps, spirit stoves, flannelette, festival decorations, cotton, wool, celluloid, sun’s rays focusing.</td></tr>
        <tr><td>Gas and electric hazards: Tracing gas escapes, faulty insulation risks.</td></tr>
        <tr><td>Fire outbreak protocols: Immediate actions, calling fire brigade/ambulance, knowing alarm positions, pending actions before help arrives.</td></tr>
        <tr><td>Fire extinguishing: Using extinguishers, buckets, bucket chains.</td></tr>
        <tr><td>Handling specific fires: Clothes, petrol, chimneys, motor cars, curtains, electric hearths, grass, and rick fires.</td></tr>
        <tr><td>Crowd control and rescue operations: Using sacrum, carrying injured, improvising ropes, knots, rescue techniques, panic prevention, cattle rescue.</td></tr>
        <tr><td>Advanced techniques: Using hoses, hydrants, escape chutes (where applicable).</td></tr>
    </table>
    
    <table id="floristTable" style="display: none;">
        <tr><th><img src="assets/img/badges/39.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Florist</th></tr>
        <tr><td>Floral knowledge: Identifying wildflowers, seeds, grasses, and understanding their habitats and seed distribution.</td></tr>
        <tr><td>Uses of plants: Knowing local plant names, their properties, and uses.</td></tr>
        <tr><td>Practical skills: Arranging flowers aesthetically, preserving and transporting flowers.</td></tr>
    </table>
    
    <table id="folkDancerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/40.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Folk Dancer</th></tr>
        <tr><td>Cultural understanding: Knowing the cultural background of folk dances.</td></tr>
        <tr><td>Performance requirement: Learning and performing four folk dances, two from other states, two group dances.</td></tr>
        <tr><td>Community involvement: Performing in rural or slum areas.</td></tr>
    </table>
    
    <table id="foresterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/41.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Forester</th></tr>
        <tr><td>Basics of forestry: Forest importance in India, rearing seedlings, nursery preparation, transplanting seasons.</td></tr>
        <tr><td>Tree knowledge: Growth, identifying 12 tree species by bark, leaves, flowers, fruit; their uses.</td></tr>
        <tr><td>Forest management: Preventing fires, soil erosion measures, maintaining plantations, calculating timber.</td></tr>
        <tr><td>Social forestry: Avenue plantation, roadside trees, and species knowledge.</td></tr>
    </table>
    
    <table id="friendToAnimalsTable" style="display: none;">
        <tr><th><img src="assets/img/badges/42.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Friend to Animals</th></tr>
        <tr><td>Animal care: Habits, diets, and identifying cruelty in horses, cows, dogs, etc.</td></tr>
        <tr><td>Health knowledge: Treating minor ailments, accident response, knowing animal welfare laws.</td></tr>
        <tr><td>Pet care: Maintaining a pet for 12 months.</td></tr>
        <tr><td>Wildlife understanding: Care for birds, insects, and reptiles.</td></tr>
    </table>
    
    <table id="gamesLeaderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/43.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Games Leader</th></tr>
        <tr><td>Game diversity: Leading Indian outdoor, indoor, tag, relay, sense training, and ball games.</td></tr>
        <tr><td>Organizational skills: Conducting competitions, weekend games for kids.</td></tr>
        <tr><td>Sportsmanship: Teaching discipline and fair play.</td></tr>
    </table>
    
    <table id="gardenerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/44.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Gardener</th></tr>
        <tr><td>Planting skills: Digging ground, growing six vegetables, or using pots in urban areas.</td></tr>
        <tr><td>Gardening knowledge: Identifying 12 plants, demonstrating pruning, budding, or grafting.</td></tr>
        <tr><td>Community gardening: Maintaining parks or neighbors’ gardens.</td></tr>
    </table>
    
    <table id="goodNeighbourTable" style="display: none;">
        <tr><th><img src="assets/img/badges/45.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Good Neighbour</th></tr>
        <tr><td>Cultural exploration: Knowing geography and history of three states.</td></tr>
        <tr><td>Cultural exchange: Corresponding with Scouts, camping, and understanding people and languages.</td></tr>
        <tr><td>Documentation: Preparing a logbook.</td></tr>
    </table>
    
    <table id="gymnastTable" style="display: none;">
        <tr><th><img src="assets/img/badges/46.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Gymnast</th></tr>
        <tr><td>Under 16 Years:</td></tr>
        <tr><td>Posture and movement: Upright carriage, running style, rope climbing, balancing exercises.</td></tr>
        <tr><td>Gymnastic exercises: Somersaults, handstands, cartwheels, vaults.</td></tr>
        <tr><td>Over 16 Years:</td></tr>
        <tr><td>Training commitment: Attending gym classes.</td></tr>
        <tr><td>Advanced routines: Rope climbing, handstands, balancing on bars, traveling on apparatus.</td></tr>
    </table>
    
    <table id="handymanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/47.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Handyman</th></tr>
        <tr><td>Skills list: Painting, whitewashing, fixing taps, hanging curtains, furniture repair, sharpening tools, glazing windows, thatching huts, plastering, repairing toys, polishing vehicles.</td></tr>
    </table>
    
    <table id="healthymanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/48.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Healthyman</th></tr>
        <tr><td>Body care basics: Importance of heart, lungs, skin, teeth, and hygiene rules.</td></tr>
        <tr><td>Health habits: Benefits of clean air, dangers of tobacco, alcohol, and drugs.</td></tr>
        <tr><td>Fitness training: Training a Patrol in exercises.</td></tr>
    </table>
    <table id="herbalistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/49.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Herbalist</th></tr>
        <tr><td>Medicinal plants: Collecting and identifying 12 medicinal and cooking herbs, maintaining a herbarium.</td></tr>
        <tr><td>Practical knowledge: Preparing remedies and knowing medicinal uses.</td></tr>
    </table>
    
    <table id="heritageTable" style="display: none;">
        <tr><th><img src="assets/img/badges/50.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Heritage</th></tr>
        <tr><td>Cultural exploration: Scrapbooks on Indian heritage—nature, art, monuments, and culture.</td></tr>
        <tr><td>Preservation: Collecting songs, riddles, and folklore to celebrate diversity.</td></tr>
    </table>
    
    <table id="hospitalmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/52.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Hospitalman</th></tr>
        <tr><td>Skills Demonstrated:</td></tr>
        <tr><td>Preparing and ventilating a sickroom.</td></tr>
        <tr><td>Administering sponge baths, giving medicines, and measuring vital signs (temperature, pulse, respiration).</td></tr>
        <tr><td>Preparing special food for invalids and preventing bedsores.</td></tr>
        <tr><td>Properly applying roller bandages to hands, knees, and feet.</td></tr>
        <tr><td>Understanding materials used for dressing wounds.</td></tr>
    </table>
    
    <table id="interpreterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/53.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Interpreter</th></tr>
        <tr><td>Requirements:</td></tr>
        <tr><td>Conduct a conversation and write simple letters in two languages (excluding the mother tongue).</td></tr>
        <tr><td>Translate text into another Indian language.</td></tr>
        <tr><td>Spend six hours with deaf individuals to better understand their communication needs.</td></tr>
        <tr><td>Note: An additional badge can be worn to indicate languages spoken.</td></tr>
    </table>
    
    <table id="interpreterDeafTable" style="display: none;">
        <tr><th><img src="assets/img/badges/54.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Interpreter to the Deaf</th></tr>
        <tr><td>Skills Required:</td></tr>
        <tr><td>Read finger spelling at 20 letters/minute.</td></tr>
        <tr><td>Send finger spelling at 30 letters/minute.</td></tr>
        <tr><td>Spend ten hours with deaf individuals to develop communication skills.</td></tr>
    </table>
    
    <table id="journalistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/55.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Journalist</th></tr>
        <tr><td>Key Competencies:</td></tr>
        <tr><td>Serve on editorial staff for at least six months.</td></tr>
        <tr><td>Report on troop activities and events like rallies or lectures.</td></tr>
        <tr><td>Publish at least one article and understand magazine layout ("make up").</td></tr>
        <tr><td>Familiarity with typefaces, correction signs, and proof-checking.</td></tr>
    </table>
    
    <table id="launderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/56.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Launder</th></tr>
        <tr><td>Demonstrations:</td></tr>
        <tr><td> Wash and finish garments (white, colored, woolen, and silk).</td></tr>
        <tr><td>Ironing, stain removal, and making boiling water starch.</td></tr>
        <tr><td>Note: Tests must be conducted in the examiner's presence.</td></tr>
    </table>
    
    <table id="leatherWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/57.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Leather Worker</th></tr>
        <tr><td>Skills Demonstrated:</td></tr>
        <tr><td>Repair and fix shoes, chappals, or leather articles.</td></tr>
        <tr><td>Understand decorative work on leather, such as staining and crafting wallets or handbags.</td></tr>
    </table>
    
    <table id="leprosyControlTable" style="display: none;">
        <tr><th><img src="assets/img/badges/58.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Leprosy Control</th></tr>
        <tr><td>Initiatives:</td></tr>
        <tr><td>Spread awareness that leprosy is curable.</td></tr>
        <tr><td>Conduct screening programs in educational institutions.</td></tr>
        <tr><td>Educate communities to combat stigma and encourage medical consultations.</td></tr>
    </table>
    
    <table id="literacyTable" style="display: none;">
        <tr><th><img src="assets/img/badges/59.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Literacy</th></tr>
        <tr><td>Tasks:</td></tr>
        <tr><td>Organize literacy drives for adults.</td></tr>
        <tr><td>Help start night schools and teach basic reading, writing, and arithmetic.</td></tr>
        <tr><td>Prepare motivational posters and arrange exhibitions for adult literacy campaigns.</td></tr>
    </table>
    
    <table id="mapMakerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/60.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Map Maker</th></tr>
        <tr><td>Projects:</td></tr>
        <tr><td>Create maps using triangulation, compass, and plane table.</td></tr>
        <tr><td>Make road maps with detailed features.</td></tr>
        <tr><td>Enlarge or reduce maps to specified scales.</td></tr>
    </table>
    
    <table id="marksmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/61.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Marksman</th></tr>
        <tr><td>Proficiency Levels:</td></tr>
        <tr><td>Achieve minimum scores in rifle and air rifle shooting tests.</td></tr>
        <tr><td>Demonstrate knowledge of firearm safety, bullet trajectory, and rifle cleaning.</td></tr>
    </table>
    
    <table id="meteorologistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/62.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Meteorologist</th></tr>
        <tr><td>Activities:</td></tr>
        <tr><td>Build instruments like rain gauges, wind vanes, and thermometer shelters.</td></tr>
        <tr><td>Keep a weather log for one month.</td></tr>
        <tr><td>Forecast weather using barometers, cloud types, and traditional methods.</td></tr>
    </table>
    
    <table id="motorMechanicTable" style="display: none;">
        <tr><th><img src="assets/img/badges/63.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Motor Mechanic</th></tr>
        <tr><td>Demonstrations:</td></tr>
        <tr><td>Understand the working of an internal combustion engine.</td></tr>
        <tr><td>Perform tasks like oiling, adjusting brakes, replacing wheels, and cleaning carburetors.</td></tr>
        <tr><td>Diagnose and resolve car starting issues.</td></tr>
    </table>
    
    <table id="musicianTable" style="display: none;">
        <tr><th><img src="assets/img/badges/64.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Musician</th></tr>
        <tr><td>Performance Skills:</td></tr>
        <tr><td>Play an instrument (e.g., Veena, Flute, Piano).</td></tr>
        <tr><td>Sing or play classical Indian music.</td></tr>
        <tr><td>Teach community songs to at least 40 children.</td></tr>
    </table>
    
    <table id="naturalistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/65.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Naturalist</th></tr>
        <tr><td>Knowledge and Observation:</td></tr>
        <tr><td>Explain the development of flowers, animals, or insects.</td></tr>
        <tr><td>Maintain a nature diary or create collections of flora, fauna, or sketches.</td></tr>
        <tr><td>Identify birds, animals, or trees through observation or museum visits.</td></tr>
    </table>
    
    <table id="nutritionEducatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/66.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Nutrition Educator</th></tr>
        <tr><td>Responsibilities:</td></tr>
        <tr><td>Understand nutritional principles and identify malnutrition.</td></tr>
        <tr><td>Develop balanced diets for children, mothers, and adults.</td></tr>
        <tr><td>Educate the public on the dangers of poor nutrition and organize nutrition surveys.</td></tr>
    </table>
        <!-- Oarsman Badge Table -->
    <table id="oarsmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/67.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Oarsman</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Row, scull, and manage boats single-handedly.</td></tr>
        <tr><td>Demonstrate safety practices and maintenance of rowing equipment.</td></tr>
    </table>
    
    <!-- Pathfinder Badge Table -->
    <table id="pathfinderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/68.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Pathfinder</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Identify public buildings, key landmarks, and transport systems.</td></tr>
        <tr><td>Guide strangers and assist others within the community.</td></tr>
        <tr><td>Life impact: Enhances social responsibility and fosters interpersonal skills.</td></tr>
    </table>
    
    <!-- Photographer Badge Table -->
    <table id="photographerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/69.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Photographer</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Handle a camera and take well-composed shots of landscapes.</td></tr>
        <tr><td>Develop basic editing techniques.</td></tr>
        <tr><td>Life impact: Encourages innovation while blending art and science.</td></tr>
    </table>
    
    <!-- Pioneer Badge Table -->
    <table id="pioneerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/70.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Pioneer</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Build bridges, shelters, and structures with tools and materials.</td></tr>
        <tr><td>Emphasize teamwork and problem-solving.</td></tr>
        <tr><td>Life impact: Develops confidence to tackle challenges with a solution-oriented mindset.</td></tr>
    </table>
    
    <!-- Plumber Badge Table -->
    <table id="plumberTable" style="display: none;">
        <tr><th><img src="assets/img/badges/71.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Plumber</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Fix taps, clean drains, and ensure proper water flow.</td></tr>
        <tr><td>Life impact: Builds independence and helps Scouts contribute to their households and communities.</td></tr>
    </table>
    
    <!-- Poultry Farmer Badge Table -->
    <table id="poultryFarmerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/72.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Poultry Farmer</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Care for poultry, hatch eggs, and manage a small-scale poultry operation.</td></tr>
        <tr><td>Life impact: Strengthens the connection to nature and fosters accountability.</td></tr>
    </table>
    
    <!-- Public Healthyman Badge Table -->
    <table id="publicHealthymanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/74.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Public Healthyman</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Learn about disease prevention, sanitation, and pest control.</td></tr>
        <tr><td>Educate others on hygiene and its importance in preventing illnesses.</td></tr>
        <tr><td>Life impact: Positions Scouts as leaders in promoting wellness.</td></tr>
    </table>
    
    <!-- Rescuer Badge Table -->
    <table id="rescuerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/76.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rescuer</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Learn swimming, CPR, and basic rescue techniques.</td></tr>
        <tr><td>Life impact: Instills bravery and compassion in high-stress situations.</td></tr>
    </table>
    
    <!-- Rural Engineer Badge Table -->
    <table id="ruralEngineerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/77.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rural Engineer</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Build huts, culverts, and bridges with local materials.</td></tr>
        <tr><td>Develop rural latrines, smokeless stoves, and compost pits.</td></tr>
        <tr><td>Life impact: Contributes to sustainable development and rural empowerment.</td></tr>
    </table>
    
    <!-- Reader Badge Table -->
    <table id="readerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/75.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Reader</th></tr>
        <tr><td>Skills:</td></tr>
        <tr><td>Read biographies, cultural books, and nature-focused literature.</td></tr>
        <tr><td>Life impact: Encourages lifelong education and intellectual growth.</td></tr>
    </table>
    
    <!-- Rescuer Badge Requirements -->
    <table id="rescuerRequirementsTable" style="display: none;">
        <tr><th>Rescuer Badge Requirements</th></tr>
        <tr><td>Swimming and Rescues: Must pass the Swimmer Badge test and demonstrate four rescue methods and three release techniques, carrying a person 9.1 meters.</td></tr>
        <tr><td>Diving and Recovery: Dive to at least 1.5m depth to retrieve a 2.3 kg object.</td></tr>
        <tr><td>Resuscitation: Demonstrate mouth-to-mouth resuscitation.</td></tr>
        <tr><td>Swim and Undress: Swim 45.7 meters and undress in water before reaching the ground.</td></tr>
        <tr><td>Life-Line Throwing: Accurately throw a lifeline at a mark 91m away.</td></tr>
        <tr><td>Casualty Carrying: Demonstrate at least two methods of carrying casualties.</td></tr>
    </table>
    
    <table id="safetyKnowledgeTable" style="display: none;">
        <tr><th>Safety Knowledge Requirements</th></tr>
        <tr><td>Individual Tests:</td></tr>
        <tr><td>Understand road safety rules for walking and crossing.</td></tr>
        <tr><td>Learn proper use of public transport and passenger etiquette.</td></tr>
        <tr><td>Group Tests:</td></tr>
        <tr><td>Organize school safety patrols and traffic games.</td></tr>
        <tr><td>Promote home and industrial safety practices.</td></tr>
        <tr><td>Educate on miscellaneous safety topics like firearm use and emergency responses.</td></tr>
    </table>
    
    <table id="salesmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/80.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Salesman Requirements</th></tr>
        <tr><td>Analyze merchandise processes and report findings.</td></tr>
        <tr><td>Demonstrate selling skills and maintain records of profit margins.</td></tr>
        <tr><td>Obtain practical sales experience and explore career insights from successful salespeople.</td></tr>
        <tr><td>Highlight the importance of truthfulness and courtesy in salesmanship.</td></tr>
    </table>
    
    <table id="sanitationPromoterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/81.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sanitation Promoter Requirements</th></tr>
        <tr><td>Educate on clean drinking water practices and food protection.</td></tr>
        <tr><td>Promote proper waste disposal and use of compost pits.</td></tr>
        <tr><td>Advocate for health salt usage and build affordable latrines.</td></tr>
        
    </table>
    
    <table id="scholarTable" style="display: none;">
        <tr><th><img src="assets/img/badges/82.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Scholar Requirements</th></tr>
        <tr><td>Maintain regular attendance and a minimum of 65% marks.</td></tr>
        <tr><td>Exhibit exemplary behavior, loyalty, and helpfulness at school.</td></tr>
        <tr><td>Surrender the badge if failing to meet standards.</td></tr>
    </table>
    
    <table id="secretaryTable" style="display: none;">
        <tr><th><img src="assets/img/badges/83.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Secretary Requirements</th></tr>
        <tr><td>Understand scouting administration and committee procedures.</td></tr>
        <tr><td>Write or type with proficiency and manage simple financial accounts.</td></tr>
        <tr><td>Take on secretarial duties for three months and demonstrate agenda preparation.</td></tr>
    </table>
    
    <table id="seaFishermanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/84.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sea Fisherman Requirements</th></tr>
        <tr><td>Gain practical experience with sea fishing methods and repair nets.</td></tr>
        <tr><td>Identify local fish varieties and understand storm/distress signals.</td></tr>
    </table>
    
    <table id="selfDefenseTable" style="display: none;">
        <tr><th><img src="assets/img/badges/85.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Self-Defense Requirements</th></tr>
        <tr><td>Karate Option:</td></tr>
        <tr><td>Master stances, punching, kicking, and forms.</td></tr>
        <tr><td>Demonstrate defense against grabbing attacks.</td></tr>
        <tr><td>Judo Option:</td></tr>
        <tr><td>Learn break falling, balance breaking, and fundamental techniques.</td></tr>
        <tr><td>Demonstrate self-defense techniques and release grips.</td></tr>
    </table>
    
    <table id="signallerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/86.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Signaller Requirements</th></tr>
        <tr><td>Send and receive messages in Semaphore and Morse code at specified speeds.</td></tr>
        <tr><td>Understand recognized procedures and improve message transmission methods.</td></tr>
    </table>
    
    <table id="soilConservatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/87.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Soil Conservator Requirements</th></tr>
        <tr><td>Study soil erosion causes and prevention methods.</td></tr>
        <tr><td>Conduct field studies and propose conservation solutions.</td></tr>
    </table>
    
    <table id="solarEnergyAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/88.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Solar Energy Awareness Requirements</th></tr>
        <tr><td>Understand the amount and motion of solar energy at various locations and times, using instruments to observe the sun's position and angular measurements.</td></tr>
        <tr><td>Learn different methods of collecting, storing, and using solar energy (e.g., solar cookers, photovoltaic systems).</td></tr>
        <tr><td>Demonstrate and understand the working of solar energy installations and appliances.</td></tr>
        <tr><td>Discuss the pros and cons of solar energy, and know organizations that assist in its development and testing.</td></tr>
    </table>
    
    <table id="stalkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/89.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Stalker Requirements</th></tr>
        <tr><td>Learn how to stalk both by day and night using cover, camouflage, wind, shadows, and background.</td></tr>
        <tr><td>Study and document six wild birds or animals in their natural habitat through photos or sketches.</td></tr>
        <tr><td>Make plaster casts of animal tracks, including at least one wild animal.</td></tr>
    </table>
    
    <table id="starManTable" style="display: none;">
        <tr><th><img src="assets/img/badges/90.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Star Man Requirements</th></tr>
        <tr><td>Keep a log of observations on stars, moon, and planets for three months.</td></tr>
        <tr><td>Demonstrate the relative positions and movements of celestial bodies through models or diagrams.</td></tr>
        <tr><td>Identify constellations and stars, and use stars to find compass directions.</td></tr>
    </table>
    
    <table id="swimmerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/91.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Swimmer Requirements</th></tr>
        <tr><td>Swim specific distances with clothes on and undress in water.</td></tr>
        <tr><td>Perform various swimming strokes (e.g., breaststroke, backstroke).</td></tr>
        <tr><td>Dive, pick up objects from the bottom, and explain safety precautions.</td></tr>
        <tr><td>Teach a non-swimmer basic swimming principles.</td></tr>
    </table>
    
    <table id="tailorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/92.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Tailor Requirements</th></tr>
        <tr><td>Cut and sew a Scout shirt and shorts or equivalent garments.</td></tr>
        <tr><td>Patch or darn a small hole in garments.</td></tr>
    </table>
    
    <table id="telegraphistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/93.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Telegraphist Requirements</th></tr>
        <tr><td>Understand simple electric circuits and Morse code.</td></tr>
        <tr><td>Send and receive messages using a Morse key at 30 letters per minute.</td></tr>
        <tr><td>Understand wireless telegraphy principles.</td></tr>
    </table>
    
    <table id="trackerTable" style="display: none;">
        <tr><th>Tracker Requirements</th></tr>
        <tr><td>Recognize characteristics of human footprints and animal tracks.</td></tr>
        <tr><td>Solve tracking stories and make plaster casts of various tracks.</td></tr>
        <tr><td>Lay a trail with different kinds of signs over unfamiliar terrain.</td></tr>
    </table>
    
    <table id="worldConservationTable" style="display: none;">
        <tr><th><img src="assets/img/badges/94.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Conservation Requirements</th></tr>
        <tr><td>Sketch and describe the water cycle.</td></tr>
        <tr><td>Identify pollution causes and control methods for air, water, soil, and waste.</td></tr>
        <tr><td>Understand threats to animal species and conservation efforts.</td></tr>
        <tr><td>Conduct experiments on soil erosion, plant growth, and weather tracking.</td></tr>
        <tr><td>Participate in anti-litter campaigns, nature trails, or conservation projects.</td></tr>
    </table>
    
    <table id="worldFriendshipTable" style="display: none;">
        <tr><th><img src="assets/img/badges/95.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Friendship Requirements</th></tr>
        <tr><td>Study geography and history of at least two countries other than your own.</td></tr>
        <tr><td>Correspond with an international Scout for at least one year.</td></tr>
        <tr><td>Learn about the World Scout Organization and the United Nations.</td></tr>
        <tr><td>Participate in international activities like relief projects or cultural exchanges.</td></tr>
    </table>
    
    <table id="yogaTable" style="display: none;">
        <tr><th><img src="assets/img/badges/96.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Yoga Requirements</th></tr>
        <tr><td>Understand the types of Yoga (Gyan, Karma, Ashtang, Bhakti).</td></tr>
        <tr><td>Practice and understand the eight parts of Ashtang Yoga.</td></tr>
        <tr><td>Follow guidelines for practicing Yoga, including Asanas and Pranayama.</td></tr>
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