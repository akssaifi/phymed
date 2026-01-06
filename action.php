<?php

require_once("conn.php");

class DataOperation extends Database
{
    // get data =========================================================================================
    // ============================================================================================================
    function getData($table)
    {
        $record = array();
        $sql = "select * from $table";
        $result = $this->conn->prepare($sql);
        $result->execute();
        if ($result->rowCount() > 0) {
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $record[] =  $row;
            }
            return $record;
        } else {
            return $record = false;
        }
        $this->conn = null;
    }
    function getDataSort($table, $sort)
    {
        $record = array();
        $sql = "select * from $table order by $sort";
        $result = $this->conn->prepare($sql);
        $result->execute();
        if ($result->rowCount() > 0) {
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $record[] =  $row;
            }
            return $record;
        } else {
            return $record = false;
        }
        $this->conn = null;
    }

    function getDataJoin($table, $star, $join)
    {
        $record = array();
        $sql = "select $star from $table $join";
        $result = $this->conn->prepare($sql);
        $result->execute();
        if ($result->rowCount() > 0) {
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $record[] =  $row;
            }
            return $record;
        } else {
            return $record = false;
        }
        $this->conn = null;
    }

    function getDataLimit($table, $limit)
    {
        $record = array();
        $sql = "select * from $table  LIMIT $limit ";
        $result = $this->conn->prepare($sql);
        $result->execute();
        if ($result->rowCount() > 0) {
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $record[] =  $row;
            }
            return $record;
        } else {
            return $record = false;
        }
        $this->conn = null;
    }

    // insert data ============================================================================================================
    // ============================================================================================================
    function insertData($table, $fields)
    {
        $setval = "";
        foreach ($fields as $key => $value) {
            $setval .= "?,";
        }
        $setval = substr($setval, 0, -1);
        $sql = "insert into $table (" . implode(",", array_keys($fields)) . ") values ($setval)";
        $result = $this->conn->prepare($sql);
        $result->execute(array_values($fields));
        if ($result) {
            return true;
        } else {
            return false;
        }
        $this->conn = null;
    }
    // select data ========================================================================================================
    // ============================================================================================================
    function selectData($table, $where)
    {
        $sql = "";
        $record = array();
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "= ? and ";
        }
        $condition = substr($condition, 0, -5);
        $sql .= "select * from $table where $condition";
        $result = $this->conn->prepare($sql);
        $result->execute(array_values($where));
        if ($result->rowCount() > 0) {
            $row = $result->fetch(PDO::FETCH_ASSOC);
            return $row;
        } else {
            return false;
        }
        $this->conn = null;
    }
    function selectDataJoin($table, $star, $where, $join)
    {
        $sql = "";
        $record = array();
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "= ? and ";
        }
        $condition = substr($condition, 0, -5);
        $sql .= "select $star from $table $join where $condition";
        $result = $this->conn->prepare($sql);
        $result->execute(array_values($where));
        if ($result->rowCount() > 0) {
            $row = $result->fetch(PDO::FETCH_ASSOC);
            return $row;
        } else {
            return false;
        }
        $this->conn = null;
    }
    function selectDataAll($table, $where)
    {
        $sql = "";
        $record = array();
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "= ? and ";
        }
        $condition = substr($condition, 0, -5);
        $sql .= "select * from $table where $condition";
        // print_r($sql);5f
        $result = $this->conn->prepare($sql);
        $result->execute(array_values($where));
        if ($result->rowCount() > 0) {
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $record[] =  $row;
            }
            return $record;
        } else {
            return false;
        }
        $this->conn = null;
    }


    function selectDataAllPro($table, $star, $where, $where_con, $join, $limit)
    {
        $sql = "";
        $record = array();
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "= ? and ";
        }
        if ($limit == "all") {
            $limit = "";
        } else {
            $limit = "Limit " . $limit;
        }
        $condition = substr($condition, 0, -5);
        $sql .= "select $star from $table $join where $where_con $limit ";
        // print_r($sql);
        // exit;
        $result = $this->conn->prepare($sql);
        $result->execute(array_values($where));
        if ($result->rowCount() > 0) {
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $record[] =  $row;
            }
            return $record;
        } else {
            return false;
        }
        $this->conn = null;
    }

    function selectDataAllJoin($table, $star, $where, $join)
    {
        $sql = "";
        $record = array();
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "= ? and ";
        }
        $condition = substr($condition, 0, -5);
        $sql .= "select $star from $table $join where $condition";

        $result = $this->conn->prepare($sql);
        $result->execute(array_values($where));
        if ($result->rowCount() > 0) {
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $record[] =  $row;
            }
            return $record;
        } else {
            return false;
        }
        $this->conn = null;
    }




    // update data ==================================================================================
    // ============================================================================================================
    function updateData($table, $where, $fields)
    {
        $sql = "";
        $condition = "";
        $val = "";
        foreach ($where as $key => $value) {
            $condition .= "$key = ?";
        }
        foreach ($fields as $key => $value) {
            $val .= "$key = ? , ";
        }
        $val = substr($val, 0, -2);
        $sql .= "update $table set $val where $condition";
        // print_r($sql);
        // exit;
        $result = $this->conn->prepare($sql);
        $temp = array_merge(array_values($fields), array_values($where));
        if ($result->execute($temp)) {
            return true;
        } else {
            return false;
        }
        $this->conn = null;
    }
    // delete data =============================================================================================================
    // ============================================================================================================
    function deleteData($table, $where)
    {

        $sql = "";
        $condition = "";
        foreach ($where as $key => $val) {
            $condition .= "$key = ?";
        }
        $sql .= "delete from $table where $condition";
        $result = $this->conn->prepare($sql);
        if ($result->execute(array_values($where))) {
            return true;
        } else {
            return false;
        }
        $this->conn = null;
    }
    // get maximum id ================================================================================================
    // ============================================================================================================
    function getMaxId($table)
    {
        $sql = "select MAX(product_code) as max_code from $table";
        $result = $this->conn->prepare($sql);
        $result->execute();
        if ($result->rowCount() > 0) {
            return $result->fetch(PDO::FETCH_ASSOC);
        }
        $this->conn = null;
    }
    // image upload ===================================================================================================
    // ============================================================================================================
    function imageUpload($temp_name, $type)
    {

        $random = rand(0, 999999999);
        $extension1 = explode(".", $type);
        $extension = end($extension1);
        $img = $random . "." . $extension;
        if (move_uploaded_file($temp_name, "images/$img")) {
            return $img;
        } else {
            return false;
        }
        $this->conn = null;
    }

    function imageUploadWaterMark($temp_name, $type)
    {


        $extension = pathinfo($type, PATHINFO_EXTENSION);

        $allow_extension = array('jpg', 'png', 'jpeg');

        $file_name = uniqid() . '.' . $extension;

        $upload_location = 'images/' . $file_name;

        if (in_array($extension, $allow_extension)) {


            if (move_uploaded_file($temp_name, $upload_location)) {

                $watermark_image = imagecreatefrompng('water_mark.png');
                if ($extension == 'jpg' || $extension == 'jpeg') {
                    $image = imagecreatefromjpeg($upload_location);
                }

                if ($extension == 'png') {
                    $image = imagecreatefrompng($upload_location);
                }

                $margin_right = 10;
                $margin_bottom = 10;

                $watermark_image_width = imagesx($watermark_image);
                $watermark_image_height = imagesy($watermark_image);

                imagecopy($image, $watermark_image, imagesx($image) - $watermark_image_width - $margin_right, imagesy($image) - $watermark_image_height - $margin_bottom, 0, 0, $watermark_image_width, $watermark_image_height);

                imagepng($image, $upload_location);

                imagedestroy($image);
                if (file_exists($upload_location)) {
                    $message = "Image Uploaded with Watermark";
                    return $file_name;
                } else {
                    $message = "There is some error, try again";
                    return false;
                }
            } else {
                $message = "There is some error, try again";
                return false;
            }
        } else {
            $message = 'Only .jpg, .png and .jpeg image file allowed to upload';
            return false;
        }


        $this->conn = null;
    }
}

// ==========================================================================================
//==============================================================================================

$obj = new DataOperation();


//
// ────────────────────────────────────────────────── I ──────────
//   :::::: L O G I N : :  :   :    :     :        :          :
// ────────────────────────────────────────────────────────────
//


if (isset($_POST["member_login"])) {
    if (!empty($_POST["phone"]) and !empty($_POST["password"])) {
        // $_POST["admin_password"] = md5($_POST["admin_password"]);
        unset($_POST["member_login"]);

        $record = $obj->selectData("members", $_POST);
        if ($record == false) {
            $_SESSION["msg"] = "Not Match";
            $_SESSION["status"] = "error";
        } else {
           
            $_SESSION["member_email"] = $record["email"];
            $_SESSION["member_id"] = $record["id"];
            $_SESSION["member_uname"] = $record["uname"];
            $_SESSION["member_city"] = $record["city"];
            $_SESSION["myaccount"] = $record["phone"];
            $_SESSION["img"] = $record["img"];
            echo '<script>
            window.location.assign("volunteer-details.php");
            </script>';
        }
    } else {
        $_SESSION["msg"] = "FIll all details";
        $_SESSION["status"] = "error";
    }
    $page = "login.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}




if (isset($_POST["member_register"])) {
    if (!empty($_POST["phone"]) and !empty($_POST["email"])) {
        $cc = $_POST["cc"];
        unset($_POST["cc"]);

        $record11 = $obj->selectData("members", array("phone" => $_POST["phone"], "verified"=>"yes"));
        if ($record11) {
            $_SESSION['msg'] = "Phone number already exist!!!";
            $_SESSION["status"] = "error";
        } else {
            $_POST["otp"] = random_int(100000, 999999);
            $_POST["verified"] = "no";
            $_POST["status"] = "yes";
            if ($cc == 91) {
?>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

                <script>
                    var msg = "Dear <?php echo $_POST["name"]; ?> Your Login OTP is <?php echo $_POST["otp"]; ?> Uprala Foundation";
                    var link = "https://api.text-world.com/api/v2/SendSMS?ApiKey=oV8rmJFgFzjIekWaEX1wrT2+ogsP55OlyuGxemTdBIU=&ClientId=52071881-0968-45de-b590-1a30bf2ad41f&SenderId=UPRALA&Message=" + msg + "&MobileNumbers=<?php echo $_POST["phone"]; ?>";
                    // alert(link);

                    $.ajax({
                        type: "GET",
                        url: link,
                        success: function(response) {}
                    });
                    alert("OTP Sent Successfully");
                </script>


            <?php
                $_SESSION["phone_verify"] = $_POST["phone"];
                echo '<script>
                            window.location.assign("verification.php");
                            </script>';
                $mail_send = 1;
            } else {

                $admin2 = $obj->selectData("admin", array("id" => 1));


                $from = 'upralafoundation@gmail.com';
                $fromName = "Uprala Foundation";

                $subject = "Verification code for Verify Your Email Address";

                $message = '
    <div style="font-family: Helvetica,Arial,sans-serif;min-width:1000px;overflow:auto;line-height:2">
  <div style="margin:50px auto;width:70%;padding:20px 0">
    <div style="border-bottom:1px solid #eee">
    <img width="200" src="http://uprala.org/images/' . $admin2["logo"] . '" />
    
    </div>
    <p style="font-size:1.1em">Hi,</p>
    <p>Thank you for joining Uprala Foundation. Use the following OTP to complete your registration procedures.</p>
    <h2 style="background: #00466a;margin: 0 auto;width: max-content;padding: 0 10px;color: #fff;border-radius: 4px;">' . $_POST["otp"] . '</h2>
    <hr style="border:none;border-top:1px solid #eee" />
    <div style="float:right;padding:8px 0;color:#aaa;font-size:0.8em;line-height:1;font-weight:300">
      <p>Uprala Foundation</p>
      <p>' . $admin2["admin_email"] . '</p>
    </div>
  </div>
</div>
   ';

                $mm = "upralafoundation@gmail.com";

                // Set content-type header for sending HTML email 
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                // Additional headers 
                $headers .= 'From: ' . $fromName . '<' . $from . '>' . "\r\n";

                $headers .= 'Reply-To:' . $mm . "\r\n";
                $mail_send = 0;
                // Send email 
                if (mail($_POST["email"], $subject, $message, $headers)) {

                    $_SESSION["msg"] = "OTP Sent Successfully!!!   Please Check Your Email";
                    $_SESSION["status"] = "success";

                    $mail_send = 1;
                }
            }
            if ($mail_send == 1) {
                if (isset($_FILES["img"]["name"])) {
                    $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
                    if ($img) {
                        $_POST["img"] = $img;
                    }
                } else {
                }

                // $_POST["status"] = "yes";
                unset($_POST["member_register"]);

                $_SESSION["phone_verify"] = $_POST["phone"];
$obj->deleteData("members",array("phone"=>$_POST["phone"]));
                if ($obj->insertData("members", $_POST)) {
                    // $_SESSION["msg"] = "Registered";
                    // $_SESSION["status"] = "success";
                    echo '<script>
                            window.location.assign("verification.php");
                            </script>';
                }
            }
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "register.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}



//
// ────────────────────────────────────────────────────────────── I ──────────
//   :::::: A D D  G A L L E R Y  : :  :   :    :     :        :          :
// ────────────────────────────────────────────────────────────────────────
//


if (isset($_POST["add_member_img"])) {



    if (isset($_SESSION["member_id"])) {

        $record11 = $obj->selectDataAll("member_gallery", array("mid" => $_SESSION["member_id"]));
        if ($record11) {
            $count_gallery  = 10 - count($record11);
        } else {
            $count_gallery  = 10;
        }
        $count2 = count($_FILES["img"]["name"]);
        if ($count2 <= $count_gallery) {

            $_POST["mid"] = $_SESSION["member_id"];

            if (!empty($_FILES["img"]["name"][0])) {

                unset($_POST["add_member_img"]);

                for ($j = 0; $j < $count_gallery and $j < $count2; $j++) {

                    $img = $obj->imageUploadWaterMark($_FILES["img"]["tmp_name"][$j], $_FILES["img"]["name"][$j]);
                    if ($img) {
                        $_POST["img"] = $img;
                    }
                    $obj->insertData("member_gallery", $_POST);
                }
                $_SESSION["msg"] = "Inserted";
                $_SESSION["status"] = "success";
            } else {
                $_SESSION["msg"] = "Fill all fields";
                $_SESSION["status"] = "error";
            }
        } else {
            $_SESSION["msg"] = "You have uploaded " . count($record11) . "/10 ";
            $_SESSION["status"] = "error";
        }
    }
    $page  = "add-images.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
if (isset($_POST["verify"])) {

    if (!empty($_POST["otp"] and isset($_SESSION["phone_verify"]))) {

        $record11 = $obj->selectData("members", array("phone" => $_SESSION["phone_verify"]));
       

        if ($_POST["otp"] == $record11["otp"]) {

            $_POST["verified"] = "yes";
            $where = array(
                "phone" => $_SESSION["phone_verify"]
            );
            unset($_POST["otp"]);
            unset($_POST["verify"]);
            unset($_POST["email"]);

            if ($obj->updateData("members", $where, $_POST)) {
                $_SESSION["msg"] = "Verification Done Successfully";
                $_SESSION["status"] = "success";

                $_SESSION["myaccount"] = $record11["phone"];

                $_SESSION["member_email"] = $record11["email"];
                $_SESSION["member_id"] = $record11["id"];
                $_SESSION["member_uname"] = $record11["uname"];
                $_SESSION["member_city"] = $record11["city"];
                $_SESSION["phone_verify"] = $record11["phone"];
                $_SESSION["img"] = $record11["img"];

                unset($_SESSION["phone_verify"]);
                echo '<script>
    window.location.assign("volunteer-details.php");
    </script>';
            }
        } else {
            $_SESSION["msg"] = "Enter Valid OTP !!!";
            $_SESSION["status"] = "error";
            echo '<script>
    window.location.assign("verification.php");
    </script>';
        }
    } else {
        $_SESSION["msg"] = "Enter OTP !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "verification.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}

if (isset($_POST["password_forgot"])) {

    if (!empty($_POST["phone"])) {

        $record11 = $obj->selectData("members", array("phone" => $_POST["phone"]));
        if ($record11) {
            $newp = random_int(100000, 999999);
            if ($_POST["cc"] == 91) {
            ?>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

                <script>
                    var msg = "Dear <?php echo $record11["name"]; ?> Your Login Password Is <?php echo $newp; ?> Uprala Foundation";
                    var link = "https://api.text-world.com/api/v2/SendSMS?ApiKey=oV8rmJFgFzjIekWaEX1wrT2+ogsP55OlyuGxemTdBIU=&ClientId=52071881-0968-45de-b590-1a30bf2ad41f&SenderId=UPRALA&Message=" + msg + "&MobileNumbers=<?php echo $_POST["phone"]; ?>";
                    // alert(link);

                    $.ajax({
                        type: "GET",
                        url: link,
                        success: function(response) {}
                    });
                    alert("New Password Sent Successfully");
                </script>


<?php
                $obj->updateData("members", array("phone"=>$_POST["phone"]), array("password"=>$newp));
                echo '<script>
                            window.location.assign("login.php");
                            </script>';
                $mail_send = 1;
            }
        } else {
            $_SESSION['msg'] = "Phone number not registred!!!";
            $_SESSION["status"] = "error";
            echo '<script>
                            window.location.assign("password-forgot.php");
                            </script>';
        }
    }
}
if (isset($_POST["update_volunteer"])) {



    if (!empty($_POST["email"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["update_volunteer"]);
        unset($_POST["id"]);
        unset($_POST["cc"]);
        $_POST["ph_show"] = isset($_POST["ph_show"]) ? "yes" : "no";
        $_POST["ds"] = isset($_POST["ds"]) ? "yes" : "no";
        $_POST["status"] = isset($_POST["status"]) ? "yes" : "no";
        if ($obj->updateData("members", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "volunteer-details.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}

if (isset($_POST["point_save"])) {
    echo "<pre>";
    print_r($_POST);
    exit;
}