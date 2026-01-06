<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<style>
	/* Style the tab */
	.tab {
		overflow: hidden;
		border: 1px solid #ccc;
		background-color: #f1f1f1;
	}

	/* Style the buttons that are used to open the tab content */
	.tab button {
		background-color: inherit;
		float: left;
		border: none;
		outline: none;
		cursor: pointer;
		padding: 14px 16px;
		transition: 0.3s;
	}

	/* Change background color of buttons on hover */
	.tab button:hover {
		background-color: #ddd;
	}

	/* Create an active/current tablink class */
	.tab button.active {
		background-color: #ccc;
	}

	/* Style the tab content */
	.tabcontent {
		display: none;
		padding: 6px 12px;
		border: 1px solid #ccc;
		border-top: none;
	}
</style>
<!-- Start Page Title Area -->
<div class="page-title-area bg-1">
	<div class="container">
		<div class="page-title-content">
			<h2>Bad Body Postures</h2>

			<ul>
				<li>
					<a href="index.php">
						Home
					</a>
				</li>
				<li class="active">Bad Body Postures</li>
			</ul>
		</div>
	</div>
</div>

<!-- Start About Us Area -->
<section class="about-us-area ptb-100">
	<div class="container">
		<div class="row align-items-center">

			<div class="col-lg-12">

				<!-- Tab links -->
				<div class="tab">
					<?php
					$record = $obj->selectDataAll("faq", array(
						"cat_id" => "badposture",
					));
					if ($record) {
						$sr = 0;
						foreach ($record as $row) {
							$sr++;
					?>
							<button class="tablinks <?php echo ($sr == 1) ? "active" : ""; ?>" onclick="openCity(event, '<?php echo $row['title']; ?>')"><?php echo $row['title']; ?></button>

					<?php

						}
					}  ?>
				</div>

				<!-- Tab content -->
				<?php
				$record = $obj->selectDataAll("faq", array(
					"cat_id" => "badposture",
				));
				if ($record) {
					$sr1 = 0;
					foreach ($record as $row) {
						$sr1++;
				?>
						<div id="<?php echo $row['title']; ?>" class="tabcontent" <?php if ($sr1 == 1) { ?> style="display: block;" <?php } ?>>
						
							<p><?php echo $row['f_desc']; ?></p>
						</div>

				<?php

					}
				}  ?>


			</div>
		</div>
	</div>


</section>

<script>
	function openCity(evt, cityName) {
		// Declare all variables
		var i, tabcontent, tablinks;

		// Get all elements with class="tabcontent" and hide them
		tabcontent = document.getElementsByClassName("tabcontent");
		for (i = 0; i < tabcontent.length; i++) {
			tabcontent[i].style.display = "none";
		}

		// Get all elements with class="tablinks" and remove the class "active"
		tablinks = document.getElementsByClassName("tablinks");
		for (i = 0; i < tablinks.length; i++) {
			tablinks[i].className = tablinks[i].className.replace(" active", "");
		}

		// Show the current tab, and add an "active" class to the button that opened the tab
		document.getElementById(cityName).style.display = "block";
		evt.currentTarget.className += " active";
	}
</script>

<?php require_once("footer.php"); ?>