<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-lg-4">
		<div class="box-content">
			<h4 class="box-title">Member Sub Category</h4>
			<?php
			if (isset($_GET["id"])) {
				$where = array(
					"id" => $_GET["id"],
				);
				$row1 = $obj->selectData("member_sub_cat", $where);
			}
			?>
			<form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">

				<div class="">
					<div class="form-group mb-30">
						<label class="control-label mb-10 text-left">select</label>
						<select required name="mc_id" class="form-control">
							<option value="" selected disablesd>Select Category</option>
							<?php
							$recordgc = $obj->getData("member_cat");
							if ($recordgc) {
								$sr = 0;
								foreach ($recordgc as $rowgc) {
									$sr++;
							?>
									<option <?php
											if (isset($row1)) {
												if ($row1["mc_id"] == $rowgc["id"]) {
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
					<label class="control-label mb-10 text-left">Title</label>
					<input required type="text" class="form-control" name="title" value="<?php echo isset($row1["title"]) ? $row1["title"] : ""; ?>">
				</div>

				<div class="form-group">
					<label class="control-label mb-10 text-left">Image</label>

					<input type="file" id="input-file-now-custom-1" class="dropify" <?php if (isset($row1["scimg"])) { ?> data-default-file="../images/<?php echo isset($row1["scimg"]) ? $row1["scimg"] : ""; ?>" <?php } ?>name="scimg">

				</div>

				<?php if (isset($_GET["id"])) {
				?>
					<input type="hidden" name="id" value="<?php echo isset($row1["id"]) ? $row1["id"] : ""; ?>">
				<?php
				} ?>
				<?php if (isset($_GET["id"])) {
					$act = "edit_member_sub_cat";
				} else {
					$act = "add_member_sub_cat";
				} ?>


				<div class="form-group">
					<button type="submit" name="<?php echo $act; ?>" value="<?php echo $act; ?>" class="btn btn-primary btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
				</div>
			</form>
		</div>
		<!-- /.box-content -->
	</div>

	<div class="col-lg-8">
		<div class="box-content">
			<h4 class="box-title">Member Category</h4>
			<table id="myTable1" class="table table-hover table-striped display table-bordered  pb-30">
				<thead class="text text-dark">
					<tr>
						<th>Sub Category</th>
						<th>Category</th>
						<th>Image</th>

						<th>Action</th>
					</tr>
				</thead>
				<tbody>

					<?php
					$record = $obj->getDataJoin("member_sub_cat", "member_sub_cat.*,member_cat.title as mtitle,member_sub_cat.title as mctitle", "left join member_cat on member_cat.id = member_sub_cat.mc_id");
					if ($record) {
						$sr = 0;
						foreach ($record as $row) {
							$sr++;
					?>

							<tr>
								<td>
									<?php echo $row["mctitle"]; ?>
								</td>
								<td>
									<?php echo $row["mtitle"]; ?>
								</td>
								<td>
									<img width="50" src="../images/<?php echo $row["scimg"]; ?>" alt="" srcset="">
								</td>
								<td class="text-nowrap">

									<a href="member_sub_cat.php?id=<?php echo $row["id"]; ?>" class="mr-25" data-toggle="tooltip" data-original-title="Edit"> <i style="font-size:20px;" class="fa fa-pencil text-inverse m-r-10"></i> </a>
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
			window.location.href = "action.php?del_member_sub_cat=" + id;
		});
		return false;


	}
</script>

<?php require_once("footer.php"); ?>