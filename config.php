<?php
$DB_HOST = '127.0.0.1';
$DB_USER = 'YoMothowamodimo';
$DB_PASS = 'Boondocks2020!';
$DB_NAME = 'ub_admissions';
$DB_PORT = 3306;

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>