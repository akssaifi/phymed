<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-lg-12">
		<div class="box-content">

			<h4>Add Member</h4>
			<?php
			if (isset($_GET["id"])) {
				$where = array(
					"id" => $_GET["id"],
				);
				$row1 = $obj->selectData("members", $where);
			}
			?>


			<form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">



				<div class="row">
					<div class="form-group col-md-6">
						<label for="form_name">Name</label>
						<input required id="form_name" name="name" class="form-control" type="text" value="<?php echo isset($row1["name"]) ? $row1["name"] : ""; ?>">
					</div>
					<div class="form-group col-md-6">
						<label>Email Address</label>
						<input required id="" name="email" class="form-control" type="email" value="<?php echo isset($row1["email"]) ? $row1["email"] : ""; ?>">
					</div>
				
					<div class="form-group col-md-6">
						<label for="">Create Password</label>
						<input required id="password" name="password" class="form-control" type="text" value="<?php echo isset($row1["password"]) ? $row1["password"] : ""; ?>">
					</div>
				</div>
				<div class="row">
					<div class="col-sm-6">
						<div class="form-group">
							<label for="form_post">Category</label>
							<select required id="form_post" name="cat" class="form-control required">
								<option value="" selected disablesd>Select Category</option>
								<?php
								$recordmc = $obj->getData("member_cat");
								if ($recordmc) {
									$sr = 0;
									foreach ($recordmc as $rowmc) {
										$sr++;
								?>
										<option <?php
												if (isset($row1)) {
													if ($row1["cat"] == $rowmc["id"]) {
														echo "selected";
													}
												}
												?> value="<?php echo $rowmc["id"]; ?>"><?php echo $rowmc["title"]; ?></option>
								<?php

									}
								} else {
									echo "";
								} ?>

							</select>
						</div>
					</div>


					<div class="col-sm-6">
						<div class="form-group">
							<label for="form_post">Sub Category</label>
							<select required id="form_post" name="sub_cat" class="form-control required">
								<option value="" selected disablesd>Select Sub Category</option>
								<?php
								$recordmsc = $obj->getData("member_sub_cat");
								if ($recordmsc) {
									$sr = 0;
									foreach ($recordmsc as $rowmsc) {
										$sr++;
								?>
										<option <?php
												if (isset($row1)) {
													if ($row1["sub_cat"] == $rowmsc["id"]) {
														echo "selected";
													}
												}
												?> value="<?php echo $rowmsc["id"]; ?>"><?php echo $rowmsc["title"]; ?></option>
								<?php

									}
								} else {
									echo "";
								} ?>

							</select>
						</div>
					</div>

					<div class="form-group col-md-6">
						<label for=""> Phone</label>
						<input required id="" name="phone" class="form-control" type="text" value="<?php echo isset($row1["phone"]) ? $row1["phone"] : ""; ?>">
					</div>
					<div class="form-group col-md-6">
						<label for=""> Whatsapp</label>
						<input id="" name="whatsapp" class="form-control" type="text" value="<?php echo isset($row1["whatsapp"]) ? $row1["whatsapp"] : ""; ?>">
					</div>

				</div>

				<div class="row">
					<div class="form-group col-md-4">
						<label for=""> Country</label>
						<input required id="" name="country" class="form-control" type="text" value="<?php echo isset($row1["country"]) ? $row1["country"] : ""; ?>">
					</div>
					<div class="form-group col-md-4">
						<label for=""> State</label>
						<input required id="" name="state" class="form-control" type="text" value="<?php echo isset($row1["state"]) ? $row1["state"] : ""; ?>">
					</div>
					<div class="form-group col-md-4">
						<label for=""> City</label>
						<input required id="" name="city" class="form-control" type="text" value="<?php echo isset($row1["city"]) ? $row1["city"] : ""; ?>">
					</div>
					<div class="form-group col-md-4">
						<label for=""> Facebook</label>
						<input id="" name="fb" class="form-control" type="text" value="<?php echo isset($row1["fb"]) ? $row1["fb"] : ""; ?>">
					</div>
					<div class="form-group col-md-4">
						<label for=""> Instagram</label>
						<input id="" name="insta" class="form-control" type="text" value="<?php echo isset($row1["insta"]) ? $row1["insta"] : ""; ?>">
					</div>
					<div class="form-group col-md-4">
						<label for=""> Twitter</label>
						<input id="" name="twitter" class="form-control" type="text" value="<?php echo isset($row1["twitter"]) ? $row1["twitter"] : ""; ?>">
					</div>
				</div>
				<div class="row">

					<div class="form-group col-md-4">
						<label for=""> Donation Amount</label>
						<input id="" name="amount" class="form-control" type="text" value="<?php echo isset($row1["amount"]) ? $row1["amount"] : ""; ?>">
					</div>
					<div class="form-group  col-md-4">
						<div class="checkbox margin-bottom-20">
							<input class="ml-20" type="checkbox" id="chk-12" name="ds" <?php if (isset($row1["ds"])) {
																							echo ($row1["ds"] == "yes") ? "checked" : "";
																						} ?> value="yes"><label for="chk-12">Donation Display?</label>
						</div>

					</div>
					<div class="form-group  col-md-4">
						<div class="checkbox margin-bottom-20">
							<input <?php if (isset($row1["ph_show"])) {
										echo ($row1["ph_show"] == "yes") ? "checked" : "";
									} ?> class="ml-20" type="checkbox" id="chk-1" name="ph_show" value="yes"><label for="chk-1">Phone no. Display?</label>
						</div>

					</div>

					<div class="form-group  col-md-4">
						<div class="checkbox margin-bottom-20">
							<input <?php if (isset($row1["status"])) {
										echo ($row1["status"] == "yes") ? "checked" : "";
									} ?> class="ml-20" type="checkbox" id="chk-13" name="status" value="yes"><label for="chk-13">Status</label>
						</div>

					</div>




					<div class="form-group col-md-12">
						<label class="control-label mb-10 text-left">Profile Picture</label>

						<input type="file" id="input-file-now-custom-1" class="dropify" <?php if (isset($row1["img"])) { ?> data-default-file="../images/<?php echo isset($row1["img"]) ? $row1["img"] : ""; ?>" <?php } ?> name="img">

					</div>


				</div>

				<?php if (isset($_GET["id"])) {
				?>
					<input type="hidden" name="id" value="<?php echo isset($row1["id"]) ? $row1["id"] : ""; ?>">

				<?php
				} ?>
				<?php if (isset($_GET["id"])) {
					$act = "edit_member";
				} else {
					$act = "add_member";
				} ?>


				<div class="form-group">
					<button type="submit" name="<?php echo $act; ?>" value="<?php echo $act; ?>" class="btn btn-primary btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
				</div>
			</form>
		</div>
		<!-- /.box-content -->
	</div>

</div>


<?php require_once("footer.php"); ?>