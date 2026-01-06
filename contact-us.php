<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-8">
	<div class="container">
		<div class="page-title-content">
			<h2>Contact Us</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>

				<li class="active">Contact Us</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Page Title Area -->

<!-- Start Contact Info Area -->
<section class="contact-info-area pt-100 pb-70">
	<div class="container">
		<div class="section-title">
			<h2>Contact Us, We Are Here to Help You</h2>

		</div>
		<div class="row">

			<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
				<div class="single-contact-info">
					<i class="bx bx-phone-call"></i>

					<a href="tel:<?php echo isset($admin["phone"]) ? $admin["phone"] : ""; ?>"><?php echo isset($admin["phone"]) ? $admin["phone"] : ""; ?></a>

					<a href="tel:<?php echo isset($admin["phone2"]) ? $admin["phone2"] : ""; ?>"><?php echo isset($admin["phone2"]) ? $admin["phone2"] : ""; ?></a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="single-contact-info">
					<i class="bx bx-envelope"></i>

					<a href="mailto:<?php echo isset($admin["email2"]) ? $admin["email2"] : ""; ?>"><?php echo isset($admin["email2"]) ? $admin["email2"] : ""; ?></a>


				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="single-contact-info">
					<i class="bx bx-location-plus"></i>

					<p><?php echo isset($admin["address"]) ? $admin["address"] : ""; ?></p>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- End Contact Info Area -->

<!-- Start Contact Area -->
<section class="main-contact-area pb-100">
	<div class="container">
		<div class="section-title">
			<h2>Write Us</h2>
		</div>

		<form id="contactForm">
			<div class="row">
				<div class="col-lg-6 col-sm-6">
					<div class="form-group">
						<label>Your Name</label>
						<input type="text" name="name" id="name" class="form-control" required data-error="Please enter your name">
						<div class="help-block with-errors"></div>
					</div>
				</div>

				<div class="col-lg-6 col-sm-6">
					<div class="form-group">
						<label>Your Email</label>
						<input type="email" name="email" id="email" class="form-control" required data-error="Please enter your email">
						<div class="help-block with-errors"></div>
					</div>
				</div>

				<div class="col-lg-6 col-sm-6">
					<div class="form-group">
						<label>Your Phone</label>
						<input type="text" name="phone_number" id="phone_number" required data-error="Please enter your number" class="form-control">
						<div class="help-block with-errors"></div>
					</div>
				</div>

				<div class="col-lg-6 col-sm-6">
					<div class="form-group">
						<label>Subject</label>
						<input type="text" name="msg_subject" id="msg_subject" class="form-control" required data-error="Please enter your subject">
						<div class="help-block with-errors"></div>
					</div>
				</div>

				<div class="col-12">
					<div class="form-group">
						<label>Your Message</label>
						<textarea name="message" class="form-control" id="message" cols="30" rows="8" required data-error="Write your message"></textarea>
						<div class="help-block with-errors"></div>
					</div>
				</div>

				<!-- <div class="col-lg-12 col-md-12">
					<div class="form-group checkboxs">
						<input type="checkbox" id="chb2">
						<p>
							Accept <a href="terms-conditions.html">Terms &amp; Conditions</a> And <a href="privacy-policy.html">Privacy Policy.</a>
						</p>
					</div>
				</div> -->

				<div class="col-lg-12 col-md-12">
					<button type="submit" class="default-btn">
						<span>Send Message</span>
					</button>
					<div id="msgSubmit" class="h3 text-center hidden"></div>
					<div class="clearfix"></div>
				</div>
			</div>
		</form>
	</div>
</section>
<!-- End Contact Area -->

<!-- Start Map Area -->
<div class="map-area">
	<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d6852.514653078009!2d75.177084!3d30.823455000000003!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x37b400331dbb394!2sDr.%20Saifi%20Physiotherapy%20centre%20and%20Dietician!5e0!3m2!1sen!2sin!4v1646909014619!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>
<!-- End Map Area -->
<?php require_once("footer.php"); ?>