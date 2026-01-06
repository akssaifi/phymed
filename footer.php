<!-- Start Footer Area -->
<footer class="footer-area pt-100 pb-70 notranslate">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="single-footer-widget">
                    <a href="index.html" class="logo">
                        <img src="images/<?php echo isset($admin["logo"]) ? $admin["logo"] : ""; ?>" alt="Image">
                    </a>



                    <ul class="social-icon">
                        <li>
                            <span>Follow Us:</span>
                        </li>

                        <?php if (!empty($admin["facebook"])) { ?> <li><a href="<?php echo $admin["facebook"] ?>" data-bg-color="#3B5998"><i class="bx bxl-facebook"></i></a></li>
                        <?php } ?>

                        <?php if (!empty($admin["insta"])) { ?> <li><a href="<?php echo $admin["insta"] ?>" data-bg-color="#02B0E8"><i class="bx bxl-instagram"></i></a></li><?php } ?>

                        <?php if (!empty($admin["youtube"])) { ?> <li><a href="<?php echo $admin["youtube"] ?>" data-bg-color="#C22E2A"><i class="bx bxl-youtube"></i></a></li><?php } ?>

                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-footer-widget">
                    <h3>Contact Us</h3>

                    <ul class="address">
                        <li class="location">
                            <i class="bx bx-location-plus"></i>
                            <?php echo isset($admin["address"]) ? $admin["address"] : ""; ?>
                        </li>
                        <li>
                            <i class="bx bx-envelope"></i>
                            <a href="mailto:<?php echo isset($admin["email2"]) ? $admin["email2"] : ""; ?>"><?php echo isset($admin["email2"]) ? $admin["email2"] : ""; ?></a>
                        </li>
                        <li>
                            <i class="bx bx-phone"></i>
                            <a href="tel:<?php echo isset($admin["phone"]) ? $admin["phone"] : ""; ?>"><?php echo isset($admin["phone"]) ? $admin["phone"] : ""; ?></a>

                            <a href="tel:<?php echo isset($admin["phone2"]) ? $admin["phone2"] : ""; ?>"><?php echo isset($admin["phone2"]) ? $admin["phone2"] : ""; ?></a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-footer-widget">
                    <h3>Quick Links</h3>

                    <ul class="import-link">
                        <li>
                            <a href="index.php" class="nav-link">Home</a>
                        </li>
                        <li>
                            <a href="about-us.php" class="nav-link">About Us</a>
                        </li>
                        <li>
                            <a href="physiotherapy.php" class="nav-link">Physiotherapy</a>
                        </li>
                        <li>
                            <a href="postures.php" class="nav-link">Body Postures</a>
                        </li>
                        <li>
                            <a href="badpostures.php" class="nav-link">Bad Postures</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-footer-widget">

                    <div class="fb-page" data-href="https://www.facebook.com/Saifiphysio" data-tabs="timeline" data-width="" data-height="350" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                        <blockquote cite="https://www.facebook.com/Saifiphysio" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/Saifiphysio">Dr Saifi&#039;s physiotherapy center</a></blockquote>
                    </div>

                </div>
            </div>
        </div>
    </div>
</footer>
<!-- End Footer Area -->

<!-- Start Copy Right Area -->
<div class="copy-right-area notranslate">
    <div class="container">
        <p>
            Copyright @ <?php echo date("Y"); ?> Dr Saifi's Physiotherapy centre.All Rights Reserved. Designed By
            <a href="https://officialsolutions.in/" target="_blank">Official Solutions</a>
        </p>
    </div>
</div>
<!-- End Copy Right Area -->

<!-- Start Go Top Area -->
<div class="go-top">
    <i class="bx bx-chevrons-up"></i>
    <i class="bx bx-chevrons-up"></i>
</div>
<!-- End Go Top Area -->


<!-- Jquery Min JS -->
<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<!-- Bootstrap Bundle Min JS -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<!-- Meanmenu Min JS -->
<script src="assets/js/meanmenu.min.js"></script>
<!-- Owl Carousel Min JS -->
<script src="assets/js/owl.carousel.min.js"></script>
<!-- Wow Min JS -->
<script src="assets/js/wow.min.js"></script>
<!-- Nice Select Min JS -->
<script src="assets/js/nice-select.min.js"></script>
<!-- Magnific Popup Min JS -->
<script src="assets/js/magnific-popup.min.js"></script>
<!-- Mixitup Min JS -->
<script src="assets/js/mixitup.min.js"></script>
<!-- Datepicker Min JS -->
<script src="assets/js/bootstrap-datepicker.min.js"></script>
<!-- Form Validator Min JS -->
<script src="assets/js/form-validator.min.js"></script>
<!-- Contact JS -->
<script src="assets/js/contact-form-script.js"></script>
<!-- Ajaxchimp Min JS -->
<script src="assets/js/ajaxchimp.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/custom.js"></script>
</body>



</html>