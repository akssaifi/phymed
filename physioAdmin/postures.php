<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-lg-4">
		<div class="box-content">

			<h4>Postures</h4>
			<?php
			if (isset($_GET["id"])) {
				$where = array(
					"id" => $_GET["id"],
				);
				$row1 = $obj->selectData("faq", $where);
			}
			?>
			<form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">

				<div class="">
					<div class="form-group mb-30">
						<label class="control-label mb-10 text-left">select</label>
						<select required name="cat_id" class="form-control">
							<option value="" selected disablesd>Select Category</option>

							<option value="Psychological">Psychological</option>
							<option value="Physiological">Physiological</option>
							<option value="Anatomical">Anatomical</option>
							<option value="Social & Cultural">Social & Cultural</option>

						</select>
					</div>
				</div>

				<div class="form-group">
					<label class="control-label mb-10 text-left">Title</label>
					<input required type="text" class="form-control" name="title" value="<?php echo isset($row1["title"]) ? $row1["title"] : ""; ?>">
				</div>


				<div class="form-group mb-30">
					<label class="control-label mb-10 text-left">Image</label>

					<input type="file" id="input-file-now-custom-1" class="dropify" <?php if (isset($row1["img"])) { ?> data-default-file="../images/<?php echo isset($row1["img"]) ? $row1["img"] : ""; ?>" <?php } ?> name="img">

				</div>
		</div>

		<?php if (isset($_GET["id"])) {
		?>
			<input type="hidden" name="id" value="<?php echo isset($row1["id"]) ? $row1["id"] : ""; ?>">
		<?php
		} ?>
		<?php if (isset($_GET["id"])) {
			$act = "edit_global";
		} else {
			$act = "add_global";
		} ?>
		<div style="margin-top: 10px;" class="box-content">
			<h4 class="box-title">Description</h4>
			<textarea name="f_desc" id="tinymce">
							<?php echo isset($row1["f_desc"]) ? $row1["f_desc"] : ""; ?>
					</textarea>
		</div>

		<input type="hidden" name="page" value="postures.php">
		<input type="hidden" name="table" value="faq">
		<div class="form-group">
			<button type="submit" name="<?php echo $act; ?>" value="<?php echo $act; ?>" class="btn btn-primary btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
		</div>
		</form>
	</div>
	<!-- /.box-content -->


	<div class="col-lg-8">
		<div class="box-content">
			<h4 class="box-title">Postures</h4>
			<table id="myTable1" class="table table-hover table-striped display  table-bordered  pb-30">
				<thead class="text text-dark">
					<tr>
						<th>Category</th>
						<th>Title</th>

						<th>Action</th>
					</tr>
				</thead>
				<tbody>

					<?php

					$record = $obj->selectDataAllPro("select * from faq where cat_id = ? or cat_id = ? or cat_id = ? or cat_id = ?", array(
						"cat_id1" => "Psychological",
						"cat_id2" => "Physiological",
						"cat_id3" => "Anatomical",
						"cat_id4" => "Social & Cultural",
					));
					if ($record) {
						$sr = 0;
						foreach ($record as $row) {
							$sr++;
					?>

							<tr>
								<td>
									<?php echo $row["cat_id"]; ?>
								</td>
								<td>
									<?php echo $row["title"]; ?>
								</td>

								<td class="text-nowrap">

									<a href="postures.php?id=<?php echo $row["id"]; ?>" class="mr-25" data-toggle="tooltip" data-original-title="Edit"> <i style="font-size:20px;" class="fa fa-pencil text-inverse m-r-10"></i> </a>
									<a style="margin-left: 10px;" onclick="confirm(<?php echo $row['id']; ?>);" data-toggle="tooltip" data-original-title="Delete"> <i style="font-size:20px;" class="fa fa-trash text-danger"></i> </a>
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
			window.location.href = "action.php?page=faq.php&table=faq&del_global=" + id;
		});
		return false;


	}
</script>

<?php require_once("footer.php"); ?>