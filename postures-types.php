<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-1">
	<div class="container">
		<div class="page-title-content">
			<h2>Types of Postures</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">Types of Postures</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Page Title Area -->
<?php
$where = array(
	"id" => 9,
);
$row_wcu = $obj->selectData("pages", $where);

// print_r($row);
if ($row_wcu) {
?>
	<!-- Start About Us Area -->
	<section class="about-us-area ptb-100">
		<div class="container">
			<div class="row align-items-center">

				<div class="col-lg-12">
					<div class="about-content">
					
					
						<!-- <h4>If You Get Better Nutrition, You Can Enjoy a Healthy Age</h4> -->
						<p><img style="margin-right: 15px;" src="images/<?php echo $row_wcu["img"]; ?>" alt="" align="left"></p>
						<?php echo $row_wcu["page_desc"]; ?>

						

						<a href="contact-us.php" class="default-btn">Contact Us</a>
					</div>
				</div>
			</div>
		</div>

		<div class="about-shape-img">
			<img src="assets/images/about-shape.png" alt="Image">
		</div>
	</section>
	<!-- End About Us Area -->
<?php
} else {
	echo "";
}
?>

<?php require_once("footer.php"); ?>