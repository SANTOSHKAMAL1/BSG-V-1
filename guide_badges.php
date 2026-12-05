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
                <div class="col-md-12">
                    <div class="about_us_left">
                        <h2 style="text-align:center; padding-bottom:3px; color:#164b88;">Guide Proficiency Badges</h2>
                        <p style="font-weight:bold;text-align:center;">Holder of a Proficiency Badge should always keep her knowledge up-to-date. If not found so by an appropriate authority the badge can be withdrawn.</p>
                    </div>
                </div>
                   <div class="table-container" style="padding:10px; border:1px solid #eee; border-radius:10px;">
                         <table class="table table-bordered" style="width:100%;">
                            <tr>
                                <td id="aidsAwareness" class="hover-target" style="width:14.14%;" style="width:14.14%;"><img src="assets/img/badges/guide/AIDS AWARENESS.jpg" width="100%" onclick="showTable('aidsAwarenessTable')"  /></td>
                                <td id="alpanaOrRangoli" class="hover-target" style="width:14.14%;" style="width:14.14%;"><img src="assets/img/badges/guide/ALPANA OR RANGOLI.jpg" width="100%" onclick="showTable('alpanaOrRangoliTable')"  /></td>
                                <td id="archery" class="hover-target" style="width:14.14%;" style="width:14.14%;"><img src="assets/img/badges/guide/ARCHER.jpg" width="100%" onclick="showTable('archeryTable')"  /></td>
                                <td id="artist" class="hover-target" style="width:14.14%;" style="width:14.14%;"><img src="assets/img/badges/guide/ARTIST.jpg" width="100%" onclick="showTable('artistTable')"  /></td>
                                <td id="athlete" class="hover-target" style="width:14.14%;" style="width:14.14%;"><img src="assets/img/badges/guide/ATHLETE.jpg" width="100%" onclick="showTable('athleteTable')"  /></td>
                                <td id="basketWorker" class="hover-target" style="width:14.14%;" style="width:14.14%;"><img src="assets/img/badges/guide/BASKET WORKER.jpg" width="100%" onclick="showTable('basketWorkerTable')"  /></td>
                                <td id="beautician" class="hover-target" style="width:14.14%;" style="width:14.14%;"><img src="assets/img/badges/guide/BEAUTICIAN.jpg" width="100%" onclick="showTable('beauticianTable')"  /></td>
                            </tr>
                            <tr>
                                <th>AIDS AWARENESS</th>
                                <th>ALPANA OR RANGOLI</th>
                                <th>ARCHER</th>
                                <th>ARTIST</th>
                                <th>ATHLETE</th>
                                <th>BASKET WORKER</th>
                                <th>BEAUTICIAN</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="beeMaster" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/BEE MASTER.jpg" width="100%"  onclick="showTable('beeMasterTable')" /></td>
                                 <td id="birdWarden" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/BIRD WARDEN.jpg" width="100%"  onclick="showTable('birdWardenTable')" /></td>
                                 <td id="boatman" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/BOATMAN.jpg" width="100%"  onclick="showTable('boatmanTable')" /></td>
                                 <td id="bookBinder" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/BOOK BINDER.jpg" width="100%"  onclick="showTable('bookBinderTable')" /></td>
                                 <td id="brailleProficiency" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/BRAILLE.jpg" width="100%" onclick="showTable('brailleProficiencyTable')"/></td>
                                 <td id="campWarden" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/CAMP WARDEN.jpg" width="100%"  onclick="showTable('campWardenTable')" /></td>
                                 <td id="camper" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/CAMPER.jpg" width="100%"  onclick="showTable('camperTable')" /></td>
                            </tr>
                            <tr>
                                <th>BEE MASTER</th>
                                <th>BIRD WARDEN</th>
                                <th>BOATMAN</th>
                                <th>BOOK BINDER</th>
                                <th>BRAILLE</th>
                                <th>CAMP WARDEN</th>
                                <th>CAMPER</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="cancerAwareness" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/CANCER AWARENESS.jpg" width="100%" onclick="showTable('cancerAwarenessTable')"  /></td>
                                 <td id="chorister" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/CHORISTER.jpg" width="100%"  onclick="showTable('choristerTable')" /></td>
                                 <td id="citizen" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/CITIZEN.jpg" width="100%"  onclick="showTable('citizenTable')" /></td>
                                 <td id="civilDefence" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/CIVIL DEFENCE.jpg" width="100%" onclick="showTable('civilDefenceTable')"  /></td>
                                 <td id="climber" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/CLIMBER.jpg" width="100%"  onclick="showTable('climberTable')" /></td>
                                 <td id="communitySinging" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/COMMUNITY singing.jpg" width="100%" onclick="showTable('communitySingingTable')"  /></td>
                                 <td id="communityWorker" class="hover-target" style="width:14.14%;"><img src="assets/img/badges/guide/COMMUNITY WORKER.jpg" width="100%" onclick="showTable('communityWorkerTable')"  /></td>
                            </tr>
                            <tr>
                                <th>CANCER AWARENESS</th>
                                <th>CHORISTER</th>
                                <th>CITIZEN</th>
                                <th>CIVIL DEFENCE</th>
                                <th>CLIMBER</th>
                                <th>COMMUNITY singing</th>
                                <th>COMMUNITY WORKER</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="computerAwareness" class="hover-target"><img src="assets/img/badges/guide/COMPUTER AWARENESS.jpg" width="100%" onclick="showTable('computerAwarenessTable')"  /></td>
                                 <td id="computerSkill" class="hover-target"><img src="assets/img/badges/guide/computer skill.jpg" width="100%" onclick="showTable('computerSkillTable')"  /></td>
                                 <td id="cook" class="hover-target"><img src="assets/img/badges/guide/cook.jpg" width="100%" onclick="showTable('cookTable')"  /></td>
                                 <td id="cyclist" class="hover-target"><img src="assets/img/badges/guide/cyclist.jpg" width="100%" onclick="showTable('cyclistTable')"/></td>
                                 <td id="dairymaid" class="hover-target"><img src="assets/img/badges/guide/dairymaid.jpg" width="100%" onclick="showTable('dairymaidTable')" /></td>
                                 <td id="dancer" class="hover-target"><img src="assets/img/badges/guide/dancer.jpg" width="100%" onclick="showTable('dancerTable')"/></td>
                                 <td id="debator" class="hover-target"><img src="assets/img/badges/guide/debator.jpg" width="100%" onclick="showTable('debatorTable')"/></td>
                            </tr>
                            <tr>
                                <th>COMPUTER AWARENESS</th>
                                <th>computer skill</th>
                                <th>cook</th>
                                <th>cyclist</th>
                                <th>dairymaid</th>
                                <th>dancer</th>
                                <th>debator</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="disasterManagement" class="hover-target"><img src="assets/img/badges/guide/disaster management.jpg" width="100%" onclick="showTable('disasterManagementTable')"/></td>
                                 <td id="domesticServices" class="hover-target"><img src="assets/img/badges/guide/domestic service.jpg" width="100%" onclick="showTable('domesticServicesTable')"/></td>
                                 <td id="drugAwareness" class="hover-target"><img src="assets/img/badges/guide/drug awareness.jpg" width="100%" onclick="showTable('drugAwarenessTable')" /></td>
                                 <td id="ecologist" class="hover-target"><img src="assets/img/badges/guide/ecologist.jpg" width="100%"  onclick="showTable('ecologistTable')"/></td>
                                 <td id="electronics" class="hover-target"><img src="assets/img/badges/guide/electronics.jpg" width="100%"  onclick="showTable('electronicsTable')"/></td>
                                 <td id="entertainer" class="hover-target"><img src="assets/img/badges/guide/entertainer.jpg" width="100%"  onclick="showTable('entertainerTable')"/></td>
                                 <td id="eventManager" class="hover-target"><img src="assets/img/badges/guide/event manager.jpg" width="100%"  onclick="showTable('eventManagerTable')"/></td>
                            </tr>
                            <tr>
                                <th>disaster management</th>
                                <th>domestic service</th>
                                <th>drug awareness</th>
                                <th>ecologist</th>
                                <th>electronics</th>
                                <th>entertainer</th>
                                <th>event manager</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="farmer" class="hover-target"><img src="assets/img/badges/guide/farmer.jpg" width="100%" onclick="showTable('farmerTable')"/></td>
                                 <td id="fireman" class="hover-target"><img src="assets/img/badges/guide/fireman.jpg" width="100%" onclick="showTable('firemanTable')"/></td>
                                 <td id="florist" class="hover-target"><img src="assets/img/badges/guide/florist.jpg" width="100%" onclick="showTable('floristTable')"/></td>
                                 <td id="folkDancer" class="hover-target"><img src="assets/img/badges/guide/folk dancer.jpg" width="100%" onclick="showTable('folkDancerTable')"/></td>
                                 <td id="freeBeingMe" class="hover-target"><img src="assets/img/badges/guide/free being me.jpg" width="100%" onclick="showTable('freeBeingMeTable')"/></td>
                                 <td id="friendToAnimals" class="hover-target"><img src="assets/img/badges/guide/friend to animals.jpg" width="100%" onclick="showTable('friendToAnimalsTable')"/></td>
                                 <td id="gamesLeader" class="hover-target"><img src="assets/img/badges/guide/games leader.jpg" width="100%" onclick="showTable('gamesLeaderTable')"/></td>
                            </tr>
                            <tr>
                                <th>farmer</th>
                                <th>fireman</th>
                                <th>florist</th>
                                <th>folk dancer</th>
                                <th>free being me</th>
                                <th>friend to animals</th>
                                <th>games leader</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="gardener" class="hover-target"><img src="assets/img/badges/guide/gardner.jpg" width="100%" onclick="showTable('gardenerTable')" /></td>
                                 <td id="goodNeighbour" class="hover-target"><img src="assets/img/badges/guide/good neighbour.jpg" width="100%" onclick="showTable('goodNeighbourTable')" /></td>
                                 <td id="gymnast" class="hover-target"><img src="assets/img/badges/guide/gymnast.jpg" width="100%" onclick="showTable('gymnastTable')" /></td>
                                 <td id="handyWoman" class="hover-target"><img src="assets/img/badges/guide/handy women.jpg" width="100%" onclick="showTable('handyWomanTable')" /></td>
                                 <td id="health" class="hover-target"><img src="assets/img/badges/guide/health.jpg" width="100%" onclick="showTable('healthTable')" /></td>
                                 <td id="herbalist" class="hover-target"><img src="assets/img/badges/guide/herbalist.jpg" width="100%" onclick="showTable('herbalistTable')" /></td>
                                 <td id="heritage" class="hover-target"><img src="assets/img/badges/guide/heritage.jpg" width="100%"  onclick="showTable('heritageTable')"/></td>
                            </tr>
                            <tr>
                                <th>gardner</th>
                                <th>good neighbour</th>
                                <th>gymnast</th>
                                <th>handy women</th>
                                <th>health</th>
                                <th>herbalist</th>
                                <th>heritage</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="hiker" class="hover-target"><img src="assets/img/badges/guide/hiker.jpg" width="100%" onclick="showTable('hikerTable')" /></td>
                                 <td id="homeMaker" class="hover-target"><img src="assets/img/badges/guide/home maker.jpg" width="100%"  onclick="showTable('homeMakerTable')"/></td>
                                 <td id="hostess" class="hover-target"><img src="assets/img/badges/guide/hostess.jpg" width="100%" onclick="showTable('hostessTable')" /></td>
                                 <td id="interpreterDeaf" class="hover-target"><img src="assets/img/badges/guide/interpreter to the deaf.jpg" width="100%" onclick="showTable('interpreterDeafTable')" /></td>
                                 <td id="interpreter" class="hover-target"><img src="assets/img/badges/guide/interpreter.jpg" width="100%" onclick="showTable('interpreterTable')" /></td>
                                 <td id="journalist" class="hover-target"><img src="assets/img/badges/guide/journalist.jpg" width="100%" onclick="showTable('journalistTable')" /></td>
                                 <td id="knitter" class="hover-target"><img src="assets/img/badges/guide/knitter.jpg" width="100%" onclick="showTable('knitterTable')" /></td>
                            </tr>
                            <tr>
                                <th>hiker</th>
                                <th>home maker</th>
                                <th>hostess</th>
                                <th>interpreter to the deaf</th>
                                <th>interpreter</th>
                                <th>journalist</th>
                                <th>knitter</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="laceMaker" class="hover-target"><img src="assets/img/badges/guide/lace maker.jpg" width="100%" onclick="showTable('laceMakerTable')"  /></td>
                                 <td id="laundress" class="hover-target"><img src="assets/img/badges/guide/laundress.jpg" width="100%" onclick="showTable('laundressTable')"  /></td>
                                 <td id="leatherWorker" class="hover-target"><img src="assets/img/badges/guide/leather worker.jpg" width="100%" onclick="showTable('leatherWorkerTable')"  /></td>
                                 <td id="leprosyControl" class="hover-target"><img src="assets/img/badges/guide/leprosy control.jpg" width="100%"  onclick="showTable('leprosyControlTable')" /></td>
                                 <td id="literacy" class="hover-target"><img src="assets/img/badges/guide/literacy.jpg" width="100%" onclick="showTable('literacyTable')"  /></td>
                                 <td id="meteorologist" class="hover-target"><img src="assets/img/badges/guide/meterologist.jpg" width="100%" onclick="showTable('meteorologistTable')"  /></td>
                                 <td><img src="assets/img/badges/guide/music lover.jpg" width="100%" /></td>
                            </tr>
                            <tr>
                                <th>lace maker</th>
                                <th>laundress</th>
                                <th>leather worker</th>
                                <th>leprosy control</th>
                                <th>literacy</th>
                                <th>meterologist</th>
                                <th>music lover</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="musician" class="hover-target"><img src="assets/img/badges/guide/musician.jpg" width="100%"  onclick="showTable('musicianTable')" /></td>
                                 <td id="naturalist" class="hover-target"><img src="assets/img/badges/guide/naturalist.jpg" width="100%"  onclick="showTable('naturalistTable')" /></td>
                                 <td id="nutritionEducator" class="hover-target"><img src="assets/img/badges/guide/nutrition educator.jpg" width="100%"  onclick="showTable('nutritionEducatorTable')"  /></td>
                                 <td id="pathFinder" class="hover-target"><img src="assets/img/badges/guide/path finder.jpg" width="100%"   onclick="showTable('pathFinderTable')" /></td>
                                 <td id="photographer" class="hover-target"><img src="assets/img/badges/guide/photographer.jpg" width="100%"  onclick="showTable('photographerTable')"  /></td>
                                 <td id="pioneer" class="hover-target"><img src="assets/img/badges/guide/pioneer.jpg" width="100%"   onclick="showTable('pioneerTable')" /></td>
                                 <td id="populationEducation" class="hover-target"><img src="assets/img/badges/guide/population education.jpg" width="100%"  onclick="showTable('populationEducationTable')"  /></td>
                            </tr>
                            <tr>
                                <th>musician</th>
                                <th>naturalist</th>
                                <th>nutrition educator</th>
                                <th>path finder</th>
                                <th>photographer</th>
                                <th>pioneer</th>
                                <th>population education</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="poultryFarmer" class="hover-target"><img src="assets/img/badges/guide/poultry farmer.jpg" width="100%"  onclick="showTable('poultryFarmerTable')"   /></td>
                                 <td id="publicHealth" class="hover-target"><img src="assets/img/badges/guide/public health.jpg" width="100%"  onclick="showTable('publicHealthTable')"   /></td>
                                 <td id="reader" class="hover-target"><img src="assets/img/badges/guide/reader.jpg" width="100%"  onclick="showTable('readerTable')"   /></td>
                                 <td id="rescuer" class="hover-target"><img src="assets/img/badges/guide/rescuer.jpg" width="100%"  onclick="showTable('rescuerTable')"   /></td>
                                 <td id="ruralWorker" class="hover-target"><img src="assets/img/badges/guide/rural worker.jpg" width="100%"  onclick="showTable('ruralWorkerTable')"   /></td>
                                 <td id="safetyKnowledge" class="hover-target"><img src="assets/img/badges/guide/safety knowledge.jpg" width="100%"  onclick="showTable('safetyKnowledgeTable')"   /></td>
                                 <td id="salesWomen" class="hover-target"><img src="assets/img/badges/guide/sales women.jpg" width="100%"  onclick="showTable('salesWomenTable')"   /></td>
                            </tr>
                            <tr>
                                <th>poultry farmer</th>
                                <th>public health</th>
                                <th>reader</th>
                                <th>rescuer</th>
                                <th>rural worker</th>
                                <th>safety knowledge</th>
                                <th>sales women</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="sanitationPromoter" class="hover-target"><img src="assets/img/badges/guide/sanitation promotor.jpg" width="100%" onclick="showTable('sanitationPromoterTable')"/></td>
                                 <td id="scholar" class="hover-target"><img src="assets/img/badges/guide/scholor.jpg" width="100%" onclick="showTable('scholarTable')" /></td>
                                 <td id="seaFisherman" class="hover-target"><img src="assets/img/badges/guide/sea fisherman.jpg" width="100%" onclick="showTable('seaFishermanTable')" /></td>
                                 <td id="secretary" class="hover-target"><img src="assets/img/badges/guide/secretary.jpg" width="100%" onclick="showTable('secretaryTable')" /></td>
                                 <td id="selfDefence" class="hover-target"><img src="assets/img/badges/guide/self defence.jpg" width="100%" onclick="showTable('selfDefenceTable')" /></td>
                                 <td id="sickNurse" class="hover-target"><img src="assets/img/badges/guide/sick nurse.jpg" width="100%" onclick="showTable('sickNurseTable')" /></td>
                                 <td id="signaller" class="hover-target"><img src="assets/img/badges/guide/signaller.jpg" width="100%" onclick="showTable('signallerTable')" /></td>
                            </tr>
                            <tr>
                                <th>sanitation promotor</th>
                                <th>Scholar</th>
                                <th>sea fisherman</th>
                                <th>secretary</th>
                                <th>self defence</th>
                                <th>sick nurse</th>
                                <th>signaller</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="singer" class="hover-target"><img src="assets/img/badges/guide/singer.jpg" width="100%" onclick="showTable('singerTable')"  /></td>
                                 <td id="soilConservator" class="hover-target"><img src="assets/img/badges/guide/soil conservator.jpg" width="100%" onclick="showTable('soilConservatorTable')"   /></td>
                                 <td id="solarEnergy" class="hover-target"><img src="assets/img/badges/guide/solar energy awareness.jpg" width="100%" onclick="showTable('solarEnergyTable')"   /></td>
                                 <td id="starGazer" class="hover-target"><img src="assets/img/badges/guide/star gazer.jpg" width="100%" onclick="showTable('starGazerTable')"   /></td>
                                 <td id="swimmer" class="hover-target"><img src="assets/img/badges/guide/swimmer.jpg" width="100%" onclick="showTable('swimmerTable')"   /></td>
                                 <td id="tailor" class="hover-target"><img src="assets/img/badges/guide/tailor.jpg" width="100%" onclick="showTable('tailorTable')" /></td>
                                 <td id="thrift" class="hover-target"><img src="assets/img/badges/guide/thrift.jpg" width="100%"  onclick="showTable('thriftTable')" /></td>
                            </tr>
                            <tr>
                                <th>singer</th>
                                <th>soil conservator</th>
                                <th>solar energy awareness</th>
                                <th>star gazer</th>
                                <th>swimmer</th>
                                <th>tailor</th>
                                <th>thrift</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="toymaker" class="hover-target"><img src="assets/img/badges/guide/toy maker.jpg" width="100%"  onclick="showTable('toymakerTable')" /></td>
                                 <td id="tracker" class="hover-target"><img src="assets/img/badges/guide/tracker.jpg" width="100%"  onclick="showTable('trackerTable')"/></td>
                                 <td id="weaver" class="hover-target"><img src="assets/img/badges/guide/weaver.jpg" width="100%"  onclick="showTable('weaverTable')" /></td>
                                 <td id="worldConservation" class="hover-target"><img src="assets/img/badges/guide/world conservation.jpg" width="100%"  onclick="showTable('worldConservationTable')" /></td>
                                 <td id="worldFriendship" class="hover-target"><img src="assets/img/badges/guide/world friendship.jpg" width="100%"  onclick="showTable('worldFriendshipTable')" /></td>
                                 <td id="writer" class="hover-target"><img src="assets/img/badges/guide/writer.jpg" width="100%"  onclick="showTable('writerTable')" /></td>
                                 <td id="yoga" class="hover-target"><img src="assets/img/badges/guide/yoga.jpg" width="100%"  onclick="showTable('yogaTable')" /></td>
                            </tr>
                            <tr>
                                <th>toy maker</th>
                                <th>tracker</th>
                                <th>weaver</th>
                                <th>world conservation</th>
                                <th>world friendship</th>
                                <th>writer</th>
                                <th>yoga</th>
                            </tr>
                            <tr>
                                <td colspan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                 <td id="ambulance" class="hover-target"><img src="assets/img/badges/guide/ambulance.jpg" width="100%" onclick="showTable('ambulanceTable')"  /></td>
                                 <td id="childNurse" class="hover-target"><img src="assets/img/badges/guide/child nurse.jpg" width="100%" onclick="showTable('childNurseTable')"  /></td>
                                 <td colspan="5"></td>
                            </tr>
                            <tr>
                                <th>ambulance</th>
                                <th>child nurse</th>
                                <th colspan="5"></th>
                            </tr>
                        </table>
                         <div class="info-box" id="infoBox"></div>
                </div>
            <p>&nbsp;</p>
           
        </div>
    </section>
     <table id="aidsAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/AIDS AWARENESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>AIDS Awareness</th></tr>
        <tr><td>Involves understanding modes of HIV transmission, prevention, and the disease's natural history.</td></tr>
        <tr><td>Focuses on public awareness programs to educate about HIV, its spread, prevention methods, and dispelling myths.</td></tr>
    </table>
    
    <table id="alpanaOrRangoliTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/ALPANA OR RANGOLI.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Alpana or Rangoli</th></tr>
        <tr><td>An art form used for home decoration, crafted with powdered rice or chalk.</td></tr>
        <tr><td>Traditionally associated with special occasions and carries symbolic meanings.</td></tr>
        <tr><td>Can inspire creative applications like painting or embroidery.</td></tr>
    </table>
    
    <table id="ambulanceBadgeTable" style="display: none;">
        <tr><th>Ambulance Badge</th></tr>
        <tr><td>Represents proficiency in first aid, including managing bleeding, diagnosing and treating broken limbs, performing Heimlich’s maneuver, and mouth-to-mouth resuscitation.</td></tr>
        <tr><td>Skills also include using a stretcher, applying bandages, and safely transporting casualties.</td></tr>
    </table>
    
    <table id="cookTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/cook.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cook Requirements</th></tr>
        <tr><td>Know the necessary ingredients of a balanced diet.</td></tr>
        <tr><td>Know how to buy provisions, vegetables, etc., and draw up a priced and dietetically sound menu to include quantities required for a camp of a week’s duration for at least one patrol of 6 guides.</td></tr>
        <tr><td>Make a proper cooking place, lay and light a fire using chullah, trench, etc., and cook 5 local standard dishes, including two beverages, as prescribed by the examiner.</td></tr>
        <tr><td>Serve food in a proper manner.</td></tr>
        <tr><td>Know how to store provisions in a hygienic manner.</td></tr>
    </table>
    
    <table id="cyclistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/cyclist.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cyclist Requirements</th></tr>
        <tr><td>Must sign a certificate stating that she owns or has the use of a bicycle in good working order, which she is willing to use in case of emergency.</td></tr>
        <tr><td>Must be able to ride her bicycle satisfactorily and keep it in good running order.</td></tr>
        <tr><td>Be able to mend a puncture.</td></tr>
        <tr><td>Must be able to read a road map and repeat correctly a verbal message.</td></tr>
        <tr><td>Be able to mount and dismount on either side or ride a bicycle and lead another.</td></tr>
    </table>
    
    <table id="dairymaidTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/disaster management.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Dairymaid Requirements</th></tr>
        <tr><td>Have knowledge gained by practice of the management of at least one animal (cow, buffalo, or goat) and produce a certificate from the parents (if at home) or from the owner where she worked for at least three months.</td></tr>
        <tr><td>Demonstrate the care of dairy utensils and appliances used in the area.</td></tr>
        <tr><td>Know the milking and sterilization of milk (including pasteurization).</td></tr>
        <tr><td>Know the processing of milk, including making cheese, butter, and ghee.</td></tr>
        <tr><td>Know how to prepare lassi or chhach (buttermilk) as a cold drink.</td></tr>
    </table>
    
    <table id="disasterManagementTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/disaster management.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Disaster Management Requirements</th></tr>
        <tr><td>Know the definition of Disaster and Hazard.</td></tr>
        <tr><td>Know various types of Disaster expected in their area – Natural and Manmade.</td></tr>
        <tr><td>Know about different agencies working on Disaster Management.</td></tr>
        <tr><td>Have the basic knowledge of Civil Defence and Fire Brigade.</td></tr>
        <tr><td>Be able to explain what Disaster Preparedness is and list out different tips for Disaster Preparedness.</td></tr>
        <tr><td>Know the safety knowledge – at Home, Industry, Traffic.</td></tr>
        <tr><td>Describe accident-prone areas at roads, bathing places, places of gathering, etc., in your locality.</td></tr>
        <tr><td>Be able to establish Messenger Service, including sending messages through Fax, Telephone, Telex, SMS, Email, YouTube, Facebook, and reporting local situations in case of Disasters.</td></tr>
        <tr><td>Know the role of media in Disaster Management.</td></tr>
        <tr><td>Be able to state rehabilitative methods and find out Government Agencies and NGOs that can support.</td></tr>
    </table>

    <table id="domesticServicesTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/domestic service.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Domestic Services Requirements</th></tr>
        <tr><td>Demonstrate sweeping, dusting, scrubbing out a room properly, keeping floors and walls clean and in good condition, washing up kitchen and food utensils.</td></tr>
        <tr><td>Clean ventilators, shutters, furniture, and windows.</td></tr>
        <tr><td>Clean and polish brass, copper, silver, and aluminium pots.</td></tr>
        <tr><td>Show how to remove grease marks, tar, paint, and ink stains.</td></tr>
        <tr><td>Serve a meal according to individual custom for two persons.</td></tr>
        <tr><td>Must know how to prevent harmful insects such as mosquitoes, ants, moths, cockroaches, white ants, silverfish, and bed bugs.</td></tr>
        <tr><td>Arrange flowers.</td></tr>
        <tr><td>Know how to make out and send and receive a money order.</td></tr>
        <tr><td><b>OR</b> Know how to call up and answer a telephone correctly.</td></tr>
    </table>
    
    <table id="drugAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/drug awareness.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Drug Awareness Requirements</th></tr>
        <tr><td>Be aware of the various types of drugs, both proprietary and clandestine, that can be abused.</td></tr>
        <tr><td>Understand the terms addiction, dependence, withdrawal, and tolerance.</td></tr>
        <tr><td>Know the dangers to health of drug abuse.</td></tr>
        <tr><td>Understand how and why people get addicted to drugs.</td></tr>
        <tr><td>Plan a drug awareness programme.</td></tr>
        <tr><td>Know the different modes of help available to drug addicts.</td></tr>
    </table>
    
    <table id="ecologistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/ecologist.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Ecologist Requirements</th></tr>
        <tr><td>Know about the other agencies working for ecological balance.</td></tr>
        <tr><td>Enlist the cooperation of a specialist in the vicinity to educate people about this by way of discussions, audio-visuals, etc.</td></tr>
        <tr><td>Propagate against cutting trees.</td></tr>
        <tr><td>Organise Van Mahotsavas in monsoons.</td></tr>
        <tr><td>Educate people about pollution problems in the area.</td></tr>
        <tr><td>Work for solving any 3 of the following problems:</td></tr>
        <tr><td>Air Pollution</td></tr>
        <tr><td>Killing Animals</td></tr>
        <tr><td>Soil Erosion</td></tr>
        <tr><td>Tree Cutting</td></tr>
        <tr><td>Littering</td></tr>
        <tr><td>Wastage of Water</td></tr>
        <tr><td>Water Pollution</td></tr>
    </table>
    
    <table id="entertainerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/entertainer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Entertainer Requirements</th></tr>
        <tr><td>Must produce two items up to the standard of public entertainment, either:</td></tr>
        <tr><td>Dancing</td></tr>
        <tr><td>Singing</td></tr>
        <tr><td>Playing an instrument</td></tr>
        <tr><td>Reciting</td></tr>
        <tr><td>Mime</td></tr>
        <tr><td>Mono acting</td></tr>
        <tr><td>(Each performance should last at least two minutes).</td></tr>
        <tr><td>Must be able to entertain Guides for ten minutes with at least two of the following subjects:</td></tr>
        <tr><td>Conjuring tricks</td></tr>
        <tr><td>Playing any portable instrument</td></tr>
        <tr><td>Character sketches</td></tr>
        <tr><td>Song with chorus</td></tr>
        <tr><td>(Items in part one should not be included).</td></tr>
    </table>
    
    <table id="eventManagerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/event manager.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Event Manager Requirements</th></tr>
        <tr><td>Know about the process involved in organising an event.</td></tr>
        <tr><td>Organise at least two events within your Patrol/Unit, assist the event, and submit a report.</td></tr>
        <tr><td>Assist in your District/State level Rally for not less than two days.</td></tr>
        <tr><td>Form your own team and organise a sports/cultural event in your locality and submit a report.</td></tr>
    </table>
    
    <table id="farmerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/farmer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Farmer Requirements</th></tr>
        <tr><td>Must work on a farm for at least two months.</td></tr>
        <tr><td>Have a practical knowledge of modern farm machinery and farm implements.</td></tr>
        <tr><td>Have knowledge of improved seeds, fertilizers, manures, insecticides, sowing, and harvesting.</td></tr>
        <tr><td>Show an acquaintance with the routine seasonal work on a farm, including the care of cattle, horses, sheep, pigs, or poultry.</td></tr>
    </table>
    
    <table id="firemanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/fireman.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Fireman Requirements</th></tr>
        <tr><td>Hold the Ambulance Badge.</td></tr>
        
        <tr><td><b>Fire Prevention:</b> Have fire prevention knowledge on the following subjects:</td></tr>
        <tr><td>Airing, bedding and linen, hot ashes, boiling over of fat/oil.</td></tr>
        <tr><td>Candles, children playing with fireworks and matches, gas (various types), lamps, smoking and dropping lighted matches.</td></tr>
        <tr><td>Petrol, spirit fire, stove oil, gas, electric fires.</td></tr>
        <tr><td>Flannelette, Christmas decorations, curtain fires, costumes involving cotton, wool, and inflammable materials.</td></tr>
        <tr><td>Motor-car fires, detecting gas leaks, cleaning house with spirit, furniture polish.</td></tr>
        <tr><td>Ventilation at fires, celluloid toys and articles, iron, chimney fires, forests, and campfires.</td></tr>
    
        <tr><td><b>Fire Extinction:</b></td></tr>
        <tr><td>Calling the Fire Brigade by fire alarm, telephone, or messenger.</td></tr>
        <tr><td>What to do pending the arrival of the Fire Brigade.</td></tr>
        <tr><td>Use of buckets, different types of extinguishers.</td></tr>
        <tr><td>Use of fire hose and hydrants.</td></tr>
    
        <tr><td><b>Rescue Work:</b></td></tr>
        <tr><td>Knowledge of secondary means of escape.</td></tr>
        <tr><td>Fireman’s lift and carrying the injured.</td></tr>
        <tr><td>Improvising ropes, Chair-knot, lowering of lines.</td></tr>
        <tr><td>Jumping sheet, crawling through smoke.</td></tr>
        <tr><td>How to drag an insensible person (describe and demonstrate).</td></tr>
        <tr><td>How to use a chute escape.</td></tr>
        <tr><td>Warning inmates.</td></tr>
        <tr><td>Precautions at entertainments, theatrical performances.</td></tr>
    </table>
    <table id="floristTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/florist.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Florist Requirements</th></tr>
        <tr><td>Know the wild flowers, reeds, and grasses common in her neighborhood (or for town Guides, in a suitable area chosen by herself), the place in which they are found, and their habits.</td></tr>
        <tr><td>Have a knowledge of the different methods of seed distribution.</td></tr>
        <tr><td>Know some of the local names and have a knowledge of the use and properties of twelve flowering plants.</td></tr>
        <tr><td>Make an arrangement using flowers, ferns, leaves, etc., in the presence of an examiner.</td></tr>
        <tr><td>Know how to preserve and transport flowers.</td></tr>
    </table>
        <!-Folk Dancer Badge Table -->
    <table id="folkDancerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/folk dancer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Folk Dancer Requirements</th></tr>
        <tr><td>Must have had training in Folk dancing for at least eighteen months.</td></tr>
        <tr><td>Dance twelve folk dances efficiently recognized by a properly constituted authority or six locally recognized folk dances approved by the District Commissioner (D.C.).</td></tr>
    </table>
    
    <!-Free Being Me Badge Table -->
    <table id="freeBeingMeTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/free being me.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Free Being Me Requirements</th></tr>
        <tr><td>Understand the Free Being Me program, take the pledge, and affirm your willingness to continue the activity and discover that you are unique.</td></tr>
        <tr><td>Participate successfully in the Free Being Me (FBM) activities and earn the FBM badge of WAGGGS.</td></tr>
        <tr><td>Teach at least 50 Guides/students from your school or neighborhood about Free Being Me and report to the Guide Captain with a list and addresses of those Guides/students.</td></tr>
    </table>
    <!-Friend to Animals Badge Table -->
    <table id="friendToAnimalsTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/friend to animals.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Friend to Animals Requirements</th></tr>
        <tr><td>Have a general knowledge of the habits, food, and overall well-being of the following animals:</td></tr>
        <tr><td>Horse or donkey</td></tr>
        <tr><td>Sheep or goat</td></tr>
        <tr><td>Dog or cat</td></tr>
        <tr><td>Bull or camel</td></tr>
        <tr><td>Cow or buffalo</td></tr>
        <tr><td>Be able to recognize any form of cruelty or ill-treatment to which these animals may be subjected.</td></tr>
        <tr><td>Know the common minor ailments of at least one of the above animals and the simple remedies that can be used.</td></tr>
        <tr><td>Have kept a pet in good condition, ensuring its comfort and health.</td></tr>
        <tr><td>Have an elementary knowledge of what to do in case of accidents involving animals.</td></tr>
        <tr><td>Know the address of the nearest **S.P.C.A. (Society for the Prevention of Cruelty to Animals)** or **Blue Cross** office.</td></tr>
    </table>
    
    <!-Games Leader Badge Table -->
    <table id="gamesLeaderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/games leader.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Games Leader Requirements</th></tr>
        <tr><td>Have a knowledge of and be able to play and direct 4 games from the following categories:</td></tr>
        <tr><td>Indian outdoor games</td></tr>
        <tr><td>Tag games</td></tr>
        <tr><td>Relay races</td></tr>
        <tr><td>Sense training games</td></tr>
        <tr><td>Ball games</td></tr>
        <tr><td>Individual contests</td></tr>
        <tr><td>Understand the organization and methods of team competition.</td></tr>
        <tr><td>Know the value of discipline and sportsmanship in games.</td></tr>
    </table>
    <!-Gardener Badge Table -->
    <table id="gardenerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/gardner.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Gardener Requirements</th></tr>
        <tr><td>Dig a piece of ground not less than 12 sq. meters. Plant and grow successfully six kinds of vegetables or flowers from seeds or cuttings. (In cities where digging is not possible, wooden cases or pots may be used.)</td></tr>
        <tr><td>Know the names of twelve plants commonly found in an ordinary garden and understand what is meant by pruning, budding, grafting, and manuring.</td></tr>
        <tr><td>Demonstrate any one of the following: pruning, budding, or grafting.</td></tr>
        <tr><td>Adopt a public park or a neighbour’s courtyard and take care of the garden plants for at least 2 months.</td></tr>
        <tr><td><b>Note:</b> In cities, a rooftop garden can be an alternative.</td></tr>
    </table>
    
    <!-Good Neighbour Badge Table -->
    <table id="goodNeighbourTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/good neighbour.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Good Neighbour Requirements</th></tr>
        <tr><td>Have an elementary general knowledge of the geography and history of at least three states other than her own.</td></tr>
        <tr><td>During the past twelve months, have corresponded regularly with a guide from another state and have camped for at least three consecutive nights with Guides from other states, either in her own state or theirs.</td></tr>
        <tr><td>Have a fair knowledge of the people, language, culture, and customs of three neighbouring states and prepare a logbook to the satisfaction of the examiner.</td></tr>
    </table>
    
    <table id="gymnastTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/gymnast.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Gymnast Requirements</th></tr>
        
        <tr><td><b>Guides should not enter for this badge unless they have been taught by a trained gymnast.</b></td></tr>
    
        <tr><td><b>Under 16 Years:</b></td></tr>
        <tr><td>Have a good upright carriage and walk and run well.</td></tr>
        <tr><td>Perform to command a table of free-standing exercises.</td></tr>
        <tr><td>Be able to jump 1 meter high in good style.</td></tr>
        <tr><td>Be able to walk along the narrow side of a balancing bar, both forward and backward, with good posture.</td></tr>
        <tr><td>Do three of the following in good style:</td></tr>
        <tr><td> &nbsp;&nbsp;Climb a rope at least 4 meters.</td></tr>
        <tr><td> &nbsp;&nbsp;Somersault through and between two ropes.</td></tr>
        <tr><td> &nbsp;&nbsp;Handstand against a wall.</td></tr>
        <tr><td> &nbsp;&nbsp;Reverse hanging on wall bars or improvised apparatus.</td></tr>
        <tr><td> &nbsp;&nbsp;Sideways traveling on bar.</td></tr>
        <tr><td>Do three of the following in good style:</td></tr>
        <tr><td> &nbsp;&nbsp;Cartwheel on right and left hand.</td></tr>
        <tr><td> &nbsp;&nbsp;Through vault (i.e., squat).</td></tr>
        <tr><td> &nbsp;&nbsp;Leapfrog over high back.</td></tr>
        <tr><td> &nbsp;&nbsp;Wolf or Jack-in-the-Box.</td></tr>
        <tr><td> &nbsp;&nbsp;Bunny vault over a box or two forms.</td></tr>
    
        <tr><td><b>Over 16 Years:</b></td></tr>
        <tr><td>Have a good upright carriage and walk and run well.</td></tr>
        <tr><td>Be attending gymnastic classes at school or some other approved physical training at least once a week.</td></tr>
        <tr><td>Perform a table of free-standing exercises approved by the examiner.</td></tr>
        <tr><td>Perform a table of the following in good style on the narrow side of a balancing bar:</td></tr>
        <tr><td> &nbsp;&nbsp;Walk forward throwing and catching a ball at every step.</td></tr>
        <tr><td> &nbsp;&nbsp;Walk sideways without support.</td></tr>
        <tr><td> &nbsp;&nbsp;Stand on form, lift arms and right leg sideways, replace, step forward, and repeat, raising the other leg.</td></tr>
        <tr><td> &nbsp;&nbsp;Walk with knees fully bent and stretch every third step.</td></tr>
    </table>
    <table id="handyWomanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/handy women.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Handy Woman Requirements</th></tr>
        
        <tr><td>Work a sewing machine and understand cleaning, putting in a needle, oiling, etc.</td></tr>
        <tr><td>Replace gas or petrol mantles, electric bulbs, or clean, trim, and fill an oil lamp.</td></tr>
        <tr><td>If gas, water, or electricity is laid on in her home or school, know where and how to turn them off at the main.</td></tr>
        <tr><td>Thoroughly clean and repaint the inside of a bathtub, table, door, windows, or equivalent (two coats at least).</td></tr>
        <tr><td>Apply collator to a wall or floor.</td></tr>
        <tr><td>Repair a charpoy or replace newar on a bed.</td></tr>
    
        <tr><td><b>Repair the following:</b></td></tr>
        <tr><td>Mosquito-net.</td></tr>
        <tr><td>A bamboo chick.</td></tr>
        <tr><td>China.</td></tr>
        <tr><td>Splice a handle or pole by gluing or whipping.</td></tr>
        <tr><td>Splice a rope.</td></tr>
        <tr><td>Glue wood.</td></tr>
    
        <tr><td><b>At the examination:</b> Do up a parcel neatly and sharpen a knife on a grindstone, whetstone, or hone. Also, complete four of the following:</td></tr>
        <tr><td>Make and attach bed frames for a mosquito-net, or fix a curtain rod and hang a curtain.</td></tr>
        <tr><td>Mend a saucepan or equivalent and bring it to the examination after at least a week’s use.</td></tr>
        <tr><td>Lay linoleum or chatai that reaches the walls of a room.</td></tr>
        <tr><td>Remake a mattress or quilt.</td></tr>
        <tr><td>Prepare and replace a door stop or window stop.</td></tr>
        <tr><td>Renew a washer of a tap.</td></tr>
        <tr><td>Mount, frame, and back a picture (A ready-made frame may be used).</td></tr>
        <tr><td>Stain and polish a wooden article.</td></tr>
        <tr><td>Make a cupboard out of a packing case.</td></tr>
        <tr><td>Mend a fuse, attach a lead wire to a wall plug, and repair a severed lead wire.</td></tr>
        <tr><td>Re-cane a chair.</td></tr>
        <tr><td>Put a pane in a window.</td></tr>
        <tr><td>Re-upholster a small chair or stool.</td></tr>
        <tr><td>Renew canvas on a deck chair.</td></tr>
        <tr><td>Make a hammock, badminton net, or equivalent in netting.</td></tr>
        <tr><td>White-wash a ceiling.</td></tr>
        <tr><td>Make a useful article for the house, showing the use of screws and correct nails.</td></tr>
        <tr><td>Handle a primus stove.</td></tr>
    
        <tr><td><b>Note:</b> The examination can be spread over a period of time so that the guide completes tasks needed in the house rather than producing items just for the test.</td></tr>
    </table>
        <!-Health Badge Table -->
    <table id="healthTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/health.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Health Requirements</th></tr>
        <tr><td>Know the general rules of health with reference to eyes, ears, teeth, nose, eating, drinking, sleeping, and breathing.</td></tr>
        <tr><td>Understand the importance of keeping the lungs, skin, teeth, feet, digestive, and pelvic organs in good condition.</td></tr>
        <tr><td>Know the dangers of an unhealthy diet and the use of tobacco, alcohol, and other intoxicating drugs.</td></tr>
        <tr><td>Know the value of fresh air and how to keep rooms well ventilated.</td></tr>
    </table>
    
    <!-Herbalist Badge Table -->
    <table id="herbalistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/herbalist.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Herbalist Requirements</th></tr>
        <tr><td>Make a collection (neatly mounted in a book) of twelve medicinal herbs and twelve herbs used in cooking.</td></tr>
        <tr><td>Must know where to find them, be able to recognize them readily, and understand their exact uses.</td></tr>
        <tr><td>The collection should contain leaves, roots, and skins.</td></tr>
        <tr><td>Know the medicinal value of at least 6 herbs.</td></tr>
    </table>
    
    <!-Heritage Badge Table -->
    <table id="heritageTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/heritage.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Heritage Requirements</th></tr>
        
        <tr><td><b>Preparing a scrapbook with illustrations and information on the following:</b></td></tr>
        <tr><td>Nature, heritage, and culture: Collecting songs, poems, riddles, proverbs, and short stories about their state and its natural heritage.</td></tr>
        <tr><td>Seasons and festivals: Understanding their meaning and significance.</td></tr>
        <tr><td>Different communities and tribes in the state.</td></tr>
        <tr><td>Physical environment of their locality (famous hills, rivers, etc.).</td></tr>
        <tr><td>Common trees of their state.</td></tr>
        <tr><td>Common plants and their uses.</td></tr>
        <tr><td>Common birds.</td></tr>
        <tr><td>Flora and fauna of the region.</td></tr>
    
        <tr><td><b>Art of India and their State:</b></td></tr>
        <tr><td>Important heritage buildings and places of worship.</td></tr>
        <tr><td>Music and musical instruments.</td></tr>
        <tr><td>Dances and theatre forms.</td></tr>
        <tr><td>Puppetry, literature, and famous writers/poets of their town.</td></tr>
        <tr><td>Traditional food and costumes (then and now).</td></tr>
    
        <tr><td><b>Practical Work:</b></td></tr>
        <tr><td>Visiting monuments or museums and maintaining a record.</td></tr>
        <tr><td>Keeping an illustrated historical diary of their town or village (any 3 of the following):</td></tr>
        <tr><td> &nbsp;&nbsp;Preparing a list of museums, art galleries, and cultural centers in their district/town.</td></tr>
        <tr><td> &nbsp;&nbsp;Visiting monuments and sites, identifying problems, and suggesting preservation solutions.</td></tr>
        <tr><td> &nbsp;&nbsp;Adopting a site (monument, religious place, lake, or temple) and looking after it for one month.</td></tr>
        <tr><td> &nbsp;&nbsp;Learning to serve as a guide for local schools and community visits.</td></tr>
        <tr><td> &nbsp;&nbsp;Knowing about government and non-government agencies involved in cultural and heritage preservation.</td></tr>
    </table>
    <!-Hiker Badge Table -->
    <table id="hikerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/hiker.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Hiker Requirements</th></tr>
        <tr><td>Build and give reasons for constructing three different types of hike fires, and distinguish various kinds of woods and their relative value as firewood.</td></tr>
        <tr><td>Show proficiency in cooking in the open with and without utensils and draw two hike menus.</td></tr>
        <tr><td>Bring to the examination a pocket first aid case fitted up by herself for a hiking expedition, and explain the choice of its contents.</td></tr>
        <tr><td>Bring a log book giving a description of previous hikes, including sketch maps and notes on observations made.</td></tr>
        <tr><td>Know precautions for lighting fires in the open and the responsibilities regarding trespassing, gates, and crops.</td></tr>
        <tr><td>Be able to handle the following situations:</td></tr>
        <tr><td>Helping a stranger.</td></tr>
        <tr><td>Assisting a lost child.</td></tr>
        <tr><td>Rescuing an animal in distress or starving.</td></tr>
        <tr><td>Know what to do in the event of being:</td></tr>
        <tr><td>Left in a fog.</td></tr>
        <tr><td>Caught in a thunderstorm.</td></tr>
        <tr><td>Left near a jungle.</td></tr>
        <tr><td>Caught in a forest fire.</td></tr>
        <tr><td>Undertake a hike of 20 km on foot or 50 km on a bicycle and submit a report.</td></tr>
        <tr><td><b>Note:</b> The candidate will be judged on her method, kit arrangement, and cleanliness. The hike party should not exceed one patrol. The examiner must be a qualified person appointed by the District Commissioner.</td></tr>
    </table>
    
    <!-Home Maker Badge Table -->
    <table id="homeMakerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/home maker.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Home Maker Requirements</th></tr>
        <tr><td>Must rise early, light a fire or clean shoes (her own and someone else’s), lay breakfast, and make and air a bed satisfactorily for a week consecutively.</td></tr>
        <tr><td>Know how to clean a fireplace or properly clean a gas stove.</td></tr>
        <tr><td>Understand and have practiced cleaning cooking and household utensils, and washing up.</td></tr>
        <tr><td>Bring a sample of jam, pickles, or chutney made at home entirely by herself.</td></tr>
        <tr><td>Be able to mend household linen, clothes, and curtains.</td></tr>
        <tr><td>Be able to do shopping and errands for the household satisfactorily.</td></tr>
        <tr><td>Open a packing case, hang curtains, and arrange flowers decoratively.</td></tr>
        <tr><td>Must bring a certificate from her parents or guardian stating that she has been tidy, thorough, obedient, and helpful in the home.</td></tr>
        <tr><td>Understand the care of milk vessels.</td></tr>
    </table>
    <!-Hostess Badge Table -->
    <table id="hostessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/hostess.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Hostess Requirements</th></tr>
        <tr><td><b>Note:</b> This badge may be sewn on the Patrol flag if at least four Guides in the Patrol pass the following tests.</td></tr>
        <tr><td>Each Guide should:</td></tr>
        <tr><td>Know how to receive, introduce, and bid guests "Goodbye".</td></tr>
        <tr><td>Understand the proper etiquette for greeting and farewelling guests.</td></tr>
        <tr><td>Be able to write a letter for the following situations:</td></tr>
        <tr><td> &nbsp;&nbsp;Inviting a guest to stay.</td></tr>
        <tr><td> &nbsp;&nbsp;Inviting a guest to a meal.</td></tr>
        <tr><td> &nbsp;&nbsp;Refusing an invitation.</td></tr>
        <tr><td> &nbsp;&nbsp;Accepting an invitation.</td></tr>
        <tr><td> &nbsp;&nbsp;Thanking for a visit.</td></tr>
        <tr><td>State the key things to remember when entertaining guests.</td></tr>
        <tr><td>Know how to ensure guests feel welcomed and comfortable.</td></tr>
        <tr><td>Know how to announce guests and serve meals correctly.</td></tr>
        <tr><td>Understand the formalities involved in announcing guests and the correct way to serve meals.</td></tr>
    </table>
    
    <!-Interpreter Badge Table -->
    <table id="interpreterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/interpreter.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Interpreter Requirements</th></tr>
        <tr><td>Show knowledge of a language to act as an interpreter.</td></tr>
        <tr><td>Write a simple letter on a given subject.</td></tr>
        <tr><td>Read and translate a passage in either Esperanto or another language.</td></tr>
        <tr><td>Know about the uniform and badges of Girl Guides and Girl Scouts from at least four other nations.</td></tr>
    </table>
    
    <!-Interpreter to the Deaf Badge Table -->
    <table id="interpreterDeafTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/interpreter to the deaf.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Interpreter to the Deaf Requirements</th></tr>
        <tr><td>Be able to read finger spelling at 20 letters per minute.</td></tr>
        <tr><td>Be able to send finger spelling at 30 letters per minute.</td></tr>
    </table>
    
    <!-Journalist Badge Table -->
    <table id="journalistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/journalist.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Journalist Requirements</th></tr>
        <tr><td>Produce a report of company/group activities.</td></tr>
        <tr><td>Prepare a report of a lecture, debate, party, or rally.</td></tr>
        <tr><td>Serve as a scribe on at least six occasions.</td></tr>
        <tr><td>Edit and submit any speech or report to the examiner’s satisfaction.</td></tr>
        <tr><td>Serve on the editorial staff of a paper or magazine for at least six months.</td></tr>
        <tr><td>Understand printer's correction signs.</td></tr>
        <tr><td>Prepare a press release on an important event.</td></tr>
    </table>
    <!-Knitter Badge Table -->
    <table id="knitterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/knitter.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Knitter Requirements</th></tr>
        <tr><td>Bring one pair of socks or stockings knitted entirely by herself.</td></tr>
        <tr><td>Bring one other useful garment knitted by herself.</td></tr>
        <tr><td>Show ability to follow printed knitting directions or copy patterns.</td></tr>
    </table>
    
    <!-Lace Maker Badge Table -->
    <table id="laceMakerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/lace maker.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Lace Maker Requirements</th></tr>
        <tr><td>Know names and describe four kinds of lace.</td></tr>
        <tr><td>Mend a piece of lace neatly.</td></tr>
        <tr><td>Make lace according to specified techniques and demonstrate proficiency in various lace-making methods.</td></tr>
    </table>
    
    <!-Laundress Badge Table -->
    <table id="laundressTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/laundress.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Laundress Requirements</th></tr>
        <tr><td>Wash and finish garments including white cotton, colored cotton, woolen garments, and silk.</td></tr>
        <tr><td>Remove stains and make boiling water starch.</td></tr>
    </table>
    
    <!-Leather Worker Badge Table -->
    <table id="leatherWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/leather worker.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Leather Worker Requirements</th></tr>
        <tr><td>Repair shoes, chappals, sandals, or leather articles.</td></tr>
        <tr><td>Know different kinds of leather and tools required.</td></tr>
        <tr><td>Produce an article like a handbag or wallet with a designed and stained pattern.</td></tr>
    </table>
    
    <!-Leprosy Control Badge Table -->
    <table id="leprosyControlTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/leprosy control.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Leprosy Control Requirements</th></tr>
        <tr><td>Spread awareness that ‘Leprosy is curable’.</td></tr>
        <tr><td>Recognize sources of help like skin specialists and NLEP workers.</td></tr>
        <tr><td>Conduct checking programs in educational institutions.</td></tr>
        <tr><td>Educate the community to change attitudes towards leprosy.</td></tr>
    </table>
    
    <!-Literacy Badge Table -->
    <table id="literacyTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/literacy.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Literacy Requirements</th></tr>
        <tr><td>Organize a literacy drive for adults.</td></tr>
        <tr><td>Help start a night school for adults or dropouts.</td></tr>
        <tr><td>Teach Reading, Writing, and Arithmetic to at least ten illiterate people or help ten children in their studies.</td></tr>
        <tr><td>Prepare at least three posters to motivate Adult Literacy campaigns.</td></tr>
    </table>
    
    <!-Meteorologist Badge Table -->
    <table id="meteorologistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/meterologist.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Meteorologist Requirements</th></tr>
        <tr><td>Make simple weather instruments like a rain gauge, wind vane, and thermometer shelter.</td></tr>
        <tr><td>Keep a weather log for one month.</td></tr>
        <tr><td>Demonstrate ability in weather forecasting using various methods.</td></tr>
    </table>
    
    <!-Musician Badge Table -->
    <table id="musicianTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/musician.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Musician Requirements</th></tr>
        <tr><td>Play the National Anthem.</td></tr>
        <tr><td>Play notes of specific ragas or scales.</td></tr>
        <tr><td>Pass sight reading tests.</td></tr>
        <tr><td>Play two contrasted pieces by classical and modern composers.</td></tr>
    </table>
    <!-Naturalist Badge Table -->
    <table id="naturalistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/naturalist.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Naturalist Requirements</th></tr>
        <tr><td>Keep a nature diary with at least 60 entries over three months.</td></tr>
        <tr><td>Watch a given area for three months and document flora and fauna.</td></tr>
        <tr><td>Complete two tasks from the following:</td></tr>
        <tr><td>&nbsp;&nbsp;Photographing wildlife.</td></tr>
        <tr><td>&nbsp;&nbsp;Naming and identifying animals.</td></tr>
        <tr><td>&nbsp;&nbsp;Drawing flowers or plants.</td></tr>
    </table>
    
    <!-Nutrition Educator Badge Table -->
    <table id="nutritionEducatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/nutrition educator.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Nutrition Educator Requirements</th></tr>
        <tr><td>Know symptoms and effects of malnutrition.</td></tr>
        <tr><td>Educate people on disadvantages of bottle feeding and promote breastfeeding.</td></tr>
        <tr><td>Know the constituents of a balanced meal.</td></tr>
        <tr><td>Discourage use of non-foods like tea and coffee.</td></tr>
        <tr><td>Conduct a nutrition survey and prepare educational posters.</td></tr>
    </table>

    <!-Path Finder Badge Table -->
    <table id="pathFinderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/path finder.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Path Finder Requirements</th></tr>
        <tr><td>Have intimate knowledge of the locality around headquarters.</td></tr>
        <tr><td>Direct strangers to principal places within a 40 km radius.</td></tr>
        <tr><td>Know the history and notable buildings or places of historical interest.</td></tr>
    </table>
    
    <!-Photographer Badge Table -->
    <table id="photographerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/photographer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Photographer Requirements</th></tr>
        <tr><td>Bring photographs taken, developed, and printed by herself on various subjects.</td></tr>
        <tr><td>Answer questions about camera functions.</td></tr>
        <tr><td>Explain the production of negatives and positives.</td></tr>
    </table>
    <!-Pioneer Badge Table -->
    <table id="pioneerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/pioneer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Pioneer Requirements</th></tr>
        <tr><td>Construct campfires and collect firewood.</td></tr>
        <tr><td>Hold Cook’s badge and cook a two-course meal on a campfire.</td></tr>
        <tr><td>Tie specified knots and understand their uses.</td></tr>
        <tr><td>Build models of bridges, camp ladders, flagstaffs, etc.</td></tr>
    </table>
    
    <!-Population Education Badge Table -->
    <table id="populationEducationTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/population education.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Population Education Requirements</th></tr>
        <tr><td>Educate people on child rights, adverse effects of having more children, and national problems due to population explosion.</td></tr>
        <tr><td>Motivate four persons to accept family welfare programs.</td></tr>
        <tr><td>Arrange an exhibition with UNO posters.</td></tr>
    </table>
    
    <!-Poultry Farmer Badge Table -->
    <table id="poultryFarmerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/poultry farmer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Poultry Farmer Requirements</th></tr>
        <tr><td>Have charge of hens for at least one year.</td></tr>
        <tr><td>Know dimensions and draw plans for poultry houses.</td></tr>
        <tr><td>Understand rearing of chickens and ducklings.</td></tr>
        <tr><td>Provide details of feeding and show yearly accounts.</td></tr>
    </table>
    <!-Public Health Badge Table -->
    <table id="publicHealthTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/public health.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Public Health Requirements</th></tr>
        <tr><td>Know the modes of transmission and measures to prevent diseases.</td></tr>
        <tr><td>Describe methods of disinfecting houses and eradicating pests.</td></tr>
        <tr><td>Know local methods of collecting and disposing of refuse.</td></tr>
    </table>
    
    <!-Reader Badge Table -->
    <table id="readerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/reader.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Reader Requirements</th></tr>
        <tr><td>Must have read books on the following topics:</td></tr>
        <tr><td>&nbsp;&nbsp;Biographies</td></tr>
        <tr><td>&nbsp;&nbsp;Adventures</td></tr>
        <tr><td>&nbsp;&nbsp;Conservation</td></tr>
        <tr><td>&nbsp;&nbsp;Religions</td></tr>
        <tr><td>&nbsp;&nbsp;Indian culture</td></tr>
        <tr><td>&nbsp;&nbsp;History</td></tr>
        <tr><td>&nbsp;&nbsp;Personal interests</td></tr>
        <tr><td>Know how to protect books from damage.</td></tr>
        <tr><td>Help in a library by arranging books or rewriting catalogues.</td></tr>
    </table>
    
    <!-Rescuer Badge Table -->
    <table id="rescuerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/rescuer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rescuer Requirements</th></tr>
        <tr><td>Pass or have passed the Swimmer Badge.</td></tr>
        <tr><td>Swim 45-75 meters in clothes.</td></tr>
        <tr><td>Perform life-saving releases and float motionlessly.</td></tr>
        <tr><td>Pick up a brick from the bottom of a bath.</td></tr>
        <tr><td>Know resuscitation methods and how to throw a lifeline.</td></tr>
    </table>
    <!-Rural Worker Badge Table -->
    <table id="ruralWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/rural worker.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Rural Worker Requirements</th></tr>
        <tr><td>Have detailed information about the village.</td></tr>
        <tr><td>Know village sanitation and administration.</td></tr>
        <tr><td>Provide continuous service to the village for at least six months.</td></tr>
        <tr><td>Help get people checked for leprosy and immunized.</td></tr>
        <tr><td>Teach Oral Rehydration Therapy and organize health campaigns.</td></tr>
    </table>
    
    <!-Safety Knowledge Badge Table -->
    <table id="safetyKnowledgeTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/safety knowledge.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Safety Knowledge Requirements</th></tr>
        <tr><td>Know the origin and meaning of safety.</td></tr>
        <tr><td>Follow road rules and safe practices in public service vehicles.</td></tr>
        <tr><td>Understand the functions of School Safety Patrols and Traffic Games.</td></tr>
        <tr><td>Know home and industrial safety precautions.</td></tr>
    </table>
    
    <!-Sales Women Badge Table -->
    <table id="salesWomenTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/sales women.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sales Women Requirements</th></tr>
        <tr><td>Analyze merchandise from retail stores and report findings.</td></tr>
        <tr><td>Explain the value of a saleswoman between manufacturers, jobbers, and retailers.</td></tr>
        <tr><td>Sell merchandise worth at least Rs. 150 and describe selling experiences.</td></tr>
        <tr><td>Obtain and hold a saleswoman’s job for three months.</td></tr>
    </table>
    <!-Sanitation Promoter Badge Table -->
    <table id="sanitationPromoterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/sanitation promotor.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sanitation Promoter Requirements</th></tr>
        <tr><td>Make a survey and help people use clean water, protect grains and food, dispose of waste properly, and erect latrines.</td></tr>
        <tr><td>Convince women to use smokeless chulhas.</td></tr>
        <tr><td>Enthuse people to use health salts.</td></tr>
    </table>
    
    <!-Scholar Badge Table -->
    <table id="scholarTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/scholor.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Scholar Requirements</th></tr>
        <tr><td>Present evidence of regular attendance, good behavior, and helpfulness in school.</td></tr>
        <tr><td>Maintain high academic standards to retain the badge.</td></tr>
    </table>
    
    <!-Sea Fisherman Badge Table -->
    <table id="seaFishermanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/sea fisherman.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sea Fisherman Requirements</th></tr>
        <tr><td>Know methods of catching sea fish and shellfish.</td></tr>
        <tr><td>Describe and repair nets.</td></tr>
        <tr><td>Know storm and distress signals and names of local fish.</td></tr>
    </table>
    
    <!-Secretary Badge Table -->
    <table id="secretaryTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/secretary.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Secretary Requirements</th></tr>
        <tr><td>Show knowledge of Bharat Scouts and Guides administration.</td></tr>
        <tr><td>Write or type proficiently and clean a typewriter.</td></tr>
        <tr><td>Understand committee procedures and financial structures.</td></tr>
        <tr><td>Carry out Secretary duties for three months.</td></tr>
    </table>
    
    <!-Self Defence Badge Table -->
    <table id="selfDefenceTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/self defence.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Self Defence Requirements</th></tr>
        <tr><td>Attend training in Karate or Judo.</td></tr>
        <tr><td>Demonstrate techniques and explain concepts.</td></tr>
        <tr><td>Know basic self-defense points and releases.</td></tr>
    </table>
        <!-Sick Nurse Badge Table -->
    <table id="sickNurseTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/sick nurse.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Sick Nurse Requirements</th></tr>
        <tr><td>Answer questions on preparing sick rooms and patient care.</td></tr>
        <tr><td>Know symptoms and treatments of common diseases.</td></tr>
        <tr><td>Demonstrate proficiency in roller bandaging.</td></tr>
    </table>
    
    <!-Signaller Badge Table -->
    <table id="signallerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/signaller.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Signaller Requirements</th></tr>
        <tr><td>Send and receive messages in Semaphore and Morse code.</td></tr>
        <tr><td>Demonstrate recognized procedures for message handling.</td></tr>
        <tr><td>Improve methods of sending messages over distance.</td></tr>
    </table>
    
    <!-Singer Badge Table -->
    <table id="singerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/singer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Singer Requirements</th></tr>
        <tr><td>Sing songs from memory, including:</td></tr>
        <tr><td>&nbsp;&nbsp;Folk songs</td></tr>
        <tr><td>&nbsp;&nbsp;Marching songs</td></tr>
        <tr><td>&nbsp;&nbsp;Action songs</td></tr>
        <tr><td>&nbsp;&nbsp;Prayer songs</td></tr>
        <tr><td>&nbsp;&nbsp;Light classical songs</td></tr>
        <tr><td>&nbsp;&nbsp;A song of personal choice</td></tr>
    </table>
    
    <!-Soil Conservator Badge Table -->
    <table id="soilConservatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/soil conservator.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Soil Conservator Requirements</th></tr>
        <tr><td>Understand earth surface changes and soil erosion problems.</td></tr>
        <tr><td>Study soil erosion and prepare logs on conservation programs.</td></tr>
        <tr><td>Participate in soil conservation projects and plant saplings.</td></tr>
    </table>
    
    <!-Solar Energy Awareness Badge Table -->
    <table id="solarEnergyTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/solar energy awareness.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Solar Energy Awareness Requirements</th></tr>
        <tr><td>Understand solar energy reaching Earth and its usage.</td></tr>
        <tr><td>Know ways of collecting and using solar energy.</td></tr>
        <tr><td>Make working models of solar devices and explain installations.</td></tr>
        <tr><td>Know advantages and organizations assisting in solar energy.</td></tr>
    </table>
    <!-Star Gazer Badge Table -->
    <table id="starGazerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/star gazer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Star Gazer Requirements</th></tr>
        <tr><td>Keep a log of celestial observations over three months.</td></tr>
        <tr><td>Demonstrate relative positions and movements of celestial bodies.</td></tr>
        <tr><td>Identify constellations and stars visible at different times of the year.</td></tr>
        <tr><td>Obtain compass directions from stars.</td></tr>
    </table>
    
    <!-Swimmer Badge Table -->
    <table id="swimmerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/swimmer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Swimmer Requirements</th></tr>
        <tr><td>Swim specified distances using various strokes.</td></tr>
        <tr><td>Dive and pick up objects from the bottom.</td></tr>
        <tr><td>Float motionlessly and explain safety precautions.</td></tr>
        <tr><td>Instruct non-swimmers in basic swimming principles.</td></tr>
    </table>
    
    <!-Tailor Badge Table -->
    <table id="tailorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/tailor.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Tailor Requirements</th></tr>
        <tr><td>Show knowledge of cutting out garments from patterns.</td></tr>
        <tr><td>Make a blouse or baby’s frock and a pair of knickers or a petticoat.</td></tr>
        <tr><td>Demonstrate buttonholes, gathers, patches, and darning.</td></tr>
    </table>
    
    <!-Tracker Badge Table -->
    <table id="trackerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/tracker.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Tracker Requirements</th></tr>
        <tr><td>Recognize characteristics in footprints and tracks.</td></tr>
        <tr><td>Solve tracking stories and make plaster casts of tracks.</td></tr>
        <tr><td>Lay a trail with natural materials and signs.</td></tr>
    </table>
    <!-Thrift Badge Table -->
    <table id="thriftTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/thrift.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Thrift Requirements</th></tr>
        <tr><td>Make regular savings payments into a bank account.</td></tr>
        <tr><td>Take care of clothing and footwear, mend them, and respect property.</td></tr>
    </table>
    
    <!-Toymaker Badge Table -->
    <table id="toymakerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/toy maker.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Toymaker Requirements</th></tr>
        <tr><td>Make toys including:</td></tr>
        <tr><td>&nbsp;&nbsp;Stuffed animals</td></tr>
        <tr><td>&nbsp;&nbsp;Pull-along vehicles</td></tr>
        <tr><td>&nbsp;&nbsp;Wool balls</td></tr>
        <tr><td>&nbsp;&nbsp;Dressed dolls</td></tr>
        <tr><td>&nbsp;&nbsp;Dollhouse rooms</td></tr>
        <tr><td>&nbsp;&nbsp;Scrapbooks</td></tr>
        <tr><td>&nbsp;&nbsp;Working models</td></tr>
    </table>
    
    <!-Weaver Badge Table -->
    <table id="weaverTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/weaver.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Weaver Requirements</th></tr>
        <tr><td>Weave 4.5 meters of cloth from specified thread.</td></tr>
    </table>
    
    <!-World Conservation Badge Table -->
    <table id="worldConservationTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/world conservation.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Conservation Requirements</th></tr>
        <tr><td>Illustrate the water cycle and understand pollution causes and controls.</td></tr>
        <tr><td>Make lists of dos and don’ts for nature hikes and identify endangered species.</td></tr>
        <tr><td>Conduct experiments and participate in conservation projects.</td></tr>
    </table>
    <!-World Friendship Badge Table -->
    <table id="worldFriendshipTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/world friendship.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>World Friendship Requirements</th></tr>
        <tr><td>Have knowledge of geography, history, and people of at least two countries.</td></tr>
        <tr><td>Correspond regularly with a Guide from another country.</td></tr>
        <tr><td>Know about the World Association of Girl Guides and Girl Scouts.</td></tr>
        <tr><td>Participate in international activities and events.</td></tr>
    </table>
    
    <!-Writer Badge Table -->
    <table id="writerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/writer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Writer Requirements</th></tr>
        <tr><td>Write one of the following:</td></tr>
        <tr><td>&nbsp;&nbsp;A short story</td></tr>
        <tr><td>&nbsp;&nbsp;A verse</td></tr>
        <tr><td>&nbsp;&nbsp;A dramatic sketch</td></tr>
        <tr><td>&nbsp;&nbsp;An essay</td></tr>
        <tr><td>&nbsp;&nbsp;A letter expressing personal thoughts or experiences</td></tr>
    </table>
    
    <!-Yoga Badge Table -->
    <table id="yogaTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/yoga.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Yoga Requirements</th></tr>
        <tr><td>Know definitions and types of yoga.</td></tr>
        <tr><td>Practice Surya Namaskara and specified asanas for a month.</td></tr>
        <tr><td>Practice Pranayama techniques and Tratak for one minute.</td></tr>
    </table>
    
    <table id="electronicsTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/electronics.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Electronics Requirements</th></tr>
        <tr><td>Have an elementary knowledge of how a thermionic valve works as:</td></tr>
        <tr><td>H.P. Amplifier</td></tr>
        <tr><td>Detector</td></tr>
        <tr><td>L.F. Amplifier in a wireless set, and also how a “Westector” works.</td></tr>
        <tr><td>Know the functions of condenser, resistance, inductance, reaction, and mains rectifier, transformer.</td></tr>
        <tr><td>Know how to build a cheap mains eliminator.</td></tr>
        <tr><td>Know how to locate and cure a simple fault in a wireless set.</td></tr>
        <tr><td>Show a working knowledge of moving coil loudspeakers, both permanent magnet and mains-energized types.</td></tr>
        <tr><td>Draw a simple diagram showing the way to connect PA stage of “resistance coupled” L.F. amplification and another to illustrate the connections of an “L.F. Transformer” and show knowledge of the principles involved.</td></tr>
        <tr><td>Read a technical diagram and interpret all symbols ordinarily employed.</td></tr>
        <tr><td>Have assembled a simple wireless receiver that works satisfactorily and know all the distress signals.</td></tr>
        <tr><td>Know the methods of charging and looking after accumulators.</td></tr>
    </table>


    <table id="debatorTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/debator.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Debator Requirements</th></tr>
        <tr><td>Propose at least two motions and oppose at least two others in properly conducted debates.</td></tr>
        <tr><td>Speak in the course of debate in the presence of the Examiner for at least five minutes on the subject under discussion; have prepared the subject thoroughly and have submitted concise and orderly notes for her speech.</td></tr>
        <tr><td>Know the ordinary rules of debate and the duties and powers of the chairman.</td></tr>
    </table>

    <table id="dancerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/dancer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Dancer Requirements</th></tr>
        <tr><td>Demonstrate two characteristic national dances.</td></tr>
        <tr><td>Improvise at the test skipping or dancing steps to music chosen by the examiner.</td></tr>
        <tr><td>Express in movement three emotions such as joy, sorrow, fear, or anger.</td></tr>
        <tr><td>A sense of rhythm, grace of movement, and vividness of expression will be specially taken into account.</td></tr>
    </table>

    
    <table id="archeryTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/ARCHER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Archery</th></tr>
        <tr><td>Involves crafting a bow and arrow and hitting targets.</td></tr>
        <tr><td>Learn the history of archery and share knowledge by teaching others, preserving and promoting this skill.</td></tr>
    </table>
    
    <table id="artistTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/ARTIST.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Artist</th></tr>
        <tr><td>A creative individual skilled in drawing and design.</td></tr>
        <tr><td>Tasks include creating art from memory, drawing visible objects, designing practical items, and expressing imagination through painting and modeling.</td></tr>
    </table>
    
    <table id="athleteTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/ATHLETE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Athlete</th></tr>
        <tr><td>Demonstrates physical prowess in games and activities like tennis, cricket, swimming, and running.</td></tr>
        <tr><td>Engages in endurance activities like stalking games and long walks, with heightened standards for older participants.</td></tr>
    </table>
    
    <table id="basketWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/BASKET WORKER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Basket Worker</th></tr>
        <tr><td>Skilled in crafting practical and decorative items like baskets and mats.</td></tr>
        <tr><td>The craft requires knowledge of raw materials and combining traditional methods with personal creativity.</td></tr>
        <tr><td>Produces functional and aesthetic works.</td></tr>
    </table>
    
    <table id="beeMasterTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/BEE MASTER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Bee Master</th></tr>
        <tr><td>Requires knowledge of hive management, including swarming, dividing, and artificial feeding.</td></tr>
        <tr><td>One must own and maintain a hive for at least six months, produce honey, and engage others in beekeeping.</td></tr>
        <tr><td>Collaborating with agricultural departments is encouraged.</td></tr>
    </table>
    
    <table id="beauticianTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/BEAUTICIAN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Beautician</th></tr>
        <tr><td>A beautician must understand spa treatments, skin and hair care products, and cultural event dressing.</td></tr>
        <tr><td>Knowledge of facial and hair treatments, moisturizers, shampoos, and other products is essential.</td></tr>
    </table>
    
    <table id="birdWardenTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/BIRD WARDEN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Bird Warden</th></tr>
        <tr><td>A bird warden protects bird life and takes steps to safeguard birds.</td></tr>
        <tr><td>Responsibilities include constructing nest boxes, feeding birds, observing local bird species, and documenting nesting behaviors.</td></tr>
    </table>
    
    <table id="boatmanTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/BOATMAN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Boatman</th></tr>
        <tr><td>A boatman must know how to row a boat, tie knots, manage a canoe, and steer a boat under oars.</td></tr>
        <tr><td>Skills include swimming, understanding directions by sun and stars, and knowing nautical terms and flags.</td></tr>
    </table>
    <table id="bookBinderTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/BOOK BINDER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Book Binder</th></tr>
        <tr><td>Performs tasks such as preparing sections for sewing, gluing and lining with mull, cutting boards, and covering them with cloth or paper.</td></tr>
        <tr><td>The process involves assembling and casing the book with precision.</td></tr>
    </table>
    
    <table id="brailleProficiencyTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/BRAILLE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Braille Proficiency</th></tr>
        <tr><td>Involves transcribing printed text with minimal errors across three large sheets.</td></tr>
        <tr><td>The work must be legible by sight or touch and include both interlined and double-sided Grade I writing.</td></tr>
    </table>
    
    <table id="camperTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/CAMPER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Camper</th></tr>
        <tr><td>Must have spent three nights under canvas across different occasions.</td></tr>
        <tr><td>Needs to understand personal and patrol kit requirements for camps or hikes, demonstrate tent pitching and packing, and plan a campsite layout.</td></tr>
        <tr><td>Essential knowledge includes using and caring for an axe, storing food, disposing of waste, camp cookery, and water purification.</td></tr>
    </table>
    
    <table id="campWardenTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/CAMP WARDEN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Camp Warden</th></tr>
        <tr><td>An experienced camper, having camped for at least 10 nights on four occasions.</td></tr>
        <tr><td>Must assist as a Quartermaster or permanent Camp Warden, manage camping materials, maintain a camp library, and oversee camp sanitation.</td></tr>
        <tr><td>First aid knowledge, emergency preparedness, and the ability to supervise cooking and food distribution are critical.</td></tr>
    </table>
    
    <table id="cancerAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/CANCER AWARENESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Cancer Awareness</th></tr>
        <tr><td>Focuses on recognizing daily carcinogens and understanding cancer treatments and palliative care.</td></tr>
        <tr><td>Public awareness programs should emphasize the seven signs of cancer, the benefits of early detection, avoidance of harmful habits, and dispelling myths about cancer.</td></tr>
    </table>
    
    <table id="childNurseTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/child nurse.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Child Nurse</th></tr>
        <tr><td>Ensures children are well-fed, clean, and kept in healthy surroundings.</td></tr>
        <tr><td>Promotes rest, exercise, self-control, and productive occupation. Basic sewing skills are also necessary.</td></tr>
    </table>
    
    <table id="choristerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/CHORISTER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Chorister</th></tr>
        <tr><td>Must sing a folk song and a unison song of their choice, as well as a descant or round.</td></tr>
        <tr><td>A list of songs learned in the past six months should be presented, with all songs sung from memory.</td></tr>
        <tr><td>Marks are awarded for the variety and quality of songs. A patrol flag can display the badge if two-thirds of the patrol pass the test.</td></tr>
    </table>
    
    <table id="citizenTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/CITIZEN.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Citizen</th></tr>
        <tr><td>Involves understanding the qualifications of voters, voting procedures, and the roles and powers of key political offices, such as the President, Vice-President, Governors, and legislative bodies (Lok Sabha, Rajya Sabha, Vidhan Sabhas, and Vidhan Parishads).</td></tr>
        <tr><td>A citizen should also grasp local administration functions, including those of municipalities, Zilla Parishads, and panchayats, alongside a basic understanding of the judicial system.</td></tr>
    </table>
    
    <table id="civilDefenceTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/CIVIL DEFENCE.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Civil Defence</th></tr>
        <tr><td>Candidates must be familiar with the Civil Defence Organization in their area, including the names and locations of key personnel and services.</td></tr>
        <tr><td>Knowledge of emergency reporting, first aid for air raid casualties, fire-fighting techniques, and registration with Civil Defence services is required.</td></tr>
        <tr><td>Training in fire-fighting, first aid, rescue, messaging, or telecommunication is essential.</td></tr>
    </table>
    
    <table id="climberTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/CLIMBER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Climber</th></tr>
        <tr><td>Must be at least 14 years old and knowledgeable about a 2-km radius mountainous area, including routes and emergency contacts.</td></tr>
        <tr><td>Skills include navigation using a compass and maps, climbing ability, first aid for mountain-related injuries, and hiking in areas of at least 1,200 meters over five days.</td></tr>
        <tr><td>A recognized rock-climbing certificate is mandatory.</td></tr>
    </table>
    
    <table id="communitySingingTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/COMMUNITY singing.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Community Singing</th></tr>
        <tr><td>Singing two songs in a regional or mother tongue and explaining their meaning are prerequisites.</td></tr>
        <tr><td>Correct pronunciation and tune are emphasized when singing songs in other languages.</td></tr>
        <tr><td>Teaching a song to a group and presenting it during an event such as a campfire or rally is part of the requirement.</td></tr>
    </table>
    
    <table id="communityWorkerTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/COMMUNITY WORKER.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Community Worker</th></tr>
        <tr><td>Involves understanding community development and motivating at least 12 young women to join the movement.</td></tr>
        <tr><td>Acts as a liaison between the community and development resources, solving basic needs (e.g., clean water, school infrastructure), and assisting in immunization camps.</td></tr>
    </table>
    
    <table id="computerAwarenessTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/COMPUTER AWARENESS.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Computer Awareness</th></tr>
        <tr><td>Involves knowledge of the history and evolution of computers, familiarization with components and peripherals, and understanding the utility of computers in guiding activities.</td></tr>
        <tr><td>Practical skills include using storage devices, booting, and shutting down a computer.</td></tr>
    </table>
    
    <table id="computerSkillTable" style="display: none;">
        <tr><th><img src="assets/img/badges/guide/computer skill.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Computer Skill</th></tr>
        <tr><td>Involves understanding the history of computers, proficiency in MS Office applications (Word, Excel, PowerPoint), and creating a presentation about their Patrol, Unit, or District.</td></tr>
        <tr><td>A detailed understanding of the internet and reporting on 10 useful websites is required.</td></tr>
    </table>
    
<!-Popup Container -->
<div id="popupContainer" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:white; border:1px solid #ccc; padding:20px; z-index:999; border-radius:10px;">
    <span style="cursor:pointer; float:right; font-size:20px;" onclick="closePopup()">&#10006;</span>
    <div id="popupContent"></div>
</div>

<div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:transparent; z-index:999;" onclick="closePopup()"></div>

 
    <!-Footer  -->
    <?php include_once "includes/footer.php"; ?>
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <!-Bootstrap js -->
    <script src="assets/js/bootstrap.bundle.js"></script>
    <!-Meanu js -->
    <script src="assets/js/jquery.meanmenu.js"></script>
    <!-Range js -->
    <script src="assets/js/nouislider.min.js"></script>
    <script src="assets/js/wNumb.js"></script>
    <!-owl carousel js -->
    <script src="assets/js/owl.carousel.min.js"></script>
    <!-wow.js -->
    <script src="assets/js/wow.min.js"></script>
    <!-Custom js -->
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