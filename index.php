<?php require_once("header.php"); ?>

<!-- Start Hero Slider Area -->
<section class="hero-slider-area">
	<div class="hero-slider owl-carousel owl-theme">
		<?php
		$record_banner = $obj->getData("banners");
		if ($record_banner) {
			$srb = 0;
			foreach ($record_banner as $row_banner) {
				$srb++;
		?>
				<div class="hero-slider-item" style="height:400px;background:linear-gradient(90deg, rgb(0 0 0 / 52%), rgb(0 0 0 / 41%)), url(images/<?php echo isset($row_banner["img"]) ? $row_banner["img"] : ""; ?>);background-repeat: no-repeat;background-size: cover;">
					<div class="d-table">
						<div class="d-table-cell">
							<div class="container">
								<div class="hero-slider-content">
									<span style="font-weight: 900;font-size: 25px;"><?php echo isset($row_banner["title"]) ? $row_banner["title"] : ""; ?></span>
									<h2 style="color: white;"><?php echo isset($row_banner["title2"]) ? $row_banner["title2"] : ""; ?></h2>
									<p><?php echo isset($row_banner["title3"]) ? $row_banner["title3"] : ""; ?></p>

									<div class="hero-slider-btn">
										<a href="about-us.php" class="default-btn">
											View More
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
		<?php
			}
		} else {
			echo "";
		} ?>

	</div>
</section>
<!-- End Hero Slider Area -->

<section style="background-color: #eeeeee;" class="expertise-area pt-100 pb-70">
	<div class="container">
		<div class="section-title">
			<h2>Our Features



			</h2>
			<p>We care about you and your health and will do everything we can to ensure your treatment and recovery is successful.</p>
		</div>

		<div class="row">
			<?php
			$record = $obj->getData("features");
			if ($record) {
				$sr = 0;
				foreach ($record as $row) {
					$sr++;
			?>
					<div class="col-lg-4 col-md-6">
						<div class="single-expertise-box">
							<i class="<?php echo $row["icon"]; ?>"></i>
							<h3><?php echo $row["title"]; ?></h3>
							<p><?php echo $row["f_desc"]; ?></p>
						</div>
					</div>
			<?php

				}
			}  ?>

		</div>
	</div>
</section>

<!-- End About Us Area -->
<?php
$where = array(
	"id" => 1,
);
$row_wcu = $obj->selectData("pages", $where);
// print_r($row);
if ($row_wcu) {
?>
	<!-- Start Why Choose Us Area -->
	<section class="why-choose-us-area bg-color ptb-100">
		<div class="container">
			<div class="row align-items-center">
				<div class="offset-1 col-lg-10">
					<div class="why-choose-us-content">
						<span><?php echo $row_wcu["title"]; ?></span>
						<h2><?php echo $row_wcu["title2"]; ?></h2>
						<!-- <h4>If You Get Better Nutrition, You Can Enjoy a Healthy Age</h4> -->
						<p><img style="margin-right: 15px;" src="images/<?php echo $row_wcu["img"]; ?>" alt="" align="left"></p>
						<div style="color: white;"><?php echo $row_wcu["page_desc"]; ?></div>


					</div>
				</div>


			</div>
		</div>
	</section>
	<!-- End Why Choose Us Area -->
<?php
} else {
	echo "";
}
?>

<!-- Start What We Offer Area -->
<section class="what-we-offer-area pt-100 pb-70">
	<div class="container">
		<div class="section-title">
			<!-- <span>Our Services</span> -->
			<h2>Our Services</h2>
		</div>

		<div class="owl-carousel owl-theme what-we-offer-slider">

			<?php
			$record = $obj->getData("services");
			if ($record) {
				$sr = 0;
				foreach ($record as $row) {
					$sr++;
			?>
					<div class="single-expertise">
						<img src="images/<?php echo $row["img"]; ?>" alt="Image">

						<div class="expertise-title">
							<h3><?php echo $row["title"]; ?></h3>
						</div>

						<div class="expertise-content">
							<h3><?php echo $row["title"]; ?></h3>
							<!-- <p></p> -->
						</div>
					</div>
			<?php

				}
			}  ?>


		</div>
	</div>
</section>
<!-- End What We Offer Area -->






<!-- Start Appointment Area -->
<section class="appointment-area">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-6 pl-0">
				<div class="appointment-img"></div>
			</div>

			<div class="col-lg-6">
				<div class="appointment-action ptb-100">
					<h2>Make An Appointment</h2>
					<p>Get In Touch</p>

					<form>
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" id="Name" placeholder="Name">
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<input type="email" class="form-control" id="Email" placeholder="Email">
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" id="Phone" placeholder="Phone">
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group">
									<div class="input-group date" id="datetimepicker">
										<input type="text" class="form-control" id="Date" placeholder="Booking Date">
										<span class="input-group-addon"></span>
										<i class="bx bx-calendar"></i>
									</div>
								</div>
							</div>

							<div class="col-12">
								<div class="form-group">
									<select>
										<option value="1">Type of Service</option>
										<option value="2">Health Service</option>
										<option value="3">Nutrition Service</option>
										<option value="4">Response Service</option>
										<option value="5">Testing Service</option>
										<option value="6">Weight Service</option>
										<option value="7">Clinical Service</option>
									</select>
								</div>
							</div>

							<div class="col-12">
								<div class="form-group">
									<textarea name="message" class="form-control" id="Message" rows="4" placeholder="Your Message"></textarea>
								</div>
							</div>

							<div class="col-12">
								<button type="submit" class="default-btn">
									Book Appointment
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- End Appointment Area -->




<!-- Start Testimonial Area -->
<section class="testimonials-area ">
	<div class="container">
		<div class="testimonials-content">
			<div class="testimonials-slider owl-carousel owl-theme">
				<?php
				$record = $obj->getData("testimonials");
				if ($record) {
					$sr = 0;
					foreach ($record as $row) {
						$sr++;
				?>
						<div class="single-testimonials">
							<i class="bx bxs-quote-right"></i>
							<?php echo $row["t_desc"]; ?>

							<div class="writer-name">
								<h3><?php echo $row["t_name"]; ?></h3>
								<!-- <span>Director</span> -->
							</div>
						</div>
				<?php

					}
				} ?>

			</div>
		</div>
		<h4>Testimonials</h4>
	</div>
</section>
<!-- End Testimonial Area -->
<?php
$where17 = array(
	"id" => 17,
);
$row_wcu17 = $obj->selectData("pages", $where17);
if ($row_wcu17) {
?>
	<!-- Start Healthy Life Area -->
	<section class="healthy-life-area ptb-100">
		<div class="container">
			<div class="row ">
				<div class="col-lg-6">
					<div class="healthy-life-img">
						<img src="images/<?php echo $row_wcu17["img"]; ?>" alt="Image">
					</div>
				</div>

				<div class="col-lg-6">
					<div class="healthy-life-content">
						<h2><?php echo $row_wcu17["title"]; ?></h2>
						<?php echo $row_wcu17["page_desc"]; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Healthy Life Area -->
<?php
} else {
	echo "";
}
?>




<?php require_once("footer.php"); ?>