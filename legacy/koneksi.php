<?php
$host = "localhost";
$user = "root";     // Username default MySQL Laragon
$pass = "";         
$db   = "smartinventory_db";

$conn = new mysqli($host,$user, $pass,$db);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode(["status" => "error", "message" => "Koneksi Database Gagal: " . $conn->connect_error]));
}
?>