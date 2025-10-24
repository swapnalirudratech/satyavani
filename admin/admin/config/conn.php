<?php
session_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);
date_default_timezone_set('Asia/Kolkata');

$servername = "localhost";
$username = "root";
$password = "";
$database = "u927387839_satyavani";

// $servername = "localhost";
// $username = "u927387839_satyavani";
// $password = "GpVCB??2c";
// $database = "u927387839_satyavani";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

