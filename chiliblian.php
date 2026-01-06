<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-1">
	<div class="container">
		<div class="page-title-content">
			<h2>Chiliblian Physiotherapy</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">Chiliblian Physiotherapy</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Page Title Area -->
<?php
$where = array(
	"id" => 11,
);
$row_wcu = $obj->selectData("pages", $where);

// print_r($row);
if ($row_wcu) {
?>
	<!-- Start About Us Area -->
	<section class="about-us-area ptb-100">
		<div class="container">
			<div class="row">

				<div class="col-lg-9">
					<div class="about-content">
						<!-- <span><?php echo $row_wcu["title"]; ?></span> -->
						<h2><?php echo $row_wcu["title2"]; ?></h2>

						<?php echo $row_wcu["page_desc"]; ?>

					</div>
				</div>
				<div class="col-lg-3">
					<?php require_once("sidebar.php"); ?>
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