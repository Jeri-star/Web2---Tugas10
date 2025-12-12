<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'jery1';
$db_name = 'kampus';
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("Gagal Terhubung: " . mysqli_connect_error());
}