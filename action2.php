<?php
require_once("conn.php");
class DataOperation extends Database
{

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
            echo 1;
        } else {
            echo 0;
        }
        $this->conn = null;
    }
}
$obj = new DataOperation();
try {
    // ========insert =========================================================
    if (isset($_GET["submit"])) {


        $ans = array();
        for ($i = 1; $i < $_POST["s1to"]; $i++) {
            if (isset($_POST["option" . $i])) {
                $ans[] = $_POST["option" . $i];
            }
        }
        $ans1 = json_encode($ans);
        //  echo "yes";
        //         exit;
        if (!empty($_POST["name"])) {
            $field = array(
                "name" => $_POST["name"],
                "dob" => $_POST["dob"],
                "dob2" => isset($_POST["dob2"])? $_POST["dob2"]:"",
                "fdob" => $_POST["fdob"],
                "gender" => isset($_POST["gender"])? $_POST["gender"]:"",
                "mdob" => $_POST["mdob"],
                "email" => $_POST["email"],
                "phone" => $_POST["phone"],
                "address" => $_POST["address"],
                "form_date" => date("d-m-Y"),
                "ans" => $ans1,
            );
            $obj->insertData("customer_details", $field);
        } else {
            echo '<div class="alert alert-danger">
            Fill all Feilds!!!
            </div>';
        }
    }
} catch (PDOException $e) {
    echo 'error!!!' . $e->getMessage();
}
