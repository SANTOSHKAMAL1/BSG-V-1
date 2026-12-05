<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include_once "includes/head.php"; ?> 
</head>

<body>
    
    <?php include_once "includes/header.php"; ?>
    <!-- Common Banner Area -->
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
    <p>&nbsp;</p>
   <!-- Contact Section -->
    <section class="section_padding">
        <div class="container">
            <div class="row">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <h3 style="font-weight:bold;text-align:left; padding-bottom:10px;">Get in Touch</h3>
                    <form action="send_mail.php" method="POST"><br>
                        <div class="form-row">
                            <div class="form-group">
                                <strong>Your Name</strong>
                                <input type="text" name="name" class="form-control" placeholder="Your Name *" required>
                            </div><br>
                            <div class="form-group">
                                <strong>Your Email</strong>
                                <input type="email" name="email" class="form-control" placeholder="Your Email *" required>
                            </div><br>
                        </div>
                        <div class="form-group">
                            <strong>Subject</strong>
                            <input type="text" name="subject" class="form-control" placeholder="Subject *">
                        </div><br>
                        <div class="form-group">
                            <strong>Your Message</strong>
                            <textarea name="message" class="form-control" rows="5" placeholder="Write Your Message..." required></textarea>
                        </div><br>
                        <button type="submit" class="btn btn-primary mt-2">Send Message</button>
                    </form>
                </div>
                <!-- Contact Info -->
                <div class="col-lg-5">
                    <h3 style="font-weight:bold;text-align:left; padding-bottom:10px;">Contact Information</h3><br>
                    <p><b>Phone:</b><br> +91 8884184240 / 080-22267470</p><p>&nbsp;</p>
                    <p><b>Email:</b><br> info@bsgkarnataka.org</p><p>&nbsp;</p>
                    <p><b>Address:</b><br>The Bharat Scouts and Guides, Karnataka State Headquarters, Shanthigruha, No.39, Palace road, Bengaluru-560001</p><p>&nbsp;</p>
                    <p><b>Office Hours:</b><br>  Monday to Saturday: 10 AM – 5:30 PM<br>
                    Sunday: Closed</p>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div style="margin-top: 20px;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m23!1m12!1m3!1d124411.5704429184!2d77.50185554371036!3d12.980704130196054!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m8!3e6!4m0!4m5!1s0x3bae15d072e436fd%3A0xb639e6179abf73f3!2sGuide%20Wing%2C%20Shanthi%20Gruha%2039%2C%20Palace%20Rd%2C%20Racecourse%2C%20Gandhi%20Nagar%2C%20Bengaluru%2C%20Karnataka%20560001!3m2!1d12.980718399999999!2d77.5843494!5e0!3m2!1sen!2sin!4v1751258498858!5m2!1sen!2sin"
                        width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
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