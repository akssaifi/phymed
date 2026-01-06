<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-xs-12">
		<div class="box-content">
			<h4 class="box-title">Count Details</h4>
			<?php
			$where = array(
				"id" => 1,
			);
			$row = $obj->selectData("count", $where);
			// print_r($row);
			if ($row) {
			?>
				<form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">



					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">Title</label>
							<input required type="text" class="form-control" name="title" value="<?php echo $row["title"]; ?>">
						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								count title 1</label>
							<input required type="text" class="form-control" name="c1t" value="<?php echo $row["c1t"]; ?>">


						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								Count number 1</label>
							<input required type="text" class="form-control" name="c1n" value="<?php echo $row["c1n"]; ?>">
						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								Count title 2</label>
							<input required type="text" class="form-control" name="c2t" value="<?php echo $row["c2t"]; ?>">
						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								Count number 2</label>
							<input required type="text" class="form-control" name="c2n" value="<?php echo $row["c2n"]; ?>">
						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								Count title 3</label>
							<input type="text" class="form-control" name="c3t" value="<?php echo $row["c3t"]; ?>">
						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								Count number 3</label>
							<input type="text" class="form-control" name="c3n" value="<?php echo $row["c3n"]; ?>">
						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								Count title 4</label>
							<input type="text" class="form-control" name="c4t" value="<?php echo $row["c4t"]; ?>">
						</div>
					</div>
					<div class="">
						<div class="form-group">
							<label class="control-label mb-10 text-left">
								Count number 4</label>
							<input type="text" class="form-control" name="c4n" value="<?php echo $row["c4n"]; ?>">
						</div>
					</div>



					<div style="margin-top: 10px;" class="box-content">
						<h4 class="box-title">Site Description</h4>
						<textarea required name="c_desc" id="tinymce">
							<?php echo $row["c_desc"]; ?>
					</textarea>
					</div>



					<div class="">
						<button type="submit" name="edit_count" value="edit_count" class="btn btn-success btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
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