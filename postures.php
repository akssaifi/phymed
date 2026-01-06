<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-1">
	<div class="container">
		<div class="page-title-content">
			<h2>Body Postures</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">Body Postures</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Page Title Area -->
<?php
$where = array(
	"id" => 1,
);
$row_wcu = $obj->selectData("pages", $where);
$row_wcu1 = $obj->selectData("pages", array("id" => 3));
// print_r($row);
if ($row_wcu) {
?>
	<!-- Start About Us Area -->
	<section class="about-us-area ptb-100">
		<div class="container">

			<div class="row">
				<?php
				$where = array(
					"id" => 4,
				);
				$row_wcu = $obj->selectData("pages", $where);
				// print_r($row);
				if ($row_wcu) {
				?>
					<div class="col-lg-4 col-md-6">
						<div class="single-what-we-offer">
							<div class="what-we-offer-content">
								<h3>
									<a href="#"><?php echo $row_wcu["title"]; ?></a>
								</h3>
								<?php echo $row_wcu["page_desc"]; ?>
							</div>
						</div>
					</div>
				<?php
				} else {
					echo "";
				}
				?>
				<?php
				$where = array(
					"id" => 5,
				);
				$row_wcu = $obj->selectData("pages", $where);
				// print_r($row);
				if ($row_wcu) {
				?>
					<div class="col-lg-4 col-md-6">
						<div class="single-what-we-offer">
							<div class="what-we-offer-content">
								<h3>
									<a href="#"><?php echo $row_wcu["title"]; ?></a>
								</h3>
								<?php echo $row_wcu["page_desc"]; ?>
							</div>
						</div>
					</div>
				<?php
				} else {
					echo "";
				}
				?>
				<?php
				$where = array(
					"id" => 6,
				);
				$row_wcu = $obj->selectData("pages", $where);
				// print_r($row);
				if ($row_wcu) {
				?>
					<div class="col-lg-4 col-md-6">
						<div class="single-what-we-offer">
							<div class="what-we-offer-content">
								<h3>
									<a href="#"><?php echo $row_wcu["title"]; ?></a>
								</h3>
								<?php echo $row_wcu["page_desc"]; ?>
							</div>
						</div>
					</div>
				<?php
				} else {
					echo "";
				}
				?>
			</div>

			<div class="row">
				<div class="section-title">

					<h2>POSTURAL CARE</h2>
					<span><a href="postures-types.php">Click Here</a></span>
				</div>
				<div class="col-lg-6">
					<div class="faq-accordion mb-need">
						<ul class="accordion">
							<?php
							$where = array(
								"id" => 7,
							);
							$row_wcu = $obj->selectData("pages", $where);
							// print_r($row);
							if ($row_wcu) {
							?>
								<li class="accordion-item">
									<a class="accordion-title" style="border: 2px solid #62bd5e;">
										<i class="bx bx-chevron-down"></i>
										<h3><?php echo $row_wcu["title"]; ?></h3>
										<img class="text text-center" src="images/<?php echo $row_wcu["img"]; ?>" alt="" srcset="">

									</a>

									<div class="accordion-content" style="background-color: #f8f7f2;border: 2px solid #62bd5e;">
										<?php echo $row_wcu["page_desc"]; ?>
									</div>
								</li>
							<?php
							} else {
								echo "";
							}
							?>
						</ul>
					</div>
				</div>

				<div class="col-lg-6">
					<div class="faq-accordion mb-need">
						<ul class="accordion">
							<?php
							$where = array(
								"id" => 8,
							);
							$row_wcu = $obj->selectData("pages", $where);
							// print_r($row);
							if ($row_wcu) {
							?>
								<li class="accordion-item">
									<a class="accordion-title" style="border: 2px solid #62bd5e;">
										<i class="bx bx-chevron-down"></i>
										<h3><?php echo $row_wcu["title"]; ?></h3>
										<img class="text text-center" src="images/<?php echo $row_wcu["img"]; ?>" alt="" srcset="">

									</a>

									<div class="accordion-content" style="background-color: #f8f7f2;border: 2px solid #62bd5e;">
										<?php echo $row_wcu["page_desc"]; ?>
									</div>
								</li>
							<?php
							} else {
								echo "";
							}
							?>
						</ul>
					</div>
				</div>

			</div>



			<div class="row" style="margin-top: 50px;">

				<div class="col-lg-12 ">
					<h2 class="text text-center" style="margin-bottom:20px;">FACTORS AFFECTING POSTURES</h2>
				</div>
				<div class="col-lg-3">
					<h3 class="text text-center" style="margin-top:20px;">Psychological</h3>
					<div class="faq-accordion mb-need">
						<ul class="accordion">
							<?php
							$wherepp = array(
								"cat_id" => "Psychological",
							);
							$row_wcupp = $obj->selectDataAll("faq", $wherepp);
							// print_r($row);
							if ($row_wcupp) {
								foreach ($row_wcupp as $rowpp) {

							?>
									<li class="accordion-item">
										<a class="accordion-title" style="border: 2px solid #62bd5e;">
											<i class="bx bx-chevron-down"></i>
											<?php echo $rowpp["title"]; ?>
										</a>

										<div class="accordion-content" style="background-color: #f8f7f2;border: 2px solid #62bd5e;">
											<img class="text text-center" src="images/<?php echo $rowpp["img"]; ?>" alt="" srcset="">
											<?php echo $rowpp["f_desc"]; ?>
										</div>
									</li>
							<?php
								}
							} else {
								echo "";
							}
							?>
						</ul>
					</div>
				</div>

				<div class="col-lg-3">
					<h3 class="text text-center" style="margin-top:20px;">Physiological</h3>
					<div class="faq-accordion mb-need">
						<ul class="accordion">
							<?php
							$wherepp = array(
								"cat_id" => "Physiological",
							);
							$row_wcupp = $obj->selectDataAll("faq", $wherepp);
							// print_r($row);
							if ($row_wcupp) {
								foreach ($row_wcupp as $rowpp) {

							?>
									<li class="accordion-item">
										<a class="accordion-title" style="border: 2px solid #62bd5e;">
											<i class="bx bx-chevron-down"></i>
											<?php echo $rowpp["title"]; ?>
										</a>

										<div class="accordion-content" style="background-color: #f8f7f2;border: 2px solid #62bd5e;">
											<img class="text text-center" src="images/<?php echo $rowpp["img"]; ?>" alt="" srcset="">
											<?php echo $rowpp["f_desc"]; ?>
										</div>
									</li>
							<?php
								}
							} else {
								echo "";
							}
							?>
						</ul>
					</div>
				</div>

				<div class="col-lg-3">
					<h3 class="text text-center" style="margin-top:20px;">Anatomical</h3>
					<div class="faq-accordion mb-need">
						<ul class="accordion">
							<?php
							$wherepp = array(
								"cat_id" => "Anatomical",
							);
							$row_wcupp = $obj->selectDataAll("faq", $wherepp);
							// print_r($row);
							if ($row_wcupp) {
								foreach ($row_wcupp as $rowpp) {

							?>
									<li class="accordion-item">
										<a class="accordion-title" style="border: 2px solid #62bd5e;">
											<i class="bx bx-chevron-down"></i>
											<?php echo $rowpp["title"]; ?>
										</a>

										<div class="accordion-content" style="background-color: #f8f7f2;border: 2px solid #62bd5e;">
											<img class="text text-center" src="images/<?php echo $rowpp["img"]; ?>" alt="" srcset="">
											<?php echo $rowpp["f_desc"]; ?>
										</div>
									</li>
							<?php
								}
							} else {
								echo "";
							}
							?>
						</ul>
					</div>
				</div>

				<div class="col-lg-3">
					<h3 class="text text-center" style="margin-top:20px;">Social & Cultural</h3>
					<div class="faq-accordion mb-need">
						<ul class="accordion">
							<?php
							$wherepp = array(
								"cat_id" => "Social & Cultural",
							);
							$row_wcupp = $obj->selectDataAll("faq", $wherepp);
							// print_r($row);
							if ($row_wcupp) {
								foreach ($row_wcupp as $rowpp) {

							?>
									<li class="accordion-item">
										<a class="accordion-title" style="border: 2px solid #62bd5e;">
											<i class="bx bx-chevron-down"></i>
											<?php echo $rowpp["title"]; ?>
										</a>

										<div class="accordion-content" style="background-color: #f8f7f2;border: 2px solid #62bd5e;">
											<img class="text text-center" src="images/<?php echo $rowpp["img"]; ?>" alt="" srcset="">
											<?php echo $rowpp["f_desc"]; ?>
										</div>
									</li>
									<li class="fa fa-arrow-down"></li>
							<?php
								}
							} else {
								echo "";
							}
							?>
						</ul>
					</div>
				</div>

			</div>

		</div>

		<!-- <div class="about-shape-img">
			<img src="assets/images/about-shape.png" alt="Image">
		</div> -->
	</section>
	<!-- End About Us Area -->
<?php
} else {
	echo "";
}
?>


<?php require_once("footer.php"); ?>