<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>

<!-- Start Page Title Area -->
<div class="page-title-area bg-1">
	<div class="container">
		<div class="page-title-content">
			<h2>About Us</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">About Us</li>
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
			<div class="row ">

				<div class="col-lg-9">
					<div class="about-content">
						<span><?php echo $row_wcu["title"]; ?></span>
						<h2><?php echo $row_wcu["title2"]; ?></h2>
						<!-- <h4>If You Get Better Nutrition, You Can Enjoy a Healthy Age</h4> -->
						<p><img style="margin-right: 15px;" src="images/<?php echo $row_wcu["img"]; ?>" alt="" align="left"></p>
						<?php echo $row_wcu["page_desc"]; ?>

						<h3><?php echo isset($row_wcu1["title"]) ? $row_wcu1["title"] : ""; ?></h3>

						<div class="row">
							<div class="col-lg-6 col-sm-6">
								<?php echo isset($row_wcu1["page_desc"]) ? $row_wcu1["page_desc"] : ""; ?>
							</div>
						</div>

						<a href="contact-us.php" class="default-btn">Contact Us</a>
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