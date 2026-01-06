<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
    <div class="col-lg-4">
        <div class="box-content">

            <h4>Result</h4>
            <?php
			if (isset($_GET["id"])) {
				$where = array(
					"id" => $_GET["id"],
				);
				$row1 = $obj->selectData("results", $where);
			}
			?>
            <form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">

                <div class="">
                    <div class="form-group mb-30">
                        <label class="control-label mb-10 text-left">select Student</label>
                        <select required name="student_id" class="form-control">
                            <option value="" selected disablesd>Select Student</option>
                            <?php
							$recordgc = $obj->getData("students");
							if ($recordgc) {
								$sr = 0;
								foreach ($recordgc as $rowgc) {
									$sr++;
							?>
                            <option <?php
											if (isset($row1)) {
												if ($row1["student_id"] == $rowgc["id"]) {
													echo "selected";
												}
											}
											?> value="<?php echo $rowgc["id"]; ?>"><?php echo $rowgc["name"]; ?></option>
                            <?php

								}
							} else {
								echo "";
							} ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label mb-10 text-left">Certificate No.</label>
                    <input required type="text" class="form-control" name="certificate_no"
                        value="<?php echo isset($row1["certificate_no"]) ? $row1["certificate_no"] : ""; ?>">
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">Minimum</label>
                    <input required type="text" class="form-control" name="min"
                        value="<?php echo isset($row1["min"]) ? $row1["min"] : ""; ?>">
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">Maximum</label>
                    <input required type="test" class="form-control" name="max"
                        value="<?php echo isset($row1["max"]) ? $row1["max"] : ""; ?>">
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">Total Marks</label>
                    <input required type="text" class="form-control" name="total"
                        value="<?php echo isset($row1["total"]) ? $row1["total"] : ""; ?>">
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">Obtain Marks</label>
                    <input required type="text" class="form-control" name="obtain"
                        value="<?php echo isset($row1["obtain"]) ? $row1["obtain"] : ""; ?>">
                </div>



                <?php if (isset($_GET["id"])) {
				?>
                <input type="hidden" name="id" value="<?php echo isset($row1["id"]) ? $row1["id"] : ""; ?>">
                <?php
				} ?>
                <?php if (isset($_GET["id"])) {
					$act = "edit_result";
				} else {
					$act = "add_result";
				} ?>


                <div class="form-group">
                    <button type="submit" name="<?php echo $act; ?>" value="<?php echo $act; ?>"
                        class="btn btn-primary btn-anim"><i class="icon-rocket"></i><span
                            class="btn-text">Save</span></button>
                </div>
            </form>
        </div>
        <!-- /.box-content -->
    </div>

    <div class="col-lg-8">
        <div class="box-content">
            <h4 class="box-title">Results</h4>
            <table id="example" class="table table-hover table-striped display  table-bordered  pb-30">
                <thead class="text text-dark">
                    <tr>
                        <th>Name</th>
                        <th>Roll No.</th>

                        <th>Certificate No.</th>
                        <th>Min</th>
                        <th>Max</th>
                        <th>Total</th>
                        <th>Obtain</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php

					$record = $obj->getDataJoin("results","left join students on students.id=results.student_id");
					if ($record) {
						$sr = 0;
						foreach ($record as $row) {
							$sr++;
					?>

                    <tr>
                        <td>
                            <?php echo $row["name"]; ?>
                        </td>
                        <td>
                            <?php echo $row["rollno"]; ?>
                        </td>
                        <td>
                            <?php echo $row["certificate_no"]; ?>
                        </td>
                        <td>
                            <?php echo $row["min"]; ?>
                        </td>
                        <td>
                            <?php echo $row["max"]; ?>
                        </td>
                        <td>
                            <?php echo $row["total"]; ?>
                        </td>
                        <td>
                            <?php echo $row["obtain"]; ?>
                        </td>
                        <td class="text-nowrap">

                            <a href="result.php?id=<?php echo $row["id"]; ?>" class="mr-25" data-toggle="tooltip"
                                data-original-title="Edit"> <i style="font-size:20px;"
                                    class="fa fa-pencil text-inverse m-r-10"></i> </a>
                            <a style="margin-left: 10px;" onclick="confirm(<?php echo $row['id']; ?>);"
                                data-toggle="tooltip" data-original-title="Delete"> <i style="font-size:20px;"
                                    class="fa fa-trash text-danger"></i> </a>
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
        window.location.href = "action.php?page=result.php&del_result=" + id;
    });
    return false;


}
</script>

<?php require_once("footer.php"); ?>