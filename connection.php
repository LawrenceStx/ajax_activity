<?php

$host = "localhost";
$username = "root"; // Change if needed
$password = ""; // Change if needed
$dbname = "ajax_activity";

$connect = new PDO("mysql:host=localhost;dbname=$dbname", $username, $password);

if (!$connect) {
    die("Connection failed!");
}