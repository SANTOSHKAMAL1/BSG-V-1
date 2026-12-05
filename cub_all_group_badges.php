<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
?>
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
<head>
    <?php include_once "includes/head.php"; ?>
</head>

<body>
    
    <?php include_once "includes/header.php"; ?>
    
    <!-- Common Banner Area -->
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
   <section id="about_us_top" class="section_padding" style="padding-top:0px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                    <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Cub Proficiency Badges</h2>
                    <p style="font-weight:bold;text-align:center;">Holder of a Proficiency Badge should always keep his knowledge up-to-date. If not found so by an appropriate authority the badge can be withdrawn.</p>
                </div>
                <br />
                <div class="table-container" style="padding:10px; border:1px solid #eee; border-radius:10px;">
                    <table class="table table-bordered">
                        <tbody>
                           <tr>
                                    <td id="collector" class="hover-target" style="width:14.14%;">
                                       <img src="assets/img/cub_collector.jpg" width="100%" onclick="showTable('collectorTable')">
                                    </td>
                                    <td id="gardener" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_gardener.jpg" width="100%" onclick="showTable('gardenerTable')">
                                    </td>
                                    <td id="observer" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_observer.jpg" width="100%" onclick="showTable('observerTable')">
                                    </td>
                                    <td id="entertainer" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_entertainer.jpg" width="100%" onclick="showTable('entertainerTable')">
                                    </td>
                                    <td id="storyTeller" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_storyteller.jpg" width="100%" onclick="showTable('storyTellerTable')">
                                    </td>
                                    <td id="fbm" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_free_being_me.jpg" width="100%" onclick="showTable('fbmTable')">
                                    </td>
                                    <td id="athlete" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_athlete_badge.jpg" width="100%" onclick="showTable('athleteTable')">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Collector</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Gardener</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Observer</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Entertainer</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Story Teller</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Free being me</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Athlete</td>
                                </tr>
                                <tr>
                                    <td colpsan="7">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td id="cyclist" class="hover-target"  style="width:14.14%;">
                                        <img src="assets/img/cub_cyclist_badge.jpg" width="100%" onclick="showTable('cyclistTable')">
                                    </td>
                                    <td id="swimmer" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_swimmer_badge.jpg" width="100%" onclick="showTable('swimmerTable')">
                                    </td>
                                    <td id="teamPlayer" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_team_player_badge.jpg" width="100%" onclick="showTable('teamPlayerTable')">
                                    </td>
                                    <td id="artist" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_artist_badge.jpg" width="100%" onclick="showTable('artistTable')">
                                    </td>
                                    <td id="homecraft" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_homecraft_badge.jpg" width="100%" onclick="showTable('homecraftTable')">
                                    </td>
                                    <td id="toyMaker" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_toy_maker_badge.jpg" width="100%" onclick="showTable('toyMakerTable')">
                                    </td>
                                    <td id="bookBinder" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_book_binder_badge.jpg" width="100%" onclick="showTable('bookBinderTable')">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Cyclist</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Swimmer</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Team player</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Artist</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Homecraft</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Toy Maker</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Book Binder</td>
                                </tr>
                                <tr>
                                    <td colspan="7">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td id="cook" class="hover-target" cook style="width:14.14%;">
                                        <img src="assets/img/cub_cook_badge.jpg" width="100%" onclick="showTable('cookTable')">
                                    </td>
                                    <td id="firstAider" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_first_aider_badge.jpg" width="100%" onclick="showTable('firstAiderTable')">
                                    </td>
                                    <td id="guide" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_guide_badge.jpg" width="100%" onclick="showTable('guideTable')">
                                    </td>
                                    <td id="houseOrderly" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_house_orderly.jpg" width="100%" onclick="showTable('houseOrderlyTable')">
                                    </td>
                                    <td id="worldConservation" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_world_conservation_badge.jpg" width="100%" onclick="showTable('worldConservationTable')">
                                    </td>
                                    <td id="heritage" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_heritage_badge.jpg" width="100%" onclick="showTable('heritageTable')">
                                    </td>
                                    <td id="computerAwareness" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/cub_computer_awareness_badge.jpg" width="100%" onclick="showTable('computerAwarenessTable')">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Cook</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">First Aider</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Guide</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">House Orderly</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">World Conservation</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Heritage</td>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Computer Awareness</td>
                                </tr>
                                <tr>
                                    <td id="needleWorker" class="hover-target" style="width:14.14%;">
                                        <img src="assets/img/Needle Worker.jpg" width="100%" onclick="showTable('needleWorkerTable')">
                                    </td>
                                    <td colspan="6">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Needle Worker</td>
                                    <td colspan="6">&nbsp;</td>
                                </tr>
                            </tbody>
                    </table>
                    <div class="info-box" id="infoBox"></div>
                </div>
            </div>
        <p>&nbsp;</p>
    </div>
</section>

<!-- Hidden Tables -->

    <table id="collectorTable" style="display: none;">
        <tr><th><img src="assets/img/cub_collector.jpg" style="height:100px;width:100px;"></th></tr>
        <tr><th>Collector</th></tr>
        <tr><td>Make a collection of one group of objects neatly arranged for at least 3 months (e.g., stamps, postcards, matchbox tops, coins, feathers, leaves, etc.).</td></tr>
        <tr><td>Minimum: 25 items in the collection.</td></tr>
        <tr><td>Alternative: Maintain a scrapbook or diary for 3 months.</td></tr>
    </table>
    
    <table id="gardenerTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_gardener.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Gardener</th></tr>
        <tr><td>Care for a 1.50 sq. m plot for 3 months and grow at least 3 types of vegetables/flowers.</td></tr>
        <tr><td>Identify 4 types each of trees/shrubs, flowers/vegetables, and standing crops.</td></tr>
        <tr><td>Learn to use tools like spades, forks, shovels, etc.</td></tr>
        <tr><td>Make a 6-page scrapbook showcasing 12 pressed leaves/flowers.</td></tr>
        <tr><td>Alternative for town dwellers:<br>
            - Care for a window box for 3 months or perennial plants in pots.<br>
            - Grow a bulb in water, sand, or soil.<br>
            - Grow mustard, cress, or beans on flannel/blotting paper.</td></tr>
    </table>
    
    <table id="observerTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_observer.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Observer</th></tr>
        <tr><td>Observe and identify habits and appearances of five Indian animals or birds, OR ten flowers or Indian trees and know poisonous plants.</td></tr>
        <tr><td>Understand seasons for fruits, vegetables, and crops in the locality.</td></tr>
        <tr><td>Navigate to a specified spot (within 300 meters) using given directions (compass, signs, landmarks).</td></tr>
        <tr><td>Memorize 12 objects from a set of 16.</td></tr>
    </table>
    
    <table id="entertainerTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_entertainer.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Entertainer</th></tr>
        <tr><td>Perform any three:<br>
            Play or sing a piece of simple music.<br>
            Act in a skit.<br>
            Recite an action song with appropriate movement.<br>
            Dress and act in a historical or fictional role.</td></tr>
    </table>
    
    <table id="storyTellerTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_storyteller.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Story Teller</th></tr>
        <tr><td>Narrate one story effectively.</td></tr>
        <tr><td>Tell a story from Panchatantra or Jataka Katha.</td></tr>
        <tr><td>Share a story collected from a regional newspaper.</td></tr>
        <tr><td>Narrate an incident about a historical hero or state prophet.</td></tr>
    </table>
    <table id="fbmTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_free_being_me.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Free Being Me (FBM)</th></tr>
        <tr><td>Participate in all FBM activities and earn the WAGGGS FBM badge.</td></tr>
        <tr><td>Demonstrate progress at home/school with certificates from parents and teachers.</td></tr>
    </table>
    
    <table id="athleteTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_athlete_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Athlete</th></tr>
        <tr><td>Sprint 35 meters in 10 seconds.</td></tr>
        <tr><td>High jump: 0.6 meters.</td></tr>
        <tr><td>Long jump: 1.8 meters.</td></tr>
        <tr><td>Climb a pole/tree (10.5 meters).</td></tr>
        <tr><td>Throw a ball (152–162 grams) to 18.3 meters and catch one from 9.15 meters.</td></tr>
    </table>
    
    <table id="cyclistTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_cyclist_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Cyclist</th></tr>
        <tr><td>Ride, clean, oil, and pump a cycle.</td></tr>
        <tr><td>Set a tube valve and know traffic rules.</td></tr>
    </table>
    
    <table id="swimmerTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_swimmer_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Swimmer</th></tr>
        <tr><td>Swim 25 meters (any stroke).</td></tr>
        <tr><td>Float for 60 seconds in saltwater (30 seconds in freshwater) or tread water for 2 minutes in saltwater (1 minute in freshwater).</td></tr>
        <tr><td>Swim on the back for 14 meters.</td></tr>
        <tr><td>Perform a “back duck dive” or “honey pot” jump.</td></tr>
    </table>
    
    <table id="teamPlayerTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_team_player_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Team Player</th></tr>
        <tr><td>Be a member of a recognized sports team (e.g., football, cricket, kho-kho, kabaddi).</td></tr>
        <tr><td>Play at least five matches.</td></tr>
        <tr><td>Be recommended as a keen, sportsmanlike player.</td></tr>
    </table>
    
    <table id="artistTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_artist_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Artist</th></tr>
        <tr><td>Draw an original illustration (size: minimum 18 cm x 13 cm) of an incident or character from a simple story using pencil, brush, pen, or crayon.</td></tr>
        <tr><td>Complete one of the following:<br>
            (a) Draw a sketch of an animal or a human being using pen or pencil.<br>
            (b) Draw a landscape or still life from nature.<br>
            (c) Keep a sketchbook for three months with at least 12 sketches.<br>
            (d) Illustrate a story using matchstick figures in at least four pictures.<br>
            (e) Create a simple greeting card using pencil, brush, pen, or crayon.<br>
            (f) Make a model of a human being or animal (minimum height: 20 cm) using wax, soap, clay, cardboard, or other materials.</td></tr>
        <tr><td>Note: Encourage the natural artistic bent of the Cub, with emphasis on spirit and intention rather than academic rules.</td></tr>
    </table>
    
    <table id="homecraftTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_homecraft_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Homecraft</th></tr>
        <tr><td>Thread a needle and sew on a button.</td></tr>
        <tr><td>Complete any two of the following:<br>
            (a) Knit or crochet a useful article.<br>
            (b) Make a piece of netting (e.g., for a bag or hammock).<br>
            (c) Work a cross-stitch design on canvas.<br>
            (d) Make a rug or mat on canvas or Hessian.<br>
            (e) Darn a hole in a jersey or stocking or mend a tear.<br>
            (f) Wash and iron a scarf.<br>
            (g) Make a basket or sweeping broom.<br>
            (h) Weave a useful article using ruffia.<br>
            (i) Weave the webbing for a bed.<br>
            (j) Make a ‘tattle’ or ‘chatai’ (straw mat).<br>
            (k) Spin 50 meters of yarn with a taklie or Charkha.<br>
            (l) Paint a wall or floor (village style).<br>
            (m) Make an article from straw, palm, cane, reeds, or bamboo.</td></tr>
    </table>
    <table id="toyMakerTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_toy_maker_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Toy Maker</th></tr>
        <tr><td>Make a toy or article from odds and ends (e.g., pinecones, cloth pegs). The toy should be a reasonable size and proportion (e.g., an engine, car, doll, animal) or a themed composition (e.g., farmyard, jungle, cottage with furniture).</td></tr>
        <tr><td>Make any three of the following:<br>
            (a) A toy made from stockings or old material.<br>
            (b) A toy suitable for a small child or a baby or a well-arranged scrapbook.<br>
            (c) A set of doll furniture (not paper) or a set of clay birds, animals, or insects.<br>
            (d) Any other toy chosen by the Cub.</td></tr>
        <tr><td>Note: An article used for a previous test is not valid for this badge.</td></tr>
    </table>
    
    <table id="bookBinderTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_book_binder_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Book Binder</th></tr>
        <tr><td>Sew an ordinary exercise notebook and fix a cover.</td></tr>
        <tr><td>Paste endpapers, glue up, line with mull around the back, and add second lining.</td></tr>
        <tr><td>Cut boards, cover with cloth or paper, and put the book into the case.</td></tr>
        <tr><td>Bind one textbook for a needy student.</td></tr>
        <tr><td>Teach bookbinding to another Cub or friend.</td></tr>
    </table>
    
    <table id="needleWorkerTable" style="display: none;">
        <tr><th>Needle Worker</th></tr>
        <tr><td>Details for Needle Worker are not provided here. Please provide further instructions if needed.</td></tr>
    </table>
    
    <table id="cookTable" style="display: none;">
        <tr><th><img src="assets/img/cub_cook_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Cook</th></tr>
        <tr><td>Understand basic fire precautions.</td></tr>
        <tr><td>Be able to lay and light a fire in the open and cook one of the following:<br>
            Chapatti, upma, or dalia.</td></tr>
        <tr><td>Cook rice and dal, vegetable, khichari, or fry/poach an egg.</td></tr>
    </table>
    
    <table id="firstAiderTable" style="display: none;">
        <tr><th><img src="assets/img/cub_first_aider_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>First Aider</th></tr>
        <tr><td> Know how to clean and treat a graze.</td></tr>
        <tr><td> Be able to dress wounds and apply triangular bandages on the hand, foot, and knee, apply a large arm sling, and tie a head bandage correctly.</td></tr>
        <tr><td>Know how to stop nosebleeds.</td></tr>
        <tr><td>Understand how to extinguish fire on clothes or the body and treat minor burns, scalds, choking, stings, and snake bites.</td></tr>
        <tr><td>Know when and how to summon adult help.</td></tr>
        <tr><td>Understand basic treatment for shock.</td></tr>
        <tr><td>Know how to treat sprains and apply a bandage to a sprained ankle.</td></tr>
    </table>
    
    <table id="guideTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_guide_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Guide</th></tr>
        <tr><td>In Country: Know the nearest:<br>
            Police station or thana, dispensary, hospital, village doctor or healer, bus stand, railway station, market, dharamshala, post office, rest house, or veterinary hospital.</td></tr>
        <tr><td>In Town: Know the route to the nearest police station, doctor's residence, chemist's shop, station, patrol station, motor garage, hotel, and post office.<br>
            Know how to call the fire brigade, police, and ambulance.<br>
            Be able to guide a stranger politely and promptly with clear directions.</td></tr>
    </table>
    
    <table id="houseOrderlyTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_house_orderly.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>House Orderly</th></tr>
        <tr><td>Peel potatoes and boil or fry them.</td></tr>
        <tr><td>Make a bed and wash up crockery/utensils.</td></tr>
        <tr><td>Clean windows and brass work.</td></tr>
        <tr><td>Sweep and tidy a room or scrub a table.</td></tr>
        <tr><td>Prepare tea, coffee, or any other hot drink.</td></tr>
    </table>
    
    <table id="worldConservationTable" style="display: none;">
        <tr><th><img src="assets/img/cub_world_conservation_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>World Conservation</th></tr>
        <tr><td>Do three of the following:<br>
            (a) Visit a zoo, botanical garden, natural history museum, or watch a film about wild animals, and share your observations with the examiner.<br>
            (b) Own a pet for at least three months and take good care of it.<br>
            (c) Participate in a litter chase at a public park, school premises, or any public place for three hours (one hour at a time).<br>
            (d) Take part in a pack expedition involving nature study and keep a log of your collections.<br>
            (e) Set up and maintain a bird bath and bird feeder.<br>
            (f) Build and install a den box for birds.<br>
            (g) Plant shrubs or grass in an area lacking vegetation and take care of it for three months.<br>
            (h) Start a compost heap in your backyard or garden.<br>
            (i) Demonstrate the danger of soil erosion and describe preliminary steps to prevent it.</td></tr>
    </table>
    <table id="heritageTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_heritage_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Heritage</th></tr>
        <tr><td>The Cub should understand the basic components of their local culture. The study may be compiled into an illustrated scrapbook.</td></tr>
        <tr><td>Physical Environment of their locality:<br>
            Famous hills, rivers, etc.<br>
            Common trees, plants, and their uses.<br>
            Common birds.<br>
            Flora and fauna of the region.</td></tr>
        <tr><td>Cultural Identity & Heritage:<br>
            Understand their own family, traditions, and customs.<br>
            Prepare a scrapbook containing a family tree and trace their ancestors.<br>
            Record participation in local festivals through photographs or descriptions.<br>
            Learn and record traditional songs and dances.<br>
            Know and document food and traditional costumes from the culture.</td></tr>
        <tr><td>Arts of their locality:<br>
            Buildings, places of worship, music, musical instruments, dances, puppetry, food, and costumes (then and now).</td></tr>
        <tr><td>Practical Work:<br>
            Visit local monuments and museums.<br>
            Learn a traditional craft like pottery or rangoli.<br>
            Enact stories and local legends.</td></tr>
    </table>
    
    <table id="computerAwarenessTable" style="display: none;">
        <tr><th> <img src="assets/img/cub_computer_awareness_badge.jpg"style="height:100px;width:100px;"></th></tr>
        <tr><th>Computer Awareness</th></tr>
        <tr><td>Understand the brief history of computers and their latest developments.</td></tr>
        <tr><td>Be familiar with computer components and peripherals.</td></tr>
        <tr><td>Learn the best uses of computers in Cub/Bulbul activities.</td></tr>
        <tr><td>Gain knowledge of commonly used software packages.</td></tr>
        <tr><td>Perform the following:<br>
            (a) Use a DVD/Pendrive and the computer's hard disk.<br>
            (b) Know how to boot up and shut down the computer.</td></tr>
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