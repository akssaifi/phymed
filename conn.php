<?php
session_start();
$siteUrl      = "http://localhost/github/Chairty/admin/";
$siteUrlMain  = "http://localhost/github/Chairty/";
$domainName   = "http://localhost/github/Chairty/";
class Database
{

    public $conn;
    public function __construct()
    {
        $host = "199.231.93.237";
        $user = "drsaifi";
        $pass = "Physiomedindia@321";
        $dbname = "physiome_";
        $this->conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        if (!$this->conn) {
            // echo "connection failed !!!";
        }
        // else{
        //     echo "pass";
        // }
    }
}
// $obj = new Database;
