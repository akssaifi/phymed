<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<div class="row small-spacing">


	<div class="col-lg-12">
		<div class="box-content">
			<h4 class="box-title">Point Details</h4>
			<?php
			if (isset($_GET["id"])) {
				$customer_details = $obj->selectData("customer_details", array("id" => $_GET["id"]));
				$ans = json_decode($customer_details["ans"]);
			?>
				<div class="row">


					<div class="col-lg-4" style="padding-top: 10px;">
						<?php
						$getS1 = $obj->selectData("q_cat", array("id" => 1));
						?>
						<h3 style="margin-bottom: 20px;"><?php echo $getS1["title2"]; ?></h3>


						<?php
						$section1_point = 0;
						$section2_point = 0;
						$section3_point = 0;

						$recordgc = $obj->selectDataAll("questions", array("cat_id" => 1));
						if ($recordgc) {
							$section1_sr = 0;
							$option1_sr = 0;
							foreach ($recordgc as $rowgc) {

								$section1_sr++;
						?>
								<div class=" ">
									<div class="question ">
										<div class="py-2 h5"><b><?php echo "Q" . $rowgc["q_no"] . ". " . $rowgc["title"]; ?></b></div>
										<div class="ml-md-3 ml-sm-3 pl-md-5 pt-sm-0 pt-3" id="options">
											<?php
											$recordgc1 = $obj->selectDataAll("question_options", array("q_id" => $rowgc["id"]));
											if ($recordgc1) {
												$option1_sr1 = 0;
												foreach ($recordgc1 as $rowgc1) {
													$option1_sr++;
													$option1_sr1++;
											?>
													<label style="margin-left: 35px;" class="options"><?php echo $option1_sr1 . ") " . $rowgc1["option_desc"] ?><?php
																																								if (in_array($rowgc1["id"], $ans)) {
																																									if ($rowgc1["option_desc"] != "No") {
																																										$section1_point++;
																																									}
																																								?> <i class="fa fa-check"></i> <?php } ?>
													</label><br>
											<?php }
											} ?>
										</div>
									</div>
								</div>
						<?php }
						} ?>

					</div>
					<div class="col-lg-4" style="background-color: #eeeeee;padding-top: 10px;">
						<?php
						$getS2 = $obj->selectData("q_cat", array("id" => 2));
						?>
						<h3 style="margin-bottom: 20px;"><?php echo $getS2["title2"]; ?></h3>
						<?php
						$recordgc = $obj->selectDataAll("questions", array("cat_id" => 2));
						if ($recordgc) {
							$section1_sr = 0;
							$option1_sr = 0;
							foreach ($recordgc as $rowgc) {

								$section1_sr++;
						?>
								<div class="">
									<div class="question ">
										<div class="py-2 h5"><b><?php echo "Q" . $rowgc["q_no"] . ". " . $rowgc["title"]; ?></b></div>
										<div class="ml-md-3 ml-sm-3 pl-md-5 pt-sm-0 pt-3" id="options">
											<?php
											$recordgc1 = $obj->selectDataAll("question_options", array("q_id" => $rowgc["id"]));
											if ($recordgc1) {
												$option1_sr1 = 0;
												foreach ($recordgc1 as $rowgc1) {
													$option1_sr++;
													$option1_sr1++;
											?>
													<label style="margin-left: 35px;" class="options"><?php echo $option1_sr1 . ") " . $rowgc1["option_desc"] ?><?php
																																								if (in_array($rowgc1["id"], $ans)) {
																																									if ($rowgc1["option_desc"] != "No") {
																																										$section2_point++;
																																									}
																																								?> <i class="fa fa-check"></i> <?php } ?>
													</label><br>
											<?php }
											} ?>
										</div>
									</div>
								</div>
						<?php }
						} ?>

					</div>
					<div class="col-lg-4" style="padding-top: 10px;">
						<?php
						$getS3 = $obj->selectData("q_cat", array("id" => 3));
						?>
						<h3 style="margin-bottom: 20px;"><?php echo $getS3["title2"]; ?></h3>
						<?php
						$recordgc = $obj->selectDataAll("questions", array("cat_id" => 3));
						if ($recordgc) {
							$section1_sr = 0;
							$option1_sr = 0;
							foreach ($recordgc as $rowgc) {

								$section1_sr++;
						?>
								<div class="">
									<div class="question ">
										<div class="py-2 h5"><b><?php echo "Q" . $rowgc["q_no"] . ". " . $rowgc["title"]; ?></b></div>
										<div class="ml-md-3 ml-sm-3 pl-md-5 pt-sm-0 pt-3" id="options">
											<?php
											$recordgc1 = $obj->selectDataAll("question_options", array("q_id" => $rowgc["id"]));
											if ($recordgc1) {
												$option1_sr1 = 0;
												foreach ($recordgc1 as $rowgc1) {
													$option1_sr++;
													$option1_sr1++;
											?>
													<label style="margin-left: 35px;" class="options"><?php echo $option1_sr1 . ") " . $rowgc1["option_desc"] ?><?php
																																								if (in_array($rowgc1["id"], $ans)) {
																																									if ($rowgc1["option_desc"] != "No") {
																																										$section3_point++;
																																									}
																																								?> <i class="fa fa-check"></i> <?php } ?>
													</label><br>
											<?php }
											} ?>
										</div>
									</div>
								</div>
						<?php }
						} ?>

					</div>
				</div>
			<?php } ?>
		</div>
		<!-- /.box-content -->
	</div>
	<!-- /.col-xs-12 -->
	<div class="col-lg-12">
		<div id="piechart" style="width: 900px; height: 500px;display:none;"></div>
	</div>
</div>


<script>
	function confirm(id) {
		var id = id;

		swal({
			title: "Are you sure?",
			text: "You will not be able to recover this imaginary file!",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#fec107",
			confirmButtonText: "Yes, delete it!",
			closeOnConfirm: false
		}, function() {
			window.location.href = "action.php?del_questions=" + id;
		});
		return false;


	}

	var s1t1 = "<?php echo $getS1["title2"]; ?>";
	var s2t1 = "<?php echo $getS2["title2"]; ?>";
	var s3t1 = "<?php echo $getS3["title2"]; ?>";

	document.getElementById("piechart").style.display = "block";

	google.charts.load('current', {
		'packages': ['corechart']
	});
	google.charts.setOnLoadCallback(drawChart);

	function drawChart() {

		var data = google.visualization.arrayToDataTable([
			['Task', 'Hours per Day'],
			[s1t1, <?php echo $section1_point; ?>],
			[s2t1, <?php echo $section2_point; ?>],
			[s3t1, <?php echo $section3_point; ?>],

		]);

		var options = {
			title: 'Birth Constitution',
			pieSliceText: "value",
			tooltip: {
				text: 'value'
			},
			legend: {
				position: 'labeled'
			},
		};

		var chart = new google.visualization.PieChart(document.getElementById('piechart'));

		chart.draw(data, options);
	}
</script>

<?php require_once("footer.php"); ?>