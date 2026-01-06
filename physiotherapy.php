<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-7">
	<div class="container">
		<div class="page-title-content">
			<h2>Physiotherapy</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">Physiotherapy</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Page Title Area -->

<!-- Start FAQ Area -->
<section class="faq-area faq-page-style ptb-100">
	<div class="container">
		<div class="section-title">
			<h2>Physiotherapy</h2>
		</div>

		<div class="row">
			<div class="col-lg-3">
				<img src="images/faq.png" alt="" srcset="">
			</div>

			<div class="col-lg-9">
				<div class="faq-accordion">
					<ul class="accordion">
						<?php
						$record = $obj->getData("faq");
						if ($record) {
							$sr = 0;
							foreach ($record as $row) {
								$sr++;
						?>
								<li class="accordion-item">
									<a class="accordion-title <?php echo ($sr == 1) ? "active" : ""; ?>" href="javascript:void(0)">
										<i class="bx bx-chevron-down"></i>
										<?php echo $row["title"]; ?>
									</a>

									<div class="accordion-content">
										<?php echo $row["f_desc"]; ?>
									</div>
								</li>
						<?php
							}
						} else {
							echo "<h2>Record not found</h2>";
						} ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- End FAQ Area -->

<!-- End Contact Area -->
<?php require_once("footer.php"); ?>