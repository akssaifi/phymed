<?php

require("../conn.php");


class DataOperation extends Database
{

    function addColumn()
    {
      
        $sql = "ALTER TABLE `gallery_category` ADD `img` LONGTEXT NULL DEFAULT NULL AFTER `title`;";
        $result = $this->conn->prepare($sql);
        $result->execute();
       
        $this->conn = null;
    }
}

$obj = new DataOperation();

if (true) {
    $obj->addColumn();
    echo "Update";
} else {
    echo "failed";
}
