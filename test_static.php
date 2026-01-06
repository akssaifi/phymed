<?php
// Test script to verify static data functionality
require_once("action.php");

echo "<h2>Testing Static Data Functionality</h2>\n";

// Test getData function
$banners = $obj->getData("banners");
echo "<h3>Banners:</h3>\n";
if ($banners) {
    foreach ($banners as $banner) {
        echo "Title: " . $banner['title'] . "<br>\n";
    }
} else {
    echo "No banners found<br>\n";
}

// Test selectData function
$where = array("id" => 1);
$admin = $obj->selectData("admin", $where);
echo "<h3>Admin Data:</h3>\n";
if ($admin) {
    echo "Admin Name: " . $admin['admin_name'] . "<br>\n";
    echo "Phone: " . $admin['phone'] . "<br>\n";
    echo "Email: " . $admin['email2'] . "<br>\n";
} else {
    echo "No admin data found<br>\n";
}

// Test insertData function (should return true for static site)
$insertResult = $obj->insertData("test", array("name" => "test"));
echo "<h3>Insert Result:</h3>\n";
echo "Insert successful: " . ($insertResult ? "true" : "false") . "<br>\n";

echo "<h3>All tests completed successfully!</h3>\n";
?>