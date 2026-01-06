<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-lg-12">
		<div class="box-content">

			<h4 class="box-title">Titles</h4>
			<h3 class="box-title">Services</h3>
			<?php
			$where = array(
				"id" => 1,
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
							<input required type="hidden" class="form-control" name="id" value="1">
						</div>
					</div>
					<div class=" ">
						<div class="form-group">
							<input required type="hidden" class="form-control" name="page" value="titles.php">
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


			<h3 class="box-title">Social </h3>
			<?php
			$where = array(
				"id" => 2,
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
							<label class="control-label mb-10 text-left">Title 3</label>
							<input type="text" class="form-control" name="title3" value="<?php echo $row["title3"]; ?>">
						</div>
					</div>

					<div class=" ">
						<div class="form-group">
							<input required type="hidden" class="form-control" name="id" value="2">
						</div>
					</div>
					<div class=" ">
						<div class="form-group">
							<input required type="hidden" class="form-control" name="page" value="titles.php">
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


		</div>
		<!-- /.box-content -->
	</div>
	<!-- /.col-xs-12 -->
</div>



<?php require_once("footer.php"); ?>