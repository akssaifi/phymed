<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">

	<div class="col-lg-12">
		<div class="box-content">
			<h4 class="box-title">Customer Details</h4>
			<table id="myTable1" class="table table-hover table-striped display table-bordered  pb-30">
				<thead class="text text-dark">
					<tr>
						<th>Name</th>
						<th>Date of Birth/<br>Gender</th>
						<th>You are Birth?</th>
						<th>Father DOB/<br>Mother DOB
						</th>
						<th>Phone</th>
						<th>Points</th>
						<th>Date</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>

					<?php
					$record = $obj->getDataPro("select * from customer_details order by id desc");
					if ($record) {
						$sr = 0;

						foreach ($record as $row) {
							$section1_point = 0;
							$section2_point = 0;
							$section3_point = 0;
							$ans = json_decode($row["ans"]);
							$sr++;
							$records1 = $obj->getData("question_options");
							if ($records1) {
								$srs1 = 0;
								foreach ($records1 as $rows1) {
									if ($rows1["option_desc"] != "No") {
										if (in_array($rows1["id"], $ans)) {
											if ($rows1["section_id"] == 1) {
												$section1_point++;
											} elseif ($rows1["section_id"] == 2) {
												$section2_point++;
											} elseif ($rows1["section_id"] == 3) {
												$section3_point++;
											}
										}
									}
								}
							}

					?>

							<tr>
								<td>
									<b><?php echo $row["name"]; ?></b><br>
									<?php echo $row["email"]; ?>
								</td>
								<td>
									<?php echo $row["dob"]; ?><br>
									<?php echo $row["gender"]; ?>
								</td>
								<td>
									<?php echo $row["dob2"]; ?>
								</td>
								<td>
									<?php echo $row["fdob"]; ?><br>
									<?php echo $row["mdob"]; ?>
								</td>




								<td>
									<?php echo $row["phone"]; ?><br>
									<?php echo $row["address"]; ?>
								</td>
								<td>
									<b style="color: #3366cc;padding: 5px;border-radius: 11px;"><?php echo "S1 = " . $section1_point; ?></b>,
									<b style="color: #f90;padding: 5px;border-radius: 11px;"><?php echo "S2 = " . $section2_point; ?></b>,
									<b style="color: #dc3912;padding: 5px;border-radius: 11px;"><?php echo "S3 = " . $section3_point; ?></b>


								</td>
								<td>
									<?php echo $row["form_date"]; ?>
								</td>

								<td class="text-nowrap">

									<a href="view_point_details.php?id=<?php echo $row["id"]; ?>" class="mr-25" data-toggle="tooltip" data-original-title="View"> <i style="font-size:20px;" class="fa fa-eye text-inverse m-r-10"></i> </a>
								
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
			window.location.href = "action.php?del_customer_details=" + id;
		});
		return false;


	}
</script>

<?php require_once("footer.php"); ?>