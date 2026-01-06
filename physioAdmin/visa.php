<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-lg-12">
		<div class="box-content">
			<div class="pull-right">
				<a href="add_visa.php" class="btn btn-primary">Add</a>
			</div>
			<h4 class="box-title">visa</h4>
			<?php
			$where = array(
				"id" => 15,
			);
			$row = $obj->selectData("titles", $where);
			// print_r($row);
			if ($row) {
			?>
				<form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">

					<div class=" ">
						<div class="form-group">
							<label class="control-label mb-10 text-left">Title</label>
							<input required type="text" class="form-control" name="title" value="<?php echo $row["title"]; ?>">
						</div>
					</div>

					<div class=" ">
						<div class="form-group">
							<label class="control-label mb-10 text-left">Title 2</label>
							<input type="text" class="form-control" name="title2" value="<?php echo $row["title2"]; ?>">
						</div>
					</div>

					<div class=" ">
						<div class="form-group">
							<input required type="hidden" class="form-control" name="id" value="15">
						</div>
					</div>
					<div class=" ">
						<div class="form-group">
							<input required type="hidden" class="form-control" name="page" value="visa.php">
						</div>
					</div>

					<div class="form-group">
						<button type="submit" name="edit_titles" value="edit_titles" class="btn btn-primary btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
					</div>
				</form>
			<?php
			} else {
				echo "";
			}
			?>

			<table id="myTable1" class="table table-hover table-striped display table-bordered pb-30">
				<thead class="text text-dark">
					<tr>
						<th>Visa</th>
						<th>Country</th>
						<th>Image</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>

					<?php
					$record = $obj->getDataJoin("visa", "*,visa.id as v_id,country.title as c_title,visa.title as v_title,country.img as c_img,visa.img as v_img", "left join country on country.id = visa.country_id");
					if ($record) {
						$sr = 0;
						foreach ($record as $row) {
							$sr++;
					?>
							<tr>
								<td><?php echo $row["v_title"]; ?></td>
								<td><?php echo $row["c_title"]; ?></td>
								<td><img width="50px" src="../images/<?php echo $row["v_img"]; ?>" alt="" srcset=""></td>


								<td class="text-nowrap">
									<a href="add_visa.php?id=<?php echo $row['v_id']; ?>" class="mr-25" data-toggle="tooltip" data-original-title="Edit"> <i style="font-size:20px;" class="fa fa-pencil text-inverse m-r-10"></i> </a>
									<a style="margin-left: 10px;" onclick="confirm(<?php echo $row['v_id']; ?>);" data-toggle="tooltip" data-original-title="Delete"> <i style="font-size:20px;" class="fa fa-trash text-danger"></i> </a>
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
			window.location.href = "action.php?del_visa=" + id;
		});
		return false;


	}
</script>


<?php require_once("footer.php"); ?>