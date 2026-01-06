<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-1">
	<div class="container">
		<div class="page-title-content">
			<h2>Exercises</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">Exercises</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Page Title Area -->


<div class="portfolio-area gallery-popup ptb-100">
	<div class="container">

		<div class="shorting">
			<div class="row">
				<?php
				$recordgc = $obj->selectDataAll("gallery",array("cat_id"=>1));
				if ($recordgc) {
					$sr = 0;
					foreach ($recordgc as $rowgc) {
						$sr++;
				?>
						<div class="col-lg-3 col-md-6 mix diet weight">
							<div class="single-portfolio">
								<img src="images/<?php echo $rowgc["img"]; ?>" alt="Image">

								<a href="images/<?php echo $rowgc["img"]; ?>">
									<i class="bx bx-search"></i>
								</a>
							</div>
						</div>
				<?php }
				} ?>

			</div>
		</div>
	</div>
</div>

<?php require_once("footer.php"); ?>