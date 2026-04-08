<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "aspirasi_bem";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>