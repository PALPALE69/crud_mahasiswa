<?php
// Nama : [Isi Nama Kamu]
// NIM  : [Isi NIM Kamu]

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root"; // default XAMPP
$pass = "";     // default kosong
$db   = "kampus";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
