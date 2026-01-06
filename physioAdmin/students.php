<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("header.php"); ?>
<div class="row small-spacing">
    <div class="col-lg-4">
        <div class="box-content">

            <h4>Students</h4>
            <?php
            if (isset($_GET["id"])) {
                $where = array(
                    "id" => $_GET["id"],
                );
                $row1 = $obj->selectData("students", $where);
            }
            ?>
            <form data-toggle="validator" role="form" action="action.php" method="post" enctype="multipart/form-data">
                <div class="form-group margin-bottom-20">
                    <select required name="cou" class="form-control">

                        <option <?php
                                if (isset($row1["cou"])) {
                                    if ($row1["cou"] == "ICS") {
                                        echo "selected";
                                    }
                                }
                                ?> value="ICS">ICS</option>
                        <option <?php
                                if (isset($row1["cou"])) {
                                    if ($row1["cou"] == "ICSE") {
                                        echo "selected";
                                    }
                                }
                                ?> value="ICSE">ICSE</option>

                    </select>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">UNIQUE ID</label>
                    <input required type="text" class="form-control" name="uid" value="<?php echo isset($row1["uid"]) ? $row1["uid"] : ""; ?>">
                </div>



                <div class="form-group">
                    <label class="control-label mb-10 text-left">Folder</label>
                    <input required type="text" class="form-control" name="fn" value="<?php echo isset($row1["fn"]) ? $row1["fn"] : ""; ?>">
                </div>
                <div class="">
                    <div class="form-group mb-30">
                        <label class="control-label mb-10 text-left">Pdf</label>

                        <input type="file" id="input-file-now-custom-1" name="pdff">

                    </div>
                </div>


                <div class="checkbox margin-bottom-20">
                    <input name="status" <?php if (isset($row1["status"])) {
                                                echo ($row1["status"] == 1) ? "checked" : "";
                                            }
                                            ?> type="checkbox" id="chk-1"><label for="chk-1">Status</label>
                </div>


                <?php if (isset($_GET["id"])) {
                ?>
                    <input type="hidden" name="id" value="<?php echo isset($row1["id"]) ? $row1["id"] : ""; ?>">
                <?php
                } ?>
                <?php if (isset($_GET["id"])) {
                    $act = "edit_student";
                } else {
                    $act = "add_student";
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
            <h4 class="box-title">Students</h4>
            <table id="myTable1" class="table table-hover table-striped display  table-bordered  pb-30">
                <thead class="text text-dark">
                    <tr>
                        <!-- <th>Name</th> -->
                        <th>UNIQUE ID.</th>
                        <th>status</th>
                        <!-- <th>Image</th> -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php

                    $record = $obj->getData("students");
                    if ($record) {
                        $sr = 0;
                        foreach ($record as $row) {
                            $sr++;
                    ?>

                            <tr>
                                <!-- <td>
                                    <?php echo $row["name"]; ?>
                                </td> -->
                                <td>
                                    <?php echo $row["uid"]; ?>
                                </td>
                                <td>
                                  
                                        <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                        <input type="hidden" name="state_status" value="state_status">
                                        <input <?php if (isset($row["status"])) {
                                                    echo ($row["status"] == 1) ? "checked" : "";
                                                } ?>  type="checkbox" name="status" class="js-switch js-switch-1" data-color="#01c853" />
                                   
                                </td>
                                <!-- <td><img width="50px" src="../images/<?php echo $row["img"]; ?>" alt="" srcset=""></td> -->
                                <td class="text-nowrap">

                                    <a href="students.php?id=<?php echo $row["id"]; ?>" class="mr-25" data-toggle="tooltip" data-original-title="Edit"> <i style="font-size:20px;" class="fa fa-pencil text-inverse m-r-10"></i> </a>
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
            window.location.href = "action.php?page=students.php&del_student=" + id;
        });
        return false;


    }
</script>

<?php require_once("footer.php"); ?>