<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'photobox_db';

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>