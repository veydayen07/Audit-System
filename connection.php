<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "audit_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/function.php';

