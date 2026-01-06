<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-lg-4">
		<div class="box-content">
			<h4 class="box-title">Add/Edit Question</h4>
			<?php
			if (isset($_GET["id"])) {
				$where = array(
					"id" => $_GET["id"],
				);
				$row1 = $obj->selectData("questions", $where);
			}
			?>
			<form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">

				<div class="">
					<div class="form-group mb-30">
						<label class="control-label mb-10 text-left">select</label>
						<select required name="cat_id" class="form-control">
							<option value="" selected disablesd>Select Category</option>
							<?php
							$recordgc = $obj->getData("q_cat");
							if ($recordgc) {
								$sr = 0;
								foreach ($recordgc as $rowgc) {
									$sr++;
							?>
									<option <?php
											if (isset($row1)) {
												if ($row1["cat_id"] == $rowgc["id"]) {
													echo "selected";
												}
											}
											?> value="<?php echo $rowgc["id"]; ?>"><?php echo $rowgc["title"]; ?></option>
							<?php

								}
							} else {
								echo "";
							} ?>
						</select>
					</div>
				</div>

				<div class="form-group">
					<label class="control-label mb-10 text-left">No.</label>
					<input required type="text" class="form-control" name="q_no" value="<?php echo isset($row1["q_no"]) ? $row1["q_no"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Question </label>
					<input required type="text" class="form-control" name="title" value="<?php echo isset($row1["title"]) ? $row1["title"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Question Hindi </label>
					<input required type="text" class="form-control" name="title_hi" value="<?php echo isset($row1["title_hi"]) ? $row1["title_hi"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Question Punjabi </label>
					<input required type="text" class="form-control" name="title_pun" value="<?php echo isset($row1["title_pun"]) ? $row1["title_pun"] : ""; ?>">
				</div>
				<?php if (isset($_GET["id"])) {
				?>
					<input type="hidden" name="id" value="<?php echo isset($row1["id"]) ? $row1["id"] : ""; ?>">
				<?php
				} ?>
				<?php if (isset($_GET["id"])) {

					$recordgc2 = $obj->selectDataAll("question_options", array("q_id" => $row1["id"]));
					if ($recordgc2) {
						foreach ($recordgc2 as $rowgc2) {

				?>
							<h3>Options</h3>
							<div class="form-group">
								<label class="control-label mb-10 text-left">Option </label>
								<input required type="text" class="form-control" name="option_desc[]" value="<?php echo isset($rowgc2["option_desc"]) ? $rowgc2["option_desc"] : ""; ?>">
							</div>
							<div class="form-group">
								<label class="control-label mb-10 text-left">Option Hindi</label>
								<input type="text" class="form-control" name="option_desc_hi[]" value="<?php echo isset($rowgc2["option_desc_hi"]) ? $rowgc2["option_desc_hi"] : ""; ?>">
							</div>
							<div class="form-group">
								<label class="control-label mb-10 text-left">Option Punjabi</label>
								<input type="text" class="form-control" name="option_desc_pun[]" value="<?php echo isset($rowgc2["option_desc_pun"]) ? $rowgc2["option_desc_pun"] : ""; ?>">
							</div>

				<?php }
					}


					$act = "edit_questions";
				} else {
					$act = "add_questions";
				} ?>


				<h3>Options 1</h3>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option 1</label>
					<input type="text" class="form-control" name="option_desc[]" value="<?php echo isset($row1["option_desc"]) ? $row1["option_desc"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Hindi 1</label>
					<input type="text" class="form-control" name="option_desc_hi[]" value="<?php echo isset($row1["option_desc_hi"]) ? $row1["option_desc_hi"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Punjabi 1</label>
					<input type="text" class="form-control" name="option_desc_pun[]" value="<?php echo isset($row1["option_desc_pun"]) ? $row1["option_desc_pun"] : ""; ?>">
				</div>
				<h3>Options 2</h3>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option 2</label>
					<input type="text" class="form-control" name="option_desc[]" value="<?php echo isset($row1["option_desc"]) ? $row1["option_desc"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Hindi 2</label>
					<input type="text" class="form-control" name="option_desc_hi[]" value="<?php echo isset($row1["option_desc_hi"]) ? $row1["option_desc_hi"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Punjabi 2</label>
					<input type="text" class="form-control" name="option_desc_pun[]" value="<?php echo isset($row1["option_desc_pun"]) ? $row1["option_desc_pun"] : ""; ?>">
				</div>
				<h3>Options 3</h3>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option 3</label>
					<input type="text" class="form-control" name="option_desc[]" value="<?php echo isset($row1["option_desc"]) ? $row1["option_desc"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Hindi 3</label>
					<input type="text" class="form-control" name="option_desc_hi[]" value="<?php echo isset($row1["option_desc_hi"]) ? $row1["option_desc_hi"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Punjabi 3</label>
					<input type="text" class="form-control" name="option_desc_pun[]" value="<?php echo isset($row1["option_desc_pun"]) ? $row1["option_desc_pun"] : ""; ?>">
				</div>
				<h3>Options 4</h3>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option 4</label>
					<input type="text" class="form-control" name="option_desc[]" value="<?php echo isset($row1["option_desc"]) ? $row1["option_desc"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Hindi 4</label>
					<input type="text" class="form-control" name="option_desc_hi[]" value="<?php echo isset($row1["option_desc_hi"]) ? $row1["option_desc_hi"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Punjabi 4</label>
					<input type="text" class="form-control" name="option_desc_pun[]" value="<?php echo isset($row1["option_desc_pun"]) ? $row1["option_desc_pun"] : ""; ?>">
				</div>
				<h3>Options 5</h3>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option 5</label>
					<input type="text" class="form-control" name="option_desc[]" value="<?php echo isset($row1["option_desc"]) ? $row1["option_desc"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Hindi 5</label>
					<input type="text" class="form-control" name="option_desc_hi[]" value="<?php echo isset($row1["option_desc_hi"]) ? $row1["option_desc_hi"] : ""; ?>">
				</div>
				<div class="form-group">
					<label class="control-label mb-10 text-left">Option Punjabi 5</label>
					<input type="text" class="form-control" name="option_desc_pun[]" value="<?php echo isset($row1["option_desc_pun"]) ? $row1["option_desc_pun"] : ""; ?>">
				</div>

				<div class="form-group">
					<button type="submit" name="<?php echo $act; ?>" value="<?php echo $act; ?>" class="btn btn-primary btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
				</div>
			</form>
		</div>
		<!-- /.box-content -->
	</div>

	<div class="col-lg-8">
		<div class="box-content">
			<h4 class="box-title">Questions</h4>
			<table id="myTable1" class="table table-hover table-striped display table-bordered  pb-30">
				<thead class="text text-dark">
					<tr>
						<th>Q No.</th>
						<th>Title</th>

						<th>Action</th>
					</tr>
				</thead>
				<tbody>

					<?php
					$record = $obj->getDataJoin("questions", "*,questions.id as q_id,questions.title as q_title", "left join q_cat on q_cat.id = questions.cat_id");
					if ($record) {
						$sr = 0;
						foreach ($record as $row) {
							$sr++;
					?>

							<tr>
								<td>
									<?php echo $row["q_no"]; ?>
								</td>
								<td>
									<?php echo $row["title"]; ?>
								</td>
								<td>
									<?php echo $row["q_title"]; ?>
								</td>

								<td class="text-nowrap">

									<a href="questions.php?id=<?php echo $row["q_id"]; ?>" class="mr-25" data-toggle="tooltip" data-original-title="Edit"> <i style="font-size:20px;" class="fa fa-pencil text-inverse m-r-10"></i> </a>
									<a style="margin-left: 10px;" onclick="confirm(<?php echo $row['id']; ?>);" data-toggle="tooltip" data-original-title="Delete"> <i style="font-size:20px;" class="fa fa-trash-o text-danger"></i> </a>
								</td>
							</tr>

					<?php

						}
					} else {
						echo "<h2>Record not found</h2>";
					} ?>
				</tbody>
			</table>
		</div>
		<!-- /.box-content -->
	</div>
	<!-- /.col-xs-12 -->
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
</script>

<?php require_once("footer.php"); ?>