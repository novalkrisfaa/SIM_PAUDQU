<?php 
$host = "localhost";
$user = "root";
$password = "";
$database = "db_paudqu";

$conn = mysqli_connect("localhost", "root", "", "db_paudqu");

if (!$conn) {
    die("Koneksi database gagal!");
}