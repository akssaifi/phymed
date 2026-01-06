<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
	<div class="col-xs-12">
		<div class="box-content">
			<h4 class="box-title">Donation</h4>
			<?php
			$where = array(
				"id" => 1,
			);
			$row = $obj->selectData("donation", $where);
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
								Title 2</label>
							<input  type="text" class="form-control" name="title2" value="<?php echo $row["title2"]; ?>">


						</div>
					</div>

					<div class=" ">
						<div class="form-group">
							<label class="control-label mb-10 text-left">Image</label>

							<input type="file" id="input-file-now-custom-1" class="dropify" data-default-file="../images/<?php echo $row["img"]; ?>" name="img">

						</div>
					</div>


					<div class="">
						<button type="submit" name="edit_donation" value="edit_donation" class="btn btn-success btn-anim"><i class="icon-rocket"></i><span class="btn-text">Save</span></button>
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