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
<body>
    
    <?php include_once "includes/header.php"; ?>
    
    <!-- Common Banner Area -->
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
    <section id="about_us_top" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:center;">Bulbul Proficiency Badges</h2>
                        <p style="font-weight:bold;text-align:center;">Holder of a Proficiency Badge should always keep her knowledge up-to-date. If not found so by an appropriate authority the badge can be withdrawn.</p>
                    </div>
                </div>
                <div class="table-container" style="padding:10px; border:1px solid #eee; border-radius:10px;">
                    <table class="table table-bordered" style="width:100%;">
                        <tbody>
                            <tr>
                                <td id="collector" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/collector.jpg" width="100%" onclick="showTable('collectorTable')">
                                </td>
                                <td id="entertainer" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Entertainer.jpg" width="100%" onclick="showTable('entertainerTable')">
                                </td>
                                <td id="freebeingme" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Free Being Me.jpg" width="100%" onclick="showTable('freebeingmeTable')">
                                </td>
                                <td id="gardener" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Gardener.jpg" width="100%" onclick="showTable('gardenerTable')">
                                </td>
                                <td id="observer" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Observer.jpg" width="100%" onclick="showTable('observerTable')">
                                </td>
                                <td id="storyteller" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Story Teller.png" width="100%" onclick="showTable('storytellerTable')">
                                </td>
                                <td id="athlete" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Athlete.jpg" width="100%" onclick="showTable('athleteTable')">
                                </td>
                            </tr>
                            <tr>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Collector</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Entertainer</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Free being me</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Gardener</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Observer</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Story Teller</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Athlete</td>
                            </tr>
                            <tr>
                                <td colpsan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                <td id="cyclist" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Cyclist.jpg" width="100%" onclick="showTable('cyclistTable')">
                                </td>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Swimmer.png" width="100%" onclick="showTable('swimmerTable')">
                                </td>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Team Player.jpg" width="100%" onclick="showTable('teamTable')">
                                </td>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Artist.jpg" width="100%" onclick="showTable('artistTable')">
                                </td>
                                <td id="homecraft" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Homecraft.jpg" width="100%" onclick="showTable('homecraftTable')">
                                </td>
                                <td id="toymaker" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Toy Maker.jpg" width="100%" onclick="showTable('toymakerTable')">
                                </td>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Book Binder.jpg" width="100%" onclick="showTable('bookbinderTable')">
                                </td>
                            </tr>
                            <tr>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Cyclist</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Swimmer</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Team Player</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Artist</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Homecraft</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Toy Maker</td>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Book Binder</td>
                            </tr>
                            <tr>
                                <td colpsan="7">&nbsp;</td>
                            </tr>
                            <tr>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Cook.jpg" width="100%" onclick="showTable('cookTable')">
                                </td>
                                <td id="firstaider" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/First Aider.png" width="100%" onclick="showTable('firstaiderTable')">
                                </td>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Guide.jpg" width="100%" onclick="showTable('guideTable')">
                                </td>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/House Orderly.jpg" width="100%" onclick="showTable('houseorderlyTable')">
                                </td>
                                <td id="worldconservation" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/World Conservation.jpg" width="100%" onclick="showTable('worldconservationTable')">
                                </td>
                                <td style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Heritage.jpg" width="100%" onclick="showTable('heritageTable')">
                                </td>
                                <td id="computerawareness" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Computer Awareness.jpg" width="100%" onclick="showTable('computerawarenessTable')">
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
                                <td id="needleworker" class="hover-target" style="width:14.14%;">
                                    <img src="assets/img/badges/bulbul/Needle Worker.jpg" width="100%" onclick="showTable('needleworkerTable')">
                                </td>
                                <td colspan="6">&nbsp;</td>
                            </tr>
                            <tr>
                                <td style="font-size:14px; color:#000; font-weight:500; text-align:center;">Needle Worker</td>
                                <td colspan="6">&nbsp;</td>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
            <p>&nbsp;</p>
        </div>
    </section>
     <!-- Respective tables for each button -->
    <table id="collectorTable" style="display: none;">
        <tr><th> <img src="assets/img/badges/bulbul/collector.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Collector</th></tr>
        <tr><td>Collects one group of objects such as stamps, coins, shells, leaves, flowers, postcards, or small toys.</td></tr>
        <tr><td>Ensures the collection is neatly arranged in a scrapbook, box, or display folder.</td></tr>
        <tr><td>Labels each item clearly, providing basic information like its origin or significance.</td></tr>
        <tr><td>Shares the collection with the Flock Leader and explains the significance of the chosen group.</td></tr>
        <tr><td>Continues adding to the collection over time, showing dedication and enthusiasm.</td></tr>
    </table>
    
    <table id="entertainerTable" style="display: none;">
        <tr><th> <img src="assets/img/badges/bulbul/Entertainer.jpg" style="width:100px;height:100px;"></th></tr>
        <tr><th>Entertainer</th></tr>
        <tr><td>Performs any three of the following activities: Sing a song, tell a story, perform a skit, dance, or recite a poem.</td></tr>
        <tr><td>Ensures her performance is enjoyable and connects with the audience.</td></tr>
        <tr><td>Demonstrates confidence and the ability to engage with the audience.</td></tr>
    </table>

    <table id="gardenerTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Gardener.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Gardener</th></tr>
            <tr><td>Sows seeds or plants a sapling in a pot or garden.</td></tr>
            <tr><td>Regularly waters, removes weeds, and maintains the plant for at least two months.</td></tr>
            <tr><td>Keeps a journal of the plant's growth, including details like height, leaves, and flowers.</td></tr>
            <tr><td>Learns about and demonstrates the use of three common gardening tools such as a trowel, watering can, and rake.</td></tr>
            <tr><td>Shares with the flock the importance of trees and plants in preserving the environment.</td></tr>

    </table>

    <table id="observerTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Observer.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Observer</th></tr>
            <tr><td>Observes two types of birds, animals, or insects in her surroundings and records their behavior, habits, and characteristics.</td></tr>
            <tr><td>Draws or takes pictures of the subjects and provides details such as color, shape, and habitat.</td></tr>
            <tr><td>Identifies three plants, flowers, or trees in her locality and describes their appearance and uses.</td></tr>
            <tr><td>Participates in a guided observation activity, such as watching stars, clouds, or weather patterns.</td></tr>
            <tr><td>Presents her findings to the flock in a creative format, such as a scrapbook or poster.</td></tr>

    </table>

    <table id="storytellerTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Story Teller.png" style="width:100px;height:100px;"></th></tr>
            <tr><th>Story Teller</th></tr>
            <tr><td>Narrates at least two well-known stories with gestures, expressions, and voice modulation to make them interesting.</td></tr>
            <tr><td>Creates and narrates one original story, ensuring it has a clear beginning, middle, and end.</td></tr>
            <tr><td>Reads aloud a short story or fairy tale with proper pronunciation and intonation.</td></tr>
            <tr><td>Explains the moral or lesson of each story in her own words.</td></tr>
            <tr><td>Engages her audience with questions or discussions about the stories.</td></tr>
 
    </table>

    <table id="athleteTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Athlete.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Athlete</th></tr>
            <tr><td>Demonstrates proficiency in three physical activities, such as: Running, Skipping rope, Walking on a beam, Throwing and catching a ball.</td></tr>
            <tr><td>Practices and demonstrates simple warm-up exercises or stretches before activities.</td></tr>
            <tr><td>Participates in at least one organized game or physical competition.</td></tr>
            <tr><td>Displays good sportsmanship and teamwork during physical activities.</td></tr>
  
    </table>
    
    <table id="cyclistTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Cyclist.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Cyclist</th></tr>
            <tr><td>Rides a bicycle safely on a designated route of at least 1 kilometer.</td></tr>
            <tr><td>Knows and follows basic road safety rules, including hand signals and traffic signs.</td></tr>
            <tr><td>Explains how to maintain a bicycle, including cleaning, lubricating the chain, and inflating tires.</td></tr>
            <tr><td>Learns to repair a puncture or replace a tire under supervision.</td></tr>
            <tr><td>Demonstrates her cycling skills during a group outing or activity.</td></tr>
    </table>
    <table id="swimmerTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Swimmer.png" style="width:100px;height:100px;"></th></tr>
            <tr><th>Swimmer</th></tr>
            <tr><td>Be able to swim 25 meters (any stroke).</td></tr>
            <tr><td>Be able to float on back for 60 seconds in salt water or 30 seconds in fresh water or tread water for two minutes in salt water or one minute in fresh water.</td></tr>
            <tr><td>Swim on back 14 meters.</td></tr>
            <tr><td>Be able to “Back duck dive” (i.e. dive while standing in water or swimming), or as an alternative, perform, a “honey pot” (i.e. jump with arm clasped round knees) from a board, bank or boat.</td></tr>
    </table>
    <table id="teamTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Team Player.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Team Player</th></tr>
            <tr><td>Bulbuls are eligible for this badge if they have played games in the sixes and as a Flock  obediently,  fairly  and  unselfishly  for  a period of three months (12 weekly meetings) </td></tr>
            <tr><td>definite record of the date and games must be shown to the District Commissioner and signed by her before the badge is applied for.</td></tr>
    </table>
    <table id="artistTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Artist.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Artist</th></tr>
            <tr>
                <td>Draw with pencil, brush, pen, or crayon an original illustration of any incident or character from a simple story (size not less than 18 cm x 13 cm).</td>
            </tr>
            <tr>
                <td>Do one of the following:</td>
            </tr>
            <tr>
                <td>Using pen and ink or pencil, draw or sketch an animal or a human being.</td>
            </tr>
            <tr>
                <td>Draw from nature a landscape or still-life group.</td>
            </tr>
            <tr>
                <td>Keep a sketchbook for three months and draw at least 12 sketches.</td>
            </tr>
            <tr>
                <td>Illustrate a story using matchstick figures in not less than four pictures.</td>
            </tr>
            <tr>
                <td>Make a simple greeting card using pencil, brush, pen, or crayon.</td>
            </tr>
            <tr>
                <td>Make a model of a human being or an animal (not less than 20 cm in height) using wax, soap, clay, cardboard, or any other suitable material.</td>
            </tr>
            <tr>
                <td><b>Note:</b> The natural talent of the Bulbul should be encouraged in every way. The spirit and intention of the work are as important as adherence to academic rules.</td>
            </tr>
    </table>
    <table id="bookbinderTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Book Binder.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Book Binder</th></tr>
            <tr>
                <td>Protect the book with cello tape if torn.</td>
            </tr>
            <tr>
                <td>Cover the book with brown paper.</td>
            </tr>
            <tr>
                <td>Paste the folds with glue.</td>
            </tr>
            <tr>
                <td>Paste the name sticker on top of the book.</td>
            </tr>
            <tr>
                <td>Write the name on the name sticker.</td>
            </tr>
            <tr>
                <td>Write the book name on the name sticker with bold letters.</td>
            </tr>
    </table>
    <table id="toymakerTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Toy Maker.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Toy Maker</th></tr>
            <tr><td>Makes two simple toys using available materials like paper, cloth, or recyclable items.</td></tr>
            <tr><td>Ensures the toys are safe, durable, and suitable for younger children to use.</td></tr>
            <tr><td>Decorates the toys creatively, using colors, patterns, or designs.</td></tr>
            <tr><td>Demonstrates how the toys can be used in play.</td></tr>
    </table>
    <table id="cookTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Cook.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Cook</th></tr>
             <tr>
                <td>Fire and Cooking Skills</td>
            </tr>
            <tr>
                <td>Know the simple fire precautions.</td>
            </tr>
            <tr>
                <td>Be able to lay and light a fire in the open.</td>
            </tr>
            <tr>
                <td>Cook rice or chapati and dal or vegetable, or fry or poach an egg.</td>
            </tr>
    </table>
    <table id="guideTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Guide.jpg" style="width:100px;height:100px;"></th></tr>
            <tr>
                <th>Guide</th>
            </tr>
            <tr>
                <td>Essential Knowledge and Skills</td>
            </tr>
            <tr>
                <td>
                    In Country: Know the nearest police station or thana, dispensary, hospital, village doctor, vaidya or hakim, nearest bus stand, railway station, market, dharamshala or sarai, nearest post and telegraph office, rest house, and veterinary hospital.  
                    <br><b>Or</b><br>  
                    In Town: Know the route to the nearest police station, doctor’s residence, chemist’s shop, public telephone, fire alarm, bus stand, railway station, petrol station, motor garage, hotel, post and telegraph office.
                </td>
            </tr>
            <tr>
                <td>Know how to call for fire brigade, police, and ambulance.</td>
            </tr>
            <tr>
                <td>Be able to give clear and distinct directions to guide a stranger politely and promptly.</td>
            </tr>
            <tr>
                <td>Know the story of an interesting and historical place in the neighbourhood.</td>
            </tr>
    </table>
    <table id="heritageTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Heritage.jpg" style="width:100px;height:100px;"></th></tr>
              <tr>
                <th>Heritage</th>
            </tr>
            <tr>
                <td>The Bulbul should understand the basic components of their own local culture and may compile their study in the form of an illustrated scrapbook.</td>
            </tr>
            <tr>
                <td>
                    <b>Physical Environment of their Locality:</b><br>
                    • Famous hills, rivers, etc.<br>
                    • Common trees<br>
                    • Common plants and their uses<br>
                    • Common birds<br>
                    • Flora & fauna of the region
                </td>
            </tr>
            <tr>
                <td>
                    <b>Cultural Identity & Heritage:</b><br>
                    • Understanding family traditions, customs, and heritage.<br>
                    • <b>Scrapbook:</b> Creating a "Family Tree" tracing ancestors.<br>
                    • Participation in local festivals (recorded in photographs or description).<br>
                    • Learning traditional songs and dances.<br>
                    • Exploring food prepared in that culture.<br>
                    • Understanding traditional costumes.
                </td>
            </tr>
            <tr>
                <td>
                    <b>Arts of their Locality:</b><br>
                    • Buildings and places of worship.<br>
                    • Music and musical instruments.<br>
                    • Traditional dances and puppetry.<br>
                    • Food and costumes (past and present).
                </td>
            </tr>
            <tr>
                <td>
                    <b>Practical Work:</b><br>
                    • Visits to local monuments and museums.<br>
                    • Learning a traditional craft of the locality (e.g., pottery, rangoli, etc.).
                </td>
            </tr>
    </table>
    <table id="houseorderlyTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Guide.jpg" style="width:100px;height:100px;"></th></tr>
            <tr>
                <th>House Orderly</th>
            </tr>
            <tr>
                <td>Clean and tidy a room.</td>
            </tr>
            <tr>
                <td>Make a bed.</td>
            </tr>
            <tr>
                <td>Wash up crockery and utensils, and clean windows and brass work.</td>
            </tr>
            <tr>
                <td>Peel potatoes and boil or fry them.</td>
            </tr>
            <tr>
                <td>Prepare tea, coffee, or any other hot drink.</td>
            </tr>
    </table>

    <table id="homecraftTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Homecraft.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Home Craft</th></tr>
            <tr><td>Creates a simple craft project at home, such as a piece of jewelry, a decoration, or a practical item like a bookmark.</td></tr>
            <tr><td>Uses simple materials like beads, thread, fabric, or cardboard.</td></tr>
            <tr><td>Shows creativity in the design and function of the craft project.</td></tr>
            <tr><td>Explains the process of making the craft and its uses.</td></tr>
    </table>

    <table id="needleworkerTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Needle Worker.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Needle Worker</th></tr>
            <tr><td>Shows proficiency in basic stitching techniques, such as straight stitches, running stitches, and backstitch.</td></tr>
            <tr><td>Creates a small piece of handiwork, such as a handkerchief, scarf, or small bag, using sewing techniques.</td></tr>
            <tr><td>Knows how to thread a needle and tie knots securely.</td></tr>
            <tr><td>Demonstrates safe handling and care of needlework tools, such as scissors and needles.</td></tr>
    </table>

    <table id="firstaiderTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/First Aider.png" style="width:100px;height:100px;"></th></tr>
            <tr><th>First Aider</th></tr>
            <tr><td>Knows the basic first aid procedures for minor injuries, such as cuts, burns, and bruises.</td></tr>
            <tr><td>Demonstrates how to perform CPR on a manikin or under supervision.</td></tr>
            <tr><td>Recognizes signs of common medical conditions, such as shock or choking, and knows how to respond appropriately.</td></tr>
    
    </table>

    <table id="worldconservationTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/World Conservation.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>World Conservation</th></tr>
            <tr><td>Explains the importance of conserving natural resources like water, energy, and forests.</td></tr>
            <tr><td>Participates in an environmental conservation activity, such as a cleanup or tree planting event.</td></tr>
            <tr><td>Explains the role of biodiversity in maintaining ecological balance and preventing environmental degradation.</td></tr>
     
    </table>

    <table id="computerawarenessTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Computer Awareness.jpg" style="width:100px;height:100px;"></th></tr>  
            <tr><th>Computer Awareness</th></tr>
            <tr><td>Knows the basic parts of a computer and their functions, such as CPU, monitor, keyboard, and mouse.</td></tr>
            <tr><td>Demonstrates how to use common software applications, like word processors or spreadsheets.</td></tr>
            <tr><td>Knows how to browse the internet safely and recognize common online risks.</td></tr>
    </table>

    <table id="freebeingmeTable" style="display: none;">
            <tr><th> <img src="assets/img/badges/bulbul/Free Being Me.jpg" style="width:100px;height:100px;"></th></tr>
            <tr><th>Free Being Me</th></tr>
            <tr><td>Participates in activities that promote self-confidence, self-expression, and mental well-being.</td></tr>
            <tr><td>Encourages positive peer relationships and offers support to others.</td></tr>
            <tr><td>Shows understanding of the importance of mental health and emotional well-being.</td></tr>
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