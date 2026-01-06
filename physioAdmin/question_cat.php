<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<?php
	if (isset($_GET["id"])) {
		$where = array(
			"id" => $_GET["id"],
		);
		$row1 = $obj->selectData("q_cat", $where);
	?>
		<div class="col-lg-4">
			<div class="box-content">
				<h4 class="box-title">Add/Edit Question Category</h4>
				<form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">



					<div class="form-group">
						<label class="control-label mb-10 text-left">Title</label>
						<input required type="text" class="form-control" name="title" value="<?php echo isset($row1["title"]) ? $row1["title"] : ""; ?>">
					</div>
					<div class="form-group">
						<label class="control-label mb-10 text-left">Title 2</label>
						<input required type="text" class="form-control" name="title2" value="<?php echo isset($row1["title2"]) ? $row1["title2"] : ""; ?>">
					</div>



					<?php if (isset($_GET["id"])) {
					?>
						<input type="hidden" name="id" value="<?php echo isset($row1["id"]) ? $row1["id"] : ""; ?>">
					<?php
					} ?>
					<?php if (isset($_GET["id"])) {
						$act = "edit_q_cat";
					} else {
						$act = "add_q_cat";
					} ?>

					<!-- <div class="">
					<div class="form-group mb-30">
						<label class="control-label mb-10 text-left">Image</label>

						<input type="file" id="input-file-now-custom-1" class="dropify" <?php if (isset($row1["img"])) { ?> data-default-file="../images/<?php echo isset($row1["img"]) ? $row1["img"] : ""; ?>" <?php } ?> name="img">

					</div>
				</div> -->
					<div class="form-group">
						<button type="submit" name="<?php echo $act; ?>" value="<?php echo $act; ?>" class="btn btn-primary btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
					</div>
				</form>
			</div>
			<!-- /.box-content -->
		</div>
	<?php
	}
	?>

	<div class="col-lg-8">
		<div class="box-content">
			<h4 class="box-title">Question Category</h4>
			<table id="myTable1" class="table table-hover table-striped display table-bordered  pb-30">
				<thead class="text text-dark">
					<tr>
						<th>Title</th>

						<th>Action</th>
					</tr>
				</thead>
				<tbody>

					<?php
					$record = $obj->getData("q_cat");
					if ($record) {
						$sr = 0;
						foreach ($record as $row) {
							$sr++;
					?>

							<tr>
								<td>
									<?php echo $row["title"]; ?>
								</td>
								<td>
									<?php echo $row["title2"]; ?>
								</td>

								<td class="text-nowrap">

									<a href="question_cat.php?id=<?php echo $row["id"]; ?>" class="mr-25" data-toggle="tooltip" data-original-title="Edit"> <i style="font-size:20px;" class="fa fa-pencil text-inverse m-r-10"></i> </a>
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
			window.location.href = "action.php?del_q_cat=" + id;
		});
		return false;


	}
</script>

<?php require_once("footer.php"); ?>