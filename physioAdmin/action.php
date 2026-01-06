<?php

require_once("../conn.php");

class DataOperation extends Database
{

    // get data ==================================================================================
    // ===============================================================================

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
    function getDataPro($table)
    {
        $record = array();
        $sql = "$table";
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
    function getDataGallery($table)
    {
        $record = array();
        $sql = "select gallery.title as gt,gallery.img,gallery.id,gallery_category.title from $table left join gallery_category on gallery_category.id = gallery.cat_id";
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
    function getDatavideo($table)
    {
        $record = array();
        $sql = "select video.title as gt,video.link,video.id,gallery_category.title from $table left join gallery_category on gallery_category.id = video.cat_id";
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

    // insert data =========================================================================================
    // ======================================================================================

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
    function selectDataGallery($table, $where)
    {
        $sql = "";
        $record = array();
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "= ? and ";
        }
        $condition = substr($condition, 0, -5);
        $sql .= "select gallery.img,gallery.id,gallery_category.title,gallery.cat_id,gallery.title as t1 from $table  left join gallery_category on gallery_category.id = gallery.cat_id where gallery.id =?";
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
    function selectDatavideo($table, $where)
    {
        $sql = "";
        $record = array();
        $condition = "";
        foreach ($where as $key => $value) {
            $condition .= $key . "= ? and ";
        }
        $condition = substr($condition, 0, -5);
        $sql .= "select video.link,video.id,gallery_category.title,video.cat_id,video.title as t1 from $table  left join gallery_category on gallery_category.id = video.cat_id where video.id =?";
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

    function selectDataAllPro($table, $where)
    {
        $sql = $table;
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

    function selectDataPro($table, $where)
    {
        $sql = $table;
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
        $sql = "select MAX(id) as max_code from $table";
        $result = $this->conn->prepare($sql);
        $result->execute();
        if ($result->rowCount() > 0) {
            return $result->fetch(PDO::FETCH_ASSOC);
        }
        $this->conn = null;
    }
    // image upload ===================================================================================================
    // ============================================================================================================

    function imageUploadThumb($temp_name, $type, $w, $h)
    {


        $allowed_ext = array("png", "jpg", "jpeg");
        $random = rand(0, 999999999);
        $extension1 = explode(".", $type);
        $extension = end($extension1);
        $new_name = $random . "." . $extension;
        $new_image = '';

        $path = '../images/' . $new_name;
        list($width, $height) = getimagesize($temp_name);
        if ($extension == 'png') {
            $new_image = imagecreatefrompng($temp_name);
        }
        if ($extension == 'jpg' || $extension == 'jpeg') {
            $new_image = imagecreatefromjpeg($temp_name);
        }
        $new_width = $w;
        $new_height =  $h;

        $tmp_image = imagecreatetruecolor(
            $new_width,
            $new_height
        );
        imagecopyresampled(
            $tmp_image,
            $new_image,
            0,
            0,
            0,
            0,
            $new_width,
            $new_height,
            $width,
            $height
        );
        imagejpeg($tmp_image, $path, 100);
        imagedestroy($new_image);
        imagedestroy($tmp_image);

        return $new_name;

        $this->conn = null;
    }

    function imageUpload($temp_name, $type)
    {
        // $img1 = $image['image']['name'];
        // $type = $image['image']['type'];
        $random = rand(0, 999999999);
        // $img = $random . ".jpg";
        $extension1 = explode(".", $type);
        $extension = end($extension1);
        $img = $random . "." . $extension;
        // $temp = $image['image']['tmp_name'];
        if (move_uploaded_file($temp_name, "../images/$img")) {
            return $img;
        } else {
            return false;
        }
        $this->conn = null;
    }
    function imageUploadPath($temp_name, $type, $path, $nm)
    {
        // $img1 = $image['image']['name'];
        // $type = $image['image']['type'];
        $random = $nm;
        // $img = $random . ".jpg";
        $extension1 = explode(".", $type);
        $extension = end($extension1);
        $img = $random . "." . $extension;
        // $temp = $image['image']['tmp_name'];
        if (move_uploaded_file($temp_name, "$path/$img")) {
            return $img;
        } else {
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


if (isset($_POST["login"])) {
    if (!empty($_POST["admin_email"]) and !empty($_POST["admin_password"])) {
        // $_POST["admin_password"] = md5($_POST["admin_password"]);
        unset($_POST["login"]);

        $record = $obj->selectData("admin", $_POST);
        if ($record == false) {
            $_SESSION["msg"] = "Not Match";
            $_SESSION["status"] = "error";
        } else {

            $_SESSION["admin_email"] = $record["admin_email"];
            $_SESSION["admin_name"] = $record["admin_name"];
            $_SESSION["logo"] = $record["logo"];
            echo '<script>
            window.location.assign("dashboard.php");
            </script>';
        }
    } else {
        $_SESSION["msg"] = "FIll all details";
        $_SESSION["status"] = "error";
    }
    $page = "index.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
//
// ──────────────────────────────────────────────────────────────── I ──────────
//   :::::: U P D A T E   A D M I N : :  :   :    :     :        :          :
// ──────────────────────────────────────────────────────────────────────────
//



if (isset($_POST["edit_admin"])) {

    if (!empty($_POST["admin_email"]) || !empty($_POST["admin_password"])) {
        if (isset($_FILES["logo"]["name"])) {
            $img = $obj->imageUpload($_FILES["logo"]["tmp_name"], $_FILES["logo"]["name"]);
            if ($img) {
                $_POST["logo"] = $img;
            }
        }
        if (isset($_FILES["flogo"]["name"])) {
            $img = $obj->imageUpload($_FILES["flogo"]["tmp_name"], $_FILES["flogo"]["name"]);
            if ($img) {
                $_POST["flogo"] = $img;
            }
        }
        if (isset($_FILES["icon_logo"]["name"])) {
            $img = $obj->imageUpload($_FILES["icon_logo"]["tmp_name"], $_FILES["icon_logo"]["name"]);
            if ($img) {
                $_POST["icon_logo"] = $img;
            }
        }
        $where = array(
            "id" => 1
        );
        unset($_POST["edit_admin"]);

        // $_POST["admin_password"] = md5($_POST["admin_password"]);
        $msg = $obj->updateData("admin", $where, $_POST);
        if ($msg) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        } else {
            $_SESSION["msg"] = "Updation Failed!!!";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "admin_details.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// ====================================================================
//    PAGES
// ====================================================================


if (isset($_POST["add_page"])) {

    if (!empty($_POST["title"])) {

        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (!empty($_FILES["img2"]["name"])) {
            $img = $obj->imageUpload($_FILES["img2"]["tmp_name"], $_FILES["img2"]["name"]);
            if ($img) {
                $_POST["img2"] = $img;
            }
        }


        unset($_POST["add_page"]);

        // echo "<pre>";
        // print_r($_POST);
        // exit;

        if ($obj->insertData("pages", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "pages.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// update page code ===================================================================
if (isset($_POST["edit_page"])) {

    if (!empty($_POST["title"])) {
        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_page"]);
        unset($_POST["id"]);

        if ($obj->updateData("pages", $where, $_POST)) {
            $_SESSION["msg"] = "Update Sucessfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "pages.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete page code ===================================================================
if (isset($_GET["del_page"])) {

    $where = array(
        "id" => $_GET["del_page"]
    );

    if ($obj->deleteData("pages", $where)) {
        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "pages.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}


//
// ────────────────────────────────────────────────────────────── I ──────────
//   :::::: A D D  G A L L E R Y  : :  :   :    :     :        :          :
// ────────────────────────────────────────────────────────────────────────
//


if (isset($_POST["add_gallery"])) {
    // echo "<pre>";
    // print_r($_POST);
    // exit;
    if (!empty($_POST["title"])) {
        unset($_POST["add_gallery"]);
        for ($j = 0; $j < count($_FILES["img"]["name"]); $j++) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"][$j], $_FILES["img"]["name"][$j]);
            if ($img) {
                $_POST["img"] = $img;
            }
            $obj->insertData("gallery", $_POST);
        }

        $_SESSION["msg"] = "Inserted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "gallery.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update gallery code ===================================================================
if (isset($_POST["edit_gallery"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"][0])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"][0], $_FILES["img"]["name"][0]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_gallery"]);
        unset($_POST["id"]);

        if ($obj->updateData("gallery", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "gallery.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete gallery code ===================================================================
if (isset($_GET["del_gallery"])) {

    $where = array(
        "id" => $_GET["del_gallery"]
    );
    if ($obj->deleteData("gallery", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "gallery.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}

if (isset($_POST["add_media"])) {
    // echo "<pre>";
    // print_r($_POST);
    // exit;
    if (!empty($_FILES["img"]["name"][0])) {
        unset($_POST["add_media"]);
        for ($j = 0; $j < count($_FILES["img"]["name"]); $j++) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"][$j], $_FILES["img"]["name"][$j]);
            if ($img) {
                $_POST["img"] = $img;
            }
            $obj->insertData("media", $_POST);
        }

        $_SESSION["msg"] = "Inserted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "media.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}

// delete media code ===================================================================
if (isset($_GET["del_media"])) {

    $where = array(
        "id" => $_GET["del_media"]
    );
    if ($obj->deleteData("media", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "media.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}
//
// ────────────────────────────────────────────────────────────────────────── I ──────────
//   :::::: U P D A T E   A B O U T   C O D E : :  :   :    :     :        :          :
// ────────────────────────────────────────────────────────────────────────────────────
//


if (isset($_POST["edit_about"])) {

    if (!empty($_POST["about_desc"])) {
        if (isset($_FILES["about_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["about_img"]["tmp_name"], $_FILES["about_img"]["name"]);
            if ($img) {
                $_POST["about_img"] = $img;
            }
        }

        $where = array(
            "id" => 1
        );
        unset($_POST["edit_about"]);


        if ($obj->updateData("about", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "about.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


//
// ────────────────────────────────────────────────────────────── I ──────────
//   :::::: A D D  S E R V I C E : :  :   :    :     :        :          :
// ────────────────────────────────────────────────────────────────────────
//


if (isset($_POST["add_service"])) {

    if (!empty($_POST["title"])) {

        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (isset($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }
        $slug = str_replace("-", " ", $_POST["title"]);
        $_POST["page_title"] = str_replace(" ", "-", $slug);
        $_POST["page_title"] = strtolower($_POST["page_title"]);
        unset($_POST["add_service"]);

        // echo "<pre>";
        // print_r($_POST);
        // exit;

        if ($obj->insertData("services", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "services.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// update service code ===================================================================
if (isset($_POST["edit_service"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (isset($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }
        $slug = str_replace("-", " ", $_POST["title"]);
        $_POST["page_title"] = str_replace(" ", "-", $slug);
        $_POST["page_title"] = strtolower($_POST["page_title"]);
        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_service"]);
        unset($_POST["id"]);

        if ($obj->updateData("services", $where, $_POST)) {
            $_SESSION["msg"] = "Update Sucessfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "services.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete Service code ===================================================================
if (isset($_GET["del_services"])) {

    $where = array(
        "id" => $_GET["del_services"]
    );

    if ($obj->deleteData("services", $where)) {
        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "services.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}

//
// ──────────────────────────────────────────────────────────────── I ──────────
//   :::::: T E S T I M O N I A L S : :  :   :    :     :        :          :
// ──────────────────────────────────────────────────────────────────────────
//

if (isset($_POST["add_testimonials"])) {

    if (!empty($_POST["t_title"])) {

        if (isset($_FILES["t_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["t_img"]["tmp_name"], $_FILES["t_img"]["name"]);
            if ($img) {
                $_POST["t_img"] = $img;
            }
        }


        unset($_POST["add_testimonials"]);

        // echo "<pre>";
        // print_r($_POST);
        // exit;

        if ($obj->insertData("testimonials", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "testimonials.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// update testimonials code ===================================================================
if (isset($_POST["edit_testimonials"])) {

    if (!empty($_POST["t_title"])) {
        if (isset($_FILES["t_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["t_img"]["tmp_name"], $_FILES["t_img"]["name"]);
            if ($img) {
                $_POST["t_img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_testimonials"]);
        unset($_POST["id"]);

        if ($obj->updateData("testimonials", $where, $_POST)) {
            $_SESSION["msg"] = "Update Sucessfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "testimonials.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete testimonials code ===================================================================
if (isset($_GET["del_testimonials"])) {

    $where = array(
        "id" => $_GET["del_testimonials"]
    );

    if ($obj->deleteData("testimonials", $where)) {
        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "testimonials.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}

// Banners

if (isset($_POST["add_banners"])) {
    if (!empty($_POST["title"])) {
        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        unset($_POST["add_banners"]);

        if ($obj->insertData("banners", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "banners.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update banners code ===================================================================
if (isset($_POST["edit_banners"])) {

    if (!empty($_POST["title"])) {

        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_banners"]);
        unset($_POST["id"]);

        if ($obj->updateData("banners", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "banners.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete banners code ===================================================================
if (isset($_GET["del_banners"])) {

    $where = array(
        "id" => $_GET["del_banners"]
    );
    if ($obj->deleteData("banners", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "banners.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}

// students


if (isset($_POST["add_student"])) {
    if (!empty($_POST["uid"])) {


        if (isset($_FILES["pdff"]["name"])) {
            $path = "../" . $_POST["fn"];
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $img = $obj->imageUploadPath($_FILES["pdff"]["tmp_name"], $_FILES["pdff"]["name"], $path, $_POST["uid"]);
            if ($img) {
                $_POST["pdff"] = $img;
            }
        }

        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (isset($_POST["status"])) {
            if ($_POST["status"] == "on") {
                $_POST["status"] = 1;
            }
        } else {
            $_POST["status"] = 0;
        }
        unset($_POST["add_student"]);

        unset($_POST["page"]);

        if ($obj->insertData("students", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "students.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update students code ===================================================================
if (isset($_POST["edit_student"])) {

    if (!empty($_POST["uid"])) {

        if (isset($_FILES["pdff"]["name"])) {
            $path = "../" . $_POST["fn"];
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $img = $obj->imageUploadPath($_FILES["pdff"]["tmp_name"], $_FILES["pdff"]["name"], $path, $_POST["uid"]);
            if ($img) {
                $_POST["pdff"] = $img;
            }
        }

        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        unset($_POST["page"]);
        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_student"]);
        unset($_POST["id"]);
        if (isset($_POST["status"])) {
            if ($_POST["status"] == "on") {
                $_POST["status"] = 1;
            }
        } else {
            $_POST["status"] = 0;
        }
        if ($obj->updateData("students", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "students.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete students code ===================================================================
if (isset($_GET["del_student"])) {

    $where = array(
        "id" => $_GET["del_student"]
    );
    if ($obj->deleteData("students", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page = $_GET["page"];
    unset($_GET["page"]);
    // $page  = "students.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}


// gallery_category

if (isset($_POST["add_gallery_category"])) {
    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        unset($_POST["add_gallery_category"]);

        if ($obj->insertData("gallery_category", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "gallery_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update gallery_category code ===================================================================
if (isset($_POST["edit_gallery_category"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_gallery_category"]);
        unset($_POST["id"]);

        if ($obj->updateData("gallery_category", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "gallery_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete gallery_category code ===================================================================
if (isset($_GET["del_gallery_category"])) {

    $where = array(
        "id" => $_GET["del_gallery_category"]
    );
    if ($obj->deleteData("gallery_category", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "gallery_cat.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}




// member_cat

if (isset($_POST["add_member_cat"])) {
    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (isset($_FILES["cimg"]["name"])) {
            $img = $obj->imageUpload($_FILES["cimg"]["tmp_name"], $_FILES["cimg"]["name"]);
            if ($img) {
                $_POST["cimg"] = $img;
            }
        }
        unset($_POST["add_member_cat"]);

        if ($obj->insertData("member_cat", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "member_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update member_cat code ===================================================================
if (isset($_POST["edit_member_cat"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["cimg"]["name"])) {
            $img = $obj->imageUpload($_FILES["cimg"]["tmp_name"], $_FILES["cimg"]["name"]);
            if ($img) {
                $_POST["cimg"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_member_cat"]);
        unset($_POST["id"]);

        if ($obj->updateData("member_cat", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "member_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete member_cat code ===================================================================
if (isset($_GET["del_member_cat"])) {

    $where = array(
        "id" => $_GET["del_member_cat"]
    );
    if ($obj->deleteData("member_cat", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "member_cat.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}


// member sub cate


// member_sub_cat

if (isset($_POST["add_member_sub_cat"])) {
    if (!empty($_POST["title"])) {
        if (isset($_FILES["scimg"]["name"])) {
            $img = $obj->imageUpload($_FILES["scimg"]["tmp_name"], $_FILES["scimg"]["name"]);
            if ($img) {
                $_POST["scimg"] = $img;
            }
        }
        unset($_POST["add_member_sub_cat"]);

        if ($obj->insertData("member_sub_cat", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "member_sub_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update member_sub_cat code ===================================================================
if (isset($_POST["edit_member_sub_cat"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["scimg"]["name"])) {
            $img = $obj->imageUpload($_FILES["scimg"]["tmp_name"], $_FILES["scimg"]["name"]);
            if ($img) {
                $_POST["scimg"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_member_sub_cat"]);
        unset($_POST["id"]);

        if ($obj->updateData("member_sub_cat", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "member_sub_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete member_sub_cat code ===================================================================
if (isset($_GET["del_member_sub_cat"])) {

    $where = array(
        "id" => $_GET["del_member_sub_cat"]
    );
    if ($obj->deleteData("member_sub_cat", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "member_sub_cat.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}


//
// ──────────────────────────────────────────────────────── I ──────────
//   :::::: F E A T U R E S : :  :   :    :     :        :          :
// ──────────────────────────────────────────────────────────────────
//

if (isset($_POST["add_features"])) {

    if (!empty($_POST["title"])) {

        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        unset($_POST["add_features"]);

        // echo "<pre>";
        // print_r($_POST);
        // exit;

        if ($obj->insertData("features", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "features.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// update features code ===================================================================
if (isset($_POST["edit_features"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_features"]);
        unset($_POST["id"]);

        if ($obj->updateData("features", $where, $_POST)) {
            $_SESSION["msg"] = "Update Sucessfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "features.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete features code ===================================================================
if (isset($_GET["del_features"])) {

    $where = array(
        "id" => $_GET["del_features"]
    );

    if ($obj->deleteData("features", $where)) {
        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "features.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}
//
// ────────────────────────────────────────────────────── I ──────────
//   :::::: W E L C O M E : :  :   :    :     :        :          :
// ────────────────────────────────────────────────────────────────
//

if (isset($_POST["edit_welcome"])) {

    if (!empty($_POST["w_desc"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => 1
        );
        unset($_POST["edit_welcome"]);


        if ($obj->updateData("welcome", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "welcome.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// clients

if (isset($_POST["add_clients"])) {
    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        unset($_POST["add_clients"]);

        if ($obj->insertData("clients", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "clients.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update clients code ===================================================================
if (isset($_POST["edit_clients"])) {

    if (!empty($_POST["title"])) {

        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_clients"]);
        unset($_POST["id"]);

        if ($obj->updateData("clients", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "clients.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete clients code ===================================================================
if (isset($_GET["del_clients"])) {

    $where = array(
        "id" => $_GET["del_clients"]
    );
    if ($obj->deleteData("clients", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "clients.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}




// =============VIDEO======================
// ========================================

if (isset($_POST["add_video"])) {
    // echo "<pre>";
    // print_r($_POST);
    // exit;

    if (isset($_POST["link"])) {
        unset($_POST["add_video"]);
        $_POST["link"] = str_replace("watch?v=", "embed/", $_POST['link']);
        if ($obj->insertData("video", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }

    $page  = "video.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update video code ===================================================================
if (isset($_POST["edit_video"])) {


    if (isset($_POST["link"])) {

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_video"]);
        unset($_POST["id"]);
        $_POST["link"] = str_replace("watch?v=", "embed/", $_POST['link']);
        if ($obj->updateData("video", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "video.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete video code ===================================================================
if (isset($_GET["del_video"])) {

    $where = array(
        "id" => $_GET["del_video"]
    );
    if ($obj->deleteData("video", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "video.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}



// update titles code ===================================================================
if (isset($_POST["edit_titles"])) {

    if (isset($_POST["title"])) {

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_titles"]);
        unset($_POST["id"]);
        $page = $_POST["page"];
        unset($_POST["page"]);
        if ($obj->updateData("titles", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}





//
// ────────────────────────────────────────────────────────────── I ──────────
//   :::::: G L O B A L : :  :   :    :     :        :          :
// ────────────────────────────────────────────────────────────────────────
//


if (isset($_POST["add_global"])) {

    if (!empty($_POST["title"])) {

        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (isset($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }
        $page = $_POST["page"];
        $table = $_POST["table"];
        unset($_POST["add_global"]);
        unset($_POST["page"]);
        unset($_POST["table"]);



        if ($obj->insertData($table, $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }

    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// update service code ===================================================================
if (isset($_POST["edit_global"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (isset($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }
        $where = array(
            "id" => $_POST["id"]
        );

        $page = $_POST["page"];
        $table = $_POST["table"];
        unset($_POST["edit_global"]);
        unset($_POST["page"]);
        unset($_POST["table"]);
        unset($_POST["id"]);

        if ($obj->updateData("$table", $where, $_POST)) {
            $_SESSION["msg"] = "Update Sucessfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }

    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete Service code ===================================================================
if (isset($_GET["del_global"])) {


    $page = $_GET["page"];
    $table = $_GET["table"];


    $where = array(
        "id" => $_GET["del_global"]
    );

    if ($obj->deleteData($table, $where)) {
        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }

    echo '<script>
window.location.assign("' . $page . '");
</script>';
}





if (isset($_POST["state_home_show"])) {

    if (!empty($_POST["id"])) {

        if (isset($_POST["home_show"])) {
            if ($_POST["home_show"] == "on") {
                $_POST["home_show"] = 1;
            }
        } else {
            $_POST["home_show"] = 0;
        }

        // echo "<pre>";
        // print_r($_POST);
        // exit;

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["state_home_show"]);
        unset($_POST["sid"]);

        if ($obj->updateData("services", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "services.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}



if (isset($_POST["add_blog"])) {

    if (!empty($_POST["title"])) {

        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (!empty($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }
        $slug = str_replace("-", " ", $_POST["title"]);
        $_POST["page_title"] = str_replace(" ", "-", $slug);
        $_POST["page_title"] = strtolower($_POST["page_title"]);
        unset($_POST["add_blog"]);

        // echo "<pre>";
        // print_r($_POST);
        // exit;

        if ($obj->insertData("blog", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "blog.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// update blog code ===================================================================
if (isset($_POST["edit_blog"])) {

    if (!empty($_POST["title"])) {
        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (!empty($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }
        $slug = str_replace("-", " ", $_POST["title"]);
        $_POST["page_title"] = str_replace(" ", "-", $slug);
        $_POST["page_title"] = strtolower($_POST["page_title"]);

        // echo "<pre>";
        // print_r($_POST);
        // exit;
        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_blog"]);
        unset($_POST["id"]);

        if ($obj->updateData("blog", $where, $_POST)) {
            $_SESSION["msg"] = "Update Sucessfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "blog.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete blog code ===================================================================
if (isset($_GET["del_blog"])) {

    $where = array(
        "id" => $_GET["del_blog"]
    );

    if ($obj->deleteData("blog", $where)) {
        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "blog.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}



// facilities

if (isset($_POST["add_facilities"])) {
    if (!empty($_POST["title"])) {

        unset($_POST["add_facilities"]);

        if ($obj->insertData("facilities", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "facilities.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update facilities code ===================================================================
if (isset($_POST["edit_facilities"])) {

    if (!empty($_POST["title"])) {

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_facilities"]);
        unset($_POST["id"]);

        if ($obj->updateData("facilities", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "facilities.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete facilities code ===================================================================
if (isset($_GET["del_facilities"])) {

    $where = array(
        "id" => $_GET["del_facilities"]
    );
    if ($obj->deleteData("facilities", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "facilities.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}

if (isset($_POST["edit_single_image"])) {


    $where = array(
        "id" => 1
    );
    unset($_POST["edit_single_image"]);
    if (!empty($_FILES["img"]["name"])) {
        $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
        if ($img) {
            $_POST["img"] = $img;
        }
    }

    if ($obj->updateData("single_image", $where, $_POST)) {
        $_SESSION["msg"] = "Update Successfully";
        $_SESSION["status"] = "success";
    }

    $page  = "facilities.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}





if (isset($_POST["add_event"])) {

    if (!empty($_POST["title"])) {

        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (!empty($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }
        $slug = str_replace("-", " ", $_POST["title"]);
        $_POST["page_title"] = str_replace(" ", "-", $slug);
        $_POST["page_title"] = strtolower($_POST["page_title"]);
        unset($_POST["add_event"]);

        // echo "<pre>";
        // print_r($_POST);
        // exit;

        if ($obj->insertData("event", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "event.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}


// update event code ===================================================================
if (isset($_POST["edit_event"])) {

    if (!empty($_POST["title"])) {
        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if (!empty($_FILES["thumb_img"]["name"])) {
            $img = $obj->imageUpload($_FILES["thumb_img"]["tmp_name"], $_FILES["thumb_img"]["name"]);
            if ($img) {
                $_POST["thumb_img"] = $img;
            }
        }

        $slug = str_replace("-", " ", $_POST["title"]);
        $_POST["page_title"] = str_replace(" ", "-", $slug);
        $_POST["page_title"] = strtolower($_POST["page_title"]);
        // echo "<pre>";
        // print_r($_POST);
        // exit;
        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_event"]);
        unset($_POST["id"]);

        if ($obj->updateData("event", $where, $_POST)) {
            $_SESSION["msg"] = "Update Sucessfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "event.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete event code ===================================================================
if (isset($_GET["del_event"])) {

    $where = array(
        "id" => $_GET["del_event"]
    );

    if ($obj->deleteData("event", $where)) {
        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "event.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}



if (isset($_POST["edit_donation"])) {

    if (!empty($_POST["title"])) {

        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => 1
        );
        unset($_POST["edit_donation"]);
        $msg = $obj->updateData("donation", $where, $_POST);
        if ($msg) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        } else {
            $_SESSION["msg"] = "Updation Failed!!!";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "donation.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}



// audio

if (isset($_POST["add_audio"])) {
    if (!empty($_POST["title"])) {
        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        unset($_POST["add_audio"]);

        if ($obj->insertData("audio", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "audio.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update audio code ===================================================================
if (isset($_POST["edit_audio"])) {

    if (!empty($_POST["title"])) {

        if (!empty($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_audio"]);
        unset($_POST["id"]);

        if ($obj->updateData("audio", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "audio.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete audio code ===================================================================
if (isset($_GET["del_audio"])) {

    $where = array(
        "id" => $_GET["del_audio"]
    );
    if ($obj->deleteData("audio", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "audio.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}


if (isset($_POST["add_team"])) {
    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        unset($_POST["add_team"]);

        if ($obj->insertData("team", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "team.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update team code ===================================================================
if (isset($_POST["edit_team"])) {

    if (!empty($_POST["title"])) {
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_team"]);
        unset($_POST["id"]);

        if ($obj->updateData("team", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "team.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete team code ===================================================================
if (isset($_GET["del_team"])) {

    $where = array(
        "id" => $_GET["del_team"]
    );
    if ($obj->deleteData("team", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "team.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}


if (isset($_POST["add_faq"])) {
    if (!empty($_POST["title"])) {

        unset($_POST["add_faq"]);

        $page = $_POST["page"];
        unset($_POST["page"]);

        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }

        if ($obj->insertData("faq", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    // $page  = "faq.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update faq code ===================================================================
if (isset($_POST["edit_faq"])) {

    if (!empty($_POST["title"])) {

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_faq"]);
        unset($_POST["id"]);
        $page = $_POST["page"];
        unset($_POST["page"]);
        if (isset($_FILES["img"]["name"])) {
            $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
            if ($img) {
                $_POST["img"] = $img;
            }
        }
        if ($obj->updateData("faq", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    // $page  = "faq.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete faq code ===================================================================
if (isset($_GET["del_faq"])) {

    $where = array(
        "id" => $_GET["del_faq"]
    );
    if ($obj->deleteData("faq", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "faq.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}

if (isset($_POST["add_member"])) {
    if (!empty($_POST["name"])) {

        $record11 = $obj->selectData("members", array("email" => $_POST["email"]));
        if ($record11) {
            $_SESSION['msg'] = "Email already exist!!!";
            $_SESSION["status"] = "error";
        } else {

            if (isset($_FILES["img"]["name"])) {
                $img = $obj->imageUpload($_FILES["img"]["tmp_name"], $_FILES["img"]["name"]);
                if ($img) {
                    $_POST["img"] = $img;
                }
            } else {
            }


            unset($_POST["add_member"]);

            if ($obj->insertData("members", $_POST)) {
                $_SESSION["msg"] = "Registered";
                $_SESSION["status"] = "success";
                echo '<script>
    window.location.assign("members.php");
    </script>';
            }
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "members.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
if (isset($_GET["del_member"])) {

    $where = array(
        "id" => $_GET["del_member"]
    );
    if ($obj->deleteData("members", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "members.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}
if (isset($_POST["edit_member"])) {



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
        unset($_POST["edit_member"]);
        unset($_POST["id"]);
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
    $page  = "members.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}



// q_cat

if (isset($_POST["add_q_cat"])) {
    if (!empty($_POST["title"])) {

        unset($_POST["add_q_cat"]);

        if ($obj->insertData("q_cat", $_POST)) {
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    $page  = "question_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update q_cat code ===================================================================
if (isset($_POST["edit_q_cat"])) {

    if (!empty($_POST["title"])) {

        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_q_cat"]);
        unset($_POST["id"]);

        if ($obj->updateData("q_cat", $where, $_POST)) {
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "question_cat.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete q_cat code ===================================================================
if (isset($_GET["del_q_cat"])) {

    $where = array(
        "id" => $_GET["del_q_cat"]
    );
    if ($obj->deleteData("q_cat", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "question_cat.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}



// questions

if (isset($_POST["add_questions"])) {

    // echo "<pre>";
    // print_r($_POST);
    // exit;

    if (!empty($_POST["title"])) {

        unset($_POST["add_questions"]);

        $_POST1 = array(
            "q_no" => $_POST["q_no"],
            "title" => $_POST["title"],
            "title_hi" => $_POST["title_hi"],
            "title_pun" => $_POST["title_pun"],
            "cat_id" => $_POST["cat_id"],
        );


        if ($obj->insertData("questions", $_POST1)) {

            $max_id = $obj->getMaxId("questions", "id");
            // print_r($max_id);
            if (empty($max_id["max_code"])) {
                $max_id["max_code"] = 1;
            }
            if (!empty($_POST["option_desc"][0])) {
                for ($j = 0; $j < count($_POST["option_desc"]); $j++) {
                    if(!empty($_POST["option_desc"][$j])){
                    $obj->insertData("question_options", array("section_id"=> $_POST["cat_id"],"q_id" => $max_id["max_code"], "option_desc" => $_POST["option_desc"][$j], "option_desc_hi" => $_POST["option_desc_hi"][$j], "option_desc_pun" => $_POST["option_desc_pun"][$j]));
                    }
                }
            }
            $_SESSION["msg"] = "Inserted";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill all fields";
        $_SESSION["status"] = "error";
    }
    
    $page  = "questions.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// update questions code ===================================================================
if (isset($_POST["edit_questions"])) {
    //  echo "<pre>";
    // print_r($_POST);
    // exit;

    if (!empty($_POST["title"])) {


        $where = array(
            "id" => $_POST["id"]
        );
        unset($_POST["edit_questions"]);
        // unset($_POST["id"]);

        $_POST1 = array(
            "q_no" => $_POST["q_no"],
            "title" => $_POST["title"],
            "title_hi" => $_POST["title_hi"],
            "title_pun" => $_POST["title_pun"],
            "cat_id" => $_POST["cat_id"],
        );

        if ($obj->updateData("questions", $where, $_POST1)) {
            $obj->deleteData("question_options", array("q_id"=> $_POST["id"]));
            if (!empty($_POST["option_desc"][0])) {
                for ($j = 0; $j < count($_POST["option_desc"]); $j++) {
                    if (!empty($_POST["option_desc"][$j])) {
                        $obj->insertData("question_options", array("section_id" => $_POST["cat_id"], "q_id" => $_POST["id"], "option_desc" => $_POST["option_desc"][$j], "option_desc_hi" => $_POST["option_desc_hi"][$j], "option_desc_pun" => $_POST["option_desc_pun"][$j]));
                    }
                }
            }
            $_SESSION["msg"] = "Update Successfully";
            $_SESSION["status"] = "success";
        }
    } else {
        $_SESSION["msg"] = "Fill All Fields !!!";
        $_SESSION["status"] = "error";
    }
    $page  = "questions.php";
    echo '<script>
    window.location.assign("' . $page . '");
    </script>';
}
// delete questions code ===================================================================
if (isset($_GET["del_questions"])) {

    $where = array(
        "id" => $_GET["del_questions"]
    );
    if ($obj->deleteData("questions", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "questions.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}

if (isset($_GET["del_customer_details"])) {

    $where = array(
        "id" => $_GET["del_customer_details"]
    );
    if ($obj->deleteData("customer_details", $where)) {

        $_SESSION["msg"] = "Deleted";
        $_SESSION["status"] = "success";
    } else {
        $_SESSION["msg"] = "Unable to delete";
        $_SESSION["status"] = "error";
    }
    $page  = "customer_details.php";
    echo '<script>
window.location.assign("' . $page . '");
</script>';
}
