<?php

session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "company_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}