<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-1">
	<div class="container">
		<div class="page-title-content">
			<h2>Videos</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">Videos</li>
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
				$recordgc = $obj->getData("video");
				if ($recordgc) {
					$sr = 0;
					foreach ($recordgc as $rowgc) {
						$sr++;
				?>
						<div class="col-lg-6 col-md-6 mix diet weight">
							<div class="single-portfolio">
								<iframe width="560" height="315" src="<?php echo $rowgc["link"]; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
							</div>
						</div>
				<?php }
				} ?>

			</div>
		</div>
	</div>
</div>

<?php require_once("footer.php"); ?>