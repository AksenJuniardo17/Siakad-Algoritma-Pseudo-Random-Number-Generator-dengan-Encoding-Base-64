<?php
$servername = "localhost";
$username = "root";
$password = "NO";
$dbname = "captcha_login_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>