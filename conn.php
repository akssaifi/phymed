<?php
session_start();
$siteUrl      = "http://localhost/github/Chairty/admin/";
$siteUrlMain  = "http://localhost/github/Chairty/";
$domainName   = "http://localhost/github/Chairty/";

// Static data replacement for database connection
class Database
{
    public $conn;
    public function __construct()
    {
        // No database connection - static site
        $this->conn = null;
    }
}
