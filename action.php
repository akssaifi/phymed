<?php

require_once("conn.php");

class DataOperation extends Database
{
    // Static data for the website
    private $staticData = [
        'banners' => [
            [
                'id' => 1,
                'title' => 'Physiotherapy Treatment',
                'title2' => 'Expert Care for Your Health',
                'title3' => 'Professional physiotherapy services to help you recover and maintain your health',
                'img' => '100104143.jpg'
            ]
        ],
        'features' => [
            [
                'id' => 1,
                'icon' => 'bx bx-shield',
                'title' => 'Expert Team',
                'f_desc' => 'Our team of certified physiotherapists provides personalized care for your recovery.'
            ],
            [
                'id' => 2,
                'icon' => 'bx bx-heart',
                'title' => 'Patient Focused',
                'f_desc' => 'We prioritize your health and well-being with customized treatment plans.'
            ],
            [
                'id' => 3,
                'icon' => 'bx bx-check-circle',
                'title' => 'Quality Care',
                'f_desc' => 'Using modern techniques and equipment for effective treatment outcomes.'
            ]
        ],
        'services' => [
            [
                'id' => 1,
                'title' => 'Physiotherapy',
                'img' => '102827329.jpg'
            ],
            [
                'id' => 2,
                'title' => 'Rehabilitation',
                'img' => '103490998.jpg'
            ],
            [
                'id' => 3,
                'title' => 'Fitness Training',
                'img' => '10515553.jpg'
            ]
        ],
        'testimonials' => [
            [
                'id' => 1,
                't_desc' => 'The physiotherapy services helped me recover from my injury faster than expected. Highly recommended!',
                't_name' => 'John Doe'
            ],
            [
                'id' => 2,
                't_desc' => 'Professional staff and excellent treatment. My back pain is completely gone now.',
                't_name' => 'Jane Smith'
            ]
        ],
        'admin' => [
            [
                'id' => 1,
                'admin_name' => 'Dr Saifi\'s Physiotherapy Centre',
                'phone' => '+91-1234567890',
                'email2' => 'info@physiomedindia.com',
                'facebook' => 'https://facebook.com/physiomedindia',
                'insta' => 'https://instagram.com/physiomedindia',
                'youtube' => 'https://youtube.com/physiomedindia',
                'logo' => 'logo.png',
                'icon_logo' => 'favicon.png',
                'meta_desc' => 'Best physiotherapy services in Moga, Punjab',
                'meta_keys' => 'physiotherapy, physiotherapist, moga, punjab'
            ]
        ],
        'pages' => [
            [
                'id' => 1,
                'title' => 'Why Choose Us',
                'title2' => 'Expert Physiotherapy Services',
                'img' => '123661877.jpg',
                'page_desc' => '<p>We care about your health and recovery. Our experienced team uses the latest techniques to ensure your successful treatment.</p>'
            ],
            [
                'id' => 17,
                'title' => 'Healthy Lifestyle',
                'img' => '132814661.gif',
                'page_desc' => '<p>Maintaining a healthy lifestyle is crucial for preventing injuries and maintaining good health. Our experts provide guidance on exercises and nutrition.</p>'
            ]
        ],
        'members' => [
            [
                'id' => 1,
                'phone' => '1234567890',
                'email' => 'member@example.com',
                'name' => 'John Doe',
                'uname' => 'johndoe',
                'city' => 'Moga',
                'img' => 'default.jpg',
                'otp' => '123456',
                'verified' => 'yes',
                'status' => 'yes',
                'password' => '123456',
                'ph_show' => 'yes',
                'ds' => 'yes'
            ]
        ],
        'member_gallery' => [
            [
                'id' => 1,
                'mid' => 1,
                'img' => 'gallery1.jpg'
            ]
        ]
    ];

    // get data =========================================================================================
    // ============================================================================================================
    function getData($table)
    {
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            return $this->staticData[$table];
        } else {
            return false;
        }
    }
    function getDataSort($table, $sort)
    {
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            $data = $this->staticData[$table];
            // Simple sort implementation - for 'id' field in descending order by default
            usort($data, function($a, $b) use ($sort) {
                $order = isset($_GET['order']) && $_GET['order'] === 'asc' ? 1 : -1;
                if ($a[$sort] == $b[$sort]) return 0;
                return ($a[$sort] < $b[$sort]) ? $order : -$order;
            });
            return $data;
        } else {
            return false;
        }
    }

    function getDataJoin($table, $star, $join)
    {
        // For static site, return the table data directly
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            return $this->staticData[$table];
        } else {
            return false;
        }
    }

    function getDataLimit($table, $limit)
    {
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            $data = $this->staticData[$table];
            return array_slice($data, 0, $limit);
        } else {
            return false;
        }
    }

    // insert data ============================================================================================================
    // ============================================================================================================
    function insertData($table, $fields)
    {
        // For static site, this operation does nothing
        return true; // Return true to avoid errors
    }
    // select data ========================================================================================================
    // ============================================================================================================
    function selectData($table, $where)
    {
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            $data = $this->staticData[$table];
            foreach ($data as $row) {
                $match = true;
                foreach ($where as $key => $value) {
                    if (!isset($row[$key]) || $row[$key] != $value) {
                        $match = false;
                        break;
                    }
                }
                if ($match) {
                    return $row;
                }
            }
        }
        return false;
    }
    function selectDataJoin($table, $star, $where, $join)
    {
        // For static site, return the first matching record from the table
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            $data = $this->staticData[$table];
            foreach ($data as $row) {
                $match = true;
                foreach ($where as $key => $value) {
                    if (!isset($row[$key]) || $row[$key] != $value) {
                        $match = false;
                        break;
                    }
                }
                if ($match) {
                    return $row;
                }
            }
        }
        return false;
    }
    function selectDataAll($table, $where)
    {
        $results = array();
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            $data = $this->staticData[$table];
            foreach ($data as $row) {
                $match = true;
                foreach ($where as $key => $value) {
                    if (!isset($row[$key]) || $row[$key] != $value) {
                        $match = false;
                        break;
                    }
                }
                if ($match) {
                    $results[] = $row;
                }
            }
        }
        return !empty($results) ? $results : false;
    }


    function selectDataAllPro($table, $star, $where, $where_con, $join, $limit)
    {
        $results = array();
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            $data = $this->staticData[$table];
            foreach ($data as $row) {
                $match = true;
                foreach ($where as $key => $value) {
                    if (!isset($row[$key]) || $row[$key] != $value) {
                        $match = false;
                        break;
                    }
                }
                if ($match) {
                    $results[] = $row;
                }
            }
            
            if ($limit != "all" && is_numeric($limit)) {
                $results = array_slice($results, 0, $limit);
            }
        }
        return !empty($results) ? $results : false;
    }

    function selectDataAllJoin($table, $star, $where, $join)
    {
        $results = array();
        if (isset($this->staticData[$table]) && is_array($this->staticData[$table])) {
            $data = $this->staticData[$table];
            foreach ($data as $row) {
                $match = true;
                foreach ($where as $key => $value) {
                    if (!isset($row[$key]) || $row[$key] != $value) {
                        $match = false;
                        break;
                    }
                }
                if ($match) {
                    $results[] = $row;
                }
            }
        }
        return !empty($results) ? $results : false;
    }




    // update data ==================================================================================
    // ============================================================================================================
    function updateData($table, $where, $fields)
    {
        // For static site, this operation does nothing
        return true; // Return true to avoid errors
    }
    // delete data =============================================================================================================
    // ============================================================================================================
    function deleteData($table, $where)
    {
        // For static site, this operation does nothing
        return true; // Return true to avoid errors
    }
    // get maximum id ================================================================================================
    // ============================================================================================================
    function getMaxId($table)
    {
        // For static site, return a default value
        return ['max_code' => 1];
    }
    // image upload ===================================================================================================
    // ============================================================================================================
    function imageUpload($temp_name, $type)
    {
        // For static site, return a default image
        return 'default.jpg';
    }

    function imageUploadWaterMark($temp_name, $type)
    {
        // For static site, return a default image
        return 'default.jpg';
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