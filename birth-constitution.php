<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<link rel="stylesheet" href="https://unpkg.com/toastmejs@latest/dist/css/toastme.css" />
<script src="https://unpkg.com/toastmejs@latest/dist/js/toastme.min.js"></script>
<style>
	label {
		font-weight: 900;
	}

	.question {
		width: 75%
	}

	.options {
		position: relative;
		padding-left: 40px
	}

	#options label {
		display: block;
		margin-bottom: 15px;
		font-size: 14px;
		cursor: pointer
	}

	.options input {
		opacity: 0
	}

	.checkmark {
		position: absolute;
		top: -1px;
		left: 0;
		height: 25px;
		width: 25px;
		background-color: #eeeeee;
		border: 1px solid #ddd;
		border-radius: 50%
	}

	.options input:checked~.checkmark:after {
		display: block
	}

	.options .checkmark:after {
		content: "";
		width: 10px;
		height: 10px;
		display: block;
		background: white;
		position: absolute;
		top: 50%;
		left: 50%;
		border-radius: 50%;
		transform: translate(-50%, -50%) scale(0);
		transition: 300ms ease-in-out 0s
	}

	.options input[type="radio"]:checked~.checkmark {
		background: #21bf73;
		transition: 300ms ease-in-out 0s
	}

	.options input[type="radio"]:checked~.checkmark:after {
		transform: translate(-50%, -50%) scale(1)
	}

	.btn-primary {
		background-color: #555;
		color: #ddd;
		border: 1px solid #ddd
	}

	.btn-primary:hover {
		background-color: #21bf73;
		border: 1px solid #21bf73
	}

	.btn-success {
		padding: 5px 25px;
		background-color: #21bf73
	}

	@media(max-width:576px) {
		.question {
			width: 100%;
			word-spacing: 2px
		}
	}
</style>


<!-- Start Page Title Area -->
<div class="page-title-area bg-17">
	<div class="container">
		<div class="page-title-content">
			<h2 class="notranslate">Know Your Birth Constitution</h2>

			<ul>
				<li>
					<a href="index.php" class="notranslate">
						Home
					</a>
				</li>



				<li class="active notranslate">Know Your Birth Constitution</li>
			</ul>
		</div>
	</div>
</div>
<!-- End Page Title Area -->

<!-- Start Checkout Area -->
<section class="checkout-area ptb-100">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-md-12">


				<form name="myForm" id="insert" method="post" onsubmit="return getPoints()">
					<div class="billing-details">
						<h3 class="title notranslate">Basic Details</h3>

						<div class="row">
							<div class="col-lg-4 col-md-6">
								<div class="form-group">
									<label> Name <span class="required">*</span></label>
									<input required type="text" name="name" class="form-control">
								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-group">
									<label> Date of Birth </label>
									<input type="text" name="dob" class="form-control" placeholder="DD/MM/YYYY">
								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-check">
									<label>You are Birth? </label><br>
									<input type="radio" name="dob2" value="Mature in 9th Month" class="form-check-input" id="ship-different-address1">
									<label class="form-check-label" for="ship-different-address1">Mature in 9th Month</label><br>

									<input type="radio" name="dob2" value="Above 9th Months" class="form-check-input" id="ship-different-address2">
									<label class="form-check-label" for="ship-different-address2">Above 9th Months</label><br>

									<input type="radio" name="dob2" value="Pre Mature in 7th Month" class="form-check-input" id="ship-different-address3">
									<label class="form-check-label" for="ship-different-address3">Pre Mature in 7th Month</label><br>

									<input type="radio" name="dob2" value="Pre Mature in 8th Month" class="form-check-input" id="ship-different-address4">
									<label class="form-check-label" for="ship-different-address4">Pre Mature in 8th Month</label><br>

									<input type="radio" name="dob2" value="Don't Know" class="form-check-input" id="ship-different-address5">
									<label class="form-check-label" for="ship-different-address5">Don't Know</label>
								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-group">
									<label> Father Date of Birth </label>
									<input type="text" name="fdob" class="form-control" placeholder="DD/MM/YYYY">
								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-group">
									<label> Mother Date of Birth </label>
									<input type="text" name="mdob" class="form-control" placeholder="DD/MM/YYYY">
								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-check">
									<label> Gender </label><br>

									<input type="radio" name="gender" value="Male" class="form-check-input" id="male">
									<label class="form-check-label" for="male">Male</label><br>

									<input type="radio" name="gender" value="Female" class="form-check-input" id="female">
									<label class="form-check-label" for="female">Female</label><br>


								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-group">
									<label>Email </label>
									<input type="email" name="email" class="form-control">
								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-group">
									<label>Phone </label>
									<input required type="text" name="phone" class="form-control">
								</div>
							</div>


							<div class="col-lg-4 col-md-6">
								<div class="form-group">
									<label> Address </label>
									<input type="text" name="address" class="form-control">
								</div>
							</div>
							<div style="margin-bottom: 50px;" class="col-lg-12"></div>
							<div class="col-4" style="margin-bottom: 50px;">
								<h3>
									Select Language
								</h3>
								<?php
								if (!isset($_GET["lang"])) {
									$_GET["lang"] = "en";
								}
								?>


								<label style="margin-right: 20px;" for="en"><input onchange="location = this.value;" type="radio" name="lang" <?php if ($_GET["lang"] == "en") {
																																					echo "checked";
																																				} ?> value="birth-constitution.php?lang=en" id="en"> English</label>
								<label style="margin-right: 20px;" for="hi"><input onchange="location = this.value;" type="radio" name="lang" <?php if ($_GET["lang"] == "hi") {
																																					echo "checked";
																																				} ?> value="birth-constitution.php?lang=hi" id="hi"> Hindi</label>
								<label for="pun"><input onchange="location = this.value;" type="radio" name="lang" <?php if ($_GET["lang"] == "pun") {
																														echo "checked";
																													} ?> value="birth-constitution.php?lang=pun" id="pun"> Punjabi</label>





							</div>
							<div class="col-lg-12"></div>
							<div class="col-lg-4">

								<?php
								$getS1 = $obj->selectData("q_cat", array("id" => 1));
								?>
								<h2 style="" class="notranslate"><?php echo $getS1["title"]; ?></h2>

								<?php
								$recordgc = $obj->selectDataAll("questions", array("cat_id" => 1));
								if ($recordgc) {
									$section1_sr = 0;
									$option1_sr = 0;
									foreach ($recordgc as $rowgc) {
										if ($_GET["lang"] == "en") {
											$q_title = $rowgc["title"];
										} elseif ($_GET["lang"] == "hi") {

											$q_title = !empty($rowgc["title_hi"]) ? $rowgc["title_hi"] : $rowgc["title"];
										} elseif ($_GET["lang"] == "pun") {

											$q_title = !empty($rowgc["title_pun"]) ? $rowgc["title_pun"] : $rowgc["title"];
										}


										$section1_sr++;
								?>
										<div class="container ">
											<div class="question ml-sm-5 pl-sm-5 pt-2">
												<div class="py-2 h5"><b><?php echo "Q" . $rowgc["q_no"] . ". " . $q_title; ?></b></div>
												<div class="ml-md-3 ml-sm-3 pl-md-5 pt-sm-0 pt-3" id="options">
													<?php
													$recordgc1 = $obj->selectDataAll("question_options", array("q_id" => $rowgc["id"]));
													if ($recordgc1) {
														foreach ($recordgc1 as $rowans1) {
															$option1_sr++;
															if ($_GET["lang"] == "en") {
																$ans_option_desc = $rowans1["option_desc"];
															} elseif ($_GET["lang"] == "hi") {

																$ans_option_desc = !empty($rowans1["option_desc_hi"]) ? $rowans1["option_desc_hi"] : $rowans1["option_desc"];
															} elseif ($_GET["lang"] == "pun") {

																$ans_option_desc = !empty($rowans1["option_desc_pun"]) ? $rowans1["option_desc_pun"] : $rowans1["option_desc"];
															}

													?>
															<label class="options"><?php echo $ans_option_desc; ?>
																<input ans="<?php echo $rowans1["option_desc"] ?>" id="s1id<?php echo $option1_sr; ?>" type="radio" name="option<?php echo $section1_sr; ?>" value="<?php echo $rowans1["id"] ?>">
																<span class="checkmark"></span>
															</label>
													<?php }
													} ?>
												</div>
											</div>
										</div>
								<?php }
								} ?>
								<input type="hidden" name="s1to" value="<?php echo $section1_sr + 1; ?>">
							</div>

							<div class="col-lg-4">
								<?php
								$getS1 = $obj->selectData("q_cat", array("id" => 2));
								?>
								<h2 style="" class="notranslate"><?php echo $getS1["title"]; ?></h2>
								<?php
								$recordgc2 = $obj->selectDataAll("questions", array("cat_id" => 2));
								if ($recordgc2) {
									$section2_sr = $section1_sr + 1;
									$option2_sr = 0;
									foreach ($recordgc2 as $rowgc2) {

										if ($_GET["lang"] == "en") {
											$q_title2 = $rowgc2["title"];
										} elseif ($_GET["lang"] == "hi") {
											$q_title2 = !empty($rowgc2["title_hi"]) ? $rowgc2["title_hi"] : $rowgc2["title"];
										} elseif ($_GET["lang"] == "pun") {
											$q_title2 = !empty($rowgc2["title_pun"]) ? $rowgc2["title_pun"] : $rowgc2["title"];
										}


										$section2_sr++;
								?>
										<div class="container ">
											<div class="question ml-sm-5 pl-sm-5 pt-2">
												<div class="py-2 h5"><b><?php echo "Q" . $rowgc2["q_no"] . ". " . $q_title2; ?></b></div>
												<div class="ml-md-3 ml-sm-3 pl-md-5 pt-sm-0 pt-3" id="options">
													<?php
													$recordgc2 = $obj->selectDataAll("question_options", array("q_id" => $rowgc2["id"]));
													if ($recordgc2) {
														foreach ($recordgc2 as $rowans2) {
															$option2_sr++;
															if ($_GET["lang"] == "en") {
																$ans_option_desc2 = $rowans2["option_desc"];
															} elseif ($_GET["lang"] == "hi") {

																$ans_option_desc2 = !empty($rowans2["option_desc_hi"]) ? $rowans2["option_desc_hi"] : $rowans2["option_desc"];
															} elseif ($_GET["lang"] == "pun") {

																$ans_option_desc2 = !empty($rowans2["option_desc_pun"]) ? $rowans2["option_desc_pun"] : $rowans2["option_desc"];
															}
													?>
															<label class="options"><?php echo $ans_option_desc2 ?>
																<input ans="<?php echo $rowans2["option_desc"] ?>" id="s2id<?php echo $option2_sr; ?>" type="radio" name="option<?php echo $section2_sr; ?>" value="<?php echo $rowans2["id"] ?>">
																<span class="checkmark"></span>
															</label>
													<?php }
													} ?>
												</div>
											</div>
										</div>
								<?php }
								} ?>
								<input type="hidden" name="s1to" value="<?php echo $section2_sr + 1; ?>">
							</div>

							<div class="col-lg-4">
								<?php
								$getS1 = $obj->selectData("q_cat", array("id" => 3));
								?>
								<h2 style="" class="notranslate"><?php echo $getS1["title"]; ?></h2>
								<?php
								$recordgc3 = $obj->selectDataAll("questions", array("cat_id" => 3));
								if ($recordgc3) {
									$section3_sr = $section2_sr + 1;
									$option3_sr = 0;
									foreach ($recordgc3 as $rowgc3) {

										if ($_GET["lang"] == "en") {
											$q_title3 = $rowgc3["title"];
										} elseif ($_GET["lang"] == "hi") {
											$q_title3 = !empty($rowgc3["title_hi"]) ? $rowgc3["title_hi"] : $rowgc3["title"];
										} elseif ($_GET["lang"] == "pun") {
											$q_title3 = !empty($rowgc3["title_pun"]) ? $rowgc3["title_pun"] : $rowgc3["title"];
										}

										$section3_sr++;
								?>
										<div class="container ">
											<div class="question ml-sm-5 pl-sm-5 pt-2">
												<div class="py-2 h5"><b><?php echo "Q" . $rowgc3["q_no"] . ". " . $q_title3; ?></b></div>
												<div class="ml-md-3 ml-sm-3 pl-md-5 pt-sm-0 pt-3" id="options">
													<?php
													$recordgc3 = $obj->selectDataAll("question_options", array("q_id" => $rowgc3["id"]));
													if ($recordgc3) {
														foreach ($recordgc3 as $rowans3) {
															if ($_GET["lang"] == "en") {
																$ans_option_desc3 = $rowans3["option_desc"];
															} elseif ($_GET["lang"] == "hi") {

																$ans_option_desc3 = !empty($rowans3["option_desc_hi"]) ? $rowans3["option_desc_hi"] : $rowans3["option_desc"];
															} elseif ($_GET["lang"] == "pun") {

																$ans_option_desc3 = !empty($rowans3["option_desc_pun"]) ? $rowans3["option_desc_pun"] : $rowans3["option_desc"];
															}
															$option3_sr++;
													?>
															<label class="options"><?php echo $ans_option_desc3 ?>
																<input ans="<?php echo $rowans3["option_desc"] ?>" id="s3id<?php echo $option3_sr; ?>" type="radio" name="option<?php echo $section3_sr; ?>" value="<?php echo $rowans3["id"] ?>">
																<span class="checkmark"></span>
															</label>
													<?php }
													} ?>
												</div>
											</div>
										</div>
								<?php }
								} ?>
								<input type="hidden" name="s1to" value="<?php echo $section3_sr + 1; ?>">
							</div>

							<div class="col-lg-12 col-md-12">
								<div class="form-group">
									<button type="submit" name="point_save" value="point_save" class="default-btn">Send Message</button>
								</div>
							</div>

						</div>
					</div>



				</form>
			</div>

			<!-- <div class="col-lg-12">
				<div id="piechart" style="width: 900px; height: 500px;display:none;"></div>
			</div> -->
		</div>
	</div>
</section>
<!-- End Checkout Area -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
	//Customize your Notification
	const config = {
		timeout: 15000,
		positionY: "bottom", // top or bottom
		positionX: "right", // right left, center
		distanceY: 20, // Integer value
		distanceX: 20, // Integer value
		zIndex: 100, // Integer value
		theme: "default", // default, ligh or  dark (leave empty for "default" theme)
		duplicates: false, // true or false - by default it's false
	};
	//Create a new Toastmejs class instance
	const mytoast = new Toastme(config);
	//Call it whenever you want!

	function getPoints() {
		var section1_point = 0;
		var section2_point = 0;
		var section3_point = 0;
		let s1 = "<?php echo $option1_sr; ?>";
		for (i = 1; i <= s1; i++) {
			if (document.getElementById("s1id" + i).checked == true) {
				var ans = document.getElementById("s1id" + i).getAttribute("ans");
				if (ans != "No") {
					section1_point = section1_point + 1;
				}
			}
		}
		let s2 = "<?php echo $option2_sr; ?>";
		for (i = 1; i <= s2; i++) {
			if (document.getElementById("s2id" + i).checked == true) {
				var ans = document.getElementById("s2id" + i).getAttribute("ans");
				if (ans != "No") {
					section2_point = section2_point + 1;
				}
			}
		}
		let s3 = "<?php echo $option3_sr; ?>";
		for (i = 1; i <= s3; i++) {
			if (document.getElementById("s3id" + i).checked == true) {
				var ans = document.getElementById("s3id" + i).getAttribute("ans");
				if (ans != "No") {
					section3_point = section3_point + 1;
				}
			}
		}


		$.ajax({
			url: "action2.php?submit=insert",
			method: "post",
			data: $("form").serialize(),
			dataType: "text",
			success: function(response) {

				if (response == 1) {
					mytoast.success("<h4>Thanks for Submission</h4><br><p>Your Dietician will contact to you soon </p>");
				} else if (response == 0) {
					mytoast.error("Error!!!");
				} else {
					$("#msg").html(response);
				}
				$("#insert")[0].reset();
			}

		});


		// document.getElementById("piechart").style.display = "block";

		// google.charts.load('current', {
		// 	'packages': ['corechart']
		// });
		// google.charts.setOnLoadCallback(drawChart);

		// function drawChart() {

		// 	var data = google.visualization.arrayToDataTable([
		// 		['Task', 'Hours per Day'],
		// 		['Section 1', section1_point],
		// 		['Section 2', section2_point],
		// 		['Section 3', section3_point],

		// 	]);

		// 	var options = {
		// 		title: 'Birth Constitution',
		// 		pieSliceText: "value",
		// 		tooltip: {
		// 			text: 'value'
		// 		},
		// 		legend: {
		// 			position: 'labeled'
		// 		},
		// 	};

		// 	var chart = new google.visualization.PieChart(document.getElementById('piechart'));

		// 	chart.draw(data, options);
		// }


		return false;
	}
</script>

<?php require_once("footer.php");
