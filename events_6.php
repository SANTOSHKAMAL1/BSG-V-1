<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?> 
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
</head>
<style>
    .glightbox-container .ginner-container img,
    .glightbox-container .gslide-media img {
      border: 5px solid #fff;
      border-radius: 12px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.6);
      max-height: 85vh;
      object-fit: contain;
    }
    
    .glightbox-container .gslide-media {
      position: relative !important;
      display: inline-block;
    }
    
    .glightbox-clean .gbtn,
    .glightbox-modern .gbtn {
      background: rgba(0, 0, 0, 0.45);
      color: #fff !important;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.3s ease;
      position: absolute !important;
      z-index: 9999;
    }
    .glightbox-clean .gbtn:hover,
    .glightbox-modern .gbtn:hover {
      background: rgba(0, 0, 0, 0.75);
    }
    
    .glightbox-clean .gclose,
    .glightbox-modern .gclose {
      top: 15px !important;
      right: 15px !important;
    }
    
    .glightbox-clean .gnext,
    .glightbox-modern .gnext,
    .glightbox-clean .gprev,
    .glightbox-modern .gprev {
      top: 50% !important;
      transform: translateY(-50%);
      font-size: 22px;
      opacity: 0.9;
    }
    
    .glightbox-clean .gnext,
    .glightbox-modern .gnext {
      right: 25px !important;
    }
    .glightbox-clean .gprev,
    .glightbox-modern .gprev {
      left: 25px !important;
    }
    
    .glightbox-container .gslide-image img {
      transition: transform 0.3s ease-in-out;
    }
    .glightbox-container .gslide-image:hover img {
      transform: scale(1.02);
    }
    
    button {
      padding: 10px 20px;
      font-size: 16px;
      cursor: pointer;
    }
    
    /* Modal Background */
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      padding-top: 60px;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.5);
    }
    
    /* Modal Content */
    .modal-content {
      background-color: #fff;
      margin: auto;
      padding: 20px;
      border-radius: 8px;
      width: 80%;
      max-height: 80%;
      overflow-y: auto;
    }
    
    /* Close Button */
    .close {
      color: black;
      float: left;
      font-size: 22px;
      font-weight: bold;
      cursor: pointer;
    }
    
    h2 {
      text-align: center;
    }
    
    ul {
      list-style-type: none;
      padding: 0;
    }
    
    li {
      margin-bottom: 10px;
      padding: 8px;
      border-bottom: 1px solid #ddd;
      
      .top-button{
        background-color: #265fb9; 
        color: #ffffff;            
        border: none;             
        padding: 10px 20px;       
        font-size: 16px;    
        cursor: pointer;          
        border-radius: 5px;       
        transition: background-color 0.3s ease; 
    }
    
    .top-button:hover {
        background-color: #1e4fa3; /* Slightly darker blue on hover */
    }
    
.read-container{
    max-width:900px;
    margin:auto;
    font-family:Arial;
    line-height:1.7;
}

.read-more-content{
    display:none;
    margin-top:15px;
}

.read-btn{
    background:#146400;
    color:#fff;
    border:none;
    padding:10px 20px;
    cursor:pointer;
    border-radius:5px;
    margin-top:10px;
}

.read-btn:hover{
    background:#0f4b00;
}

.read-img{
    width:100%;
    max-width:400px;
    border-radius:8px;
    margin-top:15px;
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
            <div class="read-more-content" id="moreContent">
            <div class="row">
                
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">29th State Jumborette</h2>
                    </div>
                </div>
                <button class="top-button" onclick="openModal()" style="background-color: #265fb9;color: #ffffff;border: none;padding: 10px 20px;font-size: 16px;cursor: pointer;border-radius: 5px;transition: background-color 0.3s ease; ">View Jamborettes List</button>
           
            <div class="col-lg-3">
                <div class="about_us_left">
                   <a href="newspaper/Second_Copy.pdf" target="blank" class="btn btn_theme btn_md">29th State Jumborette Begins</a>
               </div>
            </div>
            <div class="col-lg-3">
                <div class="about_us_left">
                   <a href="newspaper/Jamborette - 28 December.pdf" target="_blank" class="btn btn_theme btn_md">29th State Grand procession </a>
               </div>
            </div>
            <div class="col-lg-3">
                <div class="about_us_left">
                   <a href="newspaper/Jamborette - 29 December.pdf" target="_blank" class="btn btn_theme btn_md">29th State SD Global Hub</a>
               </div>
            </div>
            <div class="col-lg-3">
                <div class="about_us_left">
                   <a href="newspaper/30_December_2025.pdf" target="_blank" class="btn btn_theme btn_md">Cultural Elegance in Jumborette</a>
               </div>
            </div>
            <br/>
            <div class="col-lg-3">
                <div class="about_us_left">
                   <a href="newspaper/Jamborette_Waves_1_January.pdf" target="_blank" class="btn btn_theme btn_md">Jumborette Flag Handovered</a>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="about_us_left">
                   <a href="newspaper/Jamborette_Waves_2_January.pdf" target="_blank" class="btn btn_theme btn_md">Witness to interfaith harmony.</a>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="about_us_left">
                   <a href="newspaper/Jamborette_Waves_31_January.pdf" target="_blank" class="btn btn_theme btn_md">A live firefighting demonstration.</a>
                </div>
            </div>
             
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p style="font-weight:bold;text-align:left;">Brief Profile of Belagavi</p>
                    <p>Belagavi (formerly Belgaum) is one of Karnataka’s most prominent and culturally diverse districts, located in the northern part of the state. Often called the "Sugar Bowl of Karnataka" due to its extensive sugarcane cultivation, Belagavi serves as a significant industrial, educational, and military hub. The city of Belagavi is the district headquarters and hosts the Suvarna Vidhana Soudha, Karnataka’s second legislative building.With a blend of Kannada, Marathi, and Konkan cultures, Belagavi stands out as a region with rich heritage, pleasant climate, and strong economic activity.</p>
               </div>
            </div>
            
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold;text-align:left;">1.Key Features</p>
                    <p><b>Geography:</b> Belagavi lies in the north-western part of Karnataka, bordering Goa and Maharashtra. Its terrain includes fertile plains, thick forests, and hilly regions of the Western Ghats. </p>
                    <p><b>Major Cities:</b> Belagavi city is the District headquarters. Other major towns include Gokak, Chikkodi, Khanapur, Athani, Ramdurg, Saundatti, Nippani, and Kittur. </p>
                    <p><b>Culture:</b> Belagavi is known for its multicultural ethos influenced by Kannada, Marathi, and Goan traditions. It is famous for Belagavi Kunda, Gokak Karadantu, folk traditions, and historic temples and forts.</p>
               </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_right">
                    <img src="assets/img/belagavi_jumborette_1.webp" style="border-radius:10px; width:100%;">
               </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_2.webp" style="border-radius:10px; width:100%;">
               </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p><b>Population:</b> Belagavi, with a population of an estimated over 5.5 million in 2024, is one of Karnataka’s most populous and geographically largest districts, with a significant agricultural base comprising nearly 70% of its residents.</p>
                    <p><b>Significance:</b> A major centre for education, defence establishments, automotive components manufacturing, sugar production, and cross-cultural heritage..</p>
                    <p style="font-weight:bold;text-align:left;">2.History and Geography</p>
                    <p>The Belagavi has a rich historical legacy, with archaeological evidence dating back to the early Chalukyan period. It later saw the rule of the Rashtrakutas, Yadavas, Vijayanagara Empire, Adil Shahis of Bijapur, Marathas, and eventually the British. The British established </p>
               </div>
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p>Belgaum as a major military cantonment, a legacy that continues with the presence of several defence training centres.</p>
                    <p>The region played an important role in India’s freedom struggle, including hosting the <b>1924 Indian National Congress Session </b>presided over by Mahatma Gandhi ,the only session he ever chaired. Belagavi is bounded by Goa to the west, Maharashtra to the north, Uttara Kannada to the south-west, Dharwad, Bagalkot, and Vijayapura to the south and east. The district can be divided into</p>
               </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p>1. Western Ghats Region – Khanapur, parts of Belagavi taluk</p>
                    <p>2. Maidan (Plain) Region – Gokak, Athani, Ramdurg, Saundatti</p>
                    <p>3. River Basins – Ghataprabha and Malaprabha rivers</p>
                    <p style="font-weight:bold;text-align:left;">3.Agriculture</p>
                    <p>Agriculture is a major occupation for a large share of Belagavi’s population. The Key crops are Sugarcane (primary commercial crop), Paddy, Jowar, Maize, Cotton, Tobacco, Groundnut, Fruits & Vegetables (banana, grapes, citrus)</p>
                    <p>Belagavi houses some of Karnataka’s largest sugar factories, jaggery production clusters, and agro-based industries.</p>
                    
               </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_3.webp" style="border-radius:10px; width:100%;">
               </div>
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p style="font-weight:bold;text-align:left;">4.Transport</p>
                    <p><b>Roads:</b> Belagavi has an extensive road network, connecting Karnataka to Goa and Maharashtra with National Highways NH-48, NH-748, NH-50 with strong connectivity to Hubballi, Goa, Pune, and Bengaluru.</p>
                    <p><b>Railways:</b> Belagavi railway station lies on the Pune–Bengaluru route. Other important stations: Gokak Road, Raybag, Chikkodi Road, Khanapur, Nippani (nearby), Ghataprabha</p>
                    <p><b>Aviation:</b> There Belagavi Airport (Sambra) is a rapidly developing regional airport, with flights to Bengaluru , Mumbai, Hyderabad, Delhi, Pune and Chennai</p>
                    
               </div>
            </div>
             <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_4.webp" style="border-radius:10px; width:100%;">
               </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold;text-align:left;">5.Tourist Centers</p>
                    <p>Belagavi district offers natural beauty, historical monuments, religious places, and waterfalls.</p>
                    <p><b>Gokak Falls: </b> A spectacular waterfall on the Ghataprabha River, often compared to Niagara Falls in shape. During the monsoons, the falls attract thousands of visitors.</p>
                    <p><b>Kittur Fort & Museum: </b>Associated with Rani Chennamma, the first Indian woman ruler to fight the British in 1824. The fort and museum preserve her legacy and artefacts.</p>
                    <p><b>Belagavi Fort: </b>A historical fort containing Jain, Hindu, and Islamic architectural elements. Inside stands the Kamala Basti (Jain temple) and the Safa Masjid.</p>
                    
               </div>
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    
                    <p><b>Gokak & Mudalgi Temples: </b>Ancient temples dedicated to Lord Mahalingeshwara and other deities, showcasing Chalukyan architecture.</p>
                    <p><b>Yellamma Temple, Saundatti:</b>One of Karnataka’s most visited pilgrimage centres. The hilltop shrine attracts lakhs of devotees annually.</p>
                    <p><b>Bhimgad Wildlife Sanctuary: </b>A protected reserve rich in flora and fauna, including rare bat species and evergreen forests.</p>
                    <p><b>Hidkal & Rakaskopa Dams: </b>Popular scenic reservoirs used for irrigation and recreation.</p>
                    <p style="font-weight:bold;text-align:left;">6.Prominent Places in Belagavi City</p>
                    <p>The Belagavi City has vibrant blend of heritage and modern infrastructure. The notable sites are Suvarna Vidhana Soudha, Belagavi Fort ,Military Training Centres, St. Mary’s Church, Kapileshwar Temple</p>
               </div>
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <div class="table-responsive"><!--
                        <table class="table table-bordered" style="width:100%;">
                            <thead>
                                <th style="text-align:center; background-color:#265fb9; color:white;" colspan="4">THE JAMBORETTE COUNCIL</th>
                                <tr>
                                    <th style="width:5%;">Sl. No</th>
                                    <th style="width:5%;">Name</th>
                                    <th style="width:5%;">Designation</th>
                                    <th style="width:5%;">In Council</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>1</td><td></td><td></td><td>Patron-in-Chief</td></tr>
                                <tr><td>2</td><td></td><td></td><td>Chief Patron</td></tr>
                                <tr><td>3</td><td></td><td></td><td>Patron</td></tr>
                                <tr><td>4</td><td></td><td></td><td>Patron</td></tr>
                                <tr><td>5</td><td></td><td></td><td>Patron</td></tr>
                                <tr><td>6</td><td></td><td></td><td>Patron</td></tr>
                                <tr><td>7</td><td></td><td></td><td>Patron</td></tr>
                                <tr><td>8</td><td></td><td></td><td>Jamborette President</td></tr>
                                <tr><td>9</td><td></td><td></td><td>Jamborette Co-President</td></tr>
                                <tr><td>10</td><td></td><td></td><td>Jamborette Vice President</td></tr>
                                <tr><td>11</td><td></td><td></td><td>Jamborette Chief</td></tr>
                                <tr><td>12</td><td></td><td></td><td>Jamborette Secretary General</td></tr>
                                <tr><td>13</td><td></td><td></td><td>Jamborette Co-Chief</td></tr>
                                <tr><td>14</td><td></td><td></td><td>Camp Chief (S)</td></tr>
                                <tr><td>15</td><td></td><td></td><td>Camp Chief (G)</td></tr>
                                <tr><td>16</td><td></td><td></td><td></td></tr>
                                <tr><td>17</td><td></td><td></td><td></td></tr>
                                <tr><td>18</td><td></td><td></td><td></td></tr>
                                <tr><td>19</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>20</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>21</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>22</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>23</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>24</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>25</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>26</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>27</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>28</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>29</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>30</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>31</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>32</td><td></td><td></td><td>Jt. Secretary General (S), Jamborette</td></tr>
                                <tr><td>33</td><td></td><td></td><td>Jt. Secretary General (G), Jamborette</td></tr>
                                <tr><td>34</td><td></td><td></td><td>Jamborette Treasurer</td></tr>
                                <tr><td>35</td><td></td><td></td><td>Jamborette Director</td></tr>
                                <tr><td>36</td><td></td><td></td><td>Jamborette Organizer</td></tr>
                                <tr><td>37</td><td></td><td></td><td>Jamborette Secretary</td></tr>
                                <tr><td>38</td><td></td><td></td><td>Member</td></tr>
                            </tbody>
                        </table>-->
                    </div>
                </div>
                <div class="col-lg-12">
                <div class="about_us_left">
                    <div class="table-responsive">
                        <!--<table class="table table-bordered" style="width:100%;">
                            <thead>
                                <th style="text-align:center; background-color:#265fb9; color:white;" colspan="4">JAMBORETTE ORGANIZING COMMITTEE</th>
                                <tr>
                                    <th style="width:5%;">Sl. No</th>
                                    <th style="width:5%;">Name</th>
                                    <th style="width:5%;">Designation</th>
                                    <th style="width:5%;">Position</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>1</td><td>Shri. P G R Sindhia</td><td>State Chief Commissioner, BSG, Karnataka</td><td>Jamborette Chief and Chairman</td></tr>
                                <tr><td>2</td><td>Shri. Gajanna B Mannikeri</td><td>District Chief Commissioner, Belagavi</td><td>Secretary General Jamborette and Convener</td></tr>
                                <tr><td>3</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>4</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>5</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>6</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>7</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>8</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>9</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>10</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>11</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>12</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>13</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>14</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>15</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>16</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>17</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>18</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>19</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>20</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>21</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>22</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>23</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>24</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>25</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>26</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>27</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>28</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>29</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>30</td><td></td><td></td><td>Treasurer, Jamborette</td></tr>
                                <tr><td>31</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>32</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>33</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>34</td><td></td><td></td><td>Jt. Secretary General(S), Jamborette</td></tr>
                                <tr><td>35</td><td></td><td></td><td>Jt. Secretary General(G), Jamborette</td></tr>
                                <tr><td>36</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>37</td><td></td><td></td><td>Jamborette Organiser</td></tr>
                                <tr><td>38</td><td></td><td></td><td>Jamborette Secretary</td></tr>
                                <tr><td>39</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>40</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>41</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>42</td><td></td><td></td><td>Member</td></tr>
                                <tr><td>43</td><td></td><td></td><td>Member</td></tr>
                            </tbody>
                        </table>-->
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <div class="table-responsive">
                        <table class="table table-bordered" style="width:100%;">
                            <thead>
                                <th style="text-align:center; background-color:#265fb9; color:white;" colspan="2">DETAIL INFORMATION OF THE JAMBORETTE</th>
                                <tr>
                                    <th style="width:25%;">Information</th>
                                    <th style="width:75%;">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Address of the Jamborette</td>
                                    <td>Phoenix Public School, Honga Village, Belagavi</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>belagaviscouts@gmail.com</td>
                                </tr>
                                <tr>
                                    <td>Address of the Jamborette Office</td>
                                    <td>
                                        The Jamborette Secretary, District Headquarters, Bharat Scouts and Guides Belagavi,  
                                        Near Vaccine Depot, Belagavi
                                    </td>
                                </tr>
                                <tr>
                                    <td>Email (Office)</td>
                                    <td>belagaviscouts@gmail.com</td>
                                </tr>
                                <tr>
                                    <td>How to reach Jamborette</td>
                                    <td>
                                        <strong>Location & Connectivity of the Jamborette Venue:</strong><br>
                                        The Jamborette venue is conveniently located with access to major transportation hubs:<br>
                                        • Railway Access: Approximately 20-25 Km from Belagavi Railway Station.<br>
                                        • Bus Access: Approximately 20-25 Km from Belagavi KSRTC Bus Terminal.<br>
                                        <strong>24X7 Transportation Information Centres:</strong><br>
                                        To facilitate smooth travel for all participants, Transportation Information Centers will operate round the clock at key locations like Belagavi Railway Station and Belagavi KSRTC Bus Stand.
                                    </td>
                                </tr>
                                <tr>
                                    <td>Arrival & Departure</td>
                                    <td>
                                        <strong>Reporting:</strong> All Contingents are requested to report at the Jamborette site by latest 8 PM on 26 December 2025.<br>
                                        <strong>Departure:</strong> Contingents will be formally relieved and permitted to depart from the Jamborette site on the afternoon of 1 January 2026 after the Flags are lowered.
                                    </td>
                                </tr>
                                <tr>
                                    <td>Passes and Permission</td>
                                    <td>
                                        An Identity card or Pass is mandatory for everyone in the Jamborette. Scouts, Guides, Rovers, and Rangers will not be permitted to leave the Jamborette area.  
                                        However, members of the contingent Management Team may, with the permission of the Contingent Leader, obtain passes from the security counter for local work outside the Jamborette area.  
                                        All supporting staff will be issued identity cards to facilitate their movement within the Jamborette area.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold;text-align:left;">Day Visitors</p>
                    <p>Visitors are warmly welcomed to attend the Jamborette, subject to prior approval from the Jamborette Secretary. One of the core objectives of the Jamborette is to provide a platform to showcase our activities, discipline, and the unique lifestyle within the camp. As we anticipate a significant number of visitors during various events, including interest from the general public, it is essential to maintain a structured and secure visit process.</p>
                    <p>All visitors must be introduced by a registered Bharat Scouts and Guides officer through the prescribed form. This process is mandatory to ensure that each visitor receives an official Visitor Pass.</p>
                    
               </div> 
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_21.webp" style="border-radius:10px; width:100%;">
               </div> 
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                   <p>School students from nearby towns, and surrounding areas, will be permitted to visit the Jamborette from 28th to 30th December, 2025 between 9:00 A.M. and 5:00 P.M. Day visitors are not permitted to stay in the Jamborette site. The list of visiting students and accompanying teachers, along with their visit schedule, must be submitted to the Jamborette Secretary in advance. Visitor passes will be issued upon receipt of the following details:</p>
                    <p>Full name of students and teachers</p>
                    <p>• Name, email address, and phone number of the school Principal</p>
                    <p>• Contact details of accompanying teachers</p>
                    <p>To ensure a smooth and enriching experience for all, Scouts and Guides from each contingent will be trained to guide and inform visitors about the ongoing activities and programs. Additionally, volunteers will be stationed at the Reception Centre, which will be efficiently managed by the host District, to facilitate visitor interactions and provide necessary assistance.</p>
                    <p>Security and hospitality will go hand-in-hand to ensure that every visitor leaves with a positive and inspiring impression of the Jamborette.</p>
               </div> 
            </div>
             <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_6.webp" style="border-radius:10px; width:100%;">
               </div> 
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                   <p style="font-weight:bold;text-align:center;">8.Composition of District Contingents</p>
                    <p style="font-weight:bold;text-align:left;">Each participating district contingent shall comprise of the following</p>
                    <p>1. Contingent Leader– One for Scout Wing, One for Guide Wing.</p>
                    <p><b>Jamborette Duties of the Contingent Leaders:</b></p>
                    <p>• Lead the contingent to the Jamborette and ensure all members are registered well in advance using the format provided by the State Headquarters.</p>
                    <p>• Be fully responsible for maintaining discipline, punctuality, and orderliness within the contingent.</p>
                    <p>• Be constantly available with the contingent, motivating and encouraging each member to </p>
               </div> 
            </div>
             <div class="col-lg-12">
                <div class="about_us_left">
                    <p>participate in all Jamborette activities, ensuring they are dressed in correct and complete uniform, or as suggested.</p>
                    <p>• Delegate responsibilities among the Scouters and Guiders, utilizing their expertise to benefit the contingent.</p>
                    <p>• Take personal responsibility during morning inspections, ensuring proper attention to gadgets, gateways, and cleanliness across the camp.</p>
                    <p>• Arrange for the security of members' belongings, ensuring round-the-clock vigilance.</p>
                    <p>• Provide assistance to the Sub-Camp Chief in all possible ways.</p>
                    <p>• Ensure that all contingent members follow the daily routine and actively engage in all scheduled activities.</p>
                    <p>• Attend daily Contingent Leaders’ Meetings and pass on the relevant information to the contingent members for prompt action.</p>
                    <p>• Obtain a Clearance Certificate from the Sub-Camp Chief before departure.</p>
                    <p>• Ensure the contingent follows all instructions provided by the Jamborette Authorities.</p>
                    <p>• Enforce the correct and complete wearing of the uniform, promoting pride and discipline.</p>
                    <p>• When in mufti, ensure that members wear their District/Jamborette scarf or ID card for easy identification.</p>
                    <p>• Create opportunities for contingent members to interact with other Districts, exchanging ideas, experiences, skills to enhance learning and camaraderie</p>
                    <p>By fulfilling these responsibilities, the Contingent Leaders will play a vital role in ensuring the success and smooth operation of the Jamborette while fostering a spirit of unity, learning, and leadership among the participants.</p>
                    
               </div> 
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p>2. Deputy Contingent Leader — One for the Scout Wing, One for the Guide Wing.</p>
                    <p><b>Jamborette Duties of the Deputy Contingent Leaders:</b></p>
                    <p>• Assist the Contingent Leader in carrying out their duties and responsibilities.</p>
                    <p>• Assume full responsibility for the contingent in the absence of the Contingent Leader.</p>
                    <p>• Report directly to the Contingent Leader, ensuring smooth communication and coordination within the contingent.</p>
                    <p>• The Deputy Contingent Leaders will play a key role in supporting leadership and ensuring the continued success of the contingent’s activities, fostering teamwork and discipline.</p>
                    
               </div> 
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_7.webp" style="border-radius:10px; width:100%;">
               </div> 
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p>2. Deputy Contingent Leader — One for the Scout Wing, One for the Guide Wing.</p>
                    <p><b>Jamborette Duties of the Deputy Contingent Leaders:</b></p>
                    <p>• Assist the Contingent Leader in carrying out their duties and responsibilities.</p>
                    <p>• Assume full responsibility for the contingent in the absence of the Contingent Leader.</p>
                    <p>• Report directly to the Contingent Leader, ensuring smooth communication and coordination within the contingent.</p>
                    <p>• The Deputy Contingent Leaders will play a key role in supporting leadership and ensuring the continued success of the contingent’s activities, fostering teamwork and discipline.</p>
                    <p>3.Quarter Master — One for the Scout Wing, One for the Guide Wing.</p>
                    <p><b>Jamborette Duties of the Quarter Master:</b></p>
                    <p>• Be responsible for all material requirements of the Jamborette, ensuring that all necessary resources are available.</p>
                    <p>• Oversee the setup of the Food Distribution for the District Contingent during the Jamborette.</p>
                    <p>• Ensure the timely serving of meals to all participants</p>
                    <p>• Maintain the highest standards of hygiene in the kitchen dinning Area of the districts</p>
                    <p>• Handle the purchase of all necessary items to the contingent</p>
               </div> 
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_8.webp" style="border-radius:10px; width:100%;">
               </div> 
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p>4.Deputy Quarter Master — One for the Scout Wing, One for the Guide Wing.</p>
                    <p><b>Jamborette Duties of the Deputy Quarter Master:</b></p>
                    <p>• Assist the Quarter Master in performing their duties and responsibilities.</p>
                    <p>• Assume the duties of the Quarter Master in their absence or as directed by the Quarter Master.</p>
                    <p>• Report directly to the Quarter Master, ensuring effective communication and coordination.</p>
                    <p>The Quarter Master and Deputy Quarter Master play a crucial role in ensuring the smooth operation of the Food Distribution, and maintaining the health and well-being of all participants during the Jamborette.</p>
               </div> 
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p>5.Activity Leader— One for Scout Wing, One for Guide Wing </p>
                    <p>Responsible for timely participation of District Contingent as per schedule and location.</p>
                    <p>• Jamborette Duties of the Activity Leaders:</p>
                    <p>• Shall ensure preparation of contingent participation in terms of selection, event briefing and any other preparation that may be required.</p>
                    <p>• May identify leaders for each activity from among the Scouts/ Guides giving them an opportunity to shoulder the responsibility.</p>
                    <p>• Shall report to the contingent leader providing a daily brief on participation and outcomes</p>
                    <p>6.Transport In-Charge — One for the Scout Wing, One for the Guide Wing.</p>
                    <p><b>Jamborette Duties of the Transport In-Charge:</b></p>
                    <p>Be responsible for all communication and arrangements related to the transportation of the participating contingents, ensuring smooth and timely travel logistics throughout the event.</p>
               </div> 
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                     <p style="font-weight:bold; text-align:center;">10. Requirement for Jamborette</p>
               </div> 
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold;">1. Personal Kit</p>
                    <p>Each member of the contingent shall carry the following:</p>
                    <p>• 2 sets of correct and complete Uniform as per A.P.R.O. Part-II / III.</p>
                    <p>• Comfortable Shoes</p>
                    <p>• Sleeping Bag / Warm Bedding</p>
                    <p>• Change of clothes, Night Wear, Warm Clothing</p>
                    <p>• Personal Requisites</p>
                    <p>• Torch with batteries</p>
                    <p>• Pen, Book / Diary</p>
                    <p>• Umbrella, Rain-Coat</p>
                    <p>• Water Bottle</p>
                    <p>• Steel Tiffin Box (Small)</p>
                    <p>• Toilet Requisites, Sanitizer and Masks</p>
                    <p>• Compass</p>
                    <p>• Personal medication</p>
                    <p>• Badges, Patches and other souvenir items for swapping</p>
            
                    <p style="font-weight:bold;">2. Patrol Kit</p>
                    <p>The following materials are essential for each patrol:</p>
                    <p>• Two buckets</p>
                    <p>• Durries</p>
                    <p>• Ground sheet</p>
                    <p>• Utensils</p>
                    <p>• Camp gear</p>
                    <p>• Tools</p>
                    <p>• Gadget materials</p>
                    <p>• First-aid box</p>
                    <p>• Kettle</p>
                    <p>• Serving utensils</p>
                    <p>• Patrol flag</p>
                    <p>• Musical instruments, etc.</p>
            
                    <p style="font-weight:bold;">3. Contingent Kit</p>
                    <p>The following materials are essential for each Contingent:</p>
                    <p>• Color Party Materials</p>
                    <p>• Materials for all the Competitions</p>
                    <p>• District Flags – 2</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                     <img src="assets/img/belagavi_jumborette_9.webp" style="border-radius:10px; width:100%;">
               </div> 
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                     <p style="font-weight:bold;">4. Central Cafeteria</p>
                    <p>
                        There will be a Central Cafeteria for Jamborette identified staff, guests, all District contingents,
                        and Service Rovers and Rangers. Food coupons will be issued at the time of registration.
                        The food will be served from Breakfast on 26th December 2025 to Lunch on 1st January 2026.
                    </p>
               </div> 
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                     <img src="assets/img/belagavi_jumborette_10.webp" style="border-radius:10px; width:100%;">
               </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                     <p style="font-weight:bold;">5. Registration & Allotment</p>
                    <p>
                        Participant registration for each District shall be done in advance based on the information
                        provided by the State Headquarters through a prescribed Circular with individual verified BSG UID.
                        Online registration must be completed by the District Association along with the fees,
                        no later than <b>15th December 2025</b>.
                    </p>
                    <p>
                        Accommodation allotment will be processed through a computerized system based on the quota
                        allocated for each contingent. Submission of the Contingent Registration Form before
                        15th December 2025 is mandatory.
                    </p>
                    <p>
                        Upon arrival at the Jamborette Ground, contingents will receive their Souvenir Kits from the
                        
                    </p>
               </div> 
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p>host Belagavi District Association of Bharat Scouts and Guides to avoid long waiting time.</p>
                    <p style="font-weight:bold;">No Spot Registrations and Extra Quota will be Allowed.</p>
                     <p style="font-weight:bold;">6. No Single Use Plastic</p>
                    <p>
                        Please refrain from using single-use plastic items such as carry bags, plastic spoons, plates,
                        bottles, etc. Kindly bring reusable items like steel plates, steel tumblers, steel spoons,
                        jute bags, and paper bags to support the <b>No Single Use Plastic</b> initiative.
                    </p>
            
                    <p style="font-weight:bold;">7. Kitchen Facilities</p>
                    <p>
                        There will be a Centralised Kitchen. Districts celebrating District Days should manage
                        their own cooking arrangements along with equipment, water, and lighting facilities.
                        Districts are requested <b>not to disturb the Central Kitchen</b> during District Day celebrations.
                    </p>
            
                    <p style="font-weight:bold;">8. Advance Party</p>
                    <p>
                        Sending a responsible Advance Party will be helpful for collecting information and completing
                        registration procedures. The Advance Party should arrive at least two days earlier and
                        contact the Jamborette Office preferably on <b>24th December 2025</b>.
                    </p>
            
                    <p style="font-weight:bold;">9. Sightseeing</p>
                    <p>
                        A dedicated Sightseeing Office will be set up by the Belagavi District Bharat Scouts and Guides
                        at the Jamborette site. Contingents may register for sightseeing programs at their own cost.
                        Sightseeing for State Contingents will be permitted only before or after the Jamborette.
                        Further details will be provided by the host District.
                    </p>
               </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold; text-align:center;">11. Facilities at the Jamborette Site</p>
            
                    <p><b>1. Bank with ATM</b></p>
            
                    <p><b>2. Post Office and Telephone Services</b></p>
            
                    <p><b>3. BSG Karnataka Scout Shop</b></p>
                    <p>
                        The Equipment Department of The Bharat Scouts and Guides, State Headquarters,
                        will remain open 24x7 to facilitate Jamborette participants with Scout/Guide peripherals,
                        literature, badges, gift items, and other attractions.
                    </p>
            
                    <p><b>4. Water</b></p>
                    <p>
                        R.O. drinking water facilities are being set up at the Jamborette site and will be made
                        available sufficiently to all participants. Contingents are requested to educate
                        participants not to waste water.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_13.webp" style="border-radius:10px; width:100%;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p><b>5. Sanitation</b></p>
                    <p>
                        Sufficient toilets will be installed, along with separate bathrooms for males and females.
                        These facilities will be regularly maintained for hygiene. The cooperation of participants
                        is essential in maintaining cleanliness and hygiene.
                    </p>
            
                    <p><b>6. Fire Safety</b></p>
                    <p>
                        The Fire Department will deploy fire tenders at the Jamborette site.
                        Designated assembly points will be clearly marked, and fire tenders will be stationed
                        at key locations to ensure safety in case of emergencies.
                    </p>
            
                    <p><b>7. Health Safety</b></p>
                    <p>
                        Hospitals will be set up in the Jamborette city. A team of qualified doctors and nurses
                        will be available 24x7. First-aid booths will be located in key areas including
                        Sub-Camps and activity zones.
                    </p>
                    <p>
                        All State contingents are requested to bring their own first-aid kits.
                        Ambulance and emergency rescue teams will be available round the clock.
                    </p>
                </div>
            </div>
             <div class="col-lg-4">
            <div class="about_us_left">
                <img src="assets/img/belagavi_jumborette_11.webp" style="border-radius:10px; width:100%;">
            </div>
        </div> 
             <div class="col-lg-8">
            <div class="about_us_left">
                <p><b>8. Lost and Found</b></p>
                    <p>
                        Lost and found articles must be reported through the Contingent Leaders to the
                        Information Office of the Jamborette. Any found items should be deposited at the
                        Lost and Found Centre.
                    </p>
            
                    <p><b>9. Jamborette Patrika</b></p>
                    <p>
                        The Jamborette Patrika will be published daily in two languages — Kannada and English —
                        and will be available to all participants at a nominal cost.
                    </p>
            </div>
        </div>  
        <div class="col-lg-12">
            <div class="about_us_left">
                <p><b>10. Jamborette Security</b></p>
                    <p>
                        The Jamborette site will be secured with CCTV cameras and a central monitoring station.
                        However, the security of personal belongings and valuables is the responsibility of the
                        participants and their Contingent Leaders.
                    </p>
                    <p>
                        Contingents are advised to deploy security personnel by rotation.
                        Participants are requested to paste or tag address slips on their luggage as follows:
                    </p>
                    <p>
                        Name of the Participant(s): …………………………………………<br>
                        BSG UID No: ……………………… Mobile No: ………………………<br>
                        Name of the Group: …………………………………………<br>
                        District: …………… Division: ………… Pin Code: ……………
                    </p>
            
                    <p><b>11. Activities</b></p>
                    <p>
                        The 29th State Jamborette will feature a wide range of activities based on
                        physical, mental, skill development, and fun-filled experiences.
                    </p>
            
                    <p><b>12. Inaugural and Closing Ceremonies</b></p>
                    <p>
                        Rehearsals for the Inaugural Function are scheduled on <b>27th December 2025 at 2:00 PM</b>.
                        A selected band party will perform during the inaugural ceremony.
                    </p>
                    <p>
                        The Closing Ceremony, including the Grand Campfire, will feature performances
                        selected from those showcased during the Jamborette.
                    </p>
            
                    <p><b>Composition of the March-past Platoon:</b></p>
                    <p>• Placard Holder (S/G) – 1</p>
                    <p>• Colour Party – 5</p>
                    <p>• Leader (S)/(G) – 1</p>
                    <p>• Scouts – 24</p>
                    <p>• Guides – 24</p>
                    <p style="font-weight:bold;">TOTAL – 54</p>
            </div>
        </div> 
            <div class="col-lg-12">
            <div class="about_us_left">
                <p style="font-weight:bold; text-align:center;">12. Segmentation of Activities at Sub-Camp Wise Level</p>
            </div>
        </div>  
        <div class="row">
        <div class="col-lg-4">
            <div class="about_us_left">
               <p>1.Sub-Camp Wise Activities</p>
               <p>•	B.P. Six / Yoga</p>
               <p>•	Flag Ceremony</p>
               <p>•	Campfire</p>
               <p>•	Meeting of Unit Leaders</p>
               <p>•	Inspection</p>
               <p>•	CD Activity</p>
               <p>•	Camp Craft</p>
               <p>•	State Gate</p>
               <p>•	Scout/Guide skills</p>
               <p>•	Pioneering Project </p>
               <p>•	March-Past</p>
               <p>•	Band</p>
               <p>•	Patrol-in-Council</p>
               <p>•	Campfire</p>
            </div>
        </div> 
            <div class="col-lg-4">
                <div class="about_us_right">
                   <p>2.Joint Group Activities – Both Wings</p>
                   <p>•	Camp Fire</p>
                   <p>•	Colour Party</p>
                   <p>•	District Exhibition</p>
                   <p>•	Camp Craft</p>
                   <p>•	Youth Forum</p>
                   <p>•	Quiz</p>
                   <p>•	Physical Display</p>
                   <p>•	Pageant Show</p>
                   <p>•	Food Plaza</p>
                   <p>•	Folk Festival</p>
                   <p>•	Ethnic Fashion Show (Traditional)</p>
                   <p>•	Band</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_right">
                   <p>3.Individual Activities</p>
                   <p>•	Adventure based Activities</p>
                   <p>•	Intellectual based Activities (Fun Bases )</p>
                   <p>•	Skill and Service-Oriented Activities ( Scout Skillo)</p>
                   <p>•	Integration Game</p>
                   <p>•	Global Development Village (WOSM & WAGGGS Initiatives)</p>
                   <p>•	Hike</p>
                </div>
            </div> 
        </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
        
                        <p style="font-weight:bold; text-align:center;">13. Details of Activities (How To Do It)</p>
        
                        <p style="font-weight:bold;">1. Individual Activities</p>
                        <p>
                            A list of individual activities will be provided in the Jamborette Handbook, which will be
                            distributed at the time of contingent registration at the Jamborette Ground. Please ensure
                            that every Scout/Guide is given the opportunity to participate and earn an award.
                        </p>
                        <p>
                            Additionally, do not forget to equip each Scout/Guide with a backpack, rucksack, water bottle,
                            torch, Scout knife, rope, and other essential items. For the hike, participants must carry
                            a packed lunch.
                        </p>
        
                        <p style="font-weight:bold;">2. Group Activities – Wing-wise</p>
                        <p>
                            These activities will be carried out in the Sub-Camp Area and Arena.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about_us_left">
                         <img src="assets/img/belagavi_jumborette_12.webp" style="border-radius:10px; width:100%;">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="about_us_left">
                          <p style="font-weight:bold;">3. Camp Fire</p>
                        <p>
                            Campfire will be judged separately wing-wise based on theme, originality, role, expressions,
                            costumes, makeup, presentation, and instruments/materials used. Adult leaders are not permitted
                            to participate. The minimum number of participants is eight (one patrol).
                        </p>
                        <p>Maximum performance time: <strong>4 minutes</strong>.</p>
        
                        <p style="font-weight:bold;">4. Camp Craft</p>
                        <p>
                            A daily morning camp inspection will be conducted by the Sub-Camp Chief. The inspection will
                            assess uniform and turnout, tent layout, gadgets and pits, decoration, and cleanliness of
                            the Sub-Camp.
                        </p>
        
                        <p style="font-weight:bold;">5. District Gate</p>
                        <p>
                            Each District shall prepare its gate separately wing-wise. The collection of materials is the
                            responsibility of the District. Proportion, beauty, originality, skill, materials used, and
                            special attraction will be judged. Use of metal frames or nut-bolts will disqualify the project.
                        </p>
                        <p>
                            Competition period: <strong>26 December to 29 December 2025</strong><br>
                            Judgement Date: <strong>29 December 2025</strong>
                        </p>
        
                        <p style="font-weight:bold;">6. Scout / Guide Skills</p>
                        <p>• Tent Pitching and Surroundings</p>
                        <p>• Flag Staff Construction</p>
                        <p>• Patrol Cooking</p>
                        <p>
                            Maximum participation: 04 patrols of 08 Scouts and 04 patrols of 08 Guides per state.
                            Time limit: <strong>60 minutes</strong>. Activities will be conducted in the arena.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about_us_left">
                         <img src="assets/img/belagavi_jumborette_14.webp" style="border-radius:10px; width:100%;">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p>
                            Maximum participation: 04 patrols of 08 Scouts and 04 patrols of 08 Guides per state.
                            Time limit: <strong>60 minutes</strong>. Activities will be conducted in the arena.
                        </p>
        
                        <p style="font-weight:bold;">7. Pioneering Project</p>
                        <p>
                            Each District shall prepare one pioneering project. Adult leaders may assist.
                            Judging will be based on usefulness, correctness of knots and lashings, skill,
                            cleanliness, and size.
                        </p>
                        <p>
                            Materials are the responsibility of the District. Jamborette authorities may provide
                            ballies, lathis, and bamboos on rental/sale basis if requested before
                            <strong>20 December 2025</strong>.
                        </p>
        
                        <p style="font-weight:bold;">8. Rangoli</p>
                        <p>
                            One patrol of Guides shall prepare Rangoli at the designated Guide Sub-Camp.
                            Any 
                        </p>
                        <p>Maximum area: <strong>10 ft × 10 ft</strong>.</p>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="about_us_left">
                        <p>materials may be used. Judging will be based on theme, skill, materials, 
                            size, design, and authenticity.</p>
                         <p style="font-weight:bold;">9. March Past</p>
                        <p>
                            Participation: Minimum 14 and maximum 26 members including leader.
                            Adult leaders are not allowed. Platoon will march in threes.
                        </p>
                        <p>
                            Judging criteria: salute, commands, smartness, leadership, uniformity, and marching.
                        </p>
        
                        <p style="font-weight:bold;">10. Band</p>
                        <p>
                            Each District may bring one band party wing-wise or mixed. Bands will be judged separately.
                            Only Scouts/Guides shall perform. Duration: <strong>10–15 minutes</strong>.
                        </p>
                        <p>
                            Minimum participants: 17 &nbsp;|&nbsp; Maximum participants: 32
                        </p>
        
                        <p style="font-weight:bold;">11. Colour Party</p>
                        <p>
                            Each District shall bring one colour party of five members wearing proper Scout/Guide uniform.
                            Judgement will be based on marching, flag handling, uniform, leadership, and smartness.
                        </p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about_us_left">
                        <p style="font-weight:bold;">12. Pageant Show</p>
                        <p>
                            Pageant Show shall depict history, culture, C.D. activities, or projects of the District.
                            Unlimited participants are allowed. Judging will focus on originality, costume, presentation,
                            and liveliness.
                        </p>
        
                        <p style="font-weight:bold;">13. Food Plaza</p>
                        <p>
                            Scouts and Guides will cook and serve traditional dishes of their District and explain
                            preparation methods. Ingredient charts may be displayed.
                        </p>
        
                        <p style="font-weight:bold;">14. Folk Dance</p>
                        <p>
                            A Folk Dance Festival will be held with joint participation. Minimum 16 participants.
                            Duration: <strong>5 minutes</strong>. Adult leaders may assist with music only.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about_us_left">
                        <img src="assets/img/belagavi_jumborette_16.webp" style="border-radius:10px; width:100%;">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="about_us_left">
                         <p style="font-weight:bold;">15. Ethnic Fashion Show</p>
                        <p>
                            Each District shall depute six Scouts and six Guides to showcase traditional attire
                            during New Year celebrations.
                        </p>
        
                        <p style="font-weight:bold;">16. Scout Skillo</p>
                        <p>
                            Scout Skillo includes demonstrations of proficiency badges, handicrafts, art, and skills.
                        </p>
                        <p>• Woggle Making</p>
                        <p>• Pottery Making</p>
                        <p>• Clay Modelling</p>
                        <p>• Paper Cutting</p>
        
                        <p style="font-weight:bold;">17. District Exhibition</p>
                        <p>
                            Exhibits may include culture, community service, handicrafts, collections,
                            scientific models, and Scout/Guide activities.
                        </p>
        
                        <p style="font-weight:bold;">18. Yoga Morning – Fit India Initiative</p>
                        <p>
                            Yoga morning will be conducted on <strong>30 December 2025</strong> in all Sub-Camps
                            under the leadership of the Sub-Camp Chief.
                        </p>
        
                        <p style="font-weight:bold;">19. All Faiths Prayer</p>
                        <p>
                            To be held on <strong>1 January 2026 at 8:00 AM</strong>. Each District shall send
                            two patrols of Scouts and Guides.
                        </p>
        
                        <p style="font-weight:bold;">20. Exchange Corner</p>
                        <p>
                            Participants may exchange badges, woggles, scarves, and memorabilia to promote
                            brotherhood and cultural exchange.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_17.webp" style="border-radius:10px; width:100%;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold;">24. Youth in Action – Patrol-in-Council</p>
                    <p>
                        Opportunity for participants to express their views on the theme
                        <strong>“Viksit Yuva, Viksit Bharat”</strong> will be provided through Patrol-in-Council.
                        Each District shall depute a patrol of Scouts and Guides to participate.
                    </p>
                    <p>The event shall be conducted in three parts:</p>
                    <p>• Patrol discussion on activities to be undertaken in the next one year — <strong>20 minutes</strong></p>
                    <p>• Presentation by Patrol Leader from each District — <strong>1 minute each (Total 60 minutes)</strong></p>
                    <p>• Conclusion with appreciation and conclusive note by the organizing leader</p>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="about_us_left">
                    <p style="font-weight:bold;">26. Youth Forum</p>
                    <p>
                        Each District shall depute <strong>2 Scouts and 2 Guides</strong> to participate in the Youth Forum.
                        A scribe and facilitator will be identified by the forum along with the National Youth Committee.
                    </p>
                    <p>
                        The chairman of the Youth Forum shall chair the discussion. The scribe will record minutes,
                        and the facilitator will assist in ensuring smooth discussion.
                    </p>
                    <p><strong>Topic:</strong> “The Theme of the Jamborette”</p>
                    <p><strong>Duration:</strong> 90 minutes</p>
                    <p>• Assembly & identification of scribe/facilitator — 10 minutes</p>
                    <p>• Introductory game — 20 minutes</p>
                    <p>• Discussion — 40 minutes</p>
                    <p>• Conclusion — 20 minutes</p>
                    <p>
                        The conclusive note and minutes will be submitted to the State Chief Commissioner.
                    </p>
        
                    <p style="font-weight:bold;">29. Jamborette Media Team</p>
                    <p>
                        A Jamborette Media Team will be formed with each District nominating one Rover,
                        Ranger, Scout, or Guide. The team will document daily events and publish them
                        through the Jamborette Patrika.
                    </p>
                    <p>
                        The team will work in coordination with SHQ and DHQ Media Teams to gain hands-on
                        experience in media coverage.
                    </p>
                    <p>
                        Each District is requested to nominate <strong>one Scout and one Guide</strong>.
                    </p>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold;">30. Global Development / World Scout & Guide Village</p>
                    <p>
                        The World Scout & Guide Village aims to connect youth nationwide and globally.
                        Participants will develop physically, intellectually, and socially while contributing
                        to their communities through Sustainable Development Goals (SDGs).
                    </p>
                    <p>
                        Activities include WOSM flagship programs such as Earth Tribe, Dialogue for Peace,
                        Messengers of Peace, Scouts of the World Award, Scouts Go Solar, Ticket-to-Life (TTL),
                        Pragathi Path, and WAGGGS initiatives like Free Being Me, Surf Smart, Her World Her Voice,
                        U-Reporter, Stop the Violence, and Red Pride.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_18.webp" style="border-radius:10px; width:100%;">
                </div>
            </div>
            
            <div class="col-lg-12">
                <div class="about_us_left">
                     <p style="font-weight:bold;">31. Awards and Certificates – Individual Activities</p>
                    <p>
                        A special rubber seal will be provided at each activity base. Upon successful completion,
                        the seal will be marked on the Jamborette Award Card.
                    </p>
                    <p>
                        Cards will be collected by the Sub-Camp Chief and awards distributed through the
                        District Contingent Leader.
                    </p>
        
                    <p style="font-weight:bold;">32. Group Activities</p>
                    <p>• Grade Certificates with Pennants will be awarded for Grades A, B, and C</p>
                    <p>• Highest scoring District in each wing will receive the <strong>State Commissioner’s Shield</strong></p>
        
                    <p style="font-weight:bold;">33. Joint Activities</p>
                    <p>
                        The District securing the highest marks in Joint Group Activities will be awarded
                        the <strong>State Chief Commissioner’s Flag and Shield</strong>.
                    </p>
        
                    <p style="font-weight:bold;">34. Exchange Corner / Swapping</p>
                    <p>
                        An Exchange Corner will be set up for exchanging badges, woggles, scarves, and memorabilia,
                        fostering brotherhood and cultural exchange among participants.
                    </p>
                    <p style="font-weight:bold;">35. Other Attractions of the Jamborette</p>
                    <p><strong>Exhibition:</strong> Government and other agencies will organize exhibitions highlighting educational values.</p>
                    <p><strong>Belagavi Night:</strong> Traditional culture of Uttar Pradesh will be presented on <strong>27 December 2025</strong>.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about_us_left">
                    <img src="assets/img/belagavi_jumborette_20.webp" style="border-radius:10px; width:100%;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="about_us_left">
                    <p style="font-weight:bold;">36. Additional Points to be Looked Into</p>
                    <p>• Proper use and cleanliness of sanitary blocks</p>
                    <p>• Avoid wastage of water</p>
                    <p>• Fire safety precautions in tents</p>
                    <p>• Scout/Guide equipment sale available</p>
                    <p>• Restricted visits to other Sub-Camps</p>
                    <p>• Careful maintenance of tents</p>
                    <p>• Proper drainage and sanitation</p>
                    <p>• Outpass only for emergencies through proper channel</p>
                    <p>• Return journey reservations to be made in advance</p>
                    <p>• Report outsiders to authorities</p>
                    <p>• Carry masks and hand sanitizer; use masks during gatherings</p>
                </div>
            </div>
            </div>
        </div>
    </section>
    
     <!-- ✅ Modern Gallery with Zoom & Navigation -->
    <section id="about_us_top" class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;"><p>&nbsp;</p>
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">29th State Jumborette</h2>
                    </div>
                </div>

                <div class="d-flex justify-content-center flex-wrap glightbox-gallery">
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/belagavi_jumborette_22.webp" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/belagavi_jumborette_22.webp" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/belagavi_jumborette_23.webp" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/belagavi_jumborette_23.webp" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/belagavi_jumborette_24.webp" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/belagavi_jumborette_24.webp" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/belagavi_jumborette_25.webp" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/belagavi_jumborette_25.webp" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/belagavi_jumborette_26.webp" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/belagavi_jumborette_26.webp" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 p-2">
                        <a href="assets/img/belagavi_jumborette_5.webp" class="glightbox" data-gallery="gallery" >
                            <img src="assets/img/belagavi_jumborette_5.webp" class="img-fluid" alt="Gallery">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="jamboreeModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>List of Jamborettes Held in Karnataka State</h2>
                <table class="table table-bordered" style="width:100%;">
                  <thead>
                        <tr><th style="text-align:center; background-color:#265fb9; color:white;" colspan="4">List of Jamborettes Held in Karnataka State</th>
                        </tr><tr>
                            <th style="width:5%;">Sl. No</th>
                            <th style="width:5%;">Place</th>
                            <th style="width:5%;">Period</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td>Chickmagalur</td><td>28 April to 6 May 1918</td></tr>
                        <tr><td>2</td><td>Bangarpet (Kolar)</td><td>27 to 31 December 1920</td></tr>
                        <tr><td>3</td><td>Nandi (Kolar)</td><td>30 Dec to 2 Jan 1922</td></tr>
                        <tr><td>4</td><td>Shimoga</td><td>18 to 21 April 1926</td></tr>
                        <tr><td>5</td><td>Tumkur</td><td>15 to 20 April 1929</td></tr>
                        <tr><td>6</td><td>Mysore</td><td>15 to 18 May 1931</td></tr>
                        <tr><td>7</td><td>Hassan</td><td>09 to 14 May 1933</td></tr>
                        <tr><td>8</td><td>Chitradurga</td><td>12 to 15 August 1938</td></tr>
                        <tr><td>9</td><td>Bangalore</td><td>24 to 28 December 1940</td></tr>
                        <tr><td>10</td><td>Tumkur</td><td>09 to 11 May 1956</td></tr>
                        <tr><td>11</td><td>Doddaballapur (Bangalore)</td><td>12 to 16 May 1967</td></tr>
                        <tr><td>12</td><td>Mercara (Kodagu)</td><td>08 to 12 May 1970</td></tr>
                        <tr><td>13</td><td>Hubli – Dharwad</td><td>09 to 14 December 1972</td></tr>
                        <tr><td>14</td><td>Sandur (Bellary)</td><td>18 to 23 October 1975</td></tr>
                        <tr><td>15</td><td>Sakleshpur (Hassan)</td><td>27 Dec 1977 to 2 Jan 1978</td></tr>
                        <tr><td>16</td><td>Kumta (Uttara Kannada)</td><td>17 to 23 January 1980</td></tr>
                        <tr><td>17</td><td>Raichur</td><td>03 to 09 January 1982</td></tr>
                        <tr><td>18</td><td>Mysore</td><td>23 to 28 January 1985</td></tr>
                        <tr><td>19</td><td>Shimoga</td><td>07 to 14 December 1987</td></tr>
                        <tr><td>20</td><td>Suratkal (Dakshina Kannada)</td><td>26 to 31 December 1990</td></tr>
                        <tr><td>21</td><td>K.G.F. (Kolar)</td><td>16 to 22 January 1993</td></tr>
                        <tr><td>22</td><td>Bidar</td><td>22 to 28 January 1995</td></tr>
                        <tr><td>23</td><td>Tumkur</td><td>04 to 10 January 1997</td></tr>
                        <tr><td>24</td><td>Belgaum</td><td>04 to 10 January 2001</td></tr>
                        <tr><td>25</td><td>Davanagere</td><td>02 to 08 January 2006</td></tr>
                        <tr><td>26</td><td>Bangalore South</td><td>06 to 12 January 2011</td></tr>
                        <tr><td>27</td><td>STC Doddaballapur (SHQ)</td><td>17 to 23 January 2015</td></tr>
                        <tr><td>28</td><td>STC Doddaballapur (Bangalore North)</td><td>28 Dec 2019 to 02 Jan 2020</td></tr>
                        <tr><td>29</td><td>Phonix Public School, Belagavi</td><td>27 Dec 2025 to 01 Jan 2026</td></tr>
                    </tbody>  
                </table>
        </div>
         
    </div>
    <button class="read-btn btn btn_theme btn_md" onclick="toggleRead()" style="float: right;margin-right: 93px;">Read More</button>
    </div>
    
   
    </div>
    
     </div><br>
   
    <?php include_once "includes/footer.php"; ?>
    
    <!-- Common JS -->
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.bundle.js"></script>
    <script src="assets/js/jquery.meanmenu.js"></script>
    <script src="assets/js/nouislider.min.js"></script>
    <script src="assets/js/wNumb.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/add-form.js"></script>
    <script src="assets/js/form-dropdown.js"></script>

    <!-- ✅ GLightbox JS -->
  <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    /* GLightbox */
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        zoomable: true,
        openEffect: 'zoom',
        closeEffect: 'fade',
        slideEffect: 'slide'
    });

    /* Hide read more content when page loads */
    var content = document.getElementById("moreContent");
    if(content){
        content.style.display = "none";
    }

});

/* Modal open */
function openModal() {
    document.getElementById("jamboreeModal").style.display = "block";
}

/* Modal close */
function closeModal() {
    document.getElementById("jamboreeModal").style.display = "none";
}

/* Close modal when clicking outside */
window.addEventListener("click", function(event) {
    var modal = document.getElementById("jamboreeModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
});

/* Read More Toggle */
function toggleRead(){

    var content = document.getElementById("moreContent");
    var btn = document.querySelector(".read-btn");

    if(content.style.display === "none"){
        content.style.display = "block";
        btn.innerHTML = "Read Less";
    } else {
        content.style.display = "none";
        btn.innerHTML = "Read More";
    }

}

</script>
</body>
</html>
